import React from 'react';
import { fireEvent, render, screen, waitFor } from '@testing-library/react';
import { describe, expect, it, vi } from 'vitest';
import {
    DateTime,
    FormActions,
    FormSection,
    Range,
    Select,
    SelectOption,
    SelectRemote,
    VibeForm,
} from '..';

describe('Batch 8 Pickers & Form Container parity with Blade', () => {
    describe('Range', () => {
        it('forwards ref, uses Blade-aligned track/thumb sizing, renders required mark, and keeps description below header row', () => {
            const ref = React.createRef<HTMLInputElement>();
            const { container } = render(
                <Range
                    ref={ref}
                    id="volume-slider"
                    label="Volume"
                    required
                    description="Slide to adjust master output"
                    error="Too loud"
                    size="xs"
                    min={0}
                    max={100}
                    defaultValue={40}
                />,
            );

            const slider = screen.getByRole('slider') as HTMLInputElement;
            expect(ref.current).toBe(slider);
            expect(slider.getAttribute('aria-invalid')).toBe('true');
            expect(slider.getAttribute('aria-describedby')).toBe('volume-slider-error volume-slider-description');

            const trackContainer = slider.parentElement as HTMLElement;
            expect(trackContainer.style.getPropertyValue('--range-track-height')).toBe('3px');
            expect(trackContainer.style.getPropertyValue('--range-thumb-size')).toBe('12px');

            const descEl = document.getElementById('volume-slider-description');
            expect(descEl?.tagName).toBe('P');
            expect(screen.getByText('*')).toHaveAttribute('aria-hidden', 'true');
        });

        it('blocks keyboard mutation in readOnly mode and adds focus-visible ring on checkpoints', () => {
            const onChange = vi.fn();
            render(
                <Range
                    label="Tier"
                    checkpoints={[10, 20, 30]}
                    defaultValue={10}
                    readOnly
                    onValueChange={onChange}
                />,
            );

            const slider = screen.getByRole('slider');
            fireEvent.keyDown(slider, { key: 'ArrowRight' });
            expect(onChange).not.toHaveBeenCalled();

            const btn20 = screen.getByRole('button', { name: '20' });
            expect(btn20).toBeDisabled();
            expect(btn20.className).toContain('focus-visible:ring-2');
            expect(btn20.className).toContain('focus-visible:ring-ring');
        });
    });

    describe('VibeForm', () => {
        it('forwards refs on VibeForm, FormSection, and FormActions, and respects autoSubmit={false}', () => {
            const formRef = React.createRef<HTMLFormElement>();
            const secRef = React.createRef<HTMLDivElement>();
            const actRef = React.createRef<HTMLDivElement>();
            const onSubmit = vi.fn((e: React.FormEvent) => e.preventDefault());

            render(
                <VibeForm ref={formRef} autoSubmit={false} onSubmit={onSubmit}>
                    <FormSection ref={secRef} title="Account">
                        <input aria-label="Username" type="text" />
                    </FormSection>
                    <FormActions ref={actRef}>
                        <button type="submit">Save</button>
                    </FormActions>
                </VibeForm>,
            );

            expect(formRef.current).toBeInstanceOf(HTMLFormElement);
            expect(secRef.current).toBeInstanceOf(HTMLDivElement);
            expect(actRef.current).toBeInstanceOf(HTMLDivElement);

            const input = screen.getByRole('textbox', { name: 'Username' });
            const keyEv = new KeyboardEvent('keydown', { key: 'Enter', bubbles: true, cancelable: true });
            input.dispatchEvent(keyEv);
            expect(keyEv.defaultPrevented).toBe(true);
        });
    });

    describe('Select & SelectRemote', () => {
        it('places role="listbox" on the options container (not around search input), links aria-controls only when open, and forwards ref', () => {
            const triggerRef = React.createRef<HTMLElement>();
            const { container } = render(
                <Select
                    ref={triggerRef}
                    id="framework-select"
                    label="Framework"
                    required
                    searchable
                    clearable
                    error="Framework required"
                    defaultValue="laravel"
                >
                    <SelectOption value="laravel" label="Laravel" />
                    <SelectOption value="react" label="React" />
                </Select>,
            );

            const trigger = screen.getByRole('combobox');
            expect(triggerRef.current).toBe(trigger);
            expect(trigger).not.toHaveAttribute('aria-controls');
            expect(trigger).toHaveAttribute('aria-required', 'true');
            expect(trigger.className).toContain('focus-visible:ring-destructive/20');

            fireEvent.click(trigger);
            expect(trigger).toHaveAttribute('aria-controls', 'framework-select-listbox');

            const listbox = document.getElementById('framework-select-listbox');
            expect(listbox).toHaveAttribute('role', 'listbox');
            const searchInput = screen.getByRole('textbox', { name: 'Search...' });
            expect(listbox?.contains(searchInput)).toBe(false);

            const clearBtn = screen.getByRole('button', { name: 'Clear selection' });
            expect(clearBtn.className).toContain('min-w-6');

            // Home inside search input must not be hijacked by dropdown keyboard handler
            fireEvent.keyDown(searchInput, { key: 'Home' });
            expect(document.activeElement).not.toBe(container.querySelector('[role="option"]'));
        });

        it('blocks opening in readOnly mode', () => {
            render(
                <Select id="ro-select" label="Country" readOnly defaultValue="id">
                    <SelectOption value="id" label="Indonesia" />
                </Select>,
            );

            const trigger = screen.getByRole('combobox');
            expect(trigger).toHaveAttribute('aria-readonly', 'true');
            fireEvent.click(trigger);
            expect(trigger).toHaveAttribute('aria-expanded', 'false');
        });

        it('SelectRemote fetches only ONCE on initial open and stays stable across inline params re-renders', async () => {
            const fetchMock = vi.fn().mockResolvedValue({
                ok: true,
                json: async () => ({
                    data: [{ value: '1', label: 'Alice' }],
                }),
            });
            vi.stubGlobal('fetch', fetchMock);

            try {
                const { rerender } = render(
                    <SelectRemote
                        id="remote-users"
                        label="Assignee"
                        api="/api/users"
                        params={{ team: 'core' }}
                        headers={{ 'X-Test': '1' }}
                    />,
                );

                fireEvent.click(screen.getByRole('combobox'));
                await waitFor(() => expect(screen.getByRole('option', { name: 'Alice' })).toBeInTheDocument());
                expect(fetchMock).toHaveBeenCalledTimes(1);

                // Re-render with fresh inline params/headers objects matching previous values -> should NOT refetch
                rerender(
                    <SelectRemote
                        id="remote-users"
                        label="Assignee"
                        api="/api/users"
                        params={{ team: 'core' }}
                        headers={{ 'X-Test': '1' }}
                    />,
                );
                await new Promise((r) => setTimeout(r, 50));
                expect(fetchMock).toHaveBeenCalledTimes(1);
            } finally {
                vi.unstubAllGlobals();
            }
        });
    });

    describe('DateTime', () => {
        it('forwards ref, applies animation, exposes dialog/grid ARIA, size-6 controls, and restores focus on Escape', async () => {
            const triggerRef = React.createRef<HTMLButtonElement>();
            render(
                <DateTime
                    ref={triggerRef}
                    id="event-dt"
                    label="Event Date"
                    animation="shake"
                    error="Invalid date"
                    defaultValue="2026-12-10"
                />,
            );

            const trigger = screen.getByRole('button', { name: 'Event Date' });
            expect(trigger).toHaveTextContent(/10 Dec 2026/i);
            expect(triggerRef.current).toBe(trigger);
            expect(trigger.className).toContain('animate-vibe-shake');
            expect(trigger).not.toHaveAttribute('aria-controls');

            const clearBtn = screen.getByRole('button', { name: 'Clear date' });
            expect(clearBtn.className).toContain('size-6');

            fireEvent.click(trigger);
            expect(trigger).toHaveAttribute('aria-controls', 'event-dt-panel');

            const dialog = screen.getByRole('dialog');
            expect(dialog).toHaveAttribute('id', 'event-dt-panel');
            expect(dialog.querySelector('[role="grid"]')).not.toBeNull();
            expect(dialog.querySelector('[role="gridcell"][aria-selected="true"]')).not.toBeNull();

            fireEvent.keyDown(document, { key: 'Escape' });
            expect(screen.queryByRole('dialog')).toBeNull();
            await waitFor(() => expect(trigger).toHaveFocus());
        });

        it('keeps dualMonth viewport stable when selecting in the second month and formats 12h time with seconds', () => {
            render(
                <DateTime
                    id="dual-dt"
                    label="Range"
                    type="range"
                    dualMonth
                    defaultOpen
                    defaultValue="2026-12-01"
                />,
            );

            // Second month grid header (January 2027) is rendered alongside December 2026
            const janGrid = screen.getByRole('grid', { name: 'January 2027' });
            const jan15 = janGrid.querySelector('button[data-vibe-date="2027-01-15"]') as HTMLButtonElement;
            expect(jan15).not.toBeNull();
            fireEvent.click(jan15);

            // Wait/verify dualMonth header updates to January 2027 cleanly rather than resetting back to December 2026
            expect(screen.getByRole('button', { name: /Select month: January/i })).toBeInTheDocument();

            render(
                <DateTime
                    id="time-sec"
                    label="Precise Time"
                    type="time"
                    time24={false}
                    showSeconds
                    defaultValue="14:05:33"
                />,
            );
            expect(screen.getByRole('button', { name: 'Precise Time' })).toHaveTextContent(/02:05:33 PM/i);
        });
    });
});
