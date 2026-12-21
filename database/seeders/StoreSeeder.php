<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // Two stores — idempotent (won't crash if they already exist)
        DB::table('stores')->updateOrInsert(
            ['code' => 'MAIN'],
            [
                'name'       => 'Main Store',
                'location'   => 'Dar es Salaam',
                'is_active'  => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        DB::table('stores')->updateOrInsert(
            ['code' => 'BR2'],
            [
                'name'       => 'Branch 2',
                'location'   => 'Arusha',
                'is_active'  => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        // Backfill: all existing records belong to Main Store (id = 1)
        foreach (['users', 'products', 'sales', 'stock_movements', 'categories'] as $t) {
            DB::table($t)->whereNull('store_id')->update(['store_id' => 1]);
        }
    }
}