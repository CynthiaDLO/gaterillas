<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {

            // Agrega SOLO los que te falten (si ya existen, NO los repitas)
            if (!Schema::hasColumn('pedidos', 'notas_internas')) {
                $table->text('notas_internas')->nullable()->after('direccion');
            }
            if (!Schema::hasColumn('pedidos', 'propina')) {
                $table->decimal('propina', 10, 2)->default(0)->after('total');
            }
            if (!Schema::hasColumn('pedidos', 'prioridad')) {
                $table->string('prioridad', 20)->default('normal')->after('estado');
            }
            if (!Schema::hasColumn('pedidos', 'tiempo_estimado_min')) {
                $table->unsignedSmallInteger('tiempo_estimado_min')->nullable()->after('prioridad');
            }
            if (!Schema::hasColumn('pedidos', 'sucursal_id')) {
                $table->foreignId('sucursal_id')->nullable()->after('metodo_pago')
                    ->constrained('sucursales')->nullOnDelete();
            }
            if (!Schema::hasColumn('pedidos', 'completado_en')) {
                $table->timestamp('completado_en')->nullable()->after('navegador');
            }

            // Índices recomendados
            $table->index(['estado', 'created_at']);
            $table->index('user_id');
            $table->index('sucursal_id');
        });
    }

    public function down(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            // Opcional: revertir (si quieres)
        });
    }
};
