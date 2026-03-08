<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('materias_primas', function (Blueprint $table) {
            $table->enum('tipo_reabastecimiento', ['inmediato', 'espera_1_minuto'])
                ->default('espera_1_minuto')
                ->after('proveedor_id');
        });
    }

    public function down(): void
    {
        Schema::table('materias_primas', function (Blueprint $table) {
            $table->dropColumn('tipo_reabastecimiento');
        });
    }
};
