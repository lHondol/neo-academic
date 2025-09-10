<?php

namespace App\Http\Controllers;

use App\Facades\ResponseHelperFacade;
use App\Http\Requests\CourseGroup\CreateCourseGroupRequest;
use App\Http\Requests\CourseGroup\UpdateCourseGroupRequest;
use App\Http\Requests\MassDestroyRequest;
use App\Http\Requests\PaginationFilterSortQueryParamRequest;
use App\Services\CourseGroupService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CourseGroupController extends Controller
{
    public function __construct(
        private CourseGroupService $courseGroupService
    ) {
    }

    public function getAll(PaginationFilterSortQueryParamRequest $request)
    {
        $queryParams = $this->getQueryParams($request);

        $data = $this->courseGroupService->getAll(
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

    public function create(CreateCourseGroupRequest $request)
    {
        $validated = $request->validated();

        $data = $this->courseGroupService->create(
            data: $validated
        );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Create course group success.",
            status: Response::HTTP_OK
        );
    }

    public function update(UpdateCourseGroupRequest $request)
    {
        $validated = $request->validated();

        $courseGroupId = $request->route("course_group_id");

        $data = $this->courseGroupService->update(
            id: $courseGroupId,
            data: $validated
        );

        if (empty($data))
            return ResponseHelperFacade::error(
                message: "Update course group failed.",
                errors: ["Course group not found."],
                status: Response::HTTP_NOT_FOUND
            );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Update course group success.",
            status: Response::HTTP_OK
        );
    }

    public function destroy(Request $request)
    {
        $courseGroupId = $request->route("course_group_id");

        $data = $this->courseGroupService->delete(
            id: $courseGroupId
        );

        if (empty($data))
            return ResponseHelperFacade::error(
                message: "Delete course group failed.",
                errors: ["Course group not found."],
                status: Response::HTTP_NOT_FOUND
            );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Delete course group success.",
            status: Response::HTTP_OK
        );
    }

    public function massDestroy(MassDestroyRequest $request)
    {
        $validated = $request->validated();

        $ids = $validated['ids'];

        $this->courseGroupService->massDelete(
            ids: $ids
        );

        return ResponseHelperFacade::success(
            data: $ids,
            message: "Mass delete course group success.",
            status: Response::HTTP_OK
        );
    }
}
