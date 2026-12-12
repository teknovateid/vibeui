import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldMessage, buildDescribedBy } from './Field';
import { useFieldError } from './Form';
import type { ControlSize, ControlVariant } from './Checkbox';
import type { ChoiceGroupColumns, ChoiceGroupOrientation } from './ChoiceGroup';

interface RadioGroupContextValue {
    name?: string;
    value?: string;
    defaultValue?: string;
    onValueChange?: (value: string) => void;
    disabled?: boolean;
}

const RadioGroupContext = React.createContext<RadioGroupContextValue | null>(null);

export interface RadioGroupProps extends React.HTMLAttributes<HTMLFieldSetElement> {
    name?: string;
    value?: string;
    defaultValue?: string;
    onValueChange?: (value: string) => void;
    label?: React.ReactNode;
    legend?: React.ReactNode;
    description?: React.ReactNode;
    required?: boolean;
    error?: string | boolean | null;
    errorName?: string;
    disabled?: boolean;
    orientation?: ChoiceGroupOrientation;
    columns?: ChoiceGroupColumns;
}

const GRID_COL_CLASSES: Record<ChoiceGroupColumns, string> = {
    1: 'grid grid-cols-1 gap-3',
    2: 'grid grid-cols-1 sm:grid-cols-2 gap-3',
    3: 'grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3',
    4: 'grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3',
};

export const RadioGroup = React.forwardRef<HTMLFieldSetElement, RadioGroupProps>(function RadioGroup(
    {
        name,
        value,
        defaultValue,
        onValueChange,
        label,
        legend,
        description,
        required = false,
        error,
        errorName,
        disabled,
        orientation = 'vertical',
        columns = 2,
        className,
        children,
        ...props
    },
    ref,
) {
    const generatedName = React.useId();
    const resolvedName = name ?? `vibe-radio-group-${generatedName}`;
    const groupId = props.id ?? `vibe-radio-group-${generatedName}`;
    const formError = useFieldError(errorName ?? name ?? '');
    const resolvedError = error !== undefined ? error : formError;
    const hasError = Boolean(resolvedError);
    const [uncontrolledValue, setUncontrolledValue] = React.useState(defaultValue);
    const currentValue = value !== undefined ? value : uncontrolledValue;
    const resolvedLegend = legend ?? label;
    const describedBy = buildDescribedBy(groupId, { error: resolvedError, description });

    const handleValueChange = React.useCallback(
        (nextVal: string) => {
            if (value === undefined) {
                setUncontrolledValue(nextVal);
            }
            onValueChange?.(nextVal);
        },
        [value, onValueChange],
    );

    const layoutClass =
        orientation === 'grid'
            ? (GRID_COL_CLASSES[columns] ?? GRID_COL_CLASSES[2])
            : orientation === 'horizontal'
                ? 'flex flex-wrap items-center gap-4 sm:gap-6'
                : 'flex flex-col gap-2.5';

    return (
        <RadioGroupContext.Provider
            value={{ name: resolvedName, value: currentValue, defaultValue, onValueChange: handleValueChange, disabled }}
        >
            <fieldset
                ref={ref}
                disabled={disabled}
                aria-invalid={hasError ? 'true' : undefined}
                aria-describedby={describedBy}
                className={cn('vibe-radio-group space-y-2', className)}
                {...props}
            >
                {resolvedLegend ? (
                    <legend className="text-xs font-semibold text-foreground select-none">
                        {resolvedLegend}
                        {required ? <span className="text-destructive font-bold ml-0.5" aria-hidden="true">*</span> : null}
                    </legend>
                ) : null}
                {description ? <p id={`${groupId}-description`} className="text-xs text-muted-foreground">{description}</p> : null}
                <div className={cn(layoutClass, 'pt-0.5')}>
                    {children}
                </div>
                <FieldMessage id={groupId} error={resolvedError} marginClassName="mt-1" />
            </fieldset>
        </RadioGroupContext.Provider>
    );
});

export interface RadioProps extends Omit<React.InputHTMLAttributes<HTMLInputElement>, 'size' | 'type'> {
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
    wrapperClassName?: string;
}

const RADIO_SIZES: Record<ControlSize, { outer: string; dot: string; label: string; desc: string }> = {
    xs: { outer: 'size-3', dot: 'size-1', label: 'text-xs', desc: 'text-[10px]' },
    sm: { outer: 'size-3.5', dot: 'size-1.5', label: 'text-xs', desc: 'text-[11px]' },
    md: { outer: 'size-4', dot: 'size-2', label: 'text-sm', desc: 'text-xs' },
    lg: { outer: 'size-4.5', dot: 'size-2', label: 'text-sm', desc: 'text-xs' },
    xl: { outer: 'size-5', dot: 'size-2.5', label: 'text-base', desc: 'text-sm' },
};

const OUTER_COLORS: Record<ControlVariant, string> = {
    primary: 'border-input dark:border-foreground/30 hover:border-foreground/50 bg-background peer-checked:border-primary text-primary peer-checked:bg-primary/5',
    secondary: 'border-input dark:border-foreground/30 hover:border-foreground/50 bg-background peer-checked:border-secondary-foreground/80 text-secondary-foreground peer-checked:bg-secondary/40',
    success: 'border-input dark:border-foreground/30 hover:border-foreground/50 bg-background peer-checked:border-success text-success peer-checked:bg-success/5',
    warning: 'border-input dark:border-foreground/30 hover:border-foreground/50 bg-background peer-checked:border-warning text-warning peer-checked:bg-warning/5',
    danger: 'border-input dark:border-foreground/30 hover:border-foreground/50 bg-background peer-checked:border-destructive text-destructive peer-checked:bg-destructive/5',
    destructive: 'border-input dark:border-foreground/30 hover:border-foreground/50 bg-background peer-checked:border-destructive text-destructive peer-checked:bg-destructive/5',
    info: 'border-input dark:border-foreground/30 hover:border-foreground/50 bg-background peer-checked:border-info text-info peer-checked:bg-info/5',
};

const DOT_COLORS: Record<ControlVariant, string> = {
    primary: 'bg-primary',
    secondary: 'bg-secondary-foreground',
    success: 'bg-success',
    warning: 'bg-warning',
    danger: 'bg-destructive',
    destructive: 'bg-destructive',
    info: 'bg-info',
};

const RADIO_CARD_COLORS: Record<ControlVariant, string> = {
    primary: 'has-checked:border-primary has-checked:ring-1 has-checked:ring-primary/20 has-checked:bg-primary/5 has-checked:hover:border-primary has-checked:hover:bg-primary/10',
    secondary: 'has-checked:border-secondary-foreground/70 has-checked:ring-1 has-checked:ring-secondary-foreground/20 has-checked:bg-secondary/40 has-checked:hover:border-secondary-foreground/80 has-checked:hover:bg-secondary/60',
    success: 'has-checked:border-success has-checked:ring-1 has-checked:ring-success/20 has-checked:bg-success/5 has-checked:hover:border-success has-checked:hover:bg-success/10',
    warning: 'has-checked:border-warning has-checked:ring-1 has-checked:ring-warning/20 has-checked:bg-warning/5 has-checked:hover:border-warning has-checked:hover:bg-warning/10',
    danger: 'has-checked:border-destructive has-checked:ring-1 has-checked:ring-destructive/20 has-checked:bg-destructive/5 has-checked:hover:border-destructive has-checked:hover:bg-destructive/10',
    destructive: 'has-checked:border-destructive has-checked:ring-1 has-checked:ring-destructive/20 has-checked:bg-destructive/5 has-checked:hover:border-destructive has-checked:hover:bg-destructive/10',
    info: 'has-checked:border-info has-checked:ring-1 has-checked:ring-info/20 has-checked:bg-info/5 has-checked:hover:border-info has-checked:hover:bg-info/10',
};

export const Radio = React.forwardRef<HTMLInputElement, RadioProps>(function Radio(
    {
        id,
        name,
        value,
        checked,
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
        disabled = false,
        onChange,
        wrapperClassName,
        className,
        children,
        ...props
    },
    ref,
) {
    const reactId = React.useId();
    const group = React.useContext(RadioGroupContext);
    const resolvedName = name ?? group?.name;
    const radioId = id ?? `vibe-radio-${reactId}`;
    const isDisabled = disabled || Boolean(group?.disabled);
    const isChecked = checked !== undefined
        ? checked
        : group && group.value !== undefined && value !== undefined
            ? group.value === String(value)
            : undefined;

    const formError = useFieldError(errorName ?? resolvedName ?? '');
    const resolvedError = error !== undefined ? error : formError;
    const hasError = Boolean(resolvedError);
    const resolvedVariant = color ?? variant;
    const showIndicator = indicator && !hideIndicator;
    const sc = RADIO_SIZES[size] ?? RADIO_SIZES.md;
    const outerColor = hasError
        ? 'border-destructive bg-background peer-checked:border-destructive text-destructive'
        : (OUTER_COLORS[resolvedVariant] ?? OUTER_COLORS.primary);
    const dotColor = hasError ? 'bg-destructive' : (DOT_COLORS[resolvedVariant] ?? DOT_COLORS.primary);
    const describedBy = buildDescribedBy(radioId, { error: resolvedError, description, info });

    const inputElement = (
        <input
            ref={ref}
            id={radioId}
            type="radio"
            name={resolvedName}
            value={value}
            checked={isChecked}
            disabled={isDisabled}
            aria-invalid={hasError ? 'true' : 'false'}
            aria-describedby={describedBy}
            onChange={(event) => {
                onChange?.(event);
                if (group?.onValueChange && value !== undefined) {
                    group.onValueChange(String(value));
                }
            }}
            className="peer sr-only"
            {...props}
        />
    );

    const circleElement = (
        <div
            className={cn(
                sc.outer,
                outerColor,
                'rounded-full border transition-all duration-150 flex items-center justify-center shadow-2xs peer-focus-visible:ring-2 peer-focus-visible:ring-ring peer-focus-visible:ring-offset-1 peer-focus-visible:ring-offset-background peer-disabled:opacity-50 peer-disabled:pointer-events-none pointer-events-none peer-checked:[&_.radio-dot]:scale-100',
            )}
        >
            <span className={cn('radio-dot rounded-full scale-0 transition-transform duration-150', sc.dot, dotColor)} />
        </div>
    );

    return (
        <div className={cn('vibe-radio', wrapperClassName)}>
            {card ? (
                <label
                    htmlFor={radioId}
                    className={cn(
                        'vibe-radio-card relative h-full flex items-start gap-3 p-3.5 border transition-all duration-150 cursor-pointer select-none shadow-2xs has-focus-visible:ring-2 has-focus-visible:ring-ring has-disabled:opacity-50 has-disabled:pointer-events-none',
                        hasError ? 'border-destructive/60 bg-destructive/5' : 'border-border bg-muted hover:bg-muted/80 hover:border-border/80',
                        RADIO_CARD_COLORS[resolvedVariant] ?? RADIO_CARD_COLORS.primary,
                        className,
                    )}
                >
                    {showIndicator ? (
                        <div className={cn('relative flex items-center justify-center shrink-0 mt-0.5', sc.outer)}>
                            {inputElement}
                            {circleElement}
                        </div>
                    ) : (
                        inputElement
                    )}
                    <div className="flex-1 min-w-0">
                        {label ? <div className={cn(sc.label, 'font-medium text-foreground leading-snug')}>{label}</div> : null}
                        {description ? <p id={`${radioId}-description`} className={cn(sc.desc, 'text-muted-foreground leading-relaxed mt-0.5')}>{description}</p> : null}
                        {children ? <div className={cn(label || description ? 'mt-1.5' : cn(sc.label, 'font-medium text-foreground leading-snug'))}>{children}</div> : null}
                    </div>
                </label>
            ) : (
                <label
                    htmlFor={radioId}
                    className={cn(
                        'inline-flex gap-2.5 select-none has-disabled:opacity-50 has-disabled:cursor-not-allowed has-disabled:pointer-events-none',
                        description ? 'items-start' : 'items-center',
                        isDisabled ? 'cursor-not-allowed opacity-50 pointer-events-none' : 'cursor-pointer',
                        className,
                    )}
                >
                    {showIndicator ? (
                        <div className={cn('relative flex items-center justify-center shrink-0', sc.outer, description && 'mt-0.5')}>
                            {inputElement}
                            {circleElement}
                        </div>
                    ) : (
                        inputElement
                    )}
                    {label || description || children ? (
                        <div className="flex flex-col">
                            {label || children ? (
                                <span className={cn(sc.label, 'font-medium leading-tight', hasError ? 'text-destructive' : 'text-foreground')}>
                                    {label ?? children}
                                </span>
                            ) : null}
                            {description ? <span id={`${radioId}-description`} className={cn(sc.desc, 'text-muted-foreground mt-0.5 leading-normal')}>{description}</span> : null}
                        </div>
                    ) : null}
                </label>
            )}

            <FieldMessage id={radioId} error={resolvedError} info={info} marginClassName="mt-1" />
        </div>
    );
});
