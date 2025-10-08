<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LibroController;

Route::apiResource('libros', App\Http\Controllers\LibroController::class);
Route::apiResource('usuarios', App\Http\Controllers\UsuarioController::class);
Route::apiResource('prestamos', App\Http\Controllers\PrestamoController::class);