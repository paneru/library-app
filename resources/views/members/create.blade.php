<x-layouts.app title="Register a member">
    <x-page-header title="Register a member" subtitle="Members can borrow up to {{ config('library.max_active_loans_per_member') }} books at a time." />

    <x-card class="max-w-3xl">
        <form method="POST" action="{{ route('members.store') }}">
            @csrf
            @include('members.form', ['member' => null])
        </form>
    </x-card>
</x-layouts.app>
