<?php

namespace App\Services;

use App\Models\Course;
use App\Models\CourseOutline;
use Illuminate\Support\Arr;

class CourseOutlineService extends BaseCRUDService
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private MessierService $messierService,
        private CourseService $courseService,
    ) {
        parent::__construct(CourseOutline::class);
    }

    public function fetchFromMessier()
    {
        $courses = $this->courseService->getAll(['id', 'code']);
        if (count($courses) < 1)
            return;

        $courseCodes = $courses->pluck('code')->toArray();
        $messierCourseOutlines = $this->messierService->getCourseOutlines(
            courseCodes: $courseCodes
        );

        $courses = collect($courses)->map(function ($course) use ($messierCourseOutlines) {
            $messierCourseOutline = Arr::get($messierCourseOutlines, $course->code);
            return [
                "course_id" => $course->id,
                "topic" => json_encode($messierCourseOutline->topic),
                "effective_date" => $messierCourseOutline->effective_date
            ];
        })->toArray();

        $this->bulkUpsert(
            values: $courses,
            uniqueBy: "course_id",
            update: ["topic", "effective_date"],
        );
    }
}
