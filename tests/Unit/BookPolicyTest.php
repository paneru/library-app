<?php

use App\Models\Book;
// use App\Models\Loan;
use App\Models\User;
use App\Policies\BookPolicy;

beforeEach(function () {
    $this->policy = new BookPolicy();
});

it('allows unauthenticated guests to delete books', function () {
    /** make() creates model instances in memory without touching the database. Since a policy method only inspects the model objects passed to it, using make() makes these unit tests run instantaneously! */
    $book = Book::factory()->make();

    // Pass null for $user to simulate a guest
    expect($this->policy->delete(null, $book))->toBeTrue();
});

it('allows logged in users to delete books', function () {
    $user = User::factory()->make();
    $book = Book::factory()->make();

    expect($this->policy->delete($user, $book))->toBeTrue();
});