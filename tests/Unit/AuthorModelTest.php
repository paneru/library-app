<?php

use App\Models\Author;
use App\Models\Book;

it('reads the book count from the eager loaded scope', function () {
    $author = Author::factory()->create();
    Book::factory(3)->for($author)->create();

    $loaded = Author::withBookCount()->findOrFail($author->id);

    expect($loaded->booksCount())->toBe(3);
});

it('falls back to a query when the book count was not eager loaded', function () {
    $author = Author::factory()->create();
    Book::factory(2)->for($author)->create();

    expect(Author::findOrFail($author->id)->booksCount())->toBe(2);
});

it('reports whether the author still has books', function () {
    $withBooks = Author::factory()->has(Book::factory())->create();
    $withoutBooks = Author::factory()->create();

    expect($withBooks->hasBooks())->toBeTrue()
        ->and($withoutBooks->hasBooks())->toBeFalse();
});

it('orders authors by name', function () {
    Author::factory()->create(['name' => 'Zadie Smith']);
    Author::factory()->create(['name' => 'Ada Palmer']);

    expect(Author::alphabetical()->pluck('name')->all())
        ->toBe(['Ada Palmer', 'Zadie Smith']);
});
