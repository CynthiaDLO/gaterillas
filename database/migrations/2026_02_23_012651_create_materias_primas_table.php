<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('materias_primas', function (Blueprint $table) {
            $table->id();

            $table->string('nombre', 160);
            $table->string('categoria', 60)->nullable(); // tapioca|banderilla|ambos
            $table->string('unidad', 20)->default('pzas'); // pzas, kg, lt, etc.

            $table->unsignedInteger('cantidad_actual')->default(0);
            $table->unsignedInteger('minimo')->default(10);
            $table->unsignedInteger('maximo')->default(100);

            $table->decimal('costo_unitario', 10, 2)->default(0);
            $table->string('ubicacion', 120)->nullable(); // almacén, cocina, etc.
            $table->string('sku', 80)->nullable();
            $table->date('caducidad')->nullable();

            $table->foreignId('proveedor_id')->nullable()->constrained('proveedores')->nullOnDelete();

            $table->boolean('activo')->default(true);
            $table->text('descripcion')->nullable();

            $table->timestamps();

            $table->index(['nombre', 'categoria', 'activo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materias_primas');
    }
};
