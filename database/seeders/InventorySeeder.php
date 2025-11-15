<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        DB::table('product_inventories')->insert([
            [
                'id'                    => 1,
                'product_id'            => 1,
                'in_stock'              => 50,
                'allocated'             => 5,
                'warehouse_id'          => null,
                'warehouse_location_id' => null,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'id'                    => 2,
                'product_id'            => 2,
                'in_stock'              => 120,
                'allocated'             => 12,
                'warehouse_id'          => null,
                'warehouse_location_id' => null,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'id'                    => 3,
                'product_id'            => 3,
                'in_stock'              => 80,
                'allocated'             => 7,
                'warehouse_id'          => null,
                'warehouse_location_id' => null,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
        ]);

    }
}
