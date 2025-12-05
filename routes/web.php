<?php

use App\Http\Controllers\AsignaturaController;
use Illuminate\Support\Facades\Route;

// Ruta para listar todas las asignaturas
Route::get('/asignaturas', [AsignaturaController::class, 'listar'])->name('asignaturas.listar');

// Ruta "crear" que muestra todas las rutas necesarias
Route::get('/crear', function () {
    return [
        'rutas_necesarias' => [
            'listar_asignaturas' => route('asignaturas.listar'),
            'crear_asignaturas'  => url('/crear'),
        ]
    ];
})->name('asignaturas.crear');
