<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $table->string('shipping_option', 40)->nullable()->after('quantity');
            $table->unsignedSmallInteger('shipping_regular_price')->nullable()->after('shipping_option');
            $table->unsignedSmallInteger('shipping_sale_price')->nullable()->after('shipping_regular_price');
        });
    }

    public function down(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $table->dropColumn([
                'shipping_option',
                'shipping_regular_price',
                'shipping_sale_price',
            ]);
        });
    }
};
