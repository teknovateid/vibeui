import * as React from 'react';
import { fireEvent, render, screen, waitFor } from '@testing-library/react';
import { describe, expect, it, vi } from 'vitest';
import {
    ContextMenu,
    ContextMenuContent,
    ContextMenuItem,
    ContextMenuLabel,
    ContextMenuSeparator,
    ContextMenuSub,
    ContextMenuSubItems,
    ContextMenuSubTrigger,
    ContextMenuTrigger,
    Dropdown,
    DropdownItem,
    DropdownLabel,
    DropdownMenu,
    DropdownSeparator,
    DropdownSub,
    DropdownSubItems,
    DropdownSubTrigger,
    DropdownTrigger,
    Modal,
    ModalClose,
    ModalContent,
    ModalFooter,
    ModalHeader,
    Sheet,
    SheetClose,
    SheetContent,
    SheetFooter,
    SheetHeader,
} from '..';

describe('Batch 11 Overlays & Menus React Parity', () => {
    it('supports Modal ref forwarding, xs size, closedby attribute, and caller aria-labelledby override', () => {
        const dialogRef = React.createRef<HTMLDialogElement>();
        const headerRef = React.createRef<HTMLDivElement>();
        const contentRef = React.createRef<HTMLDivElement>();
        const footerRef = React.createRef<HTMLDivElement>();
        const closeRef = React.createRef<HTMLButtonElement>();

        render(
            <>
                <span id="custom-modal-heading">External Heading</span>
                <Modal
                    ref={dialogRef}
                    open
                    onOpenChange={() => {}}
                    size="xs"
                    dismissible={false}
                    aria-labelledby="custom-modal-heading"
                >
                    <ModalHeader ref={headerRef}>Header</ModalHeader>
                    <ModalContent ref={contentRef}>Body</ModalContent>
                    <ModalFooter ref={footerRef}>
                        <ModalClose ref={closeRef} />
                    </ModalFooter>
                </Modal>
            </>,
        );

        expect(dialogRef.current).toBeInstanceOf(HTMLDialogElement);
        expect(dialogRef.current?.className).toContain('sm:max-w-xs');
        expect(dialogRef.current).toHaveAttribute('closedby', 'none');
        expect(dialogRef.current).toHaveAttribute('aria-labelledby', 'custom-modal-heading');
        expect(headerRef.current).toBeInstanceOf(HTMLDivElement);
        expect(contentRef.current).toBeInstanceOf(HTMLDivElement);
        expect(footerRef.current).toBeInstanceOf(HTMLDivElement);
        expect(closeRef.current).toBeInstanceOf(HTMLButtonElement);
    });

    it('supports Sheet ref forwarding, toggle aria-expanded & chevron rotation, and Fragment compound slots', () => {
        const asideRef = React.createRef<HTMLElement>();
        const onMinifiedChange = vi.fn();

        const { rerender } = render(
            <Sheet
                ref={asideRef}
                layout="relative"
                position="left"
                behavior="minify"
                minified={false}
                onMinifiedChange={onMinifiedChange}
                showToggle
            >
                <>
                    <SheetHeader>Nav</SheetHeader>
                    <SheetContent>Body</SheetContent>
                    <SheetFooter>
                        <SheetClose />
                    </SheetFooter>
                </>
            </Sheet>,
        );

        expect(asideRef.current?.tagName).toBe('ASIDE');
        // Fragment-wrapped SheetContent must NOT double-wrap in another .vibe-sheet-content
        expect(asideRef.current?.querySelectorAll('.vibe-sheet-content')).toHaveLength(1);

        const toggleBtn = screen.getByRole('button', { name: 'Toggle panel' });
        expect(toggleBtn).toHaveAttribute('aria-expanded', 'true');
        expect(toggleBtn.querySelector('svg')?.getAttribute('class')).not.toContain('rotate-180');

        rerender(
            <Sheet
                ref={asideRef}
                layout="relative"
                position="left"
                behavior="minify"
                minified={true}
                onMinifiedChange={onMinifiedChange}
                showToggle
            >
                <>
                    <SheetHeader>Nav</SheetHeader>
                    <SheetContent>Body</SheetContent>
                    <SheetFooter>
                        <SheetClose />
                    </SheetFooter>
                </>
            </Sheet>,
        );

        expect(toggleBtn).toHaveAttribute('aria-expanded', 'false');
        expect(toggleBtn.querySelector('svg')?.getAttribute('class')).toContain('rotate-180');
    });

    it('supports Dropdown ref forwarding, keyboard open-and-enter, disabled link guard, hr divider, and isolated Submenu Escape', async () => {
        const triggerRef = React.createRef<HTMLButtonElement>();
        const sepRef = React.createRef<HTMLHRElement>();
        const disabledClick = vi.fn();

        render(
            <Dropdown>
                <DropdownTrigger ref={triggerRef}>Options</DropdownTrigger>
                <DropdownMenu align="top-right" variant="compact">
                    <DropdownLabel>Group</DropdownLabel>
                    <DropdownItem disabled onClick={disabledClick} href="/blocked">
                        Blocked Item
                    </DropdownItem>
                    <DropdownItem>First Active</DropdownItem>
                    <DropdownSeparator ref={sepRef} />
                    <DropdownSub>
                        <DropdownSubTrigger>Export</DropdownSubTrigger>
                        <DropdownSubItems>
                            <DropdownItem>Export PDF</DropdownItem>
                            <DropdownItem>Export CSV</DropdownItem>
                        </DropdownSubItems>
                    </DropdownSub>
                </DropdownMenu>
            </Dropdown>,
        );

        const trigger = triggerRef.current!;
        trigger.focus();

        // ArrowDown opens dropdown AND focuses first enabled item (skipping disabled)
        fireEvent.keyDown(trigger, { key: 'ArrowDown' });
        const firstActive = await screen.findByRole('menuitem', { name: 'First Active' });
        expect(firstActive).toHaveFocus();
        expect(sepRef.current?.tagName).toBe('HR');
        expect(sepRef.current).toHaveAttribute('aria-hidden', 'true');

        // Compact padding check
        const menu = document.querySelector('.vibe-dropdown-menu') as HTMLElement;
        expect(menu.className).toContain('p-0.5');

        // Disabled link prevents activation
        const blocked = screen.getByRole('menuitem', { name: 'Blocked Item' });
        expect(blocked).toHaveAttribute('aria-disabled', 'true');
        fireEvent.click(blocked);
        expect(disabledClick).not.toHaveBeenCalled();

        // ArrowDown moves to Export sub-trigger, ArrowRight opens submenu & focuses first sub-item
        const subTrigger = screen.getByRole('menuitem', { name: 'Export' });
        fireEvent.keyDown(menu, { key: 'ArrowDown' });
        expect(subTrigger).toHaveFocus();

        fireEvent.keyDown(subTrigger, { key: 'ArrowRight' });
        const pdfItem = await screen.findByRole('menuitem', { name: 'Export PDF' });
        expect(pdfItem).toHaveFocus();

        // Escape inside submenu closes ONLY submenu & returns focus to subTrigger (parent remains open)
        fireEvent.keyDown(pdfItem, { key: 'Escape' });
        await waitFor(() => expect(screen.queryByRole('menuitem', { name: 'Export PDF' })).toBeNull());
        expect(screen.getByRole('menuitem', { name: 'First Active' })).toBeInTheDocument();
        expect(subTrigger).toHaveFocus();

        // Second Escape closes root dropdown & returns focus to trigger
        fireEvent.keyDown(subTrigger, { key: 'Escape' });
        await waitFor(() => expect(screen.queryByRole('menuitem', { name: 'First Active' })).toBeNull());
        expect(trigger).toHaveFocus();
    });

    it('supports ContextMenu ref forwarding, focus-on-open & focus-restore, hr divider, and isolated Submenu Escape/ArrowRight', async () => {
        const contentRef = React.createRef<HTMLDivElement>();
        const sepRef = React.createRef<HTMLHRElement>();

        render(
            <div>
                <button type="button">Before Trigger</button>
                <ContextMenu>
                    <ContextMenuTrigger>Right Click Target</ContextMenuTrigger>
                    <ContextMenuContent ref={contentRef}>
                        <ContextMenuLabel>Actions</ContextMenuLabel>
                        <ContextMenuItem>Rename</ContextMenuItem>
                        <ContextMenuSeparator ref={sepRef} />
                        <ContextMenuSub align="left">
                            <ContextMenuSubTrigger>More</ContextMenuSubTrigger>
                            <ContextMenuSubItems>
                                <ContextMenuItem>Archive</ContextMenuItem>
                            </ContextMenuSubItems>
                        </ContextMenuSub>
                    </ContextMenuContent>
                </ContextMenu>
            </div>,
        );

        const beforeBtn = screen.getByRole('button', { name: 'Before Trigger' });
        beforeBtn.focus();

        fireEvent.contextMenu(screen.getByText('Right Click Target'), { clientX: 60, clientY: 90 });

        const renameItem = await screen.findByRole('menuitem', { name: 'Rename' });
        expect(renameItem).toHaveFocus();
        expect(contentRef.current).toHaveAttribute('aria-label', 'Context menu');
        expect(contentRef.current?.className).toContain('z-50');
        expect(sepRef.current?.tagName).toBe('HR');
        expect(sepRef.current).toHaveAttribute('aria-hidden', 'true');

        // Navigate to submenu and open via ArrowRight
        const subTrigger = screen.getByRole('menuitem', { name: 'More' });
        fireEvent.keyDown(contentRef.current!, { key: 'ArrowDown' });
        expect(subTrigger).toHaveFocus();

        fireEvent.keyDown(subTrigger, { key: 'ArrowRight' });
        const archiveItem = await screen.findByRole('menuitem', { name: 'Archive' });
        expect(archiveItem).toHaveFocus();

        // Escape inside submenu closes only submenu and keeps parent open
        fireEvent.keyDown(archiveItem, { key: 'Escape' });
        await waitFor(() => expect(screen.queryByRole('menuitem', { name: 'Archive' })).toBeNull());
        expect(screen.getByRole('menuitem', { name: 'Rename' })).toBeInTheDocument();
        expect(subTrigger).toHaveFocus();

        // Root Escape closes context menu and restores focus to previous active element
        fireEvent.keyDown(document, { key: 'Escape' });
        await waitFor(() => expect(screen.queryByRole('menuitem', { name: 'Rename' })).toBeNull());
        expect(beforeBtn).toHaveFocus();
    });
});
