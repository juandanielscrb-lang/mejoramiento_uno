<?php

use Illuminate\Support\Facades\Route;
use App\http\Controllers\ConsultasController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/titulos', [ConsultasController::class, 'titulos']);
Route::get('/ubicacion', [ConsultasController::class, 'ubicacion']);
Route::get('/empresa', [ConsultasController::class, 'empresa']);
