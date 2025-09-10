<?php

namespace App\Dto;

use App\Models\User;

class LoginDto
{
    public function __construct(
        public string $username,
    ) {
    }
}
