<?php

namespace App\Services;

use App\Models\Generation;
use Illuminate\Database\Eloquent\Collection;

class GenerationService extends BaseCRUDService
{
    public function __construct()
    {
        parent::__construct(Generation::class);
    }

    public function getAllWithUsers(string|null $generationCode = null): Collection
    {
        return Generation::with(['users'])
            ->when(
                !empty($generationCode),
                function ($query) use ($generationCode) {
                    $query->where("code", $generationCode);
                }
            )
            ->get();
    }
}
