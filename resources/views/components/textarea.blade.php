@props(['name', 'rows' => 4])

<textarea
    name="{{ $name }}"
    id="{{ $name }}"
    rows="{{ $rows }}"
    {{ $attributes->class([
        'w-full rounded-md border bg-white px-3 py-2 text-sm shadow-sm transition placeholder:text-gray-400 focus:ring-2 focus:outline-none dark:bg-gray-950',
        'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/30 dark:border-gray-700' => ! $errors->has($name),
        'border-red-500 focus:border-red-500 focus:ring-red-500/30' => $errors->has($name),
    ]) }}
>{{ $slot }}</textarea>
