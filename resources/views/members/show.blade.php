<x-layouts.app :title="$member->name">
    <x-page-header :title="$member->name" :subtitle="$member->email">
        <x-button :href="route('loans.create', ['member_id' => $member->id])">Check out a book</x-button>
        <x-button variant="secondary" :href="route('members.edit', $member)">Edit</x-button>

        <form method="POST" action="{{ route('members.destroy', $member) }}" onsubmit="return confirm('Remove this member?')">
            @csrf
            @method('DELETE')
            <x-button variant="danger">Delete</x-button>
        </form>
    </x-page-header>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-stat-tile label="Books on loan" :value="$currentLoans->count()" />
        <x-stat-tile
            label="Overdue"
            :value="$currentLoans->where('is_overdue', true)->count()"
            :emphasis="$currentLoans->where('is_overdue', true)->isNotEmpty()"
        />
        <x-stat-tile label="Outstanding fines" :value="'$'.number_format($currentLoans->sum('fine'), 2)" />
    </div>

    <div class="flex flex-col gap-6">
        <x-card title="Currently borrowed">
            @if ($currentLoans->isEmpty())
                <x-empty-state message="This member has no books out right now.">
                    <x-button :href="route('loans.create', ['member_id' => $member->id])">Check out a book</x-button>
                </x-empty-state>
            @else
                <ul class="divide-y divide-gray-100 dark:divide-gray-800">
                    @foreach ($currentLoans as $loan)
                        <li class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
                            <div>
                                <a href="{{ route('books.show', $loan->book) }}" class="font-medium hover:underline">{{ $loan->book->title }}</a>
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $loan->book->author->name }} · borrowed {{ $loan->borrowed_at->format('M j, Y') }}
                                </p>
                            </div>

                            <div class="flex items-center gap-3">
                                <x-loan-status :$loan />
                                <form method="POST" action="{{ route('loans.return', $loan) }}">
                                    @csrf
                                    @method('PATCH')
                                    <x-button variant="secondary">Return</x-button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-card>

        <x-card title="Past loans">
            @if ($pastLoans->isEmpty())
                <x-empty-state message="No returned loans on record." />
            @else
                <ul class="divide-y divide-gray-100 dark:divide-gray-800">
                    @foreach ($pastLoans as $loan)
                        <li class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
                            <div>
                                <a href="{{ route('books.show', $loan->book) }}" class="font-medium hover:underline">{{ $loan->book->title }}</a>
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $loan->borrowed_at->format('M j, Y') }} – {{ $loan->returned_at->format('M j, Y') }}
                                </p>
                            </div>
                            <x-badge>Returned</x-badge>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-card>
    </div>
</x-layouts.app>
