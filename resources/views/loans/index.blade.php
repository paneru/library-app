<x-layouts.app title="Loans">
    <x-page-header title="Loans" subtitle="Books currently out, overdue, and returned.">
        <x-button :href="route('loans.create')">Check out a book</x-button>
    </x-page-header>

    <nav class="mb-6 flex flex-wrap gap-1 text-sm font-medium" aria-label="Filter loans">
        @foreach (['active' => 'Active', 'overdue' => 'Overdue', 'returned' => 'Returned', 'all' => 'All'] as $value => $label)
            <a
                href="{{ route('loans.index', ['filter' => $value]) }}"
                @class([
                    'rounded-md px-3 py-1.5 transition',
                    'bg-gray-900 text-white dark:bg-white dark:text-gray-900' => $filter === $value,
                    'text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-800' => $filter !== $value,
                ])
                @if ($filter === $value) aria-current="page" @endif
            >{{ $label }}</a>
        @endforeach
    </nav>

    <x-card>
        @if ($loans->isEmpty())
            <x-empty-state message="No {{ $filter === 'all' ? '' : $filter }} loans to show." />
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-gray-200 text-xs tracking-wide text-gray-500 uppercase dark:border-gray-800 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-medium">Book</th>
                            <th scope="col" class="px-5 py-3 font-medium">Member</th>
                            <th scope="col" class="px-5 py-3 font-medium">Borrowed</th>
                            <th scope="col" class="px-5 py-3 font-medium">Status</th>
                            <th scope="col" class="px-5 py-3 text-right font-medium">Fine</th>
                            <th scope="col" class="px-5 py-3 text-right font-medium"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($loans as $loan)
                            <tr>
                                <td class="px-5 py-3">
                                    <a href="{{ route('books.show', $loan->book) }}" class="font-medium hover:underline">{{ $loan->book->title }}</a>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $loan->book->author->name }}</p>
                                </td>
                                <td class="px-5 py-3">
                                    <a href="{{ route('members.show', $loan->member) }}" class="hover:underline">{{ $loan->member->name }}</a>
                                </td>
                                <td class="px-5 py-3 text-gray-500 dark:text-gray-400">{{ $loan->borrowed_at->format('M j, Y') }}</td>
                                <td class="px-5 py-3"><x-loan-status :$loan /></td>
                                <td @class([
                                    'px-5 py-3 text-right tabular-nums',
                                    'font-medium text-red-600 dark:text-red-400' => $loan->fine > 0,
                                    'text-gray-400 dark:text-gray-600' => $loan->fine <= 0,
                                ])>{{ $loan->fine > 0 ? '$'.number_format($loan->fine, 2) : '—' }}</td>
                                <td class="px-5 py-3 text-right">
                                    @if ($loan->is_active)
                                        <form method="POST" action="{{ route('loans.return', $loan) }}">
                                            @csrf
                                            @method('PATCH')
                                            <x-button variant="secondary">Return</x-button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-card>

    @if ($loans->hasPages())
        <div class="mt-6">{{ $loans->links() }}</div>
    @endif
</x-layouts.app>
