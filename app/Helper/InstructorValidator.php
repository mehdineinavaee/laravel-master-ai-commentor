<?php

namespace App\Helper;

class InstructorValidator
{
    public static function isInstructor($user)
    {
        return $user->roles->pluck('id')->contains(3);
    }
}
