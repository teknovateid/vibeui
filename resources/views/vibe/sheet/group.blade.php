@blaze

@props([
    'id' => null,
    'closeMode' => 'one',        // 'one' | 'all'
    'escapeMode' => null,        // null (inherits closeMode) | 'one' | 'all'
    'stackedEffect' => true,     // subtle offset/scale for underlay sheets
    'singleBackdrop' => true,    // only bottom-most sheet paints dim/blur; upper layers use transparent click-capture
    'underlayClick' => 'dismiss', // 'dismiss' | 'focus'
    'offset' => 16,              // px offset per depth level
    'maxVisibleDepth' => 3,      // caps visual shift so deep stacks stay on screen
    'baseZIndex' => 60,          // matches existing .vibe-sheet-fixed z-60
    'zStep' => 10,
])

@php
    $groupId = $id ?? uniqid('sheet-group-');
    $normalizedCloseMode = in_array($closeMode, ['one', 'all'], true) ? $closeMode : 'one';
    $normalizedEscapeMode = in_array($escapeMode, ['one', 'all'], true) ? $escapeMode : $normalizedCloseMode;

    $groupConfigJson = \Illuminate\Support\Js::from([
        'id' => $groupId,
        'closeMode' => $normalizedCloseMode,
        'escapeMode' => $normalizedEscapeMode,
        'stackedEffect' => (bool) $stackedEffect,
        'singleBackdrop' => (bool) $singleBackdrop,
        'underlayClick' => in_array($underlayClick, ['dismiss', 'focus'], true) ? $underlayClick : 'dismiss',
        'offset' => (int) $offset,
        'maxVisibleDepth' => max(1, (int) $maxVisibleDepth),
        'baseZIndex' => (int) $baseZIndex,
        'zStep' => max(1, (int) $zStep),
    ])->toHtml();

    $groupXDataExpr = "typeof window.vibeSheetGroup === 'function' ? window.vibeSheetGroup({$groupConfigJson}) : { id: '{$groupId}', closeAll() { window.vibeSheetGroups?.closeAll?.('{$groupId}'); }, closeTop() { window.vibeSheetGroups?.closeTop?.('{$groupId}'); }, init() { var self = this; var attach = function() { if (self._vibeSheetGroupBound || typeof window.vibeSheetGroup !== 'function') return; self._vibeSheetGroupBound = true; var g = window.vibeSheetGroup({$groupConfigJson}); self.closeAll = g.closeAll; self.closeTop = g.closeTop; g.init.call(self); }; if (typeof window.vibeSheetGroup === 'function') { attach(); } else { window.addEventListener('vibe-sheet-ready', attach, { once: true }); } } }";
@endphp

@pushOnce('head', 'vibe-sheet-scripts')
    @vite(['resources/js/vibe/sheet.js'])
@endPushOnce

<div
    id="{{ $groupId }}"
    wire:ignore.self
    wire:key="{{ $groupId }}-group"
    x-data="{!! $groupXDataExpr !!}"
    @close-sheet-group.window="let d = $event.detail; let t = Array.isArray(d) ? d[0] : (typeof d === 'object' && d !== null ? (d.id ?? Object.values(d)[0]) : d); if (t === '{{ $groupId }}') { closeAll(); }"
    {{ $attributes->twMerge(['class' => 'vibe-sheet-group contents']) }}
>
    {{ $slot }}
</div>
