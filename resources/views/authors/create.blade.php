<x-layouts.app title="Add an author">
    <x-page-header title="Add an author" subtitle="Authors group the books they wrote." />

    <x-card class="max-w-2xl">
        <form method="POST" action="{{ route('authors.store') }}">
            @csrf
            @include('authors.form', ['author' => null])
        </form>
    </x-card>
</x-layouts.app>
