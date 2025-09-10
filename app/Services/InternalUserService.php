<?php

namespace App\Services;

use App\Models\InternalUser;
use App\Models\User;

class InternalUserService extends BaseCRUDService
{
    public function __construct() {
        parent::__construct(InternalUser::class);
    }
}