<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseDepartment extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        "faculty_code",
        "name",
    ];
}
