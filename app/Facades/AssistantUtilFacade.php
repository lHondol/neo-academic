<?php

namespace App\Facades;

use App\Utils\AssistantUtil;
use Illuminate\Support\Facades\Facade;

class AssistantUtilFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return AssistantUtil::class;
    }
}
