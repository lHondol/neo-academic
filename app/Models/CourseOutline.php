<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseOutline extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        "course_id",
        "topic",
        "mapping_hol",
        "note",
        "effective_date",
        "revision_count",
    ];
}
