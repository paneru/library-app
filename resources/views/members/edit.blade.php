<x-layouts.app title="Edit {{ $member->name }}">
    <x-page-header title="Edit member" :subtitle="$member->name" />

    <x-card class="max-w-3xl">
        <form method="POST" action="{{ route('members.update', $member) }}">
            @csrf
            @method('PUT')
            @include('members.form')
        </form>
    </x-card>
</x-layouts.app>
