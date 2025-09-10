<?php

namespace App\Services;

use App\Models\InternalRole;
use App\Models\Role;

class InternalRoleService extends BaseCRUDService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        parent::__construct(InternalRole::class);
    }

    public function findByName(string $name)
    {
        return InternalRole::where("name", $name)
            ->first();
    }
}
