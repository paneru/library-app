@props(['message'])

<div {{ $attributes->class('px-5 py-12 text-center') }}>
    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $message }}</p>

    @if (trim($slot) !== '')
        <div class="mt-4 flex justify-center">{{ $slot }}</div>
    @endif
</div>
