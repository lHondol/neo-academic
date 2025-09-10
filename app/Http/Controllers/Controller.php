<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaginationFilterSortQueryParamRequest;
use Illuminate\Foundation\Http\FormRequest;
use Request;

abstract class Controller
{
    public function getQueryParams(PaginationFilterSortQueryParamRequest $request)
    {
        return $request->query();
    }
}
