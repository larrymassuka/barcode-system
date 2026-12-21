<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('stores')->insert([
            ['name' => 'Main Store', 'code' => 'MAIN', 'location' => 'Dar es Salaam',
             'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Branch 2',   'code' => 'BR2',  'location' => 'Arusha',
             'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // Backfill: all existing records belong to Main Store (id = 1)
        foreach (['users', 'products', 'sales', 'stock_movements', 'categories'] as $t) {
            DB::table($t)->whereNull('store_id')->update(['store_id' => 1]);
        }
    }
}