@blaze(fold: true)

@props([
    'key' => null,
    'as' => 'span',
    'html' => false,
    'attr' => null,
    'empty' => null,
    'format' => null,
    'locale' => null,
    'currency' => null,
])

@php
    $tag = preg_replace('/[^a-zA-Z0-9-]/', '', (string) ($as ?: 'span')) ?: 'span';
    $showKey = $key ?? $attributes->get('vibe:show');
@endphp

@pushOnce('body', 'vibe-show')
    @vite('resources/js/vibe/show.js')
@endPushOnce

<{{ $tag }}
    @if ($showKey) vibe:show="{{ $showKey }}" @endif
    @if ($html) vibe:show:html @endif
    @if ($attr) vibe:show:attr="{{ $attr }}" @endif
    @if ($empty !== null) vibe:show:empty="{{ $empty }}" @endif
    @if ($format) vibe:show:format="{{ $format }}" @endif
    @if ($locale) vibe:show:locale="{{ $locale }}" @endif
    @if ($currency) vibe:show:currency="{{ $currency }}" @endif
    {{ $attributes->except(['vibe:show', 'vibe:show:html', 'vibe:show:attr', 'vibe:show:empty', 'vibe:show:format', 'vibe:show:locale', 'vibe:show:currency'])->twMerge(['class' => 'vibe-show']) }}
>{{ $slot }}</{{ $tag }}>
