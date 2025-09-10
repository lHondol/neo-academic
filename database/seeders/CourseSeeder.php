<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Uuid;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table("courses")->insert([
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6045",
                "name" => "ALGORITHM_&_PROGRAMMING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6047",
                "name" => "ALGORITHM_AND_PROGRAMMING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6047016",
                "name" => "ALGORITHM_AND_PROGRAMMING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6048",
                "name" => "DATA_STRUCTURES_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6048016",
                "name" => "DATA_STRUCTURES_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6051",
                "name" => "WEB_PROGRAMMING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6051049",
                "name" => "WEB_PROGRAMMING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6064049",
                "name" => "GEOGRAPHICAL_INFORMATION_SYSTEM_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6099016",
                "name" => "ADVANCED_OBJECT_ORIENTED_PROGRAMMING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6114001",
                "name" => "PATTERN_SOFTWARE_DESIGN_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6115001",
                "name" => "OBJECT_ORIENTED_ANALYSIS_&_DESIGN_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6120",
                "name" => "NETWORK_PROGRAMMING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6122001",
                "name" => "FRAMEWORK_LAYER_ARCHITECTURE_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6140",
                "name" => "DATA_MINING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6140049",
                "name" => "DATA_MINING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6144001",
                "name" => "WEB_PROGRAMMING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6153001",
                "name" => "OPERATING_SYSTEM_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6175",
                "name" => "OBJECT_ORIENTED_PROGRAMMING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6176001",
                "name" => "HUMAN_AND_COMPUTER_INTERACTION_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6176049",
                "name" => "HUMAN_AND_COMPUTER_INTERACTION_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6178003",
                "name" => "INTRODUCTION_TO_PROGRAMMING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6183",
                "name" => "SECURE_WEB_PROGRAMMING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6226001",
                "name" => "COMPETITIVE_PROGRAMMING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6231001",
                "name" => "HUMAN_AND_COMPUTER_INTERACTION_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6232001",
                "name" => "HUMAN_AND_COMPUTER_INTERACTION_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6405",
                "name" => "WEBSITE_DESIGN_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6543",
                "name" => "SECURE_PROGRAMMING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6544",
                "name" => "NETWORK_PENETRATION_TESTING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6546",
                "name" => "NETWORK_ADMINISTRATION_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6548001",
                "name" => "PROGRAMMING_FOR_PENETRATION_TESTING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6579",
                "name" => "BIG_DATA_PROCESSING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6580",
                "name" => "DATABASE_ADMINISTRATION_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6583",
                "name" => "COMPUTER_GRAPHICS_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6584001",
                "name" => "NETWORK_AND_SYSTEM_PROGRAMMING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6589001",
                "name" => "GAME_DESIGN_PROGRAMMING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6590001",
                "name" => "GEOGRAPHICAL_INFORMATION_SYSTEM_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6681",
                "name" => "WEB_PROGRAMMING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6683",
                "name" => "INTRODUCTION_TO_ARTIFICIAL_INTELLIGENCE_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6708",
                "name" => "OBJECT_ORIENTED_PROGRAMMING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6708016",
                "name" => "OBJECT_ORIENTED_PROGRAMMING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6710001",
                "name" => "DISTRIBUTED_CLOUD_COMPUTING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6714011",
                "name" => "INTRODUCTION_TO_PROGRAMMING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6799001",
                "name" => "DATABASE_TECHNOLOGY_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6799049",
                "name" => "DATABASE_TECHNOLOGY_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6800001",
                "name" => "HUMAN_AND_COMPUTER_INTERACTION_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6800049",
                "name" => "HUMAN_AND_COMPUTER_INTERACTION_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6822001",
                "name" => "SPEECH_RECOGNITION_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6826",
                "name" => "DEEP_LEARNING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6827001",
                "name" => "LINUX_SYSTEM_ADMINISTRATION_AND_SECURITY_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6830001",
                "name" => "MACHINE_LEARNING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6844001",
                "name" => "MOBILE_PENETRATION_TESTING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6877052",
                "name" => "INTRODUCTION_TO_PROGRAMMING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6879051",
                "name" => "DATA_STRUCTURES_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6883001",
                "name" => "AUTOMATION_TESTING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6888056",
                "name" => "BASIC_PROGRAMMING_FOR_BIOTECHNOLOGY_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP6897051",
                "name" => "GAME_DESIGN_&_PROGRAMMING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP7066",
                "name" => "EXPERT_SYSTEMS_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP7084",
                "name" => "MULTIMEDIA_SYSTEMS_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP7094",
                "name" => "MULTIMEDIA_PROGRAMMING_FOUNDATION_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP7116",
                "name" => "COMPUTER_VISION_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP7116016",
                "name" => "COMPUTER_VISION_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP7126",
                "name" => "ARTIFICIAL_INTELLIGENCE_IN_GAMES_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP7142001",
                "name" => "POPULAR_NETWORK_TECHNOLOGY_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP8108016",
                "name" => "NATURAL_LANGUAGE_PROCESSING_COMP",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COMP8129001",
                "name" => "USER_EXPERIENCE_COSC",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COSC6050003",
                "name" => "PROGRAMMING_FOR_BUSINESS_COSC",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "COSC6090010",
                "name" => "OBJECT_ORIENTED_PROGRAMMING_CPEN",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "CPEN6098",
                "name" => "COMPUTER_NETWORKS_CPEN",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "CPEN6098010",
                "name" => "COMPUTER_NETWORKS_CPEN",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "CPEN6098049",
                "name" => "COMPUTER_NETWORKS_CPEN",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "CPEN6102",
                "name" => "NETWORK_SECURITY_ADMINISTRATION_CPEN",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "CPEN6108001",
                "name" => "COMPUTER_NETWORKS_CPEN",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "CPEN6109001",
                "name" => "COMPUTER_NETWORKS_CPEN",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "CPEN6247001",
                "name" => "COMPUTER_NETWORKS_CPEN",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "CPEN6247049",
                "name" => "COMPUTER_NETWORKS_CPEN",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "ISYS6078",
                "name" => "DATABASE_DESIGN_AND_APPLICATION_ISYS",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "ISYS6084",
                "name" => "DATABASE_ISYS",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "ISYS6084005",
                "name" => "DATABASE_ISYS",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "ISYS6123003",
                "name" => "INTRODUCTION_TO_DATABASE_SYSTEMS_ISYS",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "ISYS6169001",
                "name" => "DATABASE_SYSTEMS_ISYS",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "ISYS6169016",
                "name" => "DATABASE_SYSTEMS_ISYS",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "ISYS6170",
                "name" => "DATA_WAREHOUSE_ISYS",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "ISYS6172",
                "name" => "DATABASE_DESIGN_ISYS",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "ISYS6197",
                "name" => "BUSINESS_APPLICATION_DEVELOPMENT_ISYS",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "ISYS6200",
                "name" => "DATA_WAREHOUSE_ISYS",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "ISYS6211",
                "name" => "WEB_BASED_APPLICATION_DEVELOPMENT_ISYS",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "ISYS6211003",
                "name" => "WEB_BASED_APPLICATION_DEVELOPMENT_ISYS",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "ISYS6279001",
                "name" => "DATABASE_SYSTEMS_ISYS",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "ISYS6280001",
                "name" => "DATABASE_SYSTEMS_ISYS",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "ISYS6623003",
                "name" => "PREDICTIVE_ANALYTICS_ISYS",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "ISYS6721052",
                "name" => "INTRODUCTION_TO_DATABASE_SYSTEMS_ISYS",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "ISYS6898003",
                "name" => "ALGORITHM_AND_PROGRAMMING_ISYS",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "MATH6168",
                "name" => "COMPUTER_VISION_MATH",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "MATH6183",
                "name" => "SCIENTIFIC_COMPUTING_MATH",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "MATH6183016",
                "name" => "SCIENTIFIC_COMPUTING_MATH",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "MATH6201051",
                "name" => "SCIENTIFIC_COMPUTING_MKTG",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "MOBI6002",
                "name" => "MOBILE_OBJECT_ORIENTED_PROGRAMMING_MOBI",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "MOBI6006",
                "name" => "MOBILE_COMMUNITY_SOLUTION_MOBI",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "MOBI6006003",
                "name" => "MOBILE_COMMUNITY_SOLUTION_MOBI",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "MOBI6009001",
                "name" => "MOBILE_MULTIMEDIA_SOLUTION_MOBI",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "MOBI6012001",
                "name" => "WEB_DESIGN_MOBI",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "MOBI6021016",
                "name" => "MOBILE_PROGRAMMING_MOBI",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "MOBI6026001",
                "name" => "MOBILE_CLOUD_COMPUTING_MOBI",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "SCIE6062",
                "name" => "COMPUTATIONAL_BIOLOGY_SCIE",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "SCIE6062016",
                "name" => "COMPUTATIONAL_BIOLOGY_SCIE",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "SCIE6063",
                "name" => "COMPUTATIONAL_PHYSICS_SCIE",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "SCIE6063016",
                "name" => "COMPUTATIONAL_PHYSICS_SCIE",
                "is_active" => true
            ],
            [
                "id" => Uuid::uuid4(),
                "code" => "SCIE6079051",
                "name" => "COMPUTATIONAL_PHYSICS_SCIE",
                "is_active" => true
            ]
        ]);
    }
}
