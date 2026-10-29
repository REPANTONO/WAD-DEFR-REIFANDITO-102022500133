<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/menu', [MenuController::class, 'index']);
Route::get('/menu/tambah', [MenuController::class, 'create']);
Route::post('/menu', [MenuController::class, 'store']);