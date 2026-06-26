<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Club;
use App\Models\Pista;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       // 1. Crear 5 clubes. A CADA club le metemos 4 pistas automáticamente.
        Club::factory(5)->has(Pista::factory()->count(4))->create()->each(function ($club) {
            
            // 2. Por cada club que se crea, le generamos 1 usuario "Gerente"
            User::factory()->create([
                'club_id' => $club->id,
                'name' => 'Gerente de ' . $club->nombre,
                'email' => 'gerente' . $club->id . '@admin.com',
                'rol' => 'gerente',
            ]);
        });

        // 3. Crear 50 usuarios sueltos que serán los "Jugadores" de la app
        User::factory(50)->create([
            'club_id' => null, // No pertenecen a ningún club como empleados
            'rol' => 'jugador',
        ]);
    }
}