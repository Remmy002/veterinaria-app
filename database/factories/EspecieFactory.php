<?php

namespace Database\Factories;

use App\Models\Especie;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Especie>
 */
class EspecieFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->randomElement([
                'Canina','Felina','Roedor','Ave','Reptil',
                'Pez','Conejo','Hurón','Tortuga','Hámster',
            ]),
            'requiere_vacuna_rabia' => fake()->boolean(70),
        ];
    }
}
