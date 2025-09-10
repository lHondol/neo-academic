<?php

namespace App\Http\Controllers;

use App\Facades\ResponseHelperFacade;
use App\Http\Requests\AcademicTask\CreateAcademicTaskRequest;
use App\Http\Requests\AcademicTask\UpdateAcademicTaskRequest;
use App\Http\Requests\PaginationFilterSortQueryParamRequest;
use App\Services\AcademicTaskService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AcademicTaskController extends Controller
{
    public function __construct(
        private AcademicTaskService $academicTaskService
    ) {
    }

    public function getAll(PaginationFilterSortQueryParamRequest $request)
    {
        $queryParams = $this->getQueryParams($request);

        $data = $this->academicTaskService->getAll(
            columns: [
                "prefix_name",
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

    public function create(CreateAcademicTaskRequest $request)
    {
        $validated = $request->validated();

        $data = $this->academicTaskService->create(
            data: $validated
        );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Create academic task success.",
            status: Response::HTTP_OK
        );
    }

    public function update(UpdateAcademicTaskRequest $request)
    {
        $validated = $request->validated();

        $academicTaskId = $request->route("academic_task_id");

        $data = $this->academicTaskService->update(
            id: $academicTaskId,
            data: $validated
        );

        if (empty($data))
            return ResponseHelperFacade::error(
                message: "Update academic task failed.",
                errors: ["Academic task not found."],
                status: Response::HTTP_NOT_FOUND
            );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Update academic task success.",
            status: Response::HTTP_OK
        );
    }

    public function destroy(Request $request)
    {
        $academicTaskId = $request->route("academic_task_id");

        $data = $this->academicTaskService->delete(
            id: $academicTaskId
        );

        if (empty($data))
            return ResponseHelperFacade::error(
                message: "Delete academic task failed.",
                errors: ["Academic task not found."],
                status: Response::HTTP_NOT_FOUND
            );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Delete academic task success.",
            status: Response::HTTP_OK
        );
    }
}
