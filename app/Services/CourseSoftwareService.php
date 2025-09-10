<?php

namespace App\Services;

use App\Models\CourseSoftware;

class CourseSoftwareService extends BaseCRUDService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        parent::__construct(modelName: CourseSoftware::class);
    }
}
