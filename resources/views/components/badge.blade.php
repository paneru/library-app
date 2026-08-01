@props(['variant' => 'neutral'])

@php
    $variants = [
        'success' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300',
        'warning' => 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300',
        'danger' => 'bg-red-100 text-red-800 dark:bg-red-950 dark:text-red-300',
        'info' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-950 dark:text-indigo-300',
        'neutral' => 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
    ];
@endphp

<span {{ $attributes->class(['inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium whitespace-nowrap', $variants[$variant] ?? $variants['neutral']]) }}>
    {{ $slot }}
</span>
