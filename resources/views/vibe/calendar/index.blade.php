@blaze

@props([
    'id' => null,
    'events' => [],
    'categories' => [],
    'defaultView' => 'month',
    'views' => ['month', 'week', 'day', 'agenda'],
    'date' => null,
    'firstDayOfWeek' => 1,
    'startHour' => 7,
    'endHour' => 21,
    'hourHeight' => 56,
    'maxEventsPerDay' => 3,
    'showTodayButton' => true,
    'showViewSwitcher' => true,
    'showCategoryFilter' => true,
    'searchable' => false,
    'showOutsideDays' => true,
    'weekendTint' => true,
    'detailModal' => true,
    'contextMenu' => true,
    'locale' => null,
    'emptyTitle' => null,
    'emptyDescription' => null,
    'variant' => 'card', // card, bordered, minimal
])

@php
    $calendarId = $id ?? 'vibe-calendar-' . Str::random(8);
    $resolvedLocale = $locale ?: app()->getLocale();
    $rawI18n = trans('vibe/calendar', [], $resolvedLocale);
    if (!is_array($rawI18n)) {
        $rawI18n = trans('vibe::vibe/calendar', [], $resolvedLocale);
    }
    $i18n = is_array($rawI18n) ? $rawI18n : [];

    $allowedViews = is_array($views) && count($views) > 0
        ? array_values(array_intersect($views, ['month', 'week', 'day', 'agenda']))
        : ['month', 'week', 'day', 'agenda'];
    if (count($allowedViews) === 0) {
        $allowedViews = ['month', 'week', 'day', 'agenda'];
    }
    $resolvedDefaultView = in_array($defaultView, $allowedViews, true) ? $defaultView : $allowedViews[0];

    $resolvedEmptyTitle = $emptyTitle ?? ($i18n['empty_title'] ?? 'No scheduled events');
    $resolvedEmptyDesc = $emptyDescription ?? ($i18n['empty_desc'] ?? 'There are no events matching the current period or filter.');
    $resolvedAriaLabel = $i18n['label'] ?? 'Schedule Calendar';

    $variantClasses = match ($variant) {
        'bordered' => 'bg-background border border-border overflow-hidden',
        'minimal' => 'vibe-calendar-minimal bg-transparent border-0',
        default => 'bg-card text-card-foreground border border-border shadow-2xs overflow-hidden',
    };

    $config = [
        'id' => $calendarId,
        'events' => array_values(is_array($events) ? $events : []),
        'categories' => array_values(is_array($categories) ? $categories : []),
        'defaultView' => $resolvedDefaultView,
        'views' => $allowedViews,
        'date' => $date,
        'firstDayOfWeek' => (int) $firstDayOfWeek,
        'startHour' => (int) $startHour,
        'endHour' => (int) $endHour,
        'hourHeight' => (int) $hourHeight,
        'maxEventsPerDay' => (int) $maxEventsPerDay,
        'showOutsideDays' => (bool) $showOutsideDays,
        'weekendTint' => (bool) $weekendTint,
        'detailModal' => (bool) $detailModal,
        'contextMenu' => (bool) $contextMenu,
        'i18n' => $i18n,
    ];
@endphp

@pushOnce('head', 'vibe-calendar-scripts')
    @vite(['resources/js/vibe/calendar.js'])
    <script>
        window.VibeCalendarI18n = @js($i18n);
    </script>
@endPushOnce

<div
    id="{{ $calendarId }}"
    vibe:calendar="{{ $calendarId }}"
    aria-label="{{ $resolvedAriaLabel }}"
    {{ $attributes->twMerge(['class' => trim("vibe-calendar w-full {$variantClasses}")]) }}
    x-data="typeof window.vibeCalendar === 'function' ? window.vibeCalendar(@js($config)) : {
        currentView: @js($resolvedDefaultView),
        views: @js($allowedViews),
        periodTitle: '',
        activeCategories: [],
        searchQuery: '',
        categories: @js(array_values(is_array($categories) ? $categories : [])),
        weekdayHeaders: [],
        monthCells: [],
        monthWeeks: [],
        weekDays: [],
        activeTimeGridDays: [],
        hours: [],
        agendaGroups: [],
        activeEvent: null,
        overflowDay: null,
        formMode: null,
        formError: '',
        eventForm: { id: '', title: '', allDay: false, startDate: '', startTime: '09:00', endDate: '', endTime: '10:00', category: '', color: 'primary', location: '', description: '' },
        ctxMenu: { open: false, x: 0, y: 0, targetDate: '', targetTime: '', targetEvent: null, dayEvents: [] },
        isModalOpen: false,
        init() {
            var self = this;
            var bindCal = function () {
                if (typeof window.vibeCalendar === 'function') {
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
            window.addEventListener('vibe-calendar-ready', bindCal, { once: true });
            var timer = setInterval(function () {
                if (typeof window.vibeCalendar === 'function') bindCal();
            }, 25);
            setTimeout(function () { clearInterval(timer); }, 3000);
        },
        setView() {},
        navigatePeriod() {},
        goToday() {},
        toggleCategory() {},
        getDayAllDayEvents() { return []; },
        getDayTimedBlocks() { return []; },
        handleDateClick() {},
        handleEventClick() {},
        openOverflowDay() {},
        openContextMenu() {},
        closeContextMenu() {},
        handleMenuKeydown() {},
        handleViewToolbarKeydown() {},
        openCreateEventModal() {},
        openEditEventModal() {},
        submitEventForm() {},
        deleteCalendarEvent() {},
        closeDialog() {},
        onDialogClose() {},
        handleDialogPointerDown() {},
        handleDialogPointerUp() {},
        handleGridKeydown() {},
    }"
>
    @include('vibe.calendar.header', [
        'calendarId' => $calendarId,
        'allowedViews' => $allowedViews,
        'showTodayButton' => $showTodayButton,
        'showViewSwitcher' => $showViewSwitcher,
        'showCategoryFilter' => $showCategoryFilter,
        'searchable' => $searchable,
        'categories' => $categories,
        'i18n' => $i18n,
        'headerStart' => $headerStart ?? null,
        'headerEnd' => $headerEnd ?? null,
    ])

    <div class="vibe-calendar-body">
        @include('vibe.calendar.month')
        @include('vibe.calendar.timegrid', ['i18n' => $i18n])
        @include('vibe.calendar.agenda', [
            'resolvedEmptyTitle' => $resolvedEmptyTitle,
            'resolvedEmptyDesc' => $resolvedEmptyDesc,
            'emptySlot' => $empty ?? null,
        ])
    </div>

    @if ($detailModal || $contextMenu)
        @include('vibe.calendar.modal', [
            'i18n' => $i18n,
            'categories' => $categories,
            'resolvedLocale' => $resolvedLocale,
            'firstDayOfWeek' => $firstDayOfWeek,
        ])
    @endif

    @if ($contextMenu)
        @include('vibe.calendar.context-menu', ['i18n' => $i18n])
    @endif
</div>
