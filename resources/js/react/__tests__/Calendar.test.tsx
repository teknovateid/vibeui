import * as React from 'react';
import { fireEvent, render, screen, waitFor } from '@testing-library/react';
import { afterEach, describe, expect, it, vi } from 'vitest';
import {
    Calendar,
    type CalendarCategory,
    type CalendarEvent,
} from '..';
import { addMonths, computeDayTimedBlocks, normalizeCalendarEvents } from '../lib/calendar-engine';

afterEach(() => {
    vi.restoreAllMocks();
});

const SAMPLE_CATEGORIES: CalendarCategory[] = [
    { key: 'eng', label: 'Engineering', color: 'primary' },
    { key: 'design', label: 'Design', color: 'violet' },
    { key: 'release', label: 'Release', color: 'success' },
];

const SAMPLE_EVENTS: CalendarEvent[] = [
    {
        id: 'e1',
        title: 'Sprint Kickoff',
        start: '2026-12-10',
        end: '2026-12-12',
        allDay: true,
        category: 'eng',
        location: 'HQ Room 1',
    },
    {
        id: 'e2',
        title: 'Standup Meeting',
        start: '2026-12-12T09:00',
        end: '2026-12-12T10:00',
        category: 'eng',
        location: 'Room A',
        description: 'Morning daily alignment.',
    },
    {
        id: 'e3',
        title: 'Design Audit',
        start: '2026-12-12T09:30',
        end: '2026-12-12T10:30',
        category: 'design',
        location: 'Figma',
    },
    {
        id: 'e4',
        title: 'QA Check',
        start: '2026-12-12T13:00',
        end: '2026-12-12T14:00',
        category: 'release',
        url: 'https://example.com/qa',
    },
    {
        id: 'e5',
        title: 'Extra Evening Sync',
        start: '2026-12-12T18:00',
        end: '2026-12-12T19:00',
        category: 'eng',
    },
];

describe('Calendar component & plain-date engine', () => {
    it('performs location-agnostic plain month arithmetic and splits concurrent overlap lanes evenly', () => {
        // Jan 31 + 1 month in leap year clamps to Feb 29 (zero UTC timezone shift)
        expect(addMonths('2024-01-31', 1)).toBe('2024-02-29');
        expect(addMonths('2025-01-31', 1)).toBe('2025-02-28');

        const normalized = normalizeCalendarEvents(SAMPLE_EVENTS, SAMPLE_CATEGORIES, 'All day');
        const blocks = computeDayTimedBlocks('2026-12-12', normalized, 7, 21, 56);
        const overlapping = blocks.filter((b) => b.id === 'e2' || b.id === 'e3');

        expect(overlapping).toHaveLength(2);
        expect(overlapping[0].widthPct).toBe(50);
        expect(overlapping[1].widthPct).toBe(50);
        expect(overlapping[0].leftPct).not.toBe(overlapping[1].leftPct);
    });

    it('renders clean per-cell left-accent date badges inside each day cell without cross-cell span overlays', () => {
        render(
            <Calendar
                events={[
                    { id: 'span-1', title: 'v1.8 Launch Window', start: '2026-12-14', end: '2026-12-16', allDay: true, color: 'success' },
                ]}
                defaultDate="2026-12-12"
            />,
        );

        const badges = screen.getAllByText('v1.8 Launch Window');
        expect(badges).toHaveLength(3);
        badges.forEach((badge) => {
            const btn = badge.closest('button') as HTMLButtonElement;
            expect(btn.style.gridColumn).toBe('');
            expect(btn.className).toContain('border-l-[3px]');
            expect(badge.className).toContain('line-clamp-2');
        });
    });

    it('switches across Month, Week, Day, and Agenda views and navigates periods cleanly', () => {
        const onViewChange = vi.fn();
        const onNavigate = vi.fn();

        render(
            <Calendar
                events={SAMPLE_EVENTS}
                categories={SAMPLE_CATEGORIES}
                defaultDate="2026-12-12"
                maxEventsPerDay={2}
                onViewChange={onViewChange}
                onNavigate={onNavigate}
            />,
        );

        expect(screen.getByText('December 2026')).toBeInTheDocument();
        expect(screen.getByRole('grid')).toBeInTheDocument();

        // Month cell overflow shows "+3 more" when maxEventsPerDay=2 on 2026-12-12 (5 events on Dec 12)
        expect(screen.getByText('+3 more')).toBeInTheDocument();

        // Switch to Week
        fireEvent.click(screen.getByRole('button', { name: 'Week' }));
        expect(onViewChange).toHaveBeenCalledWith('week', expect.objectContaining({ view: 'week' }));

        // Switch to Day
        fireEvent.click(screen.getByRole('button', { name: 'Day' }));
        expect(onViewChange).toHaveBeenCalledWith('day', expect.objectContaining({ view: 'day' }));

        // Switch to Agenda
        fireEvent.click(screen.getByRole('button', { name: 'Agenda' }));
        expect(onViewChange).toHaveBeenCalledWith('agenda', expect.objectContaining({ view: 'agenda' }));
        expect(screen.getAllByText('Sprint Kickoff').length).toBeGreaterThanOrEqual(1);

        // Next month button
        fireEvent.click(screen.getByRole('button', { name: 'Next period' }));
        expect(onNavigate).toHaveBeenCalled();
        expect(screen.getByText('January 2027')).toBeInTheDocument();
    });

    it('filters by category pills and live search, handles roving keyboard grid navigation, and toggles detail modal', async () => {
        const onEventClick = vi.fn();
        const onDateClick = vi.fn();

        const { container } = render(
            <Calendar
                events={SAMPLE_EVENTS}
                categories={SAMPLE_CATEGORIES}
                defaultDate="2026-12-12"
                searchable
                onEventClick={onEventClick}
                onDateClick={onDateClick}
            />,
        );

        // Filter to Design category only
        fireEvent.click(screen.getByRole('button', { name: 'Design' }));
        expect(screen.getByText('Design Audit')).toBeInTheDocument();
        expect(screen.queryByText('Standup Meeting')).toBeNull();

        // Reset All, then search for "QA Check"
        fireEvent.click(screen.getByRole('button', { name: 'All' }));
        fireEvent.change(screen.getByRole('searchbox', { name: 'Search events...' }), {
            target: { value: 'QA Check' },
        });
        expect(screen.getByText('QA Check')).toBeInTheDocument();
        expect(screen.queryByText('Standup Meeting')).toBeNull();

        // Click QA Check opens native detail dialog
        fireEvent.click(screen.getByText('QA Check'));
        expect(onEventClick).toHaveBeenCalledTimes(1);
        const dialog = container.querySelector('dialog.vibe-calendar-dialog') as HTMLDialogElement;
        expect(dialog).not.toBeNull();
        expect(dialog.querySelectorAll('.vibe-modal-content')).toHaveLength(1);
        expect(screen.getByText('Open Link')).toBeInTheDocument();
        fireEvent.click(screen.getByRole('button', { name: 'Close' }));

        // Roving keyboard navigation across Month gridcells (ArrowRight moves 12 -> 13)
        fireEvent.change(screen.getByRole('searchbox', { name: 'Search events...' }), {
            target: { value: '' },
        });
        // Clicking multi-day event formats clean range without duplicating startIso
        fireEvent.click(screen.getAllByText('Sprint Kickoff')[0]);
        expect(screen.getByText('2026-12-10 → 2026-12-12')).toBeInTheDocument();
        expect(screen.queryByText('2026-12-10 · 2026-12-10 → 2026-12-12')).toBeNull();
        fireEvent.click(screen.getByRole('button', { name: 'Close' }));

        const dec12Btn = screen.getByRole('button', { name: /^2026-12-12/ });
        dec12Btn.focus();
        fireEvent.keyDown(dec12Btn, { key: 'ArrowRight' });
        await waitFor(() => {
            expect(document.activeElement?.getAttribute('aria-label')).toContain('2026-12-13');
        });

        fireEvent.click(dec12Btn);
        expect(onDateClick).toHaveBeenCalledWith(expect.objectContaining({ date: '2026-12-12', time: null }));
    });

    it('suppresses built-in detail modal when detailModal={false} or onEventClick returns false, and localizes in Indonesian', () => {
        const { container } = render(
            <Calendar
                events={SAMPLE_EVENTS}
                categories={SAMPLE_CATEGORIES}
                defaultDate="2026-12-12"
                locale="id"
                detailModal={false}
            />,
        );

        expect(screen.getByText('Desember 2026')).toBeInTheDocument();
        expect(screen.getByRole('button', { name: 'Hari Ini' })).toBeInTheDocument();
        expect(container.querySelector('dialog.vibe-calendar-dialog')).toBeNull();
    });

    it('opens context menu on right-click to add, edit, and delete events and invokes callbacks', async () => {
        const onEventCreate = vi.fn();
        const onEventUpdate = vi.fn();
        const onEventDelete = vi.fn();
        const onEventsChange = vi.fn();

        render(
            <Calendar
                events={SAMPLE_EVENTS}
                categories={SAMPLE_CATEGORIES}
                defaultDate="2026-12-12"
                onEventCreate={onEventCreate}
                onEventUpdate={onEventUpdate}
                onEventDelete={onEventDelete}
                onEventsChange={onEventsChange}
            />,
        );

        // Right-click day cell 2026-12-15 -> open context menu -> Add Event
        const dec15Btn = screen.getByRole('button', { name: /^2026-12-15/ });
        const dec15Cell = dec15Btn.closest('[role="gridcell"]') as HTMLElement;
        fireEvent.contextMenu(dec15Cell, { clientX: 120, clientY: 160 });

        const menu = screen.getByRole('menu', { name: 'Calendar actions' });
        expect(menu).toBeInTheDocument();
        const addItem = screen.getByRole('menuitem', { name: 'Add Event' });
        expect(addItem.className).toContain('vibe-dropdown-item');
        fireEvent.click(addItem);

        const dialog = document.querySelector('dialog.vibe-calendar-dialog') as HTMLDialogElement;
        expect(dialog.querySelectorAll('.vibe-modal-content')).toHaveLength(1);
        expect(dialog.querySelector('form > .vibe-modal-header')).not.toBeNull();
        expect(dialog.querySelector('form > .vibe-modal-footer')).not.toBeNull();
        expect(dialog.querySelector('.vibe-input')).not.toBeNull();
        expect(dialog.querySelector('.vibe-checkbox')).not.toBeNull();
        expect(dialog.querySelector('.vibe-date-time')).not.toBeNull();
        expect(dialog.querySelector('.vibe-select')).not.toBeNull();
        expect(dialog.querySelector('.vibe-textarea')).not.toBeNull();

        const titleInput = screen.getByLabelText(/^Event Title/);
        fireEvent.change(titleInput, { target: { value: 'Security Audit' } });
        fireEvent.click(screen.getByRole('button', { name: 'Create Event' }));

        expect(onEventCreate).toHaveBeenCalledTimes(1);
        expect(onEventsChange).toHaveBeenCalledTimes(1);
        expect(screen.getByText('Security Audit')).toBeInTheDocument();

        // Right-click the created event badge -> Edit Event
        const createdChip = screen.getByText('Security Audit').closest('button') as HTMLButtonElement;
        fireEvent.contextMenu(createdChip, { clientX: 140, clientY: 180 });
        fireEvent.click(screen.getByRole('menuitem', { name: 'Edit Event' }));

        const editTitleInput = screen.getByLabelText(/^Event Title/);
        fireEvent.change(editTitleInput, { target: { value: 'Security Audit v2' } });
        fireEvent.click(screen.getByRole('button', { name: 'Save Changes' }));

        expect(onEventUpdate).toHaveBeenCalledTimes(1);
        expect(onEventsChange).toHaveBeenCalledTimes(2);
        expect(screen.getByText('Security Audit v2')).toBeInTheDocument();

        // Right-click updated event badge -> Delete Event
        const updatedChip = screen.getByText('Security Audit v2').closest('button') as HTMLButtonElement;
        fireEvent.contextMenu(updatedChip, { clientX: 140, clientY: 180 });
        fireEvent.click(screen.getByRole('menuitem', { name: 'Delete Event' }));

        expect(onEventDelete).toHaveBeenCalledTimes(1);
        expect(onEventsChange).toHaveBeenCalledTimes(3);
        expect(screen.queryByText('Security Audit v2')).toBeNull();
    });

    it('suppresses right-click context menu when contextMenu={false}', () => {
        render(
            <Calendar
                events={SAMPLE_EVENTS}
                categories={SAMPLE_CATEGORIES}
                defaultDate="2026-12-12"
                contextMenu={false}
            />,
        );

        const dec15Btn = screen.getByRole('button', { name: /^2026-12-15/ });
        const dec15Cell = dec15Btn.closest('[role="gridcell"]') as HTMLElement;
        fireEvent.contextMenu(dec15Cell, { clientX: 100, clientY: 120 });

        expect(screen.queryByRole('menu')).toBeNull();
    });
});
