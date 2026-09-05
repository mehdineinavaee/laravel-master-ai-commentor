<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    protected $fillable = ['name', 'capital_city_id'];

    public function cities()
    {
        return $this->belongsToMany(City::class)->withTimestamps();
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function capital()
    {
        return $this->belongsTo(City::class, 'capital_city_id');
    }
}
