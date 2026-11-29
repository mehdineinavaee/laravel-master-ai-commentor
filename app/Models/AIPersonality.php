<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AIPersonality extends Model
{
    use HasFactory;

    protected $table = 'ai_personalities';

    protected $fillable = [
        'user_id',
        'tone',
        'instructions',
        'tags',
    ];

    protected function casts(): array
    {
        return [
            'tags' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
