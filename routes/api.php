<?php

use App\Http\Controllers\AsignaturaController;
use Illuminate\Support\Facades\Route;


Route::get('/asignaturas', [AsignaturaController::class, 'listar']);
Route::get('/asignaturas/{nombre}/{nivel}', [AsignaturaController::class, 'crearDesdeURL']);
