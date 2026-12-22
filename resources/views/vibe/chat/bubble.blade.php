@blaze

@aware([
    'align' => 'split',
])

@props([
    'id' => null,
    'position' => 'start', // start | end | left | right | incoming | outgoing
    'variant' => 'auto', // auto | default | primary | secondary | soft | bordered | minimal | info | success | warning | destructive
    'size' => 'md', // sm | md | lg
    'tail' => true,
    'grouped' => false,
    'avatar' => null, // string src or ['src' => ..., 'name' => ..., 'initials' => ..., 'indicator' => ..., 'color' => ...]
    'avatarSize' => 'sm', // xs | sm | md
    'showAvatar' => true,
    'name' => null,
    'role' => null,
    'time' => null,
    'edited' => false,
    'status' => null, // sending | sent | delivered | read | error
    'errorMessage' => null,
    'showStatusLabel' => true,
    'preserveWhitespace' => false,
    'rich' => false,
    'reply' => null, // ['author' => ..., 'text' => ..., 'time' => ..., 'image' => ..., 'attachment' => ..., 'id' => ..., 'href' => ...]
    'replyStyle' => 'inset', // inset | above | minimal
    'attachments' => [], // [['name' => ..., 'type' => ..., 'url' => ..., 'src' => ..., 'size' => ...]]
    'lightbox' => true,
    'reactions' => [], // [['emoji' => ..., 'count' => ..., 'active' => bool]]
    'copyable' => false,
    'editable' => false,
    'deletable' => false,
    'actionButtons' => [], // [['label' => ..., 'action' => ..., 'title' => ..., 'variant' => 'default'|'primary'|'destructive', 'type' => 'button'|'icon'|'dropdown'|'link', 'icon' => ..., 'items' => ..., 'payload' => ..., 'placement' => 'inline'|'menu', 'href' => ...]]
    'actionsVisibility' => 'hover', // hover | always
    'actionsLayout' => 'toolbar', // toolbar | dropdown | split | below
    'buttons' => [], // dynamic confirmation/CTA buttons array or named slot
    'buttonsPlacement' => 'below', // below | inside
    'wrapperClass' => null,
    'locale' => null,
])

@php
    $resolvedLocale = $locale ?: app()->getLocale();
    $rawI18n = trans('vibe/chat', [], $resolvedLocale);
    if (!is_array($rawI18n)) {
        $rawI18n = trans('vibe::vibe/chat', [], $resolvedLocale);
    }
    $i18n = is_array($rawI18n) ? $rawI18n : [];

    $normalizedPosition = in_array($position, ['end', 'right', 'outgoing'], true) ? 'end' : 'start';
    $rowPositionClass = $normalizedPosition === 'end' ? 'vibe-chat-row-end' : 'vibe-chat-row-start';

    $resolvedVariant = $variant === 'auto'
        ? ($normalizedPosition === 'end' ? 'primary' : 'secondary')
        : $variant;

    $variantClasses = match ($resolvedVariant) {
        'primary' => 'bg-primary text-primary-foreground shadow-2xs',
        'secondary' => 'bg-secondary text-secondary-foreground border border-border/50',
        'soft' => 'bg-primary/10 text-foreground border border-primary/20',
        'bordered' => 'bg-background text-foreground border border-border',
        'minimal' => 'vibe-chat-bubble-minimal bg-transparent text-foreground border border-transparent px-0 py-0.5 shadow-none',
        'info' => 'bg-info/15 text-foreground border border-info/25',
        'success' => 'bg-success/15 text-foreground border border-success/25',
        'warning' => 'bg-warning/15 text-foreground border border-warning/25',
        'destructive', 'danger' => 'bg-destructive/15 text-destructive border border-destructive/25',
        default => 'bg-card text-card-foreground border border-border shadow-2xs',
    };

    $sizeClasses = match ($size) {
        'sm' => 'px-3 py-1.5 text-xs',
        'lg' => 'px-4 py-3 text-sm sm:text-base',
        default => 'px-3.5 py-2.5 text-sm',
    };

    $avatarSpacerSize = match ($avatarSize) {
        'xs' => 'size-6',
        'md' => 'size-10',
        default => 'size-8',
    };

    $tailClass = $tail && $resolvedVariant !== 'minimal' ? 'vibe-chat-bubble-tail' : '';
    $radiusClasses = $resolvedVariant === 'minimal'
        ? ''
        : ($tail
            ? ($align === 'right' || ($align !== 'left' && $normalizedPosition === 'end')
                ? 'rounded-2xl rounded-tr-xs'
                : 'rounded-2xl rounded-tl-xs')
            : 'rounded-2xl');
    $colTokens = [];
    $rowTokens = [];
    $bubbleTokens = [];
    foreach (preg_split('/\s+/', trim((string) $attributes->get('class', '')), -1, PREG_SPLIT_NO_EMPTY) as $token) {
        $base = ltrim(preg_replace('/^(?:[a-z0-9-]+:)+/i', '', $token), '!');
        if (preg_match('/^(?:max-w-|min-w-|w-)/', $base)) {
            $colTokens[] = $token;
        } elseif (preg_match('/^-?(?:m|mx|my|mt|mr|mb|ml|ms|me)-/', $base)) {
            $rowTokens[] = $token;
        } else {
            $bubbleTokens[] = $token;
        }
    }
    $hasCustomMaxWidth = collect($colTokens)->contains(
        fn ($t) => str_starts_with(ltrim(preg_replace('/^(?:[a-z0-9-]+:)+/i', '', $t), '!'), 'max-w-'),
    );
    $colClasses = trim(($hasCustomMaxWidth ? '' : 'max-w-[85%] sm:max-w-[75%] ') . implode(' ', $colTokens));
    $wrapperAttrBag = new \Illuminate\View\ComponentAttributeBag([
        'class' => trim(implode(' ', $rowTokens) . ' ' . ($wrapperClass ?? '')),
    ]);
    $bubbleAttrBag = new \Illuminate\View\ComponentAttributeBag([
        'class' => implode(' ', $bubbleTokens),
    ]);
    $isPrimarySurface = $resolvedVariant === 'primary';

    $hasCustomAvatar = isset($avatarSlot) && $avatarSlot->isNotEmpty();
    $avatarCfg = is_array($avatar) ? $avatar : ($avatar ? ['src' => (string) $avatar] : []);
    $avatarSrc = $avatarCfg['src'] ?? null;
    $avatarName = $avatarCfg['name'] ?? $name;
    $avatarInitials = $avatarCfg['initials'] ?? null;
    $avatarIndicator = $avatarCfg['indicator'] ?? null;
    $avatarColor = $avatarCfg['color'] ?? 'auto';
    $shouldRenderAvatar = !$grouped && ($hasCustomAvatar || $showAvatar) && ($hasCustomAvatar || $avatarSrc || $avatarName || $avatarInitials);

    $parsedAttachments = is_array($attachments) ? array_values($attachments) : [];
    $imageLightboxItems = [];
    $imageIndexMap = [];
    foreach ($parsedAttachments as $idx => $att) {
        $src = $att['src'] ?? $att['url'] ?? '';
        $type = strtolower((string) ($att['type'] ?? $att['mime'] ?? ''));
        $ext = strtolower(pathinfo((string) ($att['name'] ?? ''), PATHINFO_EXTENSION));
        $isImg = $src !== '' && (str_starts_with($type, 'image/') || in_array($ext, ['png', 'jpg', 'jpeg', 'gif', 'webp', 'avif', 'svg'], true));
        if ($isImg) {
            $imageIndexMap[$idx] = count($imageLightboxItems);
            $imageLightboxItems[] = [
                'src' => $src,
                'alt' => (string) ($att['name'] ?? 'Image attachment'),
                'caption' => !empty($att['size']) ? ($att['name'] ?? '') . ' (' . $att['size'] . ')' : ($att['name'] ?? ''),
            ];
        }
    }

    $hasHeaderSlot = isset($header) && $header->isNotEmpty();
    $hasReplySlot = isset($replySlot) && $replySlot->isNotEmpty();
    $hasReply = $hasReplySlot || (is_array($reply) && !empty($reply));
    $resolvedReplyStyle = in_array($replyStyle, ['inset', 'above', 'minimal'], true) ? $replyStyle : 'inset';
    $hasAttachmentsSlot = isset($attachmentsSlot) && $attachmentsSlot->isNotEmpty();
    $hasExtrasSlot = isset($extras) && $extras->isNotEmpty();
    $hasFooterSlot = isset($footer) && $footer->isNotEmpty();
    $hasActionsSlot = isset($actions) && $actions->isNotEmpty();
    $parsedActionButtons = is_array($actionButtons)
        ? array_values(array_filter($actionButtons, static fn ($b) => is_array($b) && (!empty($b['label']) || !empty($b['title']) || !empty($b['icon']))))
        : [];
    $hasBuiltInActions = (bool) $copyable || (bool) $editable || (bool) $deletable || count($parsedActionButtons) > 0;
    $hasAnyActions = $hasBuiltInActions || $hasActionsSlot;
    $resolvedActionsLayout = in_array($actionsLayout, ['toolbar', 'dropdown', 'split', 'below'], true) ? $actionsLayout : 'toolbar';

    $isButtonsSlot = $buttons instanceof \Illuminate\View\ComponentSlot;
    $hasButtonsSlot = $isButtonsSlot && $buttons->isNotEmpty();
    $hasExtraButtonsSlot = isset($buttonsSlot) && $buttonsSlot->isNotEmpty();
    $parsedButtons = !$isButtonsSlot && is_array($buttons)
        ? array_values(array_filter($buttons, static fn ($b) => is_array($b) && (!empty($b['label']) || !empty($b['title']) || !empty($b['icon']))))
        : [];
    $hasAnyButtons = count($parsedButtons) > 0 || $hasButtonsSlot || $hasExtraButtonsSlot;
    $resolvedButtonsPlacement = $buttonsPlacement === 'inside' ? 'inside' : 'below';

    $plainMessageText = trim(strip_tags((string) $slot));
    $actionsVisibilityClass = $actionsVisibility === 'always'
        ? 'opacity-100'
        : 'opacity-0 group-hover/chatrow:opacity-100 focus-within:opacity-100';
    $statusLabel = $status ? ($i18n['status'][$status] ?? ucfirst((string) $status)) : null;
    $resolvedErrorText = ($status === 'error' && is_string($errorMessage) && trim($errorMessage) !== '')
        ? trim($errorMessage)
        : $statusLabel;
    $hasBuiltInFooter = ($grouped && $time) || $edited || $status;
    $editedLabel = is_string($edited) && $edited !== '' ? $edited : ($i18n['edited'] ?? 'Edited');

    $formatFileExt = static function (array $att): string {
        $nameExt = strtoupper(pathinfo((string) ($att['name'] ?? ''), PATHINFO_EXTENSION));
        if ($nameExt !== '') {
            return substr($nameExt, 0, 4);
        }
        $mime = (string) ($att['type'] ?? $att['mime'] ?? '');
        if (str_contains($mime, '/')) {
            return strtoupper(substr(explode('/', $mime)[1] ?? 'FILE', 0, 4));
        }
        return 'FILE';
    };
@endphp

@if ($lightbox && count($imageLightboxItems) > 0)
    @pushOnce('head', 'vibe-image-lightbox-js')
        @vite(['resources/js/vibe/image-lightbox.js'])
    @endPushOnce
    @pushOnce('body', 'vibe-image-lightbox')
        <vibe:image.lightbox />
    @endPushOnce
@endif

<div
    @if ($id) id="{{ $id }}" @endif
    {{ $attributes->except(['class']) }}
    {{ $wrapperAttrBag->twMerge(['class' => "vibe-chat-row {$rowPositionClass} group/chatrow flex items-start gap-2.5 w-full"]) }}
>
    @if ($shouldRenderAvatar)
        <div class="vibe-chat-avatar shrink-0 mt-0.5">
            @if ($hasCustomAvatar)
                {{ $avatarSlot }}
            @else
                <vibe:avatar
                    :src="$avatarSrc"
                    :name="$avatarName"
                    :initials="$avatarInitials"
                    :size="$avatarSize"
                    :indicator="$avatarIndicator"
                    :color="$avatarColor"
                />
            @endif
        </div>
    @elseif ($grouped && $showAvatar)
        <span class="vibe-chat-avatar-spacer {{ $avatarSpacerSize }} shrink-0" aria-hidden="true"></span>
    @endif

    <div class="vibe-chat-col flex flex-col gap-1 min-w-0 {{ $colClasses }}">
        @if (!$grouped && ($hasHeaderSlot || $name || $role || $time))
            <div class="vibe-chat-meta flex items-center flex-wrap gap-1.5 px-1 text-xs">
                @if ($hasHeaderSlot)
                    {{ $header }}
                @else
                    @if ($name)
                        <span class="font-semibold text-foreground">{{ $name }}</span>
                    @endif
                    @if ($role)
                        <vibe:badge variant="secondary" size="xs">{{ $role }}</vibe:badge>
                    @endif
                    @if ($time)
                        <span class="text-[11px] text-muted-foreground tabular-nums">{{ $time }}</span>
                    @endif
                @endif
            </div>
        @endif

        @if ($hasReply && $resolvedReplyStyle === 'above')
            <vibe:partials.chat-bubble-reply
                :reply="$reply"
                replyStyle="above"
                :isPrimarySurface="$isPrimarySurface"
                :position="$normalizedPosition"
                :i18n="$i18n"
            >
                @if ($hasReplySlot)
                    {{ $replySlot }}
                @endif
            </vibe:partials.chat-bubble-reply>
        @endif

        <div class="vibe-chat-bubble-row flex items-start gap-1.5 max-w-full">
            <div {{ $bubbleAttrBag->twMerge(['class' => trim("vibe-chat-bubble relative min-w-0 leading-relaxed transition-colors {$radiusClasses} {$sizeClasses} {$variantClasses} {$tailClass}")]) }}>
                {{-- Optional Reply Quote --}}
                @if ($hasReply && $resolvedReplyStyle !== 'above')
                    <vibe:partials.chat-bubble-reply
                        :reply="$reply"
                        :replyStyle="$resolvedReplyStyle"
                        :isPrimarySurface="$isPrimarySurface"
                        :position="$normalizedPosition"
                        :i18n="$i18n"
                    >
                        @if ($hasReplySlot)
                            {{ $replySlot }}
                        @endif
                    </vibe:partials.chat-bubble-reply>
                @endif

                {{-- Message Text / Custom Body --}}
                @if ($slot->isNotEmpty())
                    @if ($rich)
                        <div class="vibe-chat-text wrap-anywhere vibe-chat-rich">{!! \Teknovate\VibeUi\Support\ChatRichFormatter::format((string) $slot) !!}</div>
                    @elseif ($preserveWhitespace)
                        <div class="vibe-chat-text wrap-anywhere whitespace-pre-wrap">{{ $slot }}</div>
                    @else
                        <div class="vibe-chat-text wrap-anywhere whitespace-pre-wrap">{{ new \Illuminate\Support\HtmlString(trim((string) $slot)) }}</div>
                    @endif
                @endif

                {{-- Attachments Strip (Uniform size-16 rounded-xl tiles + Lightbox zoom) --}}
                @if ($hasAttachmentsSlot)
                    <div class="vibe-chat-attachments mt-2 flex flex-wrap items-center gap-2">
                        {{ $attachmentsSlot }}
                    </div>
                @elseif (count($parsedAttachments) > 0)
                    <div class="vibe-chat-attachments mt-2 flex flex-wrap items-center gap-2">
                        @foreach ($parsedAttachments as $attIdx => $att)
                            @php
                                $attName = (string) ($att['name'] ?? 'attachment');
                                $attSize = (string) ($att['size'] ?? '');
                                $imgIdx = $imageIndexMap[$attIdx] ?? null;
                                $attSrc = (string) ($att['src'] ?? $att['url'] ?? '');
                                $ext = $formatFileExt($att);
                            @endphp
                            @if ($imgIdx !== null && $attSrc !== '')
                                <div class="size-16 rounded-xl border border-border bg-muted overflow-hidden shadow-2xs shrink-0">
                                    @if ($lightbox)
                                        <button
                                            type="button"
                                            x-data="{}"
                                            @click.stop="
                                                const store = window.Alpine?.store ? window.Alpine.store('vibeImageLightbox') : window.VibeImageLightbox;
                                                const items = @js($imageLightboxItems);
                                                if (store) {
                                                    items.length <= 1 && typeof store.openStandalone === 'function'
                                                        ? store.openStandalone(items[0])
                                                        : store.openWithItems?.(items, {{ $imgIdx }});
                                                }
                                            "
                                            aria-label="{{ str_replace(':name', $attName, $i18n['preview_image_aria'] ?? 'Preview attachment :name') }}"
                                            title="{{ $attName }}"
                                            class="block size-full cursor-zoom-in focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                        >
                                            <img src="{{ $attSrc }}" alt="{{ $attName }}" loading="lazy" decoding="async" class="size-full object-cover transition-transform duration-150 hover:scale-105" />
                                        </button>
                                    @else
                                        <img src="{{ $attSrc }}" alt="{{ $attName }}" loading="lazy" decoding="async" class="size-full object-cover" />
                                    @endif
                                </div>
                            @else
                                <div
                                    class="size-16 rounded-xl border border-border bg-background/95 text-foreground overflow-hidden shadow-2xs p-1.5 flex flex-col justify-between text-left shrink-0 select-none"
                                    title="{{ $attSize !== '' ? "{$attName} ({$attSize})" : $attName }}"
                                >
                                    <div class="flex items-center gap-1 min-w-0">
                                        <div class="size-5 rounded-md bg-muted border border-border/80 flex items-center justify-center shrink-0 text-muted-foreground">
                                            <svg class="size-3" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                                <polyline points="14 2 14 8 20 8" />
                                            </svg>
                                        </div>
                                        <span class="text-[9px] font-bold leading-none tracking-tight uppercase text-muted-foreground truncate">{{ $ext }}</span>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[10px] font-medium text-foreground leading-tight truncate">{{ $attName }}</p>
                                        @if ($attSize !== '')
                                            <p class="text-[9px] text-muted-foreground leading-tight truncate tabular-nums mt-0.5">{{ $attSize }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif

                {{-- Inside Dynamic Buttons (e.g. AI Confirm / Reject / Dropdown Actions) --}}
                @if ($hasAnyButtons && $resolvedButtonsPlacement === 'inside')
                    <vibe:partials.chat-bubble-buttons
                        :id="$id"
                        :position="$normalizedPosition"
                        :buttons="$parsedButtons"
                        placement="inside"
                        :isPrimarySurface="$isPrimarySurface"
                        :i18n="$i18n"
                    >
                        @if ($hasButtonsSlot)
                            {{ $buttons }}
                        @endif
                        @if ($hasExtraButtonsSlot)
                            {{ $buttonsSlot }}
                        @endif
                    </vibe:partials.chat-bubble-buttons>
                @endif
            </div>

            @if ($hasAnyActions && $resolvedActionsLayout !== 'below')
                <vibe:partials.chat-bubble-actions
                    :id="$id"
                    :plainText="$plainMessageText"
                    :position="$normalizedPosition"
                    :copyable="$copyable"
                    :editable="$editable"
                    :deletable="$deletable"
                    :actionButtons="$parsedActionButtons"
                    :layout="$resolvedActionsLayout"
                    :visibilityClass="$actionsVisibilityClass"
                    :i18n="$i18n"
                >
                    @if ($hasActionsSlot)
                        <x-slot:customSlot>{{ $actions }}</x-slot:customSlot>
                    @endif
                </vibe:partials.chat-bubble-actions>
            @endif
        </div>

        @if ($hasAnyActions && $resolvedActionsLayout === 'below')
            <vibe:partials.chat-bubble-actions
                :id="$id"
                :plainText="$plainMessageText"
                :position="$normalizedPosition"
                :copyable="$copyable"
                :editable="$editable"
                :deletable="$deletable"
                :actionButtons="$parsedActionButtons"
                layout="below"
                :visibilityClass="$actionsVisibilityClass"
                :i18n="$i18n"
            >
                @if ($hasActionsSlot)
                    <x-slot:customSlot>{{ $actions }}</x-slot:customSlot>
                @endif
            </vibe:partials.chat-bubble-actions>
        @endif

        @if ($hasAnyButtons && $resolvedButtonsPlacement !== 'inside')
            <vibe:partials.chat-bubble-buttons
                :id="$id"
                :position="$normalizedPosition"
                :buttons="$parsedButtons"
                placement="below"
                :isPrimarySurface="$isPrimarySurface"
                :i18n="$i18n"
            >
                @if ($hasButtonsSlot)
                    {{ $buttons }}
                @endif
                @if ($hasExtraButtonsSlot)
                    {{ $buttonsSlot }}
                @endif
            </vibe:partials.chat-bubble-buttons>
        @endif

        {{-- Reactions Row --}}
        @if (is_array($reactions) && count($reactions) > 0)
            <div class="vibe-chat-reactions flex flex-wrap items-center gap-1 px-0.5">
                @foreach ($reactions as $rx)
                    @php
                        $emoji = (string) ($rx['emoji'] ?? '');
                        $count = (int) ($rx['count'] ?? 1);
                        $isActive = (bool) ($rx['active'] ?? false);
                        $rxLabel = str_replace([':emoji', ':count'], [$emoji, (string) $count], $i18n['react_aria'] ?? 'React with :emoji (:count)');
                    @endphp
                    <button
                        type="button"
                        x-data="{ active: @js($isActive), count: @js($count) }"
                        :aria-pressed="active ? 'true' : 'false'"
                        aria-label="{{ $rxLabel }}"
                        :aria-label="(@js($i18n['react_aria'] ?? 'React with :emoji (:count)')).replace(':emoji', @js($emoji)).replace(':count', String(count))"
                        @click="
                            active = !active;
                            count = Math.max(0, count + (active ? 1 : -1));
                            $el.dispatchEvent(new CustomEvent('vibe:chat-reaction', { bubbles: true, detail: { emoji: @js($emoji), active, count } }));
                        "
                        class="inline-flex items-center justify-center gap-1 h-6 min-w-6 px-2 rounded-full border text-[11px] font-medium transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        :class="active
                            ? 'bg-primary/12 border-primary/35 text-primary'
                            : 'bg-card border-border text-muted-foreground hover:text-foreground hover:bg-muted/60'"
                    >
                        <span aria-hidden="true">{{ $emoji }}</span>
                        <span class="tabular-nums text-[10px]" x-text="count">{{ $count }}</span>
                    </button>
                @endforeach
            </div>
        @endif

        {{-- Structured Extras Slot (Product recommendation cards, entity chips, tables) --}}
        @if ($hasExtrasSlot)
            <div class="vibe-chat-extras w-full flex flex-col gap-2 mt-0.5">
                {{ $extras }}
            </div>
        @endif

        {{-- Footer / Delivery Status, Retry & Custom Footer Bar --}}
        @if ($hasFooterSlot || $hasBuiltInFooter)
            <div class="vibe-chat-status w-full flex flex-wrap items-center gap-x-2 gap-y-1 px-1 text-[11px] text-muted-foreground">
                @if ($grouped && $time)
                    <span class="tabular-nums">{{ $time }}</span>
                @endif
                @if ($edited)
                    <span>{{ $editedLabel }}</span>
                @endif
                @if ($status)
                    <span class="inline-flex items-center gap-1 {{ $status === 'error' ? 'text-destructive font-medium' : ($status === 'read' ? 'text-info' : '') }}">
                        @if ($status === 'sending')
                            <svg class="size-3.5 shrink-0 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle class="opacity-25" cx="12" cy="12" r="10" />
                                <path d="M12 2a10 10 0 0 1 10 10" />
                            </svg>
                        @elseif ($status === 'sent')
                            <svg class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 6 9 17l-5-5" />
                            </svg>
                        @elseif ($status === 'delivered' || $status === 'read')
                            <svg class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M18 6 7 17l-5-5" />
                                <path d="m22 10-7.5 7.5L13 16" />
                            </svg>
                        @elseif ($status === 'error')
                            <svg class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9.5" />
                                <line x1="12" y1="7.5" x2="12" y2="12.75" />
                                <circle cx="12" cy="16.25" r="1.15" fill="currentColor" stroke="none" />
                            </svg>
                        @endif
                        @if ($status === 'error')
                            <span>{{ $resolvedErrorText }}</span>
                            <button
                                type="button"
                                x-data="{}"
                                @click="$el.dispatchEvent(new CustomEvent('vibe:chat-retry', { bubbles: true, detail: { id: @js($id) } }))"
                                class="underline underline-offset-2 hover:text-destructive/80 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded"
                            >
                                {{ $i18n['retry_send'] ?? 'Retry sending' }}
                            </button>
                        @elseif ($showStatusLabel)
                            <span>{{ $statusLabel }}</span>
                        @else
                            <span class="sr-only">{{ $statusLabel }}</span>
                        @endif
                    </span>
                @endif
                @if ($hasFooterSlot)
                    <div class="vibe-chat-footer-custom flex flex-wrap items-center gap-1.5">{{ $footer }}</div>
                @endif
            </div>
        @endif
    </div>
</div>
