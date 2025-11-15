<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Webkul\Installer\Database\Seeders\DatabaseSeeder as KrayinDatabaseSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Truncate all tables you want to clean before seeding
        DB::table('persons')->truncate();
        DB::table('organizations')->truncate();
        // DB::table('users')->truncate();
        DB::table('products')->truncate();
        DB::table('product_inventories')->truncate();
        DB::table('leads')->truncate();
        DB::table('quotes')->truncate();
        // Add your other tables as needed...

        // Re-enable foreign key checks
        // DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        $this->call([
        ContactsSeeder::class,
        ProductSeeder::class,
        InventorySeeder::class,
        LeedsSeeder::class,
        QuotesSeeder::class,
        ]);
    }
}
