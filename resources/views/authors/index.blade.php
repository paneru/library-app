<x-layouts.app title="Authors">
    <x-page-header title="Authors" subtitle="{{ $authors->total() }} {{ str('author')->plural($authors->total()) }} in the catalog.">
        <x-button :href="route('authors.create')">Add an author</x-button>
    </x-page-header>

    <x-card>
        @if ($authors->isEmpty())
            <x-empty-state message="No authors yet.">
                <x-button :href="route('authors.create')">Add the first author</x-button>
            </x-empty-state>
        @else
            <ul class="divide-y divide-gray-100 dark:divide-gray-800">
                @foreach ($authors as $author)
                    <li class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
                        <div>
                            <a href="{{ route('authors.show', $author) }}" class="font-medium hover:underline">{{ $author->name }}</a>
                            @if ($author->bio)
                                <p class="mt-0.5 max-w-2xl text-sm text-gray-500 dark:text-gray-400">{{ str($author->bio)->limit(120) }}</p>
                            @endif
                        </div>
                        @php($bookCount = $author->booksCount())
                        <x-badge>{{ $bookCount }} {{ str('book')->plural($bookCount) }}</x-badge>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-card>

    @if ($authors->hasPages())
        <div class="mt-6">{{ $authors->links() }}</div>
    @endif
</x-layouts.app>
