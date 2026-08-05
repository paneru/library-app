<x-layouts.app title="Check out a book">
    <x-page-header
        title="Check out a book"
        subtitle="The due date is set automatically, {{ config('library.loan_period_days') }} days from today."
    />

    @if ($books->isEmpty() || $members->isEmpty())
        <x-card>
            <x-empty-state message="You need at least one book and one member before you can check anything out.">
                <x-button :href="$books->isEmpty() ? route('books.create') : route('members.create')">
                    {{ $books->isEmpty() ? 'Add a book' : 'Register a member' }}
                </x-button>
            </x-empty-state>
        </x-card>
    @else
        <x-card class="max-w-2xl">
            <form method="POST" action="{{ route('loans.store') }}">
                @csrf

                <div class="flex flex-col gap-5 px-5 py-5">
                    <x-field name="book_id" label="Book">
                        <x-select name="book_id" required autofocus>
                            <option value="">Select a book…</option>
                            @foreach ($books as $book)
                                @php($available = $book->availableCopies())
                                <option
                                    value="{{ $book->id }}"
                                    @selected(old('book_id', $selectedBookId) == $book->id)
                                    @disabled($available === 0)
                                >
                                    {{ $book->title }} — {{ $book->author->name }}
                                    ({{ $available === 0 ? 'all copies out' : $available.' available' }})
                                </option>
                            @endforeach
                        </x-select>
                    </x-field>

                    <x-field name="member_id" label="Member">
                        <x-select name="member_id" required>
                            <option value="">Select a member…</option>
                            @foreach ($members as $member)
                                @php($atLimit = $member->hasReachedLoanLimit())
                                <option
                                    value="{{ $member->id }}"
                                    @selected(old('member_id', $selectedMemberId) == $member->id)
                                    @disabled($atLimit)
                                >
                                    {{ $member->name }}
                                    ({{ $atLimit ? 'at loan limit' : $member->activeLoansCount().' on loan' }})
                                </option>
                            @endforeach
                        </x-select>
                    </x-field>

                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Due back {{ now()->addDays(config('library.loan_period_days'))->format('M j, Y') }}.
                        Overdue books accrue ${{ number_format(config('library.fine_per_day'), 2) }} per day.
                    </p>
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-gray-200 px-5 py-4 dark:border-gray-800">
                    <x-button variant="secondary" :href="route('loans.index')">Cancel</x-button>
                    <x-button>Check out</x-button>
                </div>
            </form>
        </x-card>
    @endif
</x-layouts.app>
