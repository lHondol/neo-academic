<?php

namespace App\Http\Controllers;

use App\Facades\ResponseHelperFacade;
use App\Http\Requests\CourseDepartmentEmployee\CreateCourseDepartmentEmployeeRequest;
use App\Http\Requests\CourseDepartmentEmployee\UpdateCourseDepartmentEmployeeRequest;
use App\Http\Requests\MassDestroyRequest;
use App\Http\Requests\PaginationFilterSortQueryParamRequest;
use App\Services\CourseDepartmentEmployeeService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CourseDepartmentEmployeeController extends Controller
{
    public function __construct(
        private CourseDepartmentEmployeeService $courseDepartmentEmployeeService
    ) {
    }

    public function getAll(PaginationFilterSortQueryParamRequest $request)
    {
        $queryParams = $this->getQueryParams($request);
        $data = $this->courseDepartmentEmployeeService->getAll(
            columns: [
                "id",
                "lecturer_code",
                "name",
                "email",
                "phone_number",
                "course_department_id"
            ],
            queryParams: $queryParams,
            relationships: ['course_department']
        );

        return ResponseHelperFacade::success(
            data: $data,
            message: "",
            status: Response::HTTP_OK
        );
    }

    public function create(CreateCourseDepartmentEmployeeRequest $request)
    {
        $validated = $request->validated();

        $data = $this->courseDepartmentEmployeeService->create(
            data: $validated
        );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Create course department employee success.",
            status: Response::HTTP_OK
        );
    }

    public function update(UpdateCourseDepartmentEmployeeRequest $request)
    {
        $validated = $request->validated();

        $courseDepartmentEmployeeId = $request->route("department_employee_id");

        $data = $this->courseDepartmentEmployeeService->update(
            id: $courseDepartmentEmployeeId,
            data: $validated
        );

        if (empty($data))
            return ResponseHelperFacade::error(
                message: "Update course department employee failed.",
                errors: ["Course department employee not found."],
                status: Response::HTTP_NOT_FOUND
            );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Update course department employee success.",
            status: Response::HTTP_OK
        );
    }

    public function destroy(Request $request)
    {
        $courseDepartmentEmployeeId = $request->route("department_employee_id");

        $data = $this->courseDepartmentEmployeeService->delete(
            id: $courseDepartmentEmployeeId
        );

        if (empty($data))
            return ResponseHelperFacade::error(
                message: "Delete course department employee failed.",
                errors: ["Course department employee not found."],
                status: Response::HTTP_NOT_FOUND
            );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Delete course department employee success.",
            status: Response::HTTP_OK
        );
    }

    public function massDestroy(MassDestroyRequest $request)
    {
        $validated = $request->validated();

        $ids = $validated['ids'];

        $this->courseDepartmentEmployeeService->massDelete(
            ids: $ids
        );

        return ResponseHelperFacade::success(
            data: $ids,
            message: "Mass delete course department employee success.",
            status: Response::HTTP_OK
        );
    }
}
