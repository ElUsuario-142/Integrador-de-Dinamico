<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MedicamentoController;
use App\Http\Controllers\RecetaController;

Route::get('/', function () {
    return redirect()->route('medicamentos.index');
});

Route::resource('medicamentos', MedicamentoController::class);
Route::resource('recetas', RecetaController::class);