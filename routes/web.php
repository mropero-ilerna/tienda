<?php

use App\Http\Controllers\CarritoController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\TemaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogoController::class, 'index'])->name('catalogo');
Route::get('/agotados', [CatalogoController::class, 'agotados'])->name('agotados');
Route::get('/tema/{valor}', [TemaController::class, 'cambiar'])->name('tema');

Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito');
Route::post('/carrito/anadir', [CarritoController::class, 'anadir'])->name('carrito.anadir');
Route::post('/carrito/vaciar', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');
