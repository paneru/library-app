<?php

namespace App\Http\Controllers;

use App\Actions\CheckOutBookAction;
use App\Actions\ReturnLoanAction;
use App\Http\Requests\StoreLoanRequest;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    /**
     * Display loans, filtered by status via the "filter" query parameter.
     */
    public function index(Request $request): View
    {
        $filter = Loan::normalizeStatusFilter($request->string('filter')->value());

        return view('loans.index', [
            'loans' => Loan::query()
                ->withDetails()
                ->filterByStatus($filter)
                ->paginate(20)
                ->withQueryString(),
            'filter' => $filter,
        ]);
    }

    /**
     * Show the checkout form, optionally pre-selecting a book or member.
     */
    public function create(Request $request): View
    {
        return view('loans.create', [
            'books' => Book::with('author')->withActiveLoanCount()->alphabetical()->get(),
            'members' => Member::withActiveLoanCount()->alphabetical()->get(),
            'selectedBookId' => $request->integer('book_id') ?: null,
            'selectedMemberId' => $request->integer('member_id') ?: null,
        ]);
    }

    /**
     * Check a book out to a member.
     */
    public function store(StoreLoanRequest $request, CheckOutBookAction $checkOutBook): RedirectResponse
    {
        $loan = $checkOutBook->execute($request->validated());

        $loan->load(['book', 'member']);

        return redirect()
            ->route('loans.index')
            ->with('status', "\"{$loan->book->title}\" was checked out to {$loan->member->name}, due {$loan->due_at->format('M j, Y')}.");
    }

    /**
     * Record the return of a borrowed book.
     */
    public function returnBook(Loan $loan, ReturnLoanAction $returnLoan): RedirectResponse
    {
        $returnLoan->execute($loan);

        $loan->load(['book', 'member']);

        return back()->with('status', "\"{$loan->book->title}\" was returned by {$loan->member->name}.");
    }
}
