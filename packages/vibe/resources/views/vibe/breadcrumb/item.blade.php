@blaze(fold: true)

@aware([
    'separator' => 'chevron',
])

@props([
    'href' => null,
    'active' => false,
    'wrapperClass' => null,
    'separator' => null,
    'navigate' => null,
])

@php
    $linkClasses = 'vibe-breadcrumb-link relative inline-flex items-center gap-1.5 transition-colors hover:text-foreground hover:underline underline-offset-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:z-1 rounded ' . ($active ? 'text-foreground font-semibold is-active forced-colors:underline' : '');
    $spanClasses = 'vibe-breadcrumb-link inline-flex items-center gap-1.5 ' . ($active ? 'text-foreground font-semibold is-active forced-colors:underline' : 'text-muted-foreground');

    $isSeparatorSlot = isset($separator) && $separator instanceof \Illuminate\View\ComponentSlot && $separator->isNotEmpty();
    $separatorType = is_string($separator) ? trim($separator) : 'chevron';

    $target = $attributes->get('target');
    $hasExternalTarget = ! empty($target) && $target !== '_self';
    $isNavigateExplicitlyFalse = $navigate === false || $navigate === 'false' || $navigate === 0 || $navigate === '0';
    $isNavigateExplicitlyTrue = $navigate === true || $navigate === 'true' || $navigate === 1 || $navigate === '1';

    if ($isNavigateExplicitlyTrue) {
        $shouldNavigate = true;
    } elseif ($isNavigateExplicitlyFalse || $hasExternalTarget) {
        $shouldNavigate = false;
    } else {
        $shouldNavigate = true;
    }

    if (! $shouldNavigate) {
        $attributes = $attributes->except([
            'wire:navigate',
            'wire:navigate.hover',
            'wire:navigate.preserve-scroll',
            'wire:navigate.hover.preserve-scroll',
            'wire:navigate.preserve-scroll.hover',
        ]);
    }

    $hasCustomNavigateAttr = $attributes->has('wire:navigate')
        || $attributes->has('wire:navigate.hover')
        || $attributes->has('wire:navigate.preserve-scroll');
@endphp

<li @class(['vibe-breadcrumb-item inline-flex items-center gap-2 sm:gap-2.5 group shrink-0 whitespace-nowrap', $wrapperClass])>
    <span class="vibe-breadcrumb-separator text-muted-foreground/60 shrink-0 group-first:hidden flex items-center justify-center" aria-hidden="true">
        @if ($isSeparatorSlot)
            {{ $separator }}
        @elseif ($separatorType === 'slash' || $separatorType === '/')
            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="w-3.5 h-3.5 rtl:-scale-x-100"><path d="M16 4L8 20"/></svg>
        @elseif ($separatorType === 'arrow' || $separatorType === '->' || $separatorType === '-->')
            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 rtl:rotate-180"><path d="M4 12h16m0 0l-6-6m6 6l-6 6"/></svg>
        @elseif ($separatorType === 'dot' || $separatorType === 'bullet' || $separatorType === '•')
            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-1.5 h-1.5"><circle cx="12" cy="12" r="4"/></svg>
        @elseif (str_starts_with($separatorType, '<'))
            {!! $separator !!}
        @elseif ($separatorType === 'chevron' || $separatorType === '>')
            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 rtl:rotate-180"><path d="M9 5l7 7-7 7"/></svg>
        @else
            <span class="text-xs select-none leading-none">{{ $separator }}</span>
        @endif
    </span>

    @if($href)
        <a @if($shouldNavigate && ! $hasCustomNavigateAttr) wire:navigate @endif href="{{ $href }}" @if($active) aria-current="page" @endif {{ $attributes->twMerge(['class' => $linkClasses]) }}>
            {{ $slot }}
        </a>
    @else
        <span @if($active) aria-current="page" @endif {{ $attributes->twMerge(['class' => $spanClasses]) }}>
            {{ $slot }}
        </span>
    @endif
</li>
