import * as React from 'react';
import { afterEach, describe, expect, it } from 'vitest';
import { cleanup, fireEvent, render, screen } from '@testing-library/react';
import {
    Accordion,
    AccordionContent,
    AccordionHeading,
    AccordionItem,
    AlertProvider,
    Button,
    Dropdown,
    DropdownItem,
    DropdownMenu,
    DropdownTrigger,
    Modal,
    Select,
    Stat,
    Stepper,
    StepperHeader,
    StepperPanel,
    StepperPanels,
    StepperStep,
    Tabs,
    TabsList,
    TabsPanel,
    TabsPanels,
    TabsTrigger,
    ToastProvider,
    VibeMotion,
    configureVibe,
    resetVibeConfig,
    useVibeAlert,
    useVibeMotion,
    useVibeToast,
} from '..';

describe('Vibe UI React Motion & component integration', () => {
    afterEach(() => {
        cleanup();
        resetVibeConfig();
    });

    it('runs useVibeMotion hook across triggers and respects configureVibe({ motion: { enabled: false } })', () => {
        function HookDemo({ trigger }: { trigger: 'load' | 'click' | 'hover' }) {
            const ref = React.useRef<HTMLDivElement>(null);
            useVibeMotion(ref, { preset: 'fadeUp', trigger, ease: 'popover' });
            return (
                <div ref={ref} data-testid="motion-box">
                    Motion Node
                </div>
            );
        }

        const { rerender } = render(<HookDemo trigger="load" />);
        const box = screen.getByTestId('motion-box');
        expect(box).toBeInTheDocument();

        rerender(<HookDemo trigger="click" />);
        fireEvent.click(box);

        rerender(<HookDemo trigger="hover" />);
        fireEvent.mouseEnter(box);

        configureVibe({ motion: { enabled: false } });
        expect(VibeMotion.presets().length).toBeGreaterThanOrEqual(15);
    });

    it('renders upgraded interactive components cleanly with defaults and animation={false} opt-out', () => {
        function OverlayHarness() {
            const [open, setOpen] = React.useState(true);
            const [optOutOpen, setOptOutOpen] = React.useState(true);
            const alertCtrl = useVibeAlert();
            const toastCtrl = useVibeToast();

            return (
                <div>
                    <Button onClick={() => void alertCtrl.alert({ title: 'Spring Notice', message: 'Check motion' })}>
                        Open Alert
                    </Button>
                    <Button onClick={() => toastCtrl.success('Toast saved!')}>
                        Show Toast
                    </Button>

                    <Modal open={open} onOpenChange={setOpen} title="Animated Modal">
                        Body content
                    </Modal>
                    <Modal open={optOutOpen} onOpenChange={setOptOutOpen} animation={false} title="Static Modal">
                        Opted out
                    </Modal>

                    <Dropdown animation={false}>
                        <DropdownTrigger>Actions</DropdownTrigger>
                        <DropdownMenu>
                            <DropdownItem>Edit</DropdownItem>
                        </DropdownMenu>
                    </Dropdown>

                    <Tabs defaultValue="tab-1">
                        <TabsList>
                            <TabsTrigger value="tab-1">One</TabsTrigger>
                            <TabsTrigger value="tab-2">Two</TabsTrigger>
                        </TabsList>
                        <TabsPanels>
                            <TabsPanel value="tab-1">Panel 1</TabsPanel>
                            <TabsPanel value="tab-2">Panel 2</TabsPanel>
                        </TabsPanels>
                    </Tabs>

                    <Accordion defaultValue="acc-1">
                        <AccordionItem value="acc-1">
                            <AccordionHeading>Question</AccordionHeading>
                            <AccordionContent>Answer</AccordionContent>
                        </AccordionItem>
                    </Accordion>

                    <Stepper defaultStep="1">
                        <StepperHeader>
                            <StepperStep value="1" title="Account" />
                            <StepperStep value="2" title="Billing" />
                        </StepperHeader>
                        <StepperPanels>
                            <StepperPanel value="1">Step 1 Content</StepperPanel>
                            <StepperPanel value="2">Step 2 Content</StepperPanel>
                        </StepperPanels>
                    </Stepper>

                    <Stat label="Revenue" value="$12,450" change="+14%" trend="up" />
                </div>
            );
        }

        render(
            <ToastProvider>
                <AlertProvider>
                    <OverlayHarness />
                </AlertProvider>
            </ToastProvider>,
        );

        expect(screen.getByText('Animated Modal')).toBeInTheDocument();
        expect(screen.getByText('Static Modal')).toBeInTheDocument();
        expect(screen.getByText('$12,450')).toBeInTheDocument();

        fireEvent.click(screen.getByRole('tab', { name: 'Two' }));
        expect(screen.getByText('Panel 2')).toBeVisible();

        fireEvent.click(screen.getByRole('tab', { name: /Billing/i }));
        expect(screen.getByText('Step 2 Content')).toBeVisible();

        fireEvent.click(screen.getByRole('button', { name: 'Actions' }));
        expect(screen.getByRole('menuitem', { name: 'Edit' })).toBeInTheDocument();

        fireEvent.click(screen.getByRole('button', { name: 'Show Toast' }));
        expect(screen.getByText('Toast saved!')).toBeInTheDocument();
    });

    it('preserves opaque surface styles on Select dropdowns inside clipping ancestors', () => {
        const { container } = render(
            <div style={{ overflowX: 'clip' }}>
                <Select
                    label="Preset"
                    defaultValue="fadeUp"
                    options={[
                        { value: 'fadeIn', label: 'fadeIn' },
                        { value: 'fadeUp', label: 'fadeUp' },
                    ]}
                />
            </div>,
        );

        fireEvent.click(screen.getByRole('combobox'));
        const dropdown = container.querySelector('.vibe-select-dropdown') as HTMLElement;
        expect(dropdown).not.toBeNull();
        expect(dropdown.className).toContain('bg-popover');
        expect(dropdown.className).toContain('border-border');
        expect(dropdown.className).toContain('p-0');
        expect(dropdown.style.background).not.toBe('transparent');
        expect(dropdown.style.border).not.toBe('0px');
    });

    it('synchronizes VibeMotion runtime config with appearance settings tokens and reduced motion', () => {
        VibeMotion.configure({ enabled: true, page: true, feel: 'popover', preset: 'fadeUp' });
        expect(VibeMotion.isReducedMotion()).toBe(false);
        expect(VibeMotion.getConfig()).toEqual({ enabled: true, page: true, feel: 'popover', preset: 'fadeUp' });

        VibeMotion.configure({ enabled: false, page: false, feel: 'snappy', preset: 'blurIn' });
        expect(VibeMotion.isReducedMotion()).toBe(true);
        expect(document.documentElement.classList.contains('vibe-reduce-motion')).toBe(true);
        expect(document.documentElement.classList.contains('vibe-no-page-motion')).toBe(true);
        expect(VibeMotion.getConfig()).toEqual({ enabled: false, page: false, feel: 'snappy', preset: 'blurIn' });

        VibeMotion.configure({ enabled: null, page: null, feel: null, preset: null });
        document.documentElement.classList.remove('vibe-reduce-motion', 'vibe-no-page-motion');
        window.localStorage.setItem('vibe-theme-tokens', JSON.stringify({ reduceMotion: true, motionPage: false, motionFeel: 'soft', motionPreset: 'zoomIn' }));
        expect(VibeMotion.isReducedMotion()).toBe(true);
        expect(VibeMotion.getConfig()).toEqual({ enabled: false, page: false, feel: 'soft', preset: 'zoomIn' });
        window.localStorage.removeItem('vibe-theme-tokens');
    });
});
