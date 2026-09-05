<?php

namespace App\Helper;

use Illuminate\Validation\ValidationException;

class PasswordValidator
{
    private $password;
    private $field;

    public function __construct($password = null, $field = 'password')
    {
        $this->password = $password;
        $this->field = $field;
    }

    public function passwordValidates()
    {
        if (!preg_match('/^(?=.*[A-Z]).+$/', $this->password)) {
            throw ValidationException::withMessages([
                'password' => ['رمز عبور باید شامل حداقل یک حرف بزرگ باشد'],
            ]);
        }

        if (!preg_match('/^(?=.*[a-z]).+$/', $this->password)) {
            throw ValidationException::withMessages([
                'password' => ['رمز عبور باید شامل حداقل یک حرف کوچک باشد'],
            ]);
        }

        if (!preg_match('/^(?=.*\d).+$/', $this->password)) {
            throw ValidationException::withMessages([
                'password' => ['رمز عبور باید شامل حداقل یک عدد باشد'],
            ]);
        }

        if (preg_match('/\s/', $this->password)) {
            throw ValidationException::withMessages([
                'password' => ['رمز عبور نباید شامل فاصله باشد'],
            ]);
        }
    }
}
