<?php

use App\Http\Controllers\admincontroller;
use App\Http\Controllers\authcontroller;
use App\Http\Controllers\homecontroller;
use App\Http\Controllers\pedidocontroller;
use App\Http\Controllers\productoscontroller;
use Illuminate\Support\Facades\Route;

// Ruta Vistas Generales
Route::get('/', [homecontroller::class, 'index'])->name('home');

//pedidos
Route::get('/pedidos', [pedidocontroller::class, 'index'])->name('pedidos');
Route::post('/pedidos', [pedidocontroller::class, 'store'])->name('pedidos.store');

// Inicio Sesion
Route::get('/login', [authcontroller::class, 'index'])->name('login');
Route::post('/login/admin', [authcontroller::class, 'login']);

Route::middleware('auth')->group(function () {

    // dashboard
    Route::get('/administrador/dashboard', [admincontroller::class, 'index']);

    // productos
    Route::get('/administrador/productos', [productoscontroller::class, 'index'])
        ->name('admin.productos.index');
    Route::post('/administrador/productos', [productoscontroller::class, 'store'])
        ->name('admin.productos.store');
    Route::put('/administrador/productos/{id}', [productoscontroller::class, 'update'])
        ->name('admin.productos.update');
    Route::put('/administrador/productos/{id}/disponibilidad', [productoscontroller::class, 'updateDisponibilidad'])
        ->name('admin.productos.disponibilidad');
});
