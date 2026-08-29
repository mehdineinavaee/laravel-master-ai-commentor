<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'logo',
        'favicon',
        'video_cover',
        'video_url',
        'main_background',
        'slogan',
        'address',
        'instagram',
        'linkedin',
        'phone1',
        'phone2',
        'tel',
        'email1',
        'email2',
        'google_map_embed_code',
        'category_rows',
        'course_rows',
        'user_rows',
    ];
}
