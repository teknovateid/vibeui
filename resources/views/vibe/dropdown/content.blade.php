@blaze(fold: true)

@props([
    'align' => 'right',
    'width' => '48',
])

@php
    $alignmentClasses = match ($align) {
        'top', 'top-left', 'top-start' => 'bottom-full mb-2 left-0 origin-bottom-left',
        'top-right', 'top-end' => 'bottom-full mb-2 right-0 origin-bottom-right',
        'top-center' => 'bottom-full mb-2 left-1/2 -translate-x-1/2 origin-bottom',
        'left', 'start', 'bottom-left' => 'top-full mt-2 left-0 origin-top-left',
        'center', 'bottom-center' => 'top-full mt-2 left-1/2 -translate-x-1/2 origin-top',
        'bottom', 'bottom-right', 'right', 'end', 'default' => 'top-full mt-2 right-0 origin-top-right',
        default => 'top-full mt-2 right-0 origin-top-right',
    };

    $widthClasses = match ((string) $width) {
        '48', 'xs' => 'w-48',
        '56' => 'w-56',
        '64', 'sm' => 'w-64',
        '72' => 'w-72',
        '80', 'md' => 'w-80',
        '96', 'lg' => 'w-96',
        'xl' => 'w-[28rem]',
        '2xl' => 'w-[32rem]',
        'min' => 'min-w-min',
        'full' => 'w-full',
        default => str_starts_with((string) $width, 'w-') || str_starts_with((string) $width, 'max-w-') ? (string) $width : "w-{$width}",
    };
@endphp

<div x-show="open"
    x-transition:enter="transition ease-out duration-150"
    x-transition:enter-start="opacity-0 translate-y-2"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-100"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 translate-y-2"
    class="vibe-dropdown-popover absolute z-50 bg-transparent border-0 p-0 overflow-visible {{ $widthClasses }} {{ $alignmentClasses }}"
    style="display: none;"
>
    <div x-ref="menuContainer" :id="id + '-menu'" {{ $attributes->twMerge(['class' => 'vibe-dropdown-menu shadow-xl p-1.5 bg-popover border border-border text-popover-foreground flex flex-col gap-0.5 whitespace-normal normal-case tracking-normal']) }} role="menu" aria-orientation="vertical" tabindex="-1">
        {{ $slot }}
    </div>
</div>
