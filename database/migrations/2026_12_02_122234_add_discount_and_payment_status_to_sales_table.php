<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->decimal('subtotal', 10, 2)->default(0)->after('user_id');
            $table->decimal('discount', 10, 2)->default(0)->after('subtotal');
            $table->string('payment_status')->default('paid')->after('total_amount');
            $table->decimal('amount_paid', 10, 2)->default(0)->after('payment_status');
            $table->string('customer_name')->nullable()->after('amount_paid');
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn(['subtotal', 'discount', 'payment_status', 'amount_paid', 'customer_name']);
        });
    }
};