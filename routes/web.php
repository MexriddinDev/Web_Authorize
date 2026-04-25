<?php

use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Auth\MultiFactorLoginController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SecurityFactorController;
use Illuminate\Support\Facades\Route;

// ── Login sahifasi ────────────────────────────────────────────────────
Route::get('/', [MultiFactorLoginController::class, 'create'])
    ->middleware('guest')
    ->name('signin');

Route::post('/signin', [MultiFactorLoginController::class, 'store'])
    ->middleware('guest')
    ->name('signin.store');

// AJAX: Kalit so'z usuli uchun savol olish
Route::post('/signin/secret-question', [MultiFactorLoginController::class, 'getSecretQuestion'])
    ->middleware('guest')
    ->name('signin.secret.question');

// ── MFA qadamlari ─────────────────────────────────────────────────────
Route::middleware('guest')->prefix('mfa')->name('mfa.')->group(function () {
    // Challenge sahifasi (sms / face / graphical / secret)
    Route::get('/challenge', [MultiFactorLoginController::class, 'challenge'])
        ->name('challenge');

    // SMS OTP
    Route::post('/sms/verify', [MultiFactorLoginController::class, 'verifySms'])
        ->name('sms.verify');
    Route::post('/sms/resend', [MultiFactorLoginController::class, 'resendSms'])
        ->name('sms.resend');

    // Yuz
    Route::post('/face/verify', [MultiFactorLoginController::class, 'verifyFace'])
        ->name('face.verify');

    // Kalit so'z (MFA challenge dan)
    Route::post('/secret/verify', [MultiFactorLoginController::class, 'verifySecret'])
        ->name('secret.verify');

    // Kalit so'z (login sahifasidagi maxsus qadam — email/parol keyin)
    Route::post('/secret/verify-mfa', [MultiFactorLoginController::class, 'verifySecretMfa'])
        ->name('secret.verify-mfa');

    // Email OTP
    Route::post('/email/verify', [MultiFactorLoginController::class, 'verifyEmail'])
        ->name('email.verify');
    Route::post('/email/resend', [MultiFactorLoginController::class, 'resendEmail'])
        ->name('email.resend');

    // Rasmli parol
    Route::post('/graphical/verify', [MultiFactorLoginController::class, 'verifyGraphical'])
        ->name('graphical.verify');

    // MFA ni bekor qilish
    Route::post('/abort', [MultiFactorLoginController::class, 'abort'])
        ->name('abort');


});

// ── SMS login (parolsiz) ──────────────────────────────────────────────
Route::post('/sms-login/send', [MultiFactorLoginController::class, 'smsSend'])
    ->middleware('guest')
    ->name('sms.login.send');

Route::post('/sms-login/verify', [MultiFactorLoginController::class, 'smsVerify'])
    ->middleware('guest')
    ->name('sms.login.verify');

// ── Google OAuth ──────────────────────────────────────────────────────
// Login ham, register ham — callback da avtomatik ajratiladi
Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect'])
    ->middleware('guest')
    ->name('social.redirect');

Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])
    ->middleware('guest')
    ->name('social.callback');
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/settings/security', [SecurityFactorController::class, 'edit'])
        ->name('settings.security');
    Route::get('/security/factors', [SecurityFactorController::class, 'edit'])
        ->name('security.factors.edit');

    Route::post('/security/factors/sms', [SecurityFactorController::class, 'updateSms'])
        ->name('security.factors.sms');
    Route::post('/security/factors/face', [SecurityFactorController::class, 'enrollFace'])
        ->name('security.factors.face');
    Route::delete('/security/factors/face', [SecurityFactorController::class, 'removeFace'])
        ->name('security.factors.face.delete');
    Route::post('/security/factors/graphical', [SecurityFactorController::class, 'saveGraphical'])
        ->name('security.factors.graphical');
    Route::delete('/security/factors/graphical', [SecurityFactorController::class, 'removeGraphical'])
        ->name('security.factors.graphical.delete');
    Route::post('/security/factors/secret', [SecurityFactorController::class, 'updateSecret'])
        ->name('security.factors.secret');
    Route::delete('/security/factors/secret', [SecurityFactorController::class, 'removeSecret'])
        ->name('security.factors.secret.delete');

    Route::resource('courses', CourseController::class)->except(['show']);

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/role', [UserManagementController::class, 'updateRole'])->name('users.role');
        Route::patch('/users/{user}/status', [UserManagementController::class, 'updateStatus'])->name('users.status');
    });
});
