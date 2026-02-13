<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\CheckoutController;


Route::prefix('cliente')
    ->name('cliente.')
    ->middleware(['auth', 'active', 'role:cliente'])
    ->group(function () {
        Route::view('/', 'cliente.index')->name('index');
        Route::get('/pedidos', [PedidoController::class, 'index'])->name('pedidos.index');
        Route::get('/pedidos/{pedido}', [PedidoController::class, 'show'])->name('pedidos.show');
    });
