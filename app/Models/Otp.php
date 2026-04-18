<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Otp extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'otp',
        'type',
        'is_used',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'is_used' => 'boolean',
        ];
    }

    // Check if OTP is expired
    public function isExpired()
    {
        return $this->expires_at < now();
    }

    // Check if OTP is valid
    public function isValid()
    {
        return !$this->is_used && !$this->isExpired();
    }
}