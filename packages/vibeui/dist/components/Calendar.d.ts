import * as React from 'react';
import { type CalendarCategory, type CalendarEvent, type CalendarView, type NormalizedCalendarEvent } from '../lib/calendar-engine';
export type { CalendarAgendaGroup, CalendarCategory, CalendarColor, CalendarDayInfo, CalendarEvent, CalendarMonthCell, CalendarMonthOverflow, CalendarMonthSegment, CalendarMonthWeek, CalendarView, NormalizedCalendarEvent, } from '../lib/calendar-engine';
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
    renderEvent?: (event: NormalizedCalendarEvent, context: {
        view: CalendarView;
        date: string;
    }) => React.ReactNode;
    onEventClick?: (event: NormalizedCalendarEvent, context: {
        date: string;
        view: CalendarView;
    }) => void | boolean;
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
export declare const Calendar: React.ForwardRefExoticComponent<CalendarProps & React.RefAttributes<HTMLDivElement>>;
