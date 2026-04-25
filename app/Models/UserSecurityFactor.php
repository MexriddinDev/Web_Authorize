<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserSecurityFactor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'phone',
        'sms_enabled',
        'sms_verified_at',
        'face_enabled',
        'face_descriptor',
        'graphical_enabled',
        'graphical_image',
        'graphical_points',
        'graphical_tolerance',
        'secret_question',
        'secret_question_custom',
        'secret_answer',
    ];

    protected function casts(): array
    {
        return [
            'sms_enabled' => 'boolean',
            'sms_verified_at' => 'datetime',
            'face_enabled' => 'boolean',
            'graphical_enabled' => 'boolean',
            'graphical_tolerance' => 'float',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
