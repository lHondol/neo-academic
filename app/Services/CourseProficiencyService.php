<?php

namespace App\Services;

use App\Models\CourseProficiency;

class CourseProficiencyService extends BaseCRUDService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        parent::__construct(CourseProficiency::class);
    }
}
