<?php

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;

test('the member list shows how many books each member has out', function () {
    config(['library.max_active_loans_per_member' => 5]);

    $member = Member::factory()->create(['name' => 'Ada Lovelace']);
    Loan::factory(2)->for($member)->create();

    $this->get(route('members.index'))
        ->assertSuccessful()
        ->assertSee('Ada Lovelace')
        ->assertSee('2 of 5');
});

test('a member can be registered', function () {
    $response = $this->post(route('members.store'), [
        'name' => 'Grace Hopper',
        'email' => 'grace@example.com',
        'phone' => '555-0100',
        'joined_at' => '2026-01-15',
    ]);

    $member = Member::sole();

    $response->assertRedirect(route('members.show', $member));

    expect($member->name)->toBe('Grace Hopper')
        ->and($member->email)->toBe('grace@example.com')
        ->and($member->joined_at->toDateString())->toBe('2026-01-15');
});

test('registering a member validates the submitted details', function (array $overrides, string $invalidField) {
    Member::factory()->create(['email' => 'taken@example.com']);

    $payload = [
        'name' => 'Valid Name',
        'email' => 'valid@example.com',
        'joined_at' => now()->toDateString(),
        ...$overrides,
    ];

    $this->from(route('members.create'))
        ->post(route('members.store'), $payload)
        ->assertSessionHasErrors($invalidField);

    expect(Member::where('name', 'Valid Name')->exists())->toBeFalse();
})->with([
    'missing name' => [['name' => ''], 'name'],
    'malformed email' => [['email' => 'not-an-email'], 'email'],
    'duplicate email' => [['email' => 'taken@example.com'], 'email'],
    'future join date' => [['joined_at' => now()->addWeek()->toDateString()], 'joined_at'],
]);

test('a member keeps their own email when updating', function () {
    $member = Member::factory()->create(['email' => 'ada@example.com']);

    $this->put(route('members.update', $member), [
        'name' => 'Ada L.',
        'email' => 'ada@example.com',
        'phone' => null,
        'joined_at' => $member->joined_at->toDateString(),
    ])->assertRedirect(route('members.show', $member));

    expect($member->fresh()->name)->toBe('Ada L.');
});

test('a member cannot take another member\'s email', function () {
    Member::factory()->create(['email' => 'taken@example.com']);
    $member = Member::factory()->create();

    $this->from(route('members.edit', $member))
        ->put(route('members.update', $member), [
            'name' => $member->name,
            'email' => 'taken@example.com',
            'joined_at' => $member->joined_at->toDateString(),
        ])
        ->assertSessionHasErrors('email');
});

test('the member page separates current from past loans', function () {
    $member = Member::factory()->create();

    Loan::factory()
        ->for($member)
        ->for(Book::factory()->create(['title' => 'Still Borrowed']))
        ->create();

    Loan::factory()
        ->returned()
        ->for($member)
        ->for(Book::factory()->create(['title' => 'Already Returned']))
        ->create();

    $this->get(route('members.show', $member))
        ->assertSuccessful()
        ->assertSee('Currently borrowed')
        ->assertSee('Still Borrowed')
        ->assertSee('Past loans')
        ->assertSee('Already Returned');
});

test('the member page totals outstanding fines', function () {
    config(['library.fine_per_day' => 1.0]);

    $member = Member::factory()->create();
    Loan::factory()->for($member)->create([
        'borrowed_at' => now()->subDays(24),
        'due_at' => now()->subDays(10),
    ]);

    $this->get(route('members.show', $member))
        ->assertSuccessful()
        ->assertSee('$10.00')
        ->assertSee('10 days overdue');
});

test('a member with no active loans can be deleted', function () {
    $member = Member::factory()->create();
    Loan::factory()->returned()->for($member)->create();

    $this->delete(route('members.destroy', $member))
        ->assertRedirect(route('members.index'));

    $this->assertDatabaseMissing('members', ['id' => $member->id]);
});

test('a member with books out cannot be deleted', function () {
    $member = Member::factory()->create();
    Loan::factory()->for($member)->create();

    $this->from(route('members.show', $member))
        ->delete(route('members.destroy', $member))
        ->assertSessionHas('error');

    $this->assertDatabaseHas('members', ['id' => $member->id]);
});

test('the create and edit forms render', function () {
    $member = Member::factory()->create();

    $this->get(route('members.create'))->assertSuccessful()->assertSee('Register member');
    $this->get(route('members.edit', $member))->assertSuccessful()->assertSee('Save changes');
});
