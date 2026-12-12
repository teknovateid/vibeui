import * as React from 'react';
import { render, screen } from '@testing-library/react';
import { describe, expect, it } from 'vitest';
import { Empty, Separator, Skeleton, Stat } from '..';

describe('Batch 2 Primitives Parity (Separator, Skeleton, Empty, Stat)', () => {
    it('supports Separator vertical/horizontal ARIA, decorative mode, numeric 0 label, and accessible labeled dividers', () => {
        render(
            <div>
                <Separator orientation="vertical" data-testid="sep-v" />
                <Separator decorative data-testid="sep-dec" />
                <Separator text={0} data-testid="sep-zero" />
            </div>,
        );

        const sepV = screen.getByTestId('sep-v');
        expect(sepV).toHaveAttribute('role', 'separator');
        expect(sepV).toHaveAttribute('aria-orientation', 'vertical');

        const sepDec = screen.getByTestId('sep-dec');
        expect(sepDec).toHaveAttribute('role', 'none');
        expect(sepDec).not.toHaveAttribute('aria-orientation');

        const sepZero = screen.getByTestId('sep-zero');
        expect(sepZero).not.toHaveAttribute('role', 'separator');
        expect(sepZero).toHaveTextContent('0');
    });

    it('avoids contradictory aria-busy + aria-hidden on Skeleton and applies width/height on card and multiline', () => {
        const { container } = render(
            <div>
                <Skeleton variant="text" lines={3} width="240px" data-testid="sk-lines" />
                <Skeleton variant="card" width="320px" data-testid="sk-card" />
                <Skeleton variant="rect" data-testid="sk-rect" />
                <Skeleton variant="rect" label="Loading chart" data-testid="sk-labeled" />
            </div>,
        );

        const skLines = screen.getByTestId('sk-lines');
        expect(skLines).toHaveAttribute('aria-busy', 'true');
        expect(skLines).not.toHaveAttribute('aria-hidden');
        expect(skLines).toHaveStyle({ width: '240px' });
        expect(skLines.querySelectorAll('[aria-hidden="true"]')).toHaveLength(3);

        const skCard = screen.getByTestId('sk-card');
        expect(skCard).toHaveAttribute('aria-busy', 'true');
        expect(skCard).not.toHaveAttribute('aria-hidden');
        expect(skCard).toHaveStyle({ width: '320px' });

        const skRect = screen.getByTestId('sk-rect');
        expect(skRect).toHaveAttribute('aria-hidden', 'true');
        expect(skRect).not.toHaveAttribute('aria-busy');

        const skLabeled = screen.getByTestId('sk-labeled');
        expect(skLabeled).toHaveAttribute('role', 'status');
        expect(skLabeled).toHaveAttribute('aria-busy', 'true');
        expect(skLabeled).toHaveAttribute('aria-label', 'Loading chart');
        expect(skLabeled).not.toHaveAttribute('aria-hidden');
        expect(container.querySelectorAll('[aria-busy="true"][aria-hidden="true"]')).toHaveLength(0);
    });

    it('matches Blade Empty defaults (no unsolicited copy), scales typography, hides icon="none", and renders both actions & children', () => {
        const { container } = render(
            <div>
                <Empty title="Custom Empty" size="lg" icon="none" actions={<button type="button">Primary</button>}>
                    <button type="button">Secondary</button>
                </Empty>
            </div>,
        );

        expect(container.querySelector('.vibe-empty-icon')).toBeNull();
        expect(container.querySelector('.vibe-empty-description')).toBeNull();
        expect(screen.getByRole('heading', { name: 'Custom Empty' }).className).toContain('text-lg');
        expect(screen.getByRole('button', { name: 'Primary' })).toBeInTheDocument();
        expect(screen.getByRole('button', { name: 'Secondary' })).toBeInTheDocument();
    });

    it('supports Stat optional value, null change suppression, ref, renderAnchor, and link focus-visible styling', () => {
        const statRef = React.createRef<HTMLAnchorElement | HTMLDivElement>();
        render(
            <div>
                <Stat label="Pending Queue" />
                <Stat label="Total" value="42" change={null} data-testid="stat-no-change" />
                <Stat
                    ref={statRef}
                    label="Docs"
                    value="120"
                    href="/docs"
                    target="_blank"
                    rel="noopener"
                    data-testid="stat-link"
                />
            </div>,
        );

        expect(screen.getByText('Pending Queue')).toBeInTheDocument();
        expect(screen.getByTestId('stat-no-change').querySelector('.vibe-stat-trend')).toBeNull();

        const link = screen.getByTestId('stat-link');
        expect(link.tagName).toBe('A');
        expect(link).toHaveAttribute('target', '_blank');
        expect(link).toHaveAttribute('rel', 'noopener');
        expect(link.className).toContain('focus-visible:ring-2');
        expect(statRef.current).toBe(link);
    });
});
