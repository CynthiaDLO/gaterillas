<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Proveedor;

class ProveedoresSeeder extends Seeder
{
    public function run(): void
    {
        $proveedores = [

            [
                'nombre' => 'Distribuidora Lácteos del Centro',
                'razon_social' => 'Lácteos del Centro S.A. de C.V.',
                'rfc' => 'LDC230101ABC',
                'contacto' => 'Carlos Martínez',
                'email' => 'ventas@lacteoscentro.com',
                'telefono' => '4491234567',
                'ciudad' => 'Aguascalientes',
                'estado' => 'AGS',
                'condiciones_pago' => '15 días',
                'tiempo_entrega_dias' => 1,
                'calificacion' => 4.8,
                'activo' => true,
            ],

            [
                'nombre' => 'Insumos Coreanos MX',
                'razon_social' => 'Importaciones Asia Food S.A.',
                'rfc' => 'ICM230101XYZ',
                'contacto' => 'Mariana López',
                'email' => 'ventas@asiamx.com',
                'telefono' => '4497654321',
                'ciudad' => 'CDMX',
                'estado' => 'CDMX',
                'condiciones_pago' => 'Contado',
                'tiempo_entrega_dias' => 3,
                'calificacion' => 4.6,
                'activo' => true,
            ],

            [
                'nombre' => 'Harinas y Granos del Bajío',
                'razon_social' => 'Granos Bajío S.A.',
                'rfc' => 'HGB230101DEF',
                'contacto' => 'Luis Herrera',
                'email' => 'ventas@granosbajio.com',
                'telefono' => '4498882211',
                'ciudad' => 'León',
                'estado' => 'GTO',
                'condiciones_pago' => '30 días',
                'tiempo_entrega_dias' => 2,
                'calificacion' => 4.7,
                'activo' => true,
            ],
        ];

        foreach ($proveedores as $p) {
            Proveedor::firstOrCreate(
                ['nombre' => $p['nombre']],
                $p
            );
        }
    }
}
