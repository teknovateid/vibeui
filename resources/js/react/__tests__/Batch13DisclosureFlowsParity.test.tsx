import * as React from 'react';
import { fireEvent, render, screen } from '@testing-library/react';
import { describe, expect, it, vi } from 'vitest';
import {
    Accordion,
    AccordionContent,
    AccordionHeading,
    AccordionItem,
    Stepper,
    StepperActions,
    StepperFinish,
    StepperHeader,
    StepperNext,
    StepperPanel,
    StepperPanels,
    StepperPrevious,
    StepperStep,
    Tabs,
    TabsList,
    TabsPanel,
    TabsPanels,
    TabsTrigger,
} from '..';

describe('Batch 13: Accordion, Tabs & Stepper React parity', () => {
    it('supports Accordion forwardRef, disabled propagation, selected alias, aria-disabled when non-collapsible, and beforematch', () => {
        const rootRef = React.createRef<HTMLDivElement>();
        const itemRef = React.createRef<HTMLDivElement>();
        const headingRef = React.createRef<HTMLButtonElement>();
        const contentRef = React.createRef<HTMLDivElement>();
        const onValueChange = vi.fn();

        render(
            <>
                <Accordion
                    ref={rootRef}
                    type="single"
                    collapsible={false}
                    defaultValue="one"
                    onValueChange={onValueChange}
                >
                    <AccordionItem ref={itemRef} value="one" data-accordion-item-probe="yes">
                        <AccordionHeading ref={headingRef} icon={<span>*</span>}>
                            First Section
                        </AccordionHeading>
                        <AccordionContent ref={contentRef}>First Content</AccordionContent>
                    </AccordionItem>
                    <AccordionItem value="two" title="Second Section">
                        Second Content
                    </AccordionItem>
                </Accordion>

                <Accordion disabled defaultValue="locked">
                    <AccordionItem value="locked" title="Locked Section">
                        Locked Content
                    </AccordionItem>
                </Accordion>
            </>,
        );

        expect(Accordion.displayName).toBe('Accordion');
        expect(AccordionItem.displayName).toBe('AccordionItem');
        expect(AccordionHeading.displayName).toBe('AccordionHeading');
        expect(AccordionContent.displayName).toBe('AccordionContent');

        expect(rootRef.current).toBeInstanceOf(HTMLDivElement);
        expect(itemRef.current).toHaveAttribute('data-accordion-item', '');
        expect(headingRef.current).toBeInstanceOf(HTMLButtonElement);
        expect(contentRef.current).toBeInstanceOf(HTMLDivElement);

        // Non-collapsible active trigger uses aria-disabled="true" while staying focusable
        expect(headingRef.current).toHaveAttribute('aria-expanded', 'true');
        expect(headingRef.current).toHaveAttribute('aria-disabled', 'true');
        expect(headingRef.current).not.toBeDisabled();

        fireEvent.click(headingRef.current!);
        expect(onValueChange).not.toHaveBeenCalled();

        // Find-in-page beforematch switches open section
        const secondBtn = screen.getByRole('button', { name: 'Second Section' });
        const secondPanel = document.getElementById(secondBtn.getAttribute('aria-controls')!)!;
        expect(secondPanel).toHaveAttribute('hidden', 'until-found');
        fireEvent(secondPanel, new Event('beforematch', { bubbles: true }));
        expect(onValueChange).toHaveBeenCalledWith('two');

        // Disabled root disables child triggers
        expect(screen.getByRole('button', { name: 'Locked Section' })).toBeDisabled();
    });

    it('supports Tabs forwardRef, auto-selection of first enabled tab, tablist accessible name, href tabs, hidden=until-found, and active-only panel tabIndex', () => {
        const tabsRef = React.createRef<HTMLDivElement>();
        const listRef = React.createRef<HTMLDivElement>();
        const panelRef = React.createRef<HTMLDivElement>();

        render(
            <Tabs ref={tabsRef}>
                <TabsList ref={listRef} label="Workspace Views">
                    <TabsTrigger value="disabled" disabled>
                        Disabled
                    </TabsTrigger>
                    <TabsTrigger value="overview" badge="2">
                        Overview
                    </TabsTrigger>
                    <TabsTrigger value="docs" href="/docs/overview">
                        Docs Link
                    </TabsTrigger>
                </TabsList>
                <TabsPanels>
                    <TabsPanel value="disabled">Disabled Panel</TabsPanel>
                    <TabsPanel ref={panelRef} value="overview">
                        Overview Panel Body
                    </TabsPanel>
                    <TabsPanel value="docs">Docs Panel Body</TabsPanel>
                </TabsPanels>
            </Tabs>,
        );

        expect(Tabs.displayName).toBe('Tabs');
        expect(TabsList.displayName).toBe('TabsList');
        expect(TabsTrigger.displayName).toBe('TabsTrigger');
        expect(TabsPanel.displayName).toBe('TabsPanel');

        expect(tabsRef.current).toBeInstanceOf(HTMLDivElement);
        expect(listRef.current).toBeInstanceOf(HTMLDivElement);

        const tablist = screen.getByRole('tablist', { name: 'Workspace Views' });
        expect(tablist).toHaveAttribute('aria-orientation', 'horizontal');

        // First enabled tab ('overview') is auto-selected instead of disabled first tab
        const overviewTab = screen.getByRole('tab', { name: /Overview/i });
        expect(overviewTab).toHaveAttribute('aria-selected', 'true');
        expect(panelRef.current).toHaveAttribute('tabindex', '0');
        expect(panelRef.current).not.toHaveAttribute('hidden');

        // Hidden panel has hidden="until-found" and no tabindex
        const docsPanel = document.getElementById(screen.getByRole('tab', { name: 'Docs Link' }).getAttribute('aria-controls')!)!;
        expect(docsPanel).toHaveAttribute('hidden', 'until-found');
        expect(docsPanel).not.toHaveAttribute('tabindex');

        // Keyboard arrow moves focus to href link tab without activating navigation click
        overviewTab.focus();
        fireEvent.keyDown(tablist, { key: 'ArrowRight' });
        const linkTab = screen.getByRole('tab', { name: 'Docs Link' });
        expect(linkTab).toHaveFocus();
        expect(linkTab.tagName).toBe('A');
        expect(overviewTab).toHaveAttribute('aria-selected', 'true');

        // beforematch reveals hidden panel
        fireEvent(docsPanel, new Event('beforematch', { bubbles: true }));
        expect(linkTab).toHaveAttribute('aria-selected', 'true');
    });

    it('supports Stepper forwardRef, linear error blocking, disabled-step skipping, roving header keyboard, lazy panels, and hideOnLast', () => {
        const stepperRef = React.createRef<HTMLDivElement>();
        const headerRef = React.createRef<HTMLElement>();
        const finishRef = React.createRef<HTMLButtonElement>();
        const onFinish = vi.fn();

        function StepperHarness({ step1Error }: { step1Error: boolean }) {
            return (
                <Stepper ref={stepperRef} defaultStep="1" linear onFinish={onFinish}>
                    <StepperHeader ref={headerRef}>
                        <StepperStep step="1" title="Account" error={step1Error} />
                        <StepperStep step="2" title="Disabled Step" disabled />
                        <StepperStep step="3" title="Confirm" />
                    </StepperHeader>
                    <StepperPanels>
                        <StepperPanel step="1">Step 1 Body</StepperPanel>
                        <StepperPanel step="2">Step 2 Body</StepperPanel>
                        <StepperPanel step="3" lazy>
                            Step 3 Lazy Body
                        </StepperPanel>
                    </StepperPanels>
                    <StepperActions>
                        <StepperPrevious />
                        <StepperNext hideOnLast={false} />
                        <StepperFinish ref={finishRef} />
                    </StepperActions>
                </Stepper>
            );
        }

        const { rerender } = render(<StepperHarness step1Error />);

        expect(Stepper.displayName).toBe('Stepper');
        expect(StepperHeader.displayName).toBe('StepperHeader');
        expect(StepperStep.displayName).toBe('StepperStep');
        expect(StepperPanel.displayName).toBe('StepperPanel');
        expect(StepperFinish.displayName).toBe('StepperFinish');

        expect(stepperRef.current).toBeInstanceOf(HTMLDivElement);
        expect(headerRef.current).toBeInstanceOf(HTMLElement);

        const tablist = screen.getByRole('tablist');
        expect(tablist).toHaveAttribute('aria-orientation', 'horizontal');

        // Lazy panel 3 is not mounted yet, and inactive panel has no tabindex
        expect(screen.queryByText('Step 3 Lazy Body')).toBeNull();

        // Linear step with error blocks Next and locks step 3 button
        const step3Btn = screen.getByRole('tab', { name: /Confirm/i });
        expect(step3Btn).toBeDisabled();
        fireEvent.click(screen.getByRole('button', { name: 'Next' }));
        expect(screen.getByRole('tab', { name: /Account/i })).toHaveAttribute('aria-selected', 'true');

        // Clear error -> Next skips disabled step 2 and lands on step 3
        rerender(<StepperHarness step1Error={false} />);
        fireEvent.click(screen.getByRole('button', { name: 'Next' }));
        expect(step3Btn).toHaveAttribute('aria-selected', 'true');
        expect(step3Btn).toHaveAttribute('aria-controls');
        expect(screen.getByText('Step 3 Lazy Body')).toBeInTheDocument();

        // Clicking Next on last step when hideOnLast=false triggers onFinish
        expect(finishRef.current).toBeInstanceOf(HTMLButtonElement);
        fireEvent.click(screen.getByRole('button', { name: 'Next' }));
        expect(onFinish).toHaveBeenCalledTimes(1);

        // Home key moves focus & step back to step 1 while keeping completed state
        step3Btn.focus();
        fireEvent.keyDown(tablist, { key: 'Home' });
        expect(screen.getByRole('tab', { name: /Account/i })).toHaveFocus();
        expect(screen.getByRole('tab', { name: /Account/i })).toHaveAttribute('aria-selected', 'true');
        expect(step3Btn).not.toBeDisabled();
    });
});
