<?php

namespace App\Http\Controllers;

use App\Facades\ResponseHelperFacade;
use App\Http\Requests\CourseEquivalency\MappingCourseEquivalencyRequest;
use App\Http\Requests\MassDestroyRequest;
use App\Http\Requests\PaginationFilterSortQueryParamRequest;
use App\Services\CourseEquivalencyService;
use Arr;
use Illuminate\Http\Client\Request;
use Symfony\Component\HttpFoundation\Response;

class CourseEquivalencyController extends Controller
{
    public function __construct(
        private CourseEquivalencyService $courseEquivalencyService
    ) {
    }

    public function getAll(PaginationFilterSortQueryParamRequest $request)
    {
        $queryParams = $this->getQueryParams($request);

        $data = $this->courseEquivalencyService->getAll(
            columns: [
                "id",
                "content_type",
            ],
            queryParams: $queryParams,
            relationships: ['courses']
        );

        return ResponseHelperFacade::success(
            data: $data,
            message: "",
            status: Response::HTTP_OK
        );
    }

    public function destroy(Request $request)
    {
        $courseEquivalencyId = $request->route("course_equivalency_id");

        $data = $this->courseEquivalencyService->delete(
            id: $courseEquivalencyId
        );

        if (empty($data))
            return ResponseHelperFacade::error(
                message: "Delete course equivalency failed.",
                errors: ["Course equivalency not found."],
                status: Response::HTTP_NOT_FOUND
            );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Delete course equivalency success.",
            status: Response::HTTP_OK
        );
    }

    public function massDestroy(MassDestroyRequest $request)
    {
        $validated = $request->validated();

        $ids = $validated['ids'];

        $this->courseEquivalencyService->massDelete(
            ids: $ids
        );

        return ResponseHelperFacade::success(
            data: $ids,
            message: "Mass delete course equivalency success.",
            status: Response::HTTP_OK
        );
    }

    public function mapEquivalencies(MappingCourseEquivalencyRequest $request)
    {
        $validated = $request->validated();

        if (isset($validated['course_equivalency_id']))
            $courseEquivalency = $this->courseEquivalencyService->findById($validated['course_equivalency_id']);

        if (empty($courseEquivalency)) {
            $courseEquivalency = $this->courseEquivalencyService->create(
                data: Arr::only(
                    $validated,
                    [
                        'content_type'
                    ]
                )
            );
        }

        $courseEquivalency->courses()->sync($validated['course_ids']);

        return ResponseHelperFacade::success(
            data: $validated['course_ids'],
            message: "Mapping course equivalency success.",
            status: Response::HTTP_OK
        );
    }
}
