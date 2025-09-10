<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CourseGroupSeeder::class,
            CourseDepartmentSeeder::class,
            CourseDepartmentEmployeeSeeder::class,
            CourseSeeder::class,
            RoleSeeder::class,
            InternalRoleSeeder::class,
        ]);
    }
}
