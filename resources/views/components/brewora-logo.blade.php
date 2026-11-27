@props([
    'size' => 'md',
    'showTagline' => true,
    'inverted' => false,
])

@php
    $iconSizes = [
        'sm' => 'h-8 w-8',
        'md' => 'h-10 w-10',
        'lg' => 'h-12 w-12',
    ];
    $iconClass = $iconSizes[$size] ?? $iconSizes['md'];
    $titleColor = $inverted ? 'text-white' : 'text-espresso-900';
    $taglineColor = $inverted ? 'text-sage-100/90' : 'text-espresso-500';
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
    <div class="{{ $iconClass }} flex shrink-0 items-center justify-center rounded-xl bg-sage-500 shadow-sm ring-1 ring-sage-600/20">
        <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-7 w-7">
            <!-- Steam curves -->
            <path d="M17 13C17 10.5 19.5 9.5 19.5 7" stroke="#F8F4EC" stroke-width="2.2" stroke-linecap="round" />
            <path d="M24 12C24 9.5 26.5 8.5 26.5 6" stroke="#FAE2D9" stroke-width="2.2" stroke-linecap="round" />
            <path d="M31 13C31 10.5 33.5 9.5 33.5 7" stroke="#F8F4EC" stroke-width="2.2" stroke-linecap="round" />
            <!-- Coffee cup -->
            <path d="M12 18H34V27C34 33.0751 29.0751 38 23 38C16.9249 38 12 33.0751 12 27V18Z" fill="#F8F4EC" />
            <!-- Cup handle -->
            <path d="M34 21H37C39.2091 21 41 22.7909 41 25C41 27.2091 39.2091 29 37 29H34" stroke="#F8F4EC" stroke-width="2.5" stroke-linecap="round" />
            <!-- Coffee bean emblem inside cup -->
            <ellipse cx="23" cy="27.5" rx="4.5" ry="6" transform="rotate(-18 23 27.5)" fill="#C86D51" />
            <path d="M21.5 22.8C23.5 25.5 22.5 29.5 24.5 32.2" stroke="#F8F4EC" stroke-width="1.6" stroke-linecap="round" />
            <!-- Saucer -->
            <path d="M10 41H36" stroke="#FAE2D9" stroke-width="2.4" stroke-linecap="round" />
        </svg>
    </div>
    <div class="leading-tight">
        <div class="font-display text-xl font-bold tracking-tight {{ $titleColor }}">BREWORA</div>
        @if ($showTagline)
            <div class="text-[11px] font-medium tracking-wide {{ $taglineColor }}">Crafted Coffee, Thoughtful Moments.</div>
        @endif
    </div>
</div>
