<?php

namespace App\Facades;

use App\Utils\ArrayWrapperUtil;
use App\Utils\AssistantUtil;
use Illuminate\Support\Facades\Facade;

class ArrayWrapperUtilFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ArrayWrapperUtil::class;
    }
}
