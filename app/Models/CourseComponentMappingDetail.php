<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseComponentMappingDetail extends Model
{
    use HasUuids;

    protected $fillable = [
        "course_component_mapping_id",
        "name",
        "meeting_day",
        "file_extensions",
        "notes",
    ];
}
