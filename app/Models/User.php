<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'is_active',
        'first_name',
        'last_name',
        'username',
        'password',
    ];

    protected $appends = ['full_name'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean'
        ];
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [
            //
        ];
    }

    public function getFullNameAttribute()
    {
        if ($this->first_name && $this->last_name) {
            return $this->first_name . ' ' . $this->last_name;
        } else {
            return null;
        }
    }

    public function profile()
    {
        return $this->hasOne(UserProfile::class);
    }

    public function security()
    {
        return $this->hasOne(UserSecurity::class);
    }

    public function verificationCode()
    {
        return $this->hasOne(VerificationCode::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_role')
            ->using(UserRole::class)
            ->wherePivotNull('deleted_at') // فقط نقش‌های فعال
            ->orderBy('role_name', 'asc')
            ->withTimestamps()
            ->withPivot('deleted_at');
    }

    public function permissions()
    {
        $role = $this->roles()->where('roles.id', $this->current_role_id)->with('permissions')->first();

        if (!$role) {
            return collect();
        }

        return $role->permissions->unique('id');
    }

    public function hasPermission($permissionKey)
    {
        return $this->permissions()->contains('key', $permissionKey);
    }

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class)->orderBy('created_at', 'desc');
    }
}
