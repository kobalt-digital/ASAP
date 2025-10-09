@props([
    'title'
])

<header class="p-4 flex justify-between items-center">
    <h1 class="text-4xl font-caveat text-orange-500">{{ $title }}</h1>
    <img src="{{ asset('logo.png') }}" alt="Logo">
</header>