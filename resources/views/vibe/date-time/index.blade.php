@blaze

@props([
    'id' => null,
    'name' => null,
    'startName' => null,
    'endName' => null,
    'label' => null,
    'description' => null,
    'placeholder' => null,
    'startPlaceholder' => null,
    'endPlaceholder' => null,
    'startTimeLabel' => null,
    'endTimeLabel' => null,
    'timeLabel' => null,
    'startLabel' => null,
    'endLabel' => null,
    'type' => 'single', // single, datetime, range, datetime-range, multiple, time, month
    'mode' => null,
    'value' => null,
    'format' => null,
    'displayFormat' => null,
    'time24' => true,
    'minuteStep' => 1,
    'secondStep' => 1,
    'showSeconds' => false,
    'min' => null,
    'max' => null,
    'minDate' => null,
    'maxDate' => null,
    'minRange' => null,
    'maxRange' => null,
    'disabledDates' => [],
    'disabledDaysOfWeek' => [],
    'markers' => [],
    'locale' => null,
    'firstDayOfWeek' => 1,
    'inline' => false,
    'clearable' => true,
    'presets' => false,
    'dualMonth' => false,
    'size' => 'md', // xs, sm, md, lg, xl
    'variant' => 'primary', // primary, outline
    'error' => null,
    'errorName' => null,
    'required' => false,
    'disabled' => false,
    'readonly' => false,
])

@php
    $normalizeDate = function ($val) {
        if ($val instanceof \DateTimeInterface) {
            return $val->format('Y-m-d H:i:s');
        }
        if (is_array($val)) {
            return array_map(function ($item) {
                return $item instanceof \DateTimeInterface ? $item->format('Y-m-d H:i:s') : $item;
            }, $val);
        }
        return $val;
    };

    $effectiveMinDate = $normalizeDate($minDate ?? $min);
    $effectiveMaxDate = $normalizeDate($maxDate ?? $max);
    $resolvedValue = $normalizeDate($value);
    $resolvedMode = $mode ?? $type;
    $resolvedLocale = $locale ?? app()->getLocale();
    $wireModel = $attributes->wire('model');
    $wireModelName = $wireModel ? ($wireModel->value() ?: null) : null;
    $isWireLive = $wireModel ? $wireModel->hasModifier('live') : false;
    $name = $name ?? ($wireModelName ?: $attributes->whereStartsWith('wire:model')->first());
    $dtId = $id ?? ($name ? 'dt-' . str_replace(['[', ']', '.'], ['-', '', '-'], $name) : 'vibe-dt-' . Str::random(8));

    $errorKey = $errorName ?? ($name ? str_replace(['[', ']'], ['.', ''], rtrim($name, ']')) : null);
    $hasError = !empty($error) || ($errorKey && $errors->has($errorKey));
    $errorMessage = ($error && !is_bool($error)) ? $error : ($errorKey ? $errors->first($errorKey) : null);

    $rawTranslations = trans('vibe/date-time', [], $resolvedLocale);
    if (!is_array($rawTranslations)) {
        $rawTranslations = trans('vibe::vibe/date-time', [], $resolvedLocale);
    }
    $i18n = is_array($rawTranslations) ? $rawTranslations : [];

    $effectiveStartTimeLabel = $startTimeLabel ?? $startLabel;
    $effectiveEndTimeLabel = $endTimeLabel ?? $endLabel;

    if (!isset($i18n['timeLabels']) || !is_array($i18n['timeLabels'])) {
        $i18n['timeLabels'] = [];
    }
    if ($effectiveStartTimeLabel) {
        $i18n['timeLabels']['startTime'] = $effectiveStartTimeLabel;
    }
    if ($effectiveEndTimeLabel) {
        $i18n['timeLabels']['endTime'] = $effectiveEndTimeLabel;
    }
    if ($timeLabel) {
        $i18n['timeLabels']['time'] = $timeLabel;
    }

    $placeholders = $i18n['placeholders'] ?? [];
    $defaultPlaceholder = match($resolvedMode) {
        'time' => $placeholders['time'] ?? 'Select time',
        'time-range' => $placeholders['time_range'] ?? 'Select time range',
        'datetime' => $placeholders['datetime'] ?? 'Select date & time',
        'range' => $placeholders['range'] ?? 'Select date range',
        'datetime-range' => $placeholders['datetime_range'] ?? 'Select date & time range',
        'multiple' => $placeholders['multiple'] ?? 'Select multiple dates',
        'month' => $placeholders['month'] ?? 'Select month & year',
        default => $placeholders['date'] ?? 'Select date',
    };
    $inputPlaceholder = $placeholder ?? $defaultPlaceholder;
    $startPlaceholder = $startPlaceholder ?? ($placeholders['start'] ?? 'Start Date');
    $endPlaceholder = $endPlaceholder ?? ($placeholders['end'] ?? 'End Date');

    [$sizeClasses, $iconSize] = match ($size) {
        'xs' => ['h-7 text-xs rounded-md pl-7 ' . ($clearable ? 'pr-12' : 'pr-7'), 'size-3.5 left-2'],
        'sm' => ['h-8 text-xs rounded-md pl-8 ' . ($clearable ? 'pr-13' : 'pr-8'), 'size-3.5 left-2.5'],
        'lg' => ['h-10 text-sm rounded-lg pl-10 ' . ($clearable ? 'pr-14' : 'pr-10'), 'size-4.5 left-3'],
        'xl' => ['h-11 text-base rounded-xl pl-11 ' . ($clearable ? 'pr-15' : 'pr-11'), 'size-5 left-3.5'],
        default => ['h-9 text-sm rounded-lg pl-9 ' . ($clearable ? 'pr-13' : 'pr-9'), 'size-4 left-3'],
    };

    $variantClasses = match ($variant) {
        'outline' => $hasError 
            ? 'border border-destructive text-destructive focus-visible:border-destructive focus-visible:ring-2 focus-visible:ring-destructive/20' 
            : 'border border-input bg-background text-foreground shadow-2xs hover:border-ring/50 focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/20',
        'primary' => $hasError 
            ? 'border border-destructive text-destructive focus-visible:border-destructive focus-visible:ring-2 focus-visible:ring-destructive/20' 
            : 'border border-input bg-background text-foreground shadow-2xs hover:border-primary/50 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/20',
        default => $hasError 
            ? 'border border-destructive text-destructive focus-visible:border-destructive focus-visible:ring-2 focus-visible:ring-destructive/20' 
            : 'border border-input bg-background text-foreground shadow-2xs hover:border-primary/50 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/20',
    };

    $configJson = json_encode([
        'id' => $dtId,
        'mode' => $resolvedMode,
        'locale' => $resolvedLocale,
        'firstDayOfWeek' => (int) $firstDayOfWeek,
        'time24' => (bool) $time24,
        'minuteStep' => (int) $minuteStep,
        'secondStep' => (int) $secondStep,
        'showSeconds' => (bool) $showSeconds,
        'minDate' => $effectiveMinDate,
        'maxDate' => $effectiveMaxDate,
        'minRange' => $minRange !== null ? (int) $minRange : null,
        'maxRange' => $maxRange !== null ? (int) $maxRange : null,
        'disabledDates' => (array) $disabledDates,
        'disabledDaysOfWeek' => (array) $disabledDaysOfWeek,
        'markers' => (object) $markers,
        'inline' => (bool) $inline,
        'clearable' => (bool) $clearable,
        'presets' => $presets,
        'dualMonth' => (bool) $dualMonth,
        'startName' => $startName,
        'endName' => $endName,
        'format' => $format ?: '',
        'displayFormat' => $displayFormat ?: '',
        'value' => $resolvedValue,
        'wireModelName' => $wireModelName,
        'isWireLive' => (bool) $isWireLive,
    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
@endphp

@pushOnce('head', 'vibe-date-time')
    @vite(['resources/js/vibe/date-time.js'])
    <script>
        window.VibeDateTimeI18n = window.VibeDateTimeI18n || {};
        window.__vibeDateTimeStub = window.__vibeDateTimeStub || function (cfg, initialValue) {
            var dict = (window.VibeDateTimeI18n && cfg.locale && window.VibeDateTimeI18n[cfg.locale]) || {};
            return {
                id: cfg.id,
                mode: cfg.mode,
                locale: cfg.locale,
                wireModelName: cfg.wireModelName,
                isWireLive: !!cfg.isWireLive,
                value: initialValue,
                isOpen: !!cfg.inline,
                openUp: false,
                viewMode: 'days',
                currentMonth: new Date().getMonth(),
                currentYear: new Date().getFullYear(),
                yearsStart: Math.floor(new Date().getFullYear() / 12) * 12,
                selectedDate: null,
                rangeStart: null,
                rangeEnd: null,
                hoverDate: null,
                multipleDates: [],
                presets: cfg.presets || [],
                activePreset: null,
                get rangeDaysCount() { return 0; },
                get availablePresets() { return []; },
                time: { hours: 12, minutes: 0, seconds: 0, period: 'AM' },
                endTime: { hours: 12, minutes: 0, seconds: 0, period: 'PM' },
                inputText: '',
                inputStartText: '',
                inputEndText: '',
                formValue: '',
                weekDayNames: dict.daysShort || [],
                dict: dict,
                init() {
                    var self = this;
                    var isBound = false;
                    var bindDt = function () {
                        if (isBound) return;
                        if (typeof window.vibeDateTime === 'function') {
                            isBound = true;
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
                    window.addEventListener('vibe-date-time-ready', bindDt, { once: true });
                    var timer = setInterval(function () {
                        if (typeof window.vibeDateTime === 'function') {
                            bindDt();
                        }
                    }, 25);
                    setTimeout(function () { clearInterval(timer); }, 3000);
                },
                prevMonth() {}, nextMonth() {}, prevDecade() {}, nextDecade() {},
                canPrevMonth() { return true; }, canNextMonth() { return true; },
                isMonthDisabled() { return false; }, isYearDisabled() { return false; },
                get yearsList() { return []; }, get secondMonthLabel() { return ''; }, get secondMonthDays() { return []; },
                setYear() {}, setMonth() {}, toggleViewMode() {},
                getMonthDays() { return []; },
                selectDay() {}, onDayHover() {}, selectPreset() {},
                updateTime() {}, setTimeNow() {}, stepTime() {}, onTimeInput() {}, onTimeBlur() {}, onTimeKeydown() {}, onTimeWheel() {}, onTimeFocus() {}, getTimeValue() {}, clear() {}, apply() {}, onManualInput() {},
                adjustPosition() {}
            };
        };
    </script>
@endPushOnce

@pushOnce('head', 'vibe-date-time-i18n-' . md5((string) $resolvedLocale))
    <script>
        window.VibeDateTimeI18n = window.VibeDateTimeI18n || {};
        window.VibeDateTimeI18n[@js($resolvedLocale)] = @js($i18n);
    </script>
@endPushOnce

<div
    vibe:date-time
    class="vibe-date-time w-full space-y-1.5 text-left {{ $attributes->get('class') }}"
    :class="{ 'relative z-50': isOpen }"
    x-data="(function(cfg,val){return typeof window.vibeDateTime==='function'?window.vibeDateTime(Object.assign(cfg,{value:val})):(typeof window.__vibeDateTimeStub==='function'?window.__vibeDateTimeStub(cfg,val):{id:cfg.id,mode:cfg.mode,locale:cfg.locale,wireModelName:cfg.wireModelName,isWireLive:!!cfg.isWireLive,value:val,isOpen:!!cfg.inline,openUp:false,viewMode:'days',currentMonth:0,currentYear:2026,yearsStart:2020,selectedDate:null,rangeStart:null,rangeEnd:null,hoverDate:null,multipleDates:[],presets:cfg.presets||[],activePreset:null,rangeDaysCount:0,availablePresets:[],time:{hours:12,minutes:0,seconds:0,period:'AM'},endTime:{hours:12,minutes:0,seconds:0,period:'PM'},inputText:'',inputStartText:'',inputEndText:'',formValue:'',weekDayNames:[],dict:{},prevMonth(){},nextMonth(){},prevDecade(){},nextDecade(){},setYear(){},setMonth(){},toggleViewMode(){},getMonthDays(){return[]},selectDay(){},onDayHover(){},selectPreset(){},updateTime(){},setTimeNow(){},stepTime(){},onTimeInput(){},onTimeBlur(){},onTimeKeydown(){},onTimeWheel(){},onTimeFocus(){},getTimeValue(){},clear(){},apply(){},onManualInput(){},adjustPosition(){}});})({{ $configJson }}, @if ($wireModelName) (typeof $wire !== 'undefined' ? $wire.entangle('{{ $wireModelName }}'){{ $isWireLive ? '.live' : '' }} : @js($resolvedValue)) @else @js($resolvedValue) @endif)"
    @if (!$inline)
        @click.outside="isOpen = false"
        @keydown.escape.window="isOpen = false"
    @endif
>
    {{-- Label --}}
    @if ($label)
        <label for="{{ $dtId }}" class="block text-xs font-semibold text-foreground select-none">
            {{ $label }}
            @if ($required)
                <span class="text-destructive font-bold ml-0.5">*</span>
            @endif
        </label>
    @endif

    {{-- Hidden Form Input(s) for Backend Submission & Form Listeners --}}
    @if ($name)
        <input 
            type="hidden" 
            id="{{ $dtId }}-value"
            name="{{ $name }}" 
            :value="formValue" 
            x-ref="hiddenInput"
        />
    @endif
    @if ($startName)
        <input type="hidden" name="{{ $startName }}" :value="inputStartText" />
    @endif
    @if ($endName)
        <input type="hidden" name="{{ $endName }}" :value="inputEndText" />
    @endif

    {{-- Interactive Input Trigger (if not inline) --}}
    @if (!$inline)
        <div class="relative w-full" :class="{ 'z-50': isOpen }">
            {{-- Leading Icon (Calendar or Clock) --}}
            <span class="absolute top-1/2 -translate-y-1/2 {{ $iconSize }} flex items-center justify-center text-muted-foreground pointer-events-none z-10">
                @if (in_array($resolvedMode, ['time', 'time-range']))
                    <svg class="size-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 6v6l4 2"/>
                    </svg>
                @else
                    <svg class="size-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M8 2v3M16 2v3M3.5 9.09h17M21 8.5V17c0 3-1.5 5-5 5H8c-3.5 0-5-2-5-5V8.5c0-3 1.5-5 5-5h8c3.5 0 5 2 5 5Z" />
                    </svg>
                @endif
            </span>

            {{-- Text Input --}}
            <input
                id="{{ $dtId }}"
                type="text"
                :value="inputText"
                @click="isOpen = !isOpen"
                @input="onManualInput($event)"
                placeholder="{{ $inputPlaceholder }}"
                @if ($disabled) disabled @endif
                @if ($readonly) readonly @endif
                {{ $attributes->whereDoesntStartWith(['wire:model'])->except(['class', 'disabled', 'readonly'])->merge([
                    'autocomplete' => 'off',
                    'autocorrect' => 'off',
                    'autocapitalize' => 'off',
                    'spellcheck' => 'false',
                ]) }}
                class="vibe-date-time-trigger block w-full transition-colors duration-150 placeholder:text-muted-foreground focus-visible:outline-none disabled:pointer-events-none disabled:opacity-50 disabled:bg-muted/40 cursor-pointer {{ $sizeClasses }} {{ $variantClasses }}"
            />

            <div class="absolute right-2.5 top-1/2 -translate-y-1/2 flex items-center gap-1">@if ($clearable)<button type="button" x-show="formValue" x-cloak @click.stop="clear()" class="inline-flex items-center justify-center size-5 rounded-md text-muted-foreground hover:bg-muted hover:text-foreground transition-colors cursor-pointer" x-bind:title="dict.clear" x-bind:aria-label="dict.clear"><svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6L6 18M6 6l12 12" /></svg></button>@endif<button type="button" @click="isOpen = !isOpen" class="inline-flex items-center justify-center size-5 rounded-md text-muted-foreground hover:bg-muted hover:text-foreground transition-transform duration-200 cursor-pointer" x-bind:class="{ 'rotate-180 text-foreground': isOpen }" x-bind:aria-expanded="isOpen ? 'true' : 'false'" x-bind:aria-label="dict.selectDate"><svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 9l-7 6-7-6"/></svg></button></div>

            {{-- Popover Panel Container --}}
            <div
                x-ref="popover"
                x-show="isOpen"
                x-cloak
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 translate-y-1 scale-98"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 translate-y-1 scale-98"
                class="vibe-date-time-panel absolute left-0 z-50 w-max max-w-[calc(100vw-2rem)] border border-border bg-card text-card-foreground shadow-xl overflow-hidden focus:outline-none"
                :class="openUp ? 'bottom-full mb-1.5' : 'top-full mt-1.5'"
            >
                <div class="flex flex-col sm:flex-row w-full sm:items-stretch">
                    {{-- Presets Sidebar (if enabled) --}}
                    @if ($presets)
                        @include('vibe.date-time.presets')
                    @endif

                    {{-- Main Picker Content --}}
                    <div class="shrink-0">
                        {{-- Header (unless mode is time or time-range) --}}
                        @if (!in_array($resolvedMode, ['time', 'time-range']))
                            @include('vibe.date-time.header')
                        @endif

                        {{-- Calendar Grid (unless mode is time or time-range) --}}
                        @if (!in_array($resolvedMode, ['time', 'time-range']))
                            @include('vibe.date-time.calendar')
                        @endif

                        {{-- Time Picker (if mode is time, time-range, datetime, or datetime-range) --}}
                        @if (in_array($resolvedMode, ['time', 'time-range', 'datetime', 'datetime-range']))
                            @include('vibe.date-time.time')
                        @endif

                        <div class="flex items-center justify-between px-3.5 py-2 border-t border-border/70 bg-muted/20 text-xs"><div class="flex items-center gap-2">@if ($clearable)<button type="button" @click="clear()" class="inline-flex items-center justify-center rounded-md hover:bg-muted text-xs font-medium text-muted-foreground hover:text-foreground px-2 h-7 transition-colors cursor-pointer"><span x-text="dict.clear"></span></button>@endif @if (in_array($resolvedMode, ['range', 'datetime-range'], true))<template x-if="rangeDaysCount > 0"><vibe:badge variant="secondary" size="sm" class="bg-primary/10 text-primary border border-primary/20 font-semibold"><span x-text="rangeDaysCount + ' ' + (dict.daysCountLabel || '{{ __('vibe/date-time.daysCountLabel', [], $resolvedLocale) }}')"></span></vibe:badge></template>@endif</div><button type="button" @click="apply()" class="inline-flex items-center justify-center font-medium h-8 rounded-md bg-primary text-primary-foreground shadow-xs hover:bg-primary/90 px-3 text-xs transition-colors cursor-pointer"><span x-text="dict.apply"></span></button></div>
                    </div>
                </div>
            </div>
        </div>
    @else
        {{-- Inline Calendar Panel Container --}}
        <div
            x-ref="popover"
            class="vibe-date-time-panel w-full sm:w-max border border-border bg-card text-card-foreground shadow-2xs overflow-hidden"
        >
            <div class="flex flex-col sm:flex-row w-full sm:items-stretch">
                {{-- Presets Sidebar (if enabled) --}}
                @if ($presets)
                    @include('vibe.date-time.presets')
                @endif

                {{-- Main Picker Content --}}
                <div class="shrink-0">
                    {{-- Header (unless mode is time or time-range) --}}
                    @if (!in_array($resolvedMode, ['time', 'time-range']))
                        @include('vibe.date-time.header')
                    @endif

                    {{-- Calendar Grid (unless mode is time or time-range) --}}
                    @if (!in_array($resolvedMode, ['time', 'time-range']))
                        @include('vibe.date-time.calendar')
                    @endif

                    {{-- Time Picker (if mode is time, time-range, datetime, or datetime-range) --}}
                    @if (in_array($resolvedMode, ['time', 'time-range', 'datetime', 'datetime-range']))
                        @include('vibe.date-time.time')
                    @endif

                    <div class="flex items-center justify-between px-3.5 py-2 border-t border-border/70 bg-muted/20 text-xs"><div class="flex items-center gap-2">@if ($clearable)<button type="button" @click="clear()" class="inline-flex items-center justify-center rounded-md hover:bg-muted text-xs font-medium text-muted-foreground hover:text-foreground px-2 h-7 transition-colors cursor-pointer"><span x-text="dict.clear"></span></button>@endif @if (in_array($resolvedMode, ['range', 'datetime-range'], true))<template x-if="rangeDaysCount > 0"><vibe:badge variant="secondary" size="sm" class="bg-primary/10 text-primary border border-primary/20 font-semibold"><span x-text="rangeDaysCount + ' ' + (dict.daysCountLabel || '{{ __('vibe/date-time.daysCountLabel', [], $resolvedLocale) }}')"></span></vibe:badge></template>@endif</div></div>
                </div>
            </div>
        </div>
    @endif

    {{-- Description --}}
    @if ($description && !$hasError)
        <p class="text-xs text-muted-foreground">{{ $description }}</p>
    @endif

    {{-- Error Message --}}
    @if ($hasError && $errorMessage)
        <p class="text-xs font-medium text-destructive flex items-center gap-1.5 animate-in fade-in duration-150">
            <svg class="size-3.5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <path d="M12 8v5M12 16h.01"/>
            </svg>
            <span>{{ $errorMessage }}</span>
        </p>
    @endif
</div>
