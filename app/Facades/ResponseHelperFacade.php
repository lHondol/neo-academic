<?php

namespace App\Facades;

use App\Helpers\ResponseHelper;
use Illuminate\Support\Facades\Facade;

class ResponseHelperFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ResponseHelper::class;
    }
}
