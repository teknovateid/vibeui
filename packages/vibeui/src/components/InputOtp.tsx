import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldLabel, FieldMessage, buildDescribedBy } from './Field';
import { useFieldError } from './Form';
import {
    getFieldAnimationClass,
    getInputVariantClasses,
    type InputAnimation,
    type InputSize,
    type InputVariant,
} from './Input';

export type InputOtpVariant = Extract<InputVariant, 'default' | 'primary' | 'outline' | 'filled'>;

export interface InputOtpProps {
    id?: string;
    name?: string;
    label?: React.ReactNode;
    description?: React.ReactNode;
    info?: React.ReactNode;
    error?: string | boolean | null;
    errorName?: string;
    length?: number;
    value?: string;
    defaultValue?: string;
    onValueChange?: (value: string) => void;
    onComplete?: (value: string) => void;
    mask?: boolean;
    alphanumeric?: boolean;
    separator?: React.ReactNode;
    separatorAt?: number;
    size?: InputSize;
    variant?: InputOtpVariant;
    animation?: InputAnimation;
    useWebOtp?: boolean;
    autoSubmit?: boolean;
    disabled?: boolean;
    readOnly?: boolean;
    required?: boolean;
    autoFocus?: boolean;
    wrapperClassName?: string;
    className?: string;
}

const OTP_SIZES: Record<InputSize, string> = {
    xs: 'w-7 h-7 text-xs rounded-md',
    sm: 'w-8 h-8 text-xs rounded-md',
    md: 'w-9 h-10 text-base rounded-lg',
    lg: 'w-11 h-11 text-lg rounded-lg',
    xl: 'w-12 h-13 text-xl rounded-xl',
};

function getOtpSlotSizeClass(size: InputSize, length: number): string {
    if (length >= 7) {
        if (size === 'sm') return 'w-7 h-8 sm:w-8 sm:h-8 text-xs rounded-md';
        if (size === 'md') return 'w-7 h-9 sm:w-9 sm:h-10 text-sm sm:text-base rounded-lg';
        if (size === 'lg') return 'w-8 h-10 sm:w-10 sm:h-11 text-base sm:text-lg rounded-lg';
        if (size === 'xl') return 'w-10 h-11 sm:w-12 sm:h-13 text-lg sm:text-xl rounded-xl';
    }
    return OTP_SIZES[size] ?? OTP_SIZES.md;
}

export const InputOtp = React.forwardRef<HTMLInputElement, InputOtpProps>(function InputOtp(
    {
        id,
        name,
        label,
        description,
        info,
        error,
        errorName,
        length = 6,
        value,
        defaultValue = '',
        onValueChange,
        onComplete,
        mask = false,
        alphanumeric = false,
        separator = null,
        separatorAt,
        size = 'md',
        variant = 'primary',
        animation = false,
        useWebOtp = false,
        autoSubmit = false,
        disabled = false,
        readOnly = false,
        required = false,
        autoFocus = false,
        wrapperClassName,
        className,
    },
    ref,
) {
    const safeLength = Math.max(2, Math.min(12, Math.trunc(length)));
    const reactId = React.useId();
    const baseId = id ?? name ?? `vibe-otp-${reactId}`;
    const formError = useFieldError(errorName ?? name ?? '');
    const resolvedError = error !== undefined ? error : formError;
    const hasError = Boolean(resolvedError);
    const describedBy = buildDescribedBy(baseId, { error: resolvedError, description, info });

    const normalize = React.useCallback(
        (raw: string) =>
            alphanumeric
                ? raw.toUpperCase().replace(/[^A-Z0-9]/g, '')
                : raw.replace(/\D/g, ''),
        [alphanumeric],
    );

    const [uncontrolled, setUncontrolled] = React.useState(() =>
        normalize(defaultValue).slice(0, safeLength),
    );
    const current = (value !== undefined ? normalize(value) : uncontrolled).slice(0, safeLength);
    const inputsRef = React.useRef<Array<HTMLInputElement | null>>([]);
    const splitIndex =
        separatorAt !== undefined
            ? Math.max(1, Math.min(safeLength - 1, separatorAt))
            : safeLength >= 4 && safeLength % 2 === 0
              ? safeLength / 2
              : -1;

    const commit = React.useCallback(
        (next: string) => {
            const clipped = next.slice(0, safeLength);
            if (value === undefined) setUncontrolled(clipped);
            onValueChange?.(clipped);
            if (clipped.length === safeLength) {
                onComplete?.(clipped);
                if (autoSubmit) {
                    inputsRef.current[0]?.closest('form')?.requestSubmit?.();
                }
            }
        },
        [autoSubmit, onComplete, onValueChange, safeLength, value],
    );

    React.useEffect(() => {
        if (autoFocus && !disabled && !readOnly) {
            inputsRef.current[0]?.focus();
        }
    }, [autoFocus, disabled, readOnly]);

    React.useEffect(() => {
        if (
            !useWebOtp ||
            alphanumeric ||
            typeof window === 'undefined' ||
            (!('OTPCredential' in window) && !Object.hasOwn(window, 'OTPCredential')) ||
            disabled ||
            readOnly
        ) {
            return;
        }
        const ac = new AbortController();
        const form = inputsRef.current[0]?.closest('form');
        const onFormSubmit = () => ac.abort();
        form?.addEventListener('submit', onFormSubmit);

        const creds = navigator.credentials as unknown as {
            get?: (opts: { otp: { transport: string[] }; signal: AbortSignal }) => Promise<{ code?: string } | null>;
        };
        creds
            ?.get?.({ otp: { transport: ['sms'] }, signal: ac.signal })
            .then((otp) => {
                if (otp?.code) commit(normalize(otp.code));
            })
            .catch(() => {});

        return () => {
            ac.abort();
            form?.removeEventListener('submit', onFormSubmit);
        };
    }, [alphanumeric, commit, disabled, normalize, readOnly, useWebOtp]);

    const chars = Array.from({ length: safeLength }, (_, idx) => current[idx] ?? '');

    const setAt = (index: number, char: string) => {
        const next = chars.slice();
        next[index] = char;
        commit(next.join(''));
    };

    const focusSlot = (idx: number) => {
        const target = inputsRef.current[idx];
        if (target) {
            target.focus();
            target.select();
        }
    };

    return (
        <div className={cn('vibe-input-otp w-fit max-w-full', wrapperClassName)}>
            <FieldLabel
                labelId={label ? `${baseId}-label` : undefined}
                htmlFor={`${baseId}-0`}
                label={label}
                required={required}
                description={description}
                descriptionId={description ? `${baseId}-description` : undefined}
            />
            {name ? <input type="hidden" name={name} value={current} /> : null}

            <div
                className={cn(
                    'inline-flex flex-wrap items-center',
                    safeLength >= 7 ? 'gap-1 sm:gap-1.5' : 'gap-2',
                    getFieldAnimationClass(animation, hasError),
                    className,
                )}
                role="group"
                aria-labelledby={label ? `${baseId}-label` : undefined}
                aria-describedby={describedBy}
            >
                {chars.map((char, idx) => (
                    <React.Fragment key={idx}>
                        {separator && splitIndex > 0 && idx === splitIndex ? (
                            <span aria-hidden="true" className="text-muted-foreground font-mono font-bold select-none px-0.5">
                                {separator}
                            </span>
                        ) : null}
                        <input
                            ref={(el) => {
                                inputsRef.current[idx] = el;
                                if (idx === 0) {
                                    if (typeof ref === 'function') {
                                        ref(el);
                                    } else if (ref) {
                                        ref.current = el;
                                    }
                                }
                            }}
                            id={`${baseId}-${idx}`}
                            type={mask ? 'password' : 'text'}
                            inputMode={alphanumeric ? 'text' : 'numeric'}
                            pattern={alphanumeric ? '[A-Za-z0-9]*' : '[0-9]*'}
                            autoComplete={alphanumeric ? 'off' : idx === 0 ? 'one-time-code' : 'off'}
                            autoCapitalize={alphanumeric ? 'characters' : undefined}
                            spellCheck={alphanumeric ? false : undefined}
                            maxLength={safeLength}
                            value={char}
                            disabled={disabled}
                            readOnly={readOnly}
                            required={required && idx === 0}
                            autoFocus={autoFocus && idx === 0}
                            aria-label={
                                alphanumeric
                                    ? `Character ${idx + 1} of ${safeLength}`
                                    : `Digit ${idx + 1} of ${safeLength}`
                            }
                            aria-invalid={hasError ? 'true' : 'false'}
                            onFocus={(e) => e.currentTarget.select()}
                            onPaste={(e) => {
                                if (disabled || readOnly) return;
                                const text = normalize(e.clipboardData.getData('text') || '');
                                if (!text) return;
                                e.preventDefault();
                                if (text.length >= safeLength) {
                                    commit(text.slice(0, safeLength));
                                    focusSlot(safeLength - 1);
                                    return;
                                }
                                const next = chars.slice();
                                text.split('').forEach((c, offset) => {
                                    if (idx + offset < safeLength) next[idx + offset] = c;
                                });
                                commit(next.join(''));
                                const focusIdx = Math.min(safeLength - 1, idx + text.length);
                                focusSlot(focusIdx);
                            }}
                            onChange={(e) => {
                                if (disabled || readOnly) return;
                                const cleaned = normalize(e.currentTarget.value);
                                if (!cleaned) {
                                    setAt(idx, '');
                                    return;
                                }
                                if (cleaned.length > 1) {
                                    const next = chars.slice();
                                    cleaned.split('').forEach((c, offset) => {
                                        if (idx + offset < safeLength) next[idx + offset] = c;
                                    });
                                    commit(next.join(''));
                                    const focusIdx = Math.min(safeLength - 1, idx + cleaned.length);
                                    focusSlot(focusIdx);
                                    return;
                                }
                                setAt(idx, cleaned);
                                if (idx + 1 < safeLength) focusSlot(idx + 1);
                            }}
                            onKeyDown={(e) => {
                                if (disabled || readOnly) return;
                                if (e.key === 'Backspace') {
                                    if (char) {
                                        e.preventDefault();
                                        setAt(idx, '');
                                    } else if (idx > 0) {
                                        e.preventDefault();
                                        setAt(idx - 1, '');
                                        focusSlot(idx - 1);
                                    }
                                } else if (e.key === 'Delete') {
                                    e.preventDefault();
                                    setAt(idx, '');
                                } else if (e.key === 'ArrowLeft' && idx > 0) {
                                    e.preventDefault();
                                    focusSlot(idx - 1);
                                } else if (e.key === 'ArrowRight' && idx + 1 < safeLength) {
                                    e.preventDefault();
                                    focusSlot(idx + 1);
                                } else if (e.key === 'Home') {
                                    e.preventDefault();
                                    focusSlot(0);
                                } else if (e.key === 'End') {
                                    e.preventDefault();
                                    focusSlot(safeLength - 1);
                                }
                            }}
                            className={cn(
                                'text-center font-mono font-bold tabular-nums transition-colors duration-150 focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed read-only:bg-muted/20 read-only:cursor-default',
                                alphanumeric && 'uppercase',
                                getOtpSlotSizeClass(size, safeLength),
                                getInputVariantClasses(variant, hasError),
                                hasError ? 'text-destructive' : 'text-foreground',
                            )}
                        />
                    </React.Fragment>
                ))}
            </div>

            <FieldMessage id={baseId} error={resolvedError} info={info} />
        </div>
    );
});
