<?php

namespace Database\Factories;

use App\Models\Mascota;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Mascota>
 */
class MascotaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'especie_id'         => \App\Models\Especie::inRandomOrder()->first()->id,
            'codigo_historial'   => 'VET-' . fake()->unique()->numerify('####'),
            'nombre'             => fake()->firstName(),
            'raza'               => fake()->word(),
            'edad_meses'         => fake()->numberBetween(1, 180),
            'nombre_propietario' => fake()->name(),
        ];
    }
}
