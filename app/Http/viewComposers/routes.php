<?php

use Illuminate\Support\Facades\Route;

// Ruta para la página de inicio
Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['cors'])->group(function () {
    // Tus rutas aquí
});
