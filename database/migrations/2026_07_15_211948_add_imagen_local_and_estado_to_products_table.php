<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('imagen_local')->nullable()->after('image');
            $table->string('estado')->default('activo')->after('proveedor');
            $table->index('estado');
            $table->index('code');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['imagen_local', 'estado']);
            $table->dropIndex(['estado']);
            $table->dropIndex(['code']);
        });
    }
};
