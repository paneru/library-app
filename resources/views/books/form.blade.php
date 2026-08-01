@php($book = $book ?? null)

<div class="grid grid-cols-1 gap-5 px-5 py-5 sm:grid-cols-2">
    <x-field name="title" label="Title" class="sm:col-span-2">
        <x-input name="title" :value="old('title', $book?->title)" required autofocus />
    </x-field>

    <x-field name="author_id" label="Author">
        <x-select name="author_id" required>
            <option value="">Select an author…</option>
            @foreach ($authors as $author)
                <option value="{{ $author->id }}" @selected(old('author_id', $book?->author_id) == $author->id)>{{ $author->name }}</option>
            @endforeach
        </x-select>
    </x-field>

    <x-field name="published_year" label="Published year" hint="Optional.">
        <x-input name="published_year" type="number" min="1000" max="{{ date('Y') }}" :value="old('published_year', $book?->published_year)" />
    </x-field>

    <x-field name="isbn" label="ISBN" hint="Optional, but must be unique.">
        <x-input name="isbn" :value="old('isbn', $book?->isbn)" />
    </x-field>

    <x-field name="total_copies" label="Total copies" hint="How many physical copies the library holds.">
        <x-input name="total_copies" type="number" min="1" max="1000" :value="old('total_copies', $book?->total_copies ?? 1)" required />
    </x-field>
</div>

<div class="flex items-center justify-end gap-2 border-t border-gray-200 px-5 py-4 dark:border-gray-800">
    <x-button variant="secondary" :href="$book ? route('books.show', $book) : route('books.index')">Cancel</x-button>
    <x-button>{{ $book ? 'Save changes' : 'Add book' }}</x-button>
</div>
