import * as React from 'react';
import { createPortal } from 'react-dom';
import { cn } from '../lib/cn';
import {
    CALENDAR_I18N,
    type CalendarCategory,
    type CalendarColor,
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
    formatMinutes,
    getDayOfWeek,
    getPeriodBounds,
    normalizeCalendarEvents,
    parsePlainDateTime,
    toIsoDate,
    todayIso,
} from '../lib/calendar-engine';
import { Badge } from './Badge';
import { Button, ButtonGroup } from './Button';
import { Checkbox } from './Checkbox';
import { DateTime } from './DateTime';
import { DropdownItem, DropdownSeparator } from './Dropdown';
import { Empty } from './Empty';
import { Input } from './Input';
import { Modal, ModalContent, ModalFooter, ModalHeader, ModalTitle } from './Modal';
import { Select } from './Select';
import { Textarea } from './Textarea';

export type {
    CalendarAgendaGroup,
    CalendarCategory,
    CalendarColor,
    CalendarDayInfo,
    CalendarEvent,
    CalendarMonthCell,
    CalendarMonthOverflow,
    CalendarMonthSegment,
    CalendarMonthWeek,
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

export interface CalendarProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'onChange' | 'contextMenu'> {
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
    contextMenu?: boolean;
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
    onEventsChange?: (events: CalendarEvent[]) => void;
    onEventCreate?: (event: CalendarEvent) => void;
    onEventUpdate?: (event: CalendarEvent) => void;
    onEventDelete?: (event: CalendarEvent | NormalizedCalendarEvent) => void;
}

const DEFAULT_EVENTS: CalendarEvent[] = [];
const DEFAULT_CATEGORIES: CalendarCategory[] = [];
const DEFAULT_VIEWS: CalendarView[] = ['month', 'week', 'day', 'agenda'];

const CALENDAR_FORM_COLORS: ReadonlyArray<{ key: CalendarColor; dot: string }> = [
    { key: 'primary', dot: 'bg-primary' },
    { key: 'info', dot: 'bg-info' },
    { key: 'success', dot: 'bg-success' },
    { key: 'warning', dot: 'bg-warning' },
    { key: 'destructive', dot: 'bg-destructive' },
    { key: 'violet', dot: 'bg-violet-500' },
    { key: 'secondary', dot: 'bg-muted-foreground' },
];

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

export const Calendar = React.forwardRef<HTMLDivElement, CalendarProps>(function Calendar(
    {
        id,
        events = DEFAULT_EVENTS,
        categories = DEFAULT_CATEGORIES,
        view: controlledView,
        defaultView = 'month',
        views = DEFAULT_VIEWS,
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
        contextMenu = true,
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
        onEventsChange,
        onEventCreate,
        onEventUpdate,
        onEventDelete,
        className,
        ...props
    },
    ref,
) {
    const reactId = React.useId();
    const calendarId = id ?? `vibe-calendar-${reactId}`;
    const resolvedLocale = resolveCalendarLocale(locale);
    const i18n = CALENDAR_I18N[resolvedLocale];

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

    const [localEvents, setLocalEvents] = React.useState<CalendarEvent[]>(events);
    React.useEffect(() => {
        setLocalEvents(events);
    }, [events]);

    const [modalOpen, setModalOpen] = React.useState(false);
    const [activeEvent, setActiveEvent] = React.useState<NormalizedCalendarEvent | null>(null);
    const [overflowDay, setOverflowDay] = React.useState<{ iso: string; events: NormalizedCalendarEvent[] } | null>(null);
    const [formMode, setFormMode] = React.useState<'create' | 'edit' | null>(null);
    const [formError, setFormError] = React.useState('');
    const [eventForm, setEventForm] = React.useState<{
        id: string | number | null;
        title: string;
        allDay: boolean;
        startDate: string;
        endDate: string;
        startTime: string;
        endTime: string;
        category: string;
        color: CalendarColor;
        location: string;
        description: string;
    }>({
        id: null,
        title: '',
        allDay: true,
        startDate: currentDate,
        endDate: currentDate,
        startTime: '09:00',
        endTime: '10:00',
        category: '',
        color: 'primary',
        location: '',
        description: '',
    });

    const [ctxMenu, setCtxMenu] = React.useState<{
        open: boolean;
        x: number;
        y: number;
        targetDate: string;
        targetTime: string | null;
        targetEvent: NormalizedCalendarEvent | null;
        dayEvents: NormalizedCalendarEvent[];
    }>({
        open: false,
        x: 0,
        y: 0,
        targetDate: '',
        targetTime: null,
        targetEvent: null,
        dayEvents: [],
    });

    const dayButtonRefs = React.useRef<Record<string, HTMLButtonElement | null>>({});
    const contextMenuRef = React.useRef<HTMLDivElement | null>(null);
    const ctxLastOpenerRef = React.useRef<HTMLElement | null>(null);
    const titleInputRef = React.useRef<HTMLInputElement | null>(null);

    const normalizedEvents = React.useMemo(
        () => normalizeCalendarEvents(localEvents, categories, i18n.allDay),
        [localEvents, categories, i18n.allDay],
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
            ).map((cell) => ({
                ...cell,
                isFocused: cell.iso === focusedDate,
                moreLabel: i18n.moreEvents.replace(':count', String(cell.overflowCount)),
            })),
        [currentDate, normalizedFirstDow, filteredEvents, today, boundedMaxEvents, showOutsideDays, focusedDate, i18n.moreEvents],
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
        setFormMode(null);
        setFormError('');
        setActiveEvent(ev);
        setModalOpen(true);
    };

    const closeContextMenu = React.useCallback((restoreFocus = false) => {
        setCtxMenu((prev) => (prev.open ? { ...prev, open: false } : prev));
        if (restoreFocus && ctxLastOpenerRef.current) {
            ctxLastOpenerRef.current.focus();
            ctxLastOpenerRef.current = null;
        }
    }, []);

    const openContextMenu = React.useCallback(
        (
            e: React.MouseEvent | React.KeyboardEvent,
            payload: {
                date: string;
                time?: string | null;
                event?: NormalizedCalendarEvent | null;
                dayEvents?: NormalizedCalendarEvent[];
            },
        ) => {
            if (!contextMenu) return;

            let x = 0;
            let y = 0;
            if ('clientX' in e && (e.clientX !== 0 || e.clientY !== 0)) {
                x = e.clientX;
                y = e.clientY;
                ctxLastOpenerRef.current = null;
            } else {
                const targetEl = e.currentTarget as HTMLElement | null;
                ctxLastOpenerRef.current = targetEl;
                const rect = targetEl?.getBoundingClientRect();
                x = rect ? rect.left + Math.min(rect.width, 24) : 16;
                y = rect ? rect.bottom + 4 : 16;
            }

            setCtxMenu({
                open: true,
                x,
                y,
                targetDate: payload.date || currentDate,
                targetTime: payload.time ?? null,
                targetEvent: payload.event ?? null,
                dayEvents: payload.dayEvents ?? [],
            });
        },
        [contextMenu, currentDate],
    );

    React.useLayoutEffect(() => {
        if (!ctxMenu.open || !contextMenuRef.current) return;
        const menuEl = contextMenuRef.current;
        const rect = menuEl.getBoundingClientRect();
        const pad = 8;
        let nextX = ctxMenu.x;
        let nextY = ctxMenu.y;
        if (nextX + rect.width > window.innerWidth - pad) {
            nextX = Math.max(pad, window.innerWidth - rect.width - pad);
        }
        if (nextY + rect.height > window.innerHeight - pad) {
            nextY = Math.max(pad, window.innerHeight - rect.height - pad);
        }
        nextX = Math.max(pad, nextX);
        nextY = Math.max(pad, nextY);
        if (nextX !== ctxMenu.x || nextY !== ctxMenu.y) {
            setCtxMenu((prev) => ({ ...prev, x: nextX, y: nextY }));
        }
    }, [ctxMenu.open, ctxMenu.x, ctxMenu.y]);

    React.useEffect(() => {
        if (!ctxMenu.open) return;
        const raf = requestAnimationFrame(() => {
            const firstItem = contextMenuRef.current?.querySelector<HTMLElement>('[role="menuitem"]:not([disabled])');
            firstItem?.focus();
        });
        const handlePointerDown = (ev: PointerEvent) => {
            if (contextMenuRef.current && ev.target instanceof Node && contextMenuRef.current.contains(ev.target)) {
                return;
            }
            closeContextMenu(false);
        };
        const handleEscape = (ev: KeyboardEvent) => {
            if (ev.key === 'Escape') {
                ev.preventDefault();
                closeContextMenu(true);
            }
        };
        const handleViewportChange = () => closeContextMenu(false);

        document.addEventListener('pointerdown', handlePointerDown);
        document.addEventListener('keydown', handleEscape);
        window.addEventListener('resize', handleViewportChange);
        window.addEventListener('scroll', handleViewportChange, true);
        return () => {
            cancelAnimationFrame(raf);
            document.removeEventListener('pointerdown', handlePointerDown);
            document.removeEventListener('keydown', handleEscape);
            window.removeEventListener('resize', handleViewportChange);
            window.removeEventListener('scroll', handleViewportChange, true);
        };
    }, [ctxMenu.open, closeContextMenu]);

    const handleMenuKeyDown = (e: React.KeyboardEvent<HTMLDivElement>) => {
        if (e.key === 'Escape') {
            e.preventDefault();
            e.stopPropagation();
            closeContextMenu(true);
            return;
        }
        const keys = ['ArrowDown', 'ArrowUp', 'Home', 'End'];
        if (!keys.includes(e.key)) return;
        if (typeof HTMLElement !== 'undefined' && 'focusgroup' in HTMLElement.prototype) return;

        const items = Array.from(e.currentTarget.querySelectorAll<HTMLElement>('[role="menuitem"]:not([disabled])'));
        if (!items.length) return;
        e.preventDefault();
        const curIdx = items.indexOf(document.activeElement as HTMLElement);
        let nextIdx = 0;
        if (e.key === 'ArrowDown') nextIdx = curIdx >= 0 ? (curIdx + 1) % items.length : 0;
        else if (e.key === 'ArrowUp') nextIdx = curIdx >= 0 ? (curIdx - 1 + items.length) % items.length : items.length - 1;
        else if (e.key === 'Home') nextIdx = 0;
        else if (e.key === 'End') nextIdx = items.length - 1;
        items[nextIdx]?.focus();
    };

    const openCreateEventModal = (dateIso: string, time: string | null = null) => {
        closeContextMenu(false);
        const hasTime = Boolean(time && /^\d{2}:\d{2}/.test(time));
        const startTime = hasTime ? (time as string).slice(0, 5) : '09:00';
        const parts = startTime.split(':');
        const endMinutes = Math.min(23 * 60 + 59, Number(parts[0] || 9) * 60 + Number(parts[1] || 0) + 60);
        const endTime = formatMinutes(endMinutes);

        setActiveEvent(null);
        setOverflowDay(null);
        setFormError('');
        setFormMode('create');
        setEventForm({
            id: null,
            title: '',
            allDay: false,
            startDate: dateIso || currentDate,
            endDate: dateIso || currentDate,
            startTime,
            endTime,
            category: categories[0]?.key ?? '',
            color: categories[0]?.color ?? 'primary',
            location: '',
            description: '',
        });
        setModalOpen(true);
    };

    const openEditEventModal = (ev: NormalizedCalendarEvent) => {
        closeContextMenu(false);
        setActiveEvent(null);
        setOverflowDay(null);
        setFormError('');
        setFormMode('edit');
        setEventForm({
            id: ev.id,
            title: ev.title,
            allDay: Boolean(ev.allDay),
            startDate: ev.startIso || currentDate,
            endDate: ev.endIso || ev.startIso || currentDate,
            startTime: ev.allDay ? '09:00' : formatMinutes(ev.startMin),
            endTime: ev.allDay ? '10:00' : formatMinutes(ev.endMin),
            category: ev.category ?? '',
            color: ev.resolvedColor ?? 'primary',
            location: ev.location ?? '',
            description: ev.description ?? '',
        });
        setModalOpen(true);
    };

    React.useEffect(() => {
        if (!modalOpen || !formMode) return;
        const timer = setTimeout(() => {
            titleInputRef.current?.focus();
        }, 20);
        return () => clearTimeout(timer);
    }, [modalOpen, formMode]);

    const handleSubmitEventForm = (e: React.FormEvent) => {
        e.preventDefault();
        const title = eventForm.title.trim();
        if (!title) {
            setFormError(i18n.formTitleRequired);
            titleInputRef.current?.focus();
            return;
        }

        const startDate = eventForm.startDate || currentDate;
        const endDate = eventForm.endDate && eventForm.endDate >= startDate ? eventForm.endDate : startDate;
        const allDay = Boolean(eventForm.allDay);
        const startStr = allDay ? startDate : `${startDate} ${eventForm.startTime || '09:00'}`;
        const endStr = allDay ? (endDate > startDate ? endDate : '') : `${endDate} ${eventForm.endTime || '10:00'}`;
        const catObj = eventForm.category ? categories.find((c) => c.key === eventForm.category) : undefined;
        const resolvedColor: CalendarColor = catObj?.color ?? eventForm.color ?? 'primary';

        if (formMode === 'edit' && eventForm.id !== null) {
            let updatedEvent: CalendarEvent | null = null;
            const nextEvents = localEvents.map((item) => {
                if (String(item.id) !== String(eventForm.id)) return item;
                updatedEvent = {
                    ...item,
                    id: item.id,
                    title,
                    start: startStr,
                    end: endStr || undefined,
                    allDay,
                    category: eventForm.category || undefined,
                    color: eventForm.category ? undefined : resolvedColor,
                    location: eventForm.location.trim(),
                    description: eventForm.description.trim(),
                };
                return updatedEvent;
            });
            setLocalEvents(nextEvents);
            if (updatedEvent) {
                onEventUpdate?.(updatedEvent);
            }
            onEventsChange?.(nextEvents);
        } else {
            const newId = `evt-${Date.now()}-${Math.random().toString(36).slice(2, 6)}`;
            const newEvent: CalendarEvent = {
                id: newId,
                title,
                start: startStr,
                end: endStr || undefined,
                allDay,
                category: eventForm.category || undefined,
                color: eventForm.category ? undefined : resolvedColor,
                location: eventForm.location.trim(),
                description: eventForm.description.trim(),
            };
            const nextEvents = [...localEvents, newEvent];
            setLocalEvents(nextEvents);
            onEventCreate?.(newEvent);
            onEventsChange?.(nextEvents);
        }

        setModalOpen(false);
        setFormMode(null);
        setFormError('');
    };

    const handleDeleteCalendarEvent = (ev: { id: string | number } | CalendarEvent | NormalizedCalendarEvent) => {
        closeContextMenu(false);
        const targetId = String(ev.id);
        const existing =
            localEvents.find((item) => String(item.id) === targetId) ??
            normalizedEvents.find((item) => String(item.id) === targetId) ??
            ('title' in ev ? ev : null);
        const nextEvents = localEvents.filter((item) => String(item.id) !== targetId);
        setLocalEvents(nextEvents);
        if (existing) {
            onEventDelete?.(existing);
        }
        onEventsChange?.(nextEvents);
        setActiveEvent(null);
        setOverflowDay(null);
        setFormMode(null);
        setModalOpen(false);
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

    const handleViewToolbarKeyDown = (e: React.KeyboardEvent<HTMLDivElement>) => {
        if (typeof HTMLElement !== 'undefined' && 'focusGroup' in HTMLElement.prototype) return;
        if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(e.key)) return;
        const buttons = Array.from(e.currentTarget.querySelectorAll<HTMLButtonElement>('button:not([disabled])'));
        if (buttons.length === 0) return;
        const idx = buttons.indexOf(document.activeElement as HTMLButtonElement);
        if (idx === -1) return;
        let nextIdx = idx;
        if (e.key === 'ArrowRight') nextIdx = (idx + 1) % buttons.length;
        else if (e.key === 'ArrowLeft') nextIdx = (idx - 1 + buttons.length) % buttons.length;
        else if (e.key === 'Home') nextIdx = 0;
        else if (e.key === 'End') nextIdx = buttons.length - 1;
        e.preventDefault();
        buttons[nextIdx]?.focus();
    };

    const variantClasses =
        variant === 'bordered'
            ? 'bg-background border border-border overflow-hidden'
            : variant === 'minimal'
              ? 'vibe-calendar-minimal bg-transparent border-0'
              : 'bg-card text-card-foreground border border-border shadow-2xs overflow-hidden';

    const renderModalCloseButton = () => (
        <Button
            type="button"
            variant="ghost"
            size="icon-sm"
            className="text-muted-foreground hover:text-foreground rounded-lg shrink-0"
            onClick={() => setModalOpen(false)}
            aria-label={resolvedLocale === 'id' ? 'Tutup modal' : 'Close modal'}
        >
            <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.8} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <path d="M18 6 6 18" />
                <path d="m6 6 12 12" />
            </svg>
        </Button>
    );

    return (
        <div
            ref={ref}
            id={calendarId}
            aria-label={i18n.label}
            className={cn('vibe-calendar w-full', variantClasses, className)}
            {...props}
        >
            {/* Header & Toolbar */}
            <div className="vibe-calendar-header flex flex-col gap-3 p-3.5 sm:p-4 border-b border-border/80">
                <div className="flex flex-wrap items-center justify-between gap-2.5">
                    <div className="flex flex-wrap items-center gap-2.5 min-w-0">
                        <ButtonGroup attached variant="attached" aria-label={i18n.navigationLabel}>
                            <Button
                                type="button"
                                variant="surface"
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
                                <Button type="button" variant="surface" size="sm" onClick={handleGoToday}>
                                    {i18n.today}
                                </Button>
                            ) : null}

                            <Button
                                type="button"
                                variant="surface"
                                size="icon-sm"
                                onClick={() => handleNavigatePeriod(1)}
                                aria-label={i18n.next}
                                title={i18n.next}
                            >
                                <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.8} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </Button>
                        </ButtonGroup>

                        <h2
                            aria-live="polite"
                            aria-atomic="true"
                            className="text-sm sm:text-base font-semibold tracking-tight text-foreground truncate"
                        >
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
                            <div
                                role="toolbar"
                                aria-label={i18n.viewSwitcherLabel}
                                aria-controls={calendarId}
                                onKeyDown={handleViewToolbarKeyDown}
                                {...({ focusgroup: 'toolbar wrap' } as Record<string, string>)}
                            >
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
                    <div
                        className="vibe-calendar-filters items-center gap-1.5"
                        role="group"
                        aria-label={i18n.categoriesLabel}
                    >
                        <button
                            type="button"
                            className={cn(
                                'inline-flex items-center justify-center h-7 px-2.5 rounded-full border text-xs transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring select-none',
                                activeCategories.length === 0
                                    ? 'bg-primary text-primary-foreground border-primary font-semibold shadow-2xs'
                                    : 'bg-transparent text-muted-foreground border-border/70 hover:bg-muted/50 hover:text-foreground',
                            )}
                            aria-pressed={activeCategories.length === 0}
                            onClick={() => handleToggleCategory('__all__')}
                        >
                            {i18n.allCategories}
                        </button>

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
                                <button
                                    key={cat.key}
                                    type="button"
                                    className={cn(
                                        'inline-flex items-center justify-center gap-1.5 h-7 px-2.5 rounded-full border text-xs transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring select-none',
                                        active
                                            ? 'bg-secondary text-foreground border-foreground/25 font-medium shadow-2xs'
                                            : 'bg-transparent text-muted-foreground border-border/70 hover:bg-muted/50 hover:text-foreground opacity-80 hover:opacity-100',
                                    )}
                                    aria-pressed={active}
                                    onClick={() => handleToggleCategory(cat.key)}
                                >
                                    <span className={cn('size-2 rounded-full shrink-0', dotClass)} aria-hidden="true" />
                                    <span>{cat.label}</span>
                                </button>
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
                        <div className="min-w-2xl">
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

                            <div>
                                {[0, 7, 14, 21, 28, 35].map((weekOffset) => (
                                    <div key={`week-${weekOffset}`} role="row" className="grid grid-cols-7 border-b border-border/60 last:border-b-0">
                                        {monthCells.slice(weekOffset, weekOffset + 7).map((cell) => (
                                            <div
                                                key={cell.iso}
                                                role="gridcell"
                                                onClick={(e) => {
                                                    if (e.target === e.currentTarget) {
                                                        handleCellDateClick(cell.iso, null);
                                                    }
                                                }}
                                                onContextMenu={
                                                    contextMenu
                                                        ? (e) => {
                                                              e.preventDefault();
                                                              openContextMenu(e, {
                                                                  date: cell.iso,
                                                                  dayEvents: cell.events,
                                                              });
                                                          }
                                                        : undefined
                                                }
                                                className={cn(
                                                    'vibe-calendar-cell relative min-h-24 sm:min-h-28 p-1.5 border-r border-border/60 last:border-r-0 transition-colors flex flex-col gap-1.5',
                                                    !cell.isCurrentMonth && 'bg-muted/20 text-muted-foreground',
                                                    cell.isToday
                                                        ? 'bg-primary/[0.04]'
                                                        : cell.isCurrentMonth && weekendTint && cell.isWeekend
                                                          ? 'bg-muted/10'
                                                          : undefined,
                                                    !cell.visible && 'opacity-30',
                                                )}
                                            >
                                                <div className="flex items-center justify-between gap-1">
                                                    <button
                                                        ref={(el) => {
                                                            dayButtonRefs.current[cell.iso] = el;
                                                        }}
                                                        type="button"
                                                        tabIndex={cell.isFocused ? 0 : -1}
                                                        aria-current={cell.isToday ? 'date' : undefined}
                                                        aria-label={`${cell.iso}${cell.events.length ? ` (${cell.events.length})` : ''}`}
                                                        onClick={() => handleCellDateClick(cell.iso, null)}
                                                        onKeyDown={(e) => {
                                                            if (
                                                                contextMenu &&
                                                                ((e.shiftKey && e.key === 'F10') || e.key === 'ContextMenu')
                                                            ) {
                                                                e.preventDefault();
                                                                openContextMenu(e, {
                                                                    date: cell.iso,
                                                                    dayEvents: cell.events,
                                                                });
                                                            } else {
                                                                handleGridKeyDown(e, cell.iso);
                                                            }
                                                        }}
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
                                                            onContextMenu={
                                                                contextMenu
                                                                    ? (e) => {
                                                                          e.preventDefault();
                                                                          e.stopPropagation();
                                                                          openContextMenu(e, {
                                                                              date: cell.iso,
                                                                              event: ev,
                                                                              dayEvents: cell.events,
                                                                          });
                                                                      }
                                                                    : undefined
                                                            }
                                                            onKeyDown={
                                                                contextMenu
                                                                    ? (e) => {
                                                                          if ((e.shiftKey && e.key === 'F10') || e.key === 'ContextMenu') {
                                                                              e.preventDefault();
                                                                              e.stopPropagation();
                                                                              openContextMenu(e, {
                                                                                  date: cell.iso,
                                                                                  event: ev,
                                                                                  dayEvents: cell.events,
                                                                              });
                                                                          }
                                                                      }
                                                                    : undefined
                                                            }
                                                            className={cn(
                                                                'vibe-calendar-event-chip w-full flex flex-col gap-0.5 rounded-md border border-l-[3px] px-2 py-1 text-left transition-colors cursor-pointer min-w-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                                                                ev.style.chip,
                                                            )}
                                                        >
                                                            {renderEvent ? (
                                                                renderEvent(ev, { view: 'month', date: cell.iso })
                                                            ) : ev.startTimeText ? (
                                                                <>
                                                                    <span className="inline-flex items-center gap-1 text-[10px] font-medium text-muted-foreground tabular-nums leading-none">
                                                                        <span
                                                                            className={cn('size-1.5 rounded-full shrink-0', ev.style.dot)}
                                                                            aria-hidden="true"
                                                                        />
                                                                        <span>{ev.startTimeText}</span>
                                                                    </span>
                                                                    <span className="text-[11px] font-medium text-foreground leading-snug line-clamp-2 break-words">
                                                                        {ev.title}
                                                                    </span>
                                                                </>
                                                            ) : (
                                                                <span className="flex items-start gap-1.5 min-w-0">
                                                                    <span
                                                                        className={cn('size-1.5 rounded-full shrink-0 mt-1', ev.style.dot)}
                                                                        aria-hidden="true"
                                                                    />
                                                                    <span className="text-[11px] font-medium text-foreground leading-snug line-clamp-2 break-words">
                                                                        {ev.title}
                                                                    </span>
                                                                </span>
                                                            )}
                                                        </button>
                                                    ))}

                                                    {cell.overflowCount > 0 ? (
                                                        <button
                                                            type="button"
                                                            onClick={(e) => {
                                                                e.stopPropagation();
                                                                setActiveEvent(null);
                                                                setFormMode(null);
                                                                setOverflowDay({ iso: cell.iso, events: cell.events });
                                                                setModalOpen(true);
                                                            }}
                                                            className="w-full text-left px-2 py-0.5 text-[11px] font-medium text-muted-foreground hover:text-foreground hover:bg-muted/60 rounded-md transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                                        >
                                                            {cell.moreLabel}
                                                        </button>
                                                    ) : null}
                                                </div>
                                            </div>
                                        ))}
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
                                    const dayAllEvents = filteredEvents.filter(
                                        (ev) => day.iso >= ev.startIso && day.iso <= ev.endIso,
                                    );
                                    const allDayEvents = dayAllEvents.filter((ev) => ev.allDay);
                                    return (
                                        <div
                                            key={`head-${day.iso}`}
                                            onContextMenu={
                                                contextMenu
                                                    ? (e) => {
                                                          e.preventDefault();
                                                          openContextMenu(e, { date: day.iso, dayEvents: dayAllEvents });
                                                      }
                                                    : undefined
                                            }
                                            className="border-r last:border-r-0 border-border/60 px-2 py-2 flex flex-col gap-1.5"
                                        >
                                            <button
                                                type="button"
                                                aria-current={day.isToday ? 'date' : undefined}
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
                                                        onContextMenu={
                                                            contextMenu
                                                                ? (e) => {
                                                                      e.preventDefault();
                                                                      e.stopPropagation();
                                                                      openContextMenu(e, {
                                                                          date: day.iso,
                                                                          event: ev,
                                                                          dayEvents: dayAllEvents,
                                                                      });
                                                                  }
                                                                : undefined
                                                        }
                                                        className={cn(
                                                            'w-full flex items-center gap-1.5 rounded-md border border-l-[3px] px-1.5 py-0.5 text-left text-[11px] font-medium transition-colors cursor-pointer min-w-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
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
                                    const dayAllEvents = filteredEvents.filter(
                                        (ev) => day.iso >= ev.startIso && day.iso <= ev.endIso,
                                    );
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
                                                        onContextMenu={
                                                            contextMenu
                                                                ? (e) => {
                                                                      e.preventDefault();
                                                                      openContextMenu(e, {
                                                                          date: day.iso,
                                                                          time: label,
                                                                          dayEvents: dayAllEvents,
                                                                      });
                                                                  }
                                                                : undefined
                                                        }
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
                                                    onContextMenu={
                                                        contextMenu
                                                            ? (e) => {
                                                                  e.preventDefault();
                                                                  e.stopPropagation();
                                                                  openContextMenu(e, {
                                                                      date: day.iso,
                                                                      event: ev,
                                                                      dayEvents: dayAllEvents,
                                                                  });
                                                              }
                                                            : undefined
                                                    }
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
                            <div className="space-y-3">
                                {agendaGroups.map((group) => (
                                    <div key={`agenda-${group.iso}`} className="rounded-xl border border-border/80 bg-background/60 overflow-hidden">
                                        <div
                                            onContextMenu={
                                                contextMenu
                                                    ? (e) => {
                                                          e.preventDefault();
                                                          openContextMenu(e, { date: group.iso, dayEvents: group.events });
                                                      }
                                                    : undefined
                                            }
                                            className={cn(
                                                'flex items-center justify-between gap-2 px-4 py-2 border-b border-border/60',
                                                group.isToday ? 'bg-primary/[0.06]' : 'bg-muted/35',
                                            )}
                                        >
                                            <div className="flex items-center gap-2.5">
                                                <span
                                                    className={cn(
                                                        'inline-flex items-center justify-center size-7 rounded-full text-xs font-bold tabular-nums',
                                                        group.isToday ? 'bg-primary text-primary-foreground' : 'bg-muted text-foreground',
                                                    )}
                                                >
                                                    {group.dayNumber}
                                                </span>
                                                <div className="flex items-baseline gap-1.5 leading-tight">
                                                    <span className="text-xs font-semibold text-foreground">{group.dayName}</span>
                                                    <span className="text-xs text-muted-foreground">{group.monthShort}</span>
                                                </div>
                                            </div>
                                            <button
                                                type="button"
                                                onClick={() => handleCellDateClick(group.iso, null)}
                                                className="text-xs font-medium text-muted-foreground hover:text-foreground tabular-nums cursor-pointer rounded-md px-1.5 py-0.5 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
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
                                                    onContextMenu={
                                                        contextMenu
                                                            ? (e) => {
                                                                  e.preventDefault();
                                                                  e.stopPropagation();
                                                                  openContextMenu(e, {
                                                                      date: group.iso,
                                                                      event: ev,
                                                                      dayEvents: group.events,
                                                                  });
                                                              }
                                                            : undefined
                                                    }
                                                    className="w-full flex flex-col sm:flex-row sm:items-center justify-between gap-2 sm:gap-4 px-4 py-2.5 text-left hover:bg-muted/40 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-ring"
                                                >
                                                    <div className="flex items-start sm:items-center gap-3 min-w-0 flex-1">
                                                        <span className={cn('size-2 rounded-full shrink-0 mt-1.5 sm:mt-0', ev.style.dot)} aria-hidden="true" />
                                                        <div className="min-w-0 flex-1">
                                                            <div className="flex items-center gap-2 flex-wrap min-w-0">
                                                                <p className="text-sm font-medium text-foreground truncate">{ev.title}</p>
                                                                {ev.categoryLabel ? (
                                                                    <Badge variant="secondary" size="xs" className={cn('font-medium shrink-0', ev.style.badge)}>
                                                                        {ev.categoryLabel}
                                                                    </Badge>
                                                                ) : null}
                                                            </div>
                                                            {ev.location ? (
                                                                <p className="text-xs text-muted-foreground truncate mt-0.5">{ev.location}</p>
                                                            ) : null}
                                                        </div>
                                                    </div>

                                                    <div className="flex items-center shrink-0 pl-5 sm:pl-0 sm:justify-end">
                                                        <span className="text-xs font-medium text-muted-foreground tabular-nums whitespace-nowrap">{ev.timeLabel}</span>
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

            {/* Built-in Event Detail / Day Overflow / Form Modal */}
            {detailModal || (contextMenu && formMode !== null) || overflowDay !== null ? (
                <Modal
                    id={`${calendarId}-modal`}
                    open={modalOpen}
                    onOpenChange={(open) => {
                        setModalOpen(open);
                        if (!open) {
                            setActiveEvent(null);
                            setOverflowDay(null);
                            setFormMode(null);
                            setFormError('');
                        }
                    }}
                    size="md"
                    showClose={false}
                    className={cn(detailModal ? 'vibe-calendar-dialog' : 'vibe-calendar-form-dialog', 'overflow-hidden')}
                >
                    {activeEvent ? (
                        <>
                            <ModalHeader className="flex-row items-start justify-between gap-3 px-5 py-4 space-y-0">
                                <div className="min-w-0 flex-1 space-y-1.5">
                                    {activeEvent.categoryLabel ? (
                                        <div>
                                            <Badge variant="secondary" size="sm" className={cn('gap-1.5 font-medium', activeEvent.style.badge)}>
                                                <span className={cn('size-1.5 rounded-full shrink-0', activeEvent.style.dot)} aria-hidden="true" />
                                                <span>{activeEvent.categoryLabel}</span>
                                            </Badge>
                                        </div>
                                    ) : null}
                                    <ModalTitle className="flex items-center gap-2 text-base font-semibold tracking-tight leading-snug wrap-break-word pr-0">
                                        {!activeEvent.categoryLabel ? (
                                            <span className={cn('size-2.5 rounded-full shrink-0', activeEvent.style.dot)} aria-hidden="true" />
                                        ) : null}
                                        <span>{activeEvent.title}</span>
                                    </ModalTitle>
                                </div>
                                {renderModalCloseButton()}
                            </ModalHeader>

                            <ModalContent className="px-5 py-4 space-y-4">
                                <div className="rounded-xl border border-border/70 bg-muted/25 divide-y divide-border/60">
                                    <div className="flex items-center gap-3 px-3.5 py-2.5">
                                        <span className="size-8 rounded-lg bg-background border border-border/60 flex items-center justify-center shrink-0 text-muted-foreground">
                                            <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.75} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                                <circle cx="12" cy="12" r="10" />
                                                <polyline points="12 6 12 12 16 14" />
                                            </svg>
                                        </span>
                                        <div className="min-w-0">
                                            <p className="text-[10px] font-semibold uppercase tracking-wider text-muted-foreground">{i18n.when}</p>
                                            <p className="text-sm font-medium text-foreground tabular-nums mt-0.5">
                                                {activeEvent.endIso && activeEvent.endIso > activeEvent.startIso
                                                    ? activeEvent.timeLabel
                                                    : `${activeEvent.startIso}${activeEvent.timeLabel ? ` · ${activeEvent.timeLabel}` : ''}`}
                                            </p>
                                        </div>
                                    </div>

                                    {activeEvent.location ? (
                                        <div className="flex items-center gap-3 px-3.5 py-2.5">
                                            <span className="size-8 rounded-lg bg-background border border-border/60 flex items-center justify-center shrink-0 text-muted-foreground">
                                                <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.75} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                                    <circle cx="12" cy="10" r="3" />
                                                </svg>
                                            </span>
                                            <div className="min-w-0">
                                                <p className="text-[10px] font-semibold uppercase tracking-wider text-muted-foreground">{i18n.location}</p>
                                                <p className="text-sm font-medium text-foreground wrap-break-word mt-0.5">{activeEvent.location}</p>
                                            </div>
                                        </div>
                                    ) : null}
                                </div>

                                {activeEvent.description ? (
                                    <div className="space-y-1.5 px-0.5">
                                        <p className="text-[10px] font-semibold uppercase tracking-wider text-muted-foreground">{i18n.description}</p>
                                        <p className="text-sm text-muted-foreground leading-relaxed whitespace-pre-line">{activeEvent.description}</p>
                                    </div>
                                ) : null}
                            </ModalContent>

                            <ModalFooter className="justify-between gap-2 px-5 py-3.5 bg-muted/25">
                                <div className="flex items-center gap-1.5">
                                    {contextMenu ? (
                                        <>
                                            <Button
                                                type="button"
                                                variant="secondary"
                                                size="sm"
                                                onClick={() => openEditEventModal(activeEvent)}
                                            >
                                                <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.75} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                                    <path d="M12 20h9" />
                                                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z" />
                                                </svg>
                                                <span>{i18n.editLabel}</span>
                                            </Button>
                                            <Button
                                                type="button"
                                                variant="ghost"
                                                size="sm"
                                                className="text-destructive hover:bg-destructive/10 hover:text-destructive"
                                                onClick={() => handleDeleteCalendarEvent(activeEvent)}
                                            >
                                                <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.75} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                                    <path d="M3 6h18" />
                                                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                                </svg>
                                                <span>{i18n.deleteLabel}</span>
                                            </Button>
                                        </>
                                    ) : null}
                                </div>

                                <div className="flex items-center gap-2">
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
                                </div>
                            </ModalFooter>
                        </>
                    ) : overflowDay ? (
                        <>
                            <ModalHeader className="flex-row items-center justify-between gap-3 px-5 py-4 space-y-0">
                                <ModalTitle className="text-base font-semibold tracking-tight leading-snug pr-0">
                                    {i18n.eventsOnDay.replace(':date', overflowDay.iso)}
                                </ModalTitle>
                                {renderModalCloseButton()}
                            </ModalHeader>
                            <ModalContent className="px-5 py-4 space-y-2 max-h-80 text-sm">
                                {overflowDay.events.map((ev) => (
                                    <button
                                        key={`ov-${ev.id}`}
                                        type="button"
                                        onClick={() => handleEventTrigger(ev, overflowDay.iso)}
                                        onContextMenu={
                                            contextMenu
                                                ? (e) => {
                                                      e.preventDefault();
                                                      e.stopPropagation();
                                                      openContextMenu(e, {
                                                          date: overflowDay.iso,
                                                          event: ev,
                                                          dayEvents: overflowDay.events,
                                                      });
                                                  }
                                                : undefined
                                        }
                                        className={cn(
                                            'w-full flex items-center justify-between gap-2.5 rounded-lg border border-l-[3px] px-3 py-2 text-left text-xs transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                                            ev.style.chip,
                                        )}
                                    >
                                        <span className="flex items-center gap-2 min-w-0">
                                            <span className={cn('size-2 rounded-full shrink-0', ev.style.dot)} aria-hidden="true" />
                                            <span className="font-medium truncate">{ev.title}</span>
                                        </span>
                                        <span className="text-[11px] font-medium opacity-80 shrink-0 tabular-nums">{ev.timeLabel}</span>
                                    </button>
                                ))}
                            </ModalContent>
                            <ModalFooter className="justify-between gap-2 px-5 py-3.5 bg-muted/25">
                                <div>
                                    {contextMenu ? (
                                        <Button
                                            type="button"
                                            variant="secondary"
                                            size="sm"
                                            onClick={() => openCreateEventModal(overflowDay.iso)}
                                        >
                                            {i18n.addEvent}
                                        </Button>
                                    ) : null}
                                </div>
                                <Button type="button" variant="secondary" size="sm" onClick={() => setModalOpen(false)}>
                                    {i18n.close}
                                </Button>
                            </ModalFooter>
                        </>
                    ) : formMode ? (
                        <form key={`${formMode}-${eventForm.id ?? 'new'}`} onSubmit={handleSubmitEventForm} className="flex flex-col">
                            <ModalHeader className="flex-row items-center justify-between gap-3 px-5 py-4 space-y-0">
                                <ModalTitle className="text-base font-semibold tracking-tight leading-snug pr-0">
                                    {formMode === 'edit' ? i18n.editEvent : i18n.addEvent}
                                </ModalTitle>
                                {renderModalCloseButton()}
                            </ModalHeader>

                            <ModalContent className="px-5 py-4 space-y-3.5 text-sm">
                                <Input
                                    id={`${calendarId}-evt-title`}
                                    ref={titleInputRef}
                                    type="text"
                                    label={i18n.formTitle}
                                    required
                                    value={eventForm.title}
                                    onChange={(e) => {
                                        const val = e.target.value;
                                        setEventForm((prev) => ({ ...prev, title: val }));
                                        if (formError) setFormError('');
                                    }}
                                    placeholder={i18n.formTitlePlaceholder}
                                    error={formError || undefined}
                                />

                                <Checkbox
                                    id={`${calendarId}-evt-allday`}
                                    label={i18n.formAllDay}
                                    checked={eventForm.allDay}
                                    onCheckedChange={(checked) => setEventForm((prev) => ({ ...prev, allDay: checked }))}
                                />

                                <div className="grid grid-cols-2 gap-3">
                                    <DateTime
                                        id={`${calendarId}-evt-start-date`}
                                        type="single"
                                        clearable={false}
                                        locale={resolvedLocale}
                                        firstDayOfWeek={normalizedFirstDow === 0 ? 0 : 1}
                                        label={i18n.formStartDate}
                                        value={eventForm.startDate}
                                        onValueChange={(v) => {
                                            const d = typeof v === 'string' ? v : (v[0] ?? '');
                                            setEventForm((prev) => ({
                                                ...prev,
                                                startDate: d,
                                                endDate: prev.endDate && prev.endDate < d ? d : prev.endDate,
                                            }));
                                        }}
                                    />
                                    <DateTime
                                        id={`${calendarId}-evt-end-date`}
                                        type="single"
                                        clearable={false}
                                        minDate={eventForm.startDate || undefined}
                                        locale={resolvedLocale}
                                        firstDayOfWeek={normalizedFirstDow === 0 ? 0 : 1}
                                        label={i18n.formEndDate}
                                        value={eventForm.endDate}
                                        onValueChange={(v) => {
                                            const d = typeof v === 'string' ? v : (v[0] ?? '');
                                            setEventForm((prev) => ({ ...prev, endDate: d }));
                                        }}
                                    />
                                </div>

                                {!eventForm.allDay ? (
                                    <div className="grid grid-cols-2 gap-3">
                                        <DateTime
                                            id={`${calendarId}-evt-start-time`}
                                            type="time"
                                            clearable={false}
                                            locale={resolvedLocale}
                                            label={i18n.formStartTime}
                                            value={eventForm.startTime}
                                            onValueChange={(v) => {
                                                const t = typeof v === 'string' ? v : (v[0] ?? '09:00');
                                                setEventForm((prev) => ({ ...prev, startTime: t }));
                                            }}
                                        />
                                        <DateTime
                                            id={`${calendarId}-evt-end-time`}
                                            type="time"
                                            clearable={false}
                                            locale={resolvedLocale}
                                            label={i18n.formEndTime}
                                            value={eventForm.endTime}
                                            onValueChange={(v) => {
                                                const t = typeof v === 'string' ? v : (v[0] ?? '10:00');
                                                setEventForm((prev) => ({ ...prev, endTime: t }));
                                            }}
                                        />
                                    </div>
                                ) : null}

                                {categories.length > 0 ? (
                                    <Select
                                        id={`${calendarId}-evt-cat`}
                                        label={i18n.formCategory}
                                        clearable
                                        placeholder={i18n.formNoCategory}
                                        value={eventForm.category}
                                        onValueChange={(v) => setEventForm((prev) => ({ ...prev, category: String(v ?? '') }))}
                                        options={categories.map((c) => ({ value: c.key, label: c.label }))}
                                    />
                                ) : null}

                                {!eventForm.category ? (
                                    <div className="space-y-1.5">
                                        <span className="block text-xs font-semibold text-foreground">{i18n.formColor}</span>
                                        <div className="flex flex-wrap items-center gap-2">
                                            {CALENDAR_FORM_COLORS.map((col) => (
                                                <button
                                                    key={col.key}
                                                    type="button"
                                                    aria-pressed={eventForm.color === col.key}
                                                    aria-label={col.key}
                                                    onClick={() => setEventForm((prev) => ({ ...prev, color: col.key }))}
                                                    className={cn(
                                                        'inline-flex items-center justify-center size-6 rounded-full border transition-transform cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                                                        eventForm.color === col.key
                                                            ? 'border-foreground scale-110 ring-2 ring-ring'
                                                            : 'border-border/80 opacity-80 hover:opacity-100',
                                                    )}
                                                >
                                                    <span className={cn('size-3.5 rounded-full', col.dot)} aria-hidden="true" />
                                                </button>
                                            ))}
                                        </div>
                                    </div>
                                ) : null}

                                <Input
                                    id={`${calendarId}-evt-loc`}
                                    type="text"
                                    label={i18n.formLocation}
                                    value={eventForm.location}
                                    onChange={(e) => {
                                        const val = e.target.value;
                                        setEventForm((prev) => ({ ...prev, location: val }));
                                    }}
                                    placeholder={i18n.formLocationPlaceholder}
                                />

                                <Textarea
                                    id={`${calendarId}-evt-desc`}
                                    label={i18n.formDescription}
                                    rows={2}
                                    value={eventForm.description}
                                    onChange={(e) => {
                                        const val = e.target.value;
                                        setEventForm((prev) => ({ ...prev, description: val }));
                                    }}
                                    placeholder={i18n.formDescriptionPlaceholder}
                                />
                            </ModalContent>

                            <ModalFooter className="justify-between gap-2 px-5 py-3.5 bg-muted/25">
                                <div>
                                    {formMode === 'edit' && eventForm.id !== null ? (
                                        <Button
                                            type="button"
                                            variant="ghost"
                                            size="sm"
                                            className="text-destructive hover:bg-destructive/10 hover:text-destructive"
                                            onClick={() => handleDeleteCalendarEvent({ id: eventForm.id as string | number })}
                                        >
                                            <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.75} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                                <path d="M3 6h18" />
                                                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                            </svg>
                                            <span>{i18n.deleteLabel}</span>
                                        </Button>
                                    ) : null}
                                </div>
                                <div className="flex items-center gap-2">
                                    <Button type="button" variant="secondary" size="sm" onClick={() => setModalOpen(false)}>
                                        {i18n.cancel}
                                    </Button>
                                    <Button type="submit" variant="primary" size="sm">
                                        {formMode === 'edit' ? i18n.saveChanges : i18n.createEvent}
                                    </Button>
                                </div>
                            </ModalFooter>
                        </form>
                    ) : null}
                </Modal>
            ) : null}

            {/* Built-in Right-Click / Keyboard Context Menu */}
            {contextMenu && ctxMenu.open && typeof document !== 'undefined'
                ? createPortal(
                      <div
                          ref={contextMenuRef}
                          role="menu"
                          aria-label={i18n.contextMenuLabel}
                          style={{ left: `${ctxMenu.x}px`, top: `${ctxMenu.y}px` }}
                          onKeyDown={handleMenuKeyDown}
                          onContextMenu={(e) => {
                              e.preventDefault();
                              e.stopPropagation();
                          }}
                          {...({ focusgroup: 'menu nomemory' } as Record<string, string>)}
                          className="vibe-context-menu vibe-calendar-context-menu fixed z-100 min-w-52 max-w-68 rounded-xl border border-border bg-popover text-popover-foreground p-1.5 shadow-xl"
                      >
                          <div className="px-2.5 py-1.5 mb-1 border-b border-border/60">
                              {ctxMenu.targetEvent ? (
                                  <div className="flex items-center gap-2 min-w-0">
                                      <span className={cn('size-2 rounded-full shrink-0', ctxMenu.targetEvent.style.dot)} aria-hidden="true" />
                                      <span className="text-xs font-semibold text-foreground truncate">{ctxMenu.targetEvent.title}</span>
                                  </div>
                              ) : (
                                  <p className="text-xs font-semibold text-muted-foreground tabular-nums truncate">
                                      {ctxMenu.targetTime ? `${ctxMenu.targetDate} · ${ctxMenu.targetTime}` : ctxMenu.targetDate}
                                  </p>
                              )}
                          </div>

                          {ctxMenu.targetEvent ? (
                              <div className="flex flex-col gap-0.5">
                                  <DropdownItem
                                      className="vibe-context-item h-8"
                                      icon={
                                          <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.75} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                              <path d="M12 20h9" />
                                              <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z" />
                                          </svg>
                                      }
                                      onClick={() => openEditEventModal(ctxMenu.targetEvent!)}
                                  >
                                      {i18n.editEvent}
                                  </DropdownItem>

                                  <DropdownItem
                                      variant="destructive"
                                      className="vibe-context-item h-8"
                                      icon={
                                          <svg className="size-4 text-destructive" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.75} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                              <path d="M3 6h18" />
                                              <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                              <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                          </svg>
                                      }
                                      onClick={() => handleDeleteCalendarEvent(ctxMenu.targetEvent!)}
                                  >
                                      {i18n.deleteEvent}
                                  </DropdownItem>

                                  <DropdownSeparator />

                                  <DropdownItem
                                      className="vibe-context-item h-8"
                                      icon={
                                          <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.75} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                              <path d="M5 12h14" />
                                              <path d="M12 5v14" />
                                          </svg>
                                      }
                                      onClick={() => openCreateEventModal(ctxMenu.targetDate, ctxMenu.targetTime)}
                                  >
                                      {i18n.addEvent}
                                  </DropdownItem>
                              </div>
                          ) : (
                              <div className="flex flex-col gap-0.5">
                                  <DropdownItem
                                      className="vibe-context-item h-8 rounded-lg px-2.5 py-1.5"
                                      icon={
                                          <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.75} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                              <path d="M5 12h14" />
                                              <path d="M12 5v14" />
                                          </svg>
                                      }
                                      onClick={() => openCreateEventModal(ctxMenu.targetDate, ctxMenu.targetTime)}
                                  >
                                      {i18n.addEvent}
                                  </DropdownItem>

                                  {ctxMenu.dayEvents.length > 0 ? (
                                      <DropdownItem
                                          className="vibe-context-item h-8 rounded-lg px-2.5 py-1.5"
                                          icon={
                                              <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.75} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                                  <rect width="18" height="18" x="3" y="4" rx="2" />
                                                  <path d="M16 2v4M8 2v4M3 10h18" />
                                              </svg>
                                          }
                                          onClick={() => {
                                              const targetDate = ctxMenu.targetDate;
                                              const dayEvents = ctxMenu.dayEvents;
                                              closeContextMenu(false);
                                              setActiveEvent(null);
                                              setFormMode(null);
                                              setOverflowDay({ iso: targetDate, events: dayEvents });
                                              setModalOpen(true);
                                          }}
                                      >
                                          {i18n.viewDayEvents.replace(':count', String(ctxMenu.dayEvents.length))}
                                      </DropdownItem>
                                  ) : null}
                              </div>
                          )}
                      </div>,
                      document.body,
                  )
                : null}
        </div>
    );
});
Calendar.displayName = 'Calendar';
