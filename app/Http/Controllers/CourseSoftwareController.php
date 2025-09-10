<?php

namespace App\Http\Controllers;

use App\Facades\ResponseHelperFacade;
use App\Http\Requests\CourseSoftware\CreateCourseSoftwareRequest;
use App\Http\Requests\CourseSoftware\UpdateCourseSoftwareRequest;
use App\Http\Requests\MassDestroyRequest;
use App\Http\Requests\PaginationFilterSortQueryParamRequest;
use App\Services\CourseSoftwareService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CourseSoftwareController extends Controller
{
    public function __construct(
        private CourseSoftwareService $courseSoftwareService
    ) {
    }

    public function getAll(PaginationFilterSortQueryParamRequest $request)
    {
        $queryParams = $this->getQueryParams($request);

        $data = $this->courseSoftwareService->getAll(
            columns: [
                "id",
                "name",
                "link"
            ],
            queryParams: $queryParams
        );

        return ResponseHelperFacade::success(
            data: $data,
            message: "",
            status: Response::HTTP_OK
        );
    }

    public function create(CreateCourseSoftwareRequest $request)
    {
        $validated = $request->validated();

        $data = $this->courseSoftwareService->create(
            data: $validated
        );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Create course software success.",
            status: Response::HTTP_OK
        );
    }

    public function update(UpdateCourseSoftwareRequest $request)
    {
        $validated = $request->validated();

        $courseSoftwareId = $request->route("course_software_id");

        $data = $this->courseSoftwareService->update(
            id: $courseSoftwareId,
            data: $validated
        );

        if (empty($data))
            return ResponseHelperFacade::error(
                message: "Update course software failed.",
                errors: ["Course software not found."],
                status: Response::HTTP_NOT_FOUND
            );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Update course software success.",
            status: Response::HTTP_OK
        );
    }

    public function destroy(Request $request)
    {
        $courseSoftwareId = $request->route("course_software_id");

        $data = $this->courseSoftwareService->delete(
            id: $courseSoftwareId
        );

        if (empty($data))
            return ResponseHelperFacade::error(
                message: "Delete course software failed.",
                errors: ["Course software not found."],
                status: Response::HTTP_NOT_FOUND
            );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Delete course software success.",
            status: Response::HTTP_OK
        );
    }

    public function massDestroy(MassDestroyRequest $request)
    {
        $validated = $request->validated();

        $ids = $validated['ids'];

        $this->courseSoftwareService->massDelete(
            ids: $ids
        );

        return ResponseHelperFacade::success(
            data: $ids,
            message: "Mass delete course software success.",
            status: Response::HTTP_OK
        );
    }
}
