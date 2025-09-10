<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseEquivalency extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        "content_type",
    ];

    public function courses()
    {
        return $this->belongsToMany(Course::class, CourseEquivalencyMapping::class)
            ->using(CourseEquivalencyMapping::class)
            ->select([
                'courses.id', 
                'courses.code', 
                'courses.name'
            ]);
    }
}
