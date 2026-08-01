<?php

use App\Models\Author;
use App\Models\Book;

test('the author list shows each author\'s book count', function () {
    $author = Author::factory()->create(['name' => 'Toni Morrison']);
    Book::factory(3)->for($author)->create();

    $this->get(route('authors.index'))
        ->assertSuccessful()
        ->assertSee('Toni Morrison')
        ->assertSee('3 books');
});

test('an author can be added', function () {
    $response = $this->post(route('authors.store'), [
        'name' => 'Ted Chiang',
        'bio' => 'Writes speculative short fiction.',
    ]);

    $author = Author::sole();

    $response->assertRedirect(route('authors.show', $author));

    expect($author->name)->toBe('Ted Chiang')
        ->and($author->bio)->toBe('Writes speculative short fiction.');
});

test('an author requires a name', function () {
    $this->from(route('authors.create'))
        ->post(route('authors.store'), ['name' => ''])
        ->assertSessionHasErrors('name');

    expect(Author::count())->toBe(0);
});

test('an author can be updated', function () {
    $author = Author::factory()->create(['name' => 'Old Name']);

    $this->put(route('authors.update', $author), ['name' => 'New Name', 'bio' => null])
        ->assertRedirect(route('authors.show', $author));

    expect($author->fresh()->name)->toBe('New Name');
});

test('the author page lists their books', function () {
    $author = Author::factory()->create(['name' => 'Ted Chiang']);
    Book::factory()->for($author)->create(['title' => 'Exhalation']);

    $this->get(route('authors.show', $author))
        ->assertSuccessful()
        ->assertSee('Ted Chiang')
        ->assertSee('Exhalation');
});

test('an author with no books can be deleted', function () {
    $author = Author::factory()->create();

    $this->delete(route('authors.destroy', $author))
        ->assertRedirect(route('authors.index'));

    $this->assertDatabaseMissing('authors', ['id' => $author->id]);
});

test('an author with books cannot be deleted', function () {
    $author = Author::factory()->create();
    Book::factory()->for($author)->create();

    $this->from(route('authors.show', $author))
        ->delete(route('authors.destroy', $author))
        ->assertSessionHas('error');

    $this->assertDatabaseHas('authors', ['id' => $author->id]);
});

test('the create and edit forms render', function () {
    $author = Author::factory()->create();

    $this->get(route('authors.create'))->assertSuccessful()->assertSee('Add author');
    $this->get(route('authors.edit', $author))->assertSuccessful()->assertSee('Save changes');
});
