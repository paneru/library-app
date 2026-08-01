<x-layouts.app title="Edit {{ $book->title }}">
    <x-page-header title="Edit book" :subtitle="$book->title" />

    <x-card class="max-w-3xl">
        <form method="POST" action="{{ route('books.update', $book) }}">
            @csrf
            @method('PUT')
            @include('books.form')
        </form>
    </x-card>
</x-layouts.app>
