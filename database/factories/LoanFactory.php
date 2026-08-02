<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Loan>
 */
class LoanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * An active loan borrowed recently and not yet due.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $borrowedAt = CarbonImmutable::today()->subDays(fake()->numberBetween(0, 7));

        return [
            'book_id' => Book::factory(),
            'member_id' => Member::factory(),
            'borrowed_at' => $borrowedAt,
            'due_at' => $borrowedAt->addDays(config('library.loan_period_days')),
            'returned_at' => null,
        ];
    }

    /**
     * Indicate that the loan is still out and past its due date.
     */
    public function overdue(): static
    {
        return $this->state(function (array $attributes): array {
            $borrowedAt = CarbonImmutable::today()->subDays(fake()->numberBetween(30, 60));

            return [
                'borrowed_at' => $borrowedAt,
                'due_at' => $borrowedAt->addDays(config('library.loan_period_days')),
                'returned_at' => null,
            ];
        });
    }

    /**
     * Indicate that the book has already been brought back.
     */
    public function returned(): static
    {
        return $this->state(function (array $attributes): array {
            $borrowedAt = CarbonImmutable::today()->subDays(fake()->numberBetween(20, 200));
            $dueAt = $borrowedAt->addDays(config('library.loan_period_days'));

            return [
                'borrowed_at' => $borrowedAt,
                'due_at' => $dueAt,
                'returned_at' => $borrowedAt->addDays(fake()->numberBetween(1, 20)),
            ];
        });
    }

    /**
     * Indicate that the loan is currently active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'returned_at' => null,
        ]);
    }
}
