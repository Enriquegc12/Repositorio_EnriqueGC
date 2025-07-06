<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('lastOne');
});

Route::get('/bienvenidos', function () {
//    echo"Esto es la ruta de Bienvenido";
return view('welcome');
});

// Route::get('/contacto', function () {

    // return view('contacto');
// })->name('contacto');

Route::get('contacto/formulario', [App\Http\Controllers\ProductController::class, 'index'])->name('contacto');



