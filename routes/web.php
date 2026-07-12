<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\LibroController;

// 1. Redirigir la ruta principal (/) a tu index de libros
Route::get('/', function () {
    return redirect()->route('libros.index');
});

// 2. Las rutas de tu CRUD que creamos antes
Route::resource('admin/libros', LibroController::class);