<?php

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;

test('the dashboard reports catalog and loan totals', function () {
    $books = Book::factory(3)->create(['total_copies' => 4]);
    $members = Member::factory(5)->create();

    Loan::factory(2)->recycle($books)->recycle($members)->create();
    Loan::factory()->returned()->recycle($books)->recycle($members)->create();

    $response = $this->get(route('dashboard'))->assertSuccessful();

    expect($response->viewData('bookCount'))->toBe(3)
        ->and($response->viewData('copyCount'))->toBe(12)
        ->and($response->viewData('memberCount'))->toBe(5)
        ->and($response->viewData('activeLoanCount'))->toBe(2);

    $response->assertSee('Titles in catalog')
        ->assertSee('Total copies')
        ->assertSee('On loan now');
});

test('the dashboard lists overdue loans with their fines', function () {
    config(['library.fine_per_day' => 0.5]);

    $book = Book::factory()->create(['title' => 'Very Late Book']);
    $member = Member::factory()->create(['name' => 'Forgetful Reader']);

    Loan::factory()->for($book)->for($member)->create([
        'borrowed_at' => now()->subDays(28),
        'due_at' => now()->subDays(14),
    ]);

    $this->get(route('dashboard'))
        ->assertSuccessful()
        ->assertSee('Very Late Book')
        ->assertSee('Forgetful Reader')
        ->assertSee('14 days overdue')
        ->assertSee('$7.00');
});

test('the dashboard says so when nothing is overdue', function () {
    Loan::factory()->create();

    $this->get(route('dashboard'))
        ->assertSuccessful()
        ->assertSee('Nothing is overdue');
});

test('an overdue book can be returned straight from the dashboard', function () {
    $loan = Loan::factory()->overdue()->create();

    $this->from(route('dashboard'))
        ->patch(route('loans.return', $loan))
        ->assertRedirect(route('dashboard'));

    expect($loan->fresh()->is_active)->toBeFalse();

    $this->get(route('dashboard'))->assertSee('Nothing is overdue');
});
