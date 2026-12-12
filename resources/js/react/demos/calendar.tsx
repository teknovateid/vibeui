import * as React from 'react';
import {
    Badge,
    Button,
    Calendar,
    type CalendarCategory,
    type CalendarEvent,
    useVibeToast,
} from '../index';
import { addDays, todayIso } from '../lib/calendar-engine';

function useSampleSchedule(): { events: CalendarEvent[]; categories: CalendarCategory[] } {
    return React.useMemo(() => {
        const d0 = todayIso();
        const dPrev2 = addDays(d0, -2);
        const dNext1 = addDays(d0, 1);
        const dNext2 = addDays(d0, 2);
        const dNext4 = addDays(d0, 4);

        const categories: CalendarCategory[] = [
            { key: 'eng', label: 'Engineering', color: 'primary' },
            { key: 'design', label: 'Design', color: 'violet' },
            { key: 'release', label: 'Release', color: 'success' },
            { key: 'ops', label: 'Operations', color: 'warning' },
            { key: 'urgent', label: 'Incident', color: 'destructive' },
        ];

        const events: CalendarEvent[] = [
            {
                id: 'evt-1',
                title: 'Product Sprint Kickoff',
                start: dPrev2,
                end: d0,
                allDay: true,
                category: 'eng',
                location: 'Main HQ / Hybrid',
                description: 'Three-day planning sprint covering Q4 component roadmap and documentation targets.',
            },
            {
                id: 'evt-2',
                title: 'Standup Sync',
                start: `${d0}T09:00`,
                end: `${d0}T09:45`,
                category: 'eng',
                location: 'Meet Room A',
                description: 'Daily engineering alignment across Blade and React packages.',
            },
            {
                id: 'evt-3',
                title: 'Design Token Audit',
                start: `${d0}T09:15`,
                end: `${d0}T10:30`,
                category: 'design',
                location: 'Figma Live Session',
                description: 'Review OKLCH surface contrast in Dark and Light modes.',
            },
            {
                id: 'evt-4',
                title: 'Release Candidate QA',
                start: `${d0}T13:00`,
                end: `${d0}T14:30`,
                category: 'release',
                location: 'CI Pipeline Dashboard',
                description: 'Verify Vitest, Pest, and Artisan publish commands cleanly.',
                url: '/docs/react/calendar',
            },
            {
                id: 'evt-5',
                title: 'Billing API Health Check',
                start: `${d0}T16:00`,
                end: `${d0}T16:45`,
                category: 'ops',
                location: 'Telemetry Ops',
            },
            {
                id: 'evt-6',
                title: 'Typography Critique',
                start: `${dNext1}T10:30`,
                end: `${dNext1}T11:30`,
                category: 'design',
                location: 'Studio B',
            },
            {
                id: 'evt-7',
                title: 'v1.8 Launch Window',
                start: dNext2,
                end: dNext4,
                allDay: true,
                category: 'release',
                description: 'Rollout monitoring window and changelog publication.',
            },
            {
                id: 'evt-8',
                title: 'Hotfix Triage',
                start: `${dNext1}T14:00`,
                end: `${dNext1}T15:00`,
                category: 'urgent',
                location: 'On-call Channel',
            },
        ];

        return { events, categories };
    }, []);
}

export function CalendarOverviewDemo() {
    const { events, categories } = useSampleSchedule();

    return (
        <div className="w-full">
            <Calendar events={events} categories={categories} maxEventsPerDay={3} />
        </div>
    );
}

export function CalendarAgendaDemo() {
    const { events, categories } = useSampleSchedule();

    return (
        <div className="w-full">
            <Calendar
                events={events}
                categories={categories}
                defaultView="agenda"
                views={['month', 'agenda']}
            />
        </div>
    );
}

export function CalendarFilteringDemo() {
    const { events, categories } = useSampleSchedule();

    return (
        <div className="w-full">
            <Calendar events={events} categories={categories} searchable showCategoryFilter />
        </div>
    );
}

export function CalendarWeekTimedDemo() {
    const { events, categories } = useSampleSchedule();

    return (
        <div className="w-full">
            <Calendar
                events={events}
                categories={categories}
                defaultView="week"
                startHour={8}
                endHour={19}
                hourHeight={52}
            />
        </div>
    );
}

export function CalendarCallbacksDemo() {
    const { events, categories } = useSampleSchedule();
    const toast = useVibeToast();
    const [lastAction, setLastAction] = React.useState('Click any event or time slot');

    return (
        <div className="w-full space-y-3">
            <div className="flex items-center justify-between gap-2">
                <Badge variant="secondary" size="sm">
                    {lastAction}
                </Badge>
            </div>
            <Calendar
                events={events}
                categories={categories}
                defaultView="day"
                detailModal={false}
                onEventClick={(ev) => {
                    const summary = `Event: ${ev.title} (${ev.timeLabel})`;
                    setLastAction(summary);
                    toast.info(summary);
                    return false;
                }}
                onDateClick={({ date, time }) => {
                    const summary = `Slot: ${date}${time ? ` ${time}` : ''}`;
                    setLastAction(summary);
                    toast.success(summary);
                }}
                headerEnd={
                    <Button
                        variant="secondary"
                        size="sm"
                        onClick={() => toast.info(lastAction)}
                    >
                        Inspect Last Event
                    </Button>
                }
            />
        </div>
    );
}

export function CalendarBorderedDemo() {
    const { events, categories } = useSampleSchedule();

    return (
        <div className="w-full">
            <Calendar
                events={events}
                categories={categories}
                variant="bordered"
                firstDayOfWeek={0}
                maxEventsPerDay={2}
            />
        </div>
    );
}

export function CalendarMinimalDemo() {
    const { events, categories } = useSampleSchedule();

    return (
        <div className="w-full">
            <Calendar
                events={events}
                categories={categories}
                variant="minimal"
                showOutsideDays={false}
                weekendTint={false}
            />
        </div>
    );
}
