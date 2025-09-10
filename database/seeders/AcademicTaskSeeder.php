<?php

namespace Database\Seeders;

use App\Models\AcademicTask;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AcademicTaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $academicTasks = [
            [
                "prefix_name" => "Teaching",
            ],
            [
                "prefix_name" => "Case Making",
                "name" => "Practicum",
            ],
            [
                "prefix_name" => "Case Making",
                "name" => "Assignment",
            ],
            [
                "prefix_name" => "Case Making",
                "name" => "Final Exam"
            ],
            [
                "prefix_name" => "Case Making",
                "name" => "Project"
            ],
            [
                "prefix_name" => "Correction",
                "name" => "Assignment"
            ],
            [
                "prefix_name" => "Correction",
                "name" => "Final Exam"
            ],
            [
                "prefix_name" => "Correction",
                "name" => "Project"
            ],
        ];

        foreach ($academicTasks as $academicTask) {
            AcademicTask::create($academicTask);
        }
    }
}
