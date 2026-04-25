<?php

use App\Http\Controllers\Auth\ApiTokenController;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/sanctum/token', [ApiTokenController::class, 'issue'])->middleware('guest');

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/me', function (Request $request) {
        return $request->user()->load('roles');
    });

    Route::get('/courses', function (Request $request) {
        $user = $request->user();

        if ($user->hasRole('admin')) {
            return Course::with('teacher:id,name,email')->get();
        }

        if ($user->hasRole('teacher')) {
            return Course::with('teacher:id,name,email')
                ->where('teacher_id', $user->id)
                ->get();
        }

        return Course::with('teacher:id,name,email')
            ->where('is_active', true)
            ->get();
    })->middleware('ability:courses.view');
});
