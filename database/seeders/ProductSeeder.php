<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        DB::table('products')->insert([
            [
                'id'          => 1,
                'sku'         => 'LTP-001',
                'name'        => 'Dell Latitude 5410 Laptop',
                'description' => '14-inch business laptop ideal for corporate users',
                'quantity'    => 50,
                'price'       => 78000.00,
                'offer_price' => 68000.00,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'id'          => 2,
                'sku'         => 'HDP-250',
                'name'        => 'Seagate 1TB External Hard Drive',
                'description' => 'Portable USB 3.0 HDD',
                'quantity'    => 120,
                'price'       => 4200.00,
                'offer_price' => 3800.00,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'id'          => 3,
                'sku'         => 'MSE-990',
                'name'        => 'Logitech MX Master 3 Mouse',
                'description' => 'Premium wireless mouse for productivity',
                'quantity'    => 80,
                'price'       => 8500.00,
                'offer_price' => 7900.00,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);

    }
}
