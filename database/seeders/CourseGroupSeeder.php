<?php

namespace Database\Seeders;

use App\Models\CourseGroup;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courseGroups = [
            ["name" => "Advanced Database"],
            ["name" => "Database"],
            ["name" => "Multimedia Design"],
            ["name" => "Web"],
            ["name" => "Computer Algorithm"],
            ["name" => "Cyber"],
            ["name" => "Desktop"],
            ["name" => "Mobile"],
            ["name" => "Networking"],
            ["name" => "Programming Analytics"],
            ["name" => "Artificial Intelligence"],
            ["name" => "Business Analytics"],
            ["name" => "Computing"],
            ["name" => "Multimedia Programming"],
            ["name" => "OOP"],
        ];

        foreach ($courseGroups as $courseGroup) {
            CourseGroup::create($courseGroup);
        }
    }
}
