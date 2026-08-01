<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? "$title · " : '' }}{{ config('app.name') }} Library</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-gray-50 font-sans text-gray-900 antialiased dark:bg-gray-950 dark:text-gray-100">
    <div class="min-h-full">
        <header class="border-b border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="mx-auto flex max-w-6xl flex-wrap items-center gap-x-6 gap-y-3 px-4 py-4 sm:px-6">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-lg font-semibold tracking-tight">
                    <span aria-hidden="true">📚</span>
                    <span>{{ config('app.name') }} Library</span>
                </a>

                <nav class="flex flex-wrap items-center gap-1 text-sm font-medium sm:ml-auto">
                    @foreach ([
                        ['Dashboard', 'dashboard', 'dashboard'],
                        ['Books', 'books.index', 'books.*'],
                        ['Authors', 'authors.index', 'authors.*'],
                        ['Members', 'members.index', 'members.*'],
                        ['Loans', 'loans.index', 'loans.*'],
                    ] as [$label, $route, $pattern])
                        @php($active = request()->routeIs($pattern))
                        <a
                            href="{{ route($route) }}"
                            @class([
                                'rounded-md px-3 py-2 transition',
                                'bg-gray-900 text-white dark:bg-white dark:text-gray-900' => $active,
                                'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-white' => ! $active,
                            ])
                            @if ($active) aria-current="page" @endif
                        >{{ $label }}</a>
                    @endforeach
                </nav>

                <a
                    href="{{ route('loans.create') }}"
                    class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                >Check out a book</a>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
            @if (session('status'))
                <div class="mb-6 rounded-md border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-800 dark:bg-emerald-950 dark:text-emerald-200" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-md border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-800 dark:bg-red-950 dark:text-red-200" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>
</html>
