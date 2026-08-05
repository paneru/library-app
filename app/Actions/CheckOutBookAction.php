<?php

namespace App\Actions;

use App\Models\Loan;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

class CheckOutBookAction
{
    /**
     * Check a book out to a member.
     *
     * The borrow and due dates are always derived here rather than accepted
     * from input, so the configured loan period cannot be circumvented.
     *
     * @param  array<string, mixed>  $attributes  The validated book and member.
     */
    public function execute(array $attributes): Loan
    {
        $borrowedAt = CarbonImmutable::today();

        return DB::transaction(fn (): Loan => Loan::create([
            ...$attributes,
            'borrowed_at' => $borrowedAt,
            'due_at' => $borrowedAt->addDays(config('library.loan_period_days')),
            'returned_at' => null,
        ]));
    }
}
