<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('code')->nullable()->after('id');
            $table->string('part_number')->nullable()->after('code');
            $table->string('stock')->nullable()->after('specs');
            $table->decimal('purchase_price', 12, 2)->nullable()->after('price');
            $table->decimal('sale_price', 12, 2)->nullable()->after('purchase_price');
            $table->string('source')->default('manual')->after('sort_order');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['code', 'part_number', 'stock', 'purchase_price', 'sale_price', 'source']);
        });
    }
};
