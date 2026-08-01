<x-layouts.app title="Add a book">
    <x-page-header title="Add a book" subtitle="Add a new title to the catalog." />

    @if ($authors->isEmpty())
        <x-card>
            <x-empty-state message="You need at least one author before you can add a book.">
                <x-button :href="route('authors.create')">Add an author</x-button>
            </x-empty-state>
        </x-card>
    @else
        <x-card class="max-w-3xl">
            <form method="POST" action="{{ route('books.store') }}">
                @csrf
                @include('books.form', ['book' => null])
            </form>
        </x-card>
    @endif
</x-layouts.app>
