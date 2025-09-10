<?php

namespace Database\Seeders;

use App\Models\InternalRole;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InternalRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ["name" => "Academic Section Head"],
            ["name" => "Subject Development Officer"],
            ["name" => "Assistant Development Officer"],
            ["name" => "Lectur Specialist"],
            ["name" => "Subject Coordinator"],
        ];

        foreach ($roles as $role) {
            InternalRole::updateOrCreate(
                ['name' => $role['name']],
                []
            );
        }
    }
}
