<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseDetail extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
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
    ];
}
