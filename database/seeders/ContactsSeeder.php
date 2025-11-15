<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContactsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        DB::table('organizations')->insert([
            [
                'id'         => 1,
                'name'       => 'TechNova Solutions',
                'address'    => json_encode(['city' => 'New York', 'country' => 'USA']),
                'user_id'    => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id'         => 2,
                'name'       => 'BlueWave Enterprises',
                'address'    => json_encode(['city' => 'Chicago', 'country' => 'USA']),
                'user_id'    => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        DB::table('persons')->insert([
            [
                'id'              => 1,
                'name'            => 'John Carter',
                'emails'          => json_encode(['john.carter@example.com']),
                'contact_numbers' => json_encode(['+1 555 201 8899']),
                'organization_id' => 1,
                'job_title'       => 'Sales Manager',
                'unique_id'       => 'PERS-1001',
                'user_id'         => 1,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'id'              => 2,
                'name'            => 'Emma Wilson',
                'emails'          => json_encode(['emma.wilson@example.com']),
                'contact_numbers' => json_encode(['+1 555 440 1200']),
                'organization_id' => 2,
                'job_title'       => 'IT Procurement Lead',
                'unique_id'       => 'PERS-1002',
                'user_id'         => 1,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
        ]);

    }
}
