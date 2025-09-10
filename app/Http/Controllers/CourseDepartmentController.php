<?php

namespace App\Http\Controllers;

use App\Facades\ResponseHelperFacade;
use App\Http\Requests\CourseDepartment\CreateCourseDepartmentRequest;
use App\Http\Requests\CourseDepartment\UpdateCourseDepartmentRequest;
use App\Http\Requests\MassDestroyRequest;
use App\Http\Requests\PaginationFilterSortQueryParamRequest;
use App\Services\CourseDepartmentService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CourseDepartmentController extends Controller
{
    public function __construct(
        private CourseDepartmentService $courseDepartmentService
    ) {
    }

    public function getAll(PaginationFilterSortQueryParamRequest $request)
    {
        $queryParams = $this->getQueryParams($request);

        $data = $this->courseDepartmentService->getAll(
            columns: [
                "id",
                "faculty_code",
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

    public function create(CreateCourseDepartmentRequest $request)
    {
        $validated = $request->validated();

        $data = $this->courseDepartmentService->create(
            data: $validated
        );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Create course department success.",
            status: Response::HTTP_OK
        );
    }

    public function update(UpdateCourseDepartmentRequest $request)
    {
        $validated = $request->validated();

        $courseDepartmentId = $request->route("course_department_id");

        $data = $this->courseDepartmentService->update(
            id: $courseDepartmentId,
            data: $validated
        );

        if (empty($data))
            return ResponseHelperFacade::error(
                message: "Update course department failed.",
                errors: ["Course department not found."],
                status: Response::HTTP_NOT_FOUND
            );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Update course department success.",
            status: Response::HTTP_OK
        );
    }

    public function destroy(Request $request)
    {
        $courseDepartmentId = $request->route("course_department_id");

        $data = $this->courseDepartmentService->delete(
            id: $courseDepartmentId
        );

        if (empty($data))
            return ResponseHelperFacade::error(
                message: "Delete course department failed.",
                errors: ["Course department not found."],
                status: Response::HTTP_NOT_FOUND
            );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Delete course department success.",
            status: Response::HTTP_OK
        );
    }

    public function massDestroy(MassDestroyRequest $request)
    {
        $validated = $request->validated();

        $ids = $validated['ids'];

        $this->courseDepartmentService->massDelete(
            ids: $ids
        );

        return ResponseHelperFacade::success(
            data: $ids,
            message: "Mass delete course department success.",
            status: Response::HTTP_OK
        );
    }
}
