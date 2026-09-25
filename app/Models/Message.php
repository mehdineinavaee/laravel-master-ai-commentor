<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'conversation_id',
        'instagram_account_id',
        'external_id',
        'sender_external_id',
        'recipient_external_id',
        'direction',
        'type',
        'body',
        'media_url',
        'status',
        'is_from_webhook',
        'sent_at',
        'delivered_at',
        'read_at',
        'metadata',
    ];

    protected $hidden = [
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'is_from_webhook' => 'boolean',
            'sent_at' => 'datetime',
            'delivered_at' => 'datetime',
            'read_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    public function conversation()
    {
        return $this->belongsTo(
            Conversation::class
        );
    }

    public function instagramAccount()
    {
        return $this->belongsTo(
            InstagramAccount::class,
            'instagram_account_id'
        );
    }
}
