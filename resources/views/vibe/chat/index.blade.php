@blaze

@props([
    'id' => null,
    'align' => 'split', // split, left, right
    'gap' => 'md', // sm, md, lg
    'autoScroll' => false,
    'label' => null,
    'emptyTitle' => null,
    'emptyDescription' => null,
    'surface' => false,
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
    $isFramed = $surface || $hasHeader || $hasComposer || $hasFooter;
    $hasEmptySlot = isset($empty) && $empty->isNotEmpty();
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
    x-data="typeof window.vibeChat === 'function' ? window.vibeChat({ autoScroll: @js((bool) $autoScroll), i18n: @js($i18n) }) : {
        init() {
            var self = this;
            var bindChat = function () {
                if (typeof window.vibeChat === 'function') {
                    clearInterval(timer);
                    if (window.Alpine && typeof window.Alpine.initTree === 'function' && self.$el) {
                        var el = self.$el;
                        if (typeof window.Alpine.destroyTree === 'function') {
                            try { window.Alpine.destroyTree(el); } catch (e) {}
                        }
                        delete el._x_dataStack;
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
        copyMessage() {},
    }"
    {{ $attributes->twMerge(['class' => trim('vibe-chat w-full ' . ($isFramed ? 'vibe-chat-surface flex flex-col border border-border bg-card text-card-foreground shadow-2xs overflow-hidden' : ''))]) }}
>
    @if ($hasHeader)
        <div class="vibe-chat-header px-4 py-3 border-b border-border/80 bg-muted/25 flex items-center justify-between gap-3">
            {{ $header }}
        </div>
    @endif

    <div
        x-ref="log"
        role="log"
        aria-live="polite"
        aria-relevant="additions text"
        aria-label="{{ $resolvedLabel }}"
        class="vibe-chat-log {{ $alignClass }} flex flex-col {{ $gapClass }} {{ $isFramed ? 'p-4 overflow-y-auto scrollbar' : '' }}"
    >
        @if ($slot->isNotEmpty())
            {{ $slot }}
        @elseif ($hasEmptySlot)
            {{ $empty }}
        @else
            <vibe:empty variant="dashed" size="sm" :title="$resolvedEmptyTitle" :description="$resolvedEmptyDesc" />
        @endif
    </div>

    @if ($hasComposer)
        <div class="vibe-chat-composer p-3 sm:p-4 border-t border-border/80 bg-background/60">
            {{ $composer }}
        </div>
    @endif

    @if ($hasFooter)
        <div class="vibe-chat-footer px-4 py-2.5 border-t border-border/80 bg-muted/20 text-xs text-muted-foreground">
            {{ $footer }}
        </div>
    @endif
</div>
