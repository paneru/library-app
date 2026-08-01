@props(['book'])

@php
    $available = $book->availableCopies();
@endphp

@if ($available === 0)
    <x-badge variant="warning">All {{ $book->total_copies }} on loan</x-badge>
@else
    <x-badge variant="success">{{ $available }} of {{ $book->total_copies }} available</x-badge>
@endif
