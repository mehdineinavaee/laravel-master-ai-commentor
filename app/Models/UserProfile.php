<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    protected $fillable = ['address', 'zip_code'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
