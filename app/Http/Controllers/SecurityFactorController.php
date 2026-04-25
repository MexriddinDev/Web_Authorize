<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\View\View;

class SecurityFactorController extends Controller
{
    public function edit(Request $request): View
    {
        $factor = $request->user()->securityFactor()->firstOrCreate();

        return view('security.factors', compact('factor'));
    }

    public function updateSms(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'phone' => ['nullable', 'regex:/^\+[1-9]\d{9,14}$/'],
            'sms_enabled' => ['nullable', 'boolean'],
        ]);

        $factor = $request->user()->securityFactor()->firstOrCreate();

        $factor->update([
            'phone' => $data['phone'] ?? null,
            'sms_enabled' => (bool) ($data['sms_enabled'] ?? false),
        ]);

        return back()->with('status', 'SMS omili saqlandi.');
    }

    public function enrollFace(Request $request): RedirectResponse
    {
        $request->validate([
            'descriptor_json' => ['required', 'string'],
        ]);

        $descriptor = json_decode($request->descriptor_json, true);

        if (! is_array($descriptor) || count($descriptor) !== 128) {
            return back()->withErrors(['descriptor_json' => 'Yuz descriptor xato.']);
        }

        $request->user()->securityFactor()->updateOrCreate([], [
            'face_enabled' => true,
            'face_descriptor' => Crypt::encryptString(
                json_encode(array_map('floatval', $descriptor))
            ),
        ]);

        return back()->with('status', 'Yuz omili saqlandi.');
    }

    public function removeFace(Request $request): RedirectResponse
    {
        $request->user()->securityFactor()->updateOrCreate([], [
            'face_enabled' => false,
            'face_descriptor' => null,
        ]);

        return back()->with('status', 'Yuz omili o‘chirildi.');
    }

    public function saveGraphical(Request $request): RedirectResponse
    {
        $request->validate([
            'points_json' => ['required', 'string'],
            'graphical_image' => ['required', 'string', 'max:255'],
        ]);

        $points = json_decode($request->points_json, true);

        if (! is_array($points) || count($points) !== 3) {
            return back()->withErrors(['points_json' => '3 ta nuqta tanlanishi shart.']);
        }

        foreach ($points as $point) {
            if (! isset($point['x'], $point['y'])) {
                return back()->withErrors(['points_json' => 'Nuqta format xato.']);
            }

            if ($point['x'] < 0 || $point['x'] > 1 || $point['y'] < 0 || $point['y'] > 1) {
                return back()->withErrors(['points_json' => 'Nuqta qiymatlari xato.']);
            }
        }

        $request->user()->securityFactor()->updateOrCreate([], [
            'graphical_enabled' => true,
            'graphical_image' => $request->graphical_image,
            'graphical_points' => Crypt::encryptString(json_encode($points)),
        ]);

        return back()->with('status', 'Rasmli parol saqlandi.');
    }

    public function removeGraphical(Request $request): RedirectResponse
    {
        $request->user()->securityFactor()->updateOrCreate([], [
            'graphical_enabled' => false,
            'graphical_points' => null,
        ]);

        return back()->with('status', 'Rasmli parol o‘chirildi.');
    }

    public function updateSecret(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'secret_question' => ['nullable', 'string', 'in:pet,school,city,mother,teacher,custom'],
            'secret_question_custom' => ['nullable', 'string', 'max:255'],
            'secret_answer' => ['nullable', 'string', 'max:255'],
        ]);

        if (filled($data['secret_answer'] ?? null) && blank($data['secret_question'] ?? null)) {
            return back()->withErrors(['secret_question' => 'Maxfiy savolni tanlang.']);
        }

        if (($data['secret_question'] ?? null) === 'custom' && blank($data['secret_question_custom'] ?? null)) {
            return back()->withErrors(['secret_question_custom' => 'O‘z savolingizni kiriting.']);
        }

        $secretAnswer = filled($data['secret_answer'] ?? null)
            ? mb_strtolower(trim((string) $data['secret_answer']))
            : null;

        $request->user()->securityFactor()->updateOrCreate([], [
            'secret_question' => $secretAnswer ? ($data['secret_question'] ?? null) : null,
            'secret_question_custom' => $secretAnswer && ($data['secret_question'] ?? null) === 'custom'
                ? trim((string) ($data['secret_question_custom'] ?? ''))
                : null,
            'secret_answer' => $secretAnswer,
        ]);

        return back()->with('status', $secretAnswer ? 'Kalit so‘z omili saqlandi.' : 'Kalit so‘z omili tozalandi.');
    }

    public function removeSecret(Request $request): RedirectResponse
    {
        $request->user()->securityFactor()->updateOrCreate([], [
            'secret_question' => null,
            'secret_question_custom' => null,
            'secret_answer' => null,
        ]);

        return back()->with('status', 'Kalit so‘z omili o‘chirildi.');
    }
}
