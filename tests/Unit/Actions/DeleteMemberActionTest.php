<?php

use App\Actions\DeleteMemberAction;
use App\Exceptions\MemberHasActiveLoansException;
use App\Models\Loan;
use App\Models\Member;

it('deletes a member with no active loans', function () {
    $member = Member::factory()->create();
    Loan::factory()->returned()->for($member)->create();

    (new DeleteMemberAction)->execute($member);

    $this->assertDatabaseMissing('members', ['id' => $member->id]);
});

it('throws MemberHasActiveLoansException when the member still has a book out', function () {
    $member = Member::factory()->create();
    Loan::factory()->active()->for($member)->create();

    (new DeleteMemberAction)->execute($member);
})->throws(MemberHasActiveLoansException::class, 'This member still has books on loan and cannot be removed.');

it('leaves the member in place when the deletion is refused', function () {
    $member = Member::factory()->create();
    Loan::factory()->active()->for($member)->create();

    expect(fn () => (new DeleteMemberAction)->execute($member))
        ->toThrow(MemberHasActiveLoansException::class);

    $this->assertDatabaseHas('members', ['id' => $member->id]);
});
