@blaze(fold: true)

@props([
    'orientation' => 'horizontal', // horizontal, vertical
    'attached' => false,
    'variant' => 'default', // default, outline, ghost, transparent, surface, attached
    'size' => null, // xs, sm, md, lg, xl
    'segmented' => false,
])

@php
    $isAttached = $attached || in_array($variant, ['attached']);
    $isSegmented = (bool) $segmented;
    $orientationClass = $orientation === 'vertical' ? 'vibe-button-group-vertical' : 'vibe-button-group-horizontal';
    $variantHook = match ($variant) {
        'ghost', 'transparent' => 'vibe-button-group-ghost',
        'outline' => 'vibe-button-group-outline',
        'surface' => 'vibe-button-group-surface',
        'plain', 'unstyled' => 'vibe-button-group-plain',
        default => $isAttached ? 'vibe-button-group-attached' : 'vibe-button-group-default',
    };
    $attachedClass = $isAttached && $variantHook !== 'vibe-button-group-attached' ? 'vibe-button-group-attached' : '';
    $sizeClass = !$isAttached && in_array($size, ['md', 'lg', 'xl'], true) ? "vibe-button-group-{$size}" : '';
    $segmentedClass = $isSegmented ? 'vibe-button-group-segmented' : '';

    $baseClasses = trim("vibe-button-group {$orientationClass} {$variantHook} {$attachedClass} {$sizeClass} {$segmentedClass} inline-flex items-center select-none");

    $layoutClasses = match ($orientation) {
        'vertical' => $isAttached ? 'flex-col -space-y-px' : 'flex-col',
        default => $isAttached ? 'flex-row -space-x-px' : 'flex-row items-center',
    };

    $spacingClasses = $isAttached ? '' : match ($size) {
        'md' => 'p-1 gap-1',
        'lg' => 'p-1.5 gap-1.5',
        'xl' => 'p-2 gap-2',
        default => 'p-0.5 gap-0.5',
    };

    $variantClasses = match ($variant) {
        'ghost', 'transparent' => 'bg-transparent border-transparent shadow-none',
        'outline' => 'bg-background border border-input shadow-2xs',
        'surface' => 'bg-card border border-border/80 shadow-2xs',
        'attached', 'plain', 'unstyled' => 'bg-transparent border-transparent shadow-none',
        default => $isAttached ? 'bg-transparent border-transparent shadow-none' : 'bg-card border border-border shadow-2xs',
    };

    $cornerClasses = '';
    if ($isAttached) {
        $cornerClasses = match ($orientation) {
            'vertical' => '[&>*:not(:first-child):not(:last-child)]:rounded-none! [&>*:first-child:not(:only-child)]:rounded-b-none! [&>*:last-child:not(:only-child)]:rounded-t-none!',
            default => '[&>*:not(:first-child):not(:last-child)]:rounded-none! [&>*:first-child:not(:only-child)]:rounded-e-none! [&>*:last-child:not(:only-child)]:rounded-s-none!',
        };
    }

    $isPill = (bool) preg_match('/(?:^|\s)(?:[a-z0-9-]+:)*rounded-full(?=\s|$)/', (string) $attributes->get('class', ''));
    $pillClasses = ! $isPill ? '' : match ($orientation) {
        'vertical' => $isAttached
            ? '[&.rounded-full>*:first-child:not(:only-child)]:rounded-t-full! [&.rounded-full>*:last-child:not(:only-child)]:rounded-b-full! [&.rounded-full>*:not(:first-child):not(:last-child)]:rounded-none!'
            : '[&.rounded-full]:rounded-full [&.rounded-full>*]:rounded-full!',
        default => $isAttached
            ? '[&.rounded-full>*:first-child:not(:only-child)]:rounded-s-full! [&.rounded-full>*:last-child:not(:only-child)]:rounded-e-full! [&.rounded-full>*:not(:first-child):not(:last-child)]:rounded-none!'
            : '[&.rounded-full]:rounded-full [&.rounded-full>*]:rounded-full!',
    };

    $stackClasses = $isAttached ? '[&>*]:relative [&>*:hover]:z-10 [&>*:focus-visible]:z-20 [&>*:active]:z-20 [&>*[aria-current=page]]:z-10 [&>*.is-active]:z-10' : '';

    $compiledClasses = trim("{$baseClasses} {$layoutClasses} {$spacingClasses} {$variantClasses} {$cornerClasses} {$pillClasses} {$stackClasses}");
@endphp

<div role="group" {{ $attributes->twMerge(['class' => $compiledClasses]) }}>{{ $slot }}</div>

