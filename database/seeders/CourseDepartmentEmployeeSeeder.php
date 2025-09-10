<?php

namespace Database\Seeders;

use App\Models\CourseDepartment;
use App\Models\CourseDepartmentEmployee;
use Arr;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseDepartmentEmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courseDepartmentGroupByName = CourseDepartment::get([
            "id",
            "name"
        ])->keyBy("name");

        $employees = [
            ["lecturer_code" => "D0000", "name" => "Chrisando Ryan Pardomuan Siahaan, S.Kom., M.Kom", "email" => "chrisando.pardomuan@binus.edu", "phone_number" => "+6285694540535", "department" => "Cyber Security"],
            ["lecturer_code" => "D0316", "name" => "Dr. Ir. Lukas Siswanto Tanutama, M.M.", "email" => "lukast12@binus.edu", "phone_number" => "-", "department" => "Computer Engineering"],
            ["lecturer_code" => "D0632", "name" => "H. Mohammad Subekti, BE, M.Sc.", "email" => "subekti12450@yahoo.com", "phone_number" => "+6285695765725", "department" => "Computer Science"],
            ["lecturer_code" => "D1519", "name" => "Ir. Santoso Budijono, M.M.", "email" => "Santoso_budijono@binus.ac.id", "phone_number" => "+62818182486", "department" => "Computer Engineering"],
            ["lecturer_code" => "D1832", "name" => "Hady Pranoto, S.Kom., M.T.I.", "email" => "hady@binus.edu", "phone_number" => "+6287782101560", "department" => "Computer Science"],
            ["lecturer_code" => "D2632", "name" => "Dr. Zulfany Erlisa Rasjid, B.Sc., MMSI.", "email" => "-", "phone_number" => "+62818764566", "department" => "Computer Science"],
            ["lecturer_code" => "D2971", "name" => "Dr. Eka Miranda, S.Kom., MMSI.", "email" => "ekamiranda@binus.ac.id", "phone_number" => "-", "department" => "Information Systems"],
            ["lecturer_code" => "D3039", "name" => "Rudy Susanto, S.Kom., M.T.I.", "email" => "rudy.susanto@binus.ac.id", "phone_number" => "+628567771337", "department" => "Computer Engineering"],
            ["lecturer_code" => "D3087", "name" => "Dr. Afan Galih Salman, S.T., M.Si.", "email" => "asalman@binus.edu", "phone_number" => "+628161120631", "department" => "Mobile Application & Technology"],
            ["lecturer_code" => "D3219", "name" => "Dr. Tanty Oktavia, S.Kom., M.M.", "email" => "toktavia@binus.edu", "phone_number" => "+628158223409", "department" => "Information Systems"],
            ["lecturer_code" => "D3366", "name" => "Bayu Kanigoro, S.Kom., M.T.", "email" => "bkanigoro@binus.edu", "phone_number" => "+6281315977645", "department" => "Computer Science"],
            ["lecturer_code" => "D3408", "name" => "Mediana Aryuni, S.Kom., M.Kom.", "email" => "-", "phone_number" => "-", "department" => "Information Systems"],
            ["lecturer_code" => "D3557", "name" => "Andry Chowanda, S.Kom., MM., Ph.D., MBCS., CCP", "email" => "achowanda@binus.edu", "phone_number" => "+6285939118930", "department" => "Game Application & Technology"],
            ["lecturer_code" => "D3644", "name" => "Ina Melati, S.E., M.M.", "email" => "imelati@binus.edu", "phone_number" => "-", "department" => "Management"],
            ["lecturer_code" => "D3690", "name" => "Dr. Derwin Suhartono, S.Kom., MTI", "email" => "dsuhartono@binus.edu", "phone_number" => "+6281288004495", "department" => "Computer Science"],
            ["lecturer_code" => "D4406", "name" => "Yakob Utama Chandra, SE., MMSI, CDMS, CBDMP, CDAP", "email" => "yakob.chandra@binus.edu", "phone_number" => "+628118302906", "department" => "Information Systems"],
            ["lecturer_code" => "D4554", "name" => "Alvina Aulia, S.Kom., M.TI.", "email" => "aaulia@binus.edu", "phone_number" => "+6281298727348", "department" => "Computer Science"],
            ["lecturer_code" => "D5181", "name" => "Ferdianto, S.Kom., M.MSI", "email" => "ferdianto@binus.edu", "phone_number" => "+6281310895888", "department" => "Information Systems"],
            ["lecturer_code" => "D5298", "name" => "Thomas Galih Satria, S.Kom., M.TI.", "email" => "tsatria@binus.edu", "phone_number" => "+628999772790", "department" => "Game Application & Technology"],
            ["lecturer_code" => "D6420", "name" => "Dr. Maria Susan Anggreainy, S.Kom., M.Kom.", "email" => "maria.anggreainy@binus.edu", "phone_number" => "+6281314176234", "department" => "Computer Science"],
            ["lecturer_code" => "D6661", "name" => "Ika Dyah Agustia Rachmawati, S.Kom, M.Kom.", "email" => "ika.rachmawati@binus.edu", "phone_number" => "-", "department" => "Cyber Security"],
            ["lecturer_code" => "D7018", "name" => "Shania Priccilia, S.Kom., M.Kom.", "email" => "shania.priccilia@binus.edu", "phone_number" => "+6281297349479", "department" => "Computer Science"],
        ];

        foreach ($employees as $employee) {
            $courseDepartment = Arr::get($courseDepartmentGroupByName, $employee['department']);

            if ($courseDepartment) {
                CourseDepartmentEmployee::create([
                    "name" => $employee["name"],
                    "lecturer_code" => $employee["lecturer_code"],
                    "email" => $employee["email"] ?? null,
                    "phone_number" => $employee["phone_number"] ?? null,
                    "course_department_id" => $courseDepartment->id,
                ]);
            }
        }
    }
}
