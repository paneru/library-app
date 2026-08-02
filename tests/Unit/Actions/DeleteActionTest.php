<?php

use App\Actions\DeleteBookAction;
use App\Exceptions\BookHasActiveLoansException;
use App\Models\Book;
use App\Models\Loan;

it('deletes a book successfully when it has no active loans', function () {
    $book = Book::factory()->create();
    Loan::factory()->returned()->for($book)->create();

    $action = new DeleteBookAction();
    $action->execute($book);

    $this->assertDatabaseMissing('books', ['id' => $book->id]);
});

it('throws BookHasActiveLoansException when the book has active loans', function () {
    $book = Book::factory()->create();
    Loan::factory()->active()->for($book)->create();

    $action = new DeleteBookAction();
    $action->execute($book);
})->throws(BookHasActiveLoansException::class, 'This book cannot be removed while copies are still on loan.');
