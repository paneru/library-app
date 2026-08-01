<x-layouts.app title="Edit {{ $author->name }}">
    <x-page-header title="Edit author" :subtitle="$author->name" />

    <x-card class="max-w-2xl">
        <form method="POST" action="{{ route('authors.update', $author) }}">
            @csrf
            @method('PUT')
            @include('authors.form')
        </form>
    </x-card>
</x-layouts.app>
