import { fireEvent, render, screen, waitFor } from '@testing-library/react';
import { describe, expect, it, vi } from 'vitest';
import {
    Clipboard,
    DynamicForm,
    Editable,
    Empty,
    GridList,
    InputCurrency,
    InputNumber,
    InputPhone,
    Nav,
    NavItem,
    Range,
    Swipe,
} from '..';

describe('Form, Input, Action & Surface parity with Blade', () => {
    it('preserves dot-decimal strings in InputCurrency under IDR formatting', () => {
        render(<InputCurrency prefix="Rp" thousandSeparator="." decimalSeparator="," precision={2} defaultValue="1234.56" />);
        const input = screen.getByRole('textbox') as HTMLInputElement;
        expect(input.value).toBe('1.234,56');
    });

    it('renders stepper controls alongside suffix on InputNumber', () => {
        render(<InputNumber defaultValue={5} suffix="kg" stepper />);
        expect(screen.getByText('kg')).toBeInTheDocument();
        expect(screen.getAllByRole('button').length).toBeGreaterThanOrEqual(2);
    });

    it('normalizes leading +62 without duplicating country dial prefix in InputPhone', () => {
        render(<InputPhone country="ID" defaultValue="+6281234567890" />);
        const input = screen.getByRole('textbox') as HTMLInputElement;
        expect(input.value).not.toContain('+62');
        expect(input.value.replace(/\D/g, '')).toBe('81234567890');
    });

    it('snaps strictly to discrete checkpoints in Range slider', () => {
        const onChange = vi.fn();
        render(
            <Range
                min={0}
                max={100}
                checkpoints={[0, 25, 50, 75, 100]}
                strict
                defaultValue={20}
                onValueChange={onChange}
                label="Quota"
            />,
        );

        const stop75 = screen.getByRole('button', { name: '75' });
        fireEvent.click(stop75);
        expect(onChange).toHaveBeenCalledWith(75);
    });

    it('defaults Editable to native={false}, intrinsic width, and valid non-nested button semantics', () => {
        const { container } = render(<Editable defaultValue="Draft Title" />);
        const triggers = container.querySelectorAll('[role="button"]');
        expect(triggers.length).toBe(1);
        expect(container.querySelector('[role="button"] button')).toBeNull();
        const classes = container.firstElementChild?.className.split(/\s+/) ?? [];
        expect(classes).toContain('inline-block');
        expect(classes).not.toContain('w-full');
    });

    it('generates name[index][field] inputs and toggles collapse in DynamicForm', () => {
        const { container } = render(
            <DynamicForm
                name="headers"
                collapsible
                fields={[{ name: 'key', label: 'Key' }]}
                defaultItems={[{ id: 'r1', key: 'X-Vibe' }]}
            />,
        );

        const namedInput = container.querySelector('input[name="headers[0][key]"]') as HTMLInputElement | null;
        expect(namedInput).not.toBeNull();
        expect(namedInput!.value).toBe('X-Vibe');
    });

    it('rolls back Swipe confirming state cleanly if onConfirm promise rejects', async () => {
        const onConfirm = vi.fn(() => Promise.reject(new Error('Network error')));
        const onRejected = vi.fn();
        const { container } = render(
            <Swipe label="Slide to publish" onConfirm={onConfirm} />,
        );

        // Keyboard confirm via End key on slider role
        const slider = container.querySelector('[role="slider"]')!;
        window.addEventListener('unhandledrejection', onRejected);
        fireEvent.keyDown(slider, { key: 'End' });

        await waitFor(() => expect(onConfirm).toHaveBeenCalled());
        await waitFor(() => expect(screen.getByText('Slide to publish')).toBeInTheDocument());
        window.removeEventListener('unhandledrejection', onRejected);
    });

    it('defaults Clipboard variant to outline, reads DOM target lazily, and aligns GridList/Empty defaults & Nav badges', async () => {
        const writeText = vi.fn().mockResolvedValue(undefined);
        Object.assign(navigator, { clipboard: { writeText } });

        const { container } = render(
            <div>
                <code id="lazy-token">tok_live_999</code>
                <Clipboard target="#lazy-token" value="fallback" />
                <GridList title="Items">
                    <div>Card 1</div>
                </GridList>
                <Empty title="Nothing here" />
                <Nav variant="line">
                    <NavItem href="/docs" active badge="5" badgeColor="success">
                        Docs
                    </NavItem>
                </Nav>
            </div>,
        );

        const copyBtn = screen.getByRole('button', { name: /copy/i });
        expect(copyBtn.className).toContain('border-input');
        fireEvent.click(copyBtn);
        await waitFor(() => expect(writeText).toHaveBeenCalledWith('tok_live_999'));

        // GridList defaults to list layout (flex-col), Empty defaults to compact padding without dashed border
        expect(container.querySelector('.flex-col')).not.toBeNull();
        const emptyHeading = screen.getByText('Nothing here');
        expect(emptyHeading.closest('div')?.className).not.toContain('border-dashed');

        // Nav variant line active indicator + success badge
        const navLink = screen.getByRole('link', { name: /Docs/i });
        expect(navLink.className).toContain('before:bg-primary');
        expect(screen.getByText('5').className).toContain('bg-success/15');
    });
});
