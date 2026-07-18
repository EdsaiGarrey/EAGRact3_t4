<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Author>
 */
class AuthorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),

            'nationality' => fake()->randomElement([
                'Mexicana',
                'Española',
                'Argentina',
                'Colombiana',
                'Chilena',
                'Estadounidense',
                'Británica',
                'Canadiense',
            ]),
        ];
    }
}