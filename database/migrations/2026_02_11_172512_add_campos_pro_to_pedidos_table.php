<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {

            // ⚙️ Operación pro
            $table->enum('prioridad', ['baja', 'normal', 'alta'])->default('normal')->after('estado');
            $table->unsignedSmallInteger('tiempo_estimado_min')->nullable()->after('prioridad');
            $table->decimal('propina', 10, 2)->default(0)->after('total');
            $table->text('notas_internas')->nullable()->after('direccion');

            // ✅ Relación a sucursales (sin romper tu columna sucursal texto)
            $table->foreignId('sucursal_id')->nullable()->after('metodo_pago')
                ->constrained('sucursales')->nullOnDelete();

            // “snapshot”/texto: tu columna sucursal se queda como respaldo histórico
            // (ya la tienes: sucursal)
        });
    }

    public function down(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('sucursal_id');
            $table->dropColumn(['prioridad', 'tiempo_estimado_min', 'propina', 'notas_internas']);
        });
    }
};
