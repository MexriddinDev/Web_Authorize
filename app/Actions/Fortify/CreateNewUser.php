<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    public function create(array $input): User
    {
        $validator = Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => $this->passwordRules(),
            'sms_phone' => ['nullable', 'regex:/^\+[1-9]\d{9,14}$/'],
            'face_descriptor_json' => ['nullable', 'string'],
            'graphical_area_json' => ['nullable', 'string'],
            'graphical_match_percent' => ['nullable', 'numeric', 'min:35', 'max:95'],
            'secret_question' => ['nullable', 'string', 'in:pet,school,city,mother,teacher,custom'],
            'secret_question_custom' => ['nullable', 'string', 'max:255'],
            'secret_answer' => ['nullable', 'string', 'max:255'],
        ]);

        $validator->after(function ($validator) use ($input) {
            $faceDescriptorJson = $input['face_descriptor_json'] ?? null;
            if (filled($faceDescriptorJson) && $this->normalizeDescriptor($faceDescriptorJson) === null) {
                $validator->errors()->add('face_descriptor_json', 'Yuz ma’lumoti noto‘g‘ri.');
            }

            $graphicalAreaJson = $input['graphical_area_json'] ?? null;
            if (filled($graphicalAreaJson) && $this->normalizeGraphicalArea($graphicalAreaJson) === null) {
                $validator->errors()->add('graphical_area_json', 'Rasmli maydon noto‘g‘ri.');
            }

            if (filled($input['secret_answer'] ?? null) && blank($input['secret_question'] ?? null)) {
                $validator->errors()->add('secret_question', 'Maxfiy savolni tanlang.');
            }

            if (($input['secret_question'] ?? null) === 'custom' && blank($input['secret_question_custom'] ?? null)) {
                $validator->errors()->add('secret_question_custom', 'O‘z savolingizni kiriting.');
            }
        });

        $validator->validate();

        $smsPhone = $input['sms_phone'] ?? null;
        $smsEnabled = filled($smsPhone);
        $faceDescriptor = $this->normalizeDescriptor($input['face_descriptor_json'] ?? null);
        $graphicalArea = $this->normalizeGraphicalArea($input['graphical_area_json'] ?? null);
        $graphicalEnabled = $graphicalArea !== null;
        $secretQuestion = $input['secret_question'] ?? null;
        $secretAnswer = filled($input['secret_answer'] ?? null)
            ? mb_strtolower(trim((string) $input['secret_answer']))
            : null;

        $graphicalThreshold = ((float) ($input['graphical_match_percent'] ?? 60)) / 100;
        $graphicalThreshold = max(0.35, min($graphicalThreshold, 0.95));

        $user = User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'phone' => $input['phone'] ?? null,
            'password' => Hash::make($input['password']),
            'status' => 'active',
        ]);

        $user->securityFactor()->updateOrCreate([], [
            'phone' => $smsPhone,
            'sms_enabled' => $smsEnabled && filled($smsPhone),
            'sms_verified_at' => null,
            'face_enabled' => $faceDescriptor !== null,
            'face_descriptor' => $faceDescriptor !== null
                ? Crypt::encryptString(json_encode($faceDescriptor))
                : null,
            'graphical_enabled' => $graphicalEnabled,
            'graphical_image' => $graphicalEnabled ? 'challenge-1.jpg' : null,
            'graphical_points' => $graphicalEnabled
                ? Crypt::encryptString(json_encode($graphicalArea))
                : null,
            'graphical_tolerance' => $graphicalEnabled ? $graphicalThreshold : 0.60,
            'secret_question' => $secretAnswer ? $secretQuestion : null,
            'secret_question_custom' => $secretAnswer && $secretQuestion === 'custom'
                ? trim((string) ($input['secret_question_custom'] ?? ''))
                : null,
            'secret_answer' => $secretAnswer,
        ]);

        $user->assignRole('student');

        return $user;
    }

    protected function normalizeDescriptor(?string $json): ?array
    {
        if (! filled($json)) {
            return null;
        }

        $descriptor = json_decode($json, true);

        if (! is_array($descriptor) || count($descriptor) !== 128) {
            return null;
        }

        $descriptor = array_map('floatval', $descriptor);

        foreach ($descriptor as $value) {
            if (! is_finite($value)) {
                return null;
            }
        }

        return $descriptor;
    }

    protected function normalizeGraphicalArea(?string $json): ?array
    {
        if (! filled($json)) {
            return null;
        }

        $area = json_decode($json, true);

        if (! is_array($area)) {
            return null;
        }

        foreach (['x', 'y', 'width', 'height'] as $key) {
            if (! array_key_exists($key, $area) || ! is_numeric($area[$key])) {
                return null;
            }
        }

        $x = (float) $area['x'];
        $y = (float) $area['y'];
        $width = (float) $area['width'];
        $height = (float) $area['height'];

        if ($x < 0 || $y < 0 || $width <= 0 || $height <= 0) {
            return null;
        }

        if (($x + $width) > 1 || ($y + $height) > 1) {
            return null;
        }

        return [
            'x' => round($x, 4),
            'y' => round($y, 4),
            'width' => round($width, 4),
            'height' => round($height, 4),
        ];
    }
}
