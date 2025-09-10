<?php

namespace App\Http\Controllers;

use App\Facades\ResponseHelperFacade;
use App\Http\Requests\Course\CreateCourseRequest;
use App\Http\Requests\Course\MappingCourseComponentRequest;
use App\Http\Requests\Course\MappingCourseDetailRequest;
use App\Http\Requests\Course\MappingCourseDifficultyRequest;
use App\Http\Requests\Course\MappingCourseProficiencyRequest;
use App\Http\Requests\Course\MappingCourseSoftwareRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Http\Requests\MassDestroyRequest;
use App\Http\Requests\PaginationFilterSortQueryParamRequest;
use App\Models\Course;
use App\Services\CourseService;
use DB;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CourseController extends Controller
{
    public function __construct(
        private CourseService $courseService,
    ) {
    }

    public function getAll(PaginationFilterSortQueryParamRequest $request)
    {
        $queryParams = $this->getQueryParams($request);

        $data = $this->courseService->getAll(
            columns: [
                "id",
                "code",
                "name",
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

    public function create(CreateCourseRequest $request)
    {
        $validated = $request->validated();

        $data = $this->courseService->create(
            data: $validated
        );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Create course success.",
            status: Response::HTTP_OK
        );
    }

    public function update(UpdateCourseRequest $request)
    {
        $validated = $request->validated();

        $courseId = $request->route("course_id");

        $data = $this->courseService->update(
            id: $courseId,
            data: $validated
        );

        if (empty($data))
            return ResponseHelperFacade::error(
                message: "Update course failed.",
                errors: ["Course not found."],
                status: Response::HTTP_NOT_FOUND
            );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Update course success.",
            status: Response::HTTP_OK
        );
    }

    public function destroy(Request $request)
    {
        $courseId = $request->route("course_id");

        $data = $this->courseService->delete(
            id: $courseId
        );

        if (empty($data))
            return ResponseHelperFacade::error(
                message: "Delete course failed.",
                errors: ["Course not found."],
                status: Response::HTTP_NOT_FOUND
            );

        return ResponseHelperFacade::success(
            data: $data,
            message: "Delete course success.",
            status: Response::HTTP_OK
        );
    }

    public function massDestroy(MassDestroyRequest $request)
    {
        $validated = $request->validated();

        $ids = $validated['ids'];

        $this->courseService->massDelete(
            ids: $ids
        );

        return ResponseHelperFacade::success(
            data: $ids,
            message: "Mass delete course success.",
            status: Response::HTTP_OK
        );
    }

    public function getDetail(Request $request) {
        $courseId = $request->route('course_id');

        $course = $this->courseService->findById(
            id: $courseId
        );

        if (empty($course))
            return ResponseHelperFacade::error(
                message: "Get course detail failed.",
                errors: ["Course not found."],
                status: Response::HTTP_NOT_FOUND
            );

        $detail = $this->courseService->findDetail(
            courseId: $courseId
        );

        return ResponseHelperFacade::success(
            data: $detail,
            message: "Get course detail success.",
            status: Response::HTTP_OK
        );  
    }

    public function getComponents(Request $request) {
        $courseId = $request->route('course_id');

        $course = $this->courseService->findById(
            id: $courseId
        );

        if (empty($course))
                return ResponseHelperFacade::error(
            message: "Get course components failed.",
            errors: ["Course not found."],
            status: Response::HTTP_NOT_FOUND
        );

        $components = $this->courseService->findComponentsWithDetails(
            courseId: $courseId
        );

        return ResponseHelperFacade::success(
            data: $components,
            message: "Get course components success.",
            status: Response::HTTP_OK
        );  
    }

    public function getSoftware(Request $request) {
        $courseId = $request->route('course_id');

        $course = $this->courseService->findById(
            id: $courseId
        );

        if (empty($course))
            return ResponseHelperFacade::error(
                message: "Get course software failed.",
                errors: ["Course not found."],
                status: Response::HTTP_NOT_FOUND
            );

        $software = $this->courseService->findSoftware(
            courseId: $courseId
        );

        return ResponseHelperFacade::success(
            data: $software,
            message: "Get course software success.",
            status: Response::HTTP_OK
        );  
    }

    public function getProficiencies(Request $request) {
        $courseId = $request->route('course_id');

        $course = $this->courseService->findById(
            id: $courseId
        );

        if (empty($course))
            return ResponseHelperFacade::error(
                message: "Get course proficiencies failed.",
                errors: ["Course not found."],
                status: Response::HTTP_NOT_FOUND
            );

        $proficiencies = $this->courseService->findProficiencies(
            courseId: $courseId
        );

        return ResponseHelperFacade::success(
            data: $proficiencies,
            message: "Get course proficiencies success.",
            status: Response::HTTP_OK
        );  
    }

    public function mapDetail(MappingCourseDetailRequest $request) {
        $validated = $request->validated();
        $courseId = $request->route('course_id');

        $course = $this->courseService->findById(
            id: $courseId
        );

        if (empty($course))
            return ResponseHelperFacade::error(
                message: "Mapping course detail failed.",
                errors: ["Course not found."],
                status: Response::HTTP_NOT_FOUND
            );
        
        $newDetail = $this->courseService->syncDetail(
            course: $course,
            newDetail: $validated
        );

        return ResponseHelperFacade::success(
            data: $newDetail,
            message: "Mapping course detail success.",
            status: Response::HTTP_OK
        );   
    } 

    public function mapComponents(MappingCourseComponentRequest $request)
    {
        $validated = $request->validated();
        $courseId = $request->route('course_id');

        $course = $this->courseService->findById(
            id: $courseId
        );

        if (empty($course))
            return ResponseHelperFacade::error(
                message: "Mapping course component failed.",
                errors: ["Course not found."],
                status: Response::HTTP_NOT_FOUND
            );

        $componentIds = $this->courseService->syncComponents(
            course: $course,
            components: $validated['components']
        );

        return ResponseHelperFacade::success(
            data: $componentIds,
            message: "Mapping course component success.",
            status: Response::HTTP_OK
        );
    }

    public function mapSoftware(MappingCourseSoftwareRequest $request)
    {
        $validated = $request->validated();
        $courseId = $request->route('course_id');

        $course = $this->courseService->findById(
            id: $courseId
        );

        if (empty($course))
            return ResponseHelperFacade::error(
                message: "Mapping course software failed.",
                errors: ["Course not found."],
                status: Response::HTTP_NOT_FOUND
            );

        $course->software()->sync($validated['course_software_ids']);

        return ResponseHelperFacade::success(
            data: $validated['course_software_ids'],
            message: "Mapping course software success.",
            status: Response::HTTP_OK
        );
    }

    public function mapProficiencies(MappingCourseProficiencyRequest $request)
    {
        $validated = $request->validated();
        $courseId = $request->route('course_id');

        $course = $this->courseService->findById(
            id: $courseId
        );

        if (empty($course))
            return ResponseHelperFacade::error(
                message: "Mapping course proficiency failed.",
                errors: ["Course not found."],
                status: Response::HTTP_NOT_FOUND
            );

        $course->proficiencies()->sync($validated['course_proficiency_ids']);

        return ResponseHelperFacade::success(
            data: $validated['course_proficiency_ids'],
            message: "Mapping course proficiency success.",
            status: Response::HTTP_OK
        );
    }

    public function mapDifficulties(MappingCourseDifficultyRequest $request)
    {
        $validated = $request->validated();
        $courseId = $request->route('course_id');

        $course = $this->courseService->findById(
            id: $courseId
        );

        if (empty($course))
            return ResponseHelperFacade::error(
                message: "Mapping course difficulty failed.",
                errors: ["Course not found."],
                status: Response::HTTP_NOT_FOUND
            );

        $academicTaskIds = $this->courseService->syncDifficulties(
            course: $course,
            academicTasks: $validated['academic_tasks']
        );

        return ResponseHelperFacade::success(
            data: $academicTaskIds,
            message: "Mapping course difficulty success.",
            status: Response::HTTP_OK
        );
    }
}
