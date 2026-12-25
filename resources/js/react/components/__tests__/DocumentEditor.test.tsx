import * as React from 'react';
import { describe, expect, it } from 'vitest';
import { render, screen, fireEvent } from '@testing-library/react';
import { DocumentEditor } from '../DocumentEditor';

describe('DocumentEditor', () => {
    it('renders toolbar, paper canvas, hidden synced textarea, and toggles fullscreen', () => {
        const { container } = render(
            <DocumentEditor
                id="test-doc-editor"
                name="body"
                pageFormat="Letter"
                orientation="landscape"
                headerLeft="Header L"
                headerRight="Header R"
                footerCenter="Footer C"
                defaultValue="<h2>Hello Doc</h2><p>Sample text</p>"
            />,
        );

        expect(screen.getByRole('toolbar', { name: 'Document formatting toolbar' })).toBeTruthy();
        expect(screen.getByText('Header L')).toBeTruthy();
        expect(screen.getByText('Header R')).toBeTruthy();
        expect(screen.getByText('Footer C')).toBeTruthy();
        expect(screen.getByText('Letter · landscape')).toBeTruthy();

        const textarea = container.querySelector('textarea[name="body"]') as HTMLTextAreaElement;
        expect(textarea).toBeTruthy();
        expect(textarea.value).toContain('Hello Doc');

        const fsBtn = screen.getByRole('button', { name: 'Toggle fullscreen' });
        fireEvent.click(fsBtn);
        expect(container.querySelector('.vibe-doc-editor')?.classList.contains('is-fullscreen')).toBe(true);
    });

    it('hides formatting toolbar and settings drawer in readonly mode', () => {
        render(
            <DocumentEditor
                readonly
                defaultValue="<p>Locked content</p>"
            />,
        );

        expect(screen.queryByRole('toolbar', { name: 'Document formatting toolbar' })).toBeNull();
        expect(screen.queryByRole('button', { name: 'Document settings' })).toBeNull();
    });
});
