@blaze(fold: true)

@props([
    'key' => null,
    'as' => 'div',
    'empty' => null,
    'emptyColspan' => null,
])

@php
    $tag = preg_replace('/[^a-zA-Z0-9-]/', '', (string) ($as ?: 'div')) ?: 'div';
    $eachKey = $key ?? $attributes->get('vibe:show:each');
    $lowerTag = strtolower($tag);
    $isTbody = $lowerTag === 'tbody';
    $isList = in_array($lowerTag, ['ul', 'ol'], true);
@endphp

@pushOnce('body', 'vibe-show')
    @vite('resources/js/vibe/show.js')
@endPushOnce

<{{ $tag }}
    @if ($eachKey) vibe:show:each="{{ $eachKey }}" @endif
    {{ $attributes->except(['vibe:show:each'])->twMerge(['class' => 'vibe-show-each']) }}
>
    <template>
        {{ $slot }}
    </template>

    @if ($empty)
        @if ($isTbody)
            <tr vibe:show:empty class="vibe-show-empty hidden">
                <td @if($emptyColspan) colspan="{{ $emptyColspan }}" @endif class="py-4 text-center text-xs text-muted-foreground">
                    {{ $empty }}
                </td>
            </tr>
        @elseif ($isList)
            <li vibe:show:empty class="vibe-show-empty hidden py-4 text-center text-xs text-muted-foreground list-none">
                {{ $empty }}
            </li>
        @else
            <div vibe:show:empty class="vibe-show-empty hidden py-4 text-center text-xs text-muted-foreground">
                {{ $empty }}
            </div>
        @endif
    @endif
</{{ $tag }}>
