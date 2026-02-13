<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->string('metodo_pago')->nullable()->after('estado');
            $table->string('sucursal')->nullable()->after('metodo_pago');
            $table->string('navegador')->nullable()->after('sucursal');
            $table->timestamp('completado_en')->nullable()->after('navegador');
        });
    }

    public function down(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropColumn([
                'metodo_pago',
                'sucursal',
                'navegador',
                'completado_en'
            ]);
        });
    }
};
