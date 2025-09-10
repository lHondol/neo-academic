<?php

namespace App\Facades;

use App\Utils\PasswordUtil;
use Illuminate\Support\Facades\Facade;

class PasswordUtilFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return PasswordUtil::class;
    }
}
