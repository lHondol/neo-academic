<?php

namespace App\Http\Controllers;

use App\Facades\ResponseHelperFacade;
use App\Http\Requests\CourseProficiency\CreateCourseProficiencyRequest;
use App\Http\Requests\CourseProficiency\UpdateCourseProficiencyRequest;
use App\Http\Requests\MassDestroyRequest;
use App\Http\Requests\PaginationFilterSortQueryParamRequest;
use App\Services\CourseProficiencyService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CourseProficiencyController extends Controller
{
    public function __construct(
        private CourseProficiencyService $courseProficiencyService
    ) {
    }

    public function getAll(PaginationFilterSortQueryParamRequest $request)
    {
        $queryParams = $this->getQueryParams($request);

        $data = $this->courseProficiencyService->getAll(
            columns: [
                "id",
                "name",
                "description"
            ],
            queryParams: $queryParams
        );

        return ResponseHelperFacade::success(
            data: $data,
            message: "",
            status: Response::HTTP_OK
        );
    }

    public function create(CreateCourseProficiencyRequest $request)
    {
        $validated = $request->validated();

        $data = $this->courseProficiencyService->create(
            data: $validated
        );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Create course proficiency success.",
            status: Response::HTTP_OK
        );
    }

    public function update(UpdateCourseProficiencyRequest $request)
    {
        $validated = $request->validated();

        $courseProficiencyId = $request->route("course_proficiency_id");

        $data = $this->courseProficiencyService->update(
            id: $courseProficiencyId,
            data: $validated
        );

        if (empty($data))
            return ResponseHelperFacade::error(
                message: "Update course proficiency failed.",
                errors: ["Course proficiency not found."],
                status: Response::HTTP_NOT_FOUND
            );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Update course proficiency success.",
            status: Response::HTTP_OK
        );
    }

    public function destroy(Request $request)
    {
        $courseProficiencyId = $request->route("course_proficiency_id");

        $data = $this->courseProficiencyService->delete(
            id: $courseProficiencyId
        );

        if (empty($data))
            return ResponseHelperFacade::error(
                message: "Delete course proficiency failed.",
                errors: ["Course proficiency not found."],
                status: Response::HTTP_NOT_FOUND
            );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Delete course proficiency success.",
            status: Response::HTTP_OK
        );
    }

    public function massDestroy(MassDestroyRequest $request)
    {
        $validated = $request->validated();

        $ids = $validated['ids'];

        $this->courseProficiencyService->massDelete(
            ids: $ids
        );

        return ResponseHelperFacade::success(
            data: $ids,
            message: "Mass delete course proficiency success.",
            status: Response::HTTP_OK
        );
    }
}
