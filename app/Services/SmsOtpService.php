<?php

namespace App\Services;

use App\Models\LoginOtp;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class SmsOtpService
{
    public function issue(User $user): LoginOtp
    {
        // Eski aktiv OTPlarni tozalash
        LoginOtp::where('user_id', $user->id)
            ->where('purpose', 'login_sms')
            ->whereNull('consumed_at')
            ->delete();

        $code = (string) random_int(100000, 999999);

        $otp = LoginOtp::create([
            'user_id'    => $user->id,
            'purpose'    => 'login_sms',
            'channel'    => 'sms',
            'sent_to'    => $user->securityFactor?->phone ?? '',
            'code_hash'  => Hash::make($code),
            'expires_at' => now()->addMinutes(2),
            'attempts'   => 0,
        ]);

        $this->deliver($user, $code);

        return $otp;
    }

    protected function deliver(User $user, string $code): void
    {
        $phone = $user->securityFactor?->phone;

        if (empty($phone)) {
            Log::warning('SmsOtpService: Telefon raqami yo\'q', ['user_id' => $user->id]);
            return;
        }

        $token = config('services.devsms.token', env('DEVSMS_TOKEN'));
        $from  = config('services.devsms.from', env('DEVSMS_FROM', 'SecureApp'));

        // DevSMS yuborish
        if ($token) {
            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $token,
                    'Content-Type'  => 'application/json',
                    'Accept'        => 'application/json',
                ])->timeout(10)->post('https://devsms.uz/api/send_sms.php', [
                    'phone'   => $phone,
                    'message' => "Tasdiqlash kodi: {$code}. Amal qilish vaqti: 2 daqiqa.",
                    'from'    => $from,
                ]);

                $result = $response->json();

                Log::info('DevSMS yuborildi', [
                    'user_id' => $user->id,
                    'phone'   => $phone,
                    'status'  => $result['status'] ?? 'unknown',
                    'message' => $result['message'] ?? '',
                    'http'    => $response->status(),
                ]);

                // Debug rejimida kodni session ga saqlaymiz (test uchun)
                if (config('app.debug')) {
                    session()->flash('fake_otp', $code);
                }

                return;

            } catch (\Exception $e) {
                Log::error('DevSMS xatosi', [
                    'user_id' => $user->id,
                    'phone'   => $phone,
                    'error'   => $e->getMessage(),
                ]);
            }
        }

        // DevSMS sozlanmagan yoki xato — debug rejimda kodni ko'rsatamiz
        Log::info('SMS (FAKE/DEBUG)', [
            'user_id' => $user->id,
            'phone'   => $phone,
            'code'    => $code,
        ]);

        if (config('app.debug')) {
            session()->flash('fake_otp', $code);
        }
    }
}
