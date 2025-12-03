<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cancion;
use App\Models\Cantante;

class CancionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Cancion::insert([
            ['nombre' => 'latristecabra', 'descripcion' => 'Descripcion 1', 'cantante_id' => 1],
            ['nombre' => 'rosalia', 'descripcion' => 'Descripcion 2', 'cantante_id' => 2],
            ['nombre' => 'madonna', 'descripcion' => 'Descripcion 3', 'cantante_id' => 3],

        ]);
    }
}
