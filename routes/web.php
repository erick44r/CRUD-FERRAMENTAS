<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FerramentaController;

// Tela inicial
Route::get('/', function () {
    return view('welcome');
});

// Rotas protegidas por autenticação
Route::middleware('auth')->group(function () {
    Route::resource('ferramentas', FerramentaController::class);
});

// Rotas do Breeze (login, register, logout)
require __DIR__.'/auth.php';