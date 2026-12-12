import * as React from 'react';
import { fireEvent, render, screen, waitFor } from '@testing-library/react';
import { afterEach, describe, expect, it, vi } from 'vitest';
import { Input, InputMultiple, Textarea, TextareaPrompt } from '..';

describe('Batch 4 Parity (Input, Textarea, TextareaPrompt, InputMultiple)', () => {
    afterEach(() => {
        vi.restoreAllMocks();
    });

    it('supports Input icon alias, animation, 24px constant-label password toggle, and nested button pointer-events', () => {
        const ref = React.createRef<HTMLInputElement>();

        const { container } = render(
            <Input
                ref={ref}
                name="secret"
                type="password"
                viewable
                animation="shake"
                icon={<svg data-testid="lead-svg" />}
                suffix={
                    <span>
                        <button type="button" onClick={vi.fn()}>
                            Nested Clear
                        </button>
                    </span>
                }
            />,
        );

        expect(ref.current).toBeInstanceOf(HTMLInputElement);
        expect(screen.getByTestId('lead-svg')).toBeInTheDocument();

        const control = container.querySelector('.vibe-input-control') as HTMLElement;
        expect(control.className).toContain('animate-vibe-shake');

        const nestedWrapper = screen.getByRole('button', { name: 'Nested Clear' }).closest('.shrink-0') as HTMLElement;
        expect(nestedWrapper.className).toContain('[&_button]:pointer-events-auto');
        expect(nestedWrapper.className).not.toContain('[&>button]:pointer-events-auto');

        const toggleBtn = screen.getByRole('button', { name: 'Show password' });
        expect(toggleBtn.className).toContain('min-w-6');
        expect(toggleBtn.className).toContain('min-h-6');
        expect(toggleBtn).toHaveAttribute('aria-pressed', 'false');

        fireEvent.click(toggleBtn);
        expect(toggleBtn).toHaveAttribute('aria-label', 'Show password');
        expect(toggleBtn).toHaveAttribute('aria-pressed', 'true');
        expect(ref.current?.type).toBe('text');
    });

    it('renders single Textarea counter without label, merges autoResize style, applies animation, and forwards ref', () => {
        const ref = React.createRef<HTMLTextAreaElement>();

        const { container } = render(
            <Textarea
                ref={ref}
                id="bio-box"
                autoResize
                showCount
                maxLength={120}
                animation="pop"
                defaultValue="Hello"
                style={{ minHeight: '80px' }}
            />,
        );

        expect(ref.current).toBeInstanceOf(HTMLTextAreaElement);
        expect(ref.current?.className).toContain('animate-vibe-pop');
        expect(ref.current?.className).toContain('resize-none');
        expect(ref.current?.style.minHeight).toBe('80px');
        expect(ref.current?.style.getPropertyValue('field-sizing') || (ref.current?.style as unknown as { fieldSizing?: string }).fieldSizing).toBe('content');

        const counters = container.querySelectorAll('#bio-box-counter');
        expect(counters).toHaveLength(1);
        expect(counters[0]).toHaveTextContent('5/120');
    });

    it('supports TextareaPrompt ref forwarding, filesId, animation, toolbar roving tabindex, and submitType="submit"', () => {
        const ref = React.createRef<HTMLTextAreaElement>();
        const onSubmit = vi.fn((e: React.FormEvent) => e.preventDefault());

        const { container } = render(
            <form onSubmit={onSubmit}>
                <TextareaPrompt
                    ref={ref}
                    id="chat-prompt"
                    filesId="custom-files-id"
                    animation="wobble"
                    maxSize={0}
                    submitType="submit"
                    showCount
                    maxLength={200}
                    defaultValue="Prompt message"
                    toolbarStart={<button type="button">Tool A</button>}
                />
            </form>,
        );

        expect(ref.current).toBeInstanceOf(HTMLTextAreaElement);
        expect(container.querySelector('#custom-files-id')).toBeInstanceOf(HTMLInputElement);
        expect(container.querySelector('#chat-prompt-counter')).toHaveTextContent('14/200');
        expect((container.querySelector('.vibe-prompt-composer') as HTMLElement).className).toContain('animate-vibe-wobble');

        const toolbar = screen.getByRole('toolbar');
        expect(toolbar).toHaveAttribute('focusgroup', 'toolbar wrap');

        const attachBtn = screen.getByRole('button', { name: 'Attach files from device' });
        const toolABtn = screen.getByRole('button', { name: 'Tool A' });
        const submitBtn = screen.getByRole('button', { name: 'Send prompt' });
        expect(submitBtn).toHaveAttribute('type', 'submit');
        expect(attachBtn).toHaveAttribute('tabindex', '0');
        expect(toolABtn).toHaveAttribute('tabindex', '-1');

        attachBtn.focus();
        fireEvent.keyDown(attachBtn, { key: 'ArrowRight' });
        expect(document.activeElement).toBe(toolABtn);
        expect(toolABtn).toHaveAttribute('tabindex', '0');
        expect(attachBtn).toHaveAttribute('tabindex', '-1');

        fireEvent.click(submitBtn);
        expect(onSubmit).toHaveBeenCalledTimes(1);
    });

    it('aligns InputMultiple IME Enter guard, readOnly copyable access, outline badgeVariant, ref, and live region announcements', async () => {
        const writeText = vi.fn().mockResolvedValue(undefined);
        Object.assign(navigator, { clipboard: { writeText } });
        const ref = React.createRef<HTMLInputElement>();

        const { container, rerender } = render(
            <InputMultiple
                ref={ref}
                id="tags-box"
                label="Tags"
                badgeVariant="outline"
                clearable
                copyable
                animation="pulse"
                min={1}
                defaultValue={['alpha', 'beta']}
            />,
        );

        expect(ref.current).toBeInstanceOf(HTMLInputElement);
        const control = container.querySelector('.vibe-input-control') as HTMLElement;
        expect(control.className).toContain('animate-vibe-pulse');

        const badges = container.querySelectorAll('.vibe-badge');
        expect(badges[0].className).toContain('bg-transparent');

        // IME composition Enter must NOT commit a tag
        fireEvent.change(ref.current!, { target: { value: 'kanji' } });
        fireEvent.keyDown(ref.current!, { key: 'Enter', isComposing: true, keyCode: 229 });
        expect(container.querySelectorAll('.vibe-badge')).toHaveLength(2);

        // Non-IME Enter commits tag and announces via live region
        fireEvent.keyDown(ref.current!, { key: 'Enter' });
        expect(container.querySelectorAll('.vibe-badge')).toHaveLength(3);

        await waitFor(() => {
            expect(container.querySelector('[role="status"][aria-live="polite"]')).toHaveTextContent('Added kanji. 3 items.');
        });

        const clearBtn = screen.getByRole('button', { name: 'Clear all tags' });
        expect(clearBtn.className).toContain('min-w-6');
        fireEvent.click(clearBtn);
        // min=1 leaves first tag
        expect(container.querySelectorAll('.vibe-badge')).toHaveLength(1);
        expect(screen.queryByRole('button', { name: 'Clear all tags' })).toBeNull();

        // readOnly keeps copy button accessible while hiding clear/remove
        rerender(
            <InputMultiple
                id="tags-box"
                readOnly
                clearable
                copyable
                defaultValue={['alpha']}
            />,
        );
        const copyBtn = screen.getByRole('button', { name: 'Copy all tags' });
        expect(copyBtn).toBeInTheDocument();
        expect(screen.queryByRole('button', { name: 'Clear all tags' })).toBeNull();
        fireEvent.click(copyBtn);
        await waitFor(() => expect(writeText).toHaveBeenCalledWith('alpha'));
    });
});
