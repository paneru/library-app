<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Book;
// use Illuminate\Auth\Access\Response;


class BookPolicy
{
    /**
     * Determine whether the user can delete the model.
     */
    public function delete(?User $user, Book $book): bool
    {
        // Policy ONLY checks who the user is (e.g., any logged-in user, or librarians)
        // Allow unauthenticated guests for now
        return true;
    }
}
