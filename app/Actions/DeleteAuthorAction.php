<?php

namespace App\Actions;

use App\Exceptions\AuthorHasBooksException;
use App\Models\Author;

class DeleteAuthorAction
{
    /**
     * Delete an author from the catalog.
     *
     * @throws AuthorHasBooksException
     */
    public function execute(Author $author): void
    {
        if ($author->hasBooks()) {
            throw new AuthorHasBooksException('Reassign or remove this author\'s books before deleting them.');
        }

        $author->delete();
    }
}
