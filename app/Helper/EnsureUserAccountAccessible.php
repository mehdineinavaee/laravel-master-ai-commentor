<?php

namespace App\Helper;

use Illuminate\Validation\ValidationException;

class EnsureUserAccountAccessible
{
    private $isActive;
    private $isBlocked;
    private $isSuspended;

    public function __construct($isActive = null, $isBlocked = null, $isSuspended = null)
    {
        $this->isActive = $isActive;
        $this->isBlocked = $isBlocked;
        $this->isSuspended = $isSuspended;
    }

    public function ensureAccountIsAccessible()
    {
        if (!$this->isActive) {
            throw ValidationException::withMessages([
                'popup' => ['حساب کاربری شما فعال نیست. لطفاً ابتدا ثبت‌نام کنید'],
            ]);
        }

        if ($this->isBlocked) {
            throw ValidationException::withMessages([
                'popup' => ['حساب کاربری شما مسدود است'],
            ]);
        }

        if ($this->isSuspended) {
            throw ValidationException::withMessages([
                'popup' => ['حساب کاربری شما به حالت تعلیق در آمده است'],
            ]);
        }
    }
}
