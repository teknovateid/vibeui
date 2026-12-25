@blaze

@props([
    'code' => null,
    'language' => null,
    'lang' => null,
    'title' => null,
    'filename' => null,
    'icon' => null,
    'theme' => 'vibe',
    'copyable' => true,
    'lineNumbers' => false,
    'lines' => null,
    'wrap' => false,
    'maxHeight' => null,
    'header' => null,
    'badge' => true,
])

@php
    $resolvedLang = strtolower($language ?: ($lang ?: ''));
    $showLines = $lines !== null ? (bool) $lines : (bool) $lineNumbers;
    $rawCode = $code !== null ? (string) $code : (isset($slot) ? (string) $slot : '');
    
    // Decode any pre-escaped HTML entities from Blade attribute forwarding (handles nested Blade components)
    while (preg_match('/&(?:amp;|lt;|gt;|quot;|#039;|#39;)/i', $rawCode)) {
        $decoded = htmlspecialchars_decode($rawCode, ENT_QUOTES | ENT_HTML5);
        if ($decoded === $rawCode) {
            break;
        }
        $rawCode = $decoded;
    }

    // Decode explicit HTML newline entities passed inside literal Blade code="..." attributes
    if ($code !== null) {
        $rawCode = str_ireplace(
            ['&#10;', '&#010;', '&#x0a;', '&#xa;', '&#13;', '&#013;', '&#x0d;', '&#xd;'],
            ["\n", "\n", "\n", "\n", "\r", "\r", "\r", "\r"],
            $rawCode
        );
    }
    
    // Normalize compiled <x-vibe:: tags back to custom <vibe: tags for documentation code display
    $rawCode = preg_replace('/<x-vibe::([a-zA-Z0-9\-\.]+)/', '<vibe:$1', $rawCode);
    $rawCode = preg_replace('/<\/x-vibe::([a-zA-Z0-9\-\.]+)/', '</vibe:$1', $rawCode);
    $rawCode = preg_replace('/<(\/)?\\\\(vibe:|x-)/', '<$1$2', $rawCode);

    // Normalize Windows CRLF / CR line endings to standard LF
    $rawCode = str_replace(["\r\n", "\r"], "\n", $rawCode);

    // Trim initial and trailing empty/whitespace-only lines
    $rawCode = preg_replace('/^(\s*\n)+/', '', $rawCode);
    $rawCode = preg_replace('/(\n\s*)+$/', '', $rawCode);
    
    // Auto-unindent multiline code blocks indented in Blade templates
    $codeLines = explode("\n", $rawCode);
    if (count($codeLines) > 1) {
        $allMinIndent = null;
        foreach ($codeLines as $line) {
            if (trim($line) === '') continue;
            preg_match('/^(\s*)/', $line, $m);
            $indent = strlen($m[1] ?? '');
            if ($allMinIndent === null || $indent < $allMinIndent) {
                $allMinIndent = $indent;
            }
        }

        if ($allMinIndent !== null && $allMinIndent > 0) {
            $codeLines = array_map(function($line) use ($allMinIndent) {
                return preg_replace('/^\s{' . $allMinIndent . '}/', '', $line);
            }, $codeLines);
            $rawCode = implode("\n", $codeLines);
        } elseif ($allMinIndent === 0) {
            // If the first line was trimmed by Blade/Blaze to 0 indent, calculate common indent from remaining lines
            $subMinIndent = null;
            for ($i = 1; $i < count($codeLines); $i++) {
                $line = $codeLines[$i];
                if (trim($line) === '') continue;
                preg_match('/^(\s*)/', $line, $m);
                $indent = strlen($m[1] ?? '');
                if ($subMinIndent === null || $indent < $subMinIndent) {
                    $subMinIndent = $indent;
                }
            }
            if ($subMinIndent !== null && $subMinIndent > 0) {
                for ($i = 1; $i < count($codeLines); $i++) {
                    $codeLines[$i] = preg_replace('/^\s{' . $subMinIndent . '}/', '', $codeLines[$i]);
                }
                $rawCode = implode("\n", $codeLines);
            }
        }
    }
    
    $trimmedCode = trim($rawCode);
    
    // Auto-detect bash / terminal commands if language is not explicitly provided
    $isTerminalCommand = preg_match('/^(php\s+artisan|composer|npm|npx|pnpm|yarn|bun|git|docker|curl|wget|sudo|cd|cat|ls|chmod|brew|valet)\b/i', $trimmedCode);
    if (!$resolvedLang && $isTerminalCommand) {
        $resolvedLang = 'bash';
    }
    
    // Auto-upgrade html with blade syntax to blade highlighter
    if (($resolvedLang === 'html' || $resolvedLang === '') && (str_contains($rawCode, '@') || str_contains($rawCode, '{{') || str_contains($rawCode, '<vibe:'))) {
        $resolvedLang = 'blade';
    }
    
    $isBashOrTerminal = in_array($resolvedLang, ['bash', 'sh', 'shell', 'zsh', 'terminal', 'cmd', 'powershell']);
    
    // Resolve Default Title
    if ($title === null && $filename === null) {
        if ($isBashOrTerminal) {
            $resolvedTitle = 'Terminal';
        } else {
            $resolvedTitle = null;
        }
    } else {
        $resolvedTitle = $title !== null ? $title : $filename;
    }
    
    // Resolve Default Badge Text
    if ($badge === false || $badge === 'false' || $badge === 0) {
        $showBadge = false;
        $badgeText = '';
    } else {
        $showBadge = true;
        if (is_string($badge) && $badge !== '1' && $badge !== '') {
            $badgeText = $badge;
        } elseif ($isBashOrTerminal) {
            $badgeText = 'BASH';
        } elseif ($resolvedLang === 'blade') {
            $badgeText = 'BLADE';
        } else {
            $badgeText = strtoupper($resolvedLang);
        }
    }
    
    // Resolve Theme
    $themeClass = 'highlight-theme-' . $theme;
    
    // Resolve Icon
    $resolvedIcon = $icon;
    if (!$resolvedIcon) {
        if ($isBashOrTerminal) {
            $resolvedIcon = 'terminal';
        } else {
            $resolvedIcon = match($resolvedLang) {
                'php' => 'php',
                'js', 'javascript', 'ts', 'typescript' => 'js',
                'css', 'scss', 'sass', 'less' => 'css',
                'html', 'blade' => 'html',
                default => 'file',
            };
        }
    }
    
    $lineCount = count($codeLines);
    $showHeader = $header !== null ? (bool) $header : ($resolvedTitle !== null || ($showBadge && $badgeText) || $copyable);
    $copyTargetLabel = $resolvedTitle ?: ($resolvedLang ? strtoupper($resolvedLang) : '');
    $copyAriaLabel = $copyTargetLabel !== ''
        ? __('vibe/preview.copy') . ' ' . $copyTargetLabel
        : __('vibe/preview.copy');
    
    $maxHeightStyle = $maxHeight ? (is_numeric($maxHeight) ? "max-height: {$maxHeight}px;" : "max-height: {$maxHeight};") : '';
    $wrapClass = $wrap ? 'whitespace-pre-wrap break-words' : 'whitespace-pre overflow-x-auto';
@endphp

@pushOnce('head', 'vibe-highlight')
    @vite(['resources/css/vibe/highlightjs.css', 'resources/js/vibe/highlightjs.js'])
@endPushOnce

<div
    x-data="{
        copied: false,
        async copyCode(buttonEl = null) {
            let codeEl = this.$refs.codeBlock;
            let text = '';
            if (codeEl) {
                const rawCode = codeEl.getAttribute('vibe:highlight:raw-code');
                const rawCodeBase64 = codeEl.getAttribute('vibe:highlight:raw-code-base64');
                if (rawCode) {
                    text = rawCode;
                } else if (rawCodeBase64 && window.VibeHighlight && window.VibeHighlight.decodeBase64) {
                    text = window.VibeHighlight.decodeBase64(rawCodeBase64);
                } else {
                    text = codeEl.innerText || codeEl.textContent || '';
                }
            }
            const trimmed = text.trim();
            if (!trimmed) return;
            let ok = false;
            if (window.VibeCore) {
                ok = await window.VibeCore.copy(trimmed, {
                    button: buttonEl,
                    statusEl: this.$refs.copyStatus,
                    copiedText: @js(__('vibe/preview.copied')),
                    failedText: @js(__('vibe/clipboard.failed')),
                });
            } else if (navigator.clipboard) {
                await navigator.clipboard.writeText(trimmed);
                ok = true;
            }
            if (ok) {
                this.copied = true;
                setTimeout(() => this.copied = false, 2000);
            }
        },
        runHighlight() {
            let el = this.$refs.codeBlock;
            if (el && window.VibeHighlight) {
                window.VibeHighlight.highlightElement(el);
            } else if (el && window.hljs && el.dataset.highlighted !== 'yes') {
                window.hljs.highlightElement(el);
            }
        },
        init() {
            this.$nextTick(() => this.runHighlight());
            if (!window.hljs) {
                window.addEventListener('vibe-highlight-ready', () => {
                    this.$nextTick(() => this.runHighlight());
                }, { once: true });
                let timer = setInterval(() => {
                    if (window.hljs) {
                        clearInterval(timer);
                        this.$nextTick(() => this.runHighlight());
                    }
                }, 50);
                setTimeout(() => clearInterval(timer), 3000);
            }
        }
    }"
    {{ $attributes->twMerge(['class' => "vibe-highlight group/highlight relative isolate flex flex-col bg-card text-card-foreground border border-border overflow-hidden shadow-xs {$themeClass}"]) }}
>
    @if ($showHeader)
        <div class="vibe-highlight-header highlight-header flex items-center justify-between px-4 py-2.5 bg-muted/60 border-b border-border text-xs text-muted-foreground">
            <div class="flex items-center gap-2 min-w-0">
                @if ($resolvedTitle)
                    <div class="vibe-highlight-title flex items-center gap-1.5 font-mono text-xs font-semibold truncate">
                        {{-- Icon Rendering --}}
                        @if (isset($iconSlot))
                            {{ $iconSlot }}
                        @elseif (str_starts_with(trim($resolvedIcon), '<svg'))
                            {!! $resolvedIcon !!}
                        @elseif ($resolvedIcon === 'terminal' || $resolvedIcon === 'bash')
                            <svg aria-hidden="true" class="size-3.5 opacity-75 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 17l6-6-6-6M12 19h8"/>
                            </svg>
                        @elseif ($resolvedIcon === 'code')
                            <svg aria-hidden="true" class="size-3.5 opacity-75 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 17l5-5-5-5M7 7l-5 5 5 5"/>
                            </svg>
                        @else
                            <svg aria-hidden="true" class="size-3.5 opacity-75 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4a2 2 0 0 1 2-2h8l6 6v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4z"/>
                                <path d="M14 2v6h6"/>
                            </svg>
                        @endif

                        <span class="truncate">{{ $resolvedTitle }}</span>
                    </div>
                @endif

                @if ($showBadge && $badgeText)
                    <span class="vibe-highlight-badge highlight-badge inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold font-mono uppercase tracking-wider border border-border">
                        {{ $badgeText }}
                    </span>
                @endif
            </div>

            <div class="flex items-center gap-2 shrink-0 ml-2">
                @if ($copyable)
                    <span x-ref="copyStatus" role="status" aria-live="polite" class="sr-only"></span>
                    <vibe:button
                        type="button"
                        variant="secondary"
                        size="icon-xs"
                        :x-data="false"
                        @click="copyCode($el)"
                        class="vibe-highlight-btn shadow-none"
                        :aria-label="$copyAriaLabel"
                        vibe:tooltip="{{ __('vibe/preview.copy') }}"
                        x-bind:vibe:tooltip="copied ? @js(__('vibe/preview.copied')) : @js(__('vibe/preview.copy'))"
                    >
                        <svg x-show="!copied" aria-hidden="true" class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 12.9V17.1C16 20.6 14.6 22 11.1 22H6.9C3.4 22 2 20.6 2 17.1V12.9C2 9.4 3.4 8 6.9 8H11.1C14.6 8 16 9.4 16 12.9Z" />
                            <path d="M22 6.9V11.1C22 14.6 20.6 16 17.1 16H16V12.9C16 9.4 14.6 8 11.1 8H8V6.9C8 3.4 9.4 2 12.9 2H17.1C20.6 2 22 3.4 22 6.9Z" />
                        </svg>
                        <svg x-show="copied" x-cloak aria-hidden="true" class="vibe-highlight-copied size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                            <path d="M4 12l5 5L20 7"/>
                        </svg>
                    </vibe:button>
                @endif
            </div>
        </div>
    @elseif ($copyable)
        {{-- Floating copy button when header is hidden --}}
        <div class="absolute top-2.5 right-2.5 z-10">
            <span x-ref="copyStatus" role="status" aria-live="polite" class="sr-only"></span>
            <vibe:button
                type="button"
                variant="secondary"
                size="icon-sm"
                :x-data="false"
                @click="copyCode($el)"
                class="vibe-highlight-btn vibe-highlight-btn--floating backdrop-blur-xs border border-border shadow-xs"
                :aria-label="$copyAriaLabel"
                vibe:tooltip="{{ __('vibe/preview.copy') }}"
                x-bind:vibe:tooltip="copied ? @js(__('vibe/preview.copied')) : @js(__('vibe/preview.copy'))"
            >
                <svg x-show="!copied" aria-hidden="true" class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 12.9V17.1C16 20.6 14.6 22 11.1 22H6.9C3.4 22 2 20.6 2 17.1V12.9C2 9.4 3.4 8 6.9 8H11.1C14.6 8 16 9.4 16 12.9Z" />
                    <path d="M22 6.9V11.1C22 14.6 20.6 16 17.1 16H16V12.9C16 9.4 14.6 8 11.1 8H8V6.9C8 3.4 9.4 2 12.9 2H17.1C20.6 2 22 3.4 22 6.9Z" />
                </svg>
                <svg x-show="copied" x-cloak aria-hidden="true" class="vibe-highlight-copied size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                    <path d="M4 12l5 5L20 7"/>
                </svg>
            </vibe:button>
        </div>
    @endif

    <div class="relative flex min-w-0 overflow-x-auto scrollbar @if($maxHeight) overflow-y-auto @endif" @if($maxHeightStyle) style="{{ $maxHeightStyle }}" @endif>
        @if ($showLines)
            <div aria-hidden="true" class="vibe-highlight-gutter highlight-gutter select-none text-right py-4 pr-3 pl-3.5 font-mono text-xs sm:text-sm text-muted-foreground/70 border-r border-border shrink-0 leading-relaxed tabular-nums">
                @for ($i = 1; $i <= $lineCount; $i++)
                    <div>{{ $i }}</div>
                @endfor
            </div>
        @endif

        <pre class="flex-1 py-4 pl-4 {{ (! $showHeader && $copyable) ? 'pr-12' : 'pr-4' }} font-mono text-xs sm:text-sm leading-relaxed {{ $wrapClass }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-inset"><code x-ref="codeBlock" vibe:highlight vibe:highlight:raw-code-base64="{{ base64_encode($rawCode) }}" class="vibe-highlight-code hljs @if($resolvedLang) language-{{ $resolvedLang }} @endif">{!! htmlspecialchars($rawCode, ENT_QUOTES, 'UTF-8') !!}</code></pre>
    </div>
</div>
