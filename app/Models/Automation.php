<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Automation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'instagram_account_id',
        'type',
        'title',
        'description',
        'trigger_type',
        'trigger_operator',
        'trigger_value',
        'action_type',
        'action_config',
        'is_active',
        'priority',
        'run_count',
        'last_run_at',
    ];

    protected $hidden = [
        'action_config',
    ];

    protected function casts(): array
    {
        return [
            'action_config' => 'array',
            'is_active' => 'boolean',
            'run_count' => 'integer',
            'priority' => 'integer',
            'last_run_at' => 'datetime',
        ];
    }

    public function instagramAccount()
    {
        return $this->belongsTo(
            InstagramAccount::class,
            'instagram_account_id'
        );
    }

    public function rules()
    {
        return $this->hasMany(
            AutomationRule::class,
            'automation_id'
        );
    }
}
