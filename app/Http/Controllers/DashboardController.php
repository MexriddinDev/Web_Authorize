<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        if ($user->hasRole('admin')) {
            $courses = Course::with('teacher')->latest()->take(5)->get();
        } elseif ($user->hasRole('teacher')) {
            $courses = Course::with('teacher')
                ->where('teacher_id', $user->id)
                ->latest()
                ->take(5)
                ->get();
        } else {
            $courses = Course::with('teacher')
                ->where('is_active', true)
                ->latest()
                ->take(5)
                ->get();
        }

        $factor = $user->securityFactor()->firstOrCreate();
        $enabledFactors = collect([
            [
                'key' => 'sms',
                'label' => 'SMS OTP',
                'enabled' => $factor->sms_enabled && filled($factor->phone),
                'meta' => $factor->phone ?: 'Telefon raqami biriktirilmagan',
            ],
            [
                'key' => 'face',
                'label' => 'Yuz biometrik',
                'enabled' => $factor->face_enabled && filled($factor->face_descriptor),
                'meta' => $factor->face_enabled ? 'Biometrik profil saqlangan' : 'Kamera orqali sozlanadi',
            ],
            [
                'key' => 'graphical',
                'label' => 'Rasmli parol',
                'enabled' => $factor->graphical_enabled && filled($factor->graphical_points),
                'meta' => $factor->graphical_enabled ? ($factor->graphical_image ?: 'challenge-1.jpg') : 'Vizual kirish omili o‘chiq',
            ],
            [
                'key' => 'secret',
                'label' => 'Kalit so‘z',
                'enabled' => filled($factor->secret_question) && filled($factor->secret_answer),
                'meta' => $factor->secret_question_custom ?: 'Maxfiy savol-javob',
            ],
        ]);

        $recentSessions = DB::table('sessions')
            ->where('user_id', $user->id)
            ->orderByDesc('last_activity')
            ->limit(5)
            ->get()
            ->map(function ($session) {
                return [
                    'ip' => $session->ip_address ?: 'IP noma’lum',
                    'agent' => str($session->user_agent ?: 'Brauzer noma’lum')->limit(42),
                    'last_seen' => now()->subSeconds(max(0, now()->timestamp - (int) $session->last_activity))->diffForHumans(),
                ];
            });

        $stats = [
            'courses_total' => $user->hasRole('admin')
                ? Course::count()
                : ($user->hasRole('teacher')
                    ? Course::where('teacher_id', $user->id)->count()
                    : Course::where('is_active', true)->count()),
            'users_total' => User::count(),
            'security_score' => (int) round(($enabledFactors->where('enabled', true)->count() / max(1, $enabledFactors->count())) * 100),
            'active_today' => DB::table('sessions')
                ->whereNotNull('user_id')
                ->where('last_activity', '>=', now()->subDay()->timestamp)
                ->count(),
        ];

        return view('dashboard', [
            'courses' => $courses,
            'enabledFactors' => $enabledFactors,
            'recentSessions' => $recentSessions,
            'stats' => $stats,
        ]);
    }
}
