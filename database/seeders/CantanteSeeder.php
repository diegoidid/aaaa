<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cancion;
use App\Models\Cantante;

class CantanteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Cantante::insert([
            ['nombre_artistico' => 'pedroenriquez', 'fecha_nacimiento' => '1990-01-01', 'activo' => true],
            ['nombre_artistico' => 'juanalberto', 'fecha_nacimiento' => '1985-05-15', 'activo' => true],
            ['nombre_artistico' => 'juanadelacruz', 'fecha_nacimiento' => '2000-12-20', 'activo' => false],
        ]);
    }
}
