<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('reabastecimientos', function (Blueprint $table) {
            $table->enum('tipo_reabastecimiento', ['inmediato', 'espera_1_minuto'])
                ->default('espera_1_minuto')
                ->after('stock_despues');

            $table->enum('motivo', ['falta', 'perdida', 'caducidad', 'dano', 'otra'])
                ->default('falta')
                ->after('tipo_reabastecimiento');

            $table->string('motivo_otro', 255)->nullable()->after('motivo');
        });

        DB::statement("ALTER TABLE reabastecimientos MODIFY estado ENUM('pendiente','en_proceso','entregado','cancelado') NOT NULL DEFAULT 'pendiente'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE reabastecimientos MODIFY estado ENUM('pendiente','entregado','cancelado') NOT NULL DEFAULT 'pendiente'");

        Schema::table('reabastecimientos', function (Blueprint $table) {
            $table->dropColumn([
                'tipo_reabastecimiento',
                'motivo',
                'motivo_otro',
            ]);
        });
    }
};
