<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuotesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('quotes')->insert([
            [
                'id'                => 1,
                'subject'           => 'Quotation for 10 Dell Laptops',
                'description'       => 'Detailed quotation for TechNova',
                'billing_address'   => json_encode(['city' => 'New York', 'line1' => '221B Street']),
                'shipping_address'  => json_encode(['city' => 'New York', 'line1' => '221B Street']),
                'discount_percent'  => 5,
                'discount_amount'   => 39000,
                'tax_amount'        => 14000,
                'adjustment_amount' => 0,
                'sub_total'         => 780000,
                'grand_total'       => 755000,
                'expired_at'        => '2025-02-10',
                'person_id'         => 1,
                'user_id'           => 1,
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            [
                'id'                => 2,
                'subject'           => 'Quotation for 50 Seagate Hard Drives',
                'description'       => 'Bulk HDD quotation for BlueWave',
                'billing_address'   => json_encode(['city' => 'Chicago', 'line1' => 'Hill Road']),
                'shipping_address'  => json_encode(['city' => 'Chicago', 'line1' => 'Hill Road']),
                'discount_percent'  => 3,
                'discount_amount'   => 6300,
                'tax_amount'        => 3500,
                'adjustment_amount' => 0,
                'sub_total'         => 210000,
                'grand_total'       => 207200,
                'expired_at'        => '2025-02-20',
                'person_id'         => 2,
                'user_id'           => 1,
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
        ]);

        DB::table('quote_items')->insert([

            // -----------------------------
            // Quote #1 → Dell Latitude Laptops
            // -----------------------------
            [
                'sku'              => 'LTP-001',
                'name'             => 'Dell Latitude 5410 Laptop',
                'quantity'         => 10,
                'price'            => 78000.00,
                'coupon_code'      => null,
                'discount_percent' => 5,
                'discount_amount'  => 39000.00,
                'tax_percent'      => 18,
                'tax_amount'       => 14040.00,
                'total'            => (78000 * 10) - 39000 + 14040, // 755040 example
                'product_id'       => 1,
                'quote_id'         => 1,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],

            // -----------------------------
            // Quote #2 → Seagate HDDs
            // -----------------------------
            [
                'sku'              => 'HDP-250',
                'name'             => 'Seagate 1TB External Hard Drive',
                'quantity'         => 50,
                'price'            => 4200.00,
                'coupon_code'      => null,
                'discount_percent' => 3,
                'discount_amount'  => 6300.00,
                'tax_percent'      => 18,
                'tax_amount'       => 3500.00,
                'total'            => (4200 * 50) - 6300 + 3500, // 207200 example
                'product_id'       => 2,
                'quote_id'         => 2,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],

        ]);

    }
}
