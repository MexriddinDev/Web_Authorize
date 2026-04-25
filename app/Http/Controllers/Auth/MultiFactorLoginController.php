<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LoginOtp;
use App\Models\User;
use App\Services\SmsOtpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;

class MultiFactorLoginController extends Controller
{
    // ══════════════════════════════════════════════════════════════════
    // LOGIN sahifasi
    // ══════════════════════════════════════════════════════════════════

    public function create(): View
    {
        return view('auth.sign-in');
    }

    // ══════════════════════════════════════════════════════════════════
    // Email/Parol, Yuz, Rasmli parol, Kalit so'z — birinchi qadam
    // ══════════════════════════════════════════════════════════════════

    public function store(Request $request): RedirectResponse
    {
        $src = $request->input('_src', 'email');

        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return back()
                ->withErrors(['email' => "Login yoki parol noto'g'ri."])
                ->onlyInput('email')
                ->withInput(['_src' => $src]);
        }

        if ($user->status !== 'active') {
            return back()
                ->withErrors(['email' => 'Hisob faol emas.'])
                ->onlyInput('email')
                ->withInput(['_src' => $src]);
        }

        if (! $user->hasVerifiedEmail()) {
            Auth::login($user);
            $request->session()->regenerate();
            return redirect()->route('verification.notice');
        }

        // ── Yuz usuli: descriptor jo'natilgan bo'lsa tekshir ──────────
        if ($src === 'face') {
            $descriptorJson = $request->input('descriptor_json');

            if (empty($descriptorJson)) {
                return back()
                    ->withErrors(['descriptor_json' => 'Yuz ma\'lumoti topilmadi. Kamerani yoqib qayta urining.'])
                    ->withInput();
            }

            $faceError = $this->checkFaceDescriptor($user, $descriptorJson);
            if ($faceError) {
                return back()->withErrors(['descriptor_json' => $faceError])->withInput(['_src' => 'face', 'email' => $request->email]);
            }
        }

        // ── Kalit so'z usuli: secret_answer jo'natilgan bo'lsa tekshir ─
        if ($src === 'secret') {
            $answer = $request->input('secret_answer', '');
            $secretError = $this->checkSecretAnswer($user, $answer);
            if ($secretError) {
                return back()->withErrors(['secret_answer' => $secretError])->withInput(['_src' => 'secret', 'email' => $request->email]);
            }
        }

        // ── Qolgan MFA faktorlarini aniqlash ─────────────────────────
        $factors = $this->enabledFactors($user);

        // Yuz va kalit so'z allaqachon yuqorida tekshirildi — ularni pending dan olib tashlash
        if ($src === 'face') {
            $factors = array_values(array_diff($factors, ['face']));
        }
        if ($src === 'secret') {
            $factors = array_values(array_diff($factors, ['secret']));
        }

        // Save MFA session state. Do not auto-send email OTP here —
        // we send channel-specific OTPs when the challenge for that
        // channel is actually shown. This prevents sending email
        // before the user completes earlier MFA steps like graphical/face.
        Session::put('mfa.user_id', $user->id);
        Session::put('mfa.remember', (bool) $request->boolean('remember'));
        Session::put('mfa.pending', $factors);
        Session::put('mfa.passed', []);

        if (empty($factors)) {
            return $this->finalize($request, $user);
        }

        // Agar faqat kalit so'z MFA qolgan bo'lsa — login sahifasidagi maxsus step ga
        // (mfa_step session orqali ko'rsatiladi)
        if ($factors === ['secret']) {
            Session::put('mfa_step', 'secret');
            return redirect()->route('signin')->withInput(['_src' => 'email', 'email' => $request->email]);
        }

        return redirect()->route('mfa.challenge');
    }

    // ══════════════════════════════════════════════════════════════════
    // AJAX: Kalit so'z usuli uchun savol olish
    // POST /signin/secret-question
    // ══════════════════════════════════════════════════════════════════

    protected function sendEmailOtp(User $user): void
    {
        $code = (string) random_int(100000, 999999);

        \App\Models\LoginOtp::where('user_id', $user->id)
            ->where('purpose', 'login_email')
            ->whereNull('consumed_at')
            ->update(['consumed_at' => now()]);

        \App\Models\LoginOtp::create([
            'user_id'    => $user->id,
            'purpose'    => 'login_email',
            'channel'    => 'email',
            'sent_to'    => $user->email,
            'code_hash'  => \Hash::make($code),
            'expires_at' => now()->addMinutes(2),
            'attempts'   => 0,
        ]);

        if (config('app.debug')) {
            Session::put('email_debug_otp', $code);
        }

        try {
            \Mail::raw("Tasdiqlash kodi: {$code}\n\nBu kod 2 daqiqa davomida amal qiladi.", function ($mail) use ($user) {
                $mail->to($user->email)
                    ->subject('Login tasdiqlash kodi — SecureAuth');
            });
        } catch (\Throwable $e) {
            \Log::error('EMAIL OTP ERROR', [
                'user_id' => $user->id,
                'error'   => $e->getMessage(),
            ]);
        }
    }

    public function resendEmail(): RedirectResponse
    {
        $user = $this->pendingUser();
        if (! $user) return redirect()->route('signin');

        $this->sendEmailOtp($user);

        return back()->with('resent', true);
    }

    public function verifyEmail(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = $this->pendingUser();
        if (! $user) return redirect()->route('signin');

        $otp = \App\Models\LoginOtp::where('user_id', $user->id)
            ->where('purpose', 'login_email')
            ->whereNull('consumed_at')
            ->latest()
            ->first();

        if (! $otp || $otp->expires_at->isPast()) {
            return back()->withErrors(['code' => 'Kod muddati tugagan.']);
        }

        if ($otp->attempts >= 5) {
            return back()->withErrors(['code' => 'Urinishlar soni tugagan.']);
        }

        $otp->increment('attempts');

        if (! \Hash::check($request->code, $otp->code_hash)) {
            return back()->withErrors(['code' => 'Kod noto‘g‘ri.']);
        }

        $otp->update(['consumed_at' => now()]);

        $this->markPassed('email');

        return redirect()->route('mfa.challenge');
    }
    public function getSecretQuestion(Request $request): JsonResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return response()->json(['question' => null], 404);
        }

        $factor = $user->securityFactor;

        if (! $factor || empty($factor->secret_question) || empty($factor->secret_answer)) {
            return response()->json(['question' => null], 404);
        }

        $qMap = [
            'pet'     => "Birinchi uy hayvoniningiz nomi?",
            'school'  => "Birinchi maktabingiz nomi?",
            'city'    => "Tug'ilgan shahringiz?",
            'mother'  => "Onangizning qiz familiyasi?",
            'teacher' => "Sevimli o'qituvchingiz ismi?",
            'custom'  => $factor->secret_question_custom ?? 'Maxfiy savolingiz',
        ];

        $question = $qMap[$factor->secret_question] ?? 'Maxfiy savolingiz';

        return response()->json(['question' => $question]);
    }

    // ══════════════════════════════════════════════════════════════════
    // MFA: Kalit so'z qadami tasdiqlash (email login dan keyin)
    // POST /mfa/secret/verify
    // ══════════════════════════════════════════════════════════════════

    public function verifySecretMfa(Request $request): RedirectResponse
    {
        $request->validate([
            'secret_answer' => ['required', 'string', 'max:255'],
        ]);

        $user = $this->pendingUser();

        if (! $user) {
            return redirect()->route('signin');
        }

        $error = $this->checkSecretAnswer($user, $request->input('secret_answer', ''));

        if ($error) {
            Session::put('mfa_step', 'secret');
            return back()->withErrors(['secret_answer' => $error]);
        }

        Session::forget('mfa_step');
        $this->markPassed('secret');

        // Boshqa faktorlar bormi?
        $next = $this->nextFactor();
        if (! $next) {
            return $this->finalize($request, $user);
        }

        return redirect()->route('mfa.challenge');
    }

    // ══════════════════════════════════════════════════════════════════
    // MFA Challenge sahifasi (sms, face, graphical)
    // ══════════════════════════════════════════════════════════════════

    public function challenge(SmsOtpService $sms)
    {
        $user = $this->pendingUser();

        if (! $user) {
            return redirect()->route('signin');
        }

        $factor = $this->nextFactor();

        if (! $factor) {
            return $this->finalize(request(), $user);
        }

        if ($factor === 'email') {
            // Ensure an email OTP exists for this pending user before showing the
            // email challenge view. This avoids sending the OTP too early.
            $this->ensureEmailOtp($user);
            return view('auth.challenges.email');
        }

        if ($factor === 'sms') {
            $this->ensureSmsOtp($user, $sms);
            return view('auth.challenges.sms');
        }

        if ($factor === 'face') {
            return view('auth.challenges.face');
        }

        if ($factor === 'graphical') {
            $image = $user->securityFactor?->graphical_image ?? 'challenge-1.jpg';
            return view('auth.challenges.graphical', compact('image'));
        }

        if ($factor === 'secret') {
            return view('auth.challenges.secret');
        }

        return redirect()->route('signin');
    }

    public function resendSms(SmsOtpService $smsOtpService): RedirectResponse
    {
        $user = $this->pendingUser();
        if (! $user) return redirect()->route('signin');

        $smsOtpService->issue($user);
        return back()->with('status', 'Yangi SMS kod yuborildi.');
    }

    public function verifySms(Request $request): RedirectResponse
    {
        $request->validate(['code' => ['required', 'digits:6']]);

        $user = $this->pendingUser();
        if (! $user) return redirect()->route('signin');

        $otp = LoginOtp::where('user_id', $user->id)
            ->where('purpose', 'login_sms')
            ->whereNull('consumed_at')
            ->latest()
            ->first();

        if (! $otp || $otp->expires_at->isPast()) {
            return back()->withErrors(['code' => 'Kod muddati tugagan.']);
        }

        if ($otp->attempts >= 5) {
            return back()->withErrors(['code' => "Urinishlar soni tugagan."]);
        }

        $otp->increment('attempts');

        if (! Hash::check($request->code, $otp->code_hash)) {
            return back()->withErrors(['code' => "Kod noto'g'ri."]);
        }

        $otp->update(['consumed_at' => now()]);
        $user->securityFactor?->update(['sms_verified_at' => now()]);

        $this->markPassed('sms');
        return redirect()->route('mfa.challenge');
    }

    /**
     * MFA: Yuz qadami (mfa.challenge dan)
     * Bu yerda foydalanuvchi allaqachon aniqlanган (mfa.user_id session da)
     * Descriptor faqat shu foydalanuvchining saqlangan descriptor bilan taqqoslanadi.
     */
    public function verifyFace(Request $request): RedirectResponse
    {
        $request->validate(['descriptor_json' => ['required', 'string']]);

        $user = $this->pendingUser();
        if (! $user) return redirect()->route('signin');

        $storedEncrypted = $user->securityFactor?->face_descriptor;

        if (! $storedEncrypted) {
            // Descriptor yo'q — o'tkazib yuborish
            $this->markPassed('face');
            return redirect()->route('mfa.challenge');
        }

        $error = $this->checkFaceDescriptor($user, $request->descriptor_json);

        if ($error) {
            return back()->withErrors(['descriptor_json' => $error]);
        }

        $this->markPassed('face');
        return redirect()->route('mfa.challenge');
    }

    /**
     * MFA: Kalit so'z qadami (mfa.challenge dan)
     */
    public function verifySecret(Request $request): RedirectResponse
    {
        $request->validate([
            'secret_answer' => ['required', 'string', 'max:255'],
        ]);

        $user = $this->pendingUser();
        if (! $user) return redirect()->route('signin');

        $factor = $user->securityFactor;

        if (! $factor || empty($factor->secret_answer)) {
            $this->markPassed('secret');
            return redirect()->route('mfa.challenge');
        }

        $error = $this->checkSecretAnswer($user, $request->input('secret_answer', ''));

        if ($error) {
            return back()->withErrors(['secret_answer' => $error]);
        }

        $this->markPassed('secret');
        return redirect()->route('mfa.challenge');
    }

    public function verifyGraphical(Request $request): RedirectResponse
    {
        $request->validate([
            'selection_json' => ['nullable', 'string'],
            'points_json'    => ['nullable', 'string'],
        ]);

        $user = $this->pendingUser();
        if (! $user) return redirect()->route('signin');

        $factor          = $user->securityFactor;
        $storedEncrypted = $factor?->graphical_points;

        if (! $storedEncrypted) {
            return back()->withErrors(['selection_json' => 'Rasmli parol sozlanmagan.']);
        }

        $incomingRaw = $request->input('selection_json') ?: $request->input('points_json');

        if (! filled($incomingRaw)) {
            return back()->withErrors(['selection_json' => 'Rasmli maydon tanlanmadi.']);
        }

        $incoming = json_decode($incomingRaw, true);

        try {
            $stored = json_decode(Crypt::decryptString($storedEncrypted), true);
        } catch (\Throwable $e) {
            return back()->withErrors(['selection_json' => "Rasmli parol ma'lumoti o'qilmadi."]);
        }

        if ($this->isRectangle($stored)) {
            $incomingRectangle = $this->normalizeRectangle($incoming);

            if (! $incomingRectangle) {
                return back()->withErrors(['selection_json' => "Tortburchak maydon noto'g'ri tanlandi."]);
            }

            $minScore = $this->resolveGraphicalMinScore((float) ($factor?->graphical_tolerance ?? 0));
            $score    = $this->rectangleOverlapScore($incomingRectangle, $stored);

            if ($score < $minScore) {
                return back()->withErrors([
                    'selection_json' => sprintf(
                        'Rasmli maydon mos kelmadi. Moslik: %.1f%% (kamida %.1f%% kerak).',
                        $score * 100,
                        $minScore * 100
                    ),
                ]);
            }
        } else {
            if (! is_array($incoming) || count($incoming) !== 3) {
                return back()->withErrors(['points_json' => '3 ta nuqta tanlanishi shart.']);
            }

            if (! $this->graphicalMatches($incoming, $stored, (float) ($factor?->graphical_tolerance ?? 0.035))) {
                return back()->withErrors(['points_json' => "Rasmli parol noto'g'ri."]);
            }
        }

        $this->markPassed('graphical');
        return redirect()->route('mfa.challenge');
    }

    public function abort(Request $request): RedirectResponse
    {
        $this->clearMfaSession();
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('signin');
    }

    public function smsSend(Request $request, SmsOtpService $smsOtpService): RedirectResponse
    {
        $data = $request->validate([
            'phone' => ['required', 'regex:/^\+[1-9]\d{9,14}$/'],
        ]);

        $user = User::whereHas('securityFactor', function ($query) use ($data) {
            $query->where('phone', $data['phone'])
                ->where('sms_enabled', true);
        })->first();

        if (! $user || $user->status !== 'active') {
            return back()->withErrors(['phone' => 'Bu raqam uchun SMS orqali kirish mavjud emas.']);
        }

        $smsOtpService->issue($user);

        Session::put('sms_login.user_id', $user->id);
        Session::put('sms_login.phone', $data['phone']);

        return redirect()->route('signin')
            ->with('sms_sent', true)
            ->with('sms_phone', $data['phone']);
    }

    public function smsVerify(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'digits:6'],
            'phone' => ['required', 'regex:/^\+[1-9]\d{9,14}$/'],
        ]);

        $userId = Session::get('sms_login.user_id');
        $phone = Session::get('sms_login.phone');

        if (! $userId || $phone !== $data['phone']) {
            return redirect()->route('signin')->withErrors(['phone' => 'SMS sessiyasi topilmadi.']);
        }

        $user = User::find($userId);

        if (! $user || $user->status !== 'active') {
            Session::forget(['sms_login.user_id', 'sms_login.phone']);
            return redirect()->route('signin')->withErrors(['phone' => 'Hisob faol emas yoki topilmadi.']);
        }

        $otp = LoginOtp::where('user_id', $user->id)
            ->where('purpose', 'login_sms')
            ->whereNull('consumed_at')
            ->latest()
            ->first();

        if (! $otp || $otp->expires_at->isPast()) {
            return back()->withErrors(['code' => 'Kod muddati tugagan.'])->with('sms_sent', true)->with('sms_phone', $data['phone']);
        }

        if ($otp->attempts >= 5) {
            return back()->withErrors(['code' => 'Urinishlar soni tugagan.'])->with('sms_sent', true)->with('sms_phone', $data['phone']);
        }

        $otp->increment('attempts');

        if (! Hash::check($data['code'], $otp->code_hash)) {
            return back()->withErrors(['code' => "Kod noto'g'ri."])->with('sms_sent', true)->with('sms_phone', $data['phone']);
        }

        $otp->update(['consumed_at' => now()]);
        $user->securityFactor?->update(['sms_verified_at' => now()]);

        Auth::login($user);
        $request->session()->regenerate();
        Session::forget(['sms_login.user_id', 'sms_login.phone']);

        return redirect()->intended('/dashboard')->with('status', 'SMS kodi orqali muvaffaqiyatli kirdingiz.');
    }

    // ══════════════════════════════════════════════════════════════════
    // Helpers
    // ══════════════════════════════════════════════════════════════════

    protected function pendingUser(): ?User
    {
        $id = session('mfa.user_id');
        return $id ? User::find($id) : null;
    }

    protected function enabledFactors(User $user): array
    {
        $factors = [];
        $sf = $user->securityFactor;

        // Email OTP har doim majburiy
        if ($user->email) {
            $factors[] = 'email';
        }

        if ($sf?->sms_enabled && filled($sf?->phone)) {
            $factors[] = 'sms';
        }

        if ($sf?->face_enabled && filled($sf?->face_descriptor)) {
            $factors[] = 'face';
        }

        if ($sf?->graphical_enabled && filled($sf?->graphical_points)) {
            $factors[] = 'graphical';
        }

        if (filled($sf?->secret_answer)) {
            $factors[] = 'secret';
        }

        return $factors;
    }

    protected function nextFactor(): ?string
    {
        $pending = session('mfa.pending', []);
        $passed  = session('mfa.passed', []);

        foreach ($pending as $factor) {
            if (! in_array($factor, $passed, true)) {
                return $factor;
            }
        }

        return null;
    }

    protected function markPassed(string $factor): void
    {
        $passed = session('mfa.passed', []);
        if (! in_array($factor, $passed, true)) {
            $passed[] = $factor;
        }
        Session::put('mfa.passed', $passed);
    }

    protected function finalize(Request $request, User $user): RedirectResponse
    {
        Auth::login($user, (bool) session('mfa.remember', false));
        $request->session()->regenerate();
        $this->clearMfaSession();

        return redirect()->intended('/dashboard');
    }

    protected function clearMfaSession(): void
    {
        Session::forget(['mfa.user_id', 'mfa.remember', 'mfa.pending', 'mfa.passed', 'mfa_step']);
    }

    protected function ensureSmsOtp(User $user, SmsOtpService $smsOtpService): void
    {
        $active = LoginOtp::where('user_id', $user->id)
            ->where('purpose', 'login_sms')
            ->whereNull('consumed_at')
            ->latest()
            ->first();

        if (! $active || $active->expires_at->isPast()) {
            $smsOtpService->issue($user);
        }
    }

    protected function ensureEmailOtp(User $user): void
    {
        $active = LoginOtp::where('user_id', $user->id)
            ->where('purpose', 'login_email')
            ->whereNull('consumed_at')
            ->latest()
            ->first();

        if (! $active || $active->expires_at->isPast()) {
            $this->sendEmailOtp($user);
        }
    }

    /**
     * Foydalanuvchining saqlangan face_descriptor bilan taqqoslash.
     * Xato bo'lsa — xato xabarini qaytaradi, aks holda null.
     */
    protected function checkFaceDescriptor(User $user, string $descriptorJson): ?string
    {
        $storedEncrypted = $user->securityFactor?->face_descriptor;

        if (! $storedEncrypted) {
            return null; // Descriptor saqlangan emas — o'tkazib yuborish
        }

        $incoming = json_decode($descriptorJson, true);

        if (! is_array($incoming) || count($incoming) !== 128) {
            return "Kameradan olingan yuz ma'lumoti xato (128 o'lcham kerak).";
        }

        try {
            $stored = json_decode(Crypt::decryptString($storedEncrypted), true);
        } catch (\Throwable $e) {
            \Log::error('FACE_DECRYPT_ERROR', ['user_id' => $user->id, 'error' => $e->getMessage()]);
            return "Bazadagi yuz ma'lumoti o'qilmadi.";
        }

        if (! is_array($stored) || count($stored) !== 128) {
            return "Bazadagi yuz ma'lumoti buzilgan.";
        }

        $incoming = array_map('floatval', $incoming);
        $stored   = array_map('floatval', $stored);

        $distance = $this->faceDistance($incoming, $stored);

        \Log::info('FACE_LOGIN_DISTANCE', [
            'user_id'  => $user->id,
            'distance' => round($distance, 4),
            'result'   => $distance <= 0.38 ? 'PASS' : 'FAIL',
        ]);

        if ($distance > 0.38) {
            return sprintf("Yuz mos kelmadi. Bu hisob egasi emas (d=%.3f). Boshqa usul tanlang.", $distance);
        }

        return null;
    }

    /**
     * Kalit so'z javobini tekshirish.
     * Xato bo'lsa — xato xabarini qaytaradi, aks holda null.
     */
    protected function checkSecretAnswer(User $user, string $answer): ?string
    {
        $factor = $user->securityFactor;

        if (! $factor || empty($factor->secret_answer)) {
            return null; // Savol saqlangan emas — o'tkazib yuborish
        }

        $incoming = mb_strtolower(trim($answer));
        $stored   = mb_strtolower(trim($factor->secret_answer));

        if (! hash_equals($stored, $incoming)) {
            return "Javob noto'g'ri. Qayta urinib ko'ring.";
        }

        return null;
    }

    protected function faceDistance(array $a, array $b): float
    {
        $sum = 0;
        foreach ($a as $i => $v) {
            $sum += ($v - ($b[$i] ?? 0)) ** 2;
        }
        return sqrt($sum);
    }

    protected function graphicalMatches(array $incoming, array $stored, float $tolerance): bool
    {
        if (count($incoming) !== count($stored)) return false;

        foreach ($incoming as $i => $point) {
            $dx = ((float) $point['x']) - ((float) $stored[$i]['x']);
            $dy = ((float) $point['y']) - ((float) $stored[$i]['y']);
            if (sqrt(($dx ** 2) + ($dy ** 2)) > $tolerance) return false;
        }

        return true;
    }

    protected function isRectangle(mixed $value): bool
    {
        return $this->normalizeRectangle($value) !== null;
    }

    protected function normalizeRectangle(mixed $value): ?array
    {
        if (! is_array($value)) return null;
        foreach (['x', 'y', 'width', 'height'] as $key) {
            if (! array_key_exists($key, $value) || ! is_numeric($value[$key])) return null;
        }

        $x = (float) $value['x'];
        $y = (float) $value['y'];
        $w = (float) $value['width'];
        $h = (float) $value['height'];

        if ($x < 0 || $y < 0 || $w <= 0 || $h <= 0) return null;
        if (($x + $w) > 1 || ($y + $h) > 1) return null;

        return ['x' => round($x,4), 'y' => round($y,4), 'width' => round($w,4), 'height' => round($h,4)];
    }

    protected function rectangleOverlapScore(array $a, array $b): float
    {
        $ax2 = $a['x'] + $a['width'];
        $ay2 = $a['y'] + $a['height'];
        $bx2 = $b['x'] + $b['width'];
        $by2 = $b['y'] + $b['height'];

        $iw = max(0.0, min($ax2,$bx2) - max($a['x'],$b['x']));
        $ih = max(0.0, min($ay2,$by2) - max($a['y'],$b['y']));
        $intersection = $iw * $ih;

        if ($intersection <= 0) return 0.0;

        $union = $a['width'] * $a['height'] + $b['width'] * $b['height'] - $intersection;
        return $union <= 0 ? 0.0 : $intersection / $union;
    }

    protected function resolveGraphicalMinScore(float $storedTolerance): float
    {
        if ($storedTolerance < 0.2) return 0.55;
        return max(0.35, min($storedTolerance, 0.95));
    }
}
