<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\PrestamoController;


Route::apiResource('libros', LibroController::class);
Route::get('prestamos', [PrestamoController::class, 'index']);