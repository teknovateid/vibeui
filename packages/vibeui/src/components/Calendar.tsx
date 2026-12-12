import * as React from 'react';
import { cn } from '../lib/cn';
import {
    CALENDAR_I18N,
    type CalendarCategory,
    type CalendarDayInfo,
    type CalendarEvent,
    type CalendarView,
    type NormalizedCalendarEvent,
    addDays,
    addMonths,
    buildAgendaGroups,
    buildMonthCells,
    buildWeekDays,
    computeDayTimedBlocks,
    daysInMonth,
    formatHourLabel,
    getDayOfWeek,
    getPeriodBounds,
    normalizeCalendarEvents,
    parsePlainDateTime,
    toIsoDate,
    todayIso,
} from '../lib/calendar-engine';
import { Button, ButtonGroup } from './Button';
import { Empty } from './Empty';
import { Input } from './Input';
import { Modal, ModalContent, ModalFooter, ModalHeader, ModalTitle } from './Modal';

export type {
    CalendarAgendaGroup,
    CalendarCategory,
    CalendarColor,
    CalendarDayInfo,
    CalendarEvent,
    CalendarMonthCell,
    CalendarView,
    NormalizedCalendarEvent,
} from '../lib/calendar-engine';

export type CalendarVariant = 'card' | 'bordered' | 'minimal';

export interface CalendarSlotPayload {
    date: string;
    time: string | null;
    view: CalendarView;
    events: NormalizedCalendarEvent[];
}

export interface CalendarNavigationPayload {
    date: string;
    view: CalendarView;
    start: string;
    end: string;
}

export interface CalendarProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'onChange'> {
    events?: CalendarEvent[];
    categories?: CalendarCategory[];
    view?: CalendarView;
    defaultView?: CalendarView;
    views?: CalendarView[];
    date?: string;
    defaultDate?: string;
    firstDayOfWeek?: number;
    startHour?: number;
    endHour?: number;
    hourHeight?: number;
    maxEventsPerDay?: number;
    showTodayButton?: boolean;
    showViewSwitcher?: boolean;
    showCategoryFilter?: boolean;
    selectedCategories?: string[];
    onCategoriesChange?: (categories: string[]) => void;
    searchable?: boolean;
    showOutsideDays?: boolean;
    weekendTint?: boolean;
    detailModal?: boolean;
    locale?: 'en' | 'id';
    emptyTitle?: React.ReactNode;
    emptyDescription?: React.ReactNode;
    emptyState?: React.ReactNode;
    variant?: CalendarVariant;
    headerStart?: React.ReactNode;
    headerEnd?: React.ReactNode;
    renderEvent?: (event: NormalizedCalendarEvent, context: { view: CalendarView; date: string }) => React.ReactNode;
    onEventClick?: (event: NormalizedCalendarEvent, context: { date: string; view: CalendarView }) => void | boolean;
    onDateClick?: (payload: CalendarSlotPayload) => void;
    onSlotClick?: (payload: CalendarSlotPayload) => void;
    onViewChange?: (view: CalendarView, payload: CalendarNavigationPayload) => void;
    onDateChange?: (date: string, payload: CalendarNavigationPayload) => void;
    onNavigate?: (payload: CalendarNavigationPayload) => void;
}

function resolveCalendarLocale(explicit?: 'en' | 'id'): 'en' | 'id' {
    if (explicit === 'id' || explicit === 'en') return explicit;
    if (typeof document !== 'undefined') {
        const lang = (document.documentElement.lang || '').toLowerCase();
        if (lang.startsWith('id')) return 'id';
    }
    return 'en';
}

function isSafeHref(url?: string): url is string {
    return Boolean(url && /^(https?:\/\/|\/)/i.test(url));
}

export function Calendar({
    id,
    events = [],
    categories = [],
    view: controlledView,
    defaultView = 'month',
    views = ['month', 'week', 'day', 'agenda'],
    date: controlledDate,
    defaultDate,
    firstDayOfWeek = 1,
    startHour = 7,
    endHour = 21,
    hourHeight = 56,
    maxEventsPerDay = 3,
    showTodayButton = true,
    showViewSwitcher = true,
    showCategoryFilter = true,
    selectedCategories: controlledCategories,
    onCategoriesChange,
    searchable = false,
    showOutsideDays = true,
    weekendTint = true,
    detailModal = true,
    locale,
    emptyTitle,
    emptyDescription,
    emptyState,
    variant = 'card',
    headerStart,
    headerEnd,
    renderEvent,
    onEventClick,
    onDateClick,
    onSlotClick,
    onViewChange,
    onDateChange,
    onNavigate,
    className,
    ...props
}: CalendarProps) {
    const reactId = React.useId();
    const calendarId = id ?? `vibe-calendar-${reactId}`;
    const i18n = CALENDAR_I18N[resolveCalendarLocale(locale)];

    const allowedViews = React.useMemo<CalendarView[]>(() => {
        const valid = views.filter((v): v is CalendarView => ['month', 'week', 'day', 'agenda'].includes(v));
        return valid.length > 0 ? valid : ['month', 'week', 'day', 'agenda'];
    }, [views]);

    const normalizedFirstDow = ((firstDayOfWeek % 7) + 7) % 7;
    const boundedStartHour = Math.max(0, Math.min(22, startHour));
    const boundedEndHour = Math.max(boundedStartHour + 1, Math.min(24, endHour));
    const boundedHourHeight = Math.max(36, hourHeight);
    const boundedMaxEvents = Math.max(1, maxEventsPerDay);
    const today = React.useMemo(() => todayIso(), []);

    const [uncontrolledView, setUncontrolledView] = React.useState<CalendarView>(() =>
        allowedViews.includes(defaultView) ? defaultView : allowedViews[0],
    );
    const currentView = controlledView ?? uncontrolledView;

    const [uncontrolledDate, setUncontrolledDate] = React.useState<string>(() => {
        return parsePlainDateTime(defaultDate)?.isoDate ?? today;
    });
    const currentDate = parsePlainDateTime(controlledDate)?.isoDate ?? uncontrolledDate;

    const [focusedDate, setFocusedDate] = React.useState<string>(currentDate);
    React.useEffect(() => {
        setFocusedDate(currentDate);
    }, [currentDate]);

    const [uncontrolledCategories, setUncontrolledCategories] = React.useState<string[]>([]);
    const activeCategories = controlledCategories ?? uncontrolledCategories;
    const [searchQuery, setSearchQuery] = React.useState('');

    const [modalOpen, setModalOpen] = React.useState(false);
    const [activeEvent, setActiveEvent] = React.useState<NormalizedCalendarEvent | null>(null);
    const [overflowDay, setOverflowDay] = React.useState<{ iso: string; events: NormalizedCalendarEvent[] } | null>(null);

    const dayButtonRefs = React.useRef<Record<string, HTMLButtonElement | null>>({});

    const normalizedEvents = React.useMemo(
        () => normalizeCalendarEvents(events, categories, i18n.allDay),
        [events, categories, i18n.allDay],
    );

    const filteredEvents = React.useMemo(() => {
        const q = searchQuery.trim().toLowerCase();
        return normalizedEvents.filter((ev) => {
            if (activeCategories.length > 0 && (!ev.category || !activeCategories.includes(ev.category))) {
                return false;
            }
            if (q) {
                const hay = `${ev.title} ${ev.location ?? ''} ${ev.description ?? ''} ${ev.categoryLabel}`.toLowerCase();
                if (!hay.includes(q)) return false;
            }
            return true;
        });
    }, [normalizedEvents, activeCategories, searchQuery]);

    const weekDays = React.useMemo(
        () => buildWeekDays(currentDate, normalizedFirstDow, today, i18n),
        [currentDate, normalizedFirstDow, today, i18n],
    );

    const monthCells = React.useMemo(
        () =>
            buildMonthCells(
                currentDate,
                normalizedFirstDow,
                filteredEvents,
                today,
                boundedMaxEvents,
                showOutsideDays,
            ),
        [currentDate, normalizedFirstDow, filteredEvents, today, boundedMaxEvents, showOutsideDays],
    );

    const agendaGroups = React.useMemo(
        () => buildAgendaGroups(currentDate, filteredEvents, today, i18n),
        [currentDate, filteredEvents, today, i18n],
    );

    const weekdayHeaders = React.useMemo(() => {
        return Array.from({ length: 7 }, (_, i) => {
            const dow = (normalizedFirstDow + i) % 7;
            return { dow, label: i18n.daysShort[dow] ?? '', isWeekend: dow === 0 || dow === 6 };
        });
    }, [normalizedFirstDow, i18n.daysShort]);

    const hours = React.useMemo(
        () => Array.from({ length: boundedEndHour - boundedStartHour }, (_, idx) => boundedStartHour + idx),
        [boundedStartHour, boundedEndHour],
    );

    const timeGridDays = React.useMemo<CalendarDayInfo[]>(() => {
        if (currentView !== 'day') return weekDays;
        const p = parsePlainDateTime(currentDate);
        if (!p) return weekDays;
        const wd = getDayOfWeek(p.isoDate);
        return [
            {
                iso: p.isoDate,
                year: p.year,
                month: p.month,
                day: p.day,
                dow: wd,
                isToday: p.isoDate === today,
                isWeekend: wd === 0 || wd === 6,
                dayLabel: i18n.daysShort[wd] ?? '',
                monthShort: i18n.monthsShort[p.month - 1] ?? '',
            },
        ];
    }, [currentView, currentDate, weekDays, today, i18n.daysShort, i18n.monthsShort]);

    const periodTitle = React.useMemo(() => {
        const parsed = parsePlainDateTime(currentDate);
        if (!parsed) return '';
        if (currentView === 'day') {
            const dow = getDayOfWeek(parsed.isoDate);
            return `${i18n.days[dow] ?? ''}, ${parsed.day} ${i18n.months[parsed.month - 1] ?? ''} ${parsed.year}`.trim();
        }
        if (currentView === 'week') {
            const first = weekDays[0];
            const last = weekDays[6];
            if (!first || !last) return '';
            if (first.month === last.month) {
                return `${i18n.months[first.month - 1]} ${first.day}–${last.day}, ${first.year}`;
            }
            if (first.year === last.year) {
                return `${i18n.monthsShort[first.month - 1]} ${first.day} – ${i18n.monthsShort[last.month - 1]} ${last.day}, ${first.year}`;
            }
            return `${i18n.monthsShort[first.month - 1]} ${first.day}, ${first.year} – ${i18n.monthsShort[last.month - 1]} ${last.day}, ${last.year}`;
        }
        return `${i18n.months[parsed.month - 1] ?? ''} ${parsed.year}`;
    }, [currentDate, currentView, i18n, weekDays]);

    const handleSetView = (nextView: CalendarView) => {
        if (!allowedViews.includes(nextView) || nextView === currentView) return;
        if (controlledView === undefined) setUncontrolledView(nextView);
        const bounds = getPeriodBounds(currentDate, nextView, normalizedFirstDow, today, i18n);
        onViewChange?.(nextView, { date: currentDate, view: nextView, ...bounds });
    };

    const commitDateNavigation = (nextIso: string) => {
        if (controlledDate === undefined) setUncontrolledDate(nextIso);
        setFocusedDate(nextIso);
        const bounds = getPeriodBounds(nextIso, currentView, normalizedFirstDow, today, i18n);
        const payload: CalendarNavigationPayload = { date: nextIso, view: currentView, ...bounds };
        onDateChange?.(nextIso, payload);
        onNavigate?.(payload);
    };

    const handleNavigatePeriod = (direction: number) => {
        const step = direction >= 0 ? 1 : -1;
        let nextIso = currentDate;
        if (currentView === 'day') nextIso = addDays(currentDate, step);
        else if (currentView === 'week') nextIso = addDays(currentDate, step * 7);
        else nextIso = addMonths(currentDate, step);
        commitDateNavigation(nextIso);
    };

    const handleGoToday = () => {
        commitDateNavigation(today);
    };

    const handleToggleCategory = (key: string) => {
        const next =
            key === '__all__'
                ? []
                : activeCategories.includes(key)
                  ? activeCategories.filter((k) => k !== key)
                  : [...activeCategories, key];
        if (controlledCategories === undefined) setUncontrolledCategories(next);
        onCategoriesChange?.(next);
    };

    const handleCellDateClick = (iso: string, time: string | null) => {
        const dayEvents = filteredEvents.filter((ev) => iso >= ev.startIso && iso <= ev.endIso);
        const payload: CalendarSlotPayload = { date: iso, time, view: currentView, events: dayEvents };
        onDateClick?.(payload);
        if (time !== null) onSlotClick?.(payload);
    };

    const handleEventTrigger = (ev: NormalizedCalendarEvent, iso: string) => {
        const result = onEventClick?.(ev, { date: iso, view: currentView });
        if (result === false || !detailModal) return;
        setOverflowDay(null);
        setActiveEvent(ev);
        setModalOpen(true);
    };

    const handleGridKeyDown = (e: React.KeyboardEvent<HTMLButtonElement>, iso: string) => {
        let targetIso: string | null = null;
        if (e.key === 'ArrowLeft') targetIso = addDays(iso, -1);
        else if (e.key === 'ArrowRight') targetIso = addDays(iso, 1);
        else if (e.key === 'ArrowUp') targetIso = addDays(iso, -7);
        else if (e.key === 'ArrowDown') targetIso = addDays(iso, 7);
        else if (e.key === 'Home' || e.key === 'End') {
            const p = parsePlainDateTime(iso);
            if (p) {
                targetIso =
                    e.key === 'Home' ? toIsoDate(p.year, p.month, 1) : toIsoDate(p.year, p.month, daysInMonth(p.year, p.month));
            }
        }
        if (!targetIso) return;
        e.preventDefault();

        const targetParsed = parsePlainDateTime(targetIso);
        const curParsed = parsePlainDateTime(currentDate);
        if (targetParsed && curParsed && (targetParsed.year !== curParsed.year || targetParsed.month !== curParsed.month)) {
            commitDateNavigation(targetIso);
        }
        setFocusedDate(targetIso);
        setTimeout(() => {
            dayButtonRefs.current[targetIso as string]?.focus();
        }, 0);
    };

    const variantClasses =
        variant === 'bordered'
            ? 'bg-background border border-border overflow-hidden'
            : variant === 'minimal'
              ? 'vibe-calendar-minimal bg-transparent border-0'
              : 'bg-card text-card-foreground border border-border shadow-2xs overflow-hidden';

    return (
        <div
            id={calendarId}
            aria-label={i18n.label}
            className={cn('vibe-calendar w-full', variantClasses, className)}
            {...props}
        >
            {/* Header & Toolbar */}
            <div className="vibe-calendar-header flex flex-col gap-3 p-3.5 sm:p-4 border-b border-border/80">
                <div className="flex flex-wrap items-center justify-between gap-2.5">
                    <div className="flex flex-wrap items-center gap-2 min-w-0">
                        <div className="inline-flex items-center gap-1" role="group" aria-label={i18n.navigationLabel}>
                            <Button
                                type="button"
                                variant="secondary"
                                size="icon-sm"
                                onClick={() => handleNavigatePeriod(-1)}
                                aria-label={i18n.previous}
                                title={i18n.previous}
                            >
                                <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.8} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                    <path d="m15 18-6-6 6-6" />
                                </svg>
                            </Button>

                            {showTodayButton ? (
                                <Button type="button" variant="secondary" size="sm" onClick={handleGoToday}>
                                    {i18n.today}
                                </Button>
                            ) : null}

                            <Button
                                type="button"
                                variant="secondary"
                                size="icon-sm"
                                onClick={() => handleNavigatePeriod(1)}
                                aria-label={i18n.next}
                                title={i18n.next}
                            >
                                <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.8} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </Button>
                        </div>

                        <h2 className="text-sm sm:text-base font-semibold tracking-tight text-foreground truncate">
                            {periodTitle}
                        </h2>

                        {headerStart ? <div className="flex items-center gap-1.5">{headerStart}</div> : null}
                    </div>

                    <div className="flex flex-wrap items-center gap-2">
                        {searchable ? (
                            <div className="relative w-44 sm:w-52">
                                <Input
                                    type="search"
                                    size="sm"
                                    value={searchQuery}
                                    onChange={(e) => setSearchQuery(e.currentTarget.value)}
                                    placeholder={i18n.searchPlaceholder}
                                    aria-label={i18n.searchPlaceholder}
                                />
                            </div>
                        ) : null}

                        {showViewSwitcher && allowedViews.length > 1 ? (
                            <div role="toolbar" aria-label={i18n.viewSwitcherLabel} aria-controls={calendarId}>
                                <ButtonGroup segmented size="sm" variant="surface">
                                    {allowedViews.map((vKey) => (
                                        <Button
                                            key={vKey}
                                            type="button"
                                            variant="ghost"
                                            size="xs"
                                            aria-pressed={currentView === vKey}
                                            onClick={() => handleSetView(vKey)}
                                            className={cn(currentView === vKey && 'is-active')}
                                        >
                                            {i18n.views[vKey]}
                                        </Button>
                                    ))}
                                </ButtonGroup>
                            </div>
                        ) : null}

                        {headerEnd ? <div className="flex items-center gap-1.5">{headerEnd}</div> : null}
                    </div>
                </div>

                {showCategoryFilter && categories.length > 0 ? (
                    <div className="flex flex-wrap items-center gap-1.5" role="group" aria-label={i18n.categoriesLabel}>
                        <Button
                            type="button"
                            variant="secondary"
                            size="xs"
                            className={cn(
                                'rounded-full',
                                activeCategories.length === 0 ? 'ring-1 ring-primary/40 bg-primary/10 text-primary' : 'opacity-80',
                            )}
                            aria-pressed={activeCategories.length === 0}
                            onClick={() => handleToggleCategory('__all__')}
                        >
                            {i18n.allCategories}
                        </Button>

                        {categories.map((cat) => {
                            const active = activeCategories.includes(cat.key);
                            const dotClass =
                                cat.color === 'info'
                                    ? 'bg-info'
                                    : cat.color === 'success'
                                      ? 'bg-success'
                                      : cat.color === 'warning'
                                        ? 'bg-warning'
                                        : cat.color === 'destructive'
                                          ? 'bg-destructive'
                                          : cat.color === 'secondary'
                                            ? 'bg-muted-foreground'
                                            : cat.color === 'violet'
                                              ? 'bg-violet-500'
                                              : 'bg-primary';
                            return (
                                <Button
                                    key={cat.key}
                                    type="button"
                                    variant="secondary"
                                    size="xs"
                                    className={cn(
                                        'rounded-full gap-1.5',
                                        active ? 'ring-1 ring-primary/40 bg-primary/10 text-foreground' : 'opacity-80',
                                    )}
                                    aria-pressed={active}
                                    onClick={() => handleToggleCategory(cat.key)}
                                >
                                    <span className={cn('size-2 rounded-full shrink-0', dotClass)} aria-hidden="true" />
                                    <span>{cat.label}</span>
                                </Button>
                            );
                        })}
                    </div>
                ) : null}
            </div>

            {/* Body */}
            <div className="vibe-calendar-body">
                {/* Month View */}
                {currentView === 'month' ? (
                    <div role="grid" aria-label={i18n.views.month} className="vibe-calendar-month w-full overflow-x-auto">
                        <div className="min-w-168">
                            <div role="row" className="grid grid-cols-7 border-b border-border/80 bg-muted/30">
                                {weekdayHeaders.map((day) => (
                                    <div
                                        key={day.dow}
                                        role="columnheader"
                                        className={cn(
                                            'px-2 py-2 text-center text-[11px] font-semibold uppercase tracking-wider text-muted-foreground',
                                            weekendTint && day.isWeekend && 'text-muted-foreground/75',
                                        )}
                                    >
                                        {day.label}
                                    </div>
                                ))}
                            </div>

                            <div className="grid grid-cols-7 divide-x divide-y divide-border/60 border-b border-border/60">
                                {monthCells.map((cell) => (
                                    <div
                                        key={cell.iso}
                                        role="gridcell"
                                        className={cn(
                                            'vibe-calendar-cell relative min-h-24 sm:min-h-28 p-1.5 transition-colors flex flex-col gap-1',
                                            !cell.isCurrentMonth && 'bg-muted/20 text-muted-foreground',
                                            cell.isCurrentMonth && weekendTint && cell.isWeekend && 'bg-muted/10',
                                            cell.isToday && 'bg-primary/5',
                                            !cell.visible && 'opacity-30',
                                        )}
                                    >
                                        <div className="flex items-center justify-between gap-1">
                                            <button
                                                ref={(el) => {
                                                    dayButtonRefs.current[cell.iso] = el;
                                                }}
                                                type="button"
                                                tabIndex={cell.iso === focusedDate ? 0 : -1}
                                                aria-current={cell.isToday ? 'date' : undefined}
                                                aria-label={`${cell.iso}${cell.events.length ? ` (${cell.events.length})` : ''}`}
                                                onClick={() => handleCellDateClick(cell.iso, null)}
                                                onKeyDown={(e) => handleGridKeyDown(e, cell.iso)}
                                                className={cn(
                                                    'vibe-calendar-day-btn inline-flex items-center justify-center size-6 rounded-full text-xs font-medium transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                                                    cell.isToday
                                                        ? 'bg-primary text-primary-foreground font-semibold'
                                                        : cell.isCurrentMonth
                                                          ? 'text-foreground hover:bg-muted'
                                                          : 'text-muted-foreground/70 hover:bg-muted/60',
                                                )}
                                            >
                                                {cell.day}
                                            </button>
                                        </div>

                                        <div className="flex flex-col gap-1 min-w-0">
                                            {cell.visibleEvents.map((ev) => (
                                                <button
                                                    key={`${ev.id}-${cell.iso}`}
                                                    type="button"
                                                    title={`${ev.title} • ${ev.timeLabel}`}
                                                    aria-label={`${ev.title}, ${ev.timeLabel}`}
                                                    onClick={(e) => {
                                                        e.stopPropagation();
                                                        handleEventTrigger(ev, cell.iso);
                                                    }}
                                                    className={cn(
                                                        'vibe-calendar-event-chip w-full flex items-center gap-1.5 rounded-md border px-1.5 py-0.5 text-left text-[11px] font-medium transition-colors cursor-pointer min-w-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                                                        ev.style.chip,
                                                    )}
                                                >
                                                    {renderEvent ? (
                                                        renderEvent(ev, { view: 'month', date: cell.iso })
                                                    ) : (
                                                        <>
                                                            <span className={cn('size-1.5 rounded-full shrink-0', ev.style.dot)} aria-hidden="true" />
                                                            {ev.startTimeText ? (
                                                                <span className="shrink-0 font-mono text-[10px] opacity-80 tabular-nums">
                                                                    {ev.startTimeText}
                                                                </span>
                                                            ) : null}
                                                            <span className="min-w-0 flex-1 truncate">{ev.title}</span>
                                                        </>
                                                    )}
                                                </button>
                                            ))}

                                            {cell.overflowCount > 0 ? (
                                                <button
                                                    type="button"
                                                    onClick={(e) => {
                                                        e.stopPropagation();
                                                        setActiveEvent(null);
                                                        setOverflowDay({ iso: cell.iso, events: cell.events });
                                                        setModalOpen(true);
                                                    }}
                                                    className="w-full text-left px-1.5 py-0.5 text-[11px] font-medium text-muted-foreground hover:text-foreground hover:bg-muted/60 rounded-md transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                                >
                                                    {i18n.moreEvents.replace(':count', String(cell.overflowCount))}
                                                </button>
                                            ) : null}
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>
                ) : null}

                {/* Week & Day Time-Grid Views */}
                {currentView === 'week' || currentView === 'day' ? (
                    <div className="vibe-calendar-timegrid w-full overflow-x-auto">
                        <div className={currentView === 'week' ? 'min-w-176' : 'w-full'}>
                            <div
                                className="grid border-b border-border/80 bg-muted/25"
                                style={{ gridTemplateColumns: `4rem repeat(${timeGridDays.length}, minmax(0, 1fr))` }}
                            >
                                <div className="px-2 py-2.5 text-[10px] font-medium uppercase tracking-wider text-muted-foreground border-r border-border/60 flex items-center justify-end">
                                    {i18n.allDay}
                                </div>
                                {timeGridDays.map((day) => {
                                    const allDayEvents = filteredEvents.filter(
                                        (ev) => day.iso >= ev.startIso && day.iso <= ev.endIso && ev.allDay,
                                    );
                                    return (
                                        <div key={`head-${day.iso}`} className="border-r last:border-r-0 border-border/60 px-2 py-2 flex flex-col gap-1.5">
                                            <button
                                                type="button"
                                                onClick={() => handleCellDateClick(day.iso, null)}
                                                className="inline-flex items-center gap-1.5 text-left cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-md px-1 py-0.5 self-start hover:bg-muted/60"
                                            >
                                                <span className="text-[11px] font-medium text-muted-foreground uppercase">{day.dayLabel}</span>
                                                <span
                                                    className={cn(
                                                        'inline-flex items-center justify-center size-6 rounded-full text-xs font-semibold tabular-nums',
                                                        day.isToday ? 'bg-primary text-primary-foreground' : 'text-foreground',
                                                    )}
                                                >
                                                    {day.day}
                                                </span>
                                            </button>

                                            <div className="flex flex-col gap-1 min-w-0">
                                                {allDayEvents.map((ev) => (
                                                    <button
                                                        key={`allday-${ev.id}-${day.iso}`}
                                                        type="button"
                                                        title={ev.title}
                                                        onClick={(e) => {
                                                            e.stopPropagation();
                                                            handleEventTrigger(ev, day.iso);
                                                        }}
                                                        className={cn(
                                                            'w-full flex items-center gap-1.5 rounded-md border px-1.5 py-0.5 text-left text-[11px] font-medium transition-colors cursor-pointer min-w-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                                                            ev.style.chip,
                                                        )}
                                                    >
                                                        <span className={cn('size-1.5 rounded-full shrink-0', ev.style.dot)} aria-hidden="true" />
                                                        <span className="min-w-0 flex-1 truncate">{ev.title}</span>
                                                    </button>
                                                ))}
                                            </div>
                                        </div>
                                    );
                                })}
                            </div>

                            <div
                                className="grid relative max-h-128 overflow-y-auto scrollbar"
                                style={{ gridTemplateColumns: `4rem repeat(${timeGridDays.length}, minmax(0, 1fr))` }}
                            >
                                <div className="border-r border-border/60 bg-background/80 select-none">
                                    {hours.map((h) => (
                                        <div
                                            key={`gutter-${h}`}
                                            className="relative pr-2 text-right border-b border-border/40"
                                            style={{ height: `${boundedHourHeight}px` }}
                                        >
                                            <span className="text-[10px] font-mono text-muted-foreground tabular-nums relative -top-2 bg-card px-0.5">
                                                {formatHourLabel(h)}
                                            </span>
                                        </div>
                                    ))}
                                </div>

                                {timeGridDays.map((day) => {
                                    const timedBlocks = computeDayTimedBlocks(
                                        day.iso,
                                        filteredEvents,
                                        boundedStartHour,
                                        boundedEndHour,
                                        boundedHourHeight,
                                    );
                                    return (
                                        <div
                                            key={`col-${day.iso}`}
                                            className={cn(
                                                'relative border-r last:border-r-0 border-border/60',
                                                weekendTint && day.isWeekend && 'bg-muted/10',
                                            )}
                                            style={{ height: `${hours.length * boundedHourHeight}px` }}
                                        >
                                            {hours.map((h) => {
                                                const label = formatHourLabel(h);
                                                return (
                                                    <button
                                                        key={`slot-${day.iso}-${h}`}
                                                        type="button"
                                                        aria-label={`${day.iso} ${label}`}
                                                        onClick={() => handleCellDateClick(day.iso, label)}
                                                        className="block w-full border-b border-border/40 hover:bg-muted/35 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-ring"
                                                        style={{ height: `${boundedHourHeight}px` }}
                                                    />
                                                );
                                            })}

                                            {timedBlocks.map((ev) => (
                                                <button
                                                    key={`timed-${ev.id}-${day.iso}`}
                                                    type="button"
                                                    title={`${ev.title} (${ev.timeLabel})`}
                                                    onClick={(e) => {
                                                        e.stopPropagation();
                                                        handleEventTrigger(ev, day.iso);
                                                    }}
                                                    className={cn(
                                                        'vibe-calendar-timed-event absolute z-10 rounded-md px-2 py-1 text-left shadow-2xs transition-colors cursor-pointer overflow-hidden focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                                                        ev.style.block,
                                                    )}
                                                    style={{
                                                        top: `${ev.topPx}px`,
                                                        height: `${ev.heightPx}px`,
                                                        left: `calc(${ev.leftPct}% + 2px)`,
                                                        width: `calc(${ev.widthPct}% - 4px)`,
                                                    }}
                                                >
                                                    {renderEvent ? (
                                                        renderEvent(ev, { view: currentView, date: day.iso })
                                                    ) : (
                                                        <>
                                                            <p className="text-[11px] font-semibold leading-tight truncate">{ev.title}</p>
                                                            {ev.heightPx >= 36 ? (
                                                                <p className="text-[10px] font-mono opacity-80 leading-tight truncate tabular-nums mt-0.5">
                                                                    {ev.timeLabel}
                                                                </p>
                                                            ) : null}
                                                        </>
                                                    )}
                                                </button>
                                            ))}
                                        </div>
                                    );
                                })}
                            </div>
                        </div>
                    </div>
                ) : null}

                {/* Agenda View */}
                {currentView === 'agenda' ? (
                    <div className="vibe-calendar-agenda p-3.5 sm:p-4">
                        {agendaGroups.length === 0 ? (
                            emptyState ?? (
                                <Empty
                                    variant="dashed"
                                    size="sm"
                                    title={emptyTitle ?? i18n.emptyTitle}
                                    description={emptyDescription ?? i18n.emptyDesc}
                                />
                            )
                        ) : (
                            <div className="space-y-4">
                                {agendaGroups.map((group) => (
                                    <div key={`agenda-${group.iso}`} className="rounded-xl border border-border/80 bg-background/60 overflow-hidden">
                                        <div
                                            className={cn(
                                                'flex items-center justify-between gap-2 px-3.5 py-2 border-b border-border/60',
                                                group.isToday ? 'bg-primary/8' : 'bg-muted/35',
                                            )}
                                        >
                                            <div className="flex items-center gap-2">
                                                <span
                                                    className={cn(
                                                        'inline-flex items-center justify-center size-7 rounded-full text-xs font-bold tabular-nums',
                                                        group.isToday ? 'bg-primary text-primary-foreground' : 'bg-muted text-foreground',
                                                    )}
                                                >
                                                    {group.dayNumber}
                                                </span>
                                                <div className="leading-tight">
                                                    <span className="text-xs font-semibold text-foreground">{group.dayName}</span>
                                                    <span className="text-xs text-muted-foreground ml-1">{group.monthShort}</span>
                                                </div>
                                            </div>
                                            <button
                                                type="button"
                                                onClick={() => handleCellDateClick(group.iso, null)}
                                                className="text-[11px] font-mono text-muted-foreground hover:text-foreground cursor-pointer rounded px-1.5 py-0.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                            >
                                                {group.iso}
                                            </button>
                                        </div>

                                        <div className="divide-y divide-border/50">
                                            {group.events.map((ev) => (
                                                <button
                                                    key={`ag-${ev.id}-${group.iso}`}
                                                    type="button"
                                                    onClick={() => handleEventTrigger(ev, group.iso)}
                                                    className="w-full flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-3.5 py-2.5 text-left hover:bg-muted/40 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-ring"
                                                >
                                                    <div className="flex items-start sm:items-center gap-2.5 min-w-0">
                                                        <span className={cn('size-2.5 rounded-full shrink-0 mt-1 sm:mt-0', ev.style.dot)} aria-hidden="true" />
                                                        <div className="min-w-0 flex-1">
                                                            <p className="text-sm font-medium text-foreground truncate">{ev.title}</p>
                                                            {ev.location ? (
                                                                <p className="text-xs text-muted-foreground truncate mt-0.5">{ev.location}</p>
                                                            ) : null}
                                                        </div>
                                                    </div>

                                                    <div className="flex items-center gap-2 shrink-0 pl-5 sm:pl-0">
                                                        {ev.categoryLabel ? (
                                                            <span className={cn('inline-flex items-center rounded-md px-2 py-0.5 text-[11px] font-medium', ev.style.badge)}>
                                                                {ev.categoryLabel}
                                                            </span>
                                                        ) : null}
                                                        <span className="text-xs font-mono text-muted-foreground tabular-nums">{ev.timeLabel}</span>
                                                    </div>
                                                </button>
                                            ))}
                                        </div>
                                    </div>
                                ))}
                            </div>
                        )}
                    </div>
                ) : null}
            </div>

            {/* Built-in Event Detail / Day Overflow Modal */}
            {detailModal ? (
                <Modal
                    id={`${calendarId}-modal`}
                    open={modalOpen}
                    onOpenChange={(open) => {
                        setModalOpen(open);
                        if (!open) {
                            setActiveEvent(null);
                            setOverflowDay(null);
                        }
                    }}
                    size="md"
                    showClose
                    className="vibe-calendar-dialog"
                >
                    {activeEvent ? (
                        <>
                            <ModalHeader>
                                <div className="flex items-center gap-2 flex-wrap mb-1 pr-6">
                                    <span className={cn('size-2.5 rounded-full shrink-0', activeEvent.style.dot)} aria-hidden="true" />
                                    {activeEvent.categoryLabel ? (
                                        <span className={cn('inline-flex items-center rounded-md px-2 py-0.5 text-[11px] font-medium', activeEvent.style.badge)}>
                                            {activeEvent.categoryLabel}
                                        </span>
                                    ) : null}
                                </div>
                                <ModalTitle>{activeEvent.title}</ModalTitle>
                            </ModalHeader>

                            <ModalContent className="space-y-3 py-4">
                                <div className="flex items-start gap-2.5">
                                    <svg className="size-4 text-muted-foreground shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.75} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="10" />
                                        <polyline points="12 6 12 12 16 14" />
                                    </svg>
                                    <div>
                                        <p className="text-[11px] uppercase tracking-wider text-muted-foreground">{i18n.when}</p>
                                        <p className="font-medium tabular-nums">
                                            {activeEvent.startIso}
                                            {activeEvent.timeLabel ? ` · ${activeEvent.timeLabel}` : ''}
                                        </p>
                                    </div>
                                </div>

                                {activeEvent.location ? (
                                    <div className="flex items-start gap-2.5">
                                        <svg className="size-4 text-muted-foreground shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.75} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                            <circle cx="12" cy="10" r="3" />
                                        </svg>
                                        <div>
                                            <p className="text-[11px] uppercase tracking-wider text-muted-foreground">{i18n.location}</p>
                                            <p className="font-medium wrap-break-word">{activeEvent.location}</p>
                                        </div>
                                    </div>
                                ) : null}

                                {activeEvent.description ? (
                                    <div className="pt-2 border-t border-border/60">
                                        <p className="text-[11px] uppercase tracking-wider text-muted-foreground mb-1">{i18n.description}</p>
                                        <p className="text-sm text-muted-foreground leading-relaxed whitespace-pre-line">{activeEvent.description}</p>
                                    </div>
                                ) : null}
                            </ModalContent>

                            <ModalFooter>
                                {isSafeHref(activeEvent.url) ? (
                                    <Button
                                        href={activeEvent.url}
                                        variant="primary"
                                        size="sm"
                                        renderAnchor={(anchorProps) => (
                                            <a {...anchorProps} target="_blank" rel="noopener noreferrer" />
                                        )}
                                    >
                                        {i18n.openLink}
                                    </Button>
                                ) : null}
                                <Button type="button" variant="secondary" size="sm" onClick={() => setModalOpen(false)}>
                                    {i18n.close}
                                </Button>
                            </ModalFooter>
                        </>
                    ) : overflowDay ? (
                        <>
                            <ModalHeader>
                                <ModalTitle>{i18n.eventsOnDay.replace(':date', overflowDay.iso)}</ModalTitle>
                            </ModalHeader>
                            <ModalContent className="space-y-2 py-4 max-h-80">
                                {overflowDay.events.map((ev) => (
                                    <button
                                        key={`ov-${ev.id}`}
                                        type="button"
                                        onClick={() => handleEventTrigger(ev, overflowDay.iso)}
                                        className={cn(
                                            'w-full flex items-center justify-between gap-2.5 rounded-lg border px-3 py-2 text-left text-xs transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                                            ev.style.chip,
                                        )}
                                    >
                                        <span className="flex items-center gap-2 min-w-0">
                                            <span className={cn('size-2 rounded-full shrink-0', ev.style.dot)} aria-hidden="true" />
                                            <span className="font-medium truncate">{ev.title}</span>
                                        </span>
                                        <span className="font-mono text-[11px] opacity-80 shrink-0 tabular-nums">{ev.timeLabel}</span>
                                    </button>
                                ))}
                            </ModalContent>
                            <ModalFooter>
                                <Button type="button" variant="secondary" size="sm" onClick={() => setModalOpen(false)}>
                                    {i18n.close}
                                </Button>
                            </ModalFooter>
                        </>
                    ) : null}
                </Modal>
            ) : null}
        </div>
    );
}
