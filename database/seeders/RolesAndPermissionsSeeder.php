<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // ===== Permisos Cliente =====
        Permission::firstOrCreate(['name' => 'cliente.ver_panel']);
        Permission::firstOrCreate(['name' => 'cliente.ver_pedidos']);
        Permission::firstOrCreate(['name' => 'cliente.recomprar']);

        // ===== Permisos Vendedor =====
        Permission::firstOrCreate(['name' => 'vendedor.ver_panel']);
        Permission::firstOrCreate(['name' => 'vendedor.ver_clientes']);
        Permission::firstOrCreate(['name' => 'vendedor.enviar_promos']);

        // ===== Permisos Admin =====
        Permission::firstOrCreate(['name' => 'admin.ver_panel']);
        Permission::firstOrCreate(['name' => 'admin.gestionar_productos']);
        Permission::firstOrCreate(['name' => 'admin.ver_reportes']);
        Permission::firstOrCreate(['name' => 'admin.gestionar_usuarios']);

        // Roles
        $admin = Role::firstOrCreate(['name' => 'administrador']);
        $vendedor = Role::firstOrCreate(['name' => 'vendedor']);
        $cliente = Role::firstOrCreate(['name' => 'cliente']);

        // Asignación
        $cliente->syncPermissions([
            'cliente.ver_panel',
            'cliente.ver_pedidos',
            'cliente.recomprar',
        ]);

        $vendedor->syncPermissions([
            'vendedor.ver_panel',
            'vendedor.ver_clientes',
            'vendedor.enviar_promos',
        ]);

        $admin->syncPermissions([
            'admin.ver_panel',
            'admin.gestionar_productos',
            'admin.ver_reportes',
            'admin.gestionar_usuarios',

            // Admin también puede ver lo de vendedor si quieres
            'vendedor.ver_panel',
            'vendedor.ver_clientes',
            'vendedor.enviar_promos',
        ]);
    }
}
