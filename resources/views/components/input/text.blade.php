@props([
    'name',
    'placeholder',
    'label'
])

<div class="flex flex-col gap-2 w-full">
    <label for="{{ $name }}">{{ $label }}</label>
    <input class="border border-gray-300 rounded-md p-2 w-full" value="{{ old($name) }}" id="{{ $name }}" type="text" name="{{ $name }}" placeholder="{{ $placeholder }}">
</div>