<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AsignaturasSeeder extends Seeder
{
    public function run()
    {
        DB::table('asignaturas')->insert([
            ['nombre' => 'Matemáticas', 'nivel' => 'Básico'],
            ['nombre' => 'Historia', 'nivel' => 'Intermedio'],
            ['nombre' => 'Programación', 'nivel' => 'Avanzado'],
        ]);
    }
}
