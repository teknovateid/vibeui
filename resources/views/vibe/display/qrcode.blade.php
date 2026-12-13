@blaze

@props([
    'value' => '',
    'size' => 180,
    'level' => 'M', // L, M, Q, H
    'color' => '#000000',
    'background' => '#ffffff',
    'margin' => 2,
    'downloadable' => false,
    'copyable' => false,
    'label' => null,
    'id' => null,
])

@php
    $id = $id ?? uniqid('vibe-qr-');
    $numericSize = (int) $size;
@endphp

@pushOnce('head', 'vibe-qrcode-script')
    @vite(['resources/js/vibe/qrcode.js'])
@endPushOnce

<div 
    id="{{ $id }}"
    {{ $attributes->twMerge(['class' => 'vibe-qrcode inline-flex flex-col items-center justify-center p-3 bg-white text-neutral-900 border border-neutral-200/80 shadow-xs transition-all select-none']) }}
    x-data="{
        value: @js((string) $value),
        size: {{ $numericSize }},
        level: '{{ $level }}',
        color: '{{ $color }}',
        background: '{{ $background }}',
        margin: {{ (int) $margin }},
        labelText: @js($label ? (string) $label : ''),
        svgHtml: '',
        copied: false,
        copyStatusMessage: '',
        _copyTimer: null,

        init() {
            // Read initial attribute/property if supplied via Alpine or HTML
            if (this.$el.getAttribute('value')) {
                this.value = this.$el.getAttribute('value');
            } else if (this.$el.value) {
                this.value = this.$el.value;
            }

            // Support reactive x-bind:value or el.value assignment
            try {
                Object.defineProperty(this.$el, 'value', {
                    get: () => this.value,
                    set: (val) => {
                        this.value = val;
                        this.render();
                    },
                    configurable: true
                });
            } catch (e) {}

            // MutationObserver for attribute changes (x-bind:value, x-bind:size, x-bind:level)
            const observer = new MutationObserver((mutations) => {
                for (const mutation of mutations) {
                    if (mutation.type === 'attributes') {
                        if (mutation.attributeName === 'value') {
                            const val = this.$el.getAttribute('value');
                            if (val !== null && val !== this.value) {
                                this.value = val;
                                this.render();
                            }
                        } else if (mutation.attributeName === 'size') {
                            const sz = parseInt(this.$el.getAttribute('size'));
                            if (!isNaN(sz) && sz !== this.size) {
                                this.size = sz;
                                this.render();
                            }
                        } else if (mutation.attributeName === 'level') {
                            const lvl = this.$el.getAttribute('level');
                            if (lvl && lvl !== this.level) {
                                this.level = lvl;
                                this.render();
                            }
                        }
                    }
                }
            });
            observer.observe(this.$el, { attributes: true, attributeFilter: ['value', 'size', 'level'] });

            window.addEventListener('vibe-qrcode-ready', () => this.render());
            this.render();
            this.$watch('value', () => this.render());
            this.$watch('size', () => this.render());
            this.$watch('level', () => this.render());
        },

        render() {
            if (!this.value) {
                this.svgHtml = '';
                return;
            }
            if (window.VibeQrCode) {
                this.svgHtml = window.VibeQrCode.renderSvg(this.value, {
                    size: this.size,
                    level: this.level,
                    color: this.color,
                    background: this.background,
                    margin: this.margin,
                    ariaLabel: this.labelText || ('QR code for ' + this.value)
                });
            } else {
                let timer = setInterval(() => {
                    if (window.VibeQrCode) {
                        clearInterval(timer);
                        this.render();
                    }
                }, 50);
                setTimeout(() => clearInterval(timer), 3000);
            }
        },

        downloadSvg() {
            if (!this.svgHtml || !window.VibeQrCode) return;
            window.VibeQrCode.downloadSvg(this.svgHtml, 'qrcode.svg');
        },

        downloadPng() {
            if (!this.svgHtml || !window.VibeQrCode) return;
            window.VibeQrCode.downloadPng(this.svgHtml, Math.max(300, this.size * 2), 'qrcode.png');
        },

        copyPayload() {
            if (!this.value) return;
            if (navigator.clipboard) {
                navigator.clipboard.writeText(this.value).then(() => {
                    this.copied = true;
                    this.copyStatusMessage = @js(__('vibe/qrcode.copied_btn'));
                    if (this._copyTimer) clearTimeout(this._copyTimer);
                    this._copyTimer = setTimeout(() => {
                        this.copied = false;
                        this.copyStatusMessage = '';
                    }, 2000);
                });
            }
        }
    }"
>
    {{-- QR Code Matrix SVG Box --}}
    <div 
        class="flex items-center justify-center overflow-hidden rounded-xl bg-white"
        style="width: {{ $numericSize }}px; height: {{ $numericSize }}px;"
        :style="'width: ' + size + 'px; height: ' + size + 'px;'"
    >
        <div x-html="svgHtml" x-show="svgHtml" class="flex items-center justify-center"></div>
        {{-- Fallback placeholder while JS or value loads --}}
        <div x-show="!svgHtml" class="flex items-center justify-center size-full text-muted-foreground animate-pulse">
            <svg aria-hidden="true" class="size-8 opacity-20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <rect width="18" height="18" x="3" y="3" rx="3"/>
                <path d="M7 7h.01M17 7h.01M7 17h.01M17 17h.01"/>
            </svg>
        </div>
    </div>

    {{-- Optional Label Caption --}}
    @if ($label)
        <p
            class="mt-2.5 text-xs font-medium text-neutral-600 text-center leading-tight"
            style="max-width: {{ $numericSize + 20 }}px;"
            :style="'max-width: ' + (size + 20) + 'px;'"
        >
            {{ $label }}
        </p>
    @endif

    {{-- Optional Action Buttons (Download / Copy) --}}
    @if ($downloadable || $copyable)
        <div class="mt-3 pt-2.5 border-t border-neutral-100 flex items-center justify-center gap-1.5 w-full">
            @if ($downloadable)
                <button 
                    type="button" 
                    @click="downloadPng()" 
                    class="inline-flex items-center gap-1 px-2 py-1 rounded-md text-[11px] font-medium text-neutral-600 hover:text-neutral-900 hover:bg-neutral-100 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring cursor-pointer"
                    title="{{ __('vibe/qrcode.download_png_title') }}"
                    aria-label="{{ __('vibe/qrcode.download_png_aria') }}"
                >
                    <svg aria-hidden="true" class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3v12m0 0l-4-4m4 4l4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2" />
                    </svg>
                    <span>PNG</span>
                </button>

                <button 
                    type="button" 
                    @click="downloadSvg()" 
                    class="inline-flex items-center gap-1 px-2 py-1 rounded-md text-[11px] font-medium text-neutral-600 hover:text-neutral-900 hover:bg-neutral-100 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring cursor-pointer"
                    title="{{ __('vibe/qrcode.download_svg_title') }}"
                    aria-label="{{ __('vibe/qrcode.download_svg_aria') }}"
                >
                    <svg aria-hidden="true" class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3v12m0 0l-4-4m4 4l4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2" />
                    </svg>
                    <span>SVG</span>
                </button>
            @endif

            @if ($copyable)
                <span role="status" aria-live="polite" class="sr-only" x-text="copyStatusMessage"></span>
                <button 
                    type="button" 
                    @click="copyPayload()" 
                    class="inline-flex items-center gap-1 px-2 py-1 rounded-md text-[11px] font-medium text-neutral-600 hover:text-neutral-900 hover:bg-neutral-100 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring cursor-pointer"
                    title="{{ __('vibe/qrcode.copy_title') }}"
                    aria-label="{{ __('vibe/qrcode.copy_aria') }}"
                >
                    <template x-if="!copied">
                        <span class="inline-flex items-center gap-1">
                            <svg aria-hidden="true" class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 12.9V17.1C16 20.6 14.6 22 11.1 22H6.9C3.4 22 2 20.6 2 17.1V12.9C2 9.4 3.4 8 6.9 8H11.1C14.6 8 16 9.4 16 12.9Z" />
                                <path d="M22 6.9V11.1C22 14.6 20.6 16 17.1 16H16V12.9C16 9.4 14.6 8 11.1 8H8V6.9C8 3.4 9.4 2 12.9 2H17.1C20.6 2 22 3.4 22 6.9Z" />
                            </svg>
                            <span>{{ __('vibe/qrcode.copy_btn') }}</span>
                        </span>
                    </template>
                    <template x-if="copied">
                        <span class="inline-flex items-center gap-1 text-emerald-600 font-semibold">
                            <svg aria-hidden="true" class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 12l5 5L20 7"/>
                            </svg>
                            <span>{{ __('vibe/qrcode.copied_btn') }}</span>
                        </span>
                    </template>
                </button>
            @endif
        </div>
    @endif
</div>
