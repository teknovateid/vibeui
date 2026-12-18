@blaze

@props([
    'reply' => null,
    'replyStyle' => 'inset', // inset | above | minimal
    'isPrimarySurface' => false,
    'position' => 'start',
    'i18n' => [],
])

@php
    $cfg = is_array($reply) ? $reply : [];
    $author = trim((string) ($cfg['author'] ?? ''));
    $text = trim((string) ($cfg['text'] ?? ''));
    $time = trim((string) ($cfg['time'] ?? ''));
    $image = trim((string) ($cfg['image'] ?? $cfg['thumb'] ?? ''));
    $attachment = trim((string) ($cfg['attachment'] ?? ''));
    $targetId = trim((string) ($cfg['id'] ?? $cfg['targetId'] ?? ''));
    $href = trim((string) ($cfg['href'] ?? ''));
    $hasSlot = isset($slot) && $slot->isNotEmpty();
    $resolvedStyle = in_array($replyStyle, ['inset', 'above', 'minimal'], true) ? $replyStyle : 'inset';
    $isInteractive = $href !== '' || $targetId !== '';
    $replyingToLabel = $author !== ''
        ? str_replace(':author', $author, $i18n['reply_to'] ?? 'Replying to :author')
        : '';

    $insetTone = $isPrimarySurface
        ? 'bg-primary-foreground/8 ring-1 ring-inset ring-primary-foreground/15 text-primary-foreground' . ($isInteractive ? ' hover:bg-primary-foreground/14' : '')
        : 'bg-background/75 dark:bg-background/45 ring-1 ring-inset ring-border/75 text-foreground' . ($isInteractive ? ' hover:bg-background/95' : '');

    $accentTone = $isPrimarySurface ? 'bg-primary-foreground/65' : 'bg-primary';
@endphp

@if ($resolvedStyle === 'above')
    <div class="vibe-chat-reply-above-wrap flex flex-col gap-1 max-w-full {{ $position === 'end' ? 'items-end' : 'items-start' }}">
        @if ($replyingToLabel !== '')
            <div class="inline-flex items-center gap-1 px-1 text-[11px] text-muted-foreground">
                <svg class="size-3 shrink-0 opacity-75" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="9 17 4 12 9 7" />
                    <path d="M20 18v-2a4 4 0 0 0-4-4H4" />
                </svg>
                <span class="truncate">{{ $replyingToLabel }}</span>
                @if ($time !== '')
                    <span class="opacity-70 tabular-nums">• {{ $time }}</span>
                @endif
            </div>
        @endif

        @if ($hasSlot)
            <div class="vibe-chat-reply vibe-chat-reply-above rounded-2xl px-3 py-1.5 text-xs bg-muted/65 border border-border/60 text-muted-foreground max-w-full">
                {{ $slot }}
            </div>
        @elseif ($text !== '' || $attachment !== '' || $image !== '')
            @if ($href !== '')
                <a href="{{ $href }}" class="vibe-chat-reply vibe-chat-reply-above rounded-2xl px-3 py-1.5 text-xs bg-muted/65 hover:bg-muted border border-border/60 text-muted-foreground flex items-center gap-2 max-w-full transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                    @if ($image !== '')
                        <img src="{{ $image }}" alt="{{ $author ?: 'Reply' }}" loading="lazy" class="size-7 rounded-md object-cover shrink-0 ring-1 ring-border/40" />
                    @endif
                    <span class="truncate">{{ $text !== '' ? $text : $attachment }}</span>
                </a>
            @elseif ($targetId !== '')
                <button
                    type="button"
                    x-data="{}"
                    @click.stop="$el.dispatchEvent(new CustomEvent('vibe:chat-reply-click', { bubbles: true, detail: { targetId: @js($targetId), reply: @js($cfg) } }))"
                    class="vibe-chat-reply vibe-chat-reply-above rounded-2xl px-3 py-1.5 text-xs bg-muted/65 hover:bg-muted border border-border/60 text-muted-foreground flex items-center gap-2 max-w-full text-left cursor-pointer transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                >
                    @if ($image !== '')
                        <img src="{{ $image }}" alt="{{ $author ?: 'Reply' }}" loading="lazy" class="size-7 rounded-md object-cover shrink-0 ring-1 ring-border/40" />
                    @endif
                    <span class="truncate">{{ $text !== '' ? $text : $attachment }}</span>
                </button>
            @else
                <div class="vibe-chat-reply vibe-chat-reply-above rounded-2xl px-3 py-1.5 text-xs bg-muted/65 border border-border/60 text-muted-foreground flex items-center gap-2 max-w-full">
                    @if ($image !== '')
                        <img src="{{ $image }}" alt="{{ $author ?: 'Reply' }}" loading="lazy" class="size-7 rounded-md object-cover shrink-0 ring-1 ring-border/40" />
                    @endif
                    <span class="truncate">{{ $text !== '' ? $text : $attachment }}</span>
                </div>
            @endif
        @endif
    </div>
@elseif ($resolvedStyle === 'minimal')
    @if ($hasSlot)
        <div class="vibe-chat-reply vibe-chat-reply-minimal mb-1.5 flex items-center gap-1.5 text-[11px] opacity-80 min-w-0">
            {{ $slot }}
        </div>
    @else
        @if ($href !== '')
            <a href="{{ $href }}" class="vibe-chat-reply vibe-chat-reply-minimal mb-1.5 flex items-center gap-1.5 text-[11px] opacity-80 hover:opacity-100 min-w-0 transition-opacity focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded">
                <svg class="size-3 shrink-0 opacity-75" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="9 17 4 12 9 7" />
                    <path d="M20 18v-2a4 4 0 0 0-4-4H4" />
                </svg>
                @if ($author !== '')
                    <span class="font-semibold shrink-0">{{ $author }}</span>
                @endif
                @if ($text !== '')
                    <span class="truncate opacity-85">{{ $text }}</span>
                @endif
            </a>
        @elseif ($targetId !== '')
            <button
                type="button"
                x-data="{}"
                @click.stop="$el.dispatchEvent(new CustomEvent('vibe:chat-reply-click', { bubbles: true, detail: { targetId: @js($targetId), reply: @js($cfg) } }))"
                class="vibe-chat-reply vibe-chat-reply-minimal mb-1.5 flex items-center gap-1.5 text-[11px] opacity-80 hover:opacity-100 min-w-0 w-full text-left cursor-pointer transition-opacity focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded"
            >
                <svg class="size-3 shrink-0 opacity-75" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="9 17 4 12 9 7" />
                    <path d="M20 18v-2a4 4 0 0 0-4-4H4" />
                </svg>
                @if ($author !== '')
                    <span class="font-semibold shrink-0">{{ $author }}</span>
                @endif
                @if ($text !== '')
                    <span class="truncate opacity-85">{{ $text }}</span>
                @endif
            </button>
        @else
            <div class="vibe-chat-reply vibe-chat-reply-minimal mb-1.5 flex items-center gap-1.5 text-[11px] opacity-80 min-w-0">
                <svg class="size-3 shrink-0 opacity-75" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="9 17 4 12 9 7" />
                    <path d="M20 18v-2a4 4 0 0 0-4-4H4" />
                </svg>
                @if ($author !== '')
                    <span class="font-semibold shrink-0">{{ $author }}</span>
                @endif
                @if ($text !== '')
                    <span class="truncate opacity-85">{{ $text }}</span>
                @endif
            </div>
        @endif
    @endif
@else
    {{-- Default Inset Card Style --}}
    @if ($hasSlot)
        <div class="vibe-chat-reply vibe-chat-reply-inset mb-2 rounded-xl px-2.5 py-2 flex items-stretch gap-2.5 text-xs transition-colors {{ $insetTone }}">
            <span aria-hidden="true" class="w-[3px] rounded-full shrink-0 {{ $accentTone }}"></span>
            <div class="min-w-0 flex-1">{{ $slot }}</div>
        </div>
    @elseif ($href !== '')
        <a href="{{ $href }}" class="vibe-chat-reply vibe-chat-reply-inset mb-2 rounded-xl px-2.5 py-2 flex items-stretch gap-2.5 text-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring {{ $insetTone }}">
            <span aria-hidden="true" class="w-[3px] rounded-full shrink-0 {{ $accentTone }}"></span>
            <div class="min-w-0 flex-1 space-y-0.5">
                @if ($author !== '' || $time !== '')
                    <div class="flex items-center gap-1.5 min-w-0">
                        <svg class="size-3 opacity-70 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 17 4 12 9 7" />
                            <path d="M20 18v-2a4 4 0 0 0-4-4H4" />
                        </svg>
                        @if ($author !== '')
                            <span class="font-semibold text-[11px] leading-tight truncate">{{ $author }}</span>
                        @endif
                        @if ($time !== '')
                            <span class="text-[10px] opacity-60 tabular-nums shrink-0">{{ $time }}</span>
                        @endif
                    </div>
                @endif
                @if ($text !== '')
                    <p class="text-[11.5px] leading-snug opacity-80 line-clamp-2 wrap-break-word">{{ $text }}</p>
                @endif
                @if ($attachment !== '')
                    <span class="inline-flex items-center gap-1 text-[10px] opacity-75">
                        <svg class="size-2.5 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48" />
                        </svg>
                        <span class="truncate">{{ $attachment }}</span>
                    </span>
                @endif
            </div>
            @if ($image !== '')
                <img src="{{ $image }}" alt="{{ $author ?: 'Reply thumbnail' }}" loading="lazy" class="size-9 rounded-lg object-cover shrink-0 ring-1 ring-border/40" />
            @endif
        </a>
    @elseif ($targetId !== '')
        <button
            type="button"
            x-data="{}"
            @click.stop="$el.dispatchEvent(new CustomEvent('vibe:chat-reply-click', { bubbles: true, detail: { targetId: @js($targetId), reply: @js($cfg) } }))"
            class="vibe-chat-reply vibe-chat-reply-inset mb-2 rounded-xl px-2.5 py-2 flex items-stretch gap-2.5 text-xs text-left w-full cursor-pointer transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring {{ $insetTone }}"
        >
            <span aria-hidden="true" class="w-[3px] rounded-full shrink-0 {{ $accentTone }}"></span>
            <div class="min-w-0 flex-1 space-y-0.5">
                @if ($author !== '' || $time !== '')
                    <div class="flex items-center gap-1.5 min-w-0">
                        <svg class="size-3 opacity-70 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 17 4 12 9 7" />
                            <path d="M20 18v-2a4 4 0 0 0-4-4H4" />
                        </svg>
                        @if ($author !== '')
                            <span class="font-semibold text-[11px] leading-tight truncate">{{ $author }}</span>
                        @endif
                        @if ($time !== '')
                            <span class="text-[10px] opacity-60 tabular-nums shrink-0">{{ $time }}</span>
                        @endif
                    </div>
                @endif
                @if ($text !== '')
                    <p class="text-[11.5px] leading-snug opacity-80 line-clamp-2 wrap-break-word">{{ $text }}</p>
                @endif
                @if ($attachment !== '')
                    <span class="inline-flex items-center gap-1 text-[10px] opacity-75">
                        <svg class="size-2.5 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48" />
                        </svg>
                        <span class="truncate">{{ $attachment }}</span>
                    </span>
                @endif
            </div>
            @if ($image !== '')
                <img src="{{ $image }}" alt="{{ $author ?: 'Reply thumbnail' }}" loading="lazy" class="size-9 rounded-lg object-cover shrink-0 ring-1 ring-border/40" />
            @endif
        </button>
    @else
        <div class="vibe-chat-reply vibe-chat-reply-inset mb-2 rounded-xl px-2.5 py-2 flex items-stretch gap-2.5 text-xs transition-colors {{ $insetTone }}">
            <span aria-hidden="true" class="w-[3px] rounded-full shrink-0 {{ $accentTone }}"></span>
            <div class="min-w-0 flex-1 space-y-0.5">
                @if ($author !== '' || $time !== '')
                    <div class="flex items-center gap-1.5 min-w-0">
                        <svg class="size-3 opacity-70 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 17 4 12 9 7" />
                            <path d="M20 18v-2a4 4 0 0 0-4-4H4" />
                        </svg>
                        @if ($author !== '')
                            <span class="font-semibold text-[11px] leading-tight truncate">{{ $author }}</span>
                        @endif
                        @if ($time !== '')
                            <span class="text-[10px] opacity-60 tabular-nums shrink-0">{{ $time }}</span>
                        @endif
                    </div>
                @endif
                @if ($text !== '')
                    <p class="text-[11.5px] leading-snug opacity-80 line-clamp-2 wrap-break-word">{{ $text }}</p>
                @endif
                @if ($attachment !== '')
                    <span class="inline-flex items-center gap-1 text-[10px] opacity-75">
                        <svg class="size-2.5 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48" />
                        </svg>
                        <span class="truncate">{{ $attachment }}</span>
                    </span>
                @endif
            </div>
            @if ($image !== '')
                <img src="{{ $image }}" alt="{{ $author ?: 'Reply thumbnail' }}" loading="lazy" class="size-9 rounded-lg object-cover shrink-0 ring-1 ring-border/40" />
            @endif
        </div>
    @endif
@endif
