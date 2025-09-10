<?php

namespace App\Services;

use App\Models\CourseEquivalency;
use Illuminate\Support\Collection;

class CourseEquivalencyService extends BaseCRUDService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        parent::__construct(CourseEquivalency::class);
    }
}
