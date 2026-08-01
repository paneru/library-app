<x-layouts.app :title="$book->title">
    <x-page-header :title="$book->title" :subtitle="'by '.$book->author->name">
        @if ($book->isAvailable())
            <x-button :href="route('loans.create', ['book_id' => $book->id])">Check out</x-button>
        @endif

        <x-button variant="secondary" :href="route('books.edit', $book)">Edit</x-button>

        <form method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Remove this book from the catalog?')">
            @csrf
            @method('DELETE')
            <x-button variant="danger">Delete</x-button>
        </form>
    </x-page-header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <x-card title="Details" class="lg:col-span-1">
            <dl class="divide-y divide-gray-100 text-sm dark:divide-gray-800">
                <div class="flex items-center justify-between gap-4 px-5 py-3">
                    <dt class="text-gray-500 dark:text-gray-400">Author</dt>
                    <dd><a href="{{ route('authors.show', $book->author) }}" class="hover:underline">{{ $book->author->name }}</a></dd>
                </div>
                <div class="flex items-center justify-between gap-4 px-5 py-3">
                    <dt class="text-gray-500 dark:text-gray-400">Published</dt>
                    <dd class="tabular-nums">{{ $book->published_year ?? '—' }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4 px-5 py-3">
                    <dt class="text-gray-500 dark:text-gray-400">ISBN</dt>
                    <dd class="tabular-nums">{{ $book->isbn ?? '—' }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4 px-5 py-3">
                    <dt class="text-gray-500 dark:text-gray-400">Copies</dt>
                    <dd class="tabular-nums">{{ $book->total_copies }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4 px-5 py-3">
                    <dt class="text-gray-500 dark:text-gray-400">Availability</dt>
                    <dd><x-availability :$book /></dd>
                </div>
            </dl>
        </x-card>

        <x-card title="Loan history" class="lg:col-span-2">
            @if ($loans->isEmpty())
                <x-empty-state message="This book has never been borrowed." />
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-gray-200 text-xs tracking-wide text-gray-500 uppercase dark:border-gray-800 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-5 py-3 font-medium">Member</th>
                                <th scope="col" class="px-5 py-3 font-medium">Borrowed</th>
                                <th scope="col" class="px-5 py-3 font-medium">Status</th>
                                <th scope="col" class="px-5 py-3 text-right font-medium"><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @foreach ($loans as $loan)
                                <tr>
                                    <td class="px-5 py-3">
                                        <a href="{{ route('members.show', $loan->member) }}" class="hover:underline">{{ $loan->member->name }}</a>
                                    </td>
                                    <td class="px-5 py-3 text-gray-500 dark:text-gray-400">{{ $loan->borrowed_at->format('M j, Y') }}</td>
                                    <td class="px-5 py-3"><x-loan-status :$loan /></td>
                                    <td class="px-5 py-3 text-right">
                                        @if ($loan->is_active)
                                            <form method="POST" action="{{ route('loans.return', $loan) }}">
                                                @csrf
                                                @method('PATCH')
                                                <x-button variant="secondary">Return</x-button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-card>
    </div>
</x-layouts.app>
