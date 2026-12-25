import { act, fireEvent, render, screen } from '@testing-library/react';
import { describe, expect, it, vi } from 'vitest';
import { Button } from '../Button';
import { Tooltip } from '../Tooltip';

describe('Tooltip', () => {
    it('shows on hover/focus with delay and dismisses on Escape', () => {
        vi.useFakeTimers();
        render(
            <Tooltip id="rt-tip" content="Save workspace changes" delay={150}>
                <Button>Save</Button>
            </Tooltip>,
        );

        const trigger = screen.getByRole('button', { name: 'Save' });
        fireEvent.focus(trigger);
        act(() => vi.advanceTimersByTime(160));

        expect(screen.getByText('Save workspace changes')).toBeVisible();
        expect(trigger).toHaveAttribute('aria-describedby', 'rt-tip');

        fireEvent.keyDown(document, { key: 'Escape' });
        expect(screen.getByText('Save workspace changes')).not.toBeVisible();
        vi.useRealTimers();
    });

    it('skips aria-describedby when tooltip text duplicates accessible name', () => {
        vi.useFakeTimers();
        render(
            <Tooltip id="rt-dup" content="Copy" delay={0}>
                <Button aria-label="Copy">C</Button>
            </Tooltip>,
        );

        const trigger = screen.getByRole('button', { name: 'Copy' });
        fireEvent.focus(trigger);
        act(() => vi.advanceTimersByTime(10));

        expect(trigger).not.toHaveAttribute('aria-describedby');
        vi.useRealTimers();
    });

    it('supports toggletip click toggling with aria-expanded', () => {
        render(
            <Tooltip id="rt-toggle" toggletip content="API rate limits">
                <Button variant="ghost" aria-label="Help">?</Button>
            </Tooltip>,
        );

        const trigger = screen.getByRole('button', { name: 'Help' });
        expect(trigger).toHaveAttribute('aria-expanded', 'false');

        fireEvent.click(trigger);
        expect(trigger).toHaveAttribute('aria-expanded', 'true');
        expect(screen.getByText('API rate limits')).toBeVisible();

        fireEvent.click(trigger);
        expect(trigger).toHaveAttribute('aria-expanded', 'false');
    });
});
