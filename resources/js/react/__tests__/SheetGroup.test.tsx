import * as React from 'react';
import { fireEvent, render, screen, act } from '@testing-library/react';
import { describe, expect, it, vi } from 'vitest';
import {
    Sheet,
    SheetGroup,
    closeSheetGroup,
    closeTopSheet,
    getSheetGroupCount,
    getSheetGroupStack,
    getSheetGroupTop,
} from '..';
import { SheetGroupAllDemo, SheetGroupOneDemo } from '../demos/overlays-feedback';

describe('SheetGroup React Parity', () => {
    it('tracks stack order, z-index, singleBackdrop ghost class, and underlay depth across 3 sheets', () => {
        const changes: Array<{ id: string; count: number; topId: string | null }> = [];
        const onChange = (e: Event) => changes.push((e as CustomEvent).detail);
        window.addEventListener('sheet-group-change', onChange);

        function Harness() {
            const [s1, setS1] = React.useState(false);
            const [s2, setS2] = React.useState(false);
            const [s3, setS3] = React.useState(false);
            return (
                <>
                    <button onClick={() => setS1(true)}>open-1</button>
                    <button onClick={() => setS2(true)}>open-2</button>
                    <button onClick={() => setS3(true)}>open-3</button>
                    <SheetGroup id="test-stack" closeMode="one" baseZIndex={60} zStep={10} offset={16}>
                        <Sheet id="rs-1" open={s1} onOpenChange={setS1} title="One" animation={false}>Body 1</Sheet>
                        <Sheet id="rs-2" open={s2} onOpenChange={setS2} title="Two" animation={false}>Body 2</Sheet>
                        <Sheet id="rs-3" open={s3} onOpenChange={setS3} title="Three" animation={false}>Body 3</Sheet>
                    </SheetGroup>
                </>
            );
        }

        render(<Harness />);
        fireEvent.click(screen.getByText('open-2'));
        fireEvent.click(screen.getByText('open-1'));
        fireEvent.click(screen.getByText('open-3'));

        expect(getSheetGroupStack('test-stack')).toEqual(['rs-2', 'rs-1', 'rs-3']);
        expect(getSheetGroupCount('test-stack')).toBe(3);
        expect(getSheetGroupTop('test-stack')).toBe('rs-3');

        const el2 = document.getElementById('rs-2')!;
        const el1 = document.getElementById('rs-1')!;
        const el3 = document.getElementById('rs-3')!;

        expect(el2.style.zIndex).toBe('60');
        expect(el1.style.zIndex).toBe('70');
        expect(el3.style.zIndex).toBe('80');

        expect(el2.classList.contains('vibe-sheet-backdrop-ghost')).toBe(false);
        expect(el1.classList.contains('vibe-sheet-backdrop-ghost')).toBe(true);
        expect(el3.classList.contains('vibe-sheet-backdrop-ghost')).toBe(true);

        expect(el2.classList.contains('vibe-sheet-underlay')).toBe(true);
        expect(el2.style.getPropertyValue('--vibe-sheet-depth')).toBe('2');
        expect(el1.classList.contains('vibe-sheet-underlay')).toBe(true);
        expect(el1.style.getPropertyValue('--vibe-sheet-depth')).toBe('1');
        expect(el3.classList.contains('vibe-sheet-underlay')).toBe(false);

        act(() => closeTopSheet('test-stack'));
        expect(getSheetGroupStack('test-stack')).toEqual(['rs-2', 'rs-1']);
        expect(el1.classList.contains('vibe-sheet-underlay')).toBe(false);

        act(() => closeSheetGroup('test-stack'));
        expect(getSheetGroupCount('test-stack')).toBe(0);
        expect(changes.length).toBeGreaterThanOrEqual(4);

        window.removeEventListener('sheet-group-change', onChange);
    });

    it('closes one sheet at a time on backdrop click in closeMode="one" (3-sheet trigger demo)', async () => {
        render(<SheetGroupOneDemo />);

        fireEvent.click(screen.getByRole('button', { name: 'Open All 3 Sheets' }));
        expect(getSheetGroupCount('react-grp-one')).toBe(3);

        const topId = getSheetGroupTop('react-grp-one')!;
        const topDialog = document.getElementById(topId) as HTMLDialogElement;
        fireEvent.pointerDown(topDialog, { clientX: 0, clientY: 0 });
        fireEvent.pointerUp(topDialog, { clientX: 0, clientY: 0 });
        expect(getSheetGroupCount('react-grp-one')).toBe(2);

        await act(async () => {
            await new Promise((r) => setTimeout(r, 10));
        });

        const nextId = getSheetGroupTop('react-grp-one')!;
        const nextDialog = document.getElementById(nextId) as HTMLDialogElement;
        fireEvent.pointerDown(nextDialog, { clientX: 0, clientY: 0 });
        fireEvent.pointerUp(nextDialog, { clientX: 0, clientY: 0 });
        expect(getSheetGroupCount('react-grp-one')).toBe(1);
    });

    it('closes only top on Escape and closes all on outside click in closeMode="all" escapeMode="one" (3-sheet trigger demo)', async () => {
        render(<SheetGroupAllDemo />);

        fireEvent.click(screen.getByRole('button', { name: 'Open All 3 Sheets' }));
        expect(getSheetGroupCount('react-grp-all')).toBe(3);

        const topId = getSheetGroupTop('react-grp-all')!;
        const topDialog = document.getElementById(topId) as HTMLDialogElement;
        fireEvent.keyDown(topDialog, { key: 'Escape' });
        expect(getSheetGroupCount('react-grp-all')).toBe(2);

        await act(async () => {
            await new Promise((r) => setTimeout(r, 10));
        });

        const nextId = getSheetGroupTop('react-grp-all')!;
        const nextDialog = document.getElementById(nextId) as HTMLDialogElement;
        fireEvent.pointerDown(nextDialog, { clientX: 0, clientY: 0 });
        fireEvent.pointerUp(nextDialog, { clientX: 0, clientY: 0 });
        expect(getSheetGroupCount('react-grp-all')).toBe(0);
    });

    it('stops closing at dismissible={false} sheet and triggers pop feedback during closeSheetGroup', () => {
        const onTopClose = vi.fn();
        const onLockedClose = vi.fn();
        const onBottomClose = vi.fn();

        render(
            <SheetGroup id="lock-grp" closeMode="all">
                <Sheet id="lk-1" open onOpenChange={onBottomClose} animation={false} title="Bottom">B</Sheet>
                <Sheet id="lk-2" open onOpenChange={onLockedClose} dismissible={false} animation={false} title="Locked">L</Sheet>
                <Sheet id="lk-3" open onOpenChange={onTopClose} animation={false} title="Top">T</Sheet>
            </SheetGroup>,
        );

        act(() => closeSheetGroup('lock-grp'));
        expect(onTopClose).toHaveBeenCalledWith(false);
        expect(onLockedClose).not.toHaveBeenCalled();
        expect(onBottomClose).not.toHaveBeenCalled();
        expect(document.getElementById('lk-2')?.classList.contains('animate-vibe-dismiss-pop')).toBe(true);
    });

    it('supports detached group prop and close-sheet-group window event', () => {
        function Detached() {
            const [a, setA] = React.useState(true);
            const [b, setB] = React.useState(true);
            return (
                <>
                    <SheetGroup id="ext-grp" closeMode="all" />
                    <Sheet id="ext-a" group="ext-grp" open={a} onOpenChange={setA} animation={false} title="A">A</Sheet>
                    <Sheet id="ext-b" group="ext-grp" open={b} onOpenChange={setB} animation={false} title="B">B</Sheet>
                </>
            );
        }

        render(<Detached />);
        expect(getSheetGroupCount('ext-grp')).toBe(2);

        act(() => {
            window.dispatchEvent(new CustomEvent('close-sheet-group', { detail: 'ext-grp' }));
        });
        expect(getSheetGroupCount('ext-grp')).toBe(0);
    });
});
