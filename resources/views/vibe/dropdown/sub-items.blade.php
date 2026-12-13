@blaze(fold: true)

@props([
    'contentClasses' => 'p-1 bg-popover text-popover-foreground border border-border',
    'align' => 'right',
    'width' => '48',
    'position' => 'absolute',
])

@php
    if ($position === 'absolute') {
        $positionClasses = match ($align) {
            'left' => 'absolute top-0 right-full mr-1 z-50',
            'right', 'default' => 'absolute top-0 left-full ml-1 z-50',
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
        $wrapperClasses = "$positionClasses $widthClasses rounded-md shadow-lg";
        $innerClasses = "flex flex-col gap-0.5 rounded-md shadow-sm $contentClasses";
    } else {
        $wrapperClasses = "relative w-full mt-1";
        $treeStyles = 
            "[&>*]:relative " .
            "[&>*:before]:content-[''] [&>*:before]:absolute [&>*:before]:top-0 [&>*:before]:-left-3 [&>*:before]:w-3 [&>*:before]:h-1/2 [&>*:before]:border-l [&>*:before]:border-b [&>*:before]:border-border [&>*:before]:rounded-bl-md " .
            "[&>*:first-child:before]:-top-1 [&>*:first-child:before]:h-[calc(50%+0.25rem)] " .
            "[&>*:not(:last-child):after]:content-[''] [&>*:not(:last-child):after]:absolute [&>*:not(:last-child):after]:top-0 [&>*:not(:last-child):after]:-left-3 [&>*:not(:last-child):after]:w-px [&>*:not(:last-child):after]:h-[calc(100%+0.25rem)] [&>*:not(:last-child):after]:bg-border";
        $innerClasses = "pl-3 ml-3 flex flex-col gap-1 $treeStyles";
    }
@endphp

<div x-show="subOpen"
    x-transition:enter="transition ease-out duration-150"
    x-transition:enter-start="opacity-0 translate-y-2"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-100"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 translate-y-2"
    style="display: none;"
    {{ $attributes->twMerge(['class' => "vibe-dropdown-sub-items {$wrapperClasses}"]) }}
>
    <div class="{{ $innerClasses }}" role="menu" aria-orientation="vertical">
        {{ $slot }}
    </div>
</div>
