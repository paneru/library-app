@props(['loan'])

@if (! $loan->is_active)
    <x-badge variant="neutral">Returned {{ $loan->returned_at->format('M j, Y') }}</x-badge>
@elseif ($loan->is_overdue)
    <x-badge variant="danger">{{ $loan->days_overdue }} {{ str('day')->plural($loan->days_overdue) }} overdue</x-badge>
@else
    <x-badge variant="info">Due {{ $loan->due_at->format('M j, Y') }}</x-badge>
@endif
