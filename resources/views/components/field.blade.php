@props(['name', 'label', 'hint' => null])

<div {{ $attributes->class('flex flex-col gap-1.5') }}>
    <label for="{{ $name }}" class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $label }}</label>

    {{ $slot }}

    @if ($hint && ! $errors->has($name))
        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $hint }}</p>
    @endif

    @error($name)
        <p class="text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>
