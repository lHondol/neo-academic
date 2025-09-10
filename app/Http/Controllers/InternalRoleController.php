<?php

namespace App\Http\Controllers;

use App\Facades\ResponseHelperFacade;
use App\Http\Requests\PaginationFilterSortQueryParamRequest;
use App\Services\InternalRoleService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InternalRoleController extends Controller
{
    public function __construct(
        private InternalRoleService $internalRoleService
    ) {
    }

    public function getAll(PaginationFilterSortQueryParamRequest $request)
    {
        $queryParams = $this->getQueryParams($request);

        $data = $this->internalRoleService->getAll(
            columns: [
                "id",
                "name"
            ],
            queryParams: $queryParams
        );

        return ResponseHelperFacade::success(
            data: $data,
            message: "",
            status: Response::HTTP_OK
        );
    }
}
