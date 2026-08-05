<?php

use App\Actions\ReturnLoanAction;
use App\Exceptions\LoanAlreadyReturnedException;
use App\Models\Loan;
use Carbon\CarbonImmutable;

it('marks an active loan as returned today', function () {
    $loan = Loan::factory()->active()->create();

    (new ReturnLoanAction)->execute($loan);

    expect($loan->fresh()->returned_at->toDateString())
        ->toBe(CarbonImmutable::today()->toDateString());
});

it('throws LoanAlreadyReturnedException when the loan is already back', function () {
    $loan = Loan::factory()->returned()->create();

    (new ReturnLoanAction)->execute($loan);
})->throws(LoanAlreadyReturnedException::class, 'This loan has already been returned.');

it('does not overwrite the original return date on a second attempt', function () {
    $loan = Loan::factory()->returned()->create();
    $originalReturnDate = $loan->returned_at->toDateString();

    expect(fn () => (new ReturnLoanAction)->execute($loan))
        ->toThrow(LoanAlreadyReturnedException::class);

    expect($loan->fresh()->returned_at->toDateString())->toBe($originalReturnDate);
});
