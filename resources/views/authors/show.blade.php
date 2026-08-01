<x-layouts.app :title="$author->name">
    <x-page-header :title="$author->name" :subtitle="$books->count().' '.str('book')->plural($books->count()).' in the catalog'">
        <x-button variant="secondary" :href="route('authors.edit', $author)">Edit</x-button>

        <form method="POST" action="{{ route('authors.destroy', $author) }}" onsubmit="return confirm('Remove this author?')">
            @csrf
            @method('DELETE')
            <x-button variant="danger">Delete</x-button>
        </form>
    </x-page-header>

    @if ($author->bio)
        <x-card title="Biography" class="mb-6">
            <p class="px-5 py-4 text-sm leading-relaxed text-gray-700 dark:text-gray-300">{{ $author->bio }}</p>
        </x-card>
    @endif

    <x-card title="Books">
        <x-slot:actions>
            <x-button variant="secondary" :href="route('books.create')">Add a book</x-button>
        </x-slot:actions>

        @if ($books->isEmpty())
            <x-empty-state message="This author has no books in the catalog yet." />
        @else
            <ul class="divide-y divide-gray-100 dark:divide-gray-800">
                @foreach ($books as $book)
                    <li class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
                        <div>
                            <a href="{{ route('books.show', $book) }}" class="font-medium hover:underline">{{ $book->title }}</a>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $book->published_year ?? 'Year unknown' }}</p>
                        </div>
                        <x-availability :$book />
                    </li>
                @endforeach
            </ul>
        @endif
    </x-card>
</x-layouts.app>
