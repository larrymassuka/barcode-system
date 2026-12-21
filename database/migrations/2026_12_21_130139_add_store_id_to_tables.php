<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['users', 'products', 'sales', 'stock_movements', 'categories'] as $t) {
            Schema::table($t, function (Blueprint $table) {
                $table->foreignId('store_id')->nullable()->after('id')
                      ->constrained()->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        foreach (['users', 'products', 'sales', 'stock_movements', 'categories'] as $t) {
            Schema::table($t, function (Blueprint $table) {
                $table->dropConstrainedForeignId('store_id');
            });
        }
    }
};