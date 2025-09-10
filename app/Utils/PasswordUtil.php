<?php

namespace App\Utils;

class PasswordUtil
{
    public function hashPassword(string $password): string
    {
        return bcrypt($password);
    }
}
