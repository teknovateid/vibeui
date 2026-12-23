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
    closeAllDropdowns,
    closeAllModals,
    closeAllSheets,
    closeDropdown,
    closeModal,
    closeSheet,
    openDropdown,
    openModal,
    openSheet,
    toggleDropdown,
    toggleModal,
    toggleSheet,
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

    it('supports Modal uncontrolled defaultOpen, persist hydration, programmatic helpers, Blade events, first-field autoFocus, custom size, animation="none", and backdropClassName', async () => {
        window.localStorage.setItem('vibe-modal:announce-modal', JSON.stringify({ open: false }));

        render(
            <>
                <Modal id="announce-modal" defaultOpen persist title="Announcement">
                    <p>Should remain closed after reload hydration</p>
                </Modal>
                <Modal
                    id="prog-modal"
                    size="sm:max-w-[600px]"
                    animation="none"
                    dismissibleButton={false}
                    backdropClassName="backdrop:bg-black/80"
                    title="Programmatic Form"
                >
                    <input type="text" aria-label="First Field" />
                    <input type="text" aria-label="Second Field" />
                </Modal>
            </>,
        );

        const announceDialog = document.getElementById('announce-modal') as HTMLDialogElement;
        const progDialog = document.getElementById('prog-modal') as HTMLDialogElement;
        expect(announceDialog.open).toBe(false);
        expect(progDialog.open).toBe(false);
        expect(progDialog.className).toContain('sm:max-w-[600px]');
        expect(progDialog.className).toContain('backdrop:bg-black/80');
        expect(progDialog.className).not.toContain('animate-vibe-none');
        expect(progDialog.querySelector('.vibe-modal-close')).toBeNull();

        openModal('prog-modal');
        await waitFor(() => expect(progDialog.open).toBe(true));
        expect(screen.getByRole('textbox', { name: 'First Field' })).toHaveFocus();

        closeModal('prog-modal');
        await waitFor(() => expect(progDialog.open).toBe(false));

        toggleModal('prog-modal');
        await waitFor(() => expect(progDialog.open).toBe(true));

        closeAllModals();
        await waitFor(() => expect(progDialog.open).toBe(false));

        // Blade-compatible event name
        window.dispatchEvent(new CustomEvent('open-modal', { detail: 'prog-modal' }));
        await waitFor(() => expect(progDialog.open).toBe(true));
        window.dispatchEvent(new CustomEvent('close-modal', { detail: 'prog-modal' }));
        await waitFor(() => expect(progDialog.open).toBe(false));
        window.localStorage.clear();
    });

    it('supports Sheet defaultOpen, persist open hydration, programmatic helpers, dismissibleButton, and backdropClassName', async () => {
        window.localStorage.setItem('vibe-sheet:persisted-sheet', JSON.stringify({ open: false }));

        render(
            <>
                <Sheet id="persisted-sheet" defaultOpen persist title="Hydrated Sheet">
                    Body
                </Sheet>
                <Sheet
                    id="prog-sheet"
                    defaultOpen={false}
                    animation="none"
                    dismissibleButton={false}
                    backdropClassName="backdrop:bg-black/75"
                    title="Programmatic Sheet"
                >
                    Drawer Content
                </Sheet>
            </>,
        );

        const persistedSheet = document.getElementById('persisted-sheet') as HTMLDialogElement;
        const progSheet = document.getElementById('prog-sheet') as HTMLDialogElement;
        expect(persistedSheet.open).toBe(false);
        expect(progSheet.open).toBe(false);
        expect(progSheet.className).toContain('backdrop:bg-black/75');
        expect(progSheet.className).not.toContain('animate-vibe-none');
        expect(progSheet.querySelector('.vibe-sheet-close')).toBeNull();

        openSheet('prog-sheet');
        await waitFor(() => expect(progSheet.open).toBe(true));

        closeSheet('prog-sheet');
        await waitFor(() => expect(progSheet.open).toBe(false));

        toggleSheet('prog-sheet');
        await waitFor(() => expect(progSheet.open).toBe(true));

        closeAllSheets();
        await waitFor(() => expect(progSheet.open).toBe(false));
        window.localStorage.clear();
    });

    it('supports Dropdown id, keyboard={false}, and programmatic helpers', async () => {
        render(
            <Dropdown id="prog-dd" keyboard={false}>
                <DropdownTrigger>Menu</DropdownTrigger>
                <DropdownMenu>
                    <DropdownItem>First</DropdownItem>
                    <DropdownItem>Second</DropdownItem>
                </DropdownMenu>
            </Dropdown>,
        );

        const trigger = screen.getByRole('button', { name: 'Menu' });
        fireEvent.keyDown(trigger, { key: 'ArrowDown' });
        expect(screen.queryByRole('menuitem', { name: 'First' })).toBeNull();

        openDropdown('prog-dd');
        expect(await screen.findByRole('menuitem', { name: 'First' })).toBeInTheDocument();

        closeDropdown('prog-dd');
        await waitFor(() => expect(screen.queryByRole('menuitem', { name: 'First' })).toBeNull());

        toggleDropdown('prog-dd');
        expect(await screen.findByRole('menuitem', { name: 'Second' })).toBeInTheDocument();

        closeAllDropdowns();
        await waitFor(() => expect(screen.queryByRole('menuitem', { name: 'Second' })).toBeNull());
    });
});
