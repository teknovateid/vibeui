@blaze

@props([
    'id' => null,
    'position' => 'start',
    'buttons' => [],
    'placement' => 'below', // below | inside
    'isPrimarySurface' => false,
    'i18n' => [],
])

@php
    $isInside = $placement === 'inside';
    $dropdownAlign = $position === 'end' ? 'bottom-right' : 'bottom-left';
    $parsedButtons = is_array($buttons)
        ? array_values(array_filter($buttons, static fn ($b) => is_array($b) && (!empty($b['label']) || !empty($b['title']) || !empty($b['icon']))))
        : [];
    $hasSlotContent = isset($slot) && $slot->isNotEmpty();
    $buttonsAria = $i18n['buttons_label'] ?? 'Quick actions';
@endphp

@if (count($parsedButtons) > 0 || $hasSlotContent)
    <div
        role="group"
        aria-label="{{ $buttonsAria }}"
        @class([
            'vibe-chat-buttons flex flex-wrap items-center gap-1.5',
            'vibe-chat-buttons-inside mt-2.5 pt-2.5 border-t ' . ($isPrimarySurface ? 'border-primary-foreground/20' : 'border-border/70') => $isInside,
            'vibe-chat-buttons-below w-full pt-1' => !$isInside,
        ])
    >
        @foreach ($parsedButtons as $btn)
            @php
                $btnLabel = (string) ($btn['label'] ?? $btn['title'] ?? '');
                $btnTitle = (string) ($btn['title'] ?? ($btnLabel ?: 'Action'));
                $btnAction = (string) ($btn['action'] ?? Str::slug($btnLabel ?: 'action'));
                $btnPayload = $btn['payload'] ?? null;
                $btnType = (string) ($btn['type'] ?? 'button'); // button | pill | icon | dropdown | link
                $rawVariant = (string) ($btn['variant'] ?? 'secondary');
                // Follow Vibe UI rules: map outline to secondary
                $btnVariant = match ($rawVariant) {
                    'outline', 'default' => 'secondary',
                    'danger' => 'destructive',
                    'primary', 'secondary', 'ghost', 'surface', 'destructive', 'success', 'warning', 'info', 'link' => $rawVariant,
                    default => 'secondary',
                };
                $rawSize = (string) ($btn['size'] ?? 'xs');
                $btnSize = $btnType === 'icon'
                    ? (str_starts_with($rawSize, 'icon-') ? $rawSize : 'icon-xs')
                    : $rawSize;
                $btnClass = trim(($btnType === 'pill' ? 'rounded-full ' : '') . (string) ($btn['class'] ?? ''));
                $btnHref = !empty($btn['href']) ? (string) $btn['href'] : null;
                $btnTarget = !empty($btn['target']) ? (string) $btn['target'] : null;
                $btnIcon = $btn['icon'] ?? null;
                $btnDisabled = !empty($btn['disabled']);
                $btnLoading = $btn['loading'] ?? false;
                $btnItems = is_array($btn['items'] ?? null) ? array_values($btn['items']) : [];
            @endphp

            @if ($btnType === 'dropdown' && count($btnItems) > 0)
                <vibe:dropdown :keyboard="true" class="w-auto">
                    <x-slot:trigger>
                        <vibe:button
                            type="button"
                            :variant="$btnVariant"
                            :size="$btnSize"
                            :disabled="$btnDisabled"
                            :loading="$btnLoading"
                            :title="$btnTitle"
                            :aria-label="$btnTitle"
                            :class="$btnClass"
                        >
                            @if ($btnIcon)
                                <vibe:partials.chat-bubble-icon :name="$btnIcon" class="size-3.5 shrink-0" />
                            @endif
                            @if ($btnLabel !== '')
                                <span>{{ $btnLabel }}</span>
                            @endif
                            <vibe:partials.chat-bubble-icon name="chevron-down" class="size-3 shrink-0 opacity-75" />
                        </vibe:button>
                    </x-slot:trigger>

                    @php
                        $hasAnySubIcon = false;
                        foreach ($btnItems as $sCheck) {
                            if (!empty($sCheck['icon'])) {
                                $hasAnySubIcon = true;
                                break;
                            }
                        }
                    @endphp
                    <vibe:dropdown.content :align="$dropdownAlign" width="56">
                        @foreach ($btnItems as $sub)
                            @if (!empty($sub['separator']))
                                <vibe:dropdown.divider />
                            @else
                                @php
                                    $subLabel = (string) ($sub['label'] ?? 'Action');
                                    $subAction = (string) ($sub['action'] ?? Str::slug($subLabel));
                                    $subPayload = $sub['payload'] ?? null;
                                    $subHref = !empty($sub['href']) ? (string) $sub['href'] : null;
                                    $subIcon = $sub['icon'] ?? null;
                                    $subVariant = in_array($sub['variant'] ?? 'default', ['destructive', 'danger'], true) ? 'destructive' : 'default';
                                @endphp
                                @if ($subHref)
                                    <vibe:dropdown.item :href="$subHref" :variant="$subVariant" class="gap-2 text-xs">
                                        @if ($hasAnySubIcon)
                                            <span class="inline-flex size-3.5 items-center justify-center shrink-0 text-muted-foreground">
                                                @if ($subIcon)<vibe:partials.chat-bubble-icon :name="$subIcon" />@endif
                                            </span>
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
                                        @if ($hasAnySubIcon)
                                            <span class="inline-flex size-3.5 items-center justify-center shrink-0 {{ $subVariant === 'destructive' ? '' : 'text-muted-foreground' }}">
                                                @if ($subIcon)<vibe:partials.chat-bubble-icon :name="$subIcon" />@endif
                                            </span>
                                        @endif
                                        <span class="truncate">{{ $subLabel }}</span>
                                    </vibe:dropdown.item>
                                @endif
                            @endif
                        @endforeach
                    </vibe:dropdown.content>
                </vibe:dropdown>
            @elseif ($btnHref || $btnType === 'link')
                <vibe:button
                    :href="$btnHref ?? '#'"
                    :target="$btnTarget"
                    :variant="$btnVariant"
                    :size="$btnSize"
                    :disabled="$btnDisabled"
                    :title="$btnTitle"
                    :aria-label="$btnTitle"
                    :class="$btnClass"
                >
                    @if ($btnIcon)
                        <vibe:partials.chat-bubble-icon :name="$btnIcon" class="size-3.5 shrink-0" />
                    @endif
                    @if ($btnType !== 'icon' && $btnLabel !== '')
                        <span>{{ $btnLabel }}</span>
                    @endif
                </vibe:button>
            @else
                <vibe:button
                    type="button"
                    x-data="{}"
                    @click.stop="$el.dispatchEvent(new CustomEvent('vibe:chat-action', { bubbles: true, detail: { id: @js($id), action: @js($btnAction), payload: @js($btnPayload), item: @js($btn) } }))"
                    :variant="$btnVariant"
                    :size="$btnSize"
                    :disabled="$btnDisabled"
                    :loading="$btnLoading"
                    :title="$btnTitle"
                    :aria-label="$btnTitle"
                    :class="$btnClass"
                >
                    @if ($btnIcon)
                        <vibe:partials.chat-bubble-icon :name="$btnIcon" class="size-3.5 shrink-0" />
                    @endif
                    @if ($btnType !== 'icon' && $btnLabel !== '')
                        <span>{{ $btnLabel }}</span>
                    @endif
                </vibe:button>
            @endif
        @endforeach

        @if ($hasSlotContent)
            {{ $slot }}
        @endif
    </div>
@endif
