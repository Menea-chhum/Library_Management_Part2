<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

class BorrowingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'book_id' => Book::query()->inRandomOrder()->value('book_id'),
            'member_id' => Member::query()->inRandomOrder()->value('member_id'),
            'borrow_date' => fake()->dateTimeBetween('-30 days', 'now'),
            'due_date' => fake()->dateTimeBetween('now', '+30 days'),
            'return_date' => null,
        ];
    }
}
