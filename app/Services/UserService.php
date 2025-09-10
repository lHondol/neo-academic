<?php

namespace App\Services;

use App\Models\User;

class UserService extends BaseCRUDService
{
    public function __construct(
        private MessierService $messierService,
        private GenerationService $generationService,
    ) {
        parent::__construct(User::class);
    }

    public function fetchFromMessier()
    {
        $messierAssistants = $this->messierService->getAssistants();
        $messierAssistantCount = count($messierAssistants);

        $generationMap = [];
        $generations = [];
        $users = [];

        foreach ($messierAssistants as $idx => $messierAssistant) {
            if (
                !empty($messierAssistant->generation_code) &&
                !isset($generationMap[$messierAssistant->generation_code])
            ) {
                $generationMap[$messierAssistant->generation_code] = true;
                $generations[]['code'] = $messierAssistant->generation_code;
            }

            if ($idx == $messierAssistantCount - 1) {
                $this->generationService->bulkUpsert(
                    values: $generations,
                    uniqueBy: "code",
                );
            }

            $users[$messierAssistant->binusian_id][] = $messierAssistant;
        }

        $users = collect($users)->map(function ($values) {
            if (count($values) > 1) {
                $values = collect($values)->filter(function ($user) {
                    return $user->generation_code !== "Part-Timer";
                });
            }
            // Cast MessierAssistantDto to assosiative array for upsert needs
            return (array) collect($values)->first();
        })->values()
            ->toArray();

        $this->bulkUpsert(
            values: $users,
            uniqueBy: "binusian_id",
            update: ["is_active"],
        );

        $binusianIds = collect($users)->pluck('binusian_id')->toArray();

        $newUsers = User::whereIn('binusian_id', $binusianIds)
            ->whereDoesntHave('roles')
            ->get();

        foreach ($newUsers as $user) {
            $user->assignRole("Assistant");
        }
    }

    public function findByBinusianId(string $binusianId): User|null
    {
        return User::where("binusian_id", $binusianId)
            ->first();
    }

    public function getMe(): ?\Illuminate\Contracts\Auth\Authenticatable
    {
        return auth()->user();
    }
}
