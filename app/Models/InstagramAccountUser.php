<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;

class InstagramAccountUser extends Pivot
{
    use SoftDeletes;

    protected $table = 'instagram_account_user';

    protected $fillable = [
        'instagram_account_id',
        'user_id',
        'role',
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
    ];
}
