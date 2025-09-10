<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class CourseComponentMapping extends Pivot
{
    use HasUuids;

    public function details() {
        return $this->hasMany(CourseComponentMappingDetail::class);
    }
}
