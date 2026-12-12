@blaze

@props([
    'label' => null,
    'id' => null,
    'name' => null,
    'separator' => ',', // Separator utama (input & POST), misal ',', '|', ';'
    'delimiters' => null, // Array/string karakter pemisah input tambahan, default: [$separator, 'Enter', ';']
    'postSeparator' => null, // Separator khusus saat form POST jika ingin berbeda dari $separator
    'postFormat' => 'string', // 'string' (contoh: 'laravel,nextjs,php'), 'array' (name[]), 'json'
    'value' => [],
    'badgeVariant' => 'secondary', // secondary, primary, outline, cycle
    'colorCycle' => ['info', 'primary', 'success', 'warning', 'secondary', 'purple'],
    'max' => null,
    'min' => null,
    'allowDuplicates' => false,
    'caseSensitive' => false,
    'placeholder' => null,
    'clearable' => true,
    'copyable' => false,
    'size' => 'md', // xs, sm, md, lg, xl
    'variant' => 'primary', // primary, outline, filled, flush, ghost
    'disabled' => false,
    'readonly' => false,
    'description' => null,
    'info' => null,
    'error' => null,
    'errorName' => null,
    'wrapperClass' => null,
    'animation' => false,
])

@php
    $name = $name ?? $attributes->whereStartsWith('wire:model')->first();
    $id = $id ?? ($name ?? 'input-multiple-' . bin2hex(random_bytes(4)));
    $errorKey = $errorName ?? ($name ? str_replace(['[', ']'], ['.', ''], rtrim($name, ']')) : null);

    $hasError = !empty($error) || ($errorKey && $errors->has($errorKey));
    $errorMessage = $error && !is_bool($error) ? $error : ($errorKey ? $errors->first($errorKey) : null);

    $isDisabled = $disabled || ($attributes->has('disabled') && $attributes->get('disabled') !== false);
    $isReadonly = $readonly || ($attributes->has('readonly') && $attributes->get('readonly') !== false);
    $isRequired = $attributes->has('required') && $attributes->get('required') !== false;

    $wireModel = $attributes->wire('model')->value();
    $resolvedPlaceholder = $placeholder ?? __('vibe/input.multiple_placeholder');

    $rawExtraClass = trim((string) $attributes->get('class', ''));
    $wrapperTokens = [];
    $controlTokens = [];
    foreach (preg_split('/\s+/', $rawExtraClass, -1, PREG_SPLIT_NO_EMPTY) as $token) {
        $baseToken = preg_replace('/^(?:[a-z0-9-]+:)+/i', '', $token);
        if (preg_match('/^(?:w-|min-w-|max-w-|col-span-|col-start-|col-end-|row-span-|row-start-|row-end-|flex-|grow(?:$|\/|-)|shrink(?:$|\/|-)|basis-|order-|self-|justify-self-|place-self-|m-|mx-|my-|mt-|mr-|mb-|ml-|ms-|me-|-m)/', $baseToken)) {
            $wrapperTokens[] = $token;
        } else {
            $controlTokens[] = $token;
        }
    }
    $wrapperExtraClass = implode(' ', $wrapperTokens);
    $controlExtraClass = implode(' ', $controlTokens);
    $wrapperAttrBag = new \Illuminate\View\ComponentAttributeBag($wrapperExtraClass !== '' ? ['class' => $wrapperExtraClass] : []);
    $controlAttrBag = new \Illuminate\View\ComponentAttributeBag($controlExtraClass !== '' ? ['class' => $controlExtraClass] : []);

    // Normalisasi nilai awal dari old(), $value, atau attribute
    $defaultInitial = $value ?? ($attributes->get('value') ?? []);
    $initialRaw = $name ? old($errorKey ?? $name, $defaultInitial) : $defaultInitial;
    $initialItems = [];
    if (is_array($initialRaw)) {
        $initialItems = array_values(array_filter(array_map('trim', $initialRaw)));
    } elseif (!empty($initialRaw) && is_string($initialRaw)) {
        $parseSep = $separator ?: ',';
        $initialItems = array_values(array_filter(array_map('trim', explode($parseSep, $initialRaw))));
    }

    $actualPostSeparator = $postSeparator !== null ? $postSeparator : ($separator ?: ',');

    // Delimiters array normalized
    $delimitersList = [];
    if (!empty($delimiters)) {
        $delimitersList = is_array($delimiters) ? $delimiters : array_map('trim', explode(',', $delimiters));
    } else {
        $delimitersList = array_values(array_unique([$separator ?: ',', 'Enter', ';']));
    }

    // Styling container & embedded badges
    [$sizeBase, $sizeRadius, $sizeHorizontalPad, $badgeSizeClass, $badgeRemoveSizeClass, $inputInlineTextClass] = match ($size) {
        'xs' => ['min-h-7 text-xs py-0.5 gap-1', 'rounded-md', 'px-2.5', 'h-5 px-1.5 text-[10px] gap-1 rounded-sm', 'size-2.5', 'text-xs'],
        'sm' => ['min-h-8 text-xs py-1 gap-1.5', 'rounded-md', 'px-3', 'h-5.5 px-2 text-[11px] gap-1 rounded-sm', 'size-2.5', 'text-xs'],
        'lg' => ['min-h-10 text-sm py-1.5 gap-2', 'rounded-lg', 'px-4', 'h-6.5 px-2.5 text-xs gap-1.5 rounded-md', 'size-3', 'text-sm'],
        'xl' => ['min-h-11 text-base py-1.5 gap-2.5', 'rounded-xl', 'px-5', 'h-7 px-3 text-sm gap-2 rounded-lg', 'size-3.5', 'text-base'],
        default => ['min-h-9 text-sm py-1 gap-1.5', 'rounded-lg', 'px-3.5', 'h-6 px-2 text-xs gap-1.5 rounded-md', 'size-3', 'text-sm'],
    };

    $sizeClasses = $variant === 'flush'
        ? "{$sizeBase} rounded-none px-0"
        : "{$sizeBase} {$sizeRadius} {$sizeHorizontalPad}";

    $variantClasses = match ($variant) {
        'filled' => $hasError
            ? 'bg-destructive/10 border border-destructive text-destructive focus-within:bg-background focus-within:border-destructive focus-within:ring-2 focus-within:ring-destructive/20'
            : 'bg-muted/60 border border-transparent hover:bg-muted/80 focus-within:bg-background focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20',
        'flush' => $hasError
            ? 'border-b border-destructive text-destructive bg-transparent focus-within:border-destructive focus-within:ring-0'
            : 'border-b border-input bg-transparent focus-within:border-primary focus-within:ring-0',
        'ghost' => $hasError
            ? 'border-transparent text-destructive bg-transparent focus-within:ring-2 focus-within:ring-destructive/20'
            : 'border-transparent bg-transparent hover:bg-muted/40 focus-within:bg-transparent focus-within:ring-2 focus-within:ring-primary/20',
        'outline' => $hasError
            ? 'border border-destructive bg-background text-destructive shadow-2xs focus-within:border-destructive focus-within:ring-2 focus-within:ring-destructive/20'
            : 'border border-input bg-background shadow-2xs focus-within:border-ring focus-within:ring-2 focus-within:ring-ring/20',
        'primary' => $hasError
            ? 'border border-destructive bg-background text-destructive shadow-2xs focus-within:border-destructive focus-within:ring-2 focus-within:ring-destructive/20'
            : 'border border-input bg-background shadow-2xs focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20',
        default => $hasError
            ? 'border border-destructive bg-background text-destructive shadow-2xs focus-within:border-destructive focus-within:ring-2 focus-within:ring-destructive/20'
            : 'border border-input bg-background shadow-2xs focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20',
    };

    $stateControlClasses = '';
    if ($isDisabled) {
        $stateControlClasses = 'opacity-50 pointer-events-none bg-muted/40 cursor-not-allowed';
    } elseif ($isReadonly) {
        $stateControlClasses = 'bg-muted/20 cursor-default';
    }

    $animationClass = match ($animation) {
        true, 'auto' => ($hasError ? 'animate-vibe-shake' : ''),
        'shake' => 'animate-vibe-shake',
        'pop', 'bounce' => 'animate-vibe-pop',
        'pulse' => 'animate-vibe-pulse',
        'wobble' => 'animate-vibe-wobble',
        default => '',
    };

    $controlClasses = trim("vibe-input-control relative flex flex-wrap items-center w-full transition-colors duration-150 cursor-text {$sizeClasses} {$variantClasses} {$stateControlClasses} {$animationClass}");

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

    $multiI18n = [
        'tagAdded' => __('vibe/input.tag_added'),
        'tagRemoved' => __('vibe/input.tag_removed'),
        'tagsCleared' => __('vibe/input.tags_cleared'),
        'copiedShort' => __('vibe/input.copied_short'),
        'copyFailed' => __('vibe/input.copy_failed'),
    ];
@endphp

<div {{ $wrapperAttrBag->twMerge(['class' => trim("vibe-input-multiple w-full {$wrapperClass}")]) }} id="{{ $id }}-container">
    <vibe:partials.field-label
        :for="$id . '-input'"
        :label="$label"
        :required="$isRequired"
        :description="$description"
        :descriptionId="$id . '-description'"
    />

    <div
        x-data="{
            items: @js($initialItems),
            inputValue: '',
            separator: @js($separator ?: ','),
            delimiters: @js($delimitersList),
            actualPostSeparator: @js($actualPostSeparator),
            postFormat: @js($postFormat),
            badgeVariant: @js($badgeVariant),
            colorCycle: @js($colorCycle),
            max: {{ $max !== null ? (int) $max : 'null' }},
            min: {{ $min !== null ? (int) $min : 'null' }},
            allowDuplicates: {{ $allowDuplicates ? 'true' : 'false' }},
            caseSensitive: {{ $caseSensitive ? 'true' : 'false' }},
            disabled: {{ $isDisabled ? 'true' : 'false' }},
            readonly: {{ $isReadonly ? 'true' : 'false' }},
            copied: false,
            statusMessage: '',
            i18n: @js($multiI18n),

            announce(msg) {
                this.statusMessage = '';
                setTimeout(() => {
                    this.statusMessage = msg;
                }, 20);
            },

            init() {
                // Integrasi dengan event eksternal vibe:form restoreFromStorage()
                this.$nextTick(() => {
                    let hidden = this.$refs.hiddenInput;
                    if (hidden) {
                        hidden.addEventListener('input', (e) => {
                            let val = e.target.value;
                            if (typeof val === 'string' && val !== '') {
                                let parsed = this.parseItems(val);
                                if (JSON.stringify(parsed) !== JSON.stringify(this.items)) {
                                    this.items = parsed;
                                }
                            } else if (val === '' && this.items.length > 0) {
                                this.items = [];
                            }
                        });
                    }
                });
            },

            getCharSeps() {
                let seps = Array.isArray(this.delimiters) && this.delimiters.length > 0 
                    ? [...this.delimiters] 
                    : [this.separator, ';'];
                if (this.separator && !seps.includes(this.separator)) {
                    seps.push(this.separator);
                }
                return seps.filter(s => s !== 'Enter').map(s => s.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'));
            },

            parseItems(inputStr) {
                if (!inputStr) return [];
                let escaped = this.getCharSeps();
                if (escaped.length === 0) escaped = [','];
                let regex = new RegExp('[' + escaped.join('') + '\\r\\n]+', 'g');
                return String(inputStr)
                    .split(regex)
                    .map(s => s.trim())
                    .filter(Boolean);
            },

            addItem(str) {
                let clean = (str || '').trim();
                if (!clean) return;
                if (this.max !== null && this.items.length >= this.max) return;

                if (!this.allowDuplicates) {
                    let exists = this.caseSensitive
                        ? this.items.includes(clean)
                        : this.items.some(item => item.toLowerCase() === clean.toLowerCase());
                    if (exists) return;
                }

                this.items.push(clean);
                this.syncHidden();
                this.announce(this.i18n.tagAdded.replace(':tag', clean).replace(':count', this.items.length));
            },

            addFromInput() {
                if (!this.inputValue) return;
                let tokens = this.parseItems(this.inputValue);
                if (tokens.length > 0) {
                    tokens.forEach(tok => this.addItem(tok));
                } else if (this.inputValue.trim()) {
                    this.addItem(this.inputValue.trim());
                }
                this.inputValue = '';
                this.syncHidden();
            },

            handleInput(e) {
                if (this.disabled || this.readonly) return;
                let val = this.inputValue;
                let charSeps = this.getCharSeps();
                if (charSeps.length > 0) {
                    let regex = new RegExp('[' + charSeps.join('') + ']');
                    if (regex.test(val)) {
                        this.addFromInput();
                    }
                }
            },

            handleKeydown(e) {
                if (this.disabled || this.readonly) return;

                if (e.key === 'Enter' && (e.isComposing || e.keyCode === 229)) {
                    e.preventDefault();
                    return;
                }

                let isDelimiterKey = (e.key === 'Enter') || 
                    (e.key === this.separator) || 
                    (Array.isArray(this.delimiters) && this.delimiters.includes(e.key));

                if (isDelimiterKey) {
                    e.preventDefault();
                    this.addFromInput();
                    return;
                }

                if (e.key === 'Backspace' && this.inputValue === '') {
                    if (this.items.length > 0) {
                        e.preventDefault();
                        this.removeItem(this.items.length - 1);
                    }
                }
            },

            handlePaste(e) {
                if (this.disabled || this.readonly) return;
                e.preventDefault();
                let pasteText = (e.clipboardData || window.clipboardData)?.getData('text');
                if (!pasteText) return;

                let tokens = this.parseItems(pasteText);
                if (tokens.length > 0) {
                    tokens.forEach(tok => this.addItem(tok));
                }
                this.inputValue = '';
                this.syncHidden();
            },

            removeItem(index) {
                if (this.disabled || this.readonly) return;
                if (this.min !== null && this.items.length <= this.min) return;
                const removed = this.items.splice(index, 1)[0];
                this.syncHidden();
                if (removed !== undefined) {
                    this.announce(this.i18n.tagRemoved.replace(':tag', removed).replace(':count', this.items.length));
                }
                this.$nextTick(() => {
                    this.$refs.textInput?.focus();
                });
            },

            clearAll() {
                if (this.disabled || this.readonly) return;
                if (this.min !== null && this.items.length <= this.min) return;
                this.items = (this.min !== null && this.min > 0) ? this.items.slice(0, this.min) : [];
                this.inputValue = '';
                this.syncHidden();
                this.announce(this.i18n.tagsCleared);
                this.$nextTick(() => {
                    this.$refs.textInput?.focus();
                });
            },

            copyAll() {
                let text = this.items.join(this.actualPostSeparator);
                if (!navigator.clipboard) return;
                navigator.clipboard.writeText(text).then(() => {
                    this.copied = true;
                    this.announce(this.i18n.copiedShort);
                    setTimeout(() => { this.copied = false; }, 2000);
                }).catch(() => {
                    this.announce(this.i18n.copyFailed);
                });
            },

            syncHidden() {
                this.$nextTick(() => {
                    let hidden = this.$refs.hiddenInput;
                    if (hidden) {
                        hidden.dispatchEvent(new Event('input', { bubbles: true }));
                        hidden.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                });
            },

            getBadgeClasses(index) {
                if (this.badgeVariant === 'cycle') {
                    const cycle = [
                        'bg-info/15 text-info border-info/30 hover:bg-info/20',
                        'bg-primary/15 text-primary border-primary/30 hover:bg-primary/20',
                        'bg-success/15 text-success border-success/30 hover:bg-success/20',
                        'bg-warning/15 text-warning border-warning/30 hover:bg-warning/20',
                        'bg-purple-500/15 text-purple-600 dark:text-purple-400 border-purple-500/30 hover:bg-purple-500/20',
                        'bg-pink-500/15 text-pink-600 dark:text-pink-400 border-pink-500/30 hover:bg-pink-500/20',
                        'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border-emerald-500/30 hover:bg-emerald-500/20',
                        'bg-cyan-500/15 text-cyan-600 dark:text-cyan-400 border-cyan-500/30 hover:bg-cyan-500/20',
                    ];
                    return cycle[index % cycle.length];
                }
                if (this.badgeVariant === 'primary') {
                    return 'bg-primary text-primary-foreground border-transparent shadow-2xs';
                }
                if (this.badgeVariant === 'outline') {
                    return 'bg-transparent text-foreground border-border hover:bg-muted';
                }
                return 'bg-muted/80 text-foreground border-border/70 hover:bg-muted';
            }
        }"
        @click="$refs.textInput?.focus()"
        {{ $controlAttrBag->twMerge(['class' => $controlClasses]) }}
    >
        {{-- Badges / Chips Display --}}
        <template x-for="(item, index) in items" :key="index + '-' + item">
            <span 
                class="inline-flex items-center font-medium border select-none transition-colors shrink-0 max-w-full {{ $badgeSizeClass }}"
                :class="getBadgeClasses(index)"
            >
                <span x-text="item" class="truncate max-w-50"></span>
                <button
                    type="button"
                    @click.stop="removeItem(index)"
                    :disabled="disabled || readonly || (min !== null && items.length <= min)"
                    :class="{ 'opacity-30 cursor-not-allowed': min !== null && items.length <= min }"
                    class="relative inline-flex items-center justify-center hover:text-destructive hover:bg-destructive/10 rounded-xs p-0.5 transition-colors cursor-pointer shrink-0 before:content-[''] before:absolute before:-inset-1.5 before:min-w-6 before:min-h-6 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                    :aria-label="@js(__('vibe/input.remove_tag')) + ' ' + item"
                >
                    <svg class="{{ $badgeRemoveSizeClass }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m16 8-8 8m0-8 8 8" />
                    </svg>
                </button>
            </span>
        </template>

        {{-- Free-text Inline Input --}}
        <input
            type="text"
            id="{{ $id }}-input"
            x-ref="textInput"
            vibe:error="{{ $id }}-error"
            x-model="inputValue"
            @input="handleInput($event)"
            @keydown="handleKeydown($event)"
            @paste="handlePaste($event)"
            @blur="addFromInput()"
            :placeholder="items.length === 0 ? @js($resolvedPlaceholder) : ''"
            :disabled="disabled"
            @if ($isReadonly) readonly @endif
            @if ($isRequired) :required="items.length === 0" @endif
            aria-invalid="{{ $hasError ? 'true' : 'false' }}"
            @if ($describedByString) aria-describedby="{{ $describedByString }}" @endif
            class="flex-1 min-w-25 bg-transparent text-foreground placeholder:text-muted-foreground focus:outline-none border-none p-0 {{ $inputInlineTextClass }} font-medium leading-none"
        />

        {{-- Trailing Actions: Copy All & Clear All --}}
        <div class="ml-auto flex items-center gap-1 shrink-0" @click.stop>
            @if ($copyable)
                <button
                    type="button"
                    @click="copyAll()"
                    x-show="items.length > 0 && !disabled"
                    x-cloak
                    :title="copied ? @js(__('vibe/input.copied_short')) : @js(__('vibe/input.copy_all'))"
                    aria-label="{{ __('vibe/input.copy_all') }}"
                    class="min-w-6 min-h-6 p-1 rounded-md text-muted-foreground hover:text-foreground hover:bg-muted transition-colors cursor-pointer flex items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                >
                    <svg x-show="!copied" class="size-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="14" height="14" x="8" y="8" rx="2" ry="2" />
                        <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />
                    </svg>
                    <svg x-show="copied" x-cloak class="size-3.5 text-success" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12" />
                    </svg>
                </button>
            @endif

            @if ($clearable)
                <button
                    type="button"
                    @click="clearAll()"
                    x-show="items.length > 0 && !disabled && !readonly && (min === null || items.length > min)"
                    x-cloak
                    title="{{ __('vibe/input.clear_all') }}"
                    aria-label="{{ __('vibe/input.clear_all') }}"
                    class="min-w-6 min-h-6 p-1 rounded-md text-muted-foreground hover:text-destructive hover:bg-destructive/10 transition-colors cursor-pointer flex items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                >
                    <svg class="size-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="m14.5 9.5-5 5m0-5 5 5" />
                    </svg>
                </button>
            @endif
        </div>

        {{-- Hidden Input(s) for Native Form POST & vibe:form --}}
        @if ($postFormat === 'array')
            <template x-for="(item, index) in items" :key="'post-' + index + '-' + item">
                <input type="hidden" @if ($name) name="{{ $name }}[]" @endif :value="item" />
            </template>
            <input 
                type="hidden" 
                id="{{ $id }}" 
                x-ref="hiddenInput" 
                :value="items.join(actualPostSeparator)" 
                @if($wireModel) wire:model="{{ $wireModel }}" @endif 
            />
        @elseif ($postFormat === 'json')
            <input 
                type="hidden" 
                id="{{ $id }}" 
                @if($name) name="{{ $name }}" @endif 
                x-ref="hiddenInput" 
                :value="JSON.stringify(items)" 
                @if($wireModel) wire:model="{{ $wireModel }}" @endif 
            />
        @else
            {{-- Default: string terpisah post-separator (misal: laravel,nextjs,php) --}}
            <input 
                type="hidden" 
                id="{{ $id }}" 
                @if($name) name="{{ $name }}" @endif 
                x-ref="hiddenInput" 
                :value="items.join(actualPostSeparator)" 
                @if($wireModel) wire:model="{{ $wireModel }}" @endif 
            />
        @endif
    </div>

    <p role="status" aria-live="polite" class="sr-only" x-text="statusMessage"></p>

    <vibe:partials.field-message :id="$id" :hasError="$hasError" :errorMessage="$errorMessage" :info="$info" />
</div>
