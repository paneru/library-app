<x-layouts.app title="Dashboard">
    <x-page-header title="Dashboard" subtitle="An overview of the catalog and everything currently on loan.">
        <x-button variant="secondary" :href="route('books.create')">Add a book</x-button>
        <x-button :href="route('loans.create')">Check out a book</x-button>
    </x-page-header>

    <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-tile label="Titles in catalog" :value="$bookCount" :href="route('books.index')" />
        <x-stat-tile label="Total copies" :value="$copyCount" />
        <x-stat-tile label="Members" :value="$memberCount" :href="route('members.index')" />
        <x-stat-tile label="On loan now" :value="$activeLoanCount" :href="route('loans.index')" />
    </div>

    <x-card title="Overdue loans">
        <x-slot:actions>
            <x-button variant="secondary" :href="route('loans.index', ['filter' => 'active'])">All active loans</x-button>
        </x-slot:actions>

        @if ($overdueLoans->isEmpty())
            <x-empty-state message="Nothing is overdue. Every borrowed book is still within its loan period." />
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-gray-200 text-xs tracking-wide text-gray-500 uppercase dark:border-gray-800 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-medium">Book</th>
                            <th scope="col" class="px-5 py-3 font-medium">Member</th>
                            <th scope="col" class="px-5 py-3 font-medium">Due</th>
                            <th scope="col" class="px-5 py-3 text-right font-medium">Fine</th>
                            <th scope="col" class="px-5 py-3 text-right font-medium"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($overdueLoans as $loan)
                            <tr>
                                <td class="px-5 py-3">
                                    <a href="{{ route('books.show', $loan->book) }}" class="font-medium hover:underline">{{ $loan->book->title }}</a>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $loan->book->author->name }}</p>
                                </td>
                                <td class="px-5 py-3">
                                    <a href="{{ route('members.show', $loan->member) }}" class="hover:underline">{{ $loan->member->name }}</a>
                                </td>
                                <td class="px-5 py-3"><x-loan-status :$loan /></td>
                                <td class="px-5 py-3 text-right font-medium tabular-nums text-red-600 dark:text-red-400">
                                    ${{ number_format($loan->fine, 2) }}
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <form method="POST" action="{{ route('loans.return', $loan) }}">
                                        @csrf
                                        @method('PATCH')
                                        <x-button variant="secondary">Return</x-button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-card>
</x-layouts.app>
