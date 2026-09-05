<?php

namespace App\Helper;

use Tymon\JWTAuth\Facades\JWTAuth;

class AuthTokenService
{
    private $user;
    private $accessTTL;
    private $refreshTTL;

    public function __construct($user)
    {
        $this->user = $user;
        $this->accessTTL = config('jwt.ttl', 1440); // default is 1 days
        $this->refreshTTL = config('jwt.refresh_ttl', 4320); // default is 3 days
    }

    public function getAccessTTL(bool $remember = false): int
    {
        // اگر تیک remember زده شود 3 روز (4320 دقیقه)
        // در غیر این صورت 1 روز (1440 دقیقه)
        return $remember ? $this->accessTTL * 3 : $this->accessTTL;
    }

    public function setAccessTokenExp(bool $remember = false): string
    {
        $accessTTL = $this->getAccessTTL($remember);

        $accessToken = JWTAuth::claims([
            'exp' => now()->addMinutes($accessTTL)->timestamp
        ])->fromUser($this->user);

        return $accessToken;
    }

    public function setRefreshTokenExp(bool $remember = false): string
    {
        // چون زمان انقضای رفرش توکن باید طولانی‌تر و متفاوت باشد getAccessTTL را فراخوانی نکرده ام
        // معادل 5 روز است
        $refreshTTL = $remember ? 7200 : $this->refreshTTL;

        $refreshToken = JWTAuth::claims([
            'exp' => now()->addMinutes($refreshTTL)->timestamp,
            'type' => 'refresh',
            'remember' => $remember
        ])->fromUser($this->user);

        return $refreshToken;
    }
}
