import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldMessage, buildDescribedBy } from './Field';
import { useFieldError } from './Form';
import { ChoiceGroupBase, useChoiceGroupContext, useChoiceGroupItem, type SharedChoiceGroupProps } from './ChoiceGroup';

export type ControlSize = 'xs' | 'sm' | 'md' | 'lg' | 'xl';
export type ControlVariant = 'primary' | 'secondary' | 'success' | 'warning' | 'danger' | 'destructive' | 'info';

export interface CheckboxProps extends Omit<React.InputHTMLAttributes<HTMLInputElement>, 'size' | 'type'> {
    label?: React.ReactNode;
    description?: React.ReactNode;
    error?: string | boolean | null;
    errorName?: string;
    info?: React.ReactNode;
    size?: ControlSize;
    variant?: ControlVariant;
    color?: ControlVariant;
    card?: boolean;
    indicator?: boolean;
    hideIndicator?: boolean;
    indeterminate?: boolean;
    onCheckedChange?: (checked: boolean) => void;
    wrapperClassName?: string;
}

const CHECKBOX_SIZES: Record<ControlSize, { box: string; icon: string; label: string; desc: string }> = {
    xs: { box: 'size-3 rounded-xs', icon: 'size-2', label: 'text-xs', desc: 'text-[10px]' },
    sm: { box: 'size-3.5 rounded-sm', icon: 'size-2.5', label: 'text-xs', desc: 'text-[11px]' },
    md: { box: 'size-4 rounded-sm', icon: 'size-3', label: 'text-sm', desc: 'text-xs' },
    lg: { box: 'size-4.5 rounded-sm', icon: 'size-3.5', label: 'text-sm', desc: 'text-xs' },
    xl: { box: 'size-5 rounded-md', icon: 'size-4', label: 'text-base', desc: 'text-sm' },
};

const BOX_COLORS: Record<ControlVariant, string> = {
    primary: 'border-input dark:border-foreground/30 hover:border-foreground/50 bg-transparent text-primary-foreground peer-checked:bg-primary peer-checked:border-primary peer-indeterminate:bg-primary peer-indeterminate:border-primary',
    secondary: 'border-input dark:border-foreground/30 hover:border-foreground/50 bg-transparent text-background peer-checked:bg-secondary-foreground peer-checked:border-secondary-foreground peer-indeterminate:bg-secondary-foreground peer-indeterminate:border-secondary-foreground',
    success: 'border-input dark:border-foreground/30 hover:border-foreground/50 bg-transparent text-success-foreground peer-checked:bg-success peer-checked:border-success peer-indeterminate:bg-success peer-indeterminate:border-success',
    warning: 'border-input dark:border-foreground/30 hover:border-foreground/50 bg-transparent text-warning-foreground peer-checked:bg-warning peer-checked:border-warning peer-indeterminate:bg-warning peer-indeterminate:border-warning',
    danger: 'border-input dark:border-foreground/30 hover:border-foreground/50 bg-transparent text-destructive-foreground peer-checked:bg-destructive peer-checked:border-destructive peer-indeterminate:bg-destructive peer-indeterminate:border-destructive',
    destructive: 'border-input dark:border-foreground/30 hover:border-foreground/50 bg-transparent text-destructive-foreground peer-checked:bg-destructive peer-checked:border-destructive peer-indeterminate:bg-destructive peer-indeterminate:border-destructive',
    info: 'border-input dark:border-foreground/30 hover:border-foreground/50 bg-transparent text-info-foreground peer-checked:bg-info peer-checked:border-info peer-indeterminate:bg-info peer-indeterminate:border-info',
};

const CARD_CHECKED_COLORS: Record<ControlVariant, string> = {
    primary: 'has-checked:border-primary has-checked:ring-1 has-checked:ring-primary/20 has-checked:bg-primary/5 has-checked:hover:border-primary has-checked:hover:bg-primary/10',
    secondary: 'has-checked:border-secondary-foreground/70 has-checked:ring-1 has-checked:ring-secondary-foreground/20 has-checked:bg-secondary/40 has-checked:hover:border-secondary-foreground/80 has-checked:hover:bg-secondary/60',
    success: 'has-checked:border-success has-checked:ring-1 has-checked:ring-success/20 has-checked:bg-success/5 has-checked:hover:border-success has-checked:hover:bg-success/10',
    warning: 'has-checked:border-warning has-checked:ring-1 has-checked:ring-warning/20 has-checked:bg-warning/5 has-checked:hover:border-warning has-checked:hover:bg-warning/10',
    danger: 'has-checked:border-destructive has-checked:ring-1 has-checked:ring-destructive/20 has-checked:bg-destructive/5 has-checked:hover:border-destructive has-checked:hover:bg-destructive/10',
    destructive: 'has-checked:border-destructive has-checked:ring-1 has-checked:ring-destructive/20 has-checked:bg-destructive/5 has-checked:hover:border-destructive has-checked:hover:bg-destructive/10',
    info: 'has-checked:border-info has-checked:ring-1 has-checked:ring-info/20 has-checked:bg-info/5 has-checked:hover:border-info has-checked:hover:bg-info/10',
};

export const Checkbox = React.forwardRef<HTMLInputElement, CheckboxProps>(function Checkbox(
    {
        id,
        name,
        label,
        description,
        error,
        errorName,
        info,
        size = 'md',
        variant = 'primary',
        color,
        card = false,
        indicator = true,
        hideIndicator = false,
        indeterminate = false,
        disabled = false,
        onChange,
        onCheckedChange,
        wrapperClassName,
        className,
        children,
        ...props
    },
    ref,
) {
    const reactId = React.useId();
    const checkboxId = id ?? `vibe-checkbox-${reactId}`;
    const innerRef = React.useRef<HTMLInputElement | null>(null);
    const isGroupAll = Boolean((props as Record<string, unknown>)['data-vibe-group-all']);

    React.useImperativeHandle(ref, () => innerRef.current as HTMLInputElement);

    const {
        resolvedDisabled,
        resolvedChecked,
        resolvedIndeterminate,
        handleChange,
    } = useChoiceGroupItem({
        inputRef: innerRef,
        value: props.value,
        checkedProp: props.checked,
        disabled,
        isGroupAll,
        onChange,
        onCheckedChange,
    });

    const effectiveIndeterminate = resolvedIndeterminate ?? indeterminate;

    React.useEffect(() => {
        if (innerRef.current && innerRef.current.indeterminate !== effectiveIndeterminate) {
            innerRef.current.indeterminate = effectiveIndeterminate;
        }
    }, [effectiveIndeterminate]);

    const formError = useFieldError(errorName ?? name ?? '');
    const resolvedError = error !== undefined ? error : formError;
    const hasError = Boolean(resolvedError);
    const resolvedVariant = color ?? variant;
    const showIndicator = indicator && !hideIndicator;
    const sc = CHECKBOX_SIZES[size] ?? CHECKBOX_SIZES.md;
    const boxColor = hasError
        ? 'border-destructive bg-transparent text-destructive-foreground peer-checked:bg-destructive peer-checked:border-destructive peer-indeterminate:bg-destructive peer-indeterminate:border-destructive'
        : (BOX_COLORS[resolvedVariant] ?? BOX_COLORS.primary);
    const describedBy = buildDescribedBy(checkboxId, { error: resolvedError, description, info });
    const hasText = Boolean(label || description || children);

    const inputElement = (
        <input
            ref={innerRef}
            id={checkboxId}
            name={name}
            type="checkbox"
            disabled={resolvedDisabled}
            aria-invalid={hasError ? 'true' : 'false'}
            aria-describedby={describedBy}
            onChange={handleChange}
            className="peer sr-only"
            {...props}
            {...(resolvedChecked !== undefined ? { checked: resolvedChecked } : {})}
        />
    );

    const indicatorElement = (
        <div
            className={cn(
                'vibe-checkbox-box relative border transition-colors duration-150 flex items-center justify-center shadow-2xs pointer-events-none',
                sc.box,
                boxColor,
                'peer-focus-visible:ring-2 peer-focus-visible:ring-ring peer-focus-visible:ring-offset-1 peer-focus-visible:ring-offset-background peer-disabled:opacity-50 peer-disabled:pointer-events-none',
                'peer-checked:[&_.check-icon]:opacity-100 peer-checked:[&_.check-icon]:scale-100',
                'peer-indeterminate:[&_.check-icon]:opacity-0! peer-indeterminate:[&_.check-icon]:scale-75!',
                'peer-indeterminate:[&_.indeterminate-icon]:opacity-100 peer-indeterminate:[&_.indeterminate-icon]:scale-100',
            )}
        >
            <svg
                className={cn('check-icon stroke-2 pointer-events-none fill-none stroke-current shrink-0 absolute inset-0 m-auto opacity-0 scale-75 transition-all duration-100 ease-out', sc.icon)}
                viewBox="0 0 24 24"
                strokeLinecap="round"
                strokeLinejoin="round"
                aria-hidden="true"
            >
                <path d="M4 12l5 5L20 7" />
            </svg>
            <svg
                className={cn('indeterminate-icon stroke-2 pointer-events-none fill-none stroke-current shrink-0 absolute inset-0 m-auto opacity-0 scale-75 transition-all duration-100 ease-out', sc.icon)}
                viewBox="0 0 24 24"
                strokeLinecap="round"
                strokeLinejoin="round"
                aria-hidden="true"
            >
                <path d="M6 12h12" />
            </svg>
        </div>
    );

    return (
        <div className={cn('vibe-checkbox', card ? 'w-full' : (!hasText ? 'inline-flex items-center justify-center' : 'w-fit'), wrapperClassName)}>
            {card ? (
                <label
                    htmlFor={checkboxId}
                    className={cn(
                        'vibe-checkbox-card relative h-full flex items-start gap-3 p-3.5 border transition-all duration-150 cursor-pointer select-none shadow-2xs has-focus-visible:ring-2 has-focus-visible:ring-ring has-disabled:opacity-50 has-disabled:pointer-events-none',
                        hasError ? 'border-destructive/60 bg-destructive/5' : 'border-border bg-muted hover:bg-muted/80 hover:border-border/80',
                        CARD_CHECKED_COLORS[resolvedVariant] ?? CARD_CHECKED_COLORS.primary,
                        className,
                    )}
                >
                    {showIndicator ? (
                        <div className={cn('relative flex items-center justify-center shrink-0 mt-0.5', sc.box)}>
                            {inputElement}
                            {indicatorElement}
                        </div>
                    ) : (
                        inputElement
                    )}
                    <div className="flex-1 min-w-0">
                        {label ? <div className={cn(sc.label, 'font-medium text-foreground leading-snug')}>{label}</div> : null}
                        {description ? <p id={`${checkboxId}-description`} className={cn(sc.desc, 'text-muted-foreground mt-0.5 leading-relaxed')}>{description}</p> : null}
                        {children ? <div className={cn(label || description ? 'mt-1.5' : cn(sc.label, 'font-medium text-foreground leading-snug'))}>{children}</div> : null}
                    </div>
                </label>
            ) : (
                <label
                    htmlFor={checkboxId}
                    className={cn(
                        'inline-flex gap-2.5 select-none has-disabled:opacity-50 has-disabled:cursor-not-allowed has-disabled:pointer-events-none',
                        description ? 'items-start' : 'items-center',
                        resolvedDisabled ? 'cursor-not-allowed opacity-50 pointer-events-none' : 'cursor-pointer',
                        className,
                    )}
                >
                    {showIndicator ? (
                        <div className={cn('relative flex items-center justify-center shrink-0', sc.box, description && 'mt-0.5')}>
                            {inputElement}
                            {indicatorElement}
                        </div>
                    ) : (
                        inputElement
                    )}
                    {hasText ? (
                        <div className="flex flex-col">
                            {label || children ? (
                                <span className={cn(sc.label, 'font-medium leading-normal', hasError ? 'text-destructive' : 'text-foreground')}>
                                    {label ?? children}
                                </span>
                            ) : null}
                            {description ? <span id={`${checkboxId}-description`} className={cn(sc.desc, 'text-muted-foreground mt-0.5 leading-normal')}>{description}</span> : null}
                        </div>
                    ) : null}
                </label>
            )}

            <FieldMessage id={checkboxId} error={resolvedError} info={info} marginClassName="mt-1" />
        </div>
    );
});

export type CheckboxGroupAllProps = CheckboxProps;

export const CheckboxGroupAll = React.forwardRef<HTMLInputElement, CheckboxGroupAllProps>(function CheckboxGroupAll(
    { label = 'Select all', ...props },
    ref,
) {
    const group = useChoiceGroupContext();

    return (
        <Checkbox
            ref={ref}
            label={label}
            variant={props.variant ?? group?.variant}
            size={props.size ?? group?.size}
            data-vibe-group-all="true"
            {...props}
        />
    );
});

export type CheckboxGroupProps = SharedChoiceGroupProps;

export const CheckboxGroup = React.forwardRef<HTMLFieldSetElement, CheckboxGroupProps>(function CheckboxGroup(
    props,
    ref,
) {
    return (
        <ChoiceGroupBase
            ref={ref}
            mode="checkbox"
            baseClassName="vibe-checkbox-group"
            renderAllControl={({ label, description, variant, size, disabled }) => (
                <CheckboxGroupAll
                    label={label}
                    description={description}
                    variant={variant}
                    size={size}
                    disabled={disabled}
                />
            )}
            {...props}
        />
    );
});
