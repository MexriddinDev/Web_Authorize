<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Notifications\Notification;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use App\Models\UserSecurityFactor;


class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, TwoFactorAuthenticatable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
        ];
    }

    public function courses()
    {
        return $this->hasMany(Course::class, 'teacher_id');
    }


    public function securityFactor()
    {
        return $this->hasOne(UserSecurityFactor::class);
    }

    public function routeNotificationForVonage(Notification $notification): string
    {
        return $this->securityFactor?->phone ?? $this->phone ?? '';
    }

    protected static function booted(): void
    {
        static::created(function (User $user) {
            $user->securityFactor()->firstOrCreate();
        });
    }
    public function socialAccounts()
    {
        return $this->hasMany(SocialAccount::class);
    }

}
