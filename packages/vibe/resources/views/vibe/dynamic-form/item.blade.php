@blaze

@aware([
    'dragHandle' => null,
    'dragIndicator' => null,
    'handle' => null,
])

@props([
    'index' => 0,
    'title' => null,
    'variant' => 'card', // card, bordered, table, ghost
    'allowReorder' => true,
    'allowDuplicate' => true,
    'collapsible' => true,
    'collapsed' => false,
    'locale' => null,
    'dragHandle' => null,
    'dragIndicator' => null,
    'handle' => null,
])

@php
    $resolvedLocale = $locale ?? app()->getLocale();
    $rawTranslations = trans('vibe/dynamic-form', [], $resolvedLocale);
    if (!is_array($rawTranslations)) {
        $rawTranslations = trans('vibe::vibe/dynamic-form', [], $resolvedLocale);
    }
    $i18n = is_array($rawTranslations) ? $rawTranslations : [];

    $isIndexNumeric = is_numeric($index);
    $displayIndex = $isIndexNumeric ? $index + 1 : 1;
    $defaultTitle = $i18n['item_prefix'] ?? __('vibe/dynamic-form.item_prefix', [], $resolvedLocale);
    $displayTitle = $title ?? str_replace(':index', $displayIndex, $defaultTitle);

    $cardClasses = match ($variant) {
        'bordered' => 'vibe-dynamic-form-card w-full border border-border bg-background p-4 relative transition-all duration-150 focus-within:z-30',
        'table' => 'w-full rounded-lg border border-border/70 bg-card p-3 relative transition-all duration-150 focus-within:z-30 group/item group',
        'ghost' => 'w-full border-b border-border/60 pb-4 pt-2 relative transition-all duration-150 focus-within:z-30',
        default => 'vibe-dynamic-form-card w-full border border-border bg-card text-card-foreground shadow-2xs relative transition-all duration-150 focus-within:z-30',
    };

    // Resolve drag handle mode: per-item prop overrides parent @aware value
    $rawDragHandle = $dragHandle ?? $dragIndicator ?? $handle ?? $attributes->get('drag-handle') ?? $attributes->get('drag-indicator') ?? $attributes->get('handle');
    $defaultMode = 'hover';

    if ($rawDragHandle === false || $rawDragHandle === 'false' || $rawDragHandle === 'hidden' || $rawDragHandle === 'none' || $rawDragHandle === 'hide') {
        $dragHandleMode = 'hidden';
    } elseif ($rawDragHandle === 'hover' || $rawDragHandle === 'on-hover') {
        $dragHandleMode = 'hover';
    } elseif ($rawDragHandle === true || $rawDragHandle === 'true' || $rawDragHandle === 'visible' || $rawDragHandle === 'show' || $rawDragHandle === 'always' || $rawDragHandle === '') {
        $dragHandleMode = 'visible';
    } else {
        $dragHandleMode = $defaultMode;
    }
@endphp

<div vibe:dynamic-form:item vibe:dynamic-form:index="{{ $index }}" @if ($allowReorder) @dragover="onDragOver($el, $event)"
        @dragleave="onDragLeave($el, $event)"
        @drop="onDrop($el, $event)"
        @dragend="endDrag($el, $event)" @endif {{ $attributes->twMerge(['class' => "vibe-dynamic-form-item {$cardClasses}"]) }}>
    @if ($variant === 'card')
        {{-- Card Header Bar --}}
        <div
            @if ($allowReorder)
                draggable="true"
                @dragstart="startDrag($el, $event)"
                @dragend="endDrag($el, $event)"
                title="{{ $i18n['drag_handle_title'] ?? __('vibe/dynamic-form.drag_handle_title', [], $resolvedLocale) }}"
            @endif
            class="flex items-center justify-between px-4 py-2.5 bg-muted/40 border-b border-border/60 rounded-t-[inherit] has-[+.vibe-dynamic-form-body.hidden]:rounded-[inherit] has-[+.vibe-dynamic-form-body.hidden]:border-b-0 select-none group/header {{ $allowReorder ? 'cursor-grab active:cursor-grabbing hover:bg-muted/60 transition-colors touch-none' : '' }}"
        >
            {{-- Left: Drag Handle, Badge & Title --}}
            <div class="flex items-center gap-2 min-w-0 pointer-events-none">
                @if ($allowReorder && $dragHandleMode !== 'hidden')
                    @php
                        $handleDisplayClass = match ($dragHandleMode) {
                            'visible' => 'flex',
                            default => 'flex md:hidden md:group-hover/header:flex',
                        };
                    @endphp
                    {{-- Drag Handle --}}
                    <div vibe:drag-handle title="{{ $i18n['drag_handle_title'] ?? __('vibe/dynamic-form.drag_handle_title', [], $resolvedLocale) }}" class="vibe-drag-handle cursor-grab {{ $handleDisplayClass }} duration-400 transition-all active:cursor-grabbing text-muted-foreground/60 hover:text-foreground hover:bg-muted p-1 -ml-1 rounded items-center justify-center shrink-0 select-none touch-none">
                        <svg class="size-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="6" r="1" fill="currentColor" stroke="none" />
                            <circle cx="9" cy="12" r="1" fill="currentColor" stroke="none" />
                            <circle cx="9" cy="18" r="1" fill="currentColor" stroke="none" />
                            <circle cx="15" cy="6" r="1" fill="currentColor" stroke="none" />
                            <circle cx="15" cy="12" r="1" fill="currentColor" stroke="none" />
                            <circle cx="15" cy="18" r="1" fill="currentColor" stroke="none" />
                        </svg>
                    </div>
                @endif

                <span vibe:dynamic-form:badge class="vibe-dynamic-form-badge inline-flex items-center justify-center text-[11px] font-bold font-mono px-2 py-0.5 rounded-md bg-primary/10 text-primary shrink-0">
                    #{{ $displayIndex }}
                </span>

                <span vibe:dynamic-form:title vibe:dynamic-form:default-title="{{ $defaultTitle }}" class="vibe-dynamic-form-title text-xs font-semibold text-foreground truncate">
                    {{ $displayTitle }}
                </span>
            </div>

            {{-- Right: Actions Toolbar --}}
            <div class="flex items-center gap-1 shrink-0 pointer-events-auto" @mousedown.stop @dragstart.stop.prevent>
                @if ($allowReorder)
                    {{-- Move Up --}}
                    <button type="button" vibe:dynamic-form:move-up @click="moveUp($el)" title="{{ $i18n['move_up'] ?? __('vibe/dynamic-form.move_up', [], $resolvedLocale) }}" aria-label="{{ $i18n['move_up'] ?? __('vibe/dynamic-form.move_up', [], $resolvedLocale) }}" class="vibe-dynamic-form-move-up min-w-6 min-h-6 inline-flex items-center justify-center p-1 rounded-md text-muted-foreground hover:text-foreground hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer">
                        <svg class="size-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 15l-7-6-7 6" />
                        </svg>
                    </button>

                    {{-- Move Down --}}
                    <button type="button" vibe:dynamic-form:move-down @click="moveDown($el)" title="{{ $i18n['move_down'] ?? __('vibe/dynamic-form.move_down', [], $resolvedLocale) }}" aria-label="{{ $i18n['move_down'] ?? __('vibe/dynamic-form.move_down', [], $resolvedLocale) }}" class="vibe-dynamic-form-move-down min-w-6 min-h-6 inline-flex items-center justify-center p-1 rounded-md text-muted-foreground hover:text-foreground hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer">
                        <svg class="size-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 9l-7 6-7-6" />
                        </svg>
                    </button>

                    <span class="w-px h-3.5 bg-border mx-0.5" aria-hidden="true"></span>
                @endif

                @if ($allowDuplicate)
                    {{-- Duplicate --}}
                    <button type="button" vibe:dynamic-form:duplicate @click="duplicateItem($el)" x-bind:disabled="!canAdd" x-bind:class="{ 'opacity-40 pointer-events-none': !canAdd }" title="{{ $i18n['duplicate_row'] ?? __('vibe/dynamic-form.duplicate_row', [], $resolvedLocale) }}" aria-label="{{ $i18n['duplicate_row'] ?? __('vibe/dynamic-form.duplicate_row', [], $resolvedLocale) }}" class="vibe-dynamic-form-duplicate min-w-6 min-h-6 inline-flex items-center justify-center p-1 rounded-md text-muted-foreground hover:text-foreground hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer">
                        <svg class="size-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 12.9V17.1C16 20.6 14.6 22 11.1 22H6.9C3.4 22 2 20.6 2 17.1V12.9C2 9.4 3.4 8 6.9 8H11.1C14.6 8 16 9.4 16 12.9Z" />
                            <path d="M22 6.9V11.1C22 14.6 20.6 16 17.1 16H16V12.9C16 9.4 14.6 8 11.1 8H8V6.9C8 3.4 9.4 2 12.9 2H17.1C20.6 2 22 3.4 22 6.9Z" />
                        </svg>
                    </button>
                @endif

                @if ($collapsible)
                    {{-- Collapse Toggle --}}
                    <button type="button" vibe:dynamic-form:collapse @click="toggleCollapse($el)" aria-expanded="{{ $collapsed ? 'false' : 'true' }}" title="{{ $collapsed ? ($i18n['expand'] ?? __('vibe/dynamic-form.expand', [], $resolvedLocale)) : ($i18n['collapse'] ?? __('vibe/dynamic-form.collapse', [], $resolvedLocale)) }}" aria-label="{{ $collapsed ? ($i18n['expand'] ?? __('vibe/dynamic-form.expand', [], $resolvedLocale)) : ($i18n['collapse'] ?? __('vibe/dynamic-form.collapse', [], $resolvedLocale)) }}" class="vibe-dynamic-form-collapse min-w-6 min-h-6 inline-flex items-center justify-center p-1 rounded-md text-muted-foreground hover:text-foreground hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer">
                        <svg vibe:dynamic-form:chevron class="vibe-dynamic-form-chevron size-3.5 transition-transform duration-200 {{ $collapsed ? '-rotate-90' : '' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 9l-7 6-7-6" />
                        </svg>
                    </button>
                @endif

                {{-- Delete / Remove --}}
                <button type="button" vibe:dynamic-form:delete @click="removeItem($el)" x-bind:disabled="!canRemove" x-bind:class="{ 'opacity-40 pointer-events-none': !canRemove }" title="{{ $i18n['delete_row'] ?? __('vibe/dynamic-form.delete_row', [], $resolvedLocale) }}" aria-label="{{ $i18n['delete_row'] ?? __('vibe/dynamic-form.delete_row', [], $resolvedLocale) }}" class="vibe-dynamic-form-delete min-w-6 min-h-6 inline-flex items-center justify-center p-1 rounded-md text-destructive/80 hover:text-destructive hover:bg-destructive/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer ml-0.5">
                    <svg class="size-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 7h16M10 11v6M14 11v6M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Card Body --}}
        <div vibe:dynamic-form:body class="vibe-dynamic-form-body p-4 rounded-b-[inherit] {{ $collapsed ? 'hidden' : '' }}">
            {{ $slot }}
        </div>
    @elseif ($variant === 'table')
        {{-- Table Variant: Inline row layout with Drag Handle --}}
        <div class="flex flex-col md:flex-row items-start md:items-center gap-2.5">
            @if ($allowReorder && $dragHandleMode !== 'hidden')
                @php
                    $tableHandleDisplayClass = match ($dragHandleMode) {
                        'visible' => 'flex',
                        default => 'flex md:hidden md:group-hover/item:flex md:group-hover:flex',
                    };
                @endphp
                <div vibe:drag-handle draggable="true" @dragstart="startDrag($el, $event)" @dragend="endDrag($el, $event)" title="{{ $i18n['drag_handle_title'] ?? __('vibe/dynamic-form.drag_handle_title', [], $resolvedLocale) }}" class="vibe-drag-handle cursor-grab active:cursor-grabbing text-muted-foreground/60 hover:text-foreground hover:bg-muted p-1 rounded transition-colors {{ $tableHandleDisplayClass }} items-center justify-center shrink-0 select-none touch-none">
                    <svg class="size-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="6" r="1" fill="currentColor" stroke="none" />
                        <circle cx="9" cy="12" r="1" fill="currentColor" stroke="none" />
                        <circle cx="9" cy="18" r="1" fill="currentColor" stroke="none" />
                        <circle cx="15" cy="6" r="1" fill="currentColor" stroke="none" />
                        <circle cx="15" cy="12" r="1" fill="currentColor" stroke="none" />
                        <circle cx="15" cy="18" r="1" fill="currentColor" stroke="none" />
                    </svg>
                </div>
            @endif

            <span vibe:dynamic-form:badge class="vibe-dynamic-form-badge inline-flex items-center justify-center text-xs font-mono font-bold px-2 py-1 rounded bg-muted text-muted-foreground shrink-0">
                #{{ $displayIndex }}
            </span>

            <div vibe:dynamic-form:body class="vibe-dynamic-form-body flex-1 w-full min-w-0">
                {{ $slot }}
            </div>

            <div class="flex items-center gap-1 shrink-0 self-end md:self-center">
                @if ($allowReorder)
                    <button type="button" vibe:dynamic-form:move-up @click="moveUp($el)" class="vibe-dynamic-form-move-up min-w-6 min-h-6 inline-flex items-center justify-center p-1.5 rounded text-muted-foreground hover:text-foreground hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer" title="{{ $i18n['move_up'] ?? __('vibe/dynamic-form.move_up', [], $resolvedLocale) }}" aria-label="{{ $i18n['move_up'] ?? __('vibe/dynamic-form.move_up', [], $resolvedLocale) }}">
                        <svg class="size-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 15l-7-6-7 6" />
                        </svg>
                    </button>
                    <button type="button" vibe:dynamic-form:move-down @click="moveDown($el)" class="vibe-dynamic-form-move-down min-w-6 min-h-6 inline-flex items-center justify-center p-1.5 rounded text-muted-foreground hover:text-foreground hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer" title="{{ $i18n['move_down'] ?? __('vibe/dynamic-form.move_down', [], $resolvedLocale) }}" aria-label="{{ $i18n['move_down'] ?? __('vibe/dynamic-form.move_down', [], $resolvedLocale) }}">
                        <svg class="size-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 9l-7 6-7-6" />
                        </svg>
                    </button>
                @endif
                @if ($allowDuplicate)
                    <button type="button" vibe:dynamic-form:duplicate @click="duplicateItem($el)" x-bind:disabled="!canAdd" x-bind:class="{ 'opacity-40 pointer-events-none': !canAdd }" class="vibe-dynamic-form-duplicate min-w-6 min-h-6 inline-flex items-center justify-center p-1.5 rounded text-muted-foreground hover:text-foreground hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer" title="{{ $i18n['duplicate_row'] ?? __('vibe/dynamic-form.duplicate_row', [], $resolvedLocale) }}" aria-label="{{ $i18n['duplicate_row'] ?? __('vibe/dynamic-form.duplicate_row', [], $resolvedLocale) }}">
                        <svg class="size-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 12.9V17.1C16 20.6 14.6 22 11.1 22H6.9C3.4 22 2 20.6 2 17.1V12.9C2 9.4 3.4 8 6.9 8H11.1C14.6 8 16 9.4 16 12.9Z" />
                            <path d="M22 6.9V11.1C22 14.6 20.6 16 17.1 16H16V12.9C16 9.4 14.6 8 11.1 8H8V6.9C8 3.4 9.4 2 12.9 2H17.1C20.6 2 22 3.4 22 6.9Z" />
                        </svg>
                    </button>
                @endif
                <button type="button" vibe:dynamic-form:delete @click="removeItem($el)" x-bind:disabled="!canRemove" x-bind:class="{ 'opacity-40 pointer-events-none': !canRemove }" class="vibe-dynamic-form-delete min-w-6 min-h-6 inline-flex items-center justify-center p-1.5 rounded text-destructive/80 hover:text-destructive hover:bg-destructive/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer" title="{{ $i18n['delete_row'] ?? __('vibe/dynamic-form.delete_row', [], $resolvedLocale) }}" aria-label="{{ $i18n['delete_row'] ?? __('vibe/dynamic-form.delete_row', [], $resolvedLocale) }}">
                    <svg class="size-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 7h16M10 11v6M14 11v6M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3" />
                    </svg>
                </button>
            </div>
        </div>
    @else
        {{-- Bordered / Ghost Variant with Drag Handle --}}
        <div
            @if ($allowReorder)
                draggable="true"
                @dragstart="startDrag($el, $event)"
                @dragend="endDrag($el, $event)"
                title="{{ $i18n['drag_handle_title'] ?? __('vibe/dynamic-form.drag_handle_title', [], $resolvedLocale) }}"
            @endif
            class="flex items-center justify-between pb-2 mb-3 border-b border-border/50 select-none group/header {{ $allowReorder ? 'cursor-grab active:cursor-grabbing hover:bg-muted/30 transition-colors touch-none' : '' }}"
        >
            <div class="flex items-center gap-2 pointer-events-none">
                @if ($allowReorder && $dragHandleMode !== 'hidden')
                    @php
                        $borderedHandleDisplayClass = match ($dragHandleMode) {
                            'visible' => 'flex',
                            default => 'flex md:hidden md:group-hover/header:flex',
                        };
                    @endphp
                    <div vibe:drag-handle title="{{ $i18n['drag_handle_title'] ?? __('vibe/dynamic-form.drag_handle_title', [], $resolvedLocale) }}" class="vibe-drag-handle cursor-grab {{ $borderedHandleDisplayClass }} active:cursor-grabbing text-muted-foreground/60 hover:text-foreground hover:bg-muted p-0.5 rounded transition-colors items-center justify-center shrink-0 select-none touch-none">
                        <svg class="size-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="6" r="1" fill="currentColor" stroke="none" />
                            <circle cx="9" cy="12" r="1" fill="currentColor" stroke="none" />
                            <circle cx="9" cy="18" r="1" fill="currentColor" stroke="none" />
                            <circle cx="15" cy="6" r="1" fill="currentColor" stroke="none" />
                            <circle cx="15" cy="12" r="1" fill="currentColor" stroke="none" />
                            <circle cx="15" cy="18" r="1" fill="currentColor" stroke="none" />
                        </svg>
                    </div>
                @endif
                <span vibe:dynamic-form:badge class="vibe-dynamic-form-badge text-xs font-semibold font-mono text-primary">#{{ $displayIndex }}</span>
            </div>

            <div class="flex items-center gap-1 pointer-events-auto" @mousedown.stop @dragstart.stop.prevent>
                @if ($allowReorder)
                    <button type="button" vibe:dynamic-form:move-up @click="moveUp($el)" class="vibe-dynamic-form-move-up min-w-6 min-h-6 inline-flex items-center justify-center p-1 rounded text-muted-foreground hover:text-foreground hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer" title="{{ $i18n['move_up'] ?? __('vibe/dynamic-form.move_up', [], $resolvedLocale) }}" aria-label="{{ $i18n['move_up'] ?? __('vibe/dynamic-form.move_up', [], $resolvedLocale) }}">
                        <svg class="size-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 15l-7-6-7 6" />
                        </svg>
                    </button>
                    <button type="button" vibe:dynamic-form:move-down @click="moveDown($el)" class="vibe-dynamic-form-move-down min-w-6 min-h-6 inline-flex items-center justify-center p-1 rounded text-muted-foreground hover:text-foreground hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer" title="{{ $i18n['move_down'] ?? __('vibe/dynamic-form.move_down', [], $resolvedLocale) }}" aria-label="{{ $i18n['move_down'] ?? __('vibe/dynamic-form.move_down', [], $resolvedLocale) }}">
                        <svg class="size-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 9l-7 6-7-6" />
                        </svg>
                    </button>
                @endif
                @if ($allowDuplicate)
                    <button type="button" vibe:dynamic-form:duplicate @click="duplicateItem($el)" x-bind:disabled="!canAdd" x-bind:class="{ 'opacity-40 pointer-events-none': !canAdd }" class="vibe-dynamic-form-duplicate min-w-6 min-h-6 inline-flex items-center justify-center p-1 rounded text-muted-foreground hover:text-foreground hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer" title="{{ $i18n['duplicate_row'] ?? __('vibe/dynamic-form.duplicate_row', [], $resolvedLocale) }}" aria-label="{{ $i18n['duplicate_row'] ?? __('vibe/dynamic-form.duplicate_row', [], $resolvedLocale) }}">
                        <svg class="size-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 12.9V17.1C16 20.6 14.6 22 11.1 22H6.9C3.4 22 2 20.6 2 17.1V12.9C2 9.4 3.4 8 6.9 8H11.1C14.6 8 16 9.4 16 12.9Z" />
                            <path d="M22 6.9V11.1C22 14.6 20.6 16 17.1 16H16V12.9C16 9.4 14.6 8 11.1 8H8V6.9C8 3.4 9.4 2 12.9 2H17.1C20.6 2 22 3.4 22 6.9Z" />
                        </svg>
                    </button>
                @endif
                @if ($collapsible)
                    <button type="button" vibe:dynamic-form:collapse @click="toggleCollapse($el)" aria-expanded="{{ $collapsed ? 'false' : 'true' }}" class="vibe-dynamic-form-collapse min-w-6 min-h-6 inline-flex items-center justify-center p-1 rounded text-muted-foreground hover:text-foreground hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer" title="{{ $collapsed ? ($i18n['expand'] ?? __('vibe/dynamic-form.expand', [], $resolvedLocale)) : ($i18n['collapse'] ?? __('vibe/dynamic-form.collapse', [], $resolvedLocale)) }}" aria-label="{{ $collapsed ? ($i18n['expand'] ?? __('vibe/dynamic-form.expand', [], $resolvedLocale)) : ($i18n['collapse'] ?? __('vibe/dynamic-form.collapse', [], $resolvedLocale)) }}">
                        <svg vibe:dynamic-form:chevron class="vibe-dynamic-form-chevron size-3.5 transition-transform duration-200 {{ $collapsed ? '-rotate-90' : '' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 9l-7 6-7-6" />
                        </svg>
                    </button>
                @endif
                <button type="button" vibe:dynamic-form:delete @click="removeItem($el)" x-bind:disabled="!canRemove" x-bind:class="{ 'opacity-40 pointer-events-none': !canRemove }" class="vibe-dynamic-form-delete min-w-6 min-h-6 inline-flex items-center justify-center p-1 rounded text-destructive/80 hover:text-destructive hover:bg-destructive/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer" title="{{ $i18n['delete_row'] ?? __('vibe/dynamic-form.delete_row', [], $resolvedLocale) }}" aria-label="{{ $i18n['delete_row'] ?? __('vibe/dynamic-form.delete_row', [], $resolvedLocale) }}">
                    <svg class="size-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 7h16M10 11v6M14 11v6M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3" />
                    </svg>
                </button>
            </div>
        </div>
        <div vibe:dynamic-form:body class="vibe-dynamic-form-body {{ $collapsed ? 'hidden' : '' }}">
            {{ $slot }}
        </div>
    @endif
</div>

