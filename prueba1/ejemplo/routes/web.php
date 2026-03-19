<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('hola');
});

// Route::get('/prueba', function () {
//     return view('Hola');
// });

// Route::get('/mensaje', function () {
//     return 'Este es un mensaje de prueba';
// });

// Route::get('/datos', function () {
//     $datos = ['Enero','Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
//     return $datos;
// });

// Route::get('/enviar/{nombre}', function ($captura) {
//     return view('hola')->with('nombre', $captura);
// });

// Route::get('/prueba', 'App\Http\Controllers\PruebaController@index');

// Route::get('/alumno', 'App\Http\Controllers\AlumnoController@index');

Route::resource('/alumno', 'App\Http\Controllers\AlumnoController');

Route::resource('/cliente', 'App\Http\Controllers\ClienteController');
Route::resource('/telefono', 'App\Http\Controllers\TelefonoController');

Route::get('/telefono/crear/{x}', 'App\Http\Controllers\TelefonoController@crear');