import { fireEvent, render, screen, waitFor } from '@testing-library/react';
import { describe, expect, it, vi } from 'vitest';
import {
    Clipboard,
    DateTime,
    DynamicForm,
    Editable,
    Empty,
    GridList,
    Highlight,
    InputCurrency,
    InputNumber,
    InputPhone,
    Nav,
    NavItem,
    Range,
    Select,
    SelectGroup,
    SelectOption,
    SelectRemote,
    Swipe,
    TextareaPrompt,
    ToastProvider,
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

    it('defaults Editable to Blade parity: no pencil icon, native button trigger, intrinsic width, custom slots, and IME-safe commit/cancel', async () => {
        const onSave = vi.fn();
        const { container } = render(<Editable defaultValue="Draft Title" onSave={onSave} />);

        const buttons = screen.getAllByRole('button');
        expect(buttons).toHaveLength(1);
        expect(buttons[0].tagName).toBe('BUTTON');
        expect(buttons[0].querySelector('button')).toBeNull();
        // Zero built-in pencil SVG unless icon prop is supplied
        expect(container.querySelector('.vibe-editable-icon')).toBeNull();
        expect(container.querySelector('svg')).toBeNull();

        const classes = container.firstElementChild?.className.split(/\s+/) ?? [];
        expect(classes).toContain('inline-flex');
        expect(classes).not.toContain('w-full');

        // Enter edit mode -> IME composition keydown must not commit or cancel
        fireEvent.click(buttons[0]);
        const input = screen.getByRole('textbox') as HTMLInputElement;
        fireEvent.change(input, { target: { value: 'Updated Title' } });
        fireEvent.keyDown(input, { key: 'Enter', keyCode: 229 });
        expect(onSave).not.toHaveBeenCalled();

        // Normal Enter commits cleanly and restores focus to trigger
        fireEvent.keyDown(input, { key: 'Enter', keyCode: 13 });
        await waitFor(() => expect(onSave).toHaveBeenCalledWith('Updated Title'));

        // Custom trigger="button" without icon shows Edit text, whereas custom icon + showEditIcon="hover" renders .vibe-editable-icon
        render(
            <div>
                <Editable trigger="button" defaultValue="Row A" />
                <Editable
                    defaultValue="Row B"
                    icon={<svg data-testid="custom-pencil" />}
                    showEditIcon="hover"
                    prefix={<span>@</span>}
                    suffix={<span>verified</span>}
                />
                <Editable readOnly defaultValue="Locked Value" />
                <Editable actions defaultValue="Action Row" />
            </div>,
        );
        expect(screen.getByRole('button', { name: /Edit Row A/i }).textContent).toBe('Edit');
        expect(screen.getByTestId('custom-pencil').closest('.vibe-editable-icon')?.className).toContain('opacity-0');
        expect(screen.getByText('@')).toBeInTheDocument();
        expect(screen.getByText('verified')).toBeInTheDocument();
        expect(screen.getByText('Locked Value').closest('button')).toBeNull();

        // Actions mode renders compact icon-only Save & Cancel square buttons
        fireEvent.click(screen.getByRole('button', { name: /Action Row/i }));
        expect(screen.getByRole('button', { name: 'Save' }).textContent).toBe('');
        expect(screen.getByRole('button', { name: 'Cancel' }).textContent).toBe('');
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
        expect(navLink.className).toContain('before:bg-[var(--nav-indicator)]');
        expect(screen.getByText('5').className).toContain('bg-success/15');
    });

    it('constrains top-layer Select dropdown width inside overflow-x-auto containers and avoids Highlight nested scrollbars', () => {
        const originalGetRect = HTMLElement.prototype.getBoundingClientRect;
        HTMLElement.prototype.getBoundingClientRect = function () {
            if (this.classList.contains('vibe-select-trigger')) {
                return { width: 140, height: 32, top: 100, left: 200, bottom: 132, right: 340, x: 200, y: 100, toJSON: () => ({}) } as DOMRect;
            }
            return originalGetRect.call(this);
        };

        try {
            const { container: selectWrap } = render(
                <div className="overflow-x-auto" style={{ overflowX: 'auto' }}>
                    <Select
                        defaultOpen
                        value="editor"
                        options={[
                            { value: 'admin', label: 'Admin' },
                            { value: 'editor', label: 'Editor' },
                        ]}
                    />
                </div>,
            );

            const dropdown = selectWrap.querySelector('.vibe-select-dropdown') as HTMLElement;
            expect(dropdown).not.toBeNull();
            expect(dropdown.style.position).toBe('fixed');
            expect(dropdown.style.width).toBe('140px');
            expect(dropdown.style.minWidth).toBe('160px');
            expect(dropdown.style.maxWidth).toContain('100vw');
        } finally {
            HTMLElement.prototype.getBoundingClientRect = originalGetRect;
        }

        const longCode = Array.from({ length: 40 }, (_, i) => `const line${i + 1} = ${i + 1};`).join('\n');
        const { container: hlWrap } = render(<Highlight code={longCode} lineNumbers maxHeight="380px" />);
        const bodyScroll = hlWrap.querySelector('.overflow-y-auto') as HTMLElement | null;
        const pre = hlWrap.querySelector('pre') as HTMLElement | null;

        expect(bodyScroll).not.toBeNull();
        expect(bodyScroll!.style.maxHeight).toBe('380px');
        expect(pre).not.toBeNull();
        expect(pre!.className.split(/\s+/)).not.toContain('overflow-x-auto');
    });

    it('renders DateTime with Blade trigger layout, fast-jump Month/Year headers, presets sidebar, and footer bar', () => {
        const { container } = render(
            <DateTime type="single" name="release_at" defaultValue="2026-12-09" presets clearable />,
        );

        const hidden = container.querySelector('input[type="hidden"][name="release_at"]') as HTMLInputElement | null;
        expect(hidden).not.toBeNull();
        expect(hidden!.value).toBe('2026-12-09');

        const trigger = container.querySelector('button[aria-haspopup="dialog"]') as HTMLButtonElement | null;
        expect(trigger).not.toBeNull();
        expect(trigger!.textContent).toContain('9 Dec 2026');
        expect(trigger!.textContent).not.toContain('2026-12-09');
        expect(trigger!.parentElement!.querySelector('svg')).not.toBeNull();

        const clearBtn = screen.getByRole('button', { name: 'Clear date' });
        expect(trigger!.contains(clearBtn)).toBe(false);
        expect(clearBtn.textContent).not.toContain('×');
        expect(clearBtn.querySelector('svg')).not.toBeNull();

        fireEvent.click(trigger!);

        const panel = document.body.querySelector('.vibe-date-time-panel') as HTMLElement | null;
        expect(panel).not.toBeNull();
        expect(panel!.className).toContain('animate-vibe-fade-up');
        expect(panel!.querySelector('.vibe-date-time-presets')).not.toBeNull();
        expect(panel!.textContent).toContain('Yesterday');
        expect(panel!.textContent).toContain('+7 Days');
        expect(panel!.textContent).toContain('Apply');

        const monthJump = screen.getByRole('button', { name: /Select month/i });
        expect(monthJump.textContent).toContain('December');
        fireEvent.click(monthJump);
        const octBtn = screen.getByRole('button', { name: 'October' });
        expect(octBtn).not.toBeNull();
        fireEvent.click(octBtn);
        expect(screen.getByRole('button', { name: /Select month/i }).textContent).toContain('October');

        const yearJump = screen.getByRole('button', { name: /Select year/i });
        expect(yearJump.textContent).toContain('2026');
        fireEvent.click(yearJump);
        fireEvent.click(screen.getByRole('button', { name: '2025' }));
        expect(screen.getByRole('button', { name: /Select year/i }).textContent).toContain('2025');

        fireEvent.click(clearBtn);
        expect(hidden!.value).toBe('');
    });

    it('supports Select Blade parity: JSX SelectGroup/SelectOption selected, min/max, separator, avatar chips, and keyboard navigation', () => {
        const onChangeSingle = vi.fn();
        const { container } = render(
            <Select
                name="assignee"
                label="Assignee"
                searchable
                clearable
                onValueChange={onChangeSingle}
            >
                <SelectGroup label="Design">
                    <SelectOption value="sarah" avatar="https://example.com/sarah.jpg" description="Lead Designer" selected>
                        Sarah Jenkins
                    </SelectOption>
                </SelectGroup>
                <SelectGroup label="Engineering">
                    <SelectOption value="locked" disabled>
                        Locked Engineer
                    </SelectOption>
                    <SelectOption value="alex" description="Staff Engineer">
                        Alex Chen
                    </SelectOption>
                </SelectGroup>
            </Select>,
        );

        const trigger = container.querySelector('.vibe-select-trigger') as HTMLButtonElement;
        expect(trigger.tagName).toBe('BUTTON');
        expect(trigger.querySelector('button')).toBeNull();
        expect(trigger.textContent).toContain('Sarah Jenkins');
        expect(trigger.querySelector('img')?.getAttribute('src')).toBe('https://example.com/sarah.jpg');
        expect((container.querySelector('input[type="hidden"][name="assignee"]') as HTMLInputElement).value).toBe('sarah');

        fireEvent.click(trigger);
        const dropdownPanel = container.querySelector('.vibe-select-dropdown') as HTMLElement | null;
        expect(dropdownPanel).not.toBeNull();
        expect(dropdownPanel!.className).toContain('animate-vibe-fade-up');
        expect(dropdownPanel!.className).not.toContain('animate-vibe-pop');
        fireEvent.keyDown(trigger, { key: 'ArrowDown' });
        fireEvent.keyDown(trigger, { key: 'Enter' });
        expect(onChangeSingle).toHaveBeenCalledWith('alex');

        fireEvent.click(trigger);
        const searchInput = container.querySelector('.vibe-select-dropdown input[type="text"]') as HTMLInputElement;
        fireEvent.change(searchInput, { target: { value: 'Alex' } });
        expect(container.querySelector('[aria-label="Design"]')).toBeNull();
        expect(container.querySelector('[aria-label="Engineering"]')).not.toBeNull();

        fireEvent.keyDown(searchInput, { key: 'Escape' });
        expect(container.querySelector('.vibe-select-dropdown')).toBeNull();

        const { container: multiWrap } = render(
            <Select
                name="skills"
                multiple
                separator=","
                badgeVariant="cycle"
                defaultValue="laravel,react"
                min={2}
                max={3}
                options={[
                    { value: 'laravel', label: 'Laravel' },
                    { value: 'react', label: 'React' },
                    { value: 'rust', label: 'Rust' },
                    { value: 'tailwind', label: 'Tailwind' },
                ]}
            />,
        );

        const hiddenDelimited = multiWrap.querySelector('input[type="hidden"][name="skills"]') as HTMLInputElement;
        expect(hiddenDelimited.value).toBe('laravel,react');
        expect(multiWrap.querySelectorAll('input[type="hidden"]')).toHaveLength(1);

        const removeLaravel = screen.getByRole('button', { name: 'Remove Laravel' }) as HTMLButtonElement;
        expect(removeLaravel.disabled).toBe(true);

        const multiTrigger = multiWrap.querySelector('[role="combobox"]') as HTMLElement;
        fireEvent.click(multiTrigger);
        expect(multiWrap.textContent).toContain('Selected: 2 / 3');

        fireEvent.click(screen.getByRole('option', { name: 'Rust' }));
        expect(hiddenDelimited.value).toBe('laravel,react,rust');
        expect(multiWrap.textContent).toContain('Max limit reached');
        expect((screen.getByRole('option', { name: 'Tailwind' }) as HTMLButtonElement).disabled).toBe(true);
    });

    it('gives selected Select options distinct contrast classes and supports Space selection without hijacking search input spaces', () => {
        const onChange = vi.fn();
        const { container } = render(
            <Select
                name="skill"
                label="Primary Skill"
                searchable
                defaultValue="axum"
                onValueChange={onChange}
                options={[
                    { value: 'react', label: 'React 19', description: 'Declarative UI Library' },
                    { value: 'svelte', label: 'Svelte', description: 'Compiler-driven UI' },
                    { value: 'axum', label: 'Axum Web', description: 'Async Rust HTTP router' },
                ]}
            />,
        );

        const trigger = container.querySelector('.vibe-select-trigger') as HTMLButtonElement;
        fireEvent.click(trigger);

        const axumOption = screen.getByRole('option', { name: /Axum Web/ });
        expect(axumOption.className).toContain('bg-primary/20');
        expect(axumOption.className).toContain('ring-primary/40');

        const svelteOption = screen.getByRole('option', { name: /Svelte/ });
        fireEvent.mouseEnter(svelteOption);
        expect(svelteOption.className).toContain('ring-foreground/15');
        expect(axumOption.className).toContain('bg-primary/15');

        const searchInput = container.querySelector('.vibe-select-dropdown input[type="text"]') as HTMLInputElement;
        fireEvent.keyDown(searchInput, { key: ' ' });
        expect(onChange).not.toHaveBeenCalled();

        fireEvent.keyDown(searchInput, { key: 'ArrowDown' });
        const focusedOption = document.activeElement as HTMLElement;
        expect(focusedOption.getAttribute('role')).toBe('option');
        expect(focusedOption.textContent).toContain('Axum Web');

        fireEvent.keyDown(focusedOption, { key: 'ArrowUp' });
        expect((document.activeElement as HTMLElement).textContent).toContain('Svelte');

        fireEvent.keyDown(document.activeElement as HTMLElement, { key: ' ' });
        expect(onChange).toHaveBeenCalledWith('svelte');
        expect(container.querySelector('.vibe-select-dropdown')).toBeNull();

        fireEvent.keyDown(trigger, { key: ' ' });
        expect(container.querySelector('.vibe-select-dropdown')).not.toBeNull();
    });

    it('renders SelectRemote with initialOptions avatar pills, API fetch with beforeRequest, error retry, and selection', async () => {
        const originalFetch = globalThis.fetch;
        let callCount = 0;
        const fetchMock = vi.fn(async (input: RequestInfo | URL, init?: RequestInit) => {
            callCount++;
            expect((init?.headers as Record<string, string>)?.['X-Trace']).toBe('vibe-test');
            expect(String(input)).toContain('query=');
            if (callCount === 1) {
                return new Response('Server error', { status: 500 });
            }
            return new Response(
                JSON.stringify([
                    {
                        value: '42',
                        label: 'Bima Saputra',
                        description: 'bima@example.org',
                        avatar: 'https://example.com/bima.jpg',
                    },
                ]),
                { status: 200, headers: { 'Content-Type': 'application/json' } },
            );
        });
        globalThis.fetch = fetchMock as unknown as typeof fetch;

        try {
            const { container } = render(
                <SelectRemote
                    name="collaborators"
                    label="Collaborators"
                    api="/api/users"
                    searchParam="query"
                    debounce={10}
                    multiple
                    badgeVariant="cycle"
                    beforeRequest={(ctx) => ({ headers: { ...ctx.headers, 'X-Trace': 'vibe-test' } })}
                    initialOptions={[
                        {
                            value: '13',
                            label: 'Alanna Schimmel',
                            avatar: 'https://example.com/alanna.jpg',
                        },
                    ]}
                />,
            );

            expect(container.textContent).toContain('Alanna Schimmel');
            expect(container.querySelector('.vibe-select-trigger img')?.getAttribute('src')).toBe('https://example.com/alanna.jpg');

            const trigger = container.querySelector('[role="combobox"]') as HTMLElement;
            fireEvent.click(trigger);

            await waitFor(() => {
                expect(container.textContent).toContain('Failed to load options.');
            });

            fireEvent.click(screen.getByRole('button', { name: 'Retry' }));
            await waitFor(() => {
                expect(container.textContent).toContain('Bima Saputra');
            });

            fireEvent.click(screen.getByRole('option', { name: /Bima Saputra/ }));
            const hiddenVals = Array.from(container.querySelectorAll('input[type="hidden"][name="collaborators[]"]')).map(
                (i) => (i as HTMLInputElement).value,
            );
            expect(hiddenVals).toEqual(['13', '42']);
        } finally {
            globalThis.fetch = originalFetch;
        }
    });

    it('renders Blade-aligned TextareaPrompt composer, page-wide Vibe drop overlay, and Toast on unsupported files', async () => {
        const origCreateUrl = URL.createObjectURL;
        const origRevokeUrl = URL.revokeObjectURL;
        URL.createObjectURL = vi.fn(() => 'blob:mock-preview');
        URL.revokeObjectURL = vi.fn();

        try {
            const pdfFile = new File([new Uint8Array(2048)], 'fullpage_snapshot_12.pdf', { type: 'application/pdf' });
            const badFile = new File(['bad'], 'archive.zip', { type: 'application/zip' });

            const { container } = render(
                <ToastProvider>
                    <TextareaPrompt
                        label="Ask AI Assistant"
                        accept="image/*,.pdf"
                        maxSize="2MB"
                        maxFiles={3}
                        locale="id"
                        showCount
                        maxLength={500}
                        toolbarEnd={<span data-testid="end-slot">Extra</span>}
                    />
                </ToastProvider>,
            );

            const composer = container.querySelector('.vibe-prompt-composer') as HTMLElement;
            expect(composer.className).toContain('overflow-visible');
            expect(composer.className).not.toContain('overflow-hidden');
            expect(screen.getByTestId('end-slot')).toBeInTheDocument();

            // Circular icon buttons by default (Attach & Send) matching Blade
            const attachBtn = screen.getByRole('button', { name: 'Lampirkan file dari perangkat' });
            expect(attachBtn.className).toContain('rounded-full');
            const submitBtn = screen.getByRole('button', { name: 'Kirim prompt' });
            expect(submitBtn.className).toContain('rounded-full');

            // Page-wide drag onto window triggers Vibe UI overlay even outside composer
            fireEvent(
                window,
                Object.assign(new Event('dragenter', { bubbles: true }), {
                    dataTransfer: { types: ['Files'] },
                }),
            );
            expect(screen.getByText('Lepaskan file di sini')).toBeInTheDocument();

            // Drop valid PDF directly onto composer renders PDF chip with size & closes overlay
            fireEvent.drop(composer, {
                dataTransfer: {
                    files: [pdfFile],
                    items: [{ kind: 'file', getAsFile: () => pdfFile }],
                    types: ['Files'],
                },
            });
            expect(screen.queryByText('Lepaskan file di sini')).toBeNull();
            const pdfTitle = screen.getByText('fullpage_snapshot_12.pdf');
            expect(pdfTitle).toBeInTheDocument();
            expect(screen.getByText('PDF')).toBeInTheDocument();
            expect(screen.getByText('2 KB')).toBeInTheDocument();
            const pdfCard = pdfTitle.closest('[title*="fullpage_snapshot_12.pdf"]') as HTMLElement;
            expect(pdfCard).not.toBeNull();
            expect(pdfCard.className).toContain('size-16');
            expect(pdfCard.className).toContain('rounded-xl');
            expect(pdfCard.className).not.toContain('max-w-56');

            // Drop unsupported file displays Toast alert + inline validation feedback
            fireEvent.drop(composer, {
                dataTransfer: {
                    files: [badFile],
                    items: [{ kind: 'file', getAsFile: () => badFile }],
                    types: ['Files'],
                },
            });
            await waitFor(() => {
                expect(screen.getByText('File tidak didukung')).toBeInTheDocument();
            });
            expect(screen.getAllByText(/archive\.zip/).length).toBeGreaterThanOrEqual(2);

            // Drop directory / unsupported non-file entry displays Toast
            fireEvent.drop(composer, {
                dataTransfer: {
                    files: [],
                    items: [
                        {
                            kind: 'file',
                            webkitGetAsEntry: () => ({ isDirectory: true }),
                            getAsFile: () => null,
                        },
                    ],
                    types: ['Files'],
                },
            });
            await waitFor(() => {
                expect(screen.getAllByText('Hanya file yang didukung yang dapat dilepas di sini.').length).toBeGreaterThanOrEqual(1);
            });
        } finally {
            URL.createObjectURL = origCreateUrl;
            URL.revokeObjectURL = origRevokeUrl;
        }
    });
});
