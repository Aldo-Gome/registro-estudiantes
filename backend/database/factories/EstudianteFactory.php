<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EstudianteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'dni' => fake()->unique()->numerify('#############'),
            'nombre' => fake()->name(),
            'fecha_nacimiento' => fake()
                ->dateTimeBetween('-30 years', '-17 years')
                ->format('Y-m-d'),
        ];
    }
}
