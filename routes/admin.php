<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductoController;
use App\Http\Controllers\Admin\UserApprovalController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ReporteController;
use App\Http\Controllers\Admin\AdminUsuariosController;
use App\Http\Controllers\Admin\PedidoAdminController;
use App\Http\Controllers\Admin\MiCuentaController;
use App\Http\Controllers\Admin\ProveedorAdminController;

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'active', 'role:administrador'])
    ->group(function () {
        Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes');

        Route::get('/pedidos', [PedidoAdminController::class, 'index'])->name('pedidos.index');
        Route::get('/pedidos/{pedido}/edit', [PedidoAdminController::class, 'edit'])->name('pedidos.edit');
        Route::put('/pedidos/{pedido}', [PedidoAdminController::class, 'update'])->name('pedidos.update');

        Route::view('/ganancias', 'administrador.ganancias.index')->name('ganancias.index');
        Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
        Route::post('/productos', [ProductoController::class, 'store'])->name('productos.store');
        Route::put('/productos/{producto}', [ProductoController::class, 'update'])->name('productos.update');
        Route::delete('/productos/{producto}', [ProductoController::class, 'destroy'])->name('productos.destroy');

        Route::post('/productos/{producto}/variantes', [ProductoController::class, 'storeVariante'])->name('productos.variantes.store');
        Route::put('/variantes/{variante}', [ProductoController::class, 'updateVariante'])->name('variantes.update');
        Route::delete('/variantes/{variante}', [ProductoController::class, 'destroyVariante'])->name('variantes.destroy');

        Route::get('/solicitudes', [UserApprovalController::class, 'index'])->name('solicitudes.index');
        Route::post('/solicitudes/{user}/aprobar', [UserApprovalController::class, 'approve'])->name('solicitudes.approve');
        Route::post('/solicitudes/{user}/rechazar', [UserApprovalController::class, 'reject'])->name('solicitudes.reject');

        Route::get('/proveedores', [ProveedorAdminController::class, 'index'])->name('proveedores.index');

        Route::post('/proveedores', [ProveedorAdminController::class, 'storeProveedor'])->name('proveedores.store');
        Route::put('/proveedores/{proveedor}', [ProveedorAdminController::class, 'updateProveedor'])->name('proveedores.update');
        Route::delete('/proveedores/{proveedor}', [ProveedorAdminController::class, 'destroyProveedor'])->name('proveedores.destroy');

        Route::post('/materias-primas', [ProveedorAdminController::class, 'storeMateria'])->name('materias.store');
        Route::put('/materias-primas/{mp}', [ProveedorAdminController::class, 'updateMateria'])->name('materias.update');
        Route::post('/materias-primas/{mp}/pedir', [ProveedorAdminController::class, 'pedir'])->name('materias.pedir');
        Route::post('/materias-primas/auto-asignar', [ProveedorAdminController::class, 'autoAsignar'])->name('materias.autoAsignar');
    });

Route::middleware(['auth', 'active', 'role:administrador'])
    ->get('/admin', [AdminDashboardController::class, 'index'])
    ->name('admin.dashboard');

Route::get('/usuarios', [AdminUsuariosController::class, 'index'])
    ->middleware(['auth', 'active', 'role:administrador'])
    ->name('admin.usuarios.index');

Route::get('/usuarios/{user}', [AdminUsuariosController::class, 'show'])
    ->middleware(['auth', 'active', 'role:administrador'])
    ->name('admin.usuarios.show');

Route::get('/admin/reportes', [ReporteController::class, 'index'])
    ->middleware(['auth', 'active', 'role:administrador'])
    ->name('admin.reportes.index');

Route::middleware(['web', 'auth', 'active', 'role:administrador'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/mi-cuenta', [MiCuentaController::class, 'edit'])->name('cuenta');
        Route::put('/mi-cuenta', [MiCuentaController::class, 'update'])->name('cuenta.update');
        Route::put('/mi-cuenta/password', [MiCuentaController::class, 'password'])->name('cuenta.password');
        Route::delete('/mi-cuenta', [MiCuentaController::class, 'destroy'])->name('cuenta.destroy');
    });
