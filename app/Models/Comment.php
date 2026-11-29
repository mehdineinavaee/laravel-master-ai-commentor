<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'instagram_account_id',
        'external_id',
        'media_external_id',
        'media_type',
        'parent_external_id',
        'author_external_id',
        'author_username',
        'author_name',
        'author_profile_picture',
        'body',
        'status',
        'reply_body',
        'replied_at',
        'is_ai_reply',
        'is_auto_replied',
        'like_count',
        'received_at',
        'metadata',
    ];

    protected $hidden = [
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'replied_at' => 'datetime',
            'received_at' => 'datetime',
            'is_ai_reply' => 'boolean',
            'is_auto_replied' => 'boolean',
            'like_count' => 'integer',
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
}
