<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAuthorRequest;
use App\Http\Requests\UpdateAuthorRequest;
use App\Models\Author;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class AuthorController extends Controller
{
    /**
     * Display all authors in the catalog.
     */
    public function index(): View
    {
        return view('authors.index', [
            'authors' => Author::withCount('books')
                ->orderBy('name')
                ->paginate(20),
        ]);
    }

    /**
     * Show the form for adding an author.
     */
    public function create(): View
    {
        return view('authors.create');
    }

    /**
     * Store a newly created author.
     */
    public function store(StoreAuthorRequest $request): RedirectResponse
    {
        $author = Author::create($request->validated());

        return redirect()
            ->route('authors.show', $author)
            ->with('status', "{$author->name} was added.");
    }

    /**
     * Display an author and their books.
     */
    public function show(Author $author): View
    {
        return view('authors.show', [
            'author' => $author,
            'books' => $author->books()
                ->withActiveLoanCount()
                ->orderBy('title')
                ->get(),
        ]);
    }

    /**
     * Show the form for editing an author.
     */
    public function edit(Author $author): View
    {
        return view('authors.edit', ['author' => $author]);
    }

    /**
     * Update the given author.
     */
    public function update(UpdateAuthorRequest $request, Author $author): RedirectResponse
    {
        $author->update($request->validated());

        return redirect()
            ->route('authors.show', $author)
            ->with('status', "{$author->name} was updated.");
    }

    /**
     * Remove an author, along with their books.
     */
    public function destroy(Author $author): RedirectResponse
    {
        if ($author->books()->exists()) {
            return back()->with('error', 'Reassign or remove this author\'s books before deleting them.');
        }

        $author->delete();

        return redirect()
            ->route('authors.index')
            ->with('status', "{$author->name} was removed.");
    }
}
