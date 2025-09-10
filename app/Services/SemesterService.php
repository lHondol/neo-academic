<?php

namespace App\Services;

use App\Enums\PeriodPriority;
use App\Models\Semester;
use Illuminate\Support\Str;

class SemesterService extends BaseCRUDService
{
    public function __construct(
        private MessierService $messierService
    ) {
        parent::__construct(Semester::class);
    }

    public function fetchFromMessier()
    {
        $messierSemesters = $this->messierService->getSemesters();
        $semesters = [];

        foreach ($messierSemesters as $messierSemester) {
            $messierSemesterInfo = Str::of($messierSemester->description)
                ->explode(" ");
            $period = $messierSemesterInfo[0];
            $years = Str::of($period)
                ->explode("/");

            $startYear = $years[0];
            $endYear = $years[1] ?? $years[0];

            $messierSemester->is_active = false;
            $messierSemester->start_period = $startYear;
            $messierSemester->end_period = $endYear;
            $messierSemester->priority = PeriodPriority::fromString($period);

            $semesters[] = (array) $messierSemester;
        }

        $this->bulkUpsert(
            values: $semesters,
            uniqueBy: "messier_id",
        );
    }

    private function setActiveSemesterToInactive(): bool
    {
        return Semester::where("is_active", true)->update([
            "is_active" => false,
        ]);
    }

    public function setNewActiveSemester(string $semesterId): Semester|null
    {
        $this->setActiveSemesterToInactive();

        $newActiveSemester = $this->update($semesterId, ["is_active" => true]);

        return $newActiveSemester;
    }
}
