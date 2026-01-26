<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ContactoController;

//Route::get('/', function () {
//    return view('welcome');
//});
//Route::get('/crear-contacto',[ContactoController::class,'crearContacto']);
Route::resource('contactos',ContactoController::class);