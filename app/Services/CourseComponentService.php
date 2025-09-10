<?php

namespace App\Services;

use App\Models\CourseComponent;

class CourseComponentService extends BaseCRUDService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        parent::__construct(CourseComponent::class);
    }
}
