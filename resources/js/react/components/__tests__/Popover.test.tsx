import { act, fireEvent, render, screen } from '@testing-library/react';
import { describe, expect, it } from 'vitest';
import { Button } from '../Button';
import {
    Popover,
    PopoverClose,
    PopoverContent,
    PopoverDescription,
    PopoverFooter,
    PopoverHeader,
    PopoverTitle,
    closePopover,
    openPopover,
    usePopoverClose,
} from '../Popover';

function CloseFooter() {
    const close = usePopoverClose();
    return <Button onClick={close}>Done</Button>;
}

describe('Popover', () => {
    it('toggles on click with accessible non-menu ARIA attributes and arrow', () => {
        render(
            <Popover
                id="rc-popover"
                title="Filters"
                description="Narrow results"
                position="top"
                arrow
                closeButton
                trigger={<Button variant="secondary">Open</Button>}
                footer={<CloseFooter />}
            >
                <p>Body content</p>
            </Popover>,
        );

        const trigger = screen.getByRole('button', { name: 'Open' });
        expect(trigger).toHaveAttribute('aria-expanded', 'false');
        expect(trigger).toHaveAttribute('aria-controls', 'rc-popover-panel');
        expect(trigger).not.toHaveAttribute('aria-haspopup', 'menu');

        fireEvent.click(trigger);
        expect(trigger).toHaveAttribute('aria-expanded', 'true');
        expect(screen.getByText('Body content')).toBeVisible();
        expect(document.querySelector('.vibe-popover-arrow')).toBeInTheDocument();

        fireEvent.click(screen.getByRole('button', { name: 'Done' }));
        expect(trigger).toHaveAttribute('aria-expanded', 'false');
    });

    it('supports hover bare mode without header/footer and with aria-describedby', () => {
        render(
            <Popover
                id="rc-hover"
                hover
                bare
                title="Ignored title"
                position="right"
                trigger={<Button variant="ghost">@nadia</Button>}
                footer={<span>Ignored footer</span>}
            >
                <div>Profile card</div>
            </Popover>,
        );

        const trigger = screen.getByRole('button', { name: '@nadia' });
        expect(trigger).toHaveAttribute('aria-describedby', 'rc-hover-panel');
        expect(trigger).not.toHaveAttribute('aria-expanded');
        expect(screen.queryByText('Ignored title')).not.toBeInTheDocument();
        expect(screen.queryByText('Ignored footer')).not.toBeInTheDocument();
    });

    it('supports programmatic openPopover and closePopover helpers', () => {
        render(
            <Popover id="rc-prog" title="Remote" trigger={<Button variant="secondary">Anchor</Button>}>
                <p>Remote content</p>
            </Popover>,
        );

        const trigger = screen.getByRole('button', { name: 'Anchor' });
        act(() => openPopover('rc-prog'));
        expect(trigger).toHaveAttribute('aria-expanded', 'true');

        act(() => closePopover('rc-prog'));
        expect(trigger).toHaveAttribute('aria-expanded', 'false');
    });

    it('supports compound PopoverHeader, PopoverContent, PopoverFooter, and PopoverClose without double wrapping', () => {
        render(
            <Popover id="rc-compound" width="w-80" trigger={<Button variant="secondary">Filters</Button>}>
                <PopoverHeader>
                    <PopoverTitle>Filter deployments</PopoverTitle>
                    <PopoverDescription>Narrow down results.</PopoverDescription>
                </PopoverHeader>
                <PopoverContent id="rc-compound-body">
                    <p>Compound body</p>
                </PopoverContent>
                <PopoverFooter>
                    <PopoverClose>Reset</PopoverClose>
                </PopoverFooter>
            </Popover>,
        );

        const trigger = screen.getByRole('button', { name: 'Filters' });
        fireEvent.click(trigger);

        const panel = document.getElementById('rc-compound-panel');
        expect(panel).toBeInTheDocument();
        expect(panel?.querySelectorAll('.vibe-popover-content')).toHaveLength(1);
        expect(panel?.querySelector('.vibe-popover-header')).toBeInTheDocument();
        expect(panel?.querySelector('.vibe-popover-footer')).toBeInTheDocument();
        expect(panel).toHaveAttribute('aria-labelledby', panel?.querySelector('.vibe-popover-header')?.id);
        expect(panel).toHaveAttribute('aria-describedby', 'rc-compound-body');

        fireEvent.click(screen.getByRole('button', { name: 'Reset' }));
        expect(trigger).toHaveAttribute('aria-expanded', 'false');
    });
});
