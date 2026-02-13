<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pedido_items', function (Blueprint $table) {

            if (!Schema::hasColumn('pedido_items', 'producto_variante_id')) {
                $table->foreignId('producto_variante_id')->nullable()
                    ->after('pedido_id')
                    ->constrained('producto_variantes')
                    ->nullOnDelete();
            }

            // Recomendado: snapshot para histórico (ya lo tienes en tu captura)
            if (!Schema::hasColumn('pedido_items', 'nombre_producto')) {
                $table->string('nombre_producto', 160)->after('producto_variante_id');
            }
            if (!Schema::hasColumn('pedido_items', 'precio_unitario')) {
                $table->decimal('precio_unitario', 10, 2)->after('cantidad');
            }

            $table->index('pedido_id');
            $table->index('producto_variante_id');
        });
    }

    public function down(): void {}
};
