<?php

namespace App\Http\Controllers;

use App\Facades\ResponseHelperFacade;
use App\Http\Requests\InternalUser\CreateInternalUserRequest;
use App\Http\Requests\MassDestroyRequest;
use App\Http\Requests\PaginationFilterSortQueryParamRequest;
use App\Services\InternalUserService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InternalUserController extends Controller
{
    public function __construct(
        private InternalUserService $internalUserService
    ) {
    }

    public function getAll(PaginationFilterSortQueryParamRequest $request)
    {
        $queryParams = $this->getQueryParams($request);

        $users = $this->internalUserService->getAll(
            columns: [
                "id",
                "user_id",
                "internal_role_id"
            ],
            queryParams: $queryParams,
            relationships: ["user", "internal_role"]
        );

        return ResponseHelperFacade::success(
            data: $users,
            message: "",
            status: Response::HTTP_OK
        );
    }

    public function create(CreateInternalUserRequest $request)
    {
        $validated = $request->validated();

        $data = $this->internalUserService->create(
            data: $validated
        );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Create internal user success.",
            status: Response::HTTP_OK
        );
    }

    public function update(CreateInternalUserRequest $request)
    {
        $validated = $request->validated();

        $courseSoftwareId = $request->route("internal_user_id");

        $data = $this->internalUserService->update(
            id: $courseSoftwareId,
            data: $validated
        );

        if (empty($data))
            return ResponseHelperFacade::error(
                message: "Update internal user failed.",
                errors: ["Internal user not found."],
                status: Response::HTTP_NOT_FOUND
            );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Update internal user success.",
            status: Response::HTTP_OK
        );
    }

    public function destroy(Request $request)
    {
        $courseSoftwareId = $request->route("internal_user_id");

        $data = $this->internalUserService->delete(
            id: $courseSoftwareId
        );

        if (empty($data))
            return ResponseHelperFacade::error(
                message: "Delete internal user failed.",
                errors: ["Internal user not found."],
                status: Response::HTTP_NOT_FOUND
            );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Delete internal user success.",
            status: Response::HTTP_OK
        );
    }

    public function massDestroy(MassDestroyRequest $request)
    {
        $validated = $request->validated();

        $ids = $validated['ids'];

        $this->internalUserService->massDelete(
            ids: $ids
        );

        return ResponseHelperFacade::success(
            data: $ids,
            message: "Mass delete internal user success.",
            status: Response::HTTP_OK
        );
    }
}
