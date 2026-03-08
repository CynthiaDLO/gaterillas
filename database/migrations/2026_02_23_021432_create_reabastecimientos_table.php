<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reabastecimientos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('materia_prima_id')->constrained('materias_primas')->cascadeOnDelete();
            $table->foreignId('proveedor_id')->constrained('proveedores')->cascadeOnDelete();
            $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();

            $table->unsignedInteger('cantidad_solicitada')->default(0);
            $table->unsignedInteger('stock_antes')->default(0);
            $table->unsignedInteger('stock_despues')->default(0);

            $table->enum('estado', ['pendiente', 'entregado', 'cancelado'])->default('pendiente');
            $table->timestamp('programado_para')->nullable(); // now()->addMinute()
            $table->timestamp('entregado_en')->nullable();

            $table->string('nota')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reabastecimientos');
    }
};
