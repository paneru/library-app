<?php

use App\Actions\DeleteAuthorAction;
use App\Exceptions\AuthorHasBooksException;
use App\Models\Author;
use App\Models\Book;

it('deletes an author who has no books', function () {
    $author = Author::factory()->create();

    (new DeleteAuthorAction)->execute($author);

    $this->assertDatabaseMissing('authors', ['id' => $author->id]);
});

it('throws AuthorHasBooksException when the author still has books', function () {
    $author = Author::factory()->create();
    Book::factory()->for($author)->create();

    (new DeleteAuthorAction)->execute($author);
})->throws(AuthorHasBooksException::class, 'Reassign or remove this author\'s books before deleting them.');

it('leaves the author in place when the deletion is refused', function () {
    $author = Author::factory()->create();
    Book::factory()->for($author)->create();

    expect(fn () => (new DeleteAuthorAction)->execute($author))
        ->toThrow(AuthorHasBooksException::class);

    $this->assertDatabaseHas('authors', ['id' => $author->id]);
});
