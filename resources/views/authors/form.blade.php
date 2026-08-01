@php($author = $author ?? null)

<div class="flex flex-col gap-5 px-5 py-5">
    <x-field name="name" label="Name">
        <x-input name="name" :value="old('name', $author?->name)" required autofocus />
    </x-field>

    <x-field name="bio" label="Biography" hint="Optional.">
        <x-textarea name="bio" rows="5">{{ old('bio', $author?->bio) }}</x-textarea>
    </x-field>
</div>

<div class="flex items-center justify-end gap-2 border-t border-gray-200 px-5 py-4 dark:border-gray-800">
    <x-button variant="secondary" :href="$author ? route('authors.show', $author) : route('authors.index')">Cancel</x-button>
    <x-button>{{ $author ? 'Save changes' : 'Add author' }}</x-button>
</div>
