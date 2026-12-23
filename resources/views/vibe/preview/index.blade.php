@blaze

@props([
    'id' => null,
    'persist' => false,
    'title' => null,
    'tab' => 'preview',
    'canvasTheme' => 'auto',
    'viewport' => '100%',
    'center' => true,
    'viewports' => true,
    'themeSwitch' => true,
    'pattern' => 'dots',
    'minHeight' => null,
    'code' => null,
    'language' => 'blade',
    'lang' => null,
])

@php
    $resolvedLang = $lang ?: $language;
    $minHeightStyle = $minHeight ? (is_numeric($minHeight) ? "min-height: {$minHeight}px;" : "min-height: {$minHeight};") : 'min-height: 180px;';
    $previewId = $id ?? ($title ? 'preview-' . \Illuminate\Support\Str::slug($title) : uniqid('preview-'));
    $canvasId = $previewId . '-canvas';
    $wrapperId = $previewId . '-wrapper';
    $codeId = $previewId . '-code';
    $viewportGroupId = $previewId . '-viewport-group';
    $themeGroupId = $previewId . '-theme-group';
@endphp

@pushOnce('head', 'vibe-preview-script')
    <script data-navigate-once="true">
        if (!window.VibePreview) {
            window.VibePreview = {
                getStored: function(id) {
                    try {
                        var key = (window.VIBE_PREFIX || 'vibe') + '-preview';
                        var stored = localStorage.getItem(key);
                        if (stored) {
                            var data = JSON.parse(stored);
                            return Array.isArray(data) ? data.find(function(i) {
                                return i.id === id;
                            }) : data[id];
                        }
                    } catch (e) {}
                    return null;
                },
                getProp: function(id, prop, fallback) {
                    var item = this.getStored(id);
                    return (item && item[prop] !== undefined) ? item[prop] : fallback;
                }
            };
        }
    </script>
@endPushOnce

<div id="{{ $previewId }}" vibe:toc:ignore x-data="{
    id: '{{ $previewId }}',
    tab: {{ $persist ? "window.VibePreview.getProp('{$previewId}', 'tab', '{$tab}')" : "'{$tab}'" }},
    canvasTheme: {{ $persist ? "window.VibePreview.getProp('{$previewId}', 'canvasTheme', '{$canvasTheme}')" : "'{$canvasTheme}'" }},
    viewport: {{ $persist ? "window.VibePreview.getProp('{$previewId}', 'viewport', '{$viewport}')" : "'{$viewport}'" }},
    copied: false,
    persist: {{ $persist ? 'true' : 'false' }},
    isInitialized: false,

    init() {
        // Relocate preview.code from canvas to code viewer container
        let codeContainer = this.$el.querySelector('#' + this.id + '-code');
        let codeEls = this.$el.querySelectorAll('.vibe-preview-code, [vibe\\:preview\\:code]');
        codeEls.forEach(el => {
            if (codeContainer && el.parentElement !== codeContainer) {
                codeContainer.appendChild(el);
            }
            el.style.display = '';
        });

        this.$nextTick(() => {
            setTimeout(() => {
                this.isInitialized = true;
            }, 50);
        });
        @if($persist)
        this.$watch('tab', () => this.saveToStorage());
        this.$watch('canvasTheme', () => this.saveToStorage());
        this.$watch('viewport', () => this.saveToStorage());
        @endif
    },

    saveToStorage() {
        if (!this.persist) return;
        try {
            let key = (window.VIBE_PREFIX || 'vibe') + '-preview';
            let stored = localStorage.getItem(key);
            let data = [];
            if (stored) {
                let parsed = JSON.parse(stored);
                if (Array.isArray(parsed)) data = parsed;
            }
            let index = data.findIndex(i => i.id === this.id);
            let itemData = {
                id: this.id,
                tab: this.tab,
                canvasTheme: this.canvasTheme,
                viewport: this.viewport
            };
            if (index > -1) {
                data[index] = itemData;
            } else {
                data.push(itemData);
            }
            localStorage.setItem(key, JSON.stringify(data));
        } catch (e) {}
    },

    copyAllCode() {
        let codeBlock = this.$el.querySelector('.vibe-highlight-code, [vibe\\:highlight]') || this.$el.querySelector('code.hljs');
        let text = codeBlock ? (codeBlock.getAttribute('vibe:highlight:raw-code') || codeBlock.innerText || codeBlock.textContent) : '';
        if (navigator.clipboard && text) {
            navigator.clipboard.writeText(text.trim()).then(() => {
                this.copied = true;
                setTimeout(() => this.copied = false, 2000);
            });
        }
    }
}" {{ $attributes->twMerge(['class' => 'vibe-preview vibe-toc-ignore group/preview relative flex flex-col border border-border bg-card text-card-foreground shadow-xs focus-within:z-30']) }}>
    {{-- Preview Toolbar Header --}}
    <div role="toolbar" aria-label="{{ $title ? $title . ' controls' : 'Preview controls' }}" class="relative flex items-center justify-between min-h-10.5 px-3.5 py-1.5 rounded-t-[inherit] bg-muted/40 dark:bg-muted/20 border-b border-border text-xs">
        {{-- Left: Segmented Tab Buttons --}}
        <div class="relative flex items-center gap-2 shrink-0">
            <vibe:button.group variant="surface" size="md" :segmented="true" aria-label="View mode">
                <vibe:button size="xs" variant="plain" :x-data="false" vibe:preview:btn-tab="preview" type="button" @click="tab = 'preview'" x-bind:class="{ 'is-active': tab === 'preview' }" x-bind:aria-pressed="tab === 'preview'" class="vibe-preview-btn-tab px-3 min-h-7 gap-1.5 {{ $tab === 'preview' ? 'is-active' : '' }}" aria-label="{{ __('vibe/preview.show_preview') }}">
                    <svg class="size-4 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                    <span>{{ __('vibe/preview.preview') }}</span>
                </vibe:button>

                <vibe:button size="xs" variant="plain" :x-data="false" vibe:preview:btn-tab="code" type="button" @click="tab = 'code'; $nextTick(() => {
                        let blocks = $el.closest('.vibe-preview')?.querySelectorAll('code.vibe-highlight-code, code[vibe\\:highlight]');
                        if (blocks) {
                            blocks.forEach(b => {
                                if (b.dataset.highlighted !== 'yes') {
                                    if (window.VibeHighlight && typeof window.VibeHighlight.highlightElement === 'function') {
                                        window.VibeHighlight.highlightElement(b);
                                    } else if (window.hljs && typeof window.hljs.highlightElement === 'function') {
                                        window.hljs.highlightElement(b);
                                    }
                                }
                            });
                        }
                    })" x-bind:class="{ 'is-active': tab === 'code' }" x-bind:aria-pressed="tab === 'code'" class="vibe-preview-btn-tab px-3 min-h-7 gap-1.5 {{ $tab === 'code' ? 'is-active' : '' }}" aria-label="{{ __('vibe/preview.show_code') }}">
                    <svg class="size-4 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 17l5-5-5-5M7 7l-5 5 5 5" />
                    </svg>
                    <span>{{ __('vibe/preview.code') }}</span>
                </vibe:button>
            </vibe:button.group>
        </div>

        {{-- Center: Title (True Absolute Geometric Center) --}}
        @if ($title)
            <div class="pointer-events-none absolute inset-x-0 inset-y-0 hidden md:flex items-center justify-center px-32 text-center">
                <span class="truncate font-semibold text-xs text-foreground">{{ $title }}</span>
            </div>
        @endif

        {{-- Right: Toolbar Controls (Viewport Resizer + Dark/Light Mode Switcher) --}}
        <div class="relative flex items-center justify-end gap-1.5 shrink-0">
            {{-- Viewport Switcher (Only visible in Preview tab) --}}
            @if ($viewports)
                <vibe:button.group variant="surface" size="md" :segmented="true" id="{{ $viewportGroupId }}" aria-label="Viewport size" x-show="tab === 'preview'" class="hidden sm:inline-flex" style="{{ $tab === 'code' ? 'display: none;' : '' }}">
                    {{-- Desktop 100% --}}
                    <vibe:button size="icon-xs" variant="plain" :x-data="false" vibe:preview:btn-viewport="100%" type="button" @click="viewport = '100%'" x-bind:class="{ 'is-active': viewport === '100%' }" x-bind:aria-pressed="viewport === '100%'" class="vibe-preview-btn-viewport {{ $viewport === '100%' ? 'is-active' : '' }}" title="{{ __('vibe/preview.desktop_view') }}" aria-label="{{ __('vibe/preview.desktop_view') }}">
                        <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="20" height="14" x="2" y="3" rx="3" />
                            <path d="M12 17v4M8 21h8" />
                        </svg>
                    </vibe:button>

                    {{-- Tablet 768px --}}
                    <vibe:button size="icon-xs" variant="plain" :x-data="false" vibe:preview:btn-viewport="768px" type="button" @click="viewport = '768px'" x-bind:class="{ 'is-active': viewport === '768px' }" x-bind:aria-pressed="viewport === '768px'" class="vibe-preview-btn-viewport {{ $viewport === '768px' ? 'is-active' : '' }}" title="{{ __('vibe/preview.tablet_view') }}" aria-label="{{ __('vibe/preview.tablet_view') }}">
                        <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="18" height="14" x="3" y="5" rx="3" />
                            <circle cx="12" cy="16" r=".5" fill="currentColor" />
                        </svg>
                    </vibe:button>

                    {{-- Mobile 375px --}}
                    <vibe:button size="icon-xs" variant="plain" :x-data="false" vibe:preview:btn-viewport="375px" type="button" @click="viewport = '375px'" x-bind:class="{ 'is-active': viewport === '375px' }" x-bind:aria-pressed="viewport === '375px'" class="vibe-preview-btn-viewport {{ $viewport === '375px' ? 'is-active' : '' }}" title="{{ __('vibe/preview.mobile_view') }}" aria-label="{{ __('vibe/preview.mobile_view') }}">
                        <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="12" height="18" x="6" y="3" rx="3" />
                            <path d="M11 18h2" />
                        </svg>
                    </vibe:button>
                </vibe:button.group>
            @endif

            {{-- Isolated Canvas Dark/Light Theme Switcher --}}
            @if ($themeSwitch)
                <vibe:button.group variant="surface" size="md" :segmented="true" id="{{ $themeGroupId }}" aria-label="Canvas theme" x-show="tab === 'preview'" style="{{ $tab === 'code' ? 'display: none;' : '' }}">
                    {{-- Auto / System Mode --}}
                    <vibe:button size="icon-xs" variant="plain" :x-data="false" vibe:preview:btn-theme="auto" type="button" @click="canvasTheme = 'auto'" x-bind:class="{ 'is-active': canvasTheme === 'auto' }" x-bind:aria-pressed="canvasTheme === 'auto'" class="vibe-preview-btn-theme {{ $canvasTheme === 'auto' ? 'is-active' : '' }}" title="{{ __('vibe/preview.theme_auto') }}" aria-label="{{ __('vibe/preview.theme_auto') }}">
                        <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="20" height="14" x="2" y="3" rx="3" />
                            <path d="M12 17v4M8 21h8" />
                        </svg>
                    </vibe:button>

                    {{-- Force Light Mode --}}
                    <vibe:button size="icon-xs" variant="plain" :x-data="false" vibe:preview:btn-theme="light" type="button" @click="canvasTheme = 'light'" x-bind:class="{ 'is-active text-amber-500': canvasTheme === 'light' }" x-bind:aria-pressed="canvasTheme === 'light'" class="vibe-preview-btn-theme {{ $canvasTheme === 'light' ? 'is-active text-amber-500' : '' }}" title="{{ __('vibe/preview.theme_light') }}" aria-label="{{ __('vibe/preview.theme_light') }}">
                        <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="4" />
                            <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
                        </svg>
                    </vibe:button>

                    {{-- Force Dark Mode --}}
                    <vibe:button size="icon-xs" variant="plain" :x-data="false" vibe:preview:btn-theme="dark" type="button" @click="canvasTheme = 'dark'" x-bind:class="{ 'is-active text-indigo-400': canvasTheme === 'dark' }" x-bind:aria-pressed="canvasTheme === 'dark'" class="vibe-preview-btn-theme {{ $canvasTheme === 'dark' ? 'is-active text-indigo-400' : '' }}" title="{{ __('vibe/preview.theme_dark') }}" aria-label="{{ __('vibe/preview.theme_dark') }}">
                        <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
                        </svg>
                    </vibe:button>
                </vibe:button.group>
            @endif
        </div>
    </div>

    {{-- Interactive Live Preview Canvas Area --}}
    <div id="{{ $canvasId }}" x-show="tab === 'preview'" class="canvas-theme canvas-theme-{{ $canvasTheme }} relative w-full rounded-b-[inherit] transition-colors duration-300 {{ $canvasTheme === 'dark' ? 'dark' : ($canvasTheme === 'light' ? 'light' : '') }}" :class="{
        'dark': canvasTheme === 'dark',
        'light': canvasTheme === 'light',
        'canvas-theme-dark': canvasTheme === 'dark',
        'canvas-theme-light': canvasTheme === 'light',
        'canvas-theme-auto': canvasTheme === 'auto'
    }" style="{{ $tab === 'code' ? 'display: none;' : '' }}">
        {{-- Background Pattern Decoration --}}
        @if ($pattern === 'dots')
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 rounded-b-[inherit] opacity-25 dark:opacity-15 bg-[radial-gradient(#737373_1px,transparent_1px)] dark:bg-[radial-gradient(#d4d4d8_1px,transparent_1px)] bg-size-[16px_16px]"></div>
        @elseif ($pattern === 'grid')
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 rounded-b-[inherit] opacity-25 dark:opacity-20 bg-[linear-gradient(to_right,#8080801a_1px,transparent_1px),linear-gradient(to_bottom,#8080801a_1px,transparent_1px)] dark:bg-[linear-gradient(to_right,#ffffff1a_1px,transparent_1px),linear-gradient(to_bottom,#ffffff1a_1px,transparent_1px)] bg-size-[24px_24px]"></div>
        @endif

        {{-- Resizable Inner Wrapper --}}
        <div id="{{ $wrapperId }}" class="@container relative transition-all duration-300 mx-auto w-full p-6 {{ $center ? 'flex items-center justify-center sm:p-10' : 'sm:p-8' }}" style="max-width: {{ $viewport }}; {{ $minHeightStyle }}" :style="{ maxWidth: viewport }">
            {{ $slot }}
        </div>
    </div>

    {{-- Code Viewer Area --}}
    <div id="{{ $codeId }}" x-show="tab === 'code'" class="rounded-b-[inherit] overflow-hidden" style="{{ $tab === 'code' ? 'display: block;' : 'display: none;' }}">
        @if (isset($code) && !empty($code))
            @if (str_contains((string) $code, 'vibe:preview:code') || str_contains((string) $code, 'vibe-preview-code'))
                {{ $code }}
            @else
                <vibe:preview.code :code="(string) $code" :language="$resolvedLang" />
            @endif
        @elseif (isset($codeSlot))
            @if (str_contains((string) $codeSlot, 'vibe:preview:code') || str_contains((string) $codeSlot, 'vibe-preview-code'))
                {{ $codeSlot }}
            @else
                <vibe:preview.code :code="(string) $codeSlot" :language="$resolvedLang" />
            @endif
        @endif
    </div>
</div>

@if ($persist)
    <script>
        (function() {
            try {
                var item = window.VibePreview ? window.VibePreview.getStored('{{ $previewId }}') : null;
                if (item) {
                    var root = document.getElementById('{{ $previewId }}');
                    var canvas = document.getElementById('{{ $canvasId }}');
                    var wrapper = document.getElementById('{{ $wrapperId }}');
                    var codeView = document.getElementById('{{ $codeId }}');
                    var viewportGroup = document.getElementById('{{ $viewportGroupId }}');
                    var themeGroup = document.getElementById('{{ $themeGroupId }}');

                    // 1. Tab buttons & panel anti-FOUC
                    if (item.tab) {
                        var btnPreview = root ? root.querySelector('[vibe\\:preview\\:btn-tab="preview"]') : null;
                        var btnCode = root ? root.querySelector('[vibe\\:preview\\:btn-tab="code"]') : null;

                        if (item.tab === 'code') {
                            if (canvas) canvas.style.display = 'none';
                            if (codeView) codeView.style.display = 'block';
                            if (viewportGroup) viewportGroup.style.display = 'none';
                            if (themeGroup) themeGroup.style.display = 'none';
                            if (btnPreview) { btnPreview.classList.remove('is-active'); btnPreview.setAttribute('aria-pressed', 'false'); }
                            if (btnCode) { btnCode.classList.add('is-active'); btnCode.setAttribute('aria-pressed', 'true'); }
                        } else if (item.tab === 'preview') {
                            if (canvas) canvas.style.display = 'block';
                            if (codeView) codeView.style.display = 'none';
                            if (viewportGroup) viewportGroup.style.display = '';
                            if (themeGroup) themeGroup.style.display = '';
                            if (btnPreview) { btnPreview.classList.add('is-active'); btnPreview.setAttribute('aria-pressed', 'true'); }
                            if (btnCode) { btnCode.classList.remove('is-active'); btnCode.setAttribute('aria-pressed', 'false'); }
                        }
                    }

                    // 2. Viewport buttons & canvas width anti-FOUC
                    if (item.viewport) {
                        if (wrapper) wrapper.style.maxWidth = item.viewport;
                        var vpButtons = root ? root.querySelectorAll('.vibe-preview-btn-viewport, [vibe\\:preview\\:btn-viewport]') : [];
                        vpButtons.forEach(function(btn) {
                            var active = btn.getAttribute('vibe:preview:btn-viewport') === item.viewport;
                            btn.classList.toggle('is-active', active);
                            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
                        });
                    }

                    // 3. Canvas Theme & theme buttons anti-FOUC
                    if (item.canvasTheme) {
                        if (canvas) {
                            canvas.classList.remove('dark', 'light', 'canvas-theme-auto', 'canvas-theme-light', 'canvas-theme-dark');
                            canvas.classList.add('canvas-theme-' + item.canvasTheme);
                            if (item.canvasTheme === 'dark') {
                                canvas.classList.add('dark');
                            } else if (item.canvasTheme === 'light') {
                                canvas.classList.add('light');
                            }
                        }

                        var themeButtons = root ? root.querySelectorAll('.vibe-preview-btn-theme, [vibe\\:preview\\:btn-theme]') : [];
                        themeButtons.forEach(function(btn) {
                            var t = btn.getAttribute('vibe:preview:btn-theme');
                            var active = t === item.canvasTheme;
                            btn.classList.toggle('is-active', active);
                            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
                            btn.classList.toggle('text-amber-500', active && t === 'light');
                            btn.classList.toggle('text-indigo-400', active && t === 'dark');
                        });
                    }
                }
            } catch (e) {}
        })();
    </script>
@endif
