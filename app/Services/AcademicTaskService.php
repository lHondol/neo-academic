<?php

namespace App\Services;

use App\Models\AcademicTask;
use App\Models\CourseDepartment;

class AcademicTaskService extends BaseCRUDService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        parent::__construct(AcademicTask::class);
    }
}
