<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pedido_items', function (Blueprint $table) {
            $table->foreignId('producto_variante_id')
                ->nullable()
                ->after('pedido_id')
                ->constrained('producto_variantes')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pedido_items', function (Blueprint $table) {
            $table->dropForeign(['producto_variante_id']);
            $table->dropColumn('producto_variante_id');
        });
    }
};
