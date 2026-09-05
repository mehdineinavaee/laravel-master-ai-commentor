<?php

namespace App\Helper;

use Illuminate\Validation\ValidationException;

class CheckCodeRequestLimit
{
    public function checkCodeRequestLimit($user): void
    {
        $verificationCode = $user->verificationCode;

        if (!$verificationCode || !$verificationCode->sent_at) {
            return;
        }

        $now = now();
        $sentAt = $verificationCode->sent_at;

        if ($verificationCode->requests_count >= 2) {

            $limitUntil = $sentAt->copy()->addHours(24);

            // هنوز 24 ساعت کامل نشده
            if ($now->lt($limitUntil)) {

                $remainingSeconds = (int) ceil(
                    $now->diffInSeconds($limitUntil, false)
                );

                $remainingHours = intdiv($remainingSeconds, 3600);
                $remainingMinutes = intdiv($remainingSeconds % 3600, 60);

                if ($remainingHours > 0) {
                    $message = "لطفاً {$remainingHours} ساعت و {$remainingMinutes} دقیقه دیگر امتحان کنید.";
                } elseif ($remainingMinutes > 0) {
                    $message = "لطفاً {$remainingMinutes} دقیقه دیگر امتحان کنید.";
                } else {
                    $message = "لطفاً {$remainingSeconds} ثانیه دیگر امتحان کنید.";
                }

                throw ValidationException::withMessages([
                    'popup' => [$message],
                ]);
            }

            /*
            * 24 ساعت گذشته است.
            * چرخه جدید شروع می‌شود.
            */
            $verificationCode->update([
                'requests_count' => 0,
            ]);

            return;
        }

        /*
        * هنوز درخواست دوم انجام نشده.
        * بین درخواست اول و دوم حداقل 60 ثانیه فاصله باشد.
        */
        $nextRequestAt = $sentAt->copy()->addSeconds(60);

        if ($now->lt($nextRequestAt)) {

            $remainingSeconds = (int) ceil(
                $now->diffInSeconds($nextRequestAt, false)
            );

            throw ValidationException::withMessages([
                'popup' => [
                    "لطفاً {$remainingSeconds} ثانیه دیگر امتحان کنید."
                ],
            ]);
        }
    }

    public function timeOutActivation($user): void
    {
        $verificationCode = $user->verificationCode;

        if (!$verificationCode) {
            throw ValidationException::withMessages([
                'popup' => ['کد فعال‌سازی یافت نشد.'],
            ]);
        }

        if (!$verificationCode->expires_at || $verificationCode->expires_at->isPast()) {
            throw ValidationException::withMessages([
                'popup' => [
                    'زمان وارد کردن کد فعال‌سازی به پایان رسیده است.'
                ],
            ]);
        }
    }
}
