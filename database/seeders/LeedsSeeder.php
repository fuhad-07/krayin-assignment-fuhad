<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LeedsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('leads')->insert([
            [
                'id'                     => 1,
                'title'                  => 'Laptop Purchase Requirement – TechNova',
                'description'            => 'Client needs 10 laptops for new employees.',
                'lead_value'             => 780000.00,
                'status'                 => 1,
                'person_id'              => 1,
                'user_id'                => 1,
                'lead_source_id'         => 1,
                'lead_type_id'           => 1,
                'lead_pipeline_id'       => 1,
                'lead_pipeline_stage_id' => 1,
                'expected_close_date'    => '2025-01-30',
                'created_at'             => now(),
                'updated_at'             => now(),
            ],
            [
                'id'                     => 2,
                'title'                  => 'Bulk Order for Hard Drives – BlueWave',
                'description'            => 'BlueWave wants 50 external HDDs.',
                'lead_value'             => 210000.00,
                'status'                 => 1,
                'person_id'              => 2,
                'user_id'                => 1,
                'lead_source_id'         => 1,
                'lead_type_id'           => 1,
                'lead_pipeline_id'       => 1,
                'lead_pipeline_stage_id' => 2,
                'expected_close_date'    => '2025-02-10',
                'created_at'             => now(),
                'updated_at'             => now(),
            ],
        ]);

    }
}
