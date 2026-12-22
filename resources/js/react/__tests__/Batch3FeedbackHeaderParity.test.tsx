import * as React from 'react';
import { fireEvent, render, screen, waitFor } from '@testing-library/react';
import { afterEach, describe, expect, it, vi } from 'vitest';
import {
    buildDescribedBy,
    Clipboard,
    FieldLabel,
    FieldMessage,
    Header,
    HeaderActions,
    HeaderHeading,
    HeaderSubheading,
    Swipe,
} from '..';

describe('Batch 3 Parity (Clipboard, Swipe, Field, Header)', () => {
    afterEach(() => {
        vi.restoreAllMocks();
    });

    it('resolves bare element IDs in Clipboard, keeps aria-label stable while updating status live region, and enforces 24px box targets', async () => {
        const writeText = vi.fn().mockResolvedValue(undefined);
        Object.assign(navigator, { clipboard: { writeText } });
        const clipRef = React.createRef<HTMLDivElement | HTMLSpanElement>();

        const { container } = render(
            <div>
                <pre id="bare-snippet">npm create vibe</pre>
                <Clipboard ref={clipRef} target="bare-snippet" ariaLabel="Copy snippet command" />
                <Clipboard variant="field" size="xs" label="API Secret" value="sk_123" masked />
            </div>,
        );

        const copyBtns = screen.getAllByRole('button', { name: /Copy/i });
        const snippetBtn = copyBtns[0];
        expect(clipRef.current).not.toBeNull();
        expect(snippetBtn).toHaveAttribute('aria-label', 'Copy snippet command');

        fireEvent.click(snippetBtn);
        await waitFor(() => expect(writeText).toHaveBeenCalledWith('npm create vibe'));

        expect(snippetBtn).toHaveAttribute('aria-label', 'Copy snippet command');
        const statuses = container.querySelectorAll('[role="status"][aria-live="polite"]');
        expect(statuses[0]).toHaveTextContent('Copied!');

        const secretInput = container.querySelector('input[type="password"]') as HTMLInputElement;
        expect(secretInput).not.toHaveAttribute('aria-label');
        expect(screen.getByLabelText('API Secret')).toBe(secretInput);

        const revealBtn = screen.getByRole('button', { name: 'Show value' });
        expect(revealBtn.className).toContain('before:size-6');
        expect(copyBtns[1].className).toContain('before:size-6');
    });

    it('aligns Swipe defaults (0.88 threshold, Loading..., double chevron), pointerup confirm, ArrowRight step/Home reset, and live status', async () => {
        const onConfirm = vi.fn().mockResolvedValue(undefined);
        const onReset = vi.fn();
        const swipeRef = React.createRef<HTMLDivElement>();

        const { container } = render(
            <Swipe ref={swipeRef} label="Confirm Payment" onConfirm={onConfirm} onReset={onReset} readOnly={false} />,
        );

        expect(swipeRef.current).not.toBeNull();
        const slider = screen.getByRole('slider', { name: 'Confirm Payment' });
        expect(slider.querySelectorAll('polyline')).toHaveLength(2);

        fireEvent.keyDown(slider, { key: 'ArrowRight' });
        expect(slider).toHaveAttribute('aria-valuenow', '15');

        fireEvent.keyDown(slider, { key: 'Home' });
        expect(slider).toHaveAttribute('aria-valuenow', '0');
        expect(onReset).toHaveBeenCalledTimes(1);

        fireEvent.keyDown(slider, { key: 'End' });
        await waitFor(() => expect(onConfirm).toHaveBeenCalledTimes(1));
        expect(container.querySelector('[role="status"][aria-live="polite"]')).toHaveTextContent('Confirmed');

        fireEvent.keyDown(slider, { key: 'ArrowLeft' });
        expect(onReset).toHaveBeenCalledTimes(2);
    });

    it('includes both error and description in buildDescribedBy, suppresses info on error, and allows optional FieldMessage id', () => {
        expect(
            buildDescribedBy('email', {
                error: 'Invalid email',
                description: 'Used for login',
                info: 'Helpful tip',
            }),
        ).toBe('email-error email-description');

        expect(
            buildDescribedBy('email', {
                description: 'Used for login',
                info: 'Helpful tip',
            }),
        ).toBe('email-description email-info');

        const { container } = render(
            <div>
                <FieldLabel htmlFor="f1" label="Field" description="Desc" descriptionId="f1-description" />
                <FieldMessage info="Info without id" />
                <FieldMessage id="f2" error="This field is required." />
            </div>,
        );

        const p = container.querySelectorAll('p');
        expect(p[1]).not.toHaveAttribute('id');
        expect(p[1]).toHaveTextContent('Info without id');

        const errorAlert = container.querySelector('#f2-error');
        expect(errorAlert?.querySelector('line')).toHaveAttribute('y2', '12.75');
        expect(errorAlert?.querySelector('circle[cy="16.25"]')).toHaveAttribute('fill', 'currentColor');
        expect(errorAlert?.innerHTML).not.toContain('M12 8v5M12 16h.01');
    });

    it('supports Header ref forwarding, HeaderHeading as prop, and has-custom-scrolled sticky marker', () => {
        const headerRef = React.createRef<HTMLElement>();
        const headingRef = React.createRef<HTMLElement>();

        render(
            <Header ref={headerRef} variant="header" sticky scrolledClassName="bg-background">
                <HeaderHeading ref={headingRef} as="h1">
                    Page Title
                </HeaderHeading>
                <HeaderSubheading>Subtitle</HeaderSubheading>
                <HeaderActions>
                    <button type="button">Action</button>
                </HeaderActions>
            </Header>,
        );

        expect(headerRef.current).toBeInstanceOf(HTMLElement);
        expect(headerRef.current?.className).toContain('has-custom-scrolled');
        const h1 = screen.getByRole('heading', { level: 1, name: 'Page Title' });
        expect(headingRef.current).toBe(h1);
    });
});
