<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\OperacionesController;

Route::post('/dividir', [OperacionesController::class, 'dividir'])->name('operaciones.dividir');
Route::post('/cuadratica', [OperacionesController::class, 'cuadratica'])->name('operaciones.cuadratica');
Route::post('/triangulo', [OperacionesController::class, 'triangulo'])->name('operaciones.triangulo');
Route::post('/circulo', [OperacionesController::class, 'circulo'])->name('operaciones.circulo');
Route::post('/factorial', [OperacionesController::class, 'factorial'])->name('operaciones.factorial');
Route::post('/primo', [OperacionesController::class, 'primo'])->name('operaciones.primo');
Route::post('/amigos', [OperacionesController::class, 'amigos'])->name('operaciones.amigos');
