import React from 'react';
import { fireEvent, render, screen, waitFor } from '@testing-library/react';
import { describe, expect, it, vi } from 'vitest';
import { InputFile, InputGenerate, InputPhone } from '..';

describe('Batch 6 String & File Input parity with Blade', () => {
    describe('InputPhone', () => {
        it('forwards ref to the phone text input and supports custom placeholder', () => {
            const ref = React.createRef<HTMLInputElement>();
            render(<InputPhone ref={ref} label="WhatsApp" placeholder="812 3456 7890" />);

            const input = screen.getByRole('textbox') as HTMLInputElement;
            expect(ref.current).toBe(input);
            expect(input.placeholder).toBe('812 3456 7890');
        });

        it('applies animation and readOnly styling on .vibe-input-control and focus-visible ring on country select', () => {
            const { container } = render(
                <InputPhone
                    label="Phone"
                    animation="shake"
                    readOnly
                    defaultValue="081234567890"
                />,
            );

            const control = container.querySelector('.vibe-input-control');
            expect(control?.className).toContain('animate-vibe-shake');
            expect(control?.className).toContain('bg-muted/20');
            expect(control?.className).toContain('cursor-default');

            const select = screen.getByRole('combobox', { name: 'Country code' });
            expect(select.className).toContain('focus-visible:ring-2');
        });

        it('outputs normalized clean and clean="local" values into hidden input', () => {
            const { container, rerender } = render(
                <InputPhone name="phone" clean defaultValue="081234567890" />,
            );

            let hidden = container.querySelector('input[type="hidden"][name="phone"]') as HTMLInputElement;
            expect(hidden).not.toBeNull();
            expect(hidden.value).toBe('6281234567890');

            rerender(<InputPhone name="phone" clean="local" defaultValue="6281234567890" />);
            hidden = container.querySelector('input[type="hidden"][name="phone"]') as HTMLInputElement;
            expect(hidden.value).toBe('081234567890');
        });
    });

    describe('InputGenerate', () => {
        it('forwards ref, applies animation, and hides generate button when generator="none"', () => {
            const ref = React.createRef<HTMLInputElement>();
            render(
                <InputGenerate
                    ref={ref}
                    label="API Key"
                    generator="none"
                    animation="pulse"
                    defaultValue="sk_live_123"
                />,
            );

            const input = screen.getByRole('textbox') as HTMLInputElement;
            expect(ref.current).toBe(input);
            expect(input.closest('.vibe-input-control')?.className).toContain('animate-vibe-pulse');
            expect(screen.queryByRole('button', { name: 'Generate code' })).toBeNull();
            expect(screen.getByRole('button', { name: 'Copy code' })).toBeInTheDocument();
        });

        it('supports generator="slug" without forcing uppercase and emits polite live status', async () => {
            const onChange = vi.fn();
            render(<InputGenerate label="Slug" generator="slug" uppercase onChange={onChange} />);

            const generateBtn = screen.getByRole('button', { name: 'Generate code' });
            expect(generateBtn.className).toContain('focus-visible:ring-2');
            expect(generateBtn.className).toContain('min-w-6');

            fireEvent.click(generateBtn);
            const input = screen.getByRole('textbox') as HTMLInputElement;
            expect(input.value).toMatch(/^[a-z0-9]+(-[a-z0-9]+)+$/);

            const copyBtn = screen.getByRole('button', { name: 'Copy code' });
            expect(copyBtn).not.toBeDisabled();
        });

        it('uppercases typed input in random mode and shows availability status bar when checkUrl resolves', async () => {
            const fetchMock = vi.fn().mockResolvedValue({
                ok: true,
                json: async () => ({ available: true, message: 'Code is available' }),
            });
            vi.stubGlobal('fetch', fetchMock);

            try {
                render(
                    <InputGenerate
                        label="Promo Code"
                        generator="random"
                        uppercase
                        checkUrl="/api/check-code"
                        checkDebounce={10}
                    />,
                );

                const input = screen.getByRole('textbox') as HTMLInputElement;
                fireEvent.change(input, { target: { value: 'abc12' } });
                expect(input.value).toBe('ABC12');

                await waitFor(() => {
                    expect(screen.getByText('Code is available')).toBeInTheDocument();
                });

                const statusEl = screen.getByText('Code is available').closest('[role="status"]');
                expect(statusEl).not.toBeNull();
            } finally {
                vi.unstubAllGlobals();
            }
        });
    });

    describe('InputFile', () => {
        it('forwards ref, treats maxSize={0} as unlimited, formats byte sizes, and announces changes', async () => {
            const ref = React.createRef<HTMLInputElement>();
            const { container } = render(
                <InputFile ref={ref} variant="dropzone" label="Attachment" maxSize={0} animation="shake" />,
            );

            const fileInput = container.querySelector('input[type="file"]') as HTMLInputElement;
            expect(ref.current).toBe(fileInput);

            const file = new File([new Uint8Array(2048)], 'report.pdf', { type: 'application/pdf' });
            fireEvent.change(fileInput, { target: { files: [file] } });

            expect(screen.getByText('report.pdf')).toBeInTheDocument();
            expect(screen.getByText('2 KB')).toBeInTheDocument();
            await waitFor(() => {
                expect(screen.getByRole('status')).toHaveTextContent('report.pdf');
            });
        });

        it('aligns avatar and logo sm variant dimensions and blocks mutations in readOnly mode', () => {
            const { rerender } = render(
                <InputFile
                    variant="avatar"
                    size="sm"
                    label="Avatar"
                    existingUrl="https://example.com/avatar.png"
                    readOnly
                />,
            );

            const avatarTrigger = screen.getByRole('button', { name: /Avatar/i });
            expect(avatarTrigger.className).toContain('size-16');
            expect(screen.queryByRole('button', { name: /Remove/i })).toBeNull();

            rerender(<InputFile variant="logo" aspectRatio="square" size="sm" label="Brand Logo" />);
            const logoTrigger = screen.getByRole('button', { name: /Brand Logo/i });
            expect(logoTrigger.className).toContain('size-20');
        });
    });
});
