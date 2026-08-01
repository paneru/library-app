@props(['title' => null, 'actions' => null])

<section {{ $attributes->class('overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900') }}>
    @if ($title || $actions)
        <header class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-5 py-4 dark:border-gray-800">
            @if ($title)
                <h2 class="text-base font-semibold">{{ $title }}</h2>
            @endif

            @if ($actions)
                <div class="flex items-center gap-2">{{ $actions }}</div>
            @endif
        </header>
    @endif

    {{ $slot }}
</section>
