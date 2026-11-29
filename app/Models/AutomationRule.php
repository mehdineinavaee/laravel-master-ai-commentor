<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AutomationRule extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'instagram_account_id',
        'automation_id',
        'scope',
        'title',
        'description',
        'condition',
        'operator',
        'value',
        'action',
        'response',
        'config',
        'is_active',
        'priority',
        'matched_count',
        'last_matched_at',
    ];

    protected $hidden = [
        'config',
    ];

    protected function casts(): array
    {
        return [
            'config' => 'array',
            'is_active' => 'boolean',
            'priority' => 'integer',
            'matched_count' => 'integer',
            'last_matched_at' => 'datetime',
        ];
    }

    public function instagramAccount()
    {
        return $this->belongsTo(
            InstagramAccount::class,
            'instagram_account_id'
        );
    }

    public function automation()
    {
        return $this->belongsTo(Automation::class);
    }
}
