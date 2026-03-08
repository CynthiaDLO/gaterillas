<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MateriaPrima;

class MateriasPrimasSeeder extends Seeder
{
    public function run(): void
    {
        $items = [

            // --- TAPIOCA ---
            ['Fécula de tapioca', 'tapioca', 'kg', 40, 10, 100, 45, 'Almacén Seco', 'TAP-001'],
            ['Azúcar mascabado', 'tapioca', 'kg', 35, 10, 100, 30, 'Almacén Seco', 'TAP-002'],
            ['Melaza', 'tapioca', 'lt', 20, 10, 100, 55, 'Almacén Seco', 'TAP-003'],

            ['Leche entera', 'tapioca', 'lt', 25, 10, 100, 22, 'Refrigeración', 'TAP-004'],
            ['Leche deslactosada', 'tapioca', 'lt', 18, 10, 100, 24, 'Refrigeración', 'TAP-005'],
            ['Agua purificada', 'tapioca', 'lt', 80, 20, 200, 8, 'Almacén', 'TAP-006'],
            ['Leche condensada', 'tapioca', 'lt', 15, 5, 50, 38, 'Refrigeración', 'TAP-007'],
            ['Miel natural', 'tapioca', 'kg', 10, 5, 50, 90, 'Almacén Seco', 'TAP-008'],

            ['Taro en polvo', 'tapioca', 'kg', 12, 5, 50, 120, 'Almacén Seco', 'TAP-009'],
            ['Matcha en polvo', 'tapioca', 'kg', 8, 5, 50, 150, 'Almacén Seco', 'TAP-010'],
            ['Puré de fresa', 'tapioca', 'kg', 10, 5, 50, 70, 'Refrigeración', 'TAP-011'],
            ['Puré de guayaba', 'tapioca', 'kg', 10, 5, 50, 65, 'Refrigeración', 'TAP-012'],
            ['Jarabe saborizado', 'tapioca', 'lt', 20, 5, 80, 60, 'Almacén', 'TAP-013'],

            // --- BANDERILLA ---
            ['Harina de trigo', 'banderilla', 'kg', 50, 10, 100, 18, 'Almacén Seco', 'BAN-001'],
            ['Harina de maíz', 'banderilla', 'kg', 40, 10, 100, 20, 'Almacén Seco', 'BAN-002'],
            ['Harina de arroz glutinoso', 'banderilla', 'kg', 25, 5, 80, 35, 'Almacén Seco', 'BAN-003'],
            ['Polvo para hornear', 'banderilla', 'kg', 5, 2, 20, 85, 'Almacén Seco', 'BAN-004'],
            ['Huevo', 'banderilla', 'pzas', 120, 30, 300, 3, 'Refrigeración', 'BAN-005'],
            ['Sal', 'banderilla', 'kg', 20, 5, 50, 10, 'Almacén Seco', 'BAN-006'],
            ['Azúcar refinada', 'banderilla', 'kg', 25, 5, 80, 18, 'Almacén Seco', 'BAN-007'],

            ['Salchicha tradicional', 'banderilla', 'pzas', 60, 10, 200, 7, 'Refrigeración', 'BAN-008'],
            ['Queso mozzarella', 'banderilla', 'kg', 15, 5, 60, 110, 'Refrigeración', 'BAN-009'],

            ['Panko', 'banderilla', 'kg', 12, 5, 50, 75, 'Almacén Seco', 'BAN-010'],
            ['Papa en cubos', 'banderilla', 'kg', 18, 5, 60, 28, 'Refrigeración', 'BAN-011'],
            ['Ramen triturado', 'banderilla', 'kg', 10, 5, 50, 40, 'Almacén Seco', 'BAN-012'],
            ['Hojuelas de maíz', 'banderilla', 'kg', 8, 5, 50, 32, 'Almacén Seco', 'BAN-013'],

            ['Catsup', 'ambos', 'lt', 15, 5, 50, 45, 'Almacén', 'GEN-001'],
            ['Mostaza', 'ambos', 'lt', 10, 5, 50, 38, 'Almacén', 'GEN-002'],
            ['Salsa chipotle', 'ambos', 'lt', 8, 5, 40, 55, 'Almacén', 'GEN-003'],
            ['Aderezo ranch', 'ambos', 'lt', 10, 5, 40, 60, 'Refrigeración', 'GEN-004'],
        ];

        foreach ($items as $i) {
            MateriaPrima::create([
                'nombre' => $i[0],
                'categoria' => $i[1],
                'unidad' => $i[2],
                'cantidad_actual' => $i[3],
                'minimo' => $i[4],
                'maximo' => $i[5],
                'costo_unitario' => $i[6],
                'ubicacion' => $i[7],
                'sku' => $i[8],
                'activo' => true,
            ]);
        }
    }
}
