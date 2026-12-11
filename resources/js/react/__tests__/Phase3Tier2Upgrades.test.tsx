import * as React from 'react';
import { fireEvent, render, screen, waitFor } from '@testing-library/react';
import { afterEach, describe, expect, it, vi } from 'vitest';
import {
    InputMultiple,
    InputOtp,
    Modal,
    Range,
    Sheet,
    Slider,
    Stepper,
    StepperActions,
    StepperFinish,
    StepperNext,
    TextareaPrompt,
    ToastProvider,
    Todo,
    useVibeToast,
} from '..';

afterEach(() => {
    vi.restoreAllMocks();
    window.localStorage.clear();
});

describe('Phase 3 Tier-2 React Component Upgrades', () => {
    it('supports Slider video slides, rich captions, shorthand items, and playButton slot/prop', () => {
        const { container } = render(
            <Slider
                autoplay={3000}
                playButton
                items={[
                    {
                        id: 'vid-1',
                        video: '/demo.mp4',
                        poster: '/poster.jpg',
                        trackSrc: '/caps.vtt',
                        title: 'Launch Keynote',
                        subtitle: 'Product Tour',
                        description: 'Watch the full release walkthrough.',
                        badge: 'New',
                        scrim: true,
                    },
                    {
                        id: 'img-2',
                        src: '/hero.jpg',
                        alt: 'Hero shot',
                        title: 'Hero Card',
                        textPosition: 'card',
                    },
                ]}
            />,
        );

        const video = container.querySelector('video');
        expect(video).not.toBeNull();
        expect(video?.querySelector('source')?.getAttribute('src')).toBe('/demo.mp4');
        expect(video?.querySelector('track')?.getAttribute('kind')).toBe('captions');
        expect(screen.getByText('Launch Keynote')).toBeInTheDocument();
        expect(screen.getByText('Hero Card')).toBeInTheDocument();
        expect(screen.getByRole('button', { name: 'Pause autoplay' })).toBeInTheDocument();
    });

    it('supports Todo card metadata, column quickAdd, navButtons column move, and keyboardNavigation', () => {
        const onMoveGroup = vi.fn();
        const onAdd = vi.fn();

        render(
            <Todo
                layout="board"
                groups={['Backlog', 'Doing']}
                groupColors={{ Backlog: 'primary', Doing: 'success' }}
                navButtons
                quickAdd
                onMoveGroup={onMoveGroup}
                onAdd={onAdd}
                defaultItems={[
                    {
                        id: 't1',
                        title: 'Write docs',
                        completed: false,
                        group: 'Backlog',
                        priority: 'high',
                        badge: 'Docs',
                        assignee: 'alex',
                        dueDate: '2026-12-20',
                        tags: ['react', 'parity'],
                    },
                    {
                        id: 't2',
                        title: 'Ship release',
                        completed: false,
                        group: 'Backlog',
                    },
                ]}
            />,
        );

        expect(screen.getByText('Docs')).toBeInTheDocument();
        expect(screen.getByText('@alex')).toBeInTheDocument();
        expect(screen.getByText('2026-12-20')).toBeInTheDocument();
        expect(screen.getByText('#react')).toBeInTheDocument();

        // Move card to next column using navButtons
        fireEvent.click(screen.getByRole('button', { name: 'Move "Write docs" to next column' }));
        expect(onMoveGroup).toHaveBeenCalledWith('t1', 'Doing', expect.any(Array));

        // Quick-add directly into Doing column
        const quickInput = screen.getByRole('textbox', { name: 'Quick add task to Doing' });
        fireEvent.change(quickInput, { target: { value: 'Verify smoke test' } });
        fireEvent.submit(quickInput.closest('form')!);
        expect(onAdd).toHaveBeenCalledWith('Verify smoke test', 'Doing');
    });

    it('supports Modal persist storage hydration, Sheet persist/variant hooks/bottom swipe, and Toast animation', async () => {
        window.localStorage.setItem('vibe-modal:persisted-modal', JSON.stringify({ open: true }));
        const onModalChange = vi.fn();
        const onSheetChange = vi.fn();

        function ToastProbe() {
            const toast = useVibeToast();
            return (
                <button type="button" onClick={() => toast.success('Animated', undefined)}>
                    Fire Toast
                </button>
            );
        }

        const { container } = render(
            <ToastProvider animation="pop">
                <ToastProbe />
                <Modal id="persisted-modal" persist open={false} onOpenChange={onModalChange} title="Saved Dialog">
                    <input type="text" autoFocus aria-label="Dialog Field" />
                </Modal>
                <Sheet id="side-sheet" variant="sidebar" persist open position="bottom" onOpenChange={onSheetChange} title="Drawer">
                    <p>Body</p>
                </Sheet>
            </ToastProvider>,
        );

        await waitFor(() => expect(onModalChange).toHaveBeenCalledWith(true));

        const dialogSheet = document.getElementById('side-sheet');
        expect(dialogSheet?.className).toContain('vibe-sheet-variant-sidebar');

        const dragHandle = container.querySelector('.vibe-sheet-drag-handle') as HTMLElement | null;
        expect(dragHandle).not.toBeNull();
        fireEvent.pointerDown(dragHandle!, { clientY: 100 });
        fireEvent.pointerMove(dragHandle!, { clientY: 190 });
        fireEvent.pointerUp(dragHandle!);
        expect(onSheetChange).toHaveBeenCalledWith(false);

        fireEvent.click(screen.getByRole('button', { name: 'Fire Toast' }));
        const statusEl = await screen.findByRole('status', { hidden: true });
        expect(statusEl.className).toContain('animate-vibe-pop');
    });

    it('supports InputMultiple badgeVariant & postFormat, Range labels/readOnly, TextareaPrompt lightbox/filesName, Stepper onFinish, and InputOtp autoSubmit', async () => {
        const onFinish = vi.fn();
        const onRangeChange = vi.fn();
        const onSubmitForm = vi.fn((e: React.FormEvent) => e.preventDefault());

        const { container } = render(
            <form onSubmit={onSubmitForm}>
                <InputMultiple
                    name="skills"
                    badgeVariant="primary"
                    postFormat="json"
                    defaultValue={['React', 'TypeScript']}
                />
                <Range
                    min={0}
                    max={100}
                    minLabel="0%"
                    maxLabel="100%"
                    readOnly
                    defaultValue={40}
                    onValueChange={onRangeChange}
                />
                <TextareaPrompt filesName="attachments[]" lightbox />
                <Stepper
                    defaultStep={0}
                    onFinish={onFinish}
                    steps={[{ value: '0', title: 'Only Step', content: 'Done step' }]}
                >
                    <StepperActions>
                        <StepperNext />
                        <StepperFinish>Complete</StepperFinish>
                    </StepperActions>
                </Stepper>
                <InputOtp length={4} autoSubmit defaultValue="" />
            </form>,
        );

        // InputMultiple JSON post format + primary badge styling
        const skillsHidden = container.querySelector('input[type="hidden"][name="skills"]') as HTMLInputElement;
        expect(skillsHidden.value).toBe('["React","TypeScript"]');

        // Range readOnly ignores input changes & renders min/max labels
        expect(screen.getByText('0%')).toBeInTheDocument();
        expect(screen.getByText('100%')).toBeInTheDocument();
        const slider = container.querySelector('input[type="range"]') as HTMLInputElement;
        fireEvent.change(slider, { target: { value: '80' } });
        expect(onRangeChange).not.toHaveBeenCalled();

        // TextareaPrompt filesName input attribute
        const fileInput = container.querySelector('input[type="file"][name="attachments[]"]');
        expect(fileInput).not.toBeNull();

        // StepperFinish invokes Stepper onFinish
        fireEvent.click(screen.getByRole('button', { name: 'Complete' }));
        expect(onFinish).toHaveBeenCalledTimes(1);

        // InputOtp autoSubmit calls form.requestSubmit when full code entered
        const otpBoxes = container.querySelectorAll('input[inputmode="numeric"]');
        expect(otpBoxes).toHaveLength(4);
        fireEvent.change(otpBoxes[0], { target: { value: '1234' } });
        await waitFor(() => expect(onSubmitForm).toHaveBeenCalled());
    });
});
