<?php

use App\Models\Author;
use App\Models\Book;
use App\Models\Loan;
use App\Models\User;

test('the catalog lists books with their author and availability', function () {
    $author = Author::factory()->create(['name' => 'Ursula Le Guin']);
    Book::factory()->for($author)->create(['title' => 'The Dispossessed', 'total_copies' => 3]);

    $this->get(route('books.index'))
        ->assertSuccessful()
        ->assertSee('The Dispossessed')
        ->assertSee('Ursula Le Guin')
        ->assertSee('3 of 3 available');
});

test('the catalog can be searched by title, isbn, and author name', function () {
    $wanted = Book::factory()
        ->for(Author::factory()->create(['name' => 'Octavia Butler']))
        ->create(['title' => 'Kindred', 'isbn' => '9780807083697']);

    Book::factory()->create(['title' => 'Something Else Entirely']);

    foreach (['Kindred', '9780807083697', 'Octavia'] as $term) {
        $this->get(route('books.index', ['search' => $term]))
            ->assertSee($wanted->title)
            ->assertDontSee('Something Else Entirely');
    }
});

test('searching for a term with no matches shows an empty state', function () {
    Book::factory()->create(['title' => 'Kindred']);

    $this->get(route('books.index', ['search' => 'nonexistent']))
        ->assertSuccessful()
        ->assertSee('No books match');
});

test('a book can be added to the catalog', function () {
    $author = Author::factory()->create();

    $response = $this->post(route('books.store'), [
        'author_id' => $author->id,
        'title' => 'A Wizard of Earthsea',
        'isbn' => '9780553383041',
        'published_year' => 1968,
        'total_copies' => 4,
    ]);

    $book = Book::sole();

    $response->assertRedirect(route('books.show', $book));

    expect($book->title)->toBe('A Wizard of Earthsea')
        ->and($book->author_id)->toBe($author->id)
        ->and($book->total_copies)->toBe(4)
        ->and($book->availableCopies())->toBe(4);
});

test('adding a book requires a title, a real author, and at least one copy', function (array $overrides, string $invalidField) {
    Book::factory()->create(['isbn' => '9780553383041']);

    $payload = [
        'author_id' => Author::factory()->create()->id,
        'title' => 'Valid Title',
        'total_copies' => 1,
        ...$overrides,
    ];

    $this->from(route('books.create'))
        ->post(route('books.store'), $payload)
        ->assertSessionHasErrors($invalidField);

    expect(Book::where('title', 'Valid Title')->exists())->toBeFalse();
})->with([
    'missing title' => [['title' => ''], 'title'],
    'unknown author' => [['author_id' => 999], 'author_id'],
    'zero copies' => [['total_copies' => 0], 'total_copies'],
    'duplicate isbn' => [['isbn' => '9780553383041'], 'isbn'],
    'future publication year' => [['published_year' => (int) date('Y') + 1], 'published_year'],
]);

test('a book can be updated', function () {
    $book = Book::factory()->create(['title' => 'Old Title']);

    $this->put(route('books.update', $book), [
        'author_id' => $book->author_id,
        'title' => 'New Title',
        'isbn' => $book->isbn,
        'published_year' => $book->published_year,
        'total_copies' => 7,
    ])->assertRedirect(route('books.show', $book));

    expect($book->fresh())
        ->title->toBe('New Title')
        ->total_copies->toBe(7);
});

test('the copy count cannot drop below the number currently on loan', function () {
    $book = Book::factory()->create(['total_copies' => 3]);
    Loan::factory(2)->for($book)->create();

    $this->from(route('books.edit', $book))
        ->put(route('books.update', $book), [
            'author_id' => $book->author_id,
            'title' => $book->title,
            'isbn' => $book->isbn,
            'published_year' => $book->published_year,
            'total_copies' => 1,
        ])
        ->assertSessionHasErrors('total_copies');

    expect($book->fresh()->total_copies)->toBe(3);
});

it('deletes a book with no active loans and redirects to index', function () {
    $book = Book::factory()->create([
        'title' => 'Clean Code',
    ]);
    
    // Create a returned (inactive) loan for this book
    Loan::factory()->returned()->for($book)->create();

    $this->delete(route('books.destroy', $book))
        ->assertRedirect(route('books.index'))
        ->assertSessionHas('status', '"Clean Code" was removed from the catalog.');

    $this->assertDatabaseMissing('books', [
        'id' => $book->id,
    ]);
});

it('prevents deleting a book with active loans and redirects back with an error', function () {
    $book = Book::factory()->create();
    
    // Create an active loan for this book
    Loan::factory()->active()->for($book)->create();

    $this->from(route('books.show', $book))
        ->delete(route('books.destroy', $book))
        ->assertRedirect(route('books.show', $book))
        ->assertSessionHas('error', 'This book cannot be removed while copies are still on loan.');

    $this->assertDatabaseHas('books', [
        'id' => $book->id,
    ]);
});

test('the book detail page shows its loan history', function () {
    $book = Book::factory()->singleCopy()->create(['title' => 'Kindred']);
    Loan::factory()->for($book)->create();

    $this->get(route('books.show', $book))
        ->assertSuccessful()
        ->assertSee('Kindred')
        ->assertSee('All 1 on loan')
        ->assertSee('Loan history');
});

test('the create and edit forms render', function () {
    $book = Book::factory()->create();

    $this->get(route('books.create'))->assertSuccessful()->assertSee('Add book');
    $this->get(route('books.edit', $book))->assertSuccessful()->assertSee('Save changes');
});

test('the create form asks for an author when none exist', function () {
    $this->get(route('books.create'))
        ->assertSuccessful()
        ->assertSee('You need at least one author');
});
