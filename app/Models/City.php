<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $fillable = ['name'];

    public function provinces()
    {
        return $this->belongsToMany(Province::class)->withTimestamps();
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
