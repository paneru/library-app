<?php

namespace App\Http\Controllers;

use App\Actions\DeleteBookAction;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Author;
use App\Models\Book;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display the catalog, optionally filtered by a search term.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->value();

        $books = Book::query()
            ->with('author')
            ->withActiveLoanCount()
            ->search($search)
            ->orderBy('title')
            ->paginate(15)
            ->withQueryString();

        return view('books.index', [
            'books' => $books,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for adding a book to the catalog.
     */
    public function create(): View
    {
        return view('books.create', [
            'authors' => Author::orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created book.
     */
    public function store(StoreBookRequest $request): RedirectResponse
    {
        $book = Book::create($request->validated());

        return redirect()
            ->route('books.show', $book)
            ->with('status', "\"{$book->title}\" was added to the catalog.");
    }

    /**
     * Display a book with its loan history.
     */
    public function show(Book $book): View
    {
        $book->load('author')->loadCount([
            'loans as active_loans_count' => fn ($loans) => $loans->active(),
        ]);

        return view('books.show', [
            'book' => $book,
            'loans' => $book->loans()
                ->with('member')
                ->orderByRaw('returned_at is not null')
                ->orderByDesc('borrowed_at')
                ->get(),
        ]);
    }

    /**
     * Show the form for editing a book.
     */
    public function edit(Book $book): View
    {
        return view('books.edit', [
            'book' => $book,
            'authors' => Author::orderBy('name')->get(),
        ]);
    }

    /**
     * Update the given book.
     */
    public function update(UpdateBookRequest $request, Book $book): RedirectResponse
    {
        $book->update($request->validated());

        return redirect()
            ->route('books.show', $book)
            ->with('status', "\"{$book->title}\" was updated.");
    }

    /**
     * Remove a book from the catalog.
     */
    public function destroy(Book $book, DeleteBookAction $deleteBook): RedirectResponse
    {
        // TODO: enable once AUTH is added to the app. Needs `use Illuminate\Support\Facades\Gate;`
        // Gate::authorize('delete', $book);

        // If an exception is thrown inside execute(), Laravel automatically renders the redirect
        // Throws exception -> handled by bootstrap/app.php -> redirects back with 302 + session error
        $deleteBook->execute($book);

        return redirect()
            ->route('books.index')
            ->with('status', "\"{$book->title}\" was removed from the catalog.");
    }
}
