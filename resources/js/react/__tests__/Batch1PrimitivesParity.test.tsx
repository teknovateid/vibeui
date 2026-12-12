import * as React from 'react';
import { fireEvent, render, screen, waitFor } from '@testing-library/react';
import { afterEach, describe, expect, it, vi } from 'vitest';
import {
    Avatar,
    AvatarGroup,
    Badge,
    Button,
    ButtonDelete,
    ButtonEdit,
    ButtonShow,
    Card,
    CardAlert,
} from '..';

describe('Batch 1 Primitives Parity (Button, Badge, Avatar, Card)', () => {
    afterEach(() => {
        vi.restoreAllMocks();
        vi.unstubAllGlobals();
    });

    it('renders disabled Button with href as accessible anchor without href and forwards anchor attributes & ref', () => {
        const disabledRef = React.createRef<HTMLButtonElement | HTMLAnchorElement>();
        const activeRef = React.createRef<HTMLButtonElement | HTMLAnchorElement>();
        const onDisabledClick = vi.fn();

        render(
            <div>
                <Button ref={disabledRef} href="/secret" disabled onClick={onDisabledClick}>
                    Locked Link
                </Button>
                <Button ref={activeRef} href="/docs" target="_blank" rel="noopener" id="docs-btn">
                    Docs Link
                </Button>
            </div>,
        );

        const locked = screen.getByRole('link', { name: 'Locked Link' });
        expect(locked.tagName).toBe('A');
        expect(locked).not.toHaveAttribute('href');
        expect(locked).toHaveAttribute('aria-disabled', 'true');
        expect(locked).toHaveAttribute('tabindex', '-1');
        expect(locked.className).toContain('aria-disabled:opacity-50');
        expect(disabledRef.current).toBe(locked);

        fireEvent.click(locked);
        expect(onDisabledClick).not.toHaveBeenCalled();

        const active = screen.getByRole('link', { name: 'Docs Link' });
        expect(active).toHaveAttribute('href', '/docs');
        expect(active).toHaveAttribute('target', '_blank');
        expect(active).toHaveAttribute('rel', 'noopener');
        expect(active).toHaveAttribute('id', 'docs-btn');
        expect(activeRef.current).toBe(active);
    });

    it('stops row click propagation in ButtonShow, ButtonEdit, and ButtonDelete and supports params/credentials/beforeRequest', async () => {
        const parentClick = vi.fn();
        const fetchMock = vi.fn().mockResolvedValue({
            ok: true,
            status: 200,
            headers: { get: () => 'application/json' },
            json: async () => ({ ok: true }),
        });
        vi.stubGlobal('fetch', fetchMock);

        render(
            <div onClick={parentClick}>
                <ButtonShow
                    url="/api/items"
                    params={{ filter: 'active' }}
                    credentials="include"
                    beforeRequest={(init) => ({ ...init, headers: { ...(init.headers as Record<string, string>), 'X-Test': '1' } })}
                />
                <ButtonEdit onLoad={async () => {}} />
                <ButtonDelete message="Confirm delete?" onConfirm={async () => {}} />
            </div>,
        );

        fireEvent.click(screen.getByRole('button', { name: 'View' }));
        fireEvent.click(screen.getByRole('button', { name: 'Edit' }));
        fireEvent.click(screen.getByRole('button', { name: 'Delete' }));

        expect(parentClick).not.toHaveBeenCalled();
        await waitFor(() =>
            expect(fetchMock).toHaveBeenCalledWith(
                '/api/items?filter=active',
                expect.objectContaining({
                    method: 'GET',
                    credentials: 'include',
                    headers: expect.objectContaining({ 'X-Test': '1' }),
                }),
            ),
        );
    });

    it('renders Badge with href and dismissible/onDismiss as sibling interactive elements, supports internal dismissal, and forwards rest props', () => {
        const onDismiss = vi.fn();
        render(
            <div>
                <Badge href="/tags/ui" target="_blank" id="tag-link" dismissible onDismiss={onDismiss}>
                    Design
                </Badge>
                <Badge href="/tags/plain" id="plain-link" data-tag="plain">
                    Plain Link
                </Badge>
            </div>,
        );

        const link = screen.getByRole('link', { name: 'Design' });
        const closeBtn = screen.getByRole('button', { name: 'Remove' });
        expect(link.closest('button')).toBeNull();
        expect(closeBtn.closest('a')).toBeNull();
        expect(link).toHaveAttribute('target', '_blank');
        expect(closeBtn.className).toContain('before:size-6');

        const plainLink = screen.getByRole('link', { name: 'Plain Link' });
        expect(plainLink).toHaveAttribute('id', 'plain-link');
        expect(plainLink).toHaveAttribute('data-tag', 'plain');

        fireEvent.click(closeBtn);
        expect(onDismiss).toHaveBeenCalledTimes(1);
        expect(screen.queryByRole('link', { name: 'Design' })).toBeNull();
    });

    it('supports Avatar semantic colors, accessible initials img role, img dimensions, and AvatarGroup limit/total', () => {
        const { container } = render(
            <div>
                <Avatar name="Jane Doe" color="destructive" size="lg" />
                <Avatar name="Zero Img" src="https://example.com/a.png" size="sm" />
                <AvatarGroup limit={2} total={5} size="sm">
                    <Avatar name="Alice" />
                    <Avatar name="Bob" />
                    <Avatar name="Charlie" />
                </AvatarGroup>
            </div>,
        );

        const destructiveImg = screen.getByRole('img', { name: 'Jane Doe' });
        expect(destructiveImg.className).toContain('bg-destructive/15');
        expect(destructiveImg.className).toContain('text-destructive');
        expect(destructiveImg.textContent).toBe('JD');

        const imgEl = container.querySelector('img[src="https://example.com/a.png"]') as HTMLImageElement;
        expect(imgEl).toHaveAttribute('width', '32');
        expect(imgEl).toHaveAttribute('height', '32');

        const group = screen.getByRole('group');
        expect(group).toBeInTheDocument();
        expect(screen.getByLabelText('+3 more')).toHaveTextContent('+3');
    });

    it('supports Card padding variants and CardAlert non-skipping div title, role semantics, rest props, and 24px close target', () => {
        const { container } = render(
            <div>
                <Card padding="lg" data-testid="card-lg">
                    Body
                </Card>
                <CardAlert variant="info" title="Heads up" data-testid="alert-info">
                    Details
                </CardAlert>
                <CardAlert variant="destructive" title="Danger" dismissible data-testid="alert-danger">
                    Failure
                </CardAlert>
            </div>,
        );

        expect(screen.getByTestId('card-lg').className).toContain('p-6');
        expect(screen.getByTestId('alert-info')).toHaveAttribute('role', 'status');
        expect(screen.getByTestId('alert-danger')).toHaveAttribute('role', 'alert');
        expect(container.querySelector('h5')).toBeNull();

        const closeBtn = screen.getByRole('button', { name: 'Close' });
        expect(closeBtn.className).toContain('min-w-6');
        expect(closeBtn.className).toContain('min-h-6');
    });
});
