@blaze

@props([
    'label' => null,
    'id' => null,
    'name' => null,
    'value' => null,
    'placeholder' => null,
    'rows' => 2,
    'maxHeight' => '12rem',
    'size' => 'md', // sm, md, lg
    'variant' => 'primary', // primary, outline, filled
    'showCount' => false,
    'maxlength' => null,
    'description' => null,
    'info' => null,
    'error' => null,
    'errorName' => null,
    'wrapperClass' => null,
    'textareaClass' => null,
    'animation' => false,
    'disabled' => false,
    'readonly' => false,
    'required' => false,
    // Files & Clipboard props
    'filesName' => null,
    'filesId' => null,
    'filesWireModel' => null,
    'accept' => null,
    'multiple' => true,
    'maxFiles' => 10,
    'maxSize' => '10MB',
    'allowPaste' => true,
    'allowDrop' => true,
    'preview' => true,
    'previewPosition' => 'top', // top, bottom
    'lightbox' => true,
    'showAttachButton' => true,
    'attachLabel' => null,
    'showPasteHint' => true,
    // Prompt submission props
    'enterToSubmit' => true,
    'showSubmitButton' => true,
    'submitLabel' => null,
    'submitType' => 'submit', // submit, button
    'loading' => false,
    'stopLabel' => null,
    'clearOnSubmit' => false,
])

@php
    $locale = app()->getLocale();
    $rawI18n = trans('vibe/textarea', [], $locale);
    if (!is_array($rawI18n)) {
        $rawI18n = trans('vibe::vibe/textarea', [], $locale);
    }
    $i18n = is_array($rawI18n) ? $rawI18n : [];
    $tx = static fn (string $key, ?string $fallback = null): string => (string) ($i18n[$key] ?? ($fallback ?? $key));

    $wireModel = $attributes->wire('model')->value();
    $name = $name ?? ($wireModel ?: $attributes->whereStartsWith('wire:model')->first());
    $id = $id ?? ($name ? preg_replace('/[^a-zA-Z0-9_-]/', '-', (string) $name) : uniqid('prompt-'));

    $resolvedFilesBase = $filesName ?? ($filesWireModel ?: 'attachments');
    $cleanFilesBase = rtrim((string) $resolvedFilesBase, '[]');
    $resolvedFilesName = $multiple
        ? (str_ends_with((string) $resolvedFilesBase, '[]') ? (string) $resolvedFilesBase : "{$cleanFilesBase}[]")
        : $cleanFilesBase;
    $resolvedFilesId = $filesId ?? "{$id}-files";

    $errorBag = $errors ?? (view()->shared('errors') ?? new \Illuminate\Support\ViewErrorBag);
    $textErrorKey = $errorName ?? ($name ? str_replace(['[', ']'], ['.', ''], rtrim((string) $name, ']')) : null);
    $filesErrorKey = str_replace(['[', ']'], ['.', ''], $cleanFilesBase);

    $hasError = !empty($error)
        || ($textErrorKey && $errorBag->has($textErrorKey))
        || ($filesErrorKey && ($errorBag->has($filesErrorKey) || $errorBag->has("{$filesErrorKey}.*")));

    $errorMessage = ($error && !is_bool($error))
        ? $error
        : ($textErrorKey && $errorBag->has($textErrorKey)
            ? $errorBag->first($textErrorKey)
            : ($filesErrorKey && $errorBag->has($filesErrorKey)
                ? $errorBag->first($filesErrorKey)
                : ($filesErrorKey ? $errorBag->first("{$filesErrorKey}.*") : null)));

    $isDisabled = $disabled || ($attributes->has('disabled') && $attributes->get('disabled') !== false);
    $isReadonly = $readonly || ($attributes->has('readonly') && $attributes->get('readonly') !== false);
    $isRequired = $required || ($attributes->has('required') && $attributes->get('required') !== false);
    $isLoading = (bool) $loading;

    // Parse maxSize -> bytes
    $maxSizeBytes = null;
    if (!empty($maxSize)) {
        if (is_numeric($maxSize)) {
            $maxSizeBytes = (int) $maxSize;
        } else {
            $units = ['GB' => 1073741824, 'MB' => 1048576, 'KB' => 1024, 'B' => 1];
            $str = strtoupper(trim((string) $maxSize));
            foreach ($units as $unit => $mul) {
                if (str_ends_with($str, $unit)) {
                    $maxSizeBytes = (int) (floatval(trim(substr($str, 0, -strlen($unit)))) * $mul);
                    break;
                }
            }
        }
    }

    $resolvedValue = (string) ($slot->isNotEmpty() ? $slot : ($value ?? ($name ? old($textErrorKey ?? $name, '') : '')));
    $resolvedPlaceholder = $placeholder ?? $tx('prompt_placeholder');
    $resolvedSubmitLabel = $submitLabel ?? $tx('submit_button');
    $resolvedStopLabel = $stopLabel ?? $tx('stop_button');
    $resolvedAttachAria = $attachLabel ?? $tx('attach_aria');
    $resolvedSubmitType = in_array($submitType, ['submit', 'button'], true) ? $submitType : 'submit';

    [$shellRadius, $textareaPad, $toolbarPad] = match ($size) {
        'sm' => ['rounded-xl', 'px-3 pt-2.5 pb-1.5 text-xs', 'px-2.5 pb-2 pt-1'],
        'lg' => ['rounded-2xl', 'px-4 pt-3.5 pb-2 text-base', 'px-3.5 pb-3 pt-1.5'],
        default => ['rounded-2xl', 'px-3.5 pt-3 pb-1.5 text-sm', 'px-3 pb-2.5 pt-1'],
    };

    $variantClasses = match ($variant) {
        'filled' => $hasError
            ? 'bg-destructive/10 border border-destructive focus-within:bg-background focus-within:border-destructive focus-within:ring-2 focus-within:ring-destructive/20'
            : 'bg-muted/60 border border-transparent hover:bg-muted/80 focus-within:bg-background focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20',
        'outline' => $hasError
            ? 'bg-background border border-destructive focus-within:border-destructive focus-within:ring-2 focus-within:ring-destructive/20'
            : 'bg-background border border-input shadow-2xs focus-within:border-ring focus-within:ring-2 focus-within:ring-ring/20',
        default => $hasError
            ? 'bg-background border border-destructive focus-within:border-destructive focus-within:ring-2 focus-within:ring-destructive/20'
            : 'bg-background border border-input shadow-2xs hover:border-primary/40 focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20',
    };

    $animationClass = match ($animation) {
        true, 'auto' => ($hasError ? 'animate-vibe-shake' : ''),
        'shake' => 'animate-vibe-shake',
        'pop', 'bounce' => 'animate-vibe-pop',
        'pulse' => 'animate-vibe-pulse',
        'wobble' => 'animate-vibe-wobble',
        default => '',
    };

    $describedBy = [];
    if ($hasError && $errorMessage) {
        $describedBy[] = "{$id}-error";
    } elseif ($description) {
        $describedBy[] = "{$id}-description";
    }
    if ($info && !$hasError) {
        $describedBy[] = "{$id}-info";
    }
    $describedByString = !empty($describedBy) ? implode(' ', $describedBy) : null;

    $promptConfig = [
        'value' => $resolvedValue,
        'disabled' => $isDisabled,
        'readonly' => $isReadonly,
        'loading' => $isLoading,
        'multiple' => (bool) $multiple,
        'accept' => $accept,
        'maxFiles' => $maxFiles ? (int) $maxFiles : null,
        'maxSizeBytes' => $maxSizeBytes,
        'maxSizeLabel' => $maxSize ? (string) $maxSize : '',
        'allowPaste' => (bool) $allowPaste,
        'allowDrop' => (bool) $allowDrop,
        'enterToSubmit' => (bool) $enterToSubmit,
        'clearOnSubmit' => (bool) $clearOnSubmit,
        'lightbox' => (bool) $lightbox,
        'i18n' => $i18n,
    ];
@endphp

@pushOnce('head', 'vibe-textarea-prompt-js')
    @vite(['resources/js/vibe/textarea.js'])
@endPushOnce

@if ($lightbox)
    @pushOnce('head', 'vibe-image-lightbox-js')
        @vite(['resources/js/vibe/image-lightbox.js'])
    @endPushOnce
    @pushOnce('body', 'vibe-image-lightbox')
        <vibe:image.lightbox />
    @endPushOnce
@endif

<div
    {{ $attributes->only('class')->twMerge(['class' => trim("vibe-textarea-prompt w-full {$wrapperClass}")]) }}
    vibe:textarea:prompt="{{ $id }}"
    x-data="typeof window.vibePromptTextarea === 'function' ? window.vibePromptTextarea(@js($promptConfig)) : {
        value: @js($resolvedValue),
        count: {{ mb_strlen($resolvedValue) }},
        files: [],
        isDragging: false,
        clientError: '',
        statusMessage: '',
        isDisabled: {{ $isDisabled ? 'true' : 'false' }},
        isReadonly: {{ $isReadonly ? 'true' : 'false' }},
        isLoading: {{ $isLoading ? 'true' : 'false' }},
        get hasContent() { return (this.value || '').trim().length > 0 || this.files.length > 0; },
        get canSubmit() { return !this.isDisabled && !this.isLoading && this.hasContent; },
        init() {
            var self = this;
            var bindPrompt = function () {
                if (typeof window.vibePromptTextarea === 'function') {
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
            window.addEventListener('vibe-prompt-ready', bindPrompt, { once: true });
            var timer = setInterval(function () {
                if (typeof window.vibePromptTextarea === 'function') bindPrompt();
            }, 25);
            setTimeout(function () { clearInterval(timer); }, 3000);
        },
        onInput(e) { this.value = e.target.value; this.count = this.value.length; },
        openPicker() {},
        handleFileChange() {},
        handleDragEnter() {},
        handleDragOver() {},
        handleDragLeave() {},
        handleDrop() {},
        handlePaste() {},
        handleKeydown() {},
        handleActionClick(e) { if (!this.canSubmit && !this.isLoading) e.preventDefault(); },
        removeFile() {},
        clearFiles() {},
        openLightbox() {},
    }"
>
    <vibe:partials.field-label
        :for="$id"
        :label="$label"
        :required="$isRequired"
        :description="$description"
        :descriptionId="$id . '-description'"
    />

    {{-- Hidden File Input (Synced via DataTransfer for FormData / Livewire) --}}
    <input
        type="file"
        x-ref="fileInput"
        id="{{ $resolvedFilesId }}"
        name="{{ $resolvedFilesName }}"
        @if ($filesWireModel) wire:model="{{ $filesWireModel }}" @endif
        @if ($accept) accept="{{ $accept }}" @endif
        @if ($multiple) multiple @endif
        @if ($isDisabled) disabled @endif
        class="sr-only"
        tabindex="-1"
        aria-hidden="true"
        @change="handleFileChange($event)"
    />

    {{-- Composer Shell --}}
    <div
        @dragenter.prevent="handleDragEnter()"
        @dragover.prevent="handleDragOver()"
        @dragleave.prevent="handleDragLeave()"
        @drop.prevent="handleDrop($event)"
        @class([
            'vibe-prompt-composer relative w-full transition-colors duration-150 overflow-visible focus-within:z-20',
            $shellRadius,
            $variantClasses,
            $animationClass,
            'opacity-50 pointer-events-none bg-muted/40 cursor-not-allowed' => $isDisabled,
            'bg-muted/20' => $isReadonly && !$isDisabled,
        ])
        :class="isDragging ? 'border-primary bg-primary/5 ring-4 ring-primary/10' : ''"
    >
        {{-- Optional Top Header Slot --}}
        @isset($header)
            <div class="px-3.5 pt-2.5 pb-1.5 border-b border-border/60 flex items-center justify-between gap-2 text-xs">
                {{ $header }}
            </div>
        @endisset

        {{-- Attachment Preview Strip (Top) --}}
        @if ($preview && $previewPosition !== 'bottom')
            <vibe:partials.prompt-attachments
                :lightbox="$lightbox"
                :previewAria="$tx('preview_image_aria')"
                :removeAria="$tx('remove_file_aria')"
                paddingClass="px-3 pt-3 pb-1"
            />
        @endif

        {{-- Textarea Field --}}
        <textarea
            x-ref="textarea"
            id="{{ $id }}"
            @if ($name) name="{{ $name }}" @endif
            vibe:error="{{ $id }}-error"
            rows="{{ $rows }}"
            @if ($resolvedPlaceholder) placeholder="{{ $resolvedPlaceholder }}" @endif
            @if ($maxlength) maxlength="{{ $maxlength }}" @endif
            @if ($isDisabled) disabled @endif
            @if ($isReadonly) readonly @endif
            @if ($isRequired) required @endif
            aria-invalid="{{ $hasError ? 'true' : 'false' }}"
            @if ($describedByString) aria-describedby="{{ $describedByString }}" @endif
            @if ($enterToSubmit) enterkeyhint="send" @endif
            style="field-sizing: content; max-height: {{ $maxHeight }};"
            @input="onInput($event)"
            @paste="handlePaste($event)"
            @keydown="handleKeydown($event)"
            {{ $attributes->except(['class', 'disabled', 'readonly', 'required', 'id', 'name', 'placeholder', 'rows', 'maxlength', 'value'])->twMerge(['class' => trim("block w-full bg-transparent border-0 text-foreground placeholder:text-muted-foreground focus:outline-none focus-visible:outline-none focus-visible:ring-0 resize-none overflow-y-auto scrollbar disabled:cursor-not-allowed read-only:cursor-default {$textareaPad} {$textareaClass}")]) }}
        >{{ $resolvedValue }}</textarea>

        {{-- Attachment Preview Strip (Bottom) --}}
        @if ($preview && $previewPosition === 'bottom')
            <vibe:partials.prompt-attachments
                :lightbox="$lightbox"
                :previewAria="$tx('preview_image_aria')"
                :removeAria="$tx('remove_file_aria')"
                paddingClass="px-3 pb-2 pt-1"
            />
        @endif

        {{-- Action Toolbar --}}
        <div
            x-ref="toolbar"
            role="toolbar"
            focusgroup="toolbar wrap"
            aria-label="{{ $tx('toolbar_label') }}"
            aria-controls="{{ $id }}"
            class="vibe-prompt-toolbar flex items-center justify-between gap-2 {{ $toolbarPad }}"
        >
            <div class="flex items-center gap-1.5 min-w-0 flex-wrap">
                @if ($showAttachButton)
                    <button
                        type="button"
                        @click="openPicker()"
                        @disabled($isDisabled || $isReadonly)
                        class="inline-flex items-center justify-center gap-1.5 min-w-8 min-h-8 {{ $attachLabel ? 'px-2.5' : 'px-2' }} rounded-full text-xs font-medium text-muted-foreground hover:text-foreground hover:bg-muted/70 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary disabled:pointer-events-none disabled:opacity-50"
                        aria-label="{{ $resolvedAttachAria }}"
                        title="{{ $resolvedAttachAria }}"
                    >
                        <svg class="size-4 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48"/>
                        </svg>
                        @if ($attachLabel)
                            <span>{{ $attachLabel }}</span>
                        @endif
                    </button>
                @endif

                @isset($toolbarStart)
                    {{ $toolbarStart }}
                @elseif ($showPasteHint)
                    <span x-show="files.length === 0" class="hidden sm:inline text-[11px] text-muted-foreground/75 select-none truncate">
                        {{ $enterToSubmit ? $tx('paste_hint') : $tx('paste_hint_no_enter') }}
                    </span>
                @endisset

                <button
                    type="button"
                    x-show="files.length > 1"
                    x-cloak
                    @click="clearFiles()"
                    class="inline-flex items-center min-h-7 px-2 rounded-full text-[11px] font-medium text-muted-foreground hover:text-destructive hover:bg-destructive/10 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                >
                    {{ $tx('clear_files') }}
                </button>
            </div>

            <div class="flex items-center gap-2 shrink-0 ml-auto">
                @if ($showCount && $maxlength)
                    <span class="text-[11px] font-mono text-muted-foreground" id="{{ $id }}-counter">
                        <span x-text="count">0</span>/{{ $maxlength }}
                    </span>
                @endif

                @isset($toolbarEnd)
                    {{ $toolbarEnd }}
                @endisset

                @isset($submitButton)
                    {{ $submitButton }}
                @elseif ($showSubmitButton)
                    <button
                        type="{{ $isLoading ? 'button' : $resolvedSubmitType }}"
                        @click="handleActionClick($event)"
                        @disabled($isDisabled)
                        :aria-disabled="(!canSubmit && !isLoading) ? 'true' : 'false'"
                        :aria-label="isLoading ? @js($resolvedStopLabel) : @js($resolvedSubmitLabel)"
                        :title="isLoading ? @js($resolvedStopLabel) : @js($resolvedSubmitLabel)"
                        class="inline-flex items-center justify-center gap-1.5 min-w-8 min-h-8 {{ $submitLabel ? 'px-3.5' : 'size-8' }} rounded-full text-xs font-semibold transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-1"
                        :class="isLoading
                            ? 'bg-destructive text-destructive-foreground hover:bg-destructive/90 cursor-pointer shadow-xs'
                            : (canSubmit
                                ? 'bg-primary text-primary-foreground hover:bg-primary/90 cursor-pointer shadow-xs'
                                : 'bg-muted text-muted-foreground opacity-60 cursor-not-allowed')"
                    >
                        <template x-if="isLoading">
                            <svg class="size-3.5 fill-current shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <rect x="6" y="6" width="12" height="12" rx="2" />
                            </svg>
                        </template>
                        <template x-if="!isLoading">
                            <svg class="size-4 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 19V5"/>
                                <path d="m5 12 7-7 7 7"/>
                            </svg>
                        </template>
                        @if ($submitLabel)
                            <span x-text="isLoading ? @js($resolvedStopLabel) : @js($resolvedSubmitLabel)"></span>
                        @endif
                    </button>
                @endisset
            </div>
        </div>

        {{-- Drag-and-drop overlay --}}
        <div
            x-show="isDragging"
            x-cloak
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-10 flex items-center justify-center bg-primary/8 backdrop-blur-[1px] border-2 border-dashed border-primary {{ $shellRadius }}"
        >
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-background/95 border border-primary/30 text-xs font-semibold text-primary shadow-sm">
                <svg class="size-4 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/>
                    <polyline points="7 9 12 4 17 9"/>
                    <line x1="12" y1="4" x2="12" y2="16"/>
                </svg>
                <span>{{ $tx('drop_overlay') }}</span>
            </div>
        </div>
    </div>

    {{-- Polite Live Region for Screen Readers --}}
    <p role="status" aria-live="polite" class="sr-only" x-text="statusMessage"></p>

    {{-- Server Validation Error / Helper Info --}}
    <vibe:partials.field-message :id="$id" :hasError="$hasError" :errorMessage="$errorMessage" :info="$info" marginClass="mt-1.5" />

    {{-- Client-Side File Validation Error --}}
    <p x-show="clientError" x-cloak role="alert" class="mt-1.5 text-xs font-medium text-destructive flex items-center gap-1">
        <svg class="size-3.5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10" />
            <path d="M12 8v5M12 16h.01" />
        </svg>
        <span x-text="clientError"></span>
    </p>
</div>
