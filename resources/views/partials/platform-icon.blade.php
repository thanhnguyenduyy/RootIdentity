{{-- Platform Icon Partial --}}
@php
    $platformIcons = [
        'Facebook' => ['icon' => 'fa-brands fa-facebook', 'color' => 'text-blue-600'],
        'TikTok' => ['icon' => 'fa-brands fa-tiktok', 'color' => 'text-slate-900 dark:text-white'],
        'Instagram' => ['icon' => 'fa-brands fa-instagram', 'color' => 'text-pink-600'],
        'Twitter' => ['icon' => 'fa-brands fa-x-twitter', 'color' => 'text-slate-900 dark:text-white'],
        'LinkedIn' => ['icon' => 'fa-brands fa-linkedin', 'color' => 'text-blue-700'],
        'YouTube' => ['icon' => 'fa-brands fa-youtube', 'color' => 'text-red-600'],
        'Snapchat' => ['icon' => 'fa-brands fa-snapchat', 'color' => 'text-yellow-500'],
        'Discord' => ['icon' => 'fa-brands fa-discord', 'color' => 'text-indigo-500'],
        'Telegram' => ['icon' => 'fa-brands fa-telegram', 'color' => 'text-sky-500'],
        'WhatsApp' => ['icon' => 'fa-brands fa-whatsapp', 'color' => 'text-emerald-500'],
        'Github' => ['icon' => 'fa-brands fa-github', 'color' => 'text-slate-900 dark:text-white'],
        'AWS' => ['icon' => 'fa-brands fa-aws', 'color' => 'text-orange-500'],
        'Google Cloud' => ['icon' => 'fa-brands fa-google', 'color' => 'text-blue-500'],
        'Slack' => ['icon' => 'fa-brands fa-slack', 'color' => 'text-purple-600'],
        'Binance' => ['icon' => 'fa-solid fa-coins', 'color' => 'text-yellow-500'],
    ];
    $iconInfo = $platformIcons[$platform] ?? ['icon' => 'fa-solid fa-globe', 'color' => 'text-slate-400'];
    $sizeClass = $size ?? 'text-sm';
@endphp
<i class="{{ $iconInfo['icon'] }} {{ $iconInfo['color'] }} {{ $sizeClass }}"></i>
