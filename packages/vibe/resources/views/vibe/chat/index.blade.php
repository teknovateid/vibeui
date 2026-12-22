@blaze

@props([
    'id' => null,
    'align' => 'split', // split, left, right
    'gap' => 'md', // sm, md, lg
    'autoScroll' => false,
    'fullHeight' => false,
    'label' => null,
    'emptyTitle' => null,
    'emptyDescription' => null,
    'surface' => null, // null = auto when header/composer/footer exist; true/false forces card frame
    'headerVariant' => 'default', // default | transparent | glass | muted
    'composerVariant' => 'default', // default | transparent | floating | glass | muted
    'footerVariant' => 'default', // default | transparent | glass | muted
    'locale' => null,
])

@php
    $chatId = $id ?? 'vibe-chat-' . Str::random(8);
    $resolvedLocale = $locale ?: app()->getLocale();
    $rawI18n = trans('vibe/chat', [], $resolvedLocale);
    if (!is_array($rawI18n)) {
        $rawI18n = trans('vibe::vibe/chat', [], $resolvedLocale);
    }
    $i18n = is_array($rawI18n) ? $rawI18n : [];

    $alignClass = match ($align) {
        'left' => 'vibe-chat-left',
        'right' => 'vibe-chat-right',
        default => 'vibe-chat-split',
    };

    $gapClass = match ($gap) {
        'sm' => 'gap-2',
        'lg' => 'gap-5',
        default => 'gap-3.5',
    };

    $resolvedLabel = $label ?? ($i18n['thread_label'] ?? 'Conversation messages');
    $resolvedEmptyTitle = $emptyTitle ?? ($i18n['empty_title'] ?? 'No messages yet');
    $resolvedEmptyDesc = $emptyDescription ?? ($i18n['empty_desc'] ?? 'Start the conversation by sending a message below.');

    $hasHeader = isset($header) && $header->isNotEmpty();
    $hasComposer = isset($composer) && $composer->isNotEmpty();
    $hasFooter = isset($footer) && $footer->isNotEmpty();
    $slotHtml = (string) $slot;
    $hasComposedParts = $slot->isNotEmpty()
        && preg_match('/(?<=^|[\s"\'])vibe-chat-(?:header|content|footer)(?=[\s"\']|$)/', $slotHtml) === 1;
    $isFramed = $surface === null ? ($hasHeader || $hasComposer || $hasFooter || $hasComposedParts) : (bool) $surface;
    $hasEmptySlot = isset($empty) && $empty->isNotEmpty();

    $headerPaddingClass = $headerVariant === 'floating' ? 'px-3.5 py-2.5' : 'px-4 py-3';
    $headerRoundingClass = ($isFramed && $headerVariant !== 'floating') ? 'rounded-t-[inherit]' : '';
    $headerVariantClasses = match ($headerVariant) {
        'transparent' => 'border-b-0 bg-transparent',
        'floating' => $isFramed
            ? 'vibe-chat-header-floating absolute inset-x-3 top-3 z-20 rounded-xl border border-border/75 bg-card/85 backdrop-blur-md shadow-md shadow-black/15'
            : 'vibe-chat-header-floating absolute inset-x-3 top-3 z-20 rounded-xl border border-border/75 bg-background/85 backdrop-blur-md shadow-md shadow-black/15',
        'glass' => 'border-b border-border/50 bg-background/55 backdrop-blur-md',
        'muted' => 'border-b border-border/75 bg-muted/40',
        default => 'border-b border-border/80 bg-muted/25',
    };

    $composerPositionClass = $composerVariant === 'floating' ? '' : 'relative';
    $composerVariantClasses = match ($composerVariant) {
        'transparent' => 'border-t-0 bg-transparent',
        'floating' => $isFramed
            ? 'vibe-chat-composer-floating absolute inset-x-0 bottom-0 border-t-0 pt-8 pointer-events-none [&>*]:pointer-events-auto bg-linear-to-t from-card via-card/85 to-transparent'
            : 'vibe-chat-composer-floating absolute inset-x-0 bottom-0 border-t-0 pt-8 pointer-events-none [&>*]:pointer-events-auto bg-linear-to-t from-background via-background/85 to-transparent',
        'glass' => 'border-t border-border/50 bg-background/55 backdrop-blur-md',
        'muted' => 'border-t border-border/75 bg-muted/30',
        default => 'border-t border-border/80 bg-background/60',
    };

    $footerPositionClass = $footerVariant === 'floating' ? 'vibe-chat-footer-floating absolute inset-x-0 bottom-0 z-20' : '';
    $footerVariantClasses = match ($footerVariant) {
        'transparent' => 'border-t-0 bg-transparent',
        'floating' => $isFramed
            ? 'border-t-0 pt-6 pointer-events-none [&>*]:pointer-events-auto bg-linear-to-t from-card via-card/85 to-transparent'
            : 'border-t-0 pt-6 pointer-events-none [&>*]:pointer-events-auto bg-linear-to-t from-background via-background/85 to-transparent',
        'glass' => 'border-t border-border/50 bg-background/55 backdrop-blur-md',
        'muted' => 'border-t border-border/75 bg-muted/35',
        default => 'border-t border-border/80 bg-muted/20',
    };

    $rawChatClass = trim((string) $attributes->get('class', ''));
    $hasBoundedHeight = (bool) $fullHeight
        || ($rawChatClass !== '' && preg_match('/(?<=^|\s)(?:[a-zA-Z0-9\-_:]+:)?!?(?:(?:max-)?h-(?!auto\b|fit\b|min\b|max\b)\S+|flex-1|grow)(?=\s|$)/', $rawChatClass));
    $useFlexShell = $isFramed || $fullHeight || $hasBoundedHeight || $hasComposedParts;

    $rootClasses = trim(implode(' ', array_filter([
        'vibe-chat relative w-full',
        $useFlexShell ? 'flex flex-col' : '',
        $fullHeight ? 'vibe-chat-full-height h-full min-h-0' : '',
        ($hasBoundedHeight && !$fullHeight) ? 'vibe-chat-bounded min-h-0' : '',
        $isFramed ? 'vibe-chat-surface border border-border bg-card text-card-foreground shadow-2xs overflow-visible' : '',
    ])));
@endphp

@pushOnce('head', 'vibe-chat-scripts')
    @vite(['resources/js/vibe/chat.js'])
    <script>
        window.VibeChatI18n = @js($i18n);
    </script>
@endPushOnce

<div
    id="{{ $chatId }}"
    vibe:chat="{{ $chatId }}"
    x-data="typeof window.vibeChat === 'function' ? window.vibeChat({ id: @js($chatId), autoScroll: @js((bool) $autoScroll), i18n: @js($i18n) }) : {
        ready: false,
        init() {
            var self = this;
            var bound = false;
            var bindChat = function () {
                if (bound) return;
                if (typeof window.vibeChat === 'function') {
                    bound = true;
                    clearInterval(timer);
                    if (window.Alpine && typeof window.Alpine.initTree === 'function' && self.$el) {
                        var el = self.$el;
                        if (typeof window.Alpine.destroyTree === 'function') {
                            try { window.Alpine.destroyTree(el); } catch (e) {}
                        }
                        delete el._x_dataStack;
                        el.querySelectorAll('[x-data]').forEach(function (child) {
                            delete child._x_dataStack;
                        });
                        window.Alpine.initTree(el);
                    }
                }
            };
            window.addEventListener('vibe-chat-ready', bindChat, { once: true });
            var timer = setInterval(function () {
                if (typeof window.vibeChat === 'function') bindChat();
            }, 25);
            setTimeout(function () { clearInterval(timer); }, 3000);
        },
        scrollToBottom() {},
        openAttachmentLightbox() {},
        toggleReaction() {},
        retryMessage() {},
        editMessage() {},
        deleteMessage() {},
        triggerAction() {},
        copyMessage() {},
        addOptimisticMessage() {},
        clearOptimisticMessages() {},
    }"
    :class="{ 'vibe-chat-ready': ready }"
    {{ $attributes->twMerge(['class' => $rootClasses]) }}
>
    @if ($hasHeader)
        <div class="{{ preg_replace('/\s+/', ' ', trim("vibe-chat-header shrink-0 {$headerPaddingClass} {$headerVariantClasses} {$headerRoundingClass} flex items-center justify-between gap-3")) }}">
            {{ $header }}
        </div>
    @endif

    @if ($hasComposedParts)
        {{ $slot }}
    @else
        <div
            x-ref="log"
            role="log"
            aria-live="polite"
            aria-relevant="additions text"
            aria-label="{{ $resolvedLabel }}"
            class="vibe-chat-log {{ $alignClass }} flex flex-col {{ $gapClass }} {{ $isFramed ? trim('p-4 flex-1 min-h-0 overflow-y-auto overflow-x-hidden scrollbar ' . (!$hasHeader ? 'rounded-t-[inherit]' : '') . ((!$hasComposer && !$hasFooter) ? ' rounded-b-[inherit]' : '')) : ($useFlexShell ? 'flex-1 min-h-0 overflow-y-auto overflow-x-hidden scrollbar' : '') }}"
        >
            @if ($slot->isNotEmpty())
                {{ $slot }}
            @elseif ($hasEmptySlot)
                {{ $empty }}
            @else
                <vibe:empty variant="dashed" size="sm" :title="$resolvedEmptyTitle" :description="$resolvedEmptyDesc" />
            @endif

            <div x-ref="optimistic" wire:ignore class="vibe-chat-optimistic-layer flex flex-col {{ $gapClass }} empty:hidden"></div>
        </div>
    @endif

    @if ($hasComposer)
        <div class="{{ preg_replace('/\s+/', ' ', trim("vibe-chat-composer {$composerPositionClass} z-20 shrink-0 p-3 sm:p-4 {$composerVariantClasses} " . ($isFramed && !$hasFooter ? 'rounded-b-[inherit]' : ''))) }}">
            {{ $composer }}
        </div>
    @endif

    @if ($hasFooter)
        <div class="{{ preg_replace('/\s+/', ' ', trim("vibe-chat-footer {$footerPositionClass} shrink-0 px-4 py-2.5 {$footerVariantClasses} " . ($isFramed ? 'rounded-b-[inherit]' : '') . ' text-xs text-muted-foreground')) }}">
            {{ $footer }}
        </div>
    @endif
</div>
