<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AIKnowledgeSource extends Model
{
    use HasFactory;

    protected $table = 'ai_knowledge_sources';

    protected $fillable = [
        'user_id',
        'title',
        'type',
        'size',
        'path',
        'content',
        'status',
        'metadata',
    ];

    protected $hidden = [
        'content',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'size' => 'integer',
            'metadata' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
