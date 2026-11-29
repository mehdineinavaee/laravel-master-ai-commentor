<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InstagramAccount extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'owner_user_id',
        'provider',
        'external_id',
        'username',
        'display_name',
        'profile_picture',
        'status',
        'access_token',
        'token_expires_at',
        'provider_data',
        'connected_at',
        'last_synced_at',
        'auto_reply',
    ];

    protected $hidden = [
        'access_token',
        'provider_data',
    ];

    protected function casts(): array
    {
        return [
            'access_token' => 'encrypted',
            'provider_data' => 'array',
            'token_expires_at' => 'datetime',
            'connected_at' => 'datetime',
            'last_synced_at' => 'datetime',
            'auto_reply' => 'boolean',
        ];
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'instagram_account_user'
        )
            ->using(InstagramAccountUser::class)
            ->withPivot(['id', 'role', 'deleted_at'])
            ->wherePivotNull('deleted_at')
            ->withTimestamps();
    }

    public function conversations()
    {
        return $this->hasMany(
            Conversation::class,
            'instagram_account_id'
        );
    }

    public function messages()
    {
        return $this->hasMany(
            Message::class,
            'instagram_account_id'
        );
    }
}
