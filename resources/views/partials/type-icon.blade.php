{{-- Type Icon Partial --}}
@php
    $typeIcons = [
        'gmail' => ['icon' => 'fa-solid fa-envelope', 'color' => 'text-rose-500'],
        'phone' => ['icon' => 'fa-solid fa-mobile-screen', 'color' => 'text-emerald-500'],
        'apple' => ['icon' => 'fa-brands fa-apple', 'color' => 'text-slate-800 dark:text-slate-200'],
        'other' => ['icon' => 'fa-solid fa-user-shield', 'color' => 'text-blue-500'],
    ];
    $iconInfo = $typeIcons[$type] ?? $typeIcons['other'];
    $sizeClass = $size ?? 'text-base';
@endphp
<i class="{{ $iconInfo['icon'] }} {{ $iconInfo['color'] }} {{ $sizeClass }}"></i>
