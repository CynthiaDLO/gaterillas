<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Cliente\ClientePedidosController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Cliente\MenuController;
use App\Http\Controllers\Admin\MiCuentaController;
use App\Http\Controllers\Cliente\ClienteHistorialController;
use App\Http\Controllers\Cliente\ClienteEstadisticasController;
use App\Http\Controllers\Cliente\ClientePagosController;

/* 
Route::prefix('cliente')
    ->name('cliente.')
    ->middleware(['auth', 'active', 'role:cliente'])
    ->group(function () {
        Route::view('/', 'cliente.index')->name('index');
        Route::get('/pedidos', [PedidoController::class, 'index'])->name('pedidos.index');
        Route::get('/pedidos/{pedido}', [PedidoController::class, 'show'])->name('pedidos.show');
    }); */

Route::prefix('cliente')
    ->name('cliente.')
    ->middleware(['auth', 'active', 'role:cliente'])
    ->group(function () {
        // Puedes apuntar "inicio" a tu dashboard de cliente si ya lo tienes:
        Route::view('/inicio', 'cliente.cuenta.historial')->name('inicio');

        // Mis pedidos
        Route::get('/pedidos', [ClientePedidosController::class, 'index'])->name('pedidos.index');
        Route::get('/pedidos/{pedido}', [ClientePedidosController::class, 'show'])->name('pedidos.show');

        // Volver a comprar (rellena el carrito con items del pedido)
        Route::post('/pedidos/{pedido}/reordenar', [ClientePedidosController::class, 'reordenar'])
            ->name('pedidos.reordenar');

        // Route::view('/', 'cliente.index')->name('inicio');

        Route::view('/menu', 'cliente.menu')->name('menu');

        /*         Route::get('/pedidos', [PedidoController::class, 'index'])
            ->name('pedidos.index');

        Route::get('/pedidos/{pedido}', [PedidoController::class, 'show'])
            ->name('pedidos.show'); */

        Route::get('/pagos', [ClientePagosController::class, 'index'])->name('pagos.index');
        Route::post('/pagos/default', [ClientePagosController::class, 'setDefault'])->name('pagos.default');
        Route::delete('/pagos/{id}', [ClientePagosController::class, 'destroy'])->name('pagos.destroy');

        Route::get('/pagos/crear', [ClientePagosController::class, 'create'])->name('pagos.create'); // opcional
        Route::post('/pagos', [ClientePagosController::class, 'store'])->name('pagos.store'); // opcional

        Route::get('/mi-cuenta', [MiCuentaController::class, 'edit'])
            ->name('cuenta');

        Route::put('/mi-cuenta', [MiCuentaController::class, 'update'])
            ->name('cuenta.update');

        Route::put('/mi-cuenta/password', [MiCuentaController::class, 'password'])
            ->name('cuenta.password');

        Route::delete('/mi-cuenta', [MiCuentaController::class, 'destroy'])
            ->name('cuenta.destroy');

        Route::get('/historial', [ClienteHistorialController::class, 'index'])->name('historial');
        Route::get('/estadisticas', [ClienteEstadisticasController::class, 'index'])->name('estadisticas');
    });
