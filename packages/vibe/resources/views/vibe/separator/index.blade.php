@blaze(fold: true)

@props([
    'text' => null,
    'orientation' => 'horizontal', // horizontal, vertical
    'decorative' => false,
])

@php
    $hasTextProp = $text !== null && trim((string) $text) !== '';
    $hasText = $hasTextProp || ($slot->isNotEmpty() && trim((string) $slot) !== '');
    $roleAttr = $decorative ? 'none' : 'separator';
@endphp

@if ($orientation === 'vertical')
    <div
        role="{{ $roleAttr }}"
        @if (! $decorative) aria-orientation="vertical" @endif
        {{ $attributes->twMerge(['class' => 'vibe-separator vibe-separator-vertical inline-block self-stretch w-px bg-border my-1 shrink-0']) }}
    ></div>
@elseif ($hasText)
    <div
        @if ($decorative) role="none" @endif
        {{ $attributes->twMerge(['class' => 'vibe-separator vibe-separator-horizontal relative flex items-center w-full my-4 text-xs select-none']) }}
    >
        <div class="grow border-t border-border" aria-hidden="true"></div>
        <span class="shrink-0 px-3 text-muted-foreground font-medium uppercase tracking-wider text-[11px]">
            {{ $hasTextProp ? $text : $slot }}
        </span>
        <div class="grow border-t border-border" aria-hidden="true"></div>
    </div>
@else
    <div
        role="{{ $roleAttr }}"
        @if (! $decorative) aria-orientation="horizontal" @endif
        {{ $attributes->twMerge(['class' => 'vibe-separator vibe-separator-horizontal w-full border-t border-border my-4 shrink-0']) }}
    ></div>
@endif
