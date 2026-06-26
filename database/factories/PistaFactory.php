<?php

namespace Database\Factories;

use App\Models\Pista;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pista>
 */
class PistaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Crea nombres como "Pista 3 - Cristal"
            'nombre' => 'Pista ' . fake()->numberBetween(1, 10) . ' - ' . fake()->randomElement(['Cristal', 'Muro', 'Panorámica']),
            'precio_hora' => fake()->randomElement([16.00, 20.00, 24.00]), // Precios realistas
            'estado' => 'operativa',
        ];
    }
}