<?php

namespace App\Actions;

use App\Exceptions\LoanAlreadyReturnedException;
use App\Models\Loan;
use Carbon\CarbonImmutable;

class ReturnLoanAction
{
    /**
     * Record the return of a borrowed book.
     *
     * @throws LoanAlreadyReturnedException
     */
    public function execute(Loan $loan): void
    {
        if (! $loan->is_active) {
            throw new LoanAlreadyReturnedException('This loan has already been returned.');
        }

        $loan->update(['returned_at' => CarbonImmutable::today()]);
    }
}
