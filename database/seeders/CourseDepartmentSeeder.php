<?php

namespace Database\Seeders;

use App\Models\CourseDepartment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseDepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courseDepartments = [
            ["faculty_code" => "SOIS", "name" => "Information Systems"],
            ["faculty_code" => "SOCS", "name" => "Cyber Security"],
            ["faculty_code" => "SOCS", "name" => "Mobile Application & Technology"],
            ["faculty_code" => "SOCS", "name" => "Game Application & Technology"],
            ["faculty_code" => "SOCS", "name" => "Computer Science"],
            ["faculty_code" => "SOBM", "name" => "Management"],
            ["faculty_code" => "MATH", "name" => "Mathematics & Statistics"],
            ["faculty_code" => "FOE", "name" => "Computer Engineering"],
        ];

        foreach ($courseDepartments as $courseDepartment) {
            CourseDepartment::create($courseDepartment);
        }
    }
}
