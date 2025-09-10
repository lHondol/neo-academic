<?php

namespace App\Facades;

use App\Utils\SemesterUtil;
use Illuminate\Support\Facades\Facade;

class SemesterUtilFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return SemesterUtil::class;
    }
}
