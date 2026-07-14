<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_descriptions', function (Blueprint $table) {
            $table->decimal('unit_price', 12, 2)->nullable()->after('product_sku');
            $table->string('product_image')->nullable()->after('unit_price');
        });
    }

    public function down(): void
    {
        Schema::table('order_descriptions', function (Blueprint $table) {
            $table->dropColumn(['unit_price', 'product_image']);
        });
    }
};
