@blaze

@props([
    'variant' => 'ghost',
    'size' => 'md',
    'url' => null,
    'target' => null,
    'method' => 'GET',
    'headers' => [],
    'params' => [],
    'body' => null,
    'credentials' => null,
    'beforeRequest' => null,
    'request' => [],
    'title' => null,
])

@php
    $title = $title ?? __('vibe/button.show_title');
    $hasSlotContent = $slot->isNotEmpty() && trim((string) $slot) !== '';
    $resolvedSize = (! $hasSlotContent && in_array($size, ['xs', 'sm', 'md', 'lg', 'xl'], true))
        ? "icon-{$size}"
        : $size;
    $iconSizeClass = match ($resolvedSize) {
        'icon-xs', 'icon-sm' => 'size-3.5',
        'icon-lg', 'icon-xl', 'icon-2xl', '10', 'icon-10', '12', 'icon-12' => 'size-5',
        default => 'size-4',
    };
    $buttonAttributes = $attributes->whereDoesntStartWith(['wire:click', 'x-on:click', '@click']);
    $encodeAttr = static function ($val): ?string {
        if ($val instanceof \Illuminate\Contracts\Support\Arrayable) {
            $val = $val->toArray();
        }
        if (empty($val)) {
            return null;
        }
        return is_string($val) ? $val : json_encode($val);
    };

    $mergedData = [
        'class' => 'vibe-button-show',
        'title' => $title,
        'vibe:url' => $url,
        'vibe:target' => $target,
        'vibe:method' => $method,
        'x-on:click.stop' => 'vibeFetchAndShow($el)',
    ];
    if (! $hasSlotContent && ! $attributes->has('aria-label')) {
        $mergedData['aria-label'] = $title;
    }
    foreach ([
        'vibe:headers' => $encodeAttr($headers),
        'vibe:params' => $encodeAttr($params),
        'vibe:body' => $encodeAttr($body),
        'vibe:credentials' => $credentials ? (string) $credentials : null,
        'vibe:before-request' => $beforeRequest ? (string) $beforeRequest : null,
        'vibe:request' => $encodeAttr($request),
    ] as $attrKey => $attrVal) {
        if ($attrVal !== null) {
            $mergedData[$attrKey] = $attrVal;
        }
    }

    $mergedAttributes = $buttonAttributes->merge($mergedData);
@endphp

@pushOnce('body', 'vibe-show')
    @vite('resources/js/vibe/show.js')
@endPushOnce

<vibe:button :variant="$variant" :size="$resolvedSize" :attributes="$mergedAttributes">
    @if ($hasSlotContent)
        {{ $slot }}
    @else
        <svg class="{{ $iconSizeClass }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3.275 15.296C2.425 14.192 2 13.639 2 12c0-1.639.425-2.192 1.275-3.296C4.972 6.5 7.818 4 12 4s7.028 2.5 8.725 4.704C21.575 9.808 22 10.36 22 12c0 1.639-.425 2.192-1.275 3.296C19.028 17.5 16.182 20 12 20s-7.028-2.5-8.725-4.704Z" />
            <path d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
        </svg>
    @endif
</vibe:button>
