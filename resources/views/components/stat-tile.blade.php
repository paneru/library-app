@props(['label', 'value', 'href' => null, 'emphasis' => false])

@php
    $classes = [
        'block rounded-lg border bg-white px-5 py-4 shadow-sm dark:bg-gray-900',
        'border-gray-200 dark:border-gray-800' => ! $emphasis,
        'border-red-300 dark:border-red-800' => $emphasis,
        'transition hover:border-gray-300 hover:shadow dark:hover:border-gray-700' => (bool) $href,
    ];

    $valueClasses = [
        'mt-1 text-3xl font-semibold tabular-nums',
        'text-red-600 dark:text-red-400' => $emphasis,
    ];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>
        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $label }}</p>
        <p @class($valueClasses)>{{ $value }}</p>
    </a>
@else
    <div {{ $attributes->class($classes) }}>
        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $label }}</p>
        <p @class($valueClasses)>{{ $value }}</p>
    </div>
@endif
