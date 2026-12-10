<x-docs.ui.page
    :title="__('docs/date-time.title')"
    :description="__('docs/date-time.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/date-time.title'), 'url' => route('docs.date-time.index')],
    ]"
    currentRoute="docs.date-time.index"
>
    <x-docs.ui.hero
        :badge="__('docs/date-time.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:date-time"
        :group="__('docs/date-time.group')"
        :title="__('docs/date-time.title')"
        :description="__('docs/date-time.description')"
        currentRoute="docs.date-time.index"
    />

    @php
        $dtHeroCode = <<<'BLADE'
<vibe:date-time
    type="range"
    name="campaign_schedule"
    label="Campaign Schedule"
    :presets="true"
    :dualMonth="true"
    clearable
/>
BLADE;

        $dtUsageCode = <<<'BLADE'
<vibe:date-time name="birth_date" label="Date of Birth" clearable />
BLADE;
    @endphp

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/date-time.hero_preview.title')">
        <vibe:preview.code :code="$dtHeroCode" />
        <div class="w-full max-w-md p-4">
            <vibe:date-time
                type="range"
                name="hero_campaign_schedule"
                :label="__('docs/date-time.hero_preview.label')"
                :presets="true"
                :dualMonth="true"
                clearable
            />
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/date-time.installation.title')"
        :description="__('docs/date-time.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/date-time.installation.cli_title')"
            code="php artisan vibe:component date-time"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/date-time.usage.title')"
        :description="__('docs/date-time.usage.desc')"
        divider
    >
        <vibe:highlight
            language="blade"
            :title="__('docs/date-time.usage.blade_title')"
            :code="$dtUsageCode"
        />
    </x-docs.ui.section>

    {{-- 1. Basic Usage (Single Date) --}}
    <x-docs.ui.section
        id="penggunaan-dasar"
        :title="__('docs/date-time.basic_usage.title')"
        :description="__('docs/date-time.basic_usage.desc')"
        divider
    >
        <vibe:preview :title="__('docs/date-time.basic_usage.preview_title')">
            <vibe:preview.code>
                <vibe:date-time name="birth_date" label="{{ __('docs/date-time.basic_usage.birth_label') }}" placeholder="{{ __('docs/date-time.basic_usage.birth_placeholder') }}" description="{{ __('docs/date-time.basic_usage.birth_desc') }}" clearable />
            </vibe:preview.code>
            <div class="w-full max-w-sm p-4">
                <vibe:date-time name="birth_date" :label="__('docs/date-time.basic_usage.birth_label')" :placeholder="__('docs/date-time.basic_usage.birth_placeholder')" :description="__('docs/date-time.basic_usage.birth_desc')" clearable />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Fast-Jump Month & Year Selection --}}
    <x-docs.ui.section
        id="fast-jump"
        :title="__('docs/date-time.fast_jump.title')"
        :description="__('docs/date-time.fast_jump.desc')"
        divider
    >
        <x-docs.ui.callout
            variant="info"
            :title="__('docs/date-time.fast_jump.tip_title')"
            :description="__('docs/date-time.fast_jump.tip_desc')"
        />

        <vibe:preview :title="__('docs/date-time.fast_jump.preview_title')">
            <vibe:preview.code>
                <vibe:date-time name="archive_date" label="{{ __('docs/date-time.fast_jump.archive_label') }}" value="1998-05-21" clearable />
            </vibe:preview.code>
            <div class="w-full max-w-sm p-4">
                <vibe:date-time name="archive_date" :label="__('docs/date-time.fast_jump.archive_label')" value="1998-05-21" clearable />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Date Range & Presets --}}
    <x-docs.ui.section
        id="rentang-tanggal"
        :title="__('docs/date-time.range_presets.title')"
        :description="__('docs/date-time.range_presets.desc')"
        divider
    >
        <vibe:preview :title="__('docs/date-time.range_presets.preview_title')">
            <vibe:preview.code>
                <vibe:date-time type="range" name="transaction_period" startName="start_date" endName="end_date" label="{{ __('docs/date-time.range_presets.period_label') }}" :presets="true" :dualMonth="true" clearable />
            </vibe:preview.code>
            <div class="w-full max-w-md p-4">
                <vibe:date-time type="range" name="transaction_period" startName="start_date" endName="end_date" :label="__('docs/date-time.range_presets.period_label')" :presets="true" :dualMonth="true" clearable />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. DateTime --}}
    <x-docs.ui.section
        id="datetime"
        :title="__('docs/date-time.datetime.title')"
        :description="__('docs/date-time.datetime.desc')"
        divider
    >
        <vibe:preview :title="__('docs/date-time.datetime.preview_title')">
            <vibe:preview.code>
                <vibe:date-time type="datetime" name="publish_schedule" label="{{ __('docs/date-time.datetime.schedule_label') }}" :time24="true" minuteStep="5" clearable />
            </vibe:preview.code>
            <div class="w-full max-w-sm p-4">
                <vibe:date-time type="datetime" name="publish_schedule" :label="__('docs/date-time.datetime.schedule_label')" :time24="true" minuteStep="5" clearable />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. DateTime Range --}}
    <x-docs.ui.section
        id="datetime-range"
        :title="__('docs/date-time.datetime_range.title')"
        :description="__('docs/date-time.datetime_range.desc')"
        divider
    >
        <vibe:preview :title="__('docs/date-time.datetime_range.preview_title')">
            <vibe:preview.code>
                <vibe:date-time
                    type="datetime-range"
                    name="event_schedule"
                    startName="event_start"
                    endName="event_end"
                    label="{{ __('docs/date-time.datetime_range.event_period_label') }}"
                    startTimeLabel="{{ __('docs/date-time.datetime_range.start_time_label') }}"
                    endTimeLabel="{{ __('docs/date-time.datetime_range.end_time_label') }}"
                    :presets="true"
                    :dualMonth="true"
                    :time24="true"
                    clearable
                />
            </vibe:preview.code>
            <div class="w-full max-w-md p-4">
                <vibe:date-time
                    type="datetime-range"
                    name="event_schedule"
                    startName="event_start"
                    endName="event_end"
                    :label="__('docs/date-time.datetime_range.event_period_label')"
                    :startTimeLabel="__('docs/date-time.datetime_range.start_time_label')"
                    :endTimeLabel="__('docs/date-time.datetime_range.end_time_label')"
                    :presets="true"
                    :dualMonth="true"
                    :time24="true"
                    clearable
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. Time Only --}}
    <x-docs.ui.section
        id="pemilih-waktu"
        :title="__('docs/date-time.time_only.title')"
        :description="__('docs/date-time.time_only.desc')"
        divider
    >
        <vibe:preview :title="__('docs/date-time.time_only.preview_title')">
            <vibe:preview.code>
                <vibe:date-time type="time" name="opening_time" label="{{ __('docs/date-time.time_only.opening_label') }}" value="08:30" :time24="true" />

                <vibe:date-time type="time" name="closing_time" label="{{ __('docs/date-time.time_only.closing_label') }}" value="09:00 PM" :time24="false" />
            </vibe:preview.code>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full max-w-lg p-4">
                <vibe:date-time type="time" name="opening_time" :label="__('docs/date-time.time_only.opening_label')" value="08:30" :time24="true" />

                <vibe:date-time type="time" name="closing_time" :label="__('docs/date-time.time_only.closing_label')" value="09:00 PM" :time24="false" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 7. Time Range --}}
    <x-docs.ui.section
        id="rentang-waktu"
        :title="__('docs/date-time.time_range.title')"
        :description="__('docs/date-time.time_range.desc')"
        divider
    >
        <vibe:preview :title="__('docs/date-time.time_range.preview_title')">
            <vibe:preview.code>
                <vibe:date-time type="time-range" name="working_shift" startName="shift_start" endName="shift_end" label="{{ __('docs/date-time.time_range.shift_label') }}" value="08:00 - 17:00" :time24="true" minuteStep="15" clearable />
            </vibe:preview.code>
            <div class="w-full max-w-sm p-4">
                <vibe:date-time type="time-range" name="working_shift" startName="shift_start" endName="shift_end" :label="__('docs/date-time.time_range.shift_label')" value="08:00 - 17:00" :time24="true" minuteStep="15" clearable />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 8. Multiple Dates --}}
    <x-docs.ui.section
        id="banyak-tanggal"
        :title="__('docs/date-time.multiple.title')"
        :description="__('docs/date-time.multiple.desc')"
        divider
    >
        <vibe:preview :title="__('docs/date-time.multiple.preview_title')">
            <vibe:preview.code>
                <vibe:date-time type="multiple" name="leave_days" label="{{ __('docs/date-time.multiple.holidays_label') }}" clearable />
            </vibe:preview.code>
            <div class="w-full max-w-sm p-4">
                <vibe:date-time type="multiple" name="leave_days" :label="__('docs/date-time.multiple.holidays_label')" clearable />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 9. Month Only --}}
    <x-docs.ui.section
        id="bulan-tahun"
        :title="__('docs/date-time.month_only.title')"
        :description="__('docs/date-time.month_only.desc')"
        divider
    >
        <vibe:preview :title="__('docs/date-time.month_only.preview_title')">
            <vibe:preview.code>
                <vibe:date-time type="month" name="payroll_period" label="{{ __('docs/date-time.month_only.payroll_label') }}" value="{{ date('Y-m') }}" clearable />
            </vibe:preview.code>
            <div class="w-full max-w-sm p-4">
                <vibe:date-time type="month" name="payroll_period" :label="__('docs/date-time.month_only.payroll_label')" :value="date('Y-m')" clearable />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 10. Date Constraints & Disabled Days --}}
    <x-docs.ui.section
        id="batasan-tanggal"
        :title="__('docs/date-time.constraints.title')"
        :description="__('docs/date-time.constraints.desc')"
        divider
    >
        <vibe:preview :title="__('docs/date-time.constraints.preview_title')">
            <vibe:preview.code>
                <vibe:date-time
                    name="appointment_date"
                    label="{{ __('docs/date-time.constraints.single_label') }}"
                    description="{{ __('docs/date-time.constraints.single_desc') }}"
                    :min="now()"
                    :max="now()->addDays(30)"
                    :disabledDaysOfWeek="[0, 6]"
                    clearable
                />

                <vibe:date-time
                    type="range"
                    name="rental_period"
                    label="{{ __('docs/date-time.constraints.range_label') }}"
                    description="{{ __('docs/date-time.constraints.range_desc') }}"
                    :min="now()"
                    :max="now()->addDays(60)"
                    minRange="2"
                    maxRange="7"
                    presets
                    clearable
                />

                <vibe:date-time
                    type="datetime-range"
                    name="hall_reservation"
                    label="{{ __('docs/date-time.constraints.datetime_range_label') }}"
                    description="{{ __('docs/date-time.constraints.datetime_range_desc') }}"
                    :min="now()"
                    :max="now()->addMonths(2)"
                    minRange="1"
                    maxRange="5"
                    :dualMonth="true"
                    time24
                    clearable
                />
            </vibe:preview.code>

            <div class="space-y-6 w-full max-w-lg p-4">
                <vibe:date-time
                    name="appointment_date"
                    :label="__('docs/date-time.constraints.single_label')"
                    :description="__('docs/date-time.constraints.single_desc')"
                    :min="now()"
                    :max="now()->addDays(30)"
                    :disabledDaysOfWeek="[0, 6]"
                    clearable
                />

                <vibe:date-time
                    type="range"
                    name="rental_period"
                    :label="__('docs/date-time.constraints.range_label')"
                    :description="__('docs/date-time.constraints.range_desc')"
                    :min="now()"
                    :max="now()->addDays(60)"
                    minRange="2"
                    maxRange="7"
                    presets
                    clearable
                />

                <vibe:date-time
                    type="datetime-range"
                    name="hall_reservation"
                    :label="__('docs/date-time.constraints.datetime_range_label')"
                    :description="__('docs/date-time.constraints.datetime_range_desc')"
                    :min="now()"
                    :max="now()->addMonths(2)"
                    minRange="1"
                    maxRange="5"
                    :dualMonth="true"
                    time24
                    clearable
                />
            </div>
        </vibe:preview>

        <div class="space-y-2 pt-2">
            <div class="space-y-0.5">
                <h3 class="text-sm font-semibold text-foreground">{{ __('docs/date-time.constraints.formats_title') }}</h3>
                <p class="text-xs text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/date-time.constraints.formats_desc')) !!}</p>
            </div>

            <x-docs.ui.props-table
                :headers="[
                    __('docs/date-time.constraints.table_col_format'),
                    __('docs/date-time.constraints.table_col_example'),
                    __('docs/date-time.constraints.table_col_desc'),
                ]"
                :items="[
                    ['Carbon / DateTime', ':min=&quot;now()&quot; | :max=&quot;now()->addDays(30)&quot;', __('docs/date-time.constraints.format_carbon_desc')],
                    ['ISO Date String', 'min=&quot;2026-09-01&quot; | max=&quot;2026-12-31&quot;', __('docs/date-time.constraints.format_iso_desc')],
                    ['Special Keywords', 'min=&quot;today&quot; | min=&quot;now&quot;', __('docs/date-time.constraints.format_keywords_desc')],
                    ['Integer Day Bounds', 'minRange=&quot;2&quot; | maxRange=&quot;7&quot;', __('docs/date-time.constraints.format_ranges_desc')],
                ]"
            />
        </div>
    </x-docs.ui.section>

    {{-- 11. Sizes & Variants --}}
    <x-docs.ui.section
        id="ukuran-varian"
        :title="__('docs/date-time.sizes_variants.title')"
        :description="__('docs/date-time.sizes_variants.desc')"
        divider
    >
        <vibe:preview :title="__('docs/date-time.sizes_variants.preview_title')">
            <vibe:preview.code>
                <vibe:date-time size="xs" label="{{ __('docs/date-time.sizes_variants.size_xs') }}" value="{{ date('Y-m-d') }}" clearable />

                <vibe:date-time size="sm" label="{{ __('docs/date-time.sizes_variants.size_sm') }}" value="{{ date('Y-m-d') }}" clearable />

                <vibe:date-time size="md" label="{{ __('docs/date-time.sizes_variants.size_md') }}" value="{{ date('Y-m-d') }}" clearable />

                <vibe:date-time size="lg" label="{{ __('docs/date-time.sizes_variants.size_lg') }}" value="{{ date('Y-m-d') }}" clearable />

                <vibe:date-time size="xl" variant="outline" label="{{ __('docs/date-time.sizes_variants.size_xl') }}" value="{{ date('Y-m-d') }}" clearable />
            </vibe:preview.code>
            <div class="space-y-4 w-full max-w-sm p-4">
                <vibe:date-time size="xs" :label="__('docs/date-time.sizes_variants.size_xs')" :value="date('Y-m-d')" clearable />
                <vibe:date-time size="sm" :label="__('docs/date-time.sizes_variants.size_sm')" :value="date('Y-m-d')" clearable />
                <vibe:date-time size="md" :label="__('docs/date-time.sizes_variants.size_md')" :value="date('Y-m-d')" clearable />
                <vibe:date-time size="lg" :label="__('docs/date-time.sizes_variants.size_lg')" :value="date('Y-m-d')" clearable />
                <vibe:date-time size="xl" variant="outline" :label="__('docs/date-time.sizes_variants.size_xl')" :value="date('Y-m-d')" clearable />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 12. Validation & Error States --}}
    <x-docs.ui.section
        id="validasi-error"
        :title="__('docs/date-time.validation.title')"
        :description="__('docs/date-time.validation.desc')"
        divider
    >
        <vibe:preview :title="__('docs/date-time.validation.preview_title')">
            <vibe:preview.code>
                <vibe:date-time
                    name="contract_end_date"
                    label="{{ __('docs/date-time.validation.label') }}"
                    error="{{ __('docs/date-time.validation.error_message') }}"
                    required
                />
            </vibe:preview.code>
            <div class="w-full max-w-sm p-4">
                <vibe:date-time
                    name="contract_end_date"
                    :label="__('docs/date-time.validation.label')"
                    :error="__('docs/date-time.validation.error_message')"
                    required
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 13. Inline Calendar & Event Markers --}}
    <x-docs.ui.section
        id="kalender-inline"
        :title="__('docs/date-time.inline.title')"
        :description="__('docs/date-time.inline.desc')"
        divider
    >
        <vibe:preview :title="__('docs/date-time.inline.preview_title')">
            <vibe:preview.code>
                <vibe:date-time :inline="true" name="booking_slot" :markers="[
                    date('Y-m-12') => 'emerald',
                    date('Y-m-15') => 'primary',
                    date('Y-m-22') => 'rose',
                ]" />
            </vibe:preview.code>
            <div class="w-full max-w-md p-4">
                <vibe:date-time :inline="true" name="booking_slot" :markers="[
                    date('Y-m-12') => 'emerald',
                    date('Y-m-15') => 'primary',
                    date('Y-m-22') => 'rose',
                ]" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 14. Form Submission Test --}}
    <x-docs.ui.section
        id="pengujian-form"
        :title="__('docs/date-time.test.title')"
        :description="__('docs/date-time.test.desc')"
        divider
    >
        <vibe:preview :title="__('docs/date-time.test.preview_title')">
            <vibe:preview.code>
                <vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-lg mx-auto">
                    @@csrf
                    <vibe:card>
                        <vibe:card.header>
                            <p class="text-sm sm:text-base font-semibold text-foreground">{{ __('docs/date-time.test.card_title') }}</p>
                            <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/date-time.test.card_desc') }}</p>
                        </vibe:card.header>

                        <vibe:card.content class="space-y-4">
                            <vibe:date-time name="birth_date" label="{{ __('docs/date-time.test.birth_label') }}" placeholder="{{ __('docs/date-time.test.birth_placeholder') }}" clearable />

                            <vibe:date-time type="multiple" name="training_days" label="{{ __('docs/date-time.test.multiple_label') }}" placeholder="{{ __('docs/date-time.test.multiple_placeholder') }}" clearable />

                            <vibe:date-time type="range" name="vacation_period" startName="vacation_start" endName="vacation_end" label="{{ __('docs/date-time.test.range_label') }}" :presets="true" :dualMonth="true" clearable />

                            <vibe:date-time type="datetime" name="consultation_schedule" label="{{ __('docs/date-time.test.datetime_label') }}" :time24="true" minuteStep="15" clearable />

                            <vibe:date-time type="datetime-range" name="event_booking" startName="event_start" endName="event_end" label="{{ __('docs/date-time.test.datetime_range_label') }}" :presets="true" :dualMonth="true" :time24="true" clearable />

                            <vibe:date-time type="time-range" name="operational_hours" startName="open_time" endName="close_time" label="{{ __('docs/date-time.test.time_range_label') }}" value="09:00 - 18:00" :time24="true" minuteStep="30" clearable />
                        </vibe:card.content>

                        <vibe:card.footer>
                            <vibe:button class="w-full" type="submit" variant="primary">
                                {{ __('docs/date-time.test.submit_btn') }}
                            </vibe:button>
                        </vibe:card.footer>
                    </vibe:card>
                </vibe:form>
            </vibe:preview.code>

            <vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-lg mx-auto">
                @csrf
                <vibe:card>
                    <vibe:card.header>
                        <p class="text-sm sm:text-base font-semibold text-foreground">{{ __('docs/date-time.test.card_title') }}</p>
                        <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/date-time.test.card_desc') }}</p>
                    </vibe:card.header>

                    <vibe:card.content class="space-y-4">
                        <vibe:date-time name="birth_date" :label="__('docs/date-time.test.birth_label')" :placeholder="__('docs/date-time.test.birth_placeholder')" clearable />

                        <vibe:date-time type="multiple" name="training_days" :label="__('docs/date-time.test.multiple_label')" :placeholder="__('docs/date-time.test.multiple_placeholder')" clearable />

                        <vibe:date-time type="range" name="vacation_period" startName="vacation_start" endName="vacation_end" :label="__('docs/date-time.test.range_label')" :presets="true" :dualMonth="true" clearable />

                        <vibe:date-time type="datetime" name="consultation_schedule" :label="__('docs/date-time.test.datetime_label')" :time24="true" minuteStep="15" clearable />

                        <vibe:date-time type="datetime-range" name="event_booking" startName="event_start" endName="event_end" :label="__('docs/date-time.test.datetime_range_label')" :presets="true" :dualMonth="true" :time24="true" clearable />

                        <vibe:date-time type="time-range" name="operational_hours" startName="open_time" endName="close_time" :label="__('docs/date-time.test.time_range_label')" value="09:00 - 18:00" :time24="true" minuteStep="30" clearable />
                    </vibe:card.content>

                    <vibe:card.footer>
                        <vibe:button class="w-full" type="submit" variant="primary">
                            {{ __('docs/date-time.test.submit_btn') }}
                        </vibe:button>
                    </vibe:card.footer>
                </vibe:card>
            </vibe:form>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 15. API Reference --}}
    <x-docs.ui.section
        id="referensi-props"
        :title="__('docs/date-time.props.title')"
        :description="__('docs/date-time.props.desc')"
        divider
    >
        <div class="space-y-3">
            <h3 id="api-date-time-props" class="text-base font-semibold text-foreground">{{ __('docs/date-time.props.main_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['id', 'string | null', 'auto', __('docs/date-time.props_items.id')],
                ['type', '\'single\' | \'datetime\' | \'range\' | \'datetime-range\' | \'multiple\' | \'time\' | \'time-range\' | \'month\'', '\'single\'', __('docs/date-time.props_items.type')],
                ['mode', '\'single\' | \'datetime\' | \'range\' | \'datetime-range\' | \'multiple\' | \'time\' | \'time-range\' | \'month\' | null', 'null', __('docs/date-time.props_items.mode')],
                ['name', 'string | null', 'null', __('docs/date-time.props_items.name')],
                ['startName', 'string | null', 'null', __('docs/date-time.props_items.startName')],
                ['endName', 'string | null', 'null', __('docs/date-time.props_items.endName')],
                ['label', 'string | null', 'null', __('docs/date-time.props_items.label')],
                ['description', 'string | null', 'null', __('docs/date-time.props_items.description')],
                ['placeholder', 'string | null', 'null', __('docs/date-time.props_items.placeholder')],
                ['startPlaceholder', 'string | null', 'null', __('docs/date-time.props_items.startPlaceholder')],
                ['endPlaceholder', 'string | null', 'null', __('docs/date-time.props_items.endPlaceholder')],
                ['startTimeLabel', 'string | null', 'null', __('docs/date-time.props_items.startTimeLabel')],
                ['endTimeLabel', 'string | null', 'null', __('docs/date-time.props_items.endTimeLabel')],
                ['timeLabel', 'string | null', 'null', __('docs/date-time.props_items.timeLabel')],
                ['startLabel', 'string | null', 'null', __('docs/date-time.props_items.startLabel')],
                ['endLabel', 'string | null', 'null', __('docs/date-time.props_items.endLabel')],
                ['value', 'string | array | DateTimeInterface | null', 'null', __('docs/date-time.props_items.value')],
                ['format', 'string | null', 'null', __('docs/date-time.props_items.format')],
                ['displayFormat', 'string | null', 'null', __('docs/date-time.props_items.displayFormat')],
                ['time24', 'bool', 'true', __('docs/date-time.props_items.time24')],
                ['minuteStep', 'int', '1', __('docs/date-time.props_items.minuteStep')],
                ['secondStep', 'int', '1', __('docs/date-time.props_items.secondStep')],
                ['showSeconds', 'bool', 'false', __('docs/date-time.props_items.showSeconds')],
                ['min', 'string | DateTimeInterface | null', 'null', __('docs/date-time.props_items.min')],
                ['max', 'string | DateTimeInterface | null', 'null', __('docs/date-time.props_items.max')],
                ['minDate', 'string | DateTimeInterface | null', 'null', __('docs/date-time.props_items.minDate')],
                ['maxDate', 'string | DateTimeInterface | null', 'null', __('docs/date-time.props_items.maxDate')],
                ['minRange', 'int | null', 'null', __('docs/date-time.props_items.minRange')],
                ['maxRange', 'int | null', 'null', __('docs/date-time.props_items.maxRange')],
                ['disabledDates', 'array', '[]', __('docs/date-time.props_items.disabledDates')],
                ['disabledDaysOfWeek', 'array', '[]', __('docs/date-time.props_items.disabledDaysOfWeek')],
                ['markers', 'array', '[]', __('docs/date-time.props_items.markers')],
                ['locale', 'string | null', 'app()->getLocale()', __('docs/date-time.props_items.locale')],
                ['firstDayOfWeek', 'int', '1', __('docs/date-time.props_items.firstDayOfWeek')],
                ['inline', 'bool', 'false', __('docs/date-time.props_items.inline')],
                ['clearable', 'bool', 'true', __('docs/date-time.props_items.clearable')],
                ['presets', 'bool | array', 'false', __('docs/date-time.props_items.presets')],
                ['dualMonth', 'bool', 'false', __('docs/date-time.props_items.dualMonth')],
                ['size', '\'xs\' | \'sm\' | \'md\' | \'lg\' | \'xl\'', '\'md\'', __('docs/date-time.props_items.size')],
                ['variant', '\'primary\' | \'outline\'', '\'primary\'', __('docs/date-time.props_items.variant')],
                ['error', 'string | bool | null', 'null', __('docs/date-time.props_items.error')],
                ['errorName', 'string | null', 'null', __('docs/date-time.props_items.errorName')],
                ['required', 'bool', 'false', __('docs/date-time.props_items.required')],
                ['disabled', 'bool', 'false', __('docs/date-time.props_items.disabled')],
                ['readonly', 'bool', 'false', __('docs/date-time.props_items.readonly')],
            ]" />
        </div>
    </x-docs.ui.section>

    <x-slot:overlays>
        @include('docs.partials.form-test-modal')
    </x-slot:overlays>
</x-docs.ui.page>
