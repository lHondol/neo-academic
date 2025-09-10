<?php

namespace App\Http\Controllers;

use App\Facades\ResponseHelperFacade;
use App\Http\Requests\CourseComponent\CreateCourseComponentRequest;
use App\Http\Requests\MassDestroyRequest;
use App\Http\Requests\PaginationFilterSortQueryParamRequest;
use App\Http\Requests\CourseComponent\UpdateCourseComponentRequest;
use App\Services\CourseComponentService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CourseComponentController extends Controller
{
    public function __construct(
        private CourseComponentService $courseComponentService
    ) {
    }

    public function getAll(PaginationFilterSortQueryParamRequest $request)
    {
        $queryParams = $this->getQueryParams($request);

        $data = $this->courseComponentService->getAll(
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

    public function create(CreateCourseComponentRequest $request)
    {
        $validated = $request->validated();

        $data = $this->courseComponentService->create(
            data: $validated
        );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Create course component success.",
            status: Response::HTTP_OK
        );
    }

    public function update(UpdateCourseComponentRequest $request)
    {
        $validated = $request->validated();

        $courseComponentId = $request->route("course_component_id");

        $data = $this->courseComponentService->update(
            id: $courseComponentId,
            data: $validated
        );

        if (empty($data))
            return ResponseHelperFacade::error(
                message: "Update course component failed.",
                errors: ["Course component not found."],
                status: Response::HTTP_NOT_FOUND
            );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Update course component success.",
            status: Response::HTTP_OK
        );
    }

    public function destroy(Request $request)
    {
        $courseComponentId = $request->route("course_component_id");

        $data = $this->courseComponentService->delete(
            id: $courseComponentId
        );

        if (empty($data))
            return ResponseHelperFacade::error(
                message: "Delete course component failed.",
                errors: ["Course component not found."],
                status: Response::HTTP_NOT_FOUND
            );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Delete course component success.",
            status: Response::HTTP_OK
        );
    }

    public function massDestroy(MassDestroyRequest $request)
    {
        $validated = $request->validated();

        $ids = $validated['ids'];

        $this->courseComponentService->massDelete(
            ids: $ids
        );

        return ResponseHelperFacade::success(
            data: $ids,
            message: "Mass delete course proficiency success.",
            status: Response::HTTP_OK
        );
    }
}
