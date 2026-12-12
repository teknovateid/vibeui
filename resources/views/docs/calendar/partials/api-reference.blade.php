<x-docs.ui.section
    id="referensi-props"
    :title="__('docs/calendar.props.title')"
    :description="__('docs/calendar.props.desc')"
    :divider="false"
>
    <div class="space-y-8">
        <div class="space-y-2.5">
            <h3 id="api-calendar" class="text-base font-semibold text-foreground">{{ __('docs/calendar.props.main_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['id', 'string | null', 'auto', __('docs/calendar.props.items.id')],
                ['events', 'array', '[]', __('docs/calendar.props.items.events')],
                ['categories', 'array', '[]', __('docs/calendar.props.items.categories')],
                ['defaultView', '\'month\' | \'week\' | \'day\' | \'agenda\'', '\'month\'', __('docs/calendar.props.items.defaultView')],
                ['views', 'array', '[\'month\', \'week\', \'day\', \'agenda\']', __('docs/calendar.props.items.views')],
                ['date', 'string | null', 'null (today)', __('docs/calendar.props.items.date')],
                ['firstDayOfWeek', 'int', '1', __('docs/calendar.props.items.firstDayOfWeek')],
                ['startHour', 'int', '7', __('docs/calendar.props.items.startHour')],
                ['endHour', 'int', '21', __('docs/calendar.props.items.endHour')],
                ['hourHeight', 'int', '56', __('docs/calendar.props.items.hourHeight')],
                ['maxEventsPerDay', 'int', '3', __('docs/calendar.props.items.maxEventsPerDay')],
                ['showTodayButton', 'bool', 'true', __('docs/calendar.props.items.showTodayButton')],
                ['showViewSwitcher', 'bool', 'true', __('docs/calendar.props.items.showViewSwitcher')],
                ['showCategoryFilter', 'bool', 'true', __('docs/calendar.props.items.showCategoryFilter')],
                ['searchable', 'bool', 'false', __('docs/calendar.props.items.searchable')],
                ['showOutsideDays', 'bool', 'true', __('docs/calendar.props.items.showOutsideDays')],
                ['weekendTint', 'bool', 'true', __('docs/calendar.props.items.weekendTint')],
                ['detailModal', 'bool', 'true', __('docs/calendar.props.items.detailModal')],
                ['contextMenu', 'bool', 'true', __('docs/calendar.props.items.contextMenu')],
                ['locale', '\'en\' | \'id\' | null', 'null', __('docs/calendar.props.items.locale')],
                ['emptyTitle', 'string | null', 'null', __('docs/calendar.props.items.emptyTitle')],
                ['emptyDescription', 'string | null', 'null', __('docs/calendar.props.items.emptyDescription')],
                ['variant', '\'card\' | \'bordered\' | \'minimal\'', '\'card\'', __('docs/calendar.props.items.variant')],
            ]" />
        </div>

        <div class="space-y-2.5">
            <h3 id="api-slots" class="text-base font-semibold text-foreground">{{ __('docs/calendar.props.slots_title') }}</h3>
            <x-docs.ui.props-table mode="slots" :items="[
                ['headerStart', 'slot', __('docs/calendar.props.slots.headerStart')],
                ['headerEnd', 'slot', __('docs/calendar.props.slots.headerEnd')],
                ['empty', 'slot', __('docs/calendar.props.slots.empty')],
            ]" />
        </div>

        <div class="space-y-2.5">
            <h3 id="api-events" class="text-base font-semibold text-foreground">{{ __('docs/calendar.props.events_title') }}</h3>
            <x-docs.ui.props-table mode="events" :items="[
                ['vibe:calendar-event-click', '{ event, date, view }', __('docs/calendar.props.dom_events.event_click')],
                ['vibe:calendar-date-click', '{ date, time, view, events }', __('docs/calendar.props.dom_events.date_click')],
                ['vibe:calendar-view-change', '{ view, currentDate, start, end }', __('docs/calendar.props.dom_events.view_change')],
                ['vibe:calendar-navigate', '{ currentDate, view, start, end }', __('docs/calendar.props.dom_events.navigate')],
                ['vibe:calendar-event-create', '{ event, date, events }', __('docs/calendar.props.dom_events.event_create')],
                ['vibe:calendar-event-update', '{ event, previousEvent, events }', __('docs/calendar.props.dom_events.event_update')],
                ['vibe:calendar-event-delete', '{ event, events }', __('docs/calendar.props.dom_events.event_delete')],
            ]" />
        </div>
    </div>
</x-docs.ui.section>
