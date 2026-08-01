<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Loan Period
    |--------------------------------------------------------------------------
    |
    | The number of days a member may keep a book before it becomes overdue.
    | A loan's due date is always derived from this value at checkout time.
    |
    */

    'loan_period_days' => (int) env('LIBRARY_LOAN_PERIOD_DAYS', 14),

    /*
    |--------------------------------------------------------------------------
    | Overdue Fine
    |--------------------------------------------------------------------------
    |
    | The amount charged for each day a loan remains overdue. Fines are always
    | calculated on the fly rather than stored, so changing this value will
    | re-price any loan that is currently overdue.
    |
    */

    'fine_per_day' => (float) env('LIBRARY_FINE_PER_DAY', 0.25),

    /*
    |--------------------------------------------------------------------------
    | Borrowing Limit
    |--------------------------------------------------------------------------
    |
    | The maximum number of books a single member may have on loan at once.
    |
    */

    'max_active_loans_per_member' => (int) env('LIBRARY_MAX_ACTIVE_LOANS', 5),

];
