<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseDepartmentEmployee extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        "course_department_id",
        "lecturer_code",
        "name",
        "email",
        "phone_number"
    ];

    public function course_department() {
        return $this->belongsTo(CourseDepartment::class)->select(["id", "name"]);
    }
}
