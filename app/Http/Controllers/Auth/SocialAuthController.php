<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\SocialAccount;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    /**
     * Google OAuth sahifasiga yo'naltirish
     */
    public function redirect(string $provider): RedirectResponse
    {
        abort_unless($provider === 'google', 404);

        return Socialite::driver($provider)->redirect();
    }

    /**
     * Google OAuth callback
     * - Login yoki register bo'lsin — har ikki holda dashboard ga yo'naltiriladi
     * - Bildirishnoma: yangi hisob yaratilsa email yuboriladi
     * - MFA yoqilgan bo'lsa → mfa.challenge ga
     */
    public function callback(string $provider): RedirectResponse
    {
        abort_unless($provider === 'google', 404);

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Throwable $e) {
            return redirect()->route('signin')
                ->with('google_error', "Google orqali kirish muvaffaqiyatsiz bo'ldi. Qayta urinib ko'ring.");
        }

        // Email bo'lishi shart
        if (empty($socialUser->getEmail())) {
            return redirect()->route('signin')
                ->with('google_error', "Google hisobidan email olinmadi.");
        }

        $isNew = false;

        $account = SocialAccount::where('provider', $provider)
            ->where('provider_id', $socialUser->getId())
            ->with('user')
            ->first();

        $user = $account?->user ?? User::where('email', $socialUser->getEmail())->first();

        if (! $user) {
            $user = User::create([
                'name'              => $socialUser->getName() ?? $socialUser->getNickname() ?? 'Google User',
                'email'             => $socialUser->getEmail(),
                'password'          => Hash::make(Str::random(32)),
                'status'            => 'active',
            ]);

            $user->forceFill([
                'email_verified_at' => now(),
            ])->save();

            $isNew = true;
            $this->sendWelcomeNotification($user);
        }

        $user->socialAccounts()->updateOrCreate(
            [
                'provider' => $provider,
                'provider_id' => $socialUser->getId(),
            ],
            [
                'avatar' => $socialUser->getAvatar(),
            ]
        );

        if ($user->status !== 'active') {
            return redirect()->route('signin')
                ->with('google_error', "Hisob faol emas. Administrator bilan bog'laning.");
        }

        // MFA faktorlar bormi?
        $factors = $this->enabledMfaFactors($user);

        if (! empty($factors)) {
            // MFA session ga yozib MFA challenge ga yo'naltirish
            session([
                'mfa.user_id' => $user->id,
                'mfa.remember' => false,
                'mfa.pending' => $factors,
                'mfa.passed'  => [],
            ]);

            return redirect()->route('mfa.challenge')
                ->with('status', $isNew
                    ? "Google orqali hisob yaratildi. MFA tasdiqlang."
                    : "Google orqali kirdingiz. MFA tasdiqlang."
                );
        }

        // To'g'ridan dashboard ga
        Auth::login($user, false);
        request()->session()->regenerate();

        return redirect()->intended('/dashboard')
            ->with('status', $isNew
                ? "Xush kelibsiz! Google orqali yangi hisob yaratildi."
                : "Xush kelibsiz! Google orqali kirdingiz."
            );
    }

    /**
     * Foydalanuvchining MFA faktorlarini olish
     */
    protected function enabledMfaFactors(User $user): array
    {
        $factor  = $user->securityFactor()->firstOrCreate();
        $factors = [];

        if ($factor->sms_enabled && ! empty($factor->phone)) {
            $factors[] = 'sms';
        }

        if ($factor->face_enabled && ! empty($factor->face_descriptor)) {
            $factors[] = 'face';
        }

        if ($factor->graphical_enabled && ! empty($factor->graphical_points)) {
            $factors[] = 'graphical';
        }

        if (! empty($factor->secret_question) && ! empty($factor->secret_answer)) {
            $factors[] = 'secret';
        }

        return $factors;
    }

    /**
     * Yangi Google hisob uchun xush kelibsiz email
     */
    protected function sendWelcomeNotification(User $user): void
    {
        try {
            // Agar WelcomeNotification mavjud bo'lsa yuborish
            if (class_exists(\App\Notifications\WelcomeNotification::class)) {
                $user->notify(new \App\Notifications\WelcomeNotification());
            } else {
                // Oddiy mail
                \Illuminate\Support\Facades\Mail::to($user->email)->send(
                    new \App\Mail\WelcomeMail($user)
                );
            }
        } catch (\Throwable $e) {
            // Bildirishnoma yuborilmasa ham login davom etadi
            \Log::warning('GOOGLE_WELCOME_NOTIFICATION_FAILED', [
                'user_id' => $user->id,
                'error'   => $e->getMessage(),
            ]);
        }
    }
}
