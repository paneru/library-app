<?php

namespace App\Actions;

use App\Exceptions\BookHasActiveLoansException;
use App\Models\Book;

class DeleteBookAction
{
    /**
     * Delete a book from the catalog.
     *
     * @throws BookHasActiveLoansException
     */
    public function execute(Book $book): void
    {
        if ($book->hasActiveLoans()) {
            throw new BookHasActiveLoansException('This book cannot be removed while copies are still on loan.');
        }

        $book->delete();
    }
}