<?php

namespace App\Services;

use App\Models\CourseDepartmentEmployee;

class CourseDepartmentEmployeeService extends BaseCRUDService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        parent::__construct(CourseDepartmentEmployee::class);
    }
}
