<?php

use App\Actions\CheckOutBookAction;
use App\Models\Book;
use App\Models\Member;
use Carbon\CarbonImmutable;

it('creates an active loan borrowed today', function () {
    $book = Book::factory()->create();
    $member = Member::factory()->create();

    $loan = (new CheckOutBookAction)->execute([
        'book_id' => $book->id,
        'member_id' => $member->id,
    ]);

    expect($loan->book_id)->toBe($book->id)
        ->and($loan->member_id)->toBe($member->id)
        ->and($loan->returned_at)->toBeNull()
        ->and($loan->is_active)->toBeTrue()
        ->and($loan->borrowed_at->toDateString())->toBe(CarbonImmutable::today()->toDateString());
});

it('derives the due date from the configured loan period', function () {
    config(['library.loan_period_days' => 21]);

    $loan = (new CheckOutBookAction)->execute([
        'book_id' => Book::factory()->create()->id,
        'member_id' => Member::factory()->create()->id,
    ]);

    expect($loan->due_at->toDateString())
        ->toBe(CarbonImmutable::today()->addDays(21)->toDateString());
});

it('ignores borrowed and due dates supplied by the caller', function () {
    $loan = (new CheckOutBookAction)->execute([
        'book_id' => Book::factory()->create()->id,
        'member_id' => Member::factory()->create()->id,
        'borrowed_at' => CarbonImmutable::today()->subYear(),
        'due_at' => CarbonImmutable::today()->addYears(5),
    ]);

    expect($loan->borrowed_at->toDateString())->toBe(CarbonImmutable::today()->toDateString())
        ->and($loan->due_at->toDateString())
        ->toBe(CarbonImmutable::today()->addDays(config('library.loan_period_days'))->toDateString());
});
