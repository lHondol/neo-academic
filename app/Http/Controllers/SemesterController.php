<?php

namespace App\Http\Controllers;

use App\Facades\ResponseHelperFacade;
use App\Http\Requests\PaginationFilterSortQueryParamRequest;
use App\Http\Requests\Semester\SetAsActiveSemesterRequest;
use App\Services\SemesterService;
use Symfony\Component\HttpFoundation\Response;

class SemesterController extends Controller
{
    public function __construct(
        private SemesterService $semesterService
    ) {
    }

    public function getAll(PaginationFilterSortQueryParamRequest $request)
    {
        $queryParams = $this->getQueryParams($request);

        $data = $this->semesterService->getAll(
            columns: [
                "id",
                "description",
                "is_active"
            ],
            queryParams: $queryParams
        );

        return ResponseHelperFacade::success(
            data: $data,
            message: "",
            status: Response::HTTP_OK
        );
    }

    public function setNewActiveSemester(SetAsActiveSemesterRequest $request)
    {
        $validated = $request->validated();

        $semester = $this->semesterService->setNewActiveSemester(semesterId: $validated["semester_id"]);

        if (empty($semester)) {
            return ResponseHelperFacade::error(
                message: "Set as active semester failed.",
                errors: ["Semester not found."],
                status: Response::HTTP_NOT_FOUND
            );
        }

        return ResponseHelperFacade::success(
            data: $semester,
            message: "Set as active semester success.",
            status: Response::HTTP_OK
        );
    }

    public function fetchFromMessier()
    {
        $this->semesterService->fetchFromMessier();
        return ResponseHelperFacade::success(
            data: [],
            message: "Job running: fetching semester from messier.",
            status: Response::HTTP_OK
        );
    }
}
