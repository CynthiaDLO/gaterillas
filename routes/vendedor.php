<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Vendedor\VendedorClientesController;

Route::middleware(['auth', 'active', 'role:vendedor'])
    ->name('vendedor.')
    ->group(function () {
        Route::get('/', [VendedorClientesController::class, 'index'])->name('vendedor.dashboard');
        //Route::get('/clientes', [VendedorClientesController::class, 'index'])->name('clientes.index');
        Route::get('/clientes/{id}', [VendedorClientesController::class, 'show'])->name('clientes.show');
        Route::post('/promo-log', [VendedorClientesController::class, 'logPromo'])->name('promo.log');
    });
