<?php

namespace Database\Seeders;

use App\Models\Cantante;
use App\Models\Cancion;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;



class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

      
        $this->call(CantanteSeeder::class);
        $this->call(CancionSeeder::class);
        
        
    }
}
