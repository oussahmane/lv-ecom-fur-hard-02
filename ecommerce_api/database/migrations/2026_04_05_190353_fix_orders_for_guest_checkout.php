<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Check if user_id exists before changing to nullable
            if (Schema::hasColumn('orders', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->change();
            }
            
            // Add guest fields if they don't exist
            if (!Schema::hasColumn('orders', 'customer_name')) {
                $table->string('customer_name')->after('user_id')->nullable();
                $table->string('customer_email')->after('customer_name')->nullable();
                $table->string('customer_phone')->after('customer_email')->nullable();
                $table->string('shipping_address')->after('customer_phone')->nullable();
                $table->string('city')->after('shipping_address')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable(false)->change();
            }
            
            $table->dropColumn([
                'customer_name', 
                'customer_email', 
                'customer_phone', 
                'shipping_address', 
                'city'
            ]);
        });
    }
};
