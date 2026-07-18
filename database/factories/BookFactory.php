<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),

            'title' => rtrim(
                fake()->unique()->sentence(4),
                '.'
            ),

            'isbn' => fake()->unique()->isbn13(),

            'publication_year' => fake()->numberBetween(
                1990,
                (int) date('Y')
            ),

            'stock' => fake()->numberBetween(0, 50),

            'price' => fake()->randomFloat(
                2,
                100,
                1500
            ),

            'description' => fake()->paragraph(),
        ];
    }
}