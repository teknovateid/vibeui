import React from 'react';
import { fireEvent, render, screen } from '@testing-library/react';
import { describe, expect, it, vi } from 'vitest';
import {
    Checkbox,
    CheckboxGroup,
    Radio,
    RadioGroup,
    Switch,
    SwitchGroup,
    SwitchGroupAll,
    VibeForm,
} from '..';

describe('Batch 7 Choice Controls parity with Blade', () => {
    describe('Checkbox & CheckboxGroup', () => {
        it('forwards ref, links FormContext error + description in aria-describedby, and sets DOM indeterminate', () => {
            const ref = React.createRef<HTMLInputElement>();
            render(
                <VibeForm errors={{ terms: 'Must accept terms' }}>
                    <Checkbox
                        ref={ref}
                        id="terms-cb"
                        name="terms"
                        label="Accept Terms"
                        description="Required for account creation"
                        indeterminate
                    />
                </VibeForm>,
            );

            const input = screen.getByRole('checkbox', { name: /Accept Terms/i }) as HTMLInputElement;
            expect(ref.current).toBe(input);
            expect(input.indeterminate).toBe(true);
            expect(input.getAttribute('aria-invalid')).toBe('true');
            expect(input.getAttribute('aria-describedby')).toBe('terms-cb-error terms-cb-description');
            expect(screen.getByRole('alert')).toHaveTextContent('Must accept terms');
        });

        it('applies w-full + h-full + high-contrast focus ring on card variant and supports indicator={false}', () => {
            const { container, rerender } = render(
                <Checkbox id="card-cb" card label="Pro Plan" description="Full access" />,
            );

            const wrapper = container.querySelector('.vibe-checkbox');
            const label = container.querySelector('.vibe-checkbox-card');
            expect(wrapper?.className).toContain('w-full');
            expect(label?.className).toContain('h-full');
            expect(label?.className).toContain('has-focus-visible:ring-ring');
            expect(container.querySelector('.vibe-checkbox-box')).not.toBeNull();

            rerender(<Checkbox id="hidden-cb" label="Borderless" indicator={false} />);
            expect(container.querySelector('.vibe-checkbox-box')).toBeNull();
        });

        it('forwards CheckboxGroup ref, exposes data-state & is-mixed/is-all classes, and toggles checkAll', () => {
            const groupRef = React.createRef<HTMLFieldSetElement>();
            const onValueChange = vi.fn();

            const { rerender } = render(
                <CheckboxGroup
                    ref={groupRef}
                    label="Permissions"
                    checkAll
                    value={['read']}
                    onValueChange={onValueChange}
                >
                    <Checkbox value="read" label="Read" />
                    <Checkbox value="write" label="Write" />
                </CheckboxGroup>,
            );

            expect(groupRef.current).toBeInstanceOf(HTMLFieldSetElement);
            expect(groupRef.current?.getAttribute('data-state')).toBe('mixed');
            expect(groupRef.current?.className).toContain('is-mixed');

            const master = screen.getByRole('checkbox', { name: 'Select all' }) as HTMLInputElement;
            expect(master.indeterminate).toBe(true);

            fireEvent.click(master);
            expect(onValueChange).toHaveBeenCalledWith(['read', 'write']);

            rerender(
                <CheckboxGroup
                    ref={groupRef}
                    label="Permissions"
                    checkAll
                    value={['read', 'write']}
                    onValueChange={onValueChange}
                >
                    <Checkbox value="read" label="Read" />
                    <Checkbox value="write" label="Write" />
                </CheckboxGroup>,
            );

            expect(groupRef.current?.getAttribute('data-state')).toBe('all');
            expect(groupRef.current?.className).toContain('is-all');
            expect(master.indeterminate).toBe(false);
        });
    });

    describe('Radio & RadioGroup', () => {
        it('forwards ref on Radio and RadioGroup, supports vibe-radio-group, grid columns, and links aria-describedby', () => {
            const groupRef = React.createRef<HTMLFieldSetElement>();
            const radioRef = React.createRef<HTMLInputElement>();

            const { container } = render(
                <RadioGroup
                    ref={groupRef}
                    id="tier-group"
                    name="tier"
                    label="Billing Tier"
                    description="Choose a billing cadence"
                    error="Selection required"
                    orientation="grid"
                    columns={3}
                >
                    <Radio
                        ref={radioRef}
                        id="tier-monthly"
                        value="monthly"
                        label="Monthly"
                        description="Billed every month"
                        error="Monthly unavailable"
                    />
                    <Radio value="yearly" label="Yearly" />
                </RadioGroup>,
            );

            expect(groupRef.current).toBeInstanceOf(HTMLFieldSetElement);
            expect(groupRef.current?.className).toContain('vibe-radio-group');
            expect(groupRef.current?.getAttribute('aria-invalid')).toBe('true');
            expect(groupRef.current?.getAttribute('aria-describedby')).toBe('tier-group-error tier-group-description');
            expect(container.querySelector('.md\\:grid-cols-3')).not.toBeNull();

            expect(radioRef.current).toBeInstanceOf(HTMLInputElement);
            expect(radioRef.current?.getAttribute('aria-describedby')).toBe('tier-monthly-error tier-monthly-description');
            expect(container.querySelector('.radio-dot.bg-destructive')).not.toBeNull();
        });

        it('disables descendant radios via disabled fieldset and supports indicator={false}', () => {
            const { container } = render(
                <RadioGroup label="Disabled Group" disabled>
                    <Radio value="a" label="Option A" indicator={false} />
                </RadioGroup>,
            );

            const radio = screen.getByRole('radio', { name: 'Option A' }) as HTMLInputElement;
            expect(radio).toBeDisabled();
            expect(container.querySelector('.radio-dot')).toBeNull();
        });
    });

    describe('Switch & SwitchGroup', () => {
        it('renders native html switch attribute, role="switch", aria-hidden visuals, and dark-mode secondary track contrast', () => {
            const { container } = render(
                <Switch
                    id="alerts-sw"
                    variant="secondary"
                    label="Alerts"
                    description="Receive push updates"
                    defaultChecked
                />,
            );

            const input = screen.getByRole('switch', { name: /Alerts/i });
            expect(input).toHaveAttribute('switch');
            expect(input.getAttribute('aria-describedby')).toBe('alerts-sw-description');

            const track = input.nextElementSibling as HTMLElement;
            expect(track.getAttribute('aria-hidden')).toBe('true');
            expect(track.className).toContain('dark:peer-checked:bg-zinc-600');
            expect(track.className).toContain('peer-focus-visible:ring-ring');

            const thumb = track.nextElementSibling as HTMLElement;
            expect(thumb.getAttribute('aria-hidden')).toBe('true');
            expect(container.querySelector('label')?.className).toContain('has-disabled:opacity-60');
        });

        it('forwards SwitchGroup ref and keeps SwitchGroupAll strictly binary (never indeterminate)', () => {
            const groupRef = React.createRef<HTMLFieldSetElement>();
            render(
                <SwitchGroup
                    ref={groupRef}
                    id="notif-group"
                    label="Channels"
                    description="Toggle notification delivery"
                    error="Enable at least one"
                >
                    <SwitchGroupAll label="All Channels" />
                    <Switch value="email" label="Email" defaultChecked />
                    <Switch value="sms" label="SMS" />
                </SwitchGroup>,
            );

            expect(groupRef.current).toBeInstanceOf(HTMLFieldSetElement);
            expect(groupRef.current?.getAttribute('data-state')).toBe('mixed');
            expect(groupRef.current?.getAttribute('aria-invalid')).toBe('true');
            expect(groupRef.current?.getAttribute('aria-describedby')).toBe('notif-group-error notif-group-description');

            const master = screen.getByRole('switch', { name: 'All Channels' }) as HTMLInputElement;
            expect(master.indeterminate).toBe(false);
        });
    });
});
