import { fireEvent, render, screen } from '@testing-library/react';
import { describe, expect, it, vi } from 'vitest';
import { List, ListDetail, ListEmpty, ListHeader, ListItem } from '../List';

describe('List', () => {
    it('renders semantic ul/ol/dl elements and subcomponents', () => {
        const onClick = vi.fn();
        render(
            <List as="ol" variant="bordered" size="sm" marker="decimal" hover>
                <ListHeader actions="2 items">Steps</ListHeader>
                <ListItem active onClick={onClick} title="First step" description="Click me" />
                <ListItem href="/docs" title="Link step" />
                <ListItem disabled title="Locked step" />
                <ListEmpty title="No items" />
            </List>,
        );

        expect(document.querySelector('ol.vibe-list')).toHaveAttribute('data-variant', 'bordered');
        expect(document.querySelector('ol.vibe-list')).toHaveAttribute('data-size', 'sm');
        expect(screen.getByText('Steps')).toBeInTheDocument();
        expect(screen.getByRole('link', { name: 'Link step' })).toHaveAttribute('href', '/docs');

        fireEvent.click(screen.getByRole('button', { name: /First step/i }));
        expect(onClick).toHaveBeenCalledTimes(1);
    });

    it('renders description list dt/dd pairs', () => {
        render(
            <List as="dl">
                <ListDetail label="Status" value="Healthy" />
            </List>,
        );

        expect(document.querySelector('dl.vibe-list')).toBeInTheDocument();
        expect(screen.getByText('Status').tagName).toBe('DT');
        expect(screen.getByText('Healthy').tagName).toBe('DD');
    });
});
