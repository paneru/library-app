<?php

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Carbon\CarbonImmutable;

test('a book can be checked out to a member', function () {
    $book = Book::factory()->singleCopy()->create();
    $member = Member::factory()->create();

    $response = $this->post(route('loans.store'), [
        'book_id' => $book->id,
        'member_id' => $member->id,
    ]);

    $response->assertRedirect(route('loans.index'));

    $this->assertDatabaseHas('loans', [
        'book_id' => $book->id,
        'member_id' => $member->id,
        'returned_at' => null,
    ]);

    expect($book->fresh()->availableCopies())->toBe(0);
});

test('the due date is derived from the configured loan period', function () {
    config(['library.loan_period_days' => 21]);

    $this->post(route('loans.store'), [
        'book_id' => Book::factory()->create()->id,
        'member_id' => Member::factory()->create()->id,
    ]);

    $loan = Loan::sole();

    expect($loan->borrowed_at->toDateString())->toBe(CarbonImmutable::today()->toDateString())
        ->and($loan->due_at->toDateString())->toBe(CarbonImmutable::today()->addDays(21)->toDateString());
});

test('a due date supplied by the client is ignored', function () {
    $this->post(route('loans.store'), [
        'book_id' => Book::factory()->create()->id,
        'member_id' => Member::factory()->create()->id,
        'due_at' => CarbonImmutable::today()->addYears(5)->toDateString(),
    ]);

    expect(Loan::sole()->due_at->toDateString())
        ->toBe(CarbonImmutable::today()->addDays(config('library.loan_period_days'))->toDateString());
});

test('a book cannot be checked out when every copy is already on loan', function () {
    $book = Book::factory()->singleCopy()->create();
    Loan::factory()->for($book)->create();

    $response = $this->from(route('loans.create'))->post(route('loans.store'), [
        'book_id' => $book->id,
        'member_id' => Member::factory()->create()->id,
    ]);

    $response->assertRedirect(route('loans.create'))
        ->assertSessionHasErrors('book_id');

    expect(Loan::count())->toBe(1);
});

test('a member at the borrowing limit cannot check out another book', function () {
    config(['library.max_active_loans_per_member' => 2]);

    $member = Member::factory()->create();
    Loan::factory(2)->for($member)->create();

    $response = $this->from(route('loans.create'))->post(route('loans.store'), [
        'book_id' => Book::factory()->create()->id,
        'member_id' => $member->id,
    ]);

    $response->assertSessionHasErrors('member_id');

    expect($member->loans()->count())->toBe(2);
});

test('a member below the borrowing limit can check out another book', function () {
    config(['library.max_active_loans_per_member' => 2]);

    $member = Member::factory()->create();
    Loan::factory()->for($member)->create();

    $response = $this->post(route('loans.store'), [
        'book_id' => Book::factory()->create()->id,
        'member_id' => $member->id,
    ]);

    $response->assertSessionHasNoErrors();

    expect($member->loans()->active()->count())->toBe(2);
});

test('returned loans do not count against the borrowing limit', function () {
    config(['library.max_active_loans_per_member' => 1]);

    $member = Member::factory()->create();
    Loan::factory()->returned()->for($member)->create();

    $this->post(route('loans.store'), [
        'book_id' => Book::factory()->create()->id,
        'member_id' => $member->id,
    ])->assertSessionHasNoErrors();

    expect($member->loans()->active()->count())->toBe(1);
});

test('checkout requires an existing book and member', function () {
    $this->from(route('loans.create'))
        ->post(route('loans.store'), ['book_id' => 999, 'member_id' => 999])
        ->assertSessionHasErrors(['book_id', 'member_id']);

    expect(Loan::count())->toBe(0);
});

test('returning a book records the return date and frees the copy', function () {
    $book = Book::factory()->singleCopy()->create();
    $loan = Loan::factory()->for($book)->create();

    expect($book->fresh()->availableCopies())->toBe(0);

    $this->from(route('loans.index'))
        ->patch(route('loans.return', $loan))
        ->assertRedirect(route('loans.index'));

    expect($loan->fresh()->returned_at->toDateString())->toBe(CarbonImmutable::today()->toDateString())
        ->and($book->fresh()->availableCopies())->toBe(1);
});

test('a loan cannot be returned twice', function () {
    $loan = Loan::factory()->returned()->create();
    $originalReturnDate = $loan->returned_at->toDateString();

    $this->from(route('loans.index'))
        ->patch(route('loans.return', $loan))
        ->assertSessionHas('error');

    expect($loan->fresh()->returned_at->toDateString())->toBe($originalReturnDate);
});

test('a loan past its due date is overdue and accrues a fine', function () {
    config(['library.fine_per_day' => 0.5]);

    $loan = Loan::factory()->create([
        'borrowed_at' => CarbonImmutable::today()->subDays(20),
        'due_at' => CarbonImmutable::today()->subDays(6),
    ]);

    expect($loan->is_overdue)->toBeTrue()
        ->and($loan->days_overdue)->toBe(6)
        ->and($loan->fine)->toBe(3.0);
});

test('a loan within its due date is not overdue and owes nothing', function () {
    $loan = Loan::factory()->create([
        'borrowed_at' => CarbonImmutable::today(),
        'due_at' => CarbonImmutable::today()->addDays(3),
    ]);

    expect($loan->is_overdue)->toBeFalse()
        ->and($loan->days_overdue)->toBe(0)
        ->and($loan->fine)->toBe(0.0);
});

test('a returned loan is never overdue even if it came back late', function () {
    $loan = Loan::factory()->create([
        'borrowed_at' => CarbonImmutable::today()->subDays(40),
        'due_at' => CarbonImmutable::today()->subDays(26),
        'returned_at' => CarbonImmutable::today()->subDay(),
    ]);

    expect($loan->is_active)->toBeFalse()
        ->and($loan->is_overdue)->toBeFalse()
        ->and($loan->fine)->toBe(0.0);
});

test('the loans index filters by status', function () {
    Loan::factory()->for(Book::factory()->create(['title' => 'Currently Borrowed']))->create();
    Loan::factory()->overdue()->for(Book::factory()->create(['title' => 'Long Overdue']))->create();
    Loan::factory()->returned()->for(Book::factory()->create(['title' => 'Back On Shelf']))->create();

    $this->get(route('loans.index', ['filter' => 'active']))
        ->assertSee('Currently Borrowed')
        ->assertSee('Long Overdue')
        ->assertDontSee('Back On Shelf');

    $this->get(route('loans.index', ['filter' => 'overdue']))
        ->assertSee('Long Overdue')
        ->assertDontSee('Currently Borrowed');

    $this->get(route('loans.index', ['filter' => 'returned']))
        ->assertSee('Back On Shelf')
        ->assertDontSee('Currently Borrowed');
});

test('an unrecognised status filter falls back to the active list', function () {
    Loan::factory()->for(Book::factory()->create(['title' => 'Currently Borrowed']))->create();
    Loan::factory()->returned()->for(Book::factory()->create(['title' => 'Back On Shelf']))->create();

    $response = $this->get(route('loans.index', ['filter' => 'bogus']))
        ->assertSuccessful()
        ->assertSee('Currently Borrowed')
        ->assertDontSee('Back On Shelf');

    expect($response->viewData('filter'))->toBe('active');
});

test('the checkout form renders', function () {
    Book::factory()->create();
    Member::factory()->create();

    $this->get(route('loans.create'))
        ->assertSuccessful()
        ->assertSee('Check out');
});
