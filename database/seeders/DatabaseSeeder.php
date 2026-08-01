<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database with a realistic catalog and loan history.
     */
    public function run(): void
    {
        $authors = Author::factory(10)->create();

        $books = Book::factory(40)
            ->recycle($authors)
            ->create();

        $members = Member::factory(15)->create();

        foreach ($books as $book) {
            $this->seedLoansFor($book, $members);
        }
    }

    /**
     * Create a plausible loan history for a single book without ever lending
     * out more copies at once than the library actually holds.
     *
     * @param  Collection<int, Member>  $members
     */
    private function seedLoansFor(Book $book, Collection $members): void
    {
        Loan::factory(fake()->numberBetween(0, 4))
            ->returned()
            ->recycle($members)
            ->for($book)
            ->create();

        $activeCount = fake()->numberBetween(0, $book->total_copies);

        if ($activeCount === 0) {
            return;
        }

        $borrowers = $members->shuffle()->take($activeCount);

        foreach ($borrowers as $borrower) {
            $factory = fake()->boolean(25)
                ? Loan::factory()->overdue()
                : Loan::factory();

            $factory->for($book)->for($borrower)->create();
        }
    }
}
