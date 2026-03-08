<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CartController;

Route::name('public.')->group(function () {
    Route::view('/', 'cliente.index')->name('index');

    // Checkout público
    Route::get('/checkout/datos', [CheckoutController::class, 'datos'])->name('checkout.datos');
    Route::post('/checkout/pagar', [CheckoutController::class, 'pagar'])->name('checkout.pagar');

    Route::view('/aviso-privacidad', 'cliente.legales.aviso')->name('aviso');
    Route::view('/terminos', 'cliente.legales.terminos')->name('terminos');
    Route::view('/mapa-del-sitio', 'cliente.legales.mapa')->name('mapa');

    Route::view('/contacto', 'cliente.contacto')->name('contacto');
    Route::view('/sucursales', 'cliente.sucursales')->name('sucursales');
    Route::view('/facturacion', 'cliente.facturacion')->name('facturacion');

    Route::get('/menu', [MenuController::class, 'index'])->name('menu');

    Route::get('/cart', [CartController::class, 'get'])->name('cart.get');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{variante_id}', [CartController::class, 'updateQty'])->name('cart.update');
    Route::delete('/cart/{variante_id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
});

Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');

Route::get('/login', [LoginController::class, 'show'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->middleware('guest')
    ->name('login.post');

// Auth
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

// ✅ SOLO AQUÍ se incluyen los demás
require __DIR__ . '/admin.php';
require __DIR__ . '/cliente.php';
require __DIR__ . '/vendedor.php';
