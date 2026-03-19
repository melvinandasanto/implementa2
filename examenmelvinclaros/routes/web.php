<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('/empleado', 'App\Http\Controllers\EmpleadosController');
Route::resource('/afiliado', 'App\Http\Controllers\AfiliadosController');
Route::resource('/retiro', 'App\Http\Controllers\RetirosController');
Route::resource('/deposito', 'App\Http\Controllers\DepositosController');
