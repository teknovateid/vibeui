@blaze

@props([
    'label' => null,
    'id' => null,
    'name' => null,
    'value' => null,
    'placeholder' => null,
    'rows' => 1,
    'maxHeight' => '12rem',
    'size' => 'md', // sm, md, lg
    'variant' => 'primary', // primary, outline, filled, transparent, glass, minimal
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
    'loadingMode' => 'stop', // stop, spinner
    'sendingLabel' => null,
    'stopLabel' => null,
    'clearOnSubmit' => false,
    'hasContext' => false,
    'canSubmitWhenEmpty' => false,
    'locked' => false,
    'lockMessage' => null,
    // Quick Prompt Suggestions
    'suggestions' => [],
    'suggestionAutoSubmit' => false,
    // @mention / Entity Tagging
    'mentions' => false, // bool | array of static items
    'mentionTriggers' => ['@'],
    'mentionItems' => [],
    'selectedMentions' => [],
    'mentionDebounce' => 200,
    'mentionMinChars' => 0,
    'mentionLoading' => false,
    'mentionEmptyText' => null,
    'mentionInsertMode' => 'chip', // chip, inline
    'locale' => null,
])

@php
    $resolvedLocale = $locale ?: app()->getLocale();
    $rawI18n = trans('vibe/textarea', [], $resolvedLocale);
    if (!is_array($rawI18n)) {
        $rawI18n = trans('vibe::vibe/textarea', [], $resolvedLocale);
    }
    $i18n = is_array($rawI18n) ? $rawI18n : [];
    $tx = static fn (string $key, ?string $fallback = null): string => (string) ($i18n[$key] ?? ($fallback ?? $key));

    $wireModel = $attributes->wire('model')->value();
    $name = $name ?? ($wireModel ?: $attributes->whereStartsWith('wire:model')->first());
    $id = $id ?? ($name ? preg_replace('/[^a-zA-Z0-9_-]/', '-', (string) $name) : 'prompt-' . bin2hex(random_bytes(4)));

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
    $isLockedByConfirm = (bool) $locked;
    $resolvedLockMessage = $lockMessage ?? $tx('locked_banner', 'Confirmation required before continuing.');
    $resolvedLockJump = $tx('locked_jump', 'View confirmation');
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
    $resolvedSendingLabel = $sendingLabel ?? $tx('sending_button', 'Sending...');
    $resolvedStopLabel = $stopLabel ?? $tx('stop_button');
    $resolvedAttachAria = $attachLabel ?? $tx('attach_aria');
    $resolvedSubmitType = in_array($submitType, ['submit', 'button'], true) ? $submitType : 'submit';
    $resolvedLoadingMode = in_array($loadingMode, ['stop', 'spinner'], true) ? $loadingMode : 'stop';

    $hasHeaderSlot = isset($header) && $header->isNotEmpty();
    $hasToolbarStartSlot = isset($toolbarStart) && $toolbarStart->isNotEmpty();
    $hasToolbarEndSlot = isset($toolbarEnd) && $toolbarEnd->isNotEmpty();
    $hasSubmitButtonSlot = isset($submitButton) && $submitButton->isNotEmpty();
    $hasMentionChipsSlot = isset($mentionChips) && $mentionChips->isNotEmpty();

    $isSuggestionsSlot = $suggestions instanceof \Illuminate\View\ComponentSlot;
    $hasSuggestionsSlot = $isSuggestionsSlot && $suggestions->isNotEmpty();
    $normalizedSuggestions = [];
    if (!$isSuggestionsSlot && is_array($suggestions)) {
        foreach ($suggestions as $sug) {
            if (is_string($sug) && trim($sug) !== '') {
                $normalizedSuggestions[] = ['label' => $sug, 'prompt' => $sug];
            } elseif (is_array($sug) && !empty($sug['label'] ?? $sug['prompt'] ?? null)) {
                $normalizedSuggestions[] = $sug;
            }
        }
    }

    $mentionsEnabled = $mentions !== false && $mentions !== null;
    $isStaticMentions = is_array($mentions) && count($mentions) > 0 && empty($mentionItems);
    $resolvedMentionItems = is_array($mentionItems) && count($mentionItems) > 0
        ? array_values($mentionItems)
        : (is_array($mentions) ? array_values($mentions) : []);
    $resolvedSelectedMentions = is_array($selectedMentions) ? array_values($selectedMentions) : [];
    $resolvedMentionTriggers = is_array($mentionTriggers) && count($mentionTriggers) > 0
        ? array_values(array_map('strval', $mentionTriggers))
        : ['@'];
    $hasControlledSelectedMentions = $attributes->has('selectedMentions') || $attributes->has('selected-mentions') || $attributes->has(':selectedMentions') || $attributes->has(':selected-mentions');
    $resolvedMentionEmptyText = $mentionEmptyText ?? $tx('mentions_empty', 'No matches found');

    [$shellRadius, $textareaPad, $toolbarPad] = match ($size) {
        'sm' => ['vibe-prompt-sm', 'px-3 pt-2 pb-1 text-xs leading-relaxed', 'px-2 pb-1.5 pt-0.5'],
        'lg' => ['', 'px-4 pt-3 pb-1.5 text-base leading-relaxed', 'px-3 pb-2.5 pt-1'],
        default => ['', 'px-3.5 pt-2.5 pb-1 text-sm leading-relaxed', 'px-2.5 pb-2 pt-1'],
    };

    $variantClasses = match ($variant) {
        'filled' => $hasError
            ? 'bg-destructive/10 border border-destructive focus-within:bg-card focus-within:border-destructive focus-within:ring-1 focus-within:ring-destructive/20'
            : 'bg-muted/60 border border-transparent hover:bg-muted/80 focus-within:bg-card dark:focus-within:bg-muted/45 focus-within:border-foreground/30 focus-within:ring-1 focus-within:ring-foreground/8',
        'outline' => $hasError
            ? 'bg-card dark:bg-muted/35 border border-destructive focus-within:border-destructive focus-within:ring-1 focus-within:ring-destructive/20'
            : 'bg-card dark:bg-muted/35 border border-border/90 shadow-[0_1px_2px_0_rgb(0_0_0/0.04)] dark:shadow-none hover:border-foreground/20 focus-within:border-foreground/30 focus-within:ring-1 focus-within:ring-foreground/8',
        'transparent' => $hasError
            ? 'bg-transparent border border-destructive focus-within:border-destructive focus-within:ring-1 focus-within:ring-destructive/20'
            : 'bg-transparent border border-border/70 hover:border-border focus-within:border-foreground/30 focus-within:ring-1 focus-within:ring-foreground/8',
        'glass' => $hasError
            ? 'bg-card/60 backdrop-blur-md border border-destructive focus-within:border-destructive focus-within:ring-1 focus-within:ring-destructive/20'
            : 'bg-card/65 backdrop-blur-md border border-border/70 shadow-sm hover:border-foreground/20 focus-within:border-foreground/30 focus-within:ring-1 focus-within:ring-foreground/8',
        'minimal' => $hasError
            ? 'bg-transparent border border-destructive focus-within:ring-1 focus-within:ring-destructive/20'
            : 'bg-transparent border border-transparent hover:bg-muted/30 focus-within:bg-background/70 focus-within:border-border/70',
        default => $hasError
            ? 'bg-card dark:bg-muted/35 border border-destructive focus-within:border-destructive focus-within:ring-1 focus-within:ring-destructive/20'
            : 'bg-card dark:bg-muted/35 border border-border/90 shadow-[0_1px_2px_0_rgb(0_0_0/0.04)] dark:shadow-none hover:border-foreground/20 focus-within:border-foreground/30 focus-within:ring-1 focus-within:ring-foreground/8',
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
    }
    if ($description) {
        $describedBy[] = "{$id}-description";
    }
    if ($info && !$hasError) {
        $describedBy[] = "{$id}-info";
    }
    $describedByString = !empty($describedBy) ? implode(' ', $describedBy) : null;

    $promptConfig = [
        'id' => $id,
        'value' => $resolvedValue,
        'disabled' => $isDisabled,
        'locked' => $isLockedByConfirm,
        'lockMessage' => $resolvedLockMessage,
        'readonly' => $isReadonly,
        'loading' => $isLoading,
        'loadingMode' => $resolvedLoadingMode,
        'hasContext' => (bool) $hasContext,
        'canSubmitWhenEmpty' => (bool) $canSubmitWhenEmpty,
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
        'suggestionAutoSubmit' => (bool) $suggestionAutoSubmit,
        'mentionsEnabled' => $mentionsEnabled,
        'staticMentions' => $isStaticMentions,
        'mentionTriggers' => $resolvedMentionTriggers,
        'mentionItems' => $resolvedMentionItems,
        'selectedMentions' => $resolvedSelectedMentions,
        'mentionControlledSelected' => $hasControlledSelectedMentions,
        'mentionDebounce' => max(0, (int) $mentionDebounce),
        'mentionMinChars' => max(0, (int) $mentionMinChars),
        'mentionLoading' => (bool) $mentionLoading,
        'mentionInsertMode' => in_array($mentionInsertMode, ['chip', 'inline'], true) ? $mentionInsertMode : 'chip',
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
    vibe:prompt:loading="{{ $isLoading ? '1' : '0' }}"
    vibe:prompt:loading-mode="{{ $resolvedLoadingMode }}"
    vibe:prompt:has-context="{{ $hasContext ? '1' : '0' }}"
    vibe:prompt:can-submit-empty="{{ $canSubmitWhenEmpty ? '1' : '0' }}"
    vibe:prompt:disabled="{{ $isDisabled ? '1' : '0' }}"
    vibe:prompt:locked="{{ $isLockedByConfirm ? '1' : '0' }}"
    vibe:prompt:lock-message="{{ $resolvedLockMessage }}"
    vibe:prompt:readonly="{{ $isReadonly ? '1' : '0' }}"
    @if ($mentionsEnabled) vibe:prompt:mention-loading="{{ $mentionLoading ? '1' : '0' }}" @endif
    x-data="typeof window.vibePromptTextarea === 'function' ? window.vibePromptTextarea(@js($promptConfig)) : {
        promptId: @js($id),
        value: @js($resolvedValue),
        count: {{ mb_strlen($resolvedValue) }},
        files: [],
        isDragging: false,
        clientError: '',
        statusMessage: '',
        isDisabled: {{ $isDisabled ? 'true' : 'false' }},
        isLockedByConfirm: {{ $isLockedByConfirm ? 'true' : 'false' }},
        lockMessage: @js($resolvedLockMessage),
        lockTargetId: '',
        get isEffectivelyDisabled() { return this.isDisabled || this.isLockedByConfirm; },
        isReadonly: {{ $isReadonly ? 'true' : 'false' }},
        isLoading: {{ $isLoading ? 'true' : 'false' }},
        loadingMode: @js($resolvedLoadingMode),
        hasContext: {{ $hasContext ? 'true' : 'false' }},
        canSubmitWhenEmpty: {{ $canSubmitWhenEmpty ? 'true' : 'false' }},
        mentionsEnabled: {{ $mentionsEnabled ? 'true' : 'false' }},
        mentionOpen: false,
        mentionLoading: {{ $mentionLoading ? 'true' : 'false' }},
        mentionParent: null,
        mentionTrigger: '@',
        mentionQuery: '',
        mentionActiveIndex: 0,
        mentionItems: @js($resolvedMentionItems),
        selectedMentions: @js($resolvedSelectedMentions),
        get filteredMentionItems() { return this.mentionParent && Array.isArray(this.mentionParent.children) ? this.mentionParent.children : this.mentionItems; },
        get mentionListboxId() { return this.promptId + '-mentions-listbox'; },
        mentionOptionId(idx) { return this.promptId + '-mention-option-' + idx; },
        get hasContent() { return (this.value || '').trim().length > 0 || this.files.length > 0 || this.selectedMentions.length > 0 || this.hasContext || this.canSubmitWhenEmpty; },
        get canSubmit() { return !this.isEffectivelyDisabled && !this.isReadonly && !this.isLoading && this.hasContent; },
        jumpToBlockingConfirm() {},
        init() {
            var self = this;
            var bound = false;
            var bindPrompt = function () {
                if (bound) return;
                if (typeof window.vibePromptTextarea === 'function') {
                    bound = true;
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
        detectMention() {},
        openMentionChildren() {},
        closeMentionChildren() {},
        selectMention() {},
        removeMention() {},
        applySuggestion() {},
        openPicker() {},
        handleFileChange() {},
        handleDragEnter() {},
        handleDragOver() {},
        handleDragLeave() {},
        handleDrop() {},
        handlePaste() {},
        handleKeydown() {},
        handleActionClick(e) { if (!this.canSubmit && !(this.isLoading && this.loadingMode === 'stop')) e.preventDefault(); },
        removeFile() {},
        clearFiles() {},
        openLightbox() {},
    }"
>
    @if ($mentionsEnabled)
        <script type="application/json" x-ref="mentionPayload">@json(['items' => $resolvedMentionItems, 'selected' => $resolvedSelectedMentions])</script>
    @endif

    <vibe:partials.field-label
        :for="$id"
        :label="$label"
        :required="$isRequired"
        :description="$description"
        :descriptionId="$id . '-description'"
    />

    {{-- Quick Prompt Suggestions Strip (above composer, zero visible scrollbar) --}}
    @if ($hasSuggestionsSlot)
        <div class="vibe-prompt-suggestions flex items-center gap-1.5 overflow-x-auto pb-2" role="group" aria-label="{{ $tx('suggestions_label', 'Quick prompt suggestions') }}">
            {{ $suggestions }}
        </div>
    @elseif (count($normalizedSuggestions) > 0)
        <div class="vibe-prompt-suggestions flex items-center gap-1.5 overflow-x-auto pb-2" role="group" aria-label="{{ $tx('suggestions_label', 'Quick prompt suggestions') }}">
            @foreach ($normalizedSuggestions as $sugIdx => $sug)
                <button
                    type="button"
                    @disabled($isDisabled || $isReadonly)
                    @click="applySuggestion({{ \Illuminate\Support\Js::from($sug) }})"
                    class="shrink-0 inline-flex items-center gap-1.5 rounded-full border border-border/80 bg-card hover:bg-muted/70 px-3 py-1.5 text-xs font-medium text-foreground transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary whitespace-nowrap disabled:pointer-events-none disabled:opacity-50"
                >
                    @if (!empty($sug['icon']))
                        <span aria-hidden="true">{{ $sug['icon'] }}</span>
                    @endif
                    <span>{{ $sug['label'] ?? $sug['prompt'] }}</span>
                </button>
            @endforeach
        </div>
    @endif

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

    {{-- Blocking Confirmation Lock Banner (Kept outside disabled/dimmed composer so Jump button stays operable) --}}
    <div
        x-show="isLockedByConfirm"
        @if (!$isLockedByConfirm) x-cloak @endif
        role="note"
        class="vibe-prompt-lock-banner mb-2 flex items-center justify-between gap-3 rounded-xl border border-border/80 bg-muted/40 px-3 py-2 text-xs text-muted-foreground"
    >
        <span class="inline-flex items-center gap-2 min-w-0">
            <span class="size-1.5 rounded-full bg-warning shrink-0" aria-hidden="true"></span>
            <svg class="size-3.5 shrink-0 text-muted-foreground" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
            </svg>
            <span class="truncate text-foreground/85" x-text="lockMessage">{{ $resolvedLockMessage }}</span>
        </span>
        <button
            type="button"
            @click="jumpToBlockingConfirm()"
            class="shrink-0 inline-flex items-center gap-1 rounded-lg border border-border/80 bg-background text-foreground hover:bg-muted px-2.5 py-1 text-[11px] font-medium transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
        >
            {{ $resolvedLockJump }}
        </button>
    </div>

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
        :class="[isDragging ? 'ring-4 ring-primary/10' : '', isLockedByConfirm ? 'opacity-60 bg-muted/35' : '']"
    >
        {{-- Optional Top Header Slot --}}
        @if ($hasHeaderSlot)
            <div class="px-3.5 pt-2.5 pb-1.5 border-b border-border/60 flex items-center justify-between gap-2 text-xs">
                {{ $header }}
            </div>
        @endif

        {{-- Selected Mention Chips Area (Controlled or Uncontrolled) --}}
        @if ($hasMentionChipsSlot)
            <div class="vibe-prompt-mention-chips px-3.5 pt-2.5 pb-1 flex flex-wrap items-center gap-1.5">
                {{ $mentionChips }}
            </div>
        @elseif ($mentionsEnabled)
            <vibe:partials.prompt-mentions
                part="chips"
                :id="$id"
                :removeMentionAria="$tx('remove_mention_aria', 'Remove :name')"
            />
        @endif

        {{-- Mention / Entity Picker Popover (tethered above composer) --}}
        @if ($mentionsEnabled)
            <vibe:partials.prompt-mentions
                part="popover"
                :id="$id"
                :mentionsLabel="$tx('mentions_label', 'Mention suggestions')"
                :mentionsEmpty="$resolvedMentionEmptyText"
                :mentionsLoading="$tx('mentions_loading', 'Searching...')"
                :mentionsBack="$tx('mentions_back', 'Back')"
                :mentionsVariantsLabel="$tx('mentions_variants', ':count variants')"
            />
        @endif

        {{-- Attachment Preview Strip (Top) --}}
        @if ($preview && $previewPosition !== 'bottom')
            <vibe:partials.prompt-attachments
                :lightbox="$lightbox"
                :previewAria="$tx('preview_image_aria')"
                :removeAria="$tx('remove_file_aria')"
                paddingClass="px-3.5 pt-3 pb-0.5"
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
            @if ($isDisabled || $isLockedByConfirm) disabled @endif
            :disabled="isEffectivelyDisabled"
            @if ($isReadonly) readonly @endif
            @if ($isRequired) required @endif
            aria-invalid="{{ $hasError ? 'true' : 'false' }}"
            @if ($describedByString) aria-describedby="{{ $describedByString }}" @endif
            @if ($enterToSubmit) enterkeyhint="send" @endif
            style="field-sizing: content; max-height: {{ $maxHeight }};"
            @if ($mentionsEnabled)
                role="combobox"
                aria-autocomplete="list"
                :aria-expanded="mentionOpen ? 'true' : 'false'"
                :aria-controls="mentionListboxId"
                :aria-activedescendant="mentionOpen && filteredMentionItems.length > 0 ? mentionOptionId(mentionActiveIndex) : null"
                @click="detectMention()"
                @keyup.left="detectMention()"
                @keyup.right="detectMention()"
            @endif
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
                paddingClass="px-3.5 pb-1.5 pt-1"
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
                        @disabled($isDisabled || $isLockedByConfirm || $isReadonly)
                        :disabled="isEffectivelyDisabled || isReadonly"
                        class="inline-flex items-center justify-center gap-1.5 min-w-8 min-h-8 {{ $attachLabel ? 'px-2.5' : 'size-8' }} rounded-full text-xs font-medium text-muted-foreground hover:text-foreground hover:bg-muted/80 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50"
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

                @if ($hasToolbarStartSlot)
                    {{ $toolbarStart }}
                @elseif ($showPasteHint)
                    <span x-show="files.length === 0" class="hidden sm:inline text-[11px] text-muted-foreground/65 select-none truncate">
                        {{ $enterToSubmit ? $tx('paste_hint') : $tx('paste_hint_no_enter') }}
                    </span>
                @endif

                <button
                    type="button"
                    x-show="files.length > 1 && !isDisabled && !isReadonly"
                    x-cloak
                    @click="clearFiles()"
                    class="inline-flex items-center min-h-7 px-2 rounded-lg text-[11px] font-medium text-muted-foreground hover:text-destructive hover:bg-destructive/10 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                >
                    {{ $tx('clear_files') }}
                </button>
            </div>

            <div class="flex items-center gap-2 shrink-0 ml-auto">
                @if ($showCount && $maxlength)
                    <span class="text-[11px] font-mono tabular-nums text-muted-foreground" id="{{ $id }}-counter">
                        <span x-text="count">0</span>/{{ $maxlength }}
                    </span>
                @endif

                @if ($hasToolbarEndSlot)
                    {{ $toolbarEnd }}
                @endif

                @if ($hasSubmitButtonSlot)
                    {{ $submitButton }}
                @elseif ($showSubmitButton)
                    <button
                        type="{{ $isLoading ? 'button' : $resolvedSubmitType }}"
                        @click="handleActionClick($event)"
                        @disabled($isDisabled || $isLockedByConfirm)
                        :disabled="isEffectivelyDisabled || (isLoading && loadingMode === 'spinner')"
                        :aria-busy="(isLoading && loadingMode === 'spinner') ? 'true' : 'false'"
                        :aria-disabled="(!canSubmit && !(isLoading && loadingMode === 'stop')) ? 'true' : 'false'"
                        :aria-label="isLoading ? (loadingMode === 'spinner' ? @js($resolvedSendingLabel) : @js($resolvedStopLabel)) : @js($resolvedSubmitLabel)"
                        :title="isLoading ? (loadingMode === 'spinner' ? @js($resolvedSendingLabel) : @js($resolvedStopLabel)) : @js($resolvedSubmitLabel)"
                        class="inline-flex items-center justify-center gap-1.5 min-w-8 min-h-8 {{ $submitLabel ? 'px-3.5' : 'size-8' }} rounded-full text-xs font-semibold transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-1"
                        :class="isLoading
                            ? (loadingMode === 'spinner'
                                ? 'bg-muted text-muted-foreground opacity-80 cursor-wait'
                                : 'bg-destructive text-destructive-foreground hover:bg-destructive/90 cursor-pointer shadow-xs')
                            : (canSubmit
                                ? 'bg-primary text-primary-foreground hover:bg-primary/90 active:scale-95 cursor-pointer shadow-xs'
                                : 'bg-muted/80 text-muted-foreground/60 cursor-not-allowed')"
                    >
                        <template x-if="isLoading && loadingMode === 'spinner'">
                            <svg class="size-4 animate-spin shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                        </template>
                        <template x-if="isLoading && loadingMode !== 'spinner'">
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
                            <span x-text="isLoading ? (loadingMode === 'spinner' ? @js($resolvedSendingLabel) : @js($resolvedStopLabel)) : @js($resolvedSubmitLabel)"></span>
                        @endif
                    </button>
                @endif
            </div>
        </div>

        {{-- Drag-and-drop overlay --}}
        <div
            x-show="isDragging"
            x-cloak
            aria-hidden="true"
            class="pointer-events-none absolute -inset-px z-30 flex flex-col items-center justify-center gap-1.5 rounded-[inherit] border-[1.5px] border-dashed border-primary/70 bg-background/85 dark:bg-card/85 backdrop-blur-xs text-primary px-4 text-center {{ $shellRadius }}"
        >
            <svg class="size-5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48"/>
            </svg>
            <span class="text-xs font-medium tracking-tight">{{ $tx('drop_overlay') }}</span>
        </div>
    </div>

    {{-- Polite Live Region for Screen Readers --}}
    <p role="status" aria-live="polite" class="sr-only" x-text="statusMessage"></p>

    {{-- Server Validation Error / Helper Info --}}
    <vibe:partials.field-message :id="$id" :hasError="$hasError" :errorMessage="$errorMessage" :info="$info" marginClass="mt-2 px-1" />

    {{-- Client-Side File Validation Error --}}
    <p x-show="clientError" x-cloak role="alert" class="mt-1.5 text-xs font-medium text-destructive flex items-center gap-1">
        <svg class="size-3.5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10" />
            <line x1="12" y1="7.5" x2="12" y2="12.75" />
            <circle cx="12" cy="16.25" r="1.15" fill="currentColor" stroke="none" />
        </svg>
        <span x-text="clientError"></span>
    </p>
</div>
