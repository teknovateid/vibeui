import * as React from 'react';
import { fireEvent, render, screen } from '@testing-library/react';
import { afterEach, describe, expect, it, vi } from 'vitest';
import { InputCurrency, InputNumber, InputOtp, InputQuantity } from '..';

describe('Batch 5 Parity (InputNumber, InputCurrency, InputQuantity, InputOtp)', () => {
    afterEach(() => {
        vi.restoreAllMocks();
    });

    it('makes InputNumber stepper buttons clickable alongside suffix, forwards ref, applies animation, and invokes user handlers', () => {
        const ref = React.createRef<HTMLInputElement>();
        const onValueChange = vi.fn();
        const onBlur = vi.fn();

        const { container } = render(
            <InputNumber
                ref={ref}
                name="qty"
                defaultValue={10}
                step={2}
                suffix="kg"
                stepper
                animation="shake"
                error="Invalid"
                onValueChange={onValueChange}
                onBlur={onBlur}
            />,
        );

        const control = container.querySelector('.vibe-input-control') as HTMLElement;
        expect(ref.current).toBeInstanceOf(HTMLInputElement);
        expect(control.className).toContain('tabular-nums');
        expect(control.className).toContain('animate-vibe-shake');

        const suffixGroup = screen.getByText('kg').closest('.shrink-0') as HTMLElement;
        expect(suffixGroup.className).toContain('[&_button]:pointer-events-auto');

        fireEvent.click(screen.getByRole('button', { name: 'Increase value' }));
        expect(onValueChange).toHaveBeenCalledWith(12);

        fireEvent.click(screen.getByRole('button', { name: 'Decrease value' }));
        expect(onValueChange).toHaveBeenCalledWith(10);

        fireEvent.blur(ref.current!);
        expect(onBlur).toHaveBeenCalledTimes(1);
    });

    it('forwards InputCurrency ref, user onBlur, tabular-nums, and keeps raw decimal formatting intact', () => {
        const ref = React.createRef<HTMLInputElement>();
        const onBlur = vi.fn();

        const { container } = render(
            <InputCurrency
                ref={ref}
                name="amount"
                precision={2}
                thousandSeparator="."
                decimalSeparator=","
                defaultValue="1234.5"
                onBlur={onBlur}
            />,
        );

        expect(ref.current).toBeInstanceOf(HTMLInputElement);
        expect((container.querySelector('.vibe-input-control') as HTMLElement).className).toContain('tabular-nums');
        expect(ref.current?.value).toBe('1.234,5');

        fireEvent.blur(ref.current!);
        expect(ref.current?.value).toBe('1.234,50');
        expect(onBlur).toHaveBeenCalledTimes(1);
        expect((container.querySelector('input[type="hidden"][name="amount"]') as HTMLInputElement).value).toBe('1234.5');
    });

    it('supports InputQuantity text draft input, ArrowUp/ArrowDown stepping, ref forwarding, and separated/minimal layout aliases', () => {
        const ref = React.createRef<HTMLInputElement>();
        const onValueChange = vi.fn();

        const { container, rerender } = render(
            <InputQuantity
                ref={ref}
                name="items"
                defaultValue={4}
                min={1}
                max={10}
                step={1}
                layout="separated"
                animation="pop"
                onValueChange={onValueChange}
            />,
        );

        expect(ref.current).toBeInstanceOf(HTMLInputElement);
        expect(ref.current?.type).toBe('text');
        expect(ref.current?.inputMode).toBe('numeric');
        expect((container.querySelector('.vibe-input-control') as HTMLElement).className).toContain('animate-vibe-pop');

        fireEvent.keyDown(ref.current!, { key: 'ArrowUp' });
        expect(onValueChange).toHaveBeenCalledWith(5);

        fireEvent.keyDown(ref.current!, { key: 'ArrowDown' });
        expect(onValueChange).toHaveBeenCalledWith(4);

        fireEvent.change(ref.current!, { target: { value: '' } });
        expect(ref.current?.value).toBe('');
        fireEvent.blur(ref.current!);
        expect(onValueChange).toHaveBeenCalledWith(1);

        rerender(<InputQuantity name="items" layout="minimal" className="rounded-full" defaultValue={2} />);
        expect((container.querySelector('.vibe-input-control') as HTMLElement).className).toContain('bg-muted/50');
    });

    it('renders single one-time-code autocomplete on InputOtp slot 0, supports Home/End/Delete, alphanumeric off, and aborts WebOTP on submit', () => {
        const otpRef = React.createRef<HTMLInputElement>();
        const abortSpy = vi.spyOn(AbortController.prototype, 'abort');
        const getMock = vi.fn(() => new Promise<null>(() => {}));
        Object.defineProperty(window, 'OTPCredential', { value: function OTPCredential() {}, configurable: true });
        Object.assign(navigator, { credentials: { get: getMock } });

        const { container, rerender } = render(
            <form onSubmit={(e) => e.preventDefault()}>
                <InputOtp
                    ref={otpRef}
                    name="otp"
                    label="Verification"
                    length={4}
                    useWebOtp
                    defaultValue="123"
                />
            </form>,
        );

        expect(otpRef.current).toBeInstanceOf(HTMLInputElement);
        const boxes = Array.from(container.querySelectorAll('input:not([type="hidden"])')) as HTMLInputElement[];
        expect(boxes[0]).toHaveAttribute('autocomplete', 'one-time-code');
        expect(boxes[1]).toHaveAttribute('autocomplete', 'off');
        expect(boxes[2]).toHaveAttribute('autocomplete', 'off');
        expect(boxes[3]).toHaveAttribute('autocomplete', 'off');

        const group = screen.getByRole('group');
        expect(group).toHaveAttribute('aria-labelledby');

        boxes[2].focus();
        fireEvent.keyDown(boxes[2], { key: 'Home' });
        expect(document.activeElement).toBe(boxes[0]);

        fireEvent.keyDown(boxes[0], { key: 'End' });
        expect(document.activeElement).toBe(boxes[3]);

        boxes[1].focus();
        fireEvent.keyDown(boxes[1], { key: 'Delete' });
        expect((container.querySelector('input[type="hidden"][name="otp"]') as HTMLInputElement).value).toBe('13');

        fireEvent.submit(boxes[0].closest('form')!);
        expect(abortSpy).toHaveBeenCalled();

        rerender(<InputOtp name="pair_code" length={6} alphanumeric defaultValue="ab-12" />);
        const alphaBoxes = Array.from(container.querySelectorAll('input:not([type="hidden"])')) as HTMLInputElement[];
        expect(alphaBoxes[0]).toHaveAttribute('autocomplete', 'off');
        expect(alphaBoxes[0]).toHaveAttribute('autocapitalize', 'characters');
        expect((container.querySelector('input[type="hidden"][name="pair_code"]') as HTMLInputElement).value).toBe('AB12');

        delete (window as { OTPCredential?: unknown }).OTPCredential;
    });
});
