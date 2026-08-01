@php($member = $member ?? null)

<div class="grid grid-cols-1 gap-5 px-5 py-5 sm:grid-cols-2">
    <x-field name="name" label="Name" class="sm:col-span-2">
        <x-input name="name" :value="old('name', $member?->name)" required autofocus />
    </x-field>

    <x-field name="email" label="Email">
        <x-input name="email" type="email" :value="old('email', $member?->email)" required />
    </x-field>

    <x-field name="phone" label="Phone" hint="Optional.">
        <x-input name="phone" :value="old('phone', $member?->phone)" />
    </x-field>

    <x-field name="joined_at" label="Joined on">
        <x-input
            name="joined_at"
            type="date"
            max="{{ now()->toDateString() }}"
            :value="old('joined_at', $member?->joined_at?->toDateString() ?? now()->toDateString())"
            required
        />
    </x-field>
</div>

<div class="flex items-center justify-end gap-2 border-t border-gray-200 px-5 py-4 dark:border-gray-800">
    <x-button variant="secondary" :href="$member ? route('members.show', $member) : route('members.index')">Cancel</x-button>
    <x-button>{{ $member ? 'Save changes' : 'Register member' }}</x-button>
</div>
