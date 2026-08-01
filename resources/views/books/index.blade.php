<x-layouts.app title="Books">
    <x-page-header title="Books" subtitle="{{ $books->total() }} {{ str('title')->plural($books->total()) }} in the catalog.">
        <x-button :href="route('books.create')">Add a book</x-button>
    </x-page-header>

    <form method="GET" action="{{ route('books.index') }}" class="mb-6 flex flex-wrap items-center gap-2">
        <label for="search" class="sr-only">Search books</label>
        <x-input name="search" :value="$search" placeholder="Search by title, ISBN, or author" class="max-w-sm" />
        <x-button variant="secondary">Search</x-button>

        @if (filled($search))
            <x-button variant="secondary" :href="route('books.index')">Clear</x-button>
        @endif
    </form>

    <x-card>
        @if ($books->isEmpty())
            <x-empty-state :message="filled($search) ? 'No books match \'' . $search . '\'.' : 'The catalog is empty.'">
                <x-button :href="route('books.create')">Add the first book</x-button>
            </x-empty-state>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-gray-200 text-xs tracking-wide text-gray-500 uppercase dark:border-gray-800 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-medium">Title</th>
                            <th scope="col" class="px-5 py-3 font-medium">Author</th>
                            <th scope="col" class="px-5 py-3 font-medium">Year</th>
                            <th scope="col" class="px-5 py-3 font-medium">Availability</th>
                            <th scope="col" class="px-5 py-3 text-right font-medium"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($books as $book)
                            <tr>
                                <td class="px-5 py-3">
                                    <a href="{{ route('books.show', $book) }}" class="font-medium hover:underline">{{ $book->title }}</a>
                                    @if ($book->isbn)
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $book->isbn }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-3">
                                    <a href="{{ route('authors.show', $book->author) }}" class="hover:underline">{{ $book->author->name }}</a>
                                </td>
                                <td class="px-5 py-3 tabular-nums text-gray-500 dark:text-gray-400">{{ $book->published_year ?? '—' }}</td>
                                <td class="px-5 py-3"><x-availability :$book /></td>
                                <td class="px-5 py-3 text-right">
                                    @if ($book->isAvailable())
                                        <x-button variant="secondary" :href="route('loans.create', ['book_id' => $book->id])">Check out</x-button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-card>

    @if ($books->hasPages())
        <div class="mt-6">{{ $books->links() }}</div>
    @endif
</x-layouts.app>
