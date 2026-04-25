<?php

// =====================================================================
// app/Actions/Fortify/PasswordValidationRules.php
// MAVJUD FAYLNI SHU TRAIT BILAN ALMASHTIRING yoki yangilang.
// =====================================================================

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Ramsey\Uuid\Rfc4122\Validator;

trait PasswordValidationRules
{
    /**
     * Parol qoidalari:
     * - Kamida 10 ta belgi
     * - Kamida 2 ta katta harf (A-Z)
     * - Kamida 2 ta kichik harf (a-z)
     * - Kamida 1 ta raqam (0-9)
     * - Kamida 1 ta maxsus belgi (!@#$%...)
     *
     * @return array<int, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    protected function passwordRules(): array
    {
        return [
            'required',
            'string',
            'confirmed',
            Password::min(10)
                ->mixedCase()   // katta + kichik harf
                ->numbers()     // raqam
                ->symbols(),    // maxsus belgi
            // Qo'shimcha custom qoidalar:
            function (string $attribute, mixed $value, \Closure $fail) {
                // Kamida 2 ta katta harf
                if (preg_match_all('/[A-Z]/', $value) < 2) {
                    $fail('Parolda kamida 2 ta katta harf (A-Z) bo\'lishi shart.');
                }
                // Kamida 2 ta kichik harf
                if (preg_match_all('/[a-z]/', $value) < 2) {
                    $fail('Parolda kamida 2 ta kichik harf (a-z) bo\'lishi shart.');
                }
            },
        ];
    }




public function create(array $input): User
{

    Validator::make($input, [
        'name'     => ['required', 'string', 'max:255'],
        'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'password' => $this->passwordRules(),
    ])->validate();

    $user = User::create([
        'name'     => $input['name'],
        'email'    => $input['email'],
        'password' => Hash::make($input['password']),
        'status'   => 'active',
    ]);

    $user->assignRole('student');

    // SMS omilni darhol yoqish (agar register + SMS usuli tanlansa)
    if (! empty($input['sms_phone'])) {
        $user->securityFactor()->updateOrCreate([], [
            'phone'       => $input['sms_phone'],
            'sms_enabled' => true,
        ]);
    }

    // Yuz omilini saqlash (agar register + Yuz usuli tanlansa)
    if (! empty($input['face_descriptor_json'])) {
        $descriptor = json_decode($input['face_descriptor_json'], true);
        if (is_array($descriptor) && count($descriptor) === 128) {
            $user->securityFactor()->updateOrCreate([], [
                'face_enabled'    => true,
                'face_descriptor' => encrypt(json_encode(array_map('floatval', $descriptor))),
            ]);
        }
    }

    return $user;
}}
