@blaze

@aware([
    'dragHandle' => null,
    'dragIndicator' => null,
    'handle' => null,
])

@props([
    'id' => null,
    'key' => null,
    'title' => null,
    'titleTag' => 'h3',
    'description' => null,
    'colSpan' => 4,
    'rowSpan' => 1,
    'minColSpan' => 2,
    'maxColSpan' => 12,
    'resizable' => true,
    'reorderable' => true,
    'variant' => 'default', // default, outline, flat, elevated
    'padding' => 'default', // none, sm, default, lg
    'dragHandle' => null,
    'dragIndicator' => null,
    'handle' => null,
])

@php
    $cardId = $id ?? $key ?? 'card-' . Str::random(6);
    $validTitleTags = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'p', 'span'];
    $tag = in_array($titleTag, $validTitleTags, true) ? $titleTag : 'h3';

    // Lock type: none | reorder | resize | both
    $lockType = 'none';
    if (!$reorderable && !$resizable) $lockType = 'both';
    elseif (!$reorderable) $lockType = 'reorder';
    elseif (!$resizable) $lockType = 'resize';

    // Resolve drag handle mode: per-card prop overrides parent @aware value, default is 'hover'
    $cardHandleProp = $dragHandle ?? $dragIndicator ?? $handle ?? $attributes->get('drag-handle') ?? $attributes->get('drag-indicator') ?? $attributes->get('handle');
    if ($cardHandleProp === false || $cardHandleProp === 'false' || $cardHandleProp === 'hidden' || $cardHandleProp === 'none' || $cardHandleProp === 'hide') {
        $dragHandleMode = 'hidden';
    } elseif ($cardHandleProp === true || $cardHandleProp === 'true' || $cardHandleProp === 'visible' || $cardHandleProp === 'show' || $cardHandleProp === 'always' || $cardHandleProp === '') {
        $dragHandleMode = 'visible';
    } else {
        $dragHandleMode = 'hover';
    }

    $lockTooltip = match ($lockType) {
        'reorder' => __('vibe/grid.lock_reorder'),
        'resize'  => __('vibe/grid.lock_resize'),
        'both'    => __('vibe/grid.lock_both'),
        default   => '',
    };

    $variantClasses = match ($variant) {
        'outline' => 'bg-transparent border border-border shadow-none',
        'flat', 'muted' => 'bg-muted/50 border-transparent shadow-none',
        'elevated' => 'bg-card border border-border/80 shadow-md',
        default => 'bg-card border border-border shadow-2xs',
    };

    $bodyPadding = match ($padding) {
        'none', '0' => 'p-0',
        'sm' => 'p-3 sm:p-4',
        'lg' => 'p-6 sm:p-8',
        default => 'p-4 sm:p-5',
    };

    $headerPadding = match ($padding) {
        'none', '0' => 'px-0 pt-0 pb-2',
        'sm' => 'px-3 sm:px-4 pt-3 sm:pt-4 pb-2',
        'lg' => 'px-6 sm:px-8 pt-6 sm:pt-8 pb-3',
        default => 'px-4 sm:px-5 pt-4 sm:pt-5 pb-2.5',
    };

    $footerPadding = match ($padding) {
        'none', '0' => 'px-0 pb-0 pt-2',
        'sm' => 'px-3 sm:px-4 pb-3 sm:pb-4 pt-2',
        'lg' => 'px-6 sm:px-8 pb-6 sm:pb-8 pt-3',
        default => 'px-4 sm:px-5 pb-4 sm:pb-5 pt-2.5',
    };
@endphp

<div
    vibe:grid:item="{{ $cardId }}"
    vibe:grid:col-span="{{ $colSpan }}"
    vibe:grid:row-span="{{ $rowSpan }}"
    vibe:grid:min-col-span="{{ $minColSpan }}"
    vibe:grid:max-col-span="{{ $maxColSpan }}"
    vibe:grid:reorderable="{{ $reorderable ? 'true' : 'false' }}"
    vibe:grid:resizable="{{ $resizable ? 'true' : 'false' }}"
    :class="{
        'opacity-25 scale-[0.97] saturate-0': draggingId === '{{ $cardId }}',
        'opacity-55 scale-[0.99]': draggingId && draggingId !== '{{ $cardId }}' && dragOverId !== '{{ $cardId }}',
        'scale-[1.015] shadow-lg ring-1 ring-primary/50 border-primary/30': dragOverId === '{{ $cardId }}' && draggingId !== '{{ $cardId }}',
        'ring-2 ring-primary shadow-lg': resizing && resizing.id === '{{ $cardId }}',
        'transition-all duration-200 ease-out': !resizing
    }"
    :style="{ order: order.indexOf('{{ $cardId }}') !== -1 ? order.indexOf('{{ $cardId }}') + 1 : 1 }"
    @if ($reorderable)
        @dragover.prevent="onDragOver('{{ $cardId }}', $event)"
        @dragenter.prevent="onDragOver('{{ $cardId }}', $event)"
        @dragleave="onDragLeave('{{ $cardId }}', $event)"
        @drop.prevent="onDrop('{{ $cardId }}', $event)"
    @endif
    {{ $attributes->twMerge(['class' => "vibe-grid-card vibe-grid-item vibe-grid-col-span-{$colSpan} group relative flex flex-col min-w-0 text-card-foreground {$variantClasses} overflow-hidden min-h-[120px] select-text"]) }}
    style="--vibe-col-span: {{ $colSpan }}; --vibe-row-span: {{ $rowSpan }}; grid-column: span var(--vibe-col-span, {{ $colSpan }}); grid-row: span var(--vibe-row-span, {{ $rowSpan }});"
>
    {{-- Live Resize Floating Pill Indicator --}}
    <div
        aria-hidden="true"
        x-show="resizing && resizing.id === '{{ $cardId }}'"
        x-cloak
        class="vibe-grid-card-badge absolute top-2.5 right-2.5 px-2.5 py-1 rounded-md bg-primary text-primary-foreground text-xs font-mono font-bold shadow-lg pointer-events-none z-30 flex items-center gap-1.5 animate-in fade-in zoom-in-95 duration-100"
    >
        <svg aria-hidden="true" class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 10l7-7m0 0h-5m5 0v5M10 14l-7 7m0 0h5m-5 0v-5"/></svg>
        <span x-text="(previewCols || (spans['{{ $cardId }}'] ? spans['{{ $cardId }}'].col : '{{ $colSpan }}')) + ' / ' + cols + @js(__('vibe/grid.cols_suffix'))"></span>
    </div>

    {{-- Swap Target Overlay Indicator (hanya untuk kartu yang reorderable) --}}
    @if ($reorderable)
        <div
            aria-hidden="true"
            x-show="dragOverId === '{{ $cardId }}' && draggingId !== '{{ $cardId }}'"
            x-cloak
            class="absolute inset-0 rounded-[inherit] pointer-events-none z-20 overflow-hidden"
        >
            {{-- Subtle frosted background --}}
            <div class="absolute inset-0 bg-primary/6 backdrop-blur-[2px] rounded-[inherit]"></div>

            {{-- Thin border --}}
            <div class="absolute inset-0 rounded-[inherit]" style="box-shadow: inset 0 0 0 1.5px oklch(var(--color-primary) / 0.4);"></div>

            {{-- Center content --}}
            <div class="absolute inset-0 flex flex-col items-center justify-center gap-2.5">
                {{-- Swap icon — small & soft --}}
                <div class="size-8 rounded-full bg-primary/10 border border-primary/20 flex items-center justify-center">
                    <svg aria-hidden="true" class="size-4 text-primary/80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 7H4m0 0l4-4M4 7l4 4M4 17h16m0 0l-4-4m4 4l-4 4"/>
                    </svg>
                </div>

                {{-- Label --}}
                <div class="flex flex-col items-center gap-0.5">
                    <span class="text-xs font-semibold text-primary/90 tracking-tight">{{ __('vibe/grid.swap_position') }}</span>
                    <span class="text-[10px] text-primary/55 font-normal">{{ __('vibe/grid.drop_to_swap') }}</span>
                </div>
            </div>
        </div>
    @endif

    {{-- Dragging Source Badge --}}
    @if ($reorderable)
        <div
            aria-hidden="true"
            x-show="draggingId === '{{ $cardId }}'"
            x-cloak
            class="absolute inset-0 rounded-[inherit] pointer-events-none z-20 flex items-center justify-center"
        >
            <div class="px-2.5 py-1 rounded-full bg-muted/80 text-muted-foreground text-[10px] font-medium flex items-center gap-1.5 backdrop-blur-sm border border-border/50">
                <svg aria-hidden="true" class="size-3 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 9l-3 3 3 3M19 9l3 3-3 3M2 12h20"/>
                </svg>
                <span>{{ __('vibe/grid.moved') }}</span>
            </div>
        </div>
    @endif

    {{-- Card Header --}}
    @if (isset($header))
        <div
            @if ($reorderable)
                draggable="true"
                @dragstart="startDrag('{{ $cardId }}', $event)"
                @dragend="endDrag()"
                title="{{ __('vibe/grid.drag_header') }}"
            @endif
            class="group/header flex items-center justify-between border-b border-border/60 {{ $headerPadding }} {{ $reorderable ? 'cursor-grab active:cursor-grabbing select-none hover:bg-muted/30 transition-colors touch-none' : '' }}"
        >
            {{ $header }}
        </div>
    @elseif ($title || $description || isset($actions) || $reorderable !== null)
        <div
            @if ($reorderable)
                draggable="true"
                @dragstart="startDrag('{{ $cardId }}', $event)"
                @dragend="endDrag()"
                title="{{ __('vibe/grid.drag_header') }}"
            @endif
            class="group/header flex items-center justify-between gap-2 border-b border-border/50 {{ $headerPadding }} {{ $reorderable ? 'cursor-grab active:cursor-grabbing select-none hover:bg-muted/30 transition-colors touch-none' : '' }}"
        >
            {{-- Title & Description (Flush Left) --}}
            <div class="min-w-0 flex-1 pointer-events-none">
                @if ($title)
                    <{{ $tag }} vibe:toc:ignore class="toc-ignore text-sm font-semibold text-foreground tracking-tight truncate">{{ $title }}</{{ $tag }}>
                @endif
                @if ($description)
                    <p class="text-xs text-muted-foreground truncate">{{ $description }}</p>
                @endif
            </div>

            {{-- Actions & Header Controls (Right side) --}}
            @if (isset($actions) || $lockType !== 'none' || ($reorderable && $dragHandleMode !== 'hidden'))
                <div class="flex items-center gap-1 shrink-0 {{ ! isset($actions) && $dragHandleMode !== 'visible' ? 'flex md:hidden md:group-hover/header:flex' : '' }}">
                    @if (isset($actions))
                        <div class="flex items-center gap-1 shrink-0 pointer-events-auto" @mousedown.stop @dragstart.stop.prevent>
                            {{ $actions }}
                        </div>
                    @endif

                    {{-- Lock icon — visible on header hover only --}}
                    @if ($lockType !== 'none')
                        <div
                            aria-hidden="true"
                            title="{{ $lockTooltip }}"
                            class="vibe-grid-card-lock hidden group-hover/header:flex size-7 rounded-md text-muted-foreground/50 hover:text-muted-foreground items-center justify-center shrink-0 transition-all duration-150 pointer-events-none"
                        >
                            @if ($lockType === 'reorder')
                                {{-- Position locked, can still resize: padlock with dot inside --}}
                                <svg aria-hidden="true" class="size-3.5 pointer-events-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <rect width="18" height="12" x="3" y="10" rx="3"/>
                                    <path d="M7 10V7a5 5 0 0 1 10 0v3"/>
                                    <circle cx="12" cy="16" r="1" fill="currentColor"/>
                                </svg>
                            @elseif ($lockType === 'resize')
                                {{-- Size locked, can still move: lock with horizontal bar --}}
                                <svg aria-hidden="true" class="size-3.5 pointer-events-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <rect width="18" height="12" x="3" y="10" rx="3"/>
                                    <path d="M7 10V7a5 5 0 0 1 10 0v3"/>
                                    <path d="M10 16h4"/>
                                </svg>
                            @else
                                {{-- Fully locked: solid padlock --}}
                                <svg aria-hidden="true" class="size-3.5 pointer-events-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <rect width="18" height="12" x="3" y="10" rx="3"/>
                                    <path d="M7 10V7a5 5 0 0 1 10 0v3"/>
                                </svg>
                            @endif
                        </div>
                    @endif

                    {{-- Drag Handle Grip --}}
                    @if ($reorderable && $dragHandleMode !== 'hidden')
                        @php
                            $gripClass = match ($dragHandleMode) {
                                'visible' => 'flex',
                                default => 'flex md:hidden md:group-hover/header:flex',
                            };
                        @endphp
                        <div
                            vibe:drag-handle
                            aria-hidden="true"
                            title="{{ __('vibe/grid.drag_header') }}"
                            class="vibe-drag-handle {{ $gripClass }} size-7 rounded-md text-muted-foreground/60 hover:text-foreground hover:bg-muted/50 items-center justify-center shrink-0 transition-all duration-150 pointer-events-none"
                        >
                            <svg aria-hidden="true" class="size-4 pointer-events-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <circle cx="9" cy="6" r="1.2" fill="currentColor"/>
                                <circle cx="9" cy="12" r="1.2" fill="currentColor"/>
                                <circle cx="9" cy="18" r="1.2" fill="currentColor"/>
                                <circle cx="15" cy="6" r="1.2" fill="currentColor"/>
                                <circle cx="15" cy="12" r="1.2" fill="currentColor"/>
                                <circle cx="15" cy="18" r="1.2" fill="currentColor"/>
                            </svg>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    @endif

    {{-- Card Body --}}
    <div class="flex-1 {{ $bodyPadding }}">
        {{ $slot }}
    </div>

    {{-- Card Footer --}}
    @if (isset($footer))
        <div class="border-t border-border/50 {{ $footerPadding }} bg-muted/20">
            {{ $footer }}
        </div>
    @endif

    {{-- Resize Grabber Handle — icon visible on hover only on desktop --}}
    @if ($resizable)
        <div
            vibe:grid:resize-handle
            aria-hidden="true"
            @mousedown.stop.prevent="startResize('{{ $cardId }}', $event, $el.closest('.vibe-grid-item, [vibe\\:grid\\:item]'))"
            @touchstart.stop.prevent="startResize('{{ $cardId }}', $event, $el.closest('.vibe-grid-item, [vibe\\:grid\\:item]'))"
            title="{{ __('vibe/grid.resize_corner') }}"
            class="vibe-grid-resize-handle hidden lg:flex absolute bottom-0 right-0 size-10 cursor-se-resize items-end justify-end p-2.5 text-muted-foreground/0 group-hover:text-muted-foreground/35 hover:text-primary! hover:bg-primary/10 rounded-tl-xl transition-all select-none z-20 group/resize touch-none"
        >
            <svg aria-hidden="true" class="size-3.5 pointer-events-none group-hover/resize:scale-110 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15l-6 6M21 9l-12 12"/>
            </svg>
        </div>
    @endif
</div>
