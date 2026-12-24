export type CalendarView = 'month' | 'week' | 'day' | 'agenda';
export type CalendarColor = 'primary' | 'info' | 'success' | 'warning' | 'destructive' | 'secondary' | 'violet';
export interface CalendarEvent {
    id: string | number;
    title: string;
    start: string;
    end?: string | null;
    allDay?: boolean;
    category?: string;
    color?: CalendarColor;
    location?: string;
    description?: string;
    url?: string;
    badge?: string;
    meta?: Record<string, unknown>;
}
export interface CalendarCategory {
    key: string;
    label: string;
    color?: CalendarColor;
}
export interface CalendarColorStyle {
    chip: string;
    block: string;
    dot: string;
    badge: string;
}
export interface NormalizedCalendarEvent extends CalendarEvent {
    startIso: string;
    endIso: string;
    allDay: boolean;
    timedOnSingleDay: boolean;
    startMin: number;
    endMin: number;
    startTimeText: string;
    timeLabel: string;
    categoryLabel: string;
    resolvedColor: CalendarColor;
    style: CalendarColorStyle;
}
export interface CalendarMonthCell {
    iso: string;
    day: number;
    isCurrentMonth: boolean;
    isToday: boolean;
    isWeekend: boolean;
    visible: boolean;
    events: NormalizedCalendarEvent[];
    visibleEvents: NormalizedCalendarEvent[];
    overflowCount: number;
}
export interface CalendarMonthSegment {
    key: string;
    event: NormalizedCalendarEvent;
    anchorIso: string;
    startCol: number;
    span: number;
    slot: number;
    continuesBefore: boolean;
    continuesAfter: boolean;
    isMultiDay: boolean;
}
export interface CalendarMonthOverflow {
    iso: string;
    cell: CalendarMonthCell;
    col: number;
    row: number;
    count: number;
    label: string;
}
export interface CalendarMonthWeek {
    weekStartIso: string;
    days: CalendarMonthCell[];
    segments: CalendarMonthSegment[];
    overflows: CalendarMonthOverflow[];
}
export interface CalendarDayInfo {
    iso: string;
    year: number;
    month: number;
    day: number;
    dow: number;
    isToday: boolean;
    isWeekend: boolean;
    dayLabel: string;
    monthShort: string;
}
export interface PositionedTimedEvent extends NormalizedCalendarEvent {
    topPx: number;
    heightPx: number;
    leftPct: number;
    widthPct: number;
}
export interface CalendarAgendaGroup {
    iso: string;
    dayNumber: number;
    dayName: string;
    monthShort: string;
    isToday: boolean;
    events: NormalizedCalendarEvent[];
}
export interface CalendarI18nDict {
    label: string;
    today: string;
    previous: string;
    next: string;
    searchPlaceholder: string;
    allCategories: string;
    moreEvents: string;
    allDay: string;
    emptyTitle: string;
    emptyDesc: string;
    when: string;
    location: string;
    description: string;
    openLink: string;
    close: string;
    addEvent: string;
    editEvent: string;
    deleteEvent: string;
    viewDayEvents: string;
    contextMenuLabel: string;
    saveChanges: string;
    createEvent: string;
    cancel: string;
    deleteLabel: string;
    editLabel: string;
    formTitle: string;
    formTitlePlaceholder: string;
    formAllDay: string;
    formStartDate: string;
    formEndDate: string;
    formStartTime: string;
    formEndTime: string;
    formCategory: string;
    formNoCategory: string;
    formColor: string;
    formLocation: string;
    formLocationPlaceholder: string;
    formDescription: string;
    formDescriptionPlaceholder: string;
    formTitleRequired: string;
    viewSwitcherLabel: string;
    navigationLabel: string;
    categoriesLabel: string;
    eventsOnDay: string;
    views: Record<CalendarView, string>;
    months: readonly string[];
    monthsShort: readonly string[];
    days: readonly string[];
    daysShort: readonly string[];
}
export declare const CALENDAR_I18N: Record<'en' | 'id', CalendarI18nDict>;
export declare const CALENDAR_COLOR_STYLES: Record<CalendarColor, CalendarColorStyle>;
export declare function pad2(num: number): string;
export declare function daysInMonth(year: number, month: number): number;
export declare function toIsoDate(year: number, month: number, day: number): string;
export declare function parsePlainDateTime(input?: string | null): {
    year: number;
    month: number;
    day: number;
    isoDate: string;
    hasTime: boolean;
    hour: number;
    minute: number;
    minutes: number;
    hhmm: string;
} | null;
export declare function todayIso(): string;
export declare function getDayOfWeek(isoDate: string): number;
export declare function addDays(isoDate: string, delta: number): string;
export declare function addMonths(isoDate: string, delta: number): string;
export declare function formatMinutes(mins: number): string;
export declare function formatHourLabel(hour: number): string;
export declare function normalizeCalendarEvents(events: CalendarEvent[], categories: CalendarCategory[], allDayLabel: string): NormalizedCalendarEvent[];
export declare function buildWeekDays(currentDate: string, firstDayOfWeek: number, today: string, i18n: CalendarI18nDict): CalendarDayInfo[];
export declare function buildMonthCells(currentDate: string, firstDayOfWeek: number, events: NormalizedCalendarEvent[], today: string, maxEventsPerDay: number, showOutsideDays: boolean): CalendarMonthCell[];
export declare function buildMonthWeeks(currentDate: string, firstDayOfWeek: number, events: NormalizedCalendarEvent[], today: string, maxEventsPerDay: number, showOutsideDays: boolean, moreEventsTpl?: string): CalendarMonthWeek[];
export declare function computeDayTimedBlocks(dayIso: string, events: NormalizedCalendarEvent[], startHour: number, endHour: number, hourHeight: number): PositionedTimedEvent[];
export declare function buildAgendaGroups(currentDate: string, events: NormalizedCalendarEvent[], today: string, i18n: CalendarI18nDict): CalendarAgendaGroup[];
export declare function getPeriodBounds(currentDate: string, view: CalendarView, firstDayOfWeek: number, today: string, i18n: CalendarI18nDict): {
    start: string;
    end: string;
};
