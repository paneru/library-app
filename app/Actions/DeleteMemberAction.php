<?php

namespace App\Actions;

use App\Exceptions\MemberHasActiveLoansException;
use App\Models\Member;

class DeleteMemberAction
{
    /**
     * Remove a member from the register.
     *
     * @throws MemberHasActiveLoansException
     */
    public function execute(Member $member): void
    {
        if ($member->hasActiveLoans()) {
            throw new MemberHasActiveLoansException('This member still has books on loan and cannot be removed.');
        }

        $member->delete();
    }
}
