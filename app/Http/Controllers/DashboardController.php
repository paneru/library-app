<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    /**
     * Show library-wide totals and everything that is currently overdue.
     */
    public function __invoke(): View
    {
        return view('dashboard', [
            'bookCount' => Book::count(),
            'copyCount' => (int) Book::sum('total_copies'),
            'memberCount' => Member::count(),
            'activeLoanCount' => Loan::active()->count(),
            'overdueLoans' => Loan::overdue()
                ->with(['book.author', 'member'])
                ->orderBy('due_at')
                ->get(),
        ]);
    }
}
