@props([
    'route',
    'position' => null
])

@php
    $isActive = str_contains(request()->route()->getName(), $route);
    $baseClasses = 'p-4 w-full flex justify-center items-center';
    $bgClass = $isActive ? 'bg-pink-300' : 'bg-orange-500';
    
    // Add rounded corners for inactive items next to active item
    $roundedClass = '';
    if (!$isActive && $position) {
        $activeRoute = request()->route()->getName();
        if ($position === 'left' && str_contains($activeRoute, 'contacts')) {
            $roundedClass = 'rounded-tr-lg'; // Top right corner rounded (faces contacts)
        } elseif ($position === 'right' && str_contains($activeRoute, 'contacts')) {
            $roundedClass = 'rounded-tl-lg'; // Top left corner rounded (faces contacts)
        } elseif ($position === 'center' && $activeRoute === 'settings') {
            $roundedClass = 'rounded-tr-lg'; // Top right corner rounded (faces settings)
        } elseif ($position === 'center' && $activeRoute === 'home') {
            $roundedClass = 'rounded-tl-lg'; // Top left corner rounded (faces home)
        } elseif ($position === 'left' && $activeRoute === 'home') {
            $roundedClass = 'rounded-tr-lg'; // Top right corner rounded (faces home)
        } elseif ($position === 'right' && $activeRoute === 'settings') {
            $roundedClass = 'rounded-tl-lg'; // Top left corner rounded (faces settings)
        }
    }
@endphp

<li class="w-full">
    <a href="{{ route($route) }}" class="{{ $bgClass }} {{ $roundedClass }} {{ $baseClasses }}">
        {{ $slot }}
    </a>
</li>