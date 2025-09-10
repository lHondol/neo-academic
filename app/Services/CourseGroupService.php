<?php

namespace App\Services;

use App\Models\CourseGroup;

class CourseGroupService extends BaseCRUDService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        parent::__construct(CourseGroup::class);
    }
}
