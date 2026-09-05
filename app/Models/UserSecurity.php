<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserSecurity extends Model
{
    protected $fillable = [
        'suspicious_attempts',
        'is_suspended',
        'is_blocked',
        'suspended_at',
        'blocked_at'
    ];

    protected function casts(): array
    {
        return [
            'is_suspended' => 'boolean',
            'is_blocked' => 'boolean',
            'suspended_at' => 'datetime',
            'blocked_at' => 'datetime'
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
