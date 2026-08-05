<x-layouts.app title="Members">
    <x-page-header title="Members" subtitle="{{ $members->total() }} registered {{ str('member')->plural($members->total()) }}.">
        <x-button :href="route('members.create')">Register a member</x-button>
    </x-page-header>

    <x-card>
        @if ($members->isEmpty())
            <x-empty-state message="No members registered yet.">
                <x-button :href="route('members.create')">Register the first member</x-button>
            </x-empty-state>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-gray-200 text-xs tracking-wide text-gray-500 uppercase dark:border-gray-800 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-medium">Name</th>
                            <th scope="col" class="px-5 py-3 font-medium">Email</th>
                            <th scope="col" class="px-5 py-3 font-medium">Joined</th>
                            <th scope="col" class="px-5 py-3 font-medium">On loan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($members as $member)
                            <tr>
                                <td class="px-5 py-3">
                                    <a href="{{ route('members.show', $member) }}" class="font-medium hover:underline">{{ $member->name }}</a>
                                </td>
                                <td class="px-5 py-3 text-gray-500 dark:text-gray-400">{{ $member->email }}</td>
                                <td class="px-5 py-3 text-gray-500 dark:text-gray-400">{{ $member->joined_at->format('M j, Y') }}</td>
                                <td class="px-5 py-3">
                                    <x-badge :variant="$member->hasReachedLoanLimit() ? 'warning' : 'neutral'">
                                        {{ $member->activeLoansCount() }} of {{ config('library.max_active_loans_per_member') }}
                                    </x-badge>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-card>

    @if ($members->hasPages())
        <div class="mt-6">{{ $members->links() }}</div>
    @endif
</x-layouts.app>
