<?php

namespace Database\Factories;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'author_id' => Author::factory(),
            'title' => rtrim(fake()->sentence(fake()->numberBetween(2, 5)), '.'),
            'isbn' => fake()->unique()->isbn13(),
            'published_year' => fake()->numberBetween(1950, (int) date('Y')),
            'total_copies' => fake()->numberBetween(1, 5),
        ];
    }

    /**
     * Indicate that the library holds a single copy of this book.
     */
    public function singleCopy(): static
    {
        return $this->state(fn (array $attributes): array => [
            'total_copies' => 1,
        ]);
    }
}
