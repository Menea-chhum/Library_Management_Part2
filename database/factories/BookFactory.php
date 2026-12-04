<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition(): array
    {
        return [
            'ISBN' => fake()->unique()->numerify('978-##########'),
            'Category' => fake()->randomElement([
                'Technology',
                'Science',
                'Business',
                'Literature',
            ]),
            'Title' => fake()->sentence(3),
            'Author' => fake()->name(),
            'year' => fake()->numberBetween(2000, 2026),
            'quantity' => fake()->numberBetween(1, 20),
            'shelf' => fake()->bothify('A-##'),
        ];
    }
}
