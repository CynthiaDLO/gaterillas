<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reabastecimiento_eventos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reabastecimiento_id')
                ->constrained('reabastecimientos')
                ->cascadeOnDelete();

            $table->enum('estado', ['pendiente', 'en_proceso', 'entregado', 'cancelado']);
            $table->string('descripcion', 255)->nullable();

            $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['reabastecimiento_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reabastecimiento_eventos');
    }
};
