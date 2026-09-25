<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Conversation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'instagram_account_id',
        'external_id',
        'participant_external_id',
        'participant_username',
        'participant_name',
        'participant_profile_picture',
        'status',
        'last_message_at',
        'last_message_preview',
        'unread_count',
        'metadata',
    ];

    protected $hidden = [
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
            'unread_count' => 'integer',
            'metadata' => 'array',
        ];
    }

    public function instagramAccount()
    {
        return $this->belongsTo(
            InstagramAccount::class,
            'instagram_account_id'
        );
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function latestMessage()
    {
        return $this->hasOne(Message::class, 'conversation_id')
            ->latestOfMany('id');
    }
}
