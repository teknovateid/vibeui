@blaze

@props([
    'id' => null,
    'plainText' => '',
    'position' => 'start',
    'copyable' => false,
    'editable' => false,
    'deletable' => false,
    'actionButtons' => [],
    'layout' => 'toolbar', // toolbar | dropdown | split | below
    'visibilityClass' => 'opacity-0 group-hover/chatrow:opacity-100 focus-within:opacity-100',
    'i18n' => [],
    'customSlot' => null,
])

@php
    $normalizedLayout = in_array($layout, ['toolbar', 'dropdown', 'split', 'below'], true) ? $layout : 'toolbar';
    $dropdownAlign = $position === 'end' ? 'bottom-right' : 'bottom-left';
    $copyLabel = $i18n['copy_action'] ?? 'Copy message';
    $editLabel = $i18n['edit_action'] ?? 'Edit message';
    $deleteLabel = $i18n['delete_action'] ?? 'Delete message';
    $moreLabel = $i18n['more_actions'] ?? 'More actions';
    $copiedToast = $i18n['copied_toast'] ?? 'Message copied to clipboard.';
    $actionsAria = $i18n['actions_label'] ?? 'Message actions';

    $parsedActions = is_array($actionButtons) ? array_values($actionButtons) : [];
    $inlineActions = [];
    $menuActions = [];
    foreach ($parsedActions as $act) {
        if (!empty($act['inMenu']) || ($act['placement'] ?? null) === 'menu') {
            $menuActions[] = $act;
        } else {
            $inlineActions[] = $act;
        }
    }

    $hasMenuContent = match ($normalizedLayout) {
        'dropdown' => (bool) $copyable || (bool) $editable || (bool) $deletable || count($parsedActions) > 0,
        'split' => (bool) $editable || (bool) $deletable || count($parsedActions) > 0,
        'below' => count($menuActions) > 0 || ((bool) $deletable && ((bool) $copyable || (bool) $editable || count($inlineActions) > 0)),
        default => count($menuActions) > 0,
    };

    $showPrimarySepInMenu = ($copyable || $editable || count($normalizedLayout === 'dropdown' ? $parsedActions : $menuActions) > 0);
    $wrapCapsule = in_array($normalizedLayout, ['toolbar', 'split'], true);
    $hasCustomSlot = $customSlot instanceof \Illuminate\View\ComponentSlot
        ? $customSlot->isNotEmpty()
        : (is_string($customSlot) && trim($customSlot) !== '');
@endphp

<div
    role="group"
    aria-label="{{ $actionsAria }}"
    @class([
        'vibe-chat-actions shrink-0 flex flex-wrap items-center gap-1 transition-opacity',
        'vibe-chat-actions-below w-full pt-0.5' => $normalizedLayout === 'below',
        'pt-0.5' => $normalizedLayout !== 'below',
        $visibilityClass,
    ])
>
    @if ($wrapCapsule && ((bool) $copyable || (bool) $editable || (bool) $deletable || ($normalizedLayout === 'toolbar' && count($inlineActions) > 0) || $hasMenuContent))
        <div class="vibe-chat-actions-capsule inline-flex items-center gap-0.5 rounded-xl border border-border/75 bg-card/95 p-0.5 shadow-xs backdrop-blur-xs">
    @endif

    @if ($normalizedLayout !== 'dropdown')
        @if ($copyable)
            <button
                type="button"
                x-data="{ copied: false }"
                @click.stop="
                    if (window.navigator?.clipboard?.writeText) {
                        window.navigator.clipboard.writeText(@js($plainText)).catch(() => {});
                    }
                    copied = true;
                    setTimeout(() => { copied = false; }, 1600);
                    if (window.$vibe?.toast?.success) {
                        window.$vibe.toast.success(@js($copiedToast));
                    }
                    $el.dispatchEvent(new CustomEvent('vibe:chat-copy', { bubbles: true, detail: { id: @js($id), text: @js($plainText) } }));
                "
                aria-label="{{ $copyLabel }}"
                title="{{ $copyLabel }}"
                class="inline-flex items-center justify-center size-7 rounded-lg text-muted-foreground hover:text-foreground hover:bg-muted/80 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
            >
                <span x-show="!copied" class="inline-flex"><vibe:partials.chat-bubble-icon name="copy" /></span>
                <span x-show="copied" x-cloak class="inline-flex text-success"><vibe:partials.chat-bubble-icon name="check" /></span>
            </button>
        @endif

        @if ($editable && $normalizedLayout !== 'split')
            <button
                type="button"
                x-data="{}"
                @click.stop="$el.dispatchEvent(new CustomEvent('vibe:chat-edit', { bubbles: true, detail: { id: @js($id), text: @js($plainText) } }))"
                aria-label="{{ $editLabel }}"
                title="{{ $editLabel }}"
                class="inline-flex items-center justify-center size-7 rounded-lg text-muted-foreground hover:text-foreground hover:bg-muted/80 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
            >
                <vibe:partials.chat-bubble-icon name="edit" />
            </button>
        @endif

        @if ($deletable && ($normalizedLayout === 'toolbar' || ($normalizedLayout === 'below' && !$hasMenuContent)))
            <button
                type="button"
                x-data="{}"
                @click.stop="$el.dispatchEvent(new CustomEvent('vibe:chat-delete', { bubbles: true, detail: { id: @js($id), text: @js($plainText) } }))"
                aria-label="{{ $deleteLabel }}"
                title="{{ $deleteLabel }}"
                class="inline-flex items-center justify-center size-7 rounded-lg text-muted-foreground hover:text-destructive hover:bg-destructive/10 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
            >
                <vibe:partials.chat-bubble-icon name="trash" />
            </button>
        @endif

        @if ($normalizedLayout !== 'split' && count($inlineActions) > 0)
            @if ($normalizedLayout === 'toolbar' && ($copyable || $editable || $deletable))
                <span aria-hidden="true" class="w-px h-3.5 bg-border/70 mx-0.5 shrink-0"></span>
            @endif

            @foreach ($inlineActions as $btn)
                @php
                    $btnLabel = (string) ($btn['label'] ?? $btn['title'] ?? 'Action');
                    $btnTitle = (string) ($btn['title'] ?? $btnLabel);
                    $btnAction = (string) ($btn['action'] ?? Str::slug($btnLabel));
                    $btnPayload = $btn['payload'] ?? null;
                    $btnHref = !empty($btn['href']) ? (string) $btn['href'] : null;
                    $btnIcon = $btn['icon'] ?? null;
                    $btnType = (string) ($btn['type'] ?? 'button');
                    $btnSubItems = is_array($btn['items'] ?? null) ? array_values($btn['items']) : [];
                    $btnVariant = (string) ($btn['variant'] ?? 'default');
                    $isPillBtn = $btnType === 'pill';
                    $isIconBtn = $btnType === 'icon';

                    $btnClasses = match ($btnVariant) {
                        'destructive', 'danger' => 'text-destructive hover:bg-destructive/10',
                        'primary' => 'bg-primary text-primary-foreground hover:bg-primary/90 shadow-2xs',
                        'success' => 'text-success hover:bg-success/10',
                        'warning' => 'text-warning hover:bg-warning/10',
                        default => 'text-muted-foreground hover:text-foreground hover:bg-muted/80',
                    };
                    $radiusCls = $isPillBtn ? 'rounded-full' : 'rounded-lg';
                    $padCls = $isIconBtn ? 'size-7 px-0' : 'h-7 px-2';
                @endphp

                @if ($btnType === 'dropdown' && count($btnSubItems) > 0)
                    <vibe:dropdown :keyboard="true" class="w-auto">
                        <x-slot:trigger>
                            <button
                                type="button"
                                title="{{ $btnTitle }}"
                                aria-label="{{ $btnTitle }}"
                                class="inline-flex items-center justify-center gap-1 {{ $padCls }} {{ $radiusCls }} text-[11px] font-medium transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring whitespace-nowrap {{ $btnClasses }}"
                            >
                                @if ($btnIcon)
                                    <vibe:partials.chat-bubble-icon :name="$btnIcon" class="size-3.5 shrink-0" />
                                @endif
                                @if (!$isIconBtn)
                                    <span>{{ $btnLabel }}</span>
                                @endif
                                <vibe:partials.chat-bubble-icon name="chevron-down" class="size-3 shrink-0 opacity-70" />
                            </button>
                        </x-slot:trigger>
                        <vibe:dropdown.content :align="$dropdownAlign" width="48">
                            @foreach ($btnSubItems as $sub)
                                @if (!empty($sub['separator']))
                                    <vibe:dropdown.divider />
                                @else
                                    @php
                                        $subLabel = (string) ($sub['label'] ?? 'Action');
                                        $subAction = (string) ($sub['action'] ?? Str::slug($subLabel));
                                        $subPayload = $sub['payload'] ?? null;
                                        $subHref = !empty($sub['href']) ? (string) $sub['href'] : null;
                                        $subVariant = ($sub['variant'] ?? 'default') === 'destructive' ? 'destructive' : 'default';
                                        $subIcon = $sub['icon'] ?? null;
                                    @endphp
                                    @if ($subHref)
                                        <vibe:dropdown.item :href="$subHref" :variant="$subVariant" class="gap-2 text-xs">
                                            @if ($subIcon)
                                                <span class="inline-flex size-3.5 items-center justify-center shrink-0"><vibe:partials.chat-bubble-icon :name="$subIcon" /></span>
                                            @endif
                                            <span class="truncate">{{ $subLabel }}</span>
                                        </vibe:dropdown.item>
                                    @else
                                        <vibe:dropdown.item
                                            :variant="$subVariant"
                                            class="gap-2 text-xs"
                                            @click.stop="
                                                $el.dispatchEvent(new CustomEvent('vibe:chat-action', { bubbles: true, detail: { id: @js($id), action: @js($subAction), payload: @js($subPayload), item: @js($sub) } }));
                                                close();
                                            "
                                        >
                                            @if ($subIcon)
                                                <span class="inline-flex size-3.5 items-center justify-center shrink-0"><vibe:partials.chat-bubble-icon :name="$subIcon" /></span>
                                            @endif
                                            <span class="truncate">{{ $subLabel }}</span>
                                        </vibe:dropdown.item>
                                    @endif
                                @endif
                            @endforeach
                        </vibe:dropdown.content>
                    </vibe:dropdown>
                @elseif ($btnHref)
                    <a
                        href="{{ $btnHref }}"
                        @if (!empty($btn['target'])) target="{{ $btn['target'] }}" rel="noopener noreferrer" @endif
                        title="{{ $btnTitle }}"
                        aria-label="{{ $btnTitle }}"
                        class="inline-flex items-center justify-center gap-1 {{ $padCls }} {{ $radiusCls }} text-[11px] font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring whitespace-nowrap {{ $btnClasses }}"
                    >
                        @if ($btnIcon)
                            <vibe:partials.chat-bubble-icon :name="$btnIcon" class="size-3.5 shrink-0" />
                        @endif
                        @if (!$isIconBtn)
                            <span>{{ $btnLabel }}</span>
                        @endif
                    </a>
                @else
                    <button
                        type="button"
                        x-data="{}"
                        @click.stop="$el.dispatchEvent(new CustomEvent('vibe:chat-action', { bubbles: true, detail: { id: @js($id), action: @js($btnAction), payload: @js($btnPayload), item: @js($btn) } }))"
                        title="{{ $btnTitle }}"
                        aria-label="{{ $btnTitle }}"
                        class="inline-flex items-center justify-center gap-1 {{ $padCls }} {{ $radiusCls }} text-[11px] font-medium transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring whitespace-nowrap {{ $btnClasses }}"
                    >
                        @if ($btnIcon)
                            <vibe:partials.chat-bubble-icon :name="$btnIcon" class="size-3.5 shrink-0" />
                        @endif
                        @if (!$isIconBtn)
                            <span>{{ $btnLabel }}</span>
                        @endif
                    </button>
                @endif
            @endforeach
        @endif
    @endif

    @if ($hasMenuContent)
        @php
            $dropdownItems = match ($normalizedLayout) {
                'dropdown', 'split' => $parsedActions,
                default => $menuActions,
            };
            $includeCopyInMenu = $normalizedLayout === 'dropdown' && (bool) $copyable;
            $includeEditInMenu = in_array($normalizedLayout, ['dropdown', 'split'], true) && (bool) $editable;
            $includeDeleteInMenu = in_array($normalizedLayout, ['dropdown', 'split', 'below'], true) && (bool) $deletable;
        @endphp
        <vibe:dropdown :keyboard="true" class="w-auto">
            <x-slot:trigger>
                <button
                    type="button"
                    aria-label="{{ $moreLabel }}"
                    title="{{ $moreLabel }}"
                    class="inline-flex items-center justify-center size-7 rounded-lg text-muted-foreground hover:text-foreground hover:bg-muted/80 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                >
                    <vibe:partials.chat-bubble-icon name="more" />
                </button>
            </x-slot:trigger>

            <vibe:dropdown.content :align="$dropdownAlign" width="48">
                @if ($includeCopyInMenu)
                    <vibe:dropdown.item
                        class="gap-2 text-xs"
                        @click.stop="
                            if (window.navigator?.clipboard?.writeText) {
                                window.navigator.clipboard.writeText(@js($plainText)).catch(() => {});
                            }
                            if (window.$vibe?.toast?.success) {
                                window.$vibe.toast.success(@js($copiedToast));
                            }
                            $el.dispatchEvent(new CustomEvent('vibe:chat-copy', { bubbles: true, detail: { id: @js($id), text: @js($plainText) } }));
                            close();
                        "
                    >
                        <span class="inline-flex size-3.5 items-center justify-center shrink-0 text-muted-foreground"><vibe:partials.chat-bubble-icon name="copy" /></span>
                        <span>{{ $copyLabel }}</span>
                    </vibe:dropdown.item>
                @endif

                @if ($includeEditInMenu)
                    <vibe:dropdown.item
                        class="gap-2 text-xs"
                        @click.stop="
                            $el.dispatchEvent(new CustomEvent('vibe:chat-edit', { bubbles: true, detail: { id: @js($id), text: @js($plainText) } }));
                            close();
                        "
                    >
                        <span class="inline-flex size-3.5 items-center justify-center shrink-0 text-muted-foreground"><vibe:partials.chat-bubble-icon name="edit" /></span>
                        <span>{{ $editLabel }}</span>
                    </vibe:dropdown.item>
                @endif

                @foreach ($dropdownItems as $mBtn)
                    @php
                        $mLabel = (string) ($mBtn['label'] ?? $mBtn['title'] ?? 'Action');
                        $mAction = (string) ($mBtn['action'] ?? Str::slug($mLabel));
                        $mPayload = $mBtn['payload'] ?? null;
                        $mHref = !empty($mBtn['href']) ? (string) $mBtn['href'] : null;
                        $mIcon = $mBtn['icon'] ?? ($mHref ? 'external' : null);
                        $mVariant = in_array($mBtn['variant'] ?? 'default', ['destructive', 'danger'], true) ? 'destructive' : 'default';
                    @endphp
                    @if ($mHref)
                        <vibe:dropdown.item :href="$mHref" :variant="$mVariant" class="gap-2 text-xs">
                            <span class="inline-flex size-3.5 items-center justify-center shrink-0 text-muted-foreground"><vibe:partials.chat-bubble-icon :name="$mIcon" /></span>
                            <span class="truncate">{{ $mLabel }}</span>
                        </vibe:dropdown.item>
                    @else
                        <vibe:dropdown.item
                            :variant="$mVariant"
                            class="gap-2 text-xs"
                            @click.stop="
                                $el.dispatchEvent(new CustomEvent('vibe:chat-action', { bubbles: true, detail: { id: @js($id), action: @js($mAction), payload: @js($mPayload), item: @js($mBtn) } }));
                                close();
                            "
                        >
                            <span class="inline-flex size-3.5 items-center justify-center shrink-0 {{ $mVariant === 'destructive' ? '' : 'text-muted-foreground' }}"><vibe:partials.chat-bubble-icon :name="$mIcon" /></span>
                            <span class="truncate">{{ $mLabel }}</span>
                        </vibe:dropdown.item>
                    @endif
                @endforeach

                @if ($includeDeleteInMenu)
                    @if ($includeCopyInMenu || $includeEditInMenu || count($dropdownItems) > 0)
                        <vibe:dropdown.divider />
                    @endif
                    <vibe:dropdown.item
                        variant="destructive"
                        class="gap-2 text-xs"
                        @click.stop="
                            $el.dispatchEvent(new CustomEvent('vibe:chat-delete', { bubbles: true, detail: { id: @js($id), text: @js($plainText) } }));
                            close();
                        "
                    >
                        <span class="inline-flex size-3.5 items-center justify-center shrink-0"><vibe:partials.chat-bubble-icon name="trash" /></span>
                        <span>{{ $deleteLabel }}</span>
                    </vibe:dropdown.item>
                @endif
            </vibe:dropdown.content>
        </vibe:dropdown>
    @endif

    @if ($wrapCapsule && ((bool) $copyable || (bool) $editable || (bool) $deletable || ($normalizedLayout === 'toolbar' && count($inlineActions) > 0) || $hasMenuContent))
        </div>
    @endif

    @if ($hasCustomSlot)
        {{ $customSlot }}
    @endif
</div>
