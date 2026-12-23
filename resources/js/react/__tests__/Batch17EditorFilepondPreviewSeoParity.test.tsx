import * as React from 'react';
import { act, fireEvent, render, screen, waitFor } from '@testing-library/react';
import { afterEach, describe, expect, it, vi } from 'vitest';
import {
    buildSeoJsonLd,
    Editor,
    Filepond,
    VibeForm,
    Preview,
    PreviewCode,
    PreviewContent,
    Seo,
    normalizeEditorVariables,
    parseEditorTemplate,
    parseFileSizeLimit,
    serializeEditorHtml,
} from '..';

afterEach(() => {
    vi.restoreAllMocks();
    window.localStorage.clear();
    document.head.querySelectorAll('[data-vibe-seo="true"]').forEach((el) => el.remove());
});

describe('Batch 17 — Editor', () => {
    it('normalizes variables, parses/serializes template badges, and supports toolbar keyboard navigation & Form errors', () => {
        const normalized = normalizeEditorVariables({
            user: { label: 'Customer', items: { name: 'Full Name', email: 'Email Address' } },
        });
        expect(normalized.flat).toHaveLength(2);
        expect(normalized.flat[0]).toEqual({
            key: 'user.name',
            label: 'Full Name',
            group: 'Customer',
        });

        const parsed = parseEditorTemplate('<p>Hello {{ user.name }}</p>', 'badge');
        expect(parsed).toContain('data-vibe-var="user.name"');
        expect(serializeEditorHtml(parsed, 'badge')).toBe('<p>Hello {{ user.name }}</p>');

        const handleChange = vi.fn();
        render(
            <VibeForm errors={{ content: 'Body cannot be empty.' }}>
                <Editor
                    id="bio-editor"
                    name="content"
                    label="Bio"
                    required
                    defaultValue="<p>Initial text</p>"
                    onChange={handleChange}
                    variables={{ user: { name: 'User Name' } }}
                />
            </VibeForm>,
        );

        expect(screen.getByRole('alert')).toHaveTextContent('Body cannot be empty.');
        const textbox = screen.getByRole('textbox', { name: 'Bio' });
        expect(textbox).toHaveAttribute('aria-invalid', 'true');
        expect(textbox).toHaveAttribute('aria-required', 'true');

        const toolbar = screen.getByRole('toolbar', { name: 'Bio formatting toolbar' });
        expect(toolbar).toHaveAttribute('focusgroup', 'toolbar wrap');

        const undoBtn = screen.getByRole('button', { name: 'Undo' });
        const redoBtn = screen.getByRole('button', { name: 'Redo' });
        const boldBtn = screen.getByRole('button', { name: 'Bold' });
        expect(boldBtn).toHaveAttribute('aria-pressed', 'false');
        expect(undoBtn).not.toHaveAttribute('aria-pressed');

        undoBtn.focus();
        fireEvent.keyDown(toolbar, { key: 'ArrowRight' });
        expect(redoBtn).toHaveFocus();

        // Open variable menu and insert variable token
        fireEvent.click(screen.getByRole('button', { name: /Insert Variable/i }));
        fireEvent.click(screen.getByRole('menuitem', { name: /User Name/i }));
        expect(handleChange).toHaveBeenCalled();
        expect(handleChange.mock.calls.at(-1)?.[0]).toContain('{{ user.name }}');
    });

    it('keeps disabled toolbar controls focusable via aria-disabled', () => {
        render(<Editor label="Locked" disabled />);
        const boldBtn = screen.getByRole('button', { name: 'Bold' });
        expect(boldBtn).toHaveAttribute('aria-disabled', 'true');
        expect(boldBtn).not.toBeDisabled();
    });
});

describe('Batch 17 — Filepond', () => {
    it('validates size/type/count, shows upload progress, and preserves focus on keyboard reorder boundaries', async () => {
        expect(parseFileSizeLimit('2MB')).toBe(2 * 1024 * 1024);

        const onError = vi.fn();
        const onReorder = vi.fn();
        const onUpload = vi.fn(
            async (file: File, helpers: { onProgress: (pct: number) => void }) => {
                helpers.onProgress(55);
                return `uploaded/${file.name}`;
            },
        );

        const { container } = render(
            <Filepond
                id="docs-pond"
                name="docs"
                label="Attachments"
                multiple
                reorder
                dragHandle="hover"
                maxFiles={3}
                maxFileSize="1KB"
                acceptedFileTypes={['image/*', '.txt']}
                onUpload={onUpload}
                onReorder={onReorder}
                onError={onError}
            />,
        );

        const input = container.querySelector('input[type="file"]') as HTMLInputElement;

        // Invalid extension
        const badFile = new File(['abc'], 'script.exe', { type: 'application/octet-stream' });
        fireEvent.change(input, { target: { files: [badFile] } });
        expect(onError).toHaveBeenCalledWith('File "script.exe" is not an accepted file type.');
        expect(screen.getByRole('alert')).toHaveTextContent('script.exe');

        // Valid files added for reorder + upload
        const f1 = new File(['hello'], 'alpha.txt', { type: 'text/plain' });
        const f2 = new File(['world'], 'beta.txt', { type: 'text/plain' });
        await act(async () => {
            fireEvent.change(input, { target: { files: [f1, f2] } });
        });

        await waitFor(() => {
            expect(onUpload).toHaveBeenCalledTimes(2);
        });

        // Hidden uploaded keys synced for form submission
        expect(
            container.querySelector('input[type="hidden"][name="docs[0]"][value="uploaded/alpha.txt"]'),
        ).not.toBeNull();

        // Hover drag handle attribute parity
        expect(container.querySelector('[data-drag-handle="hover"]')).not.toBeNull();

        // Move second item up to index 0 -> Move Up becomes disabled, focus shifts to Move Down on same item
        const moveBetaUp = screen.getByRole('button', { name: 'Move beta.txt up' });
        moveBetaUp.focus();
        fireEvent.click(moveBetaUp);

        expect(onReorder).toHaveBeenCalled();
        expect(screen.getByRole('status')).toHaveTextContent('Moved beta.txt to position 1 of 2');

        await waitFor(() => {
            const moveBetaDown = screen.getByRole('button', { name: 'Move beta.txt down' });
            expect(moveBetaDown).toHaveFocus();
        });
    });

    it('renders single-line truncated fallback instead of clipped broken alt text when avatar preview fails to load', () => {
        const { container } = render(
            <Filepond
                name="avatar"
                label="Profile photo"
                avatar
                existingFiles={['https://invalid.example.test/sample-avatar.png']}
            />,
        );

        const img = container.querySelector('img') as HTMLImageElement;
        expect(img).not.toBeNull();
        fireEvent.error(img);

        expect(container.querySelector('img')).toBeNull();
        const fallbackText = container.querySelector('.truncate');
        expect(fallbackText).not.toBeNull();
        expect(fallbackText?.textContent).toBe('sample-avatar.png');
    });
});

describe('Batch 17 — Preview', () => {
    it('switches tabs, viewport, and theme, supports toolbar keyboard roving focus, and persists state', () => {
        render(
            <Preview
                id="demo-prev"
                title="Button Showcase"
                persist
                pattern="grid"
            >
                <PreviewContent>
                    <button type="button">Sample Button</button>
                </PreviewContent>
                <PreviewCode code="<Button>Sample</Button>" language="tsx" />
            </Preview>,
        );

        const toolbar = screen.getByRole('toolbar', { name: 'Button Showcase controls' });
        expect(toolbar).toHaveAttribute('focusgroup', 'toolbar wrap');

        const previewBtn = screen.getByRole('button', { name: 'Show preview' });
        const codeBtn = screen.getByRole('button', { name: 'Show code' });
        expect(previewBtn).toHaveAttribute('aria-pressed', 'true');
        expect(codeBtn).toHaveAttribute('aria-pressed', 'false');

        // Arrow key moves across toolbar
        previewBtn.focus();
        fireEvent.keyDown(toolbar, { key: 'ArrowRight' });
        expect(codeBtn).toHaveFocus();

        // Switch viewport & theme in preview mode
        fireEvent.click(screen.getByRole('button', { name: 'Mobile view' }));
        expect(document.getElementById('demo-prev-wrapper')).toHaveStyle({ maxWidth: '375px' });

        fireEvent.click(screen.getByRole('button', { name: 'Dark theme' }));
        expect(document.getElementById('demo-prev-canvas')).toHaveClass('dark', 'canvas-theme-dark');

        // Switch to Code tab -> viewport/theme groups hide, code container becomes visible
        fireEvent.click(codeBtn);
        expect(codeBtn).toHaveAttribute('aria-pressed', 'true');
        expect(document.getElementById('demo-prev-code')).not.toHaveAttribute('hidden');
        expect(screen.queryByRole('button', { name: 'Mobile view' })).toBeNull();

        // Verify localStorage persistence
        const stored = JSON.parse(window.localStorage.getItem('vibe-preview') ?? '{}');
        expect(stored['demo-prev']).toMatchObject({
            tab: 'code',
            viewport: '375px',
            canvasTheme: 'dark',
        });
    });
});

describe('Batch 17 — Seo', () => {
    it('builds @graph JSON-LD without null logo/item and cleans up head tags on unmount', () => {
        const schema = buildSeoJsonLd({
            title: 'Pricing',
            siteName: 'Vibe UI',
            url: 'https://vibeui.test/pricing',
            schema: 'article',
            breadcrumbs: ['Home', { name: 'Pricing', url: '/pricing' }],
        });

        expect(schema).toMatchObject({
            '@context': 'https://schema.org',
        });
        const graph = schema?.['@graph'] as Array<Record<string, unknown>>;
        expect(graph).toHaveLength(2);
        expect((graph[0].publisher as Record<string, unknown>).logo).toBeUndefined();
        expect((graph[1].itemListElement as Array<Record<string, unknown>>)[0].item).toBeUndefined();
        expect((graph[1].itemListElement as Array<Record<string, unknown>>)[1].item).toBe('https://vibeui.test/pricing');

        const { unmount } = render(
            <Seo
                title="Pricing"
                siteName="Vibe UI"
                url="https://vibeui.test/pricing"
                imageAlt="Pricing Banner"
                favicon={{ enabled: true, dir: '/custom-fav', themeColor: '#111111' }}
            />,
        );

        expect(document.title).toBe('Pricing — Vibe UI');
        expect(
            document.head.querySelector('meta[name="twitter:image:alt"][content="Pricing Banner"]'),
        ).not.toBeNull();
        expect(
            document.head.querySelector('link[rel="icon"][href="/custom-fav/favicon.svg"]'),
        ).not.toBeNull();
        expect(document.head.querySelector('script[type="application/ld+json"]')).not.toBeNull();

        unmount();
        expect(document.head.querySelectorAll('[data-vibe-seo="true"]')).toHaveLength(0);
    });
});
