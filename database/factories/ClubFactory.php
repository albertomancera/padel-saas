<?php

namespace Database\Factories;

use App\Models\Club;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Club>
 */
class ClubFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //Inventa un nombre de la empresa y le añade la palabra "Padel"
            'nombre' => fake()->company() . ' Padel',
            'color_principal' => fake()->hexColor(), // Genera un código de color aleatorio
            'estado_suscripcion' => 'activa',
        ];
    }
}