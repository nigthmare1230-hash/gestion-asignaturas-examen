<?php

namespace App\Http\Controllers;

use App\Models\Asignatura;

class AsignaturaController extends Controller
{
    public function listar()
    {
        return Asignatura::all();
    }

    public function filtrar($nombre, $nivel)
    {
        $asignaturas = Asignatura::where('nombre', 'like', "%$nombre%")
                                  ->where('nivel', 'like', "%$nivel%")
                                  ->get();
        return $asignaturas;
    }

    public function crearDesdeURL($nombre, $nivel)
    {
        $asignatura = Asignatura::create([
            'nombre' => $nombre,
            'nivel'  => $nivel
        ]);
        return [
            'mensaje' => 'Asignatura creada correctamente',
            'asignatura' => $asignatura
        ];
    }
}
