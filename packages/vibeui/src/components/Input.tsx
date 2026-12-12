import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldLabel, FieldMessage, buildDescribedBy } from './Field';
import { useFieldError } from './Form';

export type InputSize = 'xs' | 'sm' | 'md' | 'lg' | 'xl';
export type InputVariant = 'default' | 'primary' | 'outline' | 'filled' | 'flush' | 'ghost';
export type InputAnimation = boolean | 'auto' | 'shake' | 'pop' | 'bounce' | 'pulse' | 'wobble';

export function getFieldAnimationClass(animation?: InputAnimation, hasError?: boolean): string {
    if (animation === true || animation === 'auto') {
        return hasError ? 'animate-vibe-shake' : '';
    }
    switch (animation) {
        case 'shake':
            return 'animate-vibe-shake';
        case 'pop':
        case 'bounce':
            return 'animate-vibe-pop';
        case 'pulse':
            return 'animate-vibe-pulse';
        case 'wobble':
            return 'animate-vibe-wobble';
        default:
            return '';
    }
}

export interface InputProps extends Omit<React.InputHTMLAttributes<HTMLInputElement>, 'size' | 'prefix'> {
    label?: React.ReactNode;
    description?: React.ReactNode;
    info?: React.ReactNode;
    error?: string | boolean | null;
    errorName?: string;
    size?: InputSize;
    variant?: InputVariant;
    animation?: InputAnimation;
    icon?: React.ReactNode;
    leadingIcon?: React.ReactNode;
    trailingIcon?: React.ReactNode;
    prefix?: React.ReactNode;
    suffix?: React.ReactNode;
    viewable?: boolean;
    togglePasswordLabel?: string;
    wrapperClassName?: string;
}

export const INPUT_SIZE_CONFIG: Record<
    InputSize,
    {
        heightText: string;
        radius: string;
        leadingPad: string;
        trailingPad: string;
        plDefault: string;
        prDefault: string;
        iconSize: string;
        affixText: string;
        inputFont: string;
    }
> = {
    xs: {
        heightText: 'h-7 text-xs',
        radius: 'rounded-md',
        leadingPad: 'pl-2 pr-1',
        trailingPad: 'pr-2 pl-1',
        plDefault: 'pl-2.5',
        prDefault: 'pr-2.5',
        iconSize: 'size-3.5 [&>svg]:size-3.5',
        affixText: 'text-xs',
        inputFont: 'text-xs',
    },
    sm: {
        heightText: 'h-8 text-xs',
        radius: 'rounded-md',
        leadingPad: 'pl-2.5 pr-1.5',
        trailingPad: 'pr-2.5 pl-1.5',
        plDefault: 'pl-3',
        prDefault: 'pr-3',
        iconSize: 'size-3.5 [&>svg]:size-3.5',
        affixText: 'text-xs',
        inputFont: 'text-xs',
    },
    md: {
        heightText: 'h-9 text-sm',
        radius: 'rounded-lg',
        leadingPad: 'pl-3 pr-1.5',
        trailingPad: 'pr-3 pl-1.5',
        plDefault: 'pl-3.5',
        prDefault: 'pr-3.5',
        iconSize: 'size-4 [&>svg]:size-4',
        affixText: 'text-xs',
        inputFont: 'text-sm',
    },
    lg: {
        heightText: 'h-10 text-sm',
        radius: 'rounded-lg',
        leadingPad: 'pl-3.5 pr-2',
        trailingPad: 'pr-3.5 pl-2',
        plDefault: 'pl-4',
        prDefault: 'pr-4',
        iconSize: 'size-4.5 [&>svg]:size-4.5',
        affixText: 'text-sm',
        inputFont: 'text-sm',
    },
    xl: {
        heightText: 'h-11 text-base',
        radius: 'rounded-xl',
        leadingPad: 'pl-4 pr-2.5',
        trailingPad: 'pr-4 pl-2.5',
        plDefault: 'pl-5',
        prDefault: 'pr-5',
        iconSize: 'size-5 [&>svg]:size-5',
        affixText: 'text-sm',
        inputFont: 'text-base',
    },
};

export function getInputVariantClasses(variant: InputVariant, hasError: boolean): string {
    if (hasError) {
        switch (variant) {
            case 'filled':
                return 'bg-destructive/10 border border-destructive focus-within:bg-background focus-within:border-destructive focus-within:ring-2 focus-within:ring-destructive/20';
            case 'flush':
                return 'border-b border-destructive bg-transparent focus-within:border-destructive focus-within:ring-0';
            case 'ghost':
                return 'border-transparent text-destructive bg-transparent focus-within:ring-2 focus-within:ring-destructive/20';
            default:
                return 'border border-destructive bg-background shadow-2xs focus-within:border-destructive focus-within:ring-2 focus-within:ring-destructive/20';
        }
    }

    switch (variant) {
        case 'filled':
            return 'bg-muted/60 border border-transparent hover:bg-muted/80 focus-within:bg-background focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20';
        case 'flush':
            return 'border-b border-input bg-transparent focus-within:border-primary focus-within:ring-0';
        case 'ghost':
            return 'border-transparent bg-transparent hover:bg-muted/40 focus-within:bg-transparent focus-within:ring-2 focus-within:ring-primary/20';
        case 'outline':
            return 'border border-input bg-background shadow-2xs focus-within:border-ring focus-within:ring-2 focus-within:ring-ring/20';
        default:
            return 'border border-input bg-background shadow-2xs focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20';
    }
}

export const Input = React.forwardRef<HTMLInputElement, InputProps>(function Input(
    {
        id,
        name,
        type = 'text',
        label,
        required,
        description,
        info,
        error,
        errorName,
        size = 'md',
        variant = 'primary',
        animation = false,
        icon,
        leadingIcon,
        trailingIcon,
        prefix,
        suffix,
        viewable = false,
        togglePasswordLabel = 'Show password',
        disabled = false,
        readOnly = false,
        wrapperClassName,
        className,
        ...props
    },
    ref,
) {
    const reactId = React.useId();
    const inputId = id ?? name ?? `vibe-input-${reactId}`;
    const [showPassword, setShowPassword] = React.useState(false);

    const formFieldError = useFieldError(errorName ?? name ?? '');
    const resolvedError = error !== undefined ? error : formFieldError;
    const hasError = Boolean(resolvedError);
    const isViewable = viewable && type === 'password';
    const resolvedType = isViewable ? (showPassword ? 'text' : 'password') : type;
    const resolvedLeadingIcon = leadingIcon ?? icon;
    const hasLeading = Boolean(resolvedLeadingIcon || prefix);
    const hasTrailing = Boolean(trailingIcon || suffix || isViewable);
    const sc = INPUT_SIZE_CONFIG[size] ?? INPUT_SIZE_CONFIG.md;

    const leadingPadding = variant === 'flush' ? 'pl-0 pr-1.5' : sc.leadingPad;
    const trailingPadding = variant === 'flush' ? 'pr-0 pl-1.5' : sc.trailingPad;
    const inputPadding =
        variant === 'flush'
            ? 'px-0'
            : cn(hasLeading ? 'pl-0' : sc.plDefault, hasTrailing ? 'pr-0' : sc.prDefault);

    const describedBy = buildDescribedBy(inputId, { error: resolvedError, description, info });

    return (
        <div className={cn('vibe-input w-full', wrapperClassName)}>
            <FieldLabel
                htmlFor={inputId}
                label={label}
                required={required}
                description={description}
                descriptionId={description ? `${inputId}-description` : undefined}
            />

            <div
                className={cn(
                    'vibe-input-control relative w-full flex items-center transition-colors duration-150 cursor-text overflow-hidden',
                    variant === 'flush' ? `${sc.heightText} rounded-none px-0` : `${sc.heightText} ${sc.radius}`,
                    getInputVariantClasses(variant, hasError),
                    disabled && 'opacity-50 pointer-events-none bg-muted/40 cursor-not-allowed',
                    !disabled && readOnly && 'bg-muted/20 cursor-default',
                    getFieldAnimationClass(animation, hasError),
                    className,
                )}
                onClick={(event) => {
                    const target = event.target as HTMLElement;
                    if (!target.closest('button, a, input')) {
                        const inputEl = event.currentTarget.querySelector('input');
                        inputEl?.focus();
                    }
                }}
            >
                {hasLeading ? (
                    <div
                        className={cn(
                            'flex items-center gap-1.5 shrink-0 text-muted-foreground select-none pointer-events-none [&_button]:pointer-events-auto [&_a]:pointer-events-auto',
                            leadingPadding,
                        )}
                    >
                        {resolvedLeadingIcon ? (
                            <span className={cn('flex items-center justify-center shrink-0', sc.iconSize)}>
                                {resolvedLeadingIcon}
                            </span>
                        ) : null}
                        {prefix ? <span className={cn('font-medium', sc.affixText)}>{prefix}</span> : null}
                    </div>
                ) : null}

                <input
                    ref={ref}
                    id={inputId}
                    name={name}
                    type={resolvedType}
                    required={required}
                    disabled={disabled}
                    readOnly={readOnly}
                    aria-invalid={hasError ? 'true' : 'false'}
                    aria-describedby={describedBy}
                    className={cn(
                        'w-full flex-1 min-w-0 h-full bg-transparent border-0 py-0 focus:outline-none focus:ring-0 disabled:pointer-events-none read-only:cursor-default',
                        sc.inputFont,
                        inputPadding,
                        hasError ? 'text-destructive placeholder:text-destructive/50' : 'text-foreground placeholder:text-muted-foreground',
                    )}
                    {...props}
                />

                {hasTrailing ? (
                    <div
                        className={cn(
                            'flex items-center gap-1.5 shrink-0 text-muted-foreground select-none pointer-events-none [&_button]:pointer-events-auto [&_a]:pointer-events-auto',
                            trailingPadding,
                        )}
                    >
                        {suffix ? <span className={cn('font-medium', sc.affixText)}>{suffix}</span> : null}
                        {trailingIcon ? (
                            <span className={cn('flex items-center justify-center shrink-0', sc.iconSize)}>
                                {trailingIcon}
                            </span>
                        ) : null}
                        {isViewable ? (
                            <button
                                type="button"
                                onClick={(event) => {
                                    event.stopPropagation();
                                    setShowPassword((prev) => !prev);
                                }}
                                aria-label={togglePasswordLabel}
                                aria-pressed={showPassword}
                                className="inline-flex items-center justify-center min-w-6 min-h-6 rounded-md text-muted-foreground hover:text-foreground transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                            >
                                {showPassword ? (
                                    <svg
                                        className={cn(sc.iconSize)}
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        strokeWidth="1.75"
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                        aria-hidden="true"
                                    >
                                        <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24" />
                                        <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68" />
                                        <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61" />
                                        <line x1="2" x2="22" y1="2" y2="22" />
                                    </svg>
                                ) : (
                                    <svg
                                        className={cn(sc.iconSize)}
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        strokeWidth="1.75"
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                        aria-hidden="true"
                                    >
                                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                )}
                            </button>
                        ) : null}
                    </div>
                ) : null}
            </div>

            <FieldMessage id={inputId} error={resolvedError} info={info} />
        </div>
    );
});
