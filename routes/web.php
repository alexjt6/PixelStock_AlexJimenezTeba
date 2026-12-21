<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProducteController;


Route::get('/', function () {
    return redirect()->route('home');
});
Route::get('/hola', function () {
    return 'Hola, PixelStock!';
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::middleware('auth')->group(function () {
    Route::get('/productes', [ProducteController::class, 'index'])->name('productes.index');
    Route::get('/categories', [CategoriaController::class, 'index'])->name('categories.index');
    Route::get('/productes/plataforma/{plataforma}', [App\Http\Controllers\ProducteController::class, 'perPlataforma'])->name('productes.plataforma');
    Route::get('/productes/categoria/{categoria}', [App\Http\Controllers\ProducteController::class, 'perCategoria'])->name('productes.categoria');
});



