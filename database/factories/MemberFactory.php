<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MemberFactory extends Factory
{
    public function definition(): array
    {
        return [
            'fullname' => fake()->name(),
            'phone_number' => fake()->unique()->numerify('0#########'),
            'address' => fake()->address(),
        ];
    }
}
