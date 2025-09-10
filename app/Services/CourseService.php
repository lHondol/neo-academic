<?php

namespace App\Services;

use App\Models\Course;
use App\Models\CourseComponent;
use App\Models\CourseComponentMapping;
use App\Models\CourseComponentMappingDetail;
use App\Models\CourseDetail;
use App\Models\CourseProficiency;
use App\Models\CourseSoftware;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CourseService extends BaseCRUDService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        parent::__construct(Course::class);
    }

    public function findDetail(string $courseId)
    {
        return CourseDetail::select([
            "course_id",
            "course_group_id",
            "course_department_id",
            "subdev_id",
            "credit",
            "instructor",
            "weight_status",
            "weight",
            "student_ratio",
            "scs_department_employee_id",
            "scc_department_employee_id",
            "ccc_department_employee_id"
        ])
            ->where("course_id", $courseId)
            ->first();
    }

    public function findComponents(string $courseId)
    {
        return CourseComponent::select([
            "course_id",
            "course_component_id",
            "name",
            "weight_percentage"
        ])
            ->join(
                'course_component_mapping',
                'course_component_id', 
                'course_components.id'
            )
            ->where("course_id", $courseId)
            ->get();
    }

    public function findComponentsWithDetails(string $courseId) {
        $coursesComponentsWithDetails = DB::table('course_component_mapping')
        ->join('course_components', 'course_component_mapping.course_component_id', '=', 'course_components.id')
        ->leftJoin('course_component_mapping_details', 'course_component_mapping_details.course_component_mapping_id', '=', 'course_component_mapping.id')
        ->where('course_component_mapping.course_id', $courseId)
        ->select([
            'course_component_mapping.id as mapping_id',
            'course_component_mapping.course_id',
            'course_component_mapping.course_component_id',
            'course_component_mapping.weight_percentage',
            'course_components.name as component_name',
            'course_component_mapping_details.id as detail_id',
            'course_component_mapping_details.name as detail_name',
            'course_component_mapping_details.meeting_day',
            'course_component_mapping_details.file_extensions',
            'course_component_mapping_details.notes',
        ])
        ->get();

        return $coursesComponentsWithDetails->groupBy('mapping_id')->map(function ($items) {
            $first = $items->first();
            return [
                'course_id' => $first->course_id,
                'course_component_id' => $first->course_component_id,
                'name' => $first->component_name,
                'weight_percentage' => $first->weight_percentage,
                'details' => $items->map(function ($row) {
                    return [
                        'id' => $row->detail_id,
                        'name' => $row->detail_name,
                        'meeting_day' => $row->meeting_day,
                        'file_extensions' => $row->file_extensions,
                        'notes' => $row->notes,
                    ];
                })->all(),
            ];
        })->values();
    }

    public function findSoftware(string $courseId)
    {
        return CourseSoftware::select([
            "course_id",
            "course_software_id",
            "name",
            "link"
        ])
            ->join(
                'course_software_mapping',
                'course_software_id', 
                'course_software.id'
            )
            ->where("course_id", $courseId)
            ->get();
    }

    public function findProficiencies(string $courseId)
    {
        return CourseProficiency::select([
            "course_id",
            "course_proficiency_id",
            "name",
            "description"
        ])
            ->join(
                'course_proficiency_mapping',
                'course_proficiency_id', 
                'course_proficiencies.id'
            )
            ->where("course_id", $courseId)
            ->get();
    }

    public function syncDetail(Course $course, array $newDetail): array {
        $credit = $newDetail["credit"];

        $weight = match ($credit) {
            4, 2 => [
                'weight' => 1,
                'weight_status' => 'Full Semester',
            ],
            1 => [
                'weight' => 0.5,
                'weight_status' => 'Odd Even Week',
            ],
            default => null,
        };

        $newDetail = array_merge($newDetail, $weight);

        CourseDetail::updateOrCreate(["course_id" => $course->id], $newDetail);
        return $newDetail;
    }

    public function syncComponents(Course $course, array $components): array
    {
        $components = collect($components);
        $componentIds = $components->pluck('id')->toArray();

        $syncComponents = $components->mapWithKeys(function ($component) {
            return [$component['id'] => ['weight_percentage' => $component['weight_percentage']]];
        })->toArray();

        $course->components()->sync($syncComponents);

        $pivotRows = DB::table('course_component_mapping')
            ->where('course_id', $course->id)
            ->whereIn('course_component_id', $componentIds)
            ->get()
            ->keyBy('course_component_id');

        $details = [];
        $currentPivotIds = $pivotRows->pluck('id')->toArray();
        $toBeUpdateDetailIds = [];

        foreach ($components as $component) {
            $pivotId = $pivotRows[$component['id']]->id ?? null;

            if (!$pivotId) continue;

            foreach ($component['details'] as $detail) {
                $newDetail = [
                    'course_component_mapping_id' => $pivotId,
                    'name' => $detail['name'],
                    'meeting_day' => $detail['meeting_day'],
                    'file_extensions' => $detail['file_extensions'],
                    'notes' => $detail['notes'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                if (isset($detail['id'])) {
                    $toBeUpdateDetailIds[] = $newDetail['id'] = $detail['id'];
                }

                $details[] = $newDetail;
            }
        }
        
        CourseComponentMappingDetail::whereIn('course_component_mapping_id', $currentPivotIds)
            ->whereNotIn('id', $toBeUpdateDetailIds)
            ->delete();

        CourseComponentMappingDetail::upsert(
            $details,
            ['id'],
            ['name', 'meeting_day', 'file_extensions', 'notes', 'updated_at']
        );

        return $componentIds;
    }

    public function syncDifficulties(Course $course, array $academicTasks): array
    {
        $academicTasks = collect($academicTasks);
        $academicTaskIds = $academicTasks->pluck('id')->toArray();

        $difficulties = $academicTasks->mapWithKeys(function ($academicTask) {
            return [$academicTask['id'] => [
                'difficulty_level' => $academicTask['difficulty_level']
            ]];
        })->toArray();

        $course->difficulties()->sync($difficulties);

        return $academicTaskIds;
    }
}
