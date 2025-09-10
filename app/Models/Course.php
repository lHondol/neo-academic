<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        "code",
        "name",
        "is_active",
    ];

    public function detail() {
        return $this->hasOne(CourseDetail::class)->select([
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
        ]);
    }

    public function components()
    {
        return $this->belongsToMany(CourseComponent::class, CourseComponentMapping::class)
            ->using(CourseComponentMapping::class)
            ->withTimestamps()
            ->withPivot([
                "course_id",
                "course_component_id",
                "name",
                "weight_percentage"
            ]);
    }

    public function software()
    {
        return $this->belongsToMany(CourseSoftware::class, CourseSoftwareMapping::class)
            ->using(CourseSoftwareMapping::class)
            ->withTimestamps()
            ->withPivot([
                "course_id",
                "course_software_id",
                "name",
                "link"
            ]);
    }

    public function proficiencies()
    {
        return $this->belongsToMany(CourseProficiency::class, CourseProficiencyMapping::class)
            ->using(CourseProficiencyMapping::class)
            ->withTimestamps()
            ->withPivot([
                "course_id",
                "course_proficiency_id",
                "name",
                "description"
            ]);
    }

    public function difficulties()
    {
        return $this->belongsToMany(AcademicTask::class);
    }
}
