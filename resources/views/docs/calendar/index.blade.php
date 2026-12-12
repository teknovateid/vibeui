@php
    $today = now();
    $d0 = $today->toDateString();
    $dPrev2 = $today->copy()->subDays(2)->toDateString();
    $dNext1 = $today->copy()->addDay()->toDateString();
    $dNext2 = $today->copy()->addDays(2)->toDateString();
    $dNext4 = $today->copy()->addDays(4)->toDateString();

    $calendarCategories = [
        ['key' => 'eng', 'label' => 'Engineering', 'color' => 'primary'],
        ['key' => 'design', 'label' => 'Design', 'color' => 'violet'],
        ['key' => 'release', 'label' => 'Release', 'color' => 'success'],
        ['key' => 'ops', 'label' => 'Operations', 'color' => 'warning'],
        ['key' => 'urgent', 'label' => 'Incident', 'color' => 'destructive'],
    ];

    $calendarEvents = [
        [
            'id' => 'evt-1',
            'title' => 'Product Sprint Kickoff',
            'start' => $dPrev2,
            'end' => $d0,
            'allDay' => true,
            'category' => 'eng',
            'location' => 'Main HQ / Hybrid',
            'description' => 'Three-day planning sprint covering Q4 component roadmap and documentation targets.',
        ],
        [
            'id' => 'evt-2',
            'title' => 'Standup Sync',
            'start' => "{$d0}T09:00",
            'end' => "{$d0}T09:45",
            'category' => 'eng',
            'location' => 'Meet Room A',
            'description' => 'Daily engineering alignment across Blade and React packages.',
        ],
        [
            'id' => 'evt-3',
            'title' => 'Design Token Audit',
            'start' => "{$d0}T09:15",
            'end' => "{$d0}T10:30",
            'category' => 'design',
            'location' => 'Figma Live Session',
            'description' => 'Review OKLCH surface contrast in Dark and Light modes.',
        ],
        [
            'id' => 'evt-4',
            'title' => 'Release Candidate QA',
            'start' => "{$d0}T13:00",
            'end' => "{$d0}T14:30",
            'category' => 'release',
            'location' => 'CI Pipeline Dashboard',
            'description' => 'Verify Vitest, Pest, and Artisan publish commands cleanly.',
            'url' => '/docs/blade/calendar',
        ],
        [
            'id' => 'evt-5',
            'title' => 'Billing API Health Check',
            'start' => "{$d0}T16:00",
            'end' => "{$d0}T16:45",
            'category' => 'ops',
            'location' => 'Telemetry Ops',
        ],
        [
            'id' => 'evt-6',
            'title' => 'Typography Critique',
            'start' => "{$dNext1}T10:30",
            'end' => "{$dNext1}T11:30",
            'category' => 'design',
            'location' => 'Studio B',
        ],
        [
            'id' => 'evt-7',
            'title' => 'v1.8 Launch Window',
            'start' => $dNext2,
            'end' => $dNext4,
            'allDay' => true,
            'category' => 'release',
            'description' => 'Rollout monitoring window and changelog publication.',
        ],
        [
            'id' => 'evt-8',
            'title' => 'Hotfix Triage',
            'start' => "{$dNext1}T14:00",
            'end' => "{$dNext1}T15:00",
            'category' => 'urgent',
            'location' => 'On-call Channel',
        ],
    ];

    $usageSnippet = <<<'BLADE'
<vibe:calendar
    :events="$events"
    :categories="$categories"
    defaultView="month"
    :searchable="true"
/>
BLADE;

    $heroSnippet = <<<'BLADE'
<vibe:calendar
    :events="$events"
    :categories="$categories"
    defaultView="month"
/>
BLADE;

    $agendaSnippet = <<<'BLADE'
<vibe:calendar
    :events="$events"
    :categories="$categories"
    defaultView="agenda"
    :views="['month', 'agenda']"
/>
BLADE;

    $filteringSnippet = <<<'BLADE'
<vibe:calendar
    :events="$events"
    :categories="$categories"
    :searchable="true"
    :showCategoryFilter="true"
/>
BLADE;

    $timedSnippet = <<<'BLADE'
<vibe:calendar
    :events="$events"
    :categories="$categories"
    defaultView="week"
    :startHour="8"
    :endHour="19"
    :hourHeight="52"
/>
BLADE;

    $callbacksSnippet = <<<'BLADE'
<div
    x-data="{ lastAction: 'Click any event or date cell' }"
    @vibe:calendar-event-click="
        $event.preventDefault();
        lastAction = 'Selected event: ' + $event.detail.event.title;
        $vibe.toast.info($event.detail.event.title + ' · ' + $event.detail.event.timeLabel);
    "
    @vibe:calendar-date-click="
        lastAction = 'Clicked slot: ' + $event.detail.date + ($event.detail.time ? ' ' + $event.detail.time : '');
        $vibe.toast.success(lastAction);
    "
>
    <vibe:calendar :events="$events" :categories="$categories" defaultView="day" :detailModal="false">
        <x-slot:headerEnd>
            <vibe:button variant="secondary" size="sm" x-on:click="$vibe.toast.info(lastAction)">
                Check Last Event
            </vibe:button>
        </x-slot:headerEnd>
    </vibe:calendar>
</div>
BLADE;

    $borderedSnippet = <<<'BLADE'
<vibe:calendar
    :events="$events"
    :categories="$categories"
    variant="bordered"
    :firstDayOfWeek="0"
    :maxEventsPerDay="2"
/>
BLADE;

    $minimalSnippet = <<<'BLADE'
<vibe:calendar
    :events="$events"
    :categories="$categories"
    variant="minimal"
    :showOutsideDays="false"
    :weekendTint="false"
/>
BLADE;
@endphp

<x-docs.ui.page
    :title="__('docs/calendar.title')"
    :description="__('docs/calendar.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/calendar.title'), 'url' => route('docs.calendar.index')],
    ]"
    currentRoute="docs.calendar.index"
>
    <x-docs.ui.hero
        :badge="__('docs/calendar.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:calendar"
        :group="__('docs/calendar.group')"
        :title="__('docs/calendar.title')"
        :description="__('docs/calendar.description')"
        currentRoute="docs.calendar.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/calendar.hero_preview.title')" :code="$heroSnippet" :center="false">
        <div class="w-full">
            <vibe:calendar
                id="hero-calendar-demo"
                :events="$calendarEvents"
                :categories="$calendarCategories"
                :maxEventsPerDay="3"
            />
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/calendar.installation.title')"
        :description="__('docs/calendar.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/calendar.installation.cli_title')"
            code="php artisan vibe:component calendar"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/calendar.usage.title')"
        :description="__('docs/calendar.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/calendar.usage.blade_title')" :code="$usageSnippet" />
    </x-docs.ui.section>

    {{-- 1. Multi-View Switching --}}
    <x-docs.ui.section
        id="multi-view"
        :title="__('docs/calendar.views.title')"
        :description="__('docs/calendar.views.desc')"
        divider
    >
        <vibe:preview :title="__('docs/calendar.views.preview_agenda')" :code="$agendaSnippet" :center="false">
            <div class="w-full">
                <vibe:calendar
                    id="agenda-calendar-demo"
                    :events="$calendarEvents"
                    :categories="$calendarCategories"
                    defaultView="agenda"
                    :views="['month', 'agenda']"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Categories, Colors & Live Filtering --}}
    <x-docs.ui.section
        id="filtering"
        :title="__('docs/calendar.filtering.title')"
        :description="__('docs/calendar.filtering.desc')"
        divider
    >
        <vibe:preview :title="__('docs/calendar.filtering.preview_title')" :code="$filteringSnippet" :center="false">
            <div class="w-full">
                <vibe:calendar
                    id="searchable-calendar-demo"
                    :events="$calendarEvents"
                    :categories="$calendarCategories"
                    :searchable="true"
                    :showCategoryFilter="true"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Timed Events & Concurrent Overlap Lanes --}}
    <x-docs.ui.section
        id="timed-events"
        :title="__('docs/calendar.timed.title')"
        :description="__('docs/calendar.timed.desc')"
        divider
    >
        <vibe:preview :title="__('docs/calendar.timed.preview_title')" :code="$timedSnippet" :center="false">
            <div class="w-full">
                <vibe:calendar
                    id="week-calendar-demo"
                    :events="$calendarEvents"
                    :categories="$calendarCategories"
                    defaultView="week"
                    :startHour="8"
                    :endHour="19"
                    :hourHeight="52"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Interactive Callbacks, Custom Header Slots & Modal Opt-Out --}}
    <x-docs.ui.section
        id="callbacks-and-slots"
        :title="__('docs/calendar.callbacks.title')"
        :description="__('docs/calendar.callbacks.desc')"
        divider
    >
        <vibe:preview :title="__('docs/calendar.callbacks.preview_title')" :code="$callbacksSnippet" :center="false">
            <div
                class="w-full space-y-3"
                x-data="{ lastAction: 'Click any event or date cell' }"
                @vibe:calendar-event-click="
                    $event.preventDefault();
                    lastAction = 'Event: ' + $event.detail.event.title;
                    $vibe.toast.info($event.detail.event.title + ' (' + $event.detail.event.timeLabel + ')');
                "
                @vibe:calendar-date-click="
                    lastAction = 'Slot: ' + $event.detail.date + ($event.detail.time ? ' ' + $event.detail.time : '');
                    $vibe.toast.success(lastAction);
                "
            >
                <vibe:calendar
                    id="callbacks-calendar-demo"
                    :events="$calendarEvents"
                    :categories="$calendarCategories"
                    defaultView="day"
                    :detailModal="false"
                >
                    <x-slot:headerEnd>
                        <vibe:button
                            type="button"
                            variant="secondary"
                            size="sm"
                            :x-data="false"
                            @click="$vibe.toast.info(lastAction)"
                        >
                            Check Last Event
                        </vibe:button>
                    </x-slot:headerEnd>
                </vibe:calendar>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Variants & Week Preferences --}}
    <x-docs.ui.section
        id="variants"
        :title="__('docs/calendar.variants.title')"
        :description="__('docs/calendar.variants.desc')"
        divider
    >
        <div class="space-y-6">
            <vibe:preview :title="__('docs/calendar.variants.preview_bordered')" :code="$borderedSnippet" :center="false">
                <div class="w-full">
                    <vibe:calendar
                        id="bordered-calendar-demo"
                        :events="$calendarEvents"
                        :categories="$calendarCategories"
                        variant="bordered"
                        :firstDayOfWeek="0"
                        :maxEventsPerDay="2"
                    />
                </div>
            </vibe:preview>

            <vibe:preview :title="__('docs/calendar.variants.preview_minimal')" :code="$minimalSnippet" :center="false">
                <div class="w-full">
                    <vibe:calendar
                        id="minimal-calendar-demo"
                        :events="$calendarEvents"
                        :categories="$calendarCategories"
                        variant="minimal"
                        :showOutsideDays="false"
                        :weekendTint="false"
                    />
                </div>
            </vibe:preview>
        </div>
    </x-docs.ui.section>

    @include('docs.calendar.partials.api-reference')
</x-docs.ui.page>
