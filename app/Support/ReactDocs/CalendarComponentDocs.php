<?php

namespace App\Support\ReactDocs;

final class CalendarComponentDocs
{
    /**
     * @return array<string, mixed>
     */
    public static function spec(): array
    {
        return [
            'route' => 'docs.react.calendar.index',
            'groupKey' => 'data_nav',
            'secondaryBadge' => '<Calendar>',
            'installSlug' => 'calendar',
            'heroPreview' => [
                'titleKey' => 'components.calendar.hero_preview_title',
                'center' => false,
                'demo' => 'calendar-overview',
                'code' => <<<'TSX'
import { Calendar } from '@teknovate/vibeui';

export function ScheduleOverview({ events, categories }) {
  return <Calendar events={events} categories={categories} defaultView="month" />;
}
TSX,
            ],
            'usage' => [
                'descKey' => 'components.calendar.usage.desc',
                'code' => <<<'TSX'
import { Calendar, type CalendarEvent } from '@teknovate/vibeui';

const events: CalendarEvent[] = [
  { id: '1', title: 'Sprint Sync', start: '2026-12-12T09:00', end: '2026-12-12T10:00', category: 'eng' },
  { id: '2', title: 'Launch Day', start: '2026-12-15', allDay: true, color: 'success' },
];

export function Example({ events, categories }) {
  return <Calendar events={events} categories={categories} defaultView="month" searchable />;
}
TSX,
            ],
            'sections' => [
                [
                    'id' => 'views',
                    'titleKey' => 'components.calendar.sections.views.title',
                    'descKey' => 'components.calendar.sections.views.desc',
                    'center' => false,
                    'demo' => 'calendar-agenda',
                    'code' => <<<'TSX'
import { Calendar } from '@teknovate/vibeui';

export function AgendaMode({ events, categories }) {
  return (
    <Calendar
      events={events}
      categories={categories}
      defaultView="agenda"
      views={['month', 'agenda']}
    />
  );
}
TSX,
                ],
                [
                    'id' => 'filtering',
                    'titleKey' => 'components.calendar.sections.filtering.title',
                    'descKey' => 'components.calendar.sections.filtering.desc',
                    'previewTitleKey' => 'components.calendar.sections.filtering.preview_title',
                    'center' => false,
                    'demo' => 'calendar-filtering',
                    'code' => <<<'TSX'
import { Calendar } from '@teknovate/vibeui';

export function SearchableCalendar({ events, categories }) {
  return <Calendar events={events} categories={categories} searchable showCategoryFilter />;
}
TSX,
                ],
                [
                    'id' => 'timed',
                    'titleKey' => 'components.calendar.sections.timed.title',
                    'descKey' => 'components.calendar.sections.timed.desc',
                    'previewTitleKey' => 'components.calendar.sections.timed.preview_title',
                    'center' => false,
                    'demo' => 'calendar-week-timed',
                    'code' => <<<'TSX'
import { Calendar } from '@teknovate/vibeui';

export function WeeklySchedule({ events, categories }) {
  return (
    <Calendar
      events={events}
      categories={categories}
      defaultView="week"
      startHour={8}
      endHour={19}
      hourHeight={52}
    />
  );
}
TSX,
                ],
                [
                    'id' => 'callbacks',
                    'titleKey' => 'components.calendar.sections.callbacks.title',
                    'descKey' => 'components.calendar.sections.callbacks.desc',
                    'previewTitleKey' => 'components.calendar.sections.callbacks.preview_title',
                    'center' => false,
                    'demo' => 'calendar-callbacks',
                    'code' => <<<'TSX'
import { Button, Calendar, useVibeToast } from '@teknovate/vibeui';

export function InteractiveCalendar({ events, categories }) {
  const toast = useVibeToast();

  return (
    <Calendar
      events={events}
      categories={categories}
      defaultView="day"
      detailModal={false}
      onEventClick={(ev) => {
        toast.info(`${ev.title} (${ev.timeLabel})`);
        return false;
      }}
      onDateClick={({ date, time }) => {
        toast.success(`Selected ${date}${time ? ` ${time}` : ''}`);
      }}
      headerEnd={<Button variant="secondary" size="sm">Check Last Event</Button>}
    />
  );
}
TSX,
                ],
                [
                    'id' => 'variants',
                    'titleKey' => 'components.calendar.sections.variants.title',
                    'descKey' => 'components.calendar.sections.variants.desc',
                    'center' => false,
                    'previews' => [
                        [
                            'titleKey' => 'components.calendar.sections.variants.bordered_title',
                            'center' => false,
                            'demo' => 'calendar-bordered',
                            'code' => '<Calendar events={events} variant="bordered" firstDayOfWeek={0} maxEventsPerDay={2} />',
                        ],
                        [
                            'title' => 'variant="minimal"',
                            'center' => false,
                            'demo' => 'calendar-minimal',
                            'code' => '<Calendar events={events} categories={categories} variant="minimal" showOutsideDays={false} weekendTint={false} />',
                        ],
                    ],
                ],
            ],
            'propGroups' => [
                [
                    'id' => 'calendar-props',
                    'titleKey' => 'components.calendar.propGroups.calendar.title',
                    'descKey' => 'components.calendar.propGroups.calendar.desc',
                    'items' => [
                        ['events', 'CalendarEvent[]', '[]', 'components.calendar.propGroups.calendar.items.events'],
                        ['categories', 'CalendarCategory[]', '[]', 'components.calendar.propGroups.calendar.items.categories'],
                        ['view', "'month' | 'week' | 'day' | 'agenda'", '—', 'components.calendar.propGroups.calendar.items.view'],
                        ['defaultView', "'month' | 'week' | 'day' | 'agenda'", "'month'", 'components.calendar.propGroups.calendar.items.defaultView'],
                        ['views', 'CalendarView[]', "['month', 'week', 'day', 'agenda']", 'components.calendar.propGroups.calendar.items.views'],
                        ['date', 'string', '—', 'components.calendar.propGroups.calendar.items.date'],
                        ['defaultDate', 'string', 'today', 'components.calendar.propGroups.calendar.items.defaultDate'],
                        ['firstDayOfWeek', 'number', '1', 'components.calendar.propGroups.calendar.items.firstDayOfWeek'],
                        ['startHour', 'number', '7', 'components.calendar.propGroups.calendar.items.startHour'],
                        ['endHour', 'number', '21', 'components.calendar.propGroups.calendar.items.endHour'],
                        ['hourHeight', 'number', '56', 'components.calendar.propGroups.calendar.items.hourHeight'],
                        ['maxEventsPerDay', 'number', '3', 'components.calendar.propGroups.calendar.items.maxEventsPerDay'],
                        ['showTodayButton', 'boolean', 'true', 'components.calendar.propGroups.calendar.items.showTodayButton'],
                        ['showViewSwitcher', 'boolean', 'true', 'components.calendar.propGroups.calendar.items.showViewSwitcher'],
                        ['showCategoryFilter', 'boolean', 'true', 'components.calendar.propGroups.calendar.items.showCategoryFilter'],
                        ['selectedCategories', 'string[]', '—', 'components.calendar.propGroups.calendar.items.selectedCategories'],
                        ['onCategoriesChange', '(categories: string[]) => void', '—', 'components.calendar.propGroups.calendar.items.onCategoriesChange'],
                        ['searchable', 'boolean', 'false', 'components.calendar.propGroups.calendar.items.searchable'],
                        ['showOutsideDays', 'boolean', 'true', 'components.calendar.propGroups.calendar.items.showOutsideDays'],
                        ['weekendTint', 'boolean', 'true', 'components.calendar.propGroups.calendar.items.weekendTint'],
                        ['detailModal', 'boolean', 'true', 'components.calendar.propGroups.calendar.items.detailModal'],
                        ['contextMenu', 'boolean', 'true', 'components.calendar.propGroups.calendar.items.contextMenu'],
                        ['locale', "'en' | 'id'", 'auto', 'components.calendar.propGroups.calendar.items.locale'],
                        ['emptyTitle', 'ReactNode', '—', 'components.calendar.propGroups.calendar.items.emptyTitle'],
                        ['emptyDescription', 'ReactNode', '—', 'components.calendar.propGroups.calendar.items.emptyDescription'],
                        ['emptyState', 'ReactNode', '—', 'components.calendar.propGroups.calendar.items.emptyState'],
                        ['variant', "'card' | 'bordered' | 'minimal'", "'card'", 'components.calendar.propGroups.calendar.items.variant'],
                        ['headerStart', 'ReactNode', '—', 'components.calendar.propGroups.calendar.items.headerStart'],
                        ['headerEnd', 'ReactNode', '—', 'components.calendar.propGroups.calendar.items.headerEnd'],
                        ['renderEvent', '(event: NormalizedCalendarEvent, ctx: { view: CalendarView; date: string }) => ReactNode', '—', 'components.calendar.propGroups.calendar.items.renderEvent'],
                        ['onEventClick', '(event: NormalizedCalendarEvent, ctx: { date: string; view: CalendarView }) => void | boolean', '—', 'components.calendar.propGroups.calendar.items.onEventClick'],
                        ['onDateClick', '(payload: CalendarSlotPayload) => void', '—', 'components.calendar.propGroups.calendar.items.onDateClick'],
                        ['onSlotClick', '(payload: CalendarSlotPayload) => void', '—', 'components.calendar.propGroups.calendar.items.onSlotClick'],
                        ['onViewChange', '(view: CalendarView, payload: CalendarNavigationPayload) => void', '—', 'components.calendar.propGroups.calendar.items.onViewChange'],
                        ['onDateChange', '(date: string, payload: CalendarNavigationPayload) => void', '—', 'components.calendar.propGroups.calendar.items.onDateChange'],
                        ['onNavigate', '(payload: CalendarNavigationPayload) => void', '—', 'components.calendar.propGroups.calendar.items.onNavigate'],
                        ['onEventsChange', '(events: CalendarEvent[]) => void', '—', 'components.calendar.propGroups.calendar.items.onEventsChange'],
                        ['onEventCreate', '(event: CalendarEvent) => void', '—', 'components.calendar.propGroups.calendar.items.onEventCreate'],
                        ['onEventUpdate', '(event: CalendarEvent) => void', '—', 'components.calendar.propGroups.calendar.items.onEventUpdate'],
                        ['onEventDelete', '(event: CalendarEvent | NormalizedCalendarEvent) => void', '—', 'components.calendar.propGroups.calendar.items.onEventDelete'],
                    ],
                ],
            ],
        ];
    }
}
