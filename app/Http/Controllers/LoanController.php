<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLoanRequest;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    /**
     * Display loans, filtered by status via the "filter" query parameter.
     */
    public function index(Request $request): View
    {
        $filter = $request->string('filter')->value() ?: 'active';

        $loans = Loan::query()
            ->with(['book.author', 'member'])
            ->when($filter === 'active', fn ($query) => $query->active()->orderBy('due_at'))
            ->when($filter === 'overdue', fn ($query) => $query->overdue()->orderBy('due_at'))
            ->when($filter === 'returned', fn ($query) => $query->returned()->orderByDesc('returned_at'))
            ->when($filter === 'all', fn ($query) => $query->orderByDesc('borrowed_at'))
            ->paginate(20)
            ->withQueryString();

        return view('loans.index', [
            'loans' => $loans,
            'filter' => $filter,
        ]);
    }

    /**
     * Show the checkout form, optionally pre-selecting a book or member.
     */
    public function create(Request $request): View
    {
        return view('loans.create', [
            'books' => Book::with('author')->withActiveLoanCount()->orderBy('title')->get(),
            'members' => Member::withActiveLoanCount()->orderBy('name')->get(),
            'selectedBookId' => $request->integer('book_id') ?: null,
            'selectedMemberId' => $request->integer('member_id') ?: null,
        ]);
    }

    /**
     * Check a book out to a member.
     */
    public function store(StoreLoanRequest $request): RedirectResponse
    {
        $borrowedAt = CarbonImmutable::today();

        $loan = DB::transaction(function () use ($request, $borrowedAt): Loan {
            return Loan::create([
                ...$request->validated(),
                'borrowed_at' => $borrowedAt,
                'due_at' => $borrowedAt->addDays(config('library.loan_period_days')),
                'returned_at' => null,
            ]);
        });

        $loan->load(['book', 'member']);

        return redirect()
            ->route('loans.index')
            ->with('status', "\"{$loan->book->title}\" was checked out to {$loan->member->name}, due {$loan->due_at->format('M j, Y')}.");
    }

    /**
     * Record the return of a borrowed book.
     */
    public function returnBook(Loan $loan): RedirectResponse
    {
        if (! $loan->is_active) {
            return back()->with('error', 'This loan has already been returned.');
        }

        $loan->update(['returned_at' => CarbonImmutable::today()]);

        $loan->load(['book', 'member']);

        return back()->with('status', "\"{$loan->book->title}\" was returned by {$loan->member->name}.");
    }
}
