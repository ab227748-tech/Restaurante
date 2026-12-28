<?php

use App\Http\Controllers\admincontroller;
use App\Http\Controllers\authcontroller;
use App\Http\Controllers\categoriacontroller;
use App\Http\Controllers\pedidocontroller;
use App\Http\Controllers\productoscontroller;
use App\Http\Controllers\ventascontroller;
use App\Http\Controllers\extrascontroller;
use Illuminate\Support\Facades\Route;

// pedidos
Route::get('/', [pedidocontroller::class, 'index'])->name('pedidos'); // Ruta Vistas Generales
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

    // categoria
    Route::get('/administrador/categorias', [categoriacontroller::class, 'index'])
        ->name('admin.categorias.index');
    Route::post('/administrador/categorias', [categoriacontroller::class, 'store'])
        ->name('admin.categorias.store');
    Route::put('/administrador/categorias/{id}', [categoriacontroller::class, 'update'])
        ->name('admin.categorias.update');
    Route::put('/administrador/categorias/{id}/estado', [categoriacontroller::class, 'updateEstado'])
        ->name('admin.categorias.estado');

    // ventas
    Route::get('/administrador/ventas', [ventascontroller::class, 'index'])
        ->name('admin.ventas.index');
    Route::put('/administrador/ventas/{id}/estado', [ventascontroller::class, 'updateEstado'])
        ->name('admin.ventas.estado');

    // extras
    Route::get('/administrador/extras', [extrascontroller::class, 'index'])
        ->name('admin.extras.index');
    Route::post('/administrador/extras', [extrascontroller::class, 'store'])
        ->name('admin.extras.store');
    Route::put('/administrador/extras/{id}', [extrascontroller::class, 'update'])
        ->name('admin.extras.update');
    Route::put('/administrador/extras/{id}/estado', [extrascontroller::class, 'updateEstado'])
        ->name('admin.extras.estado');
});
