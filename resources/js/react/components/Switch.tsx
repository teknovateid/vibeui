import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldMessage, buildDescribedBy } from './Field';
import { useFieldError } from './Form';
import { ChoiceGroupBase, useChoiceGroupContext, useChoiceGroupItem, type SharedChoiceGroupProps } from './ChoiceGroup';
import type { ControlSize, ControlVariant } from './Checkbox';

export interface SwitchProps extends Omit<React.InputHTMLAttributes<HTMLInputElement>, 'size' | 'type' | 'children'> {
    label?: React.ReactNode;
    description?: React.ReactNode;
    error?: string | boolean | null;
    errorName?: string;
    info?: React.ReactNode;
    size?: ControlSize;
    variant?: ControlVariant;
    labelPlacement?: 'right' | 'left' | 'justify';
    thumbContent?: React.ReactNode;
    onCheckedChange?: (checked: boolean) => void;
    wrapperClassName?: string;
}

const SWITCH_SIZES: Record<ControlSize, { track: string; thumb: string; label: string; desc: string }> = {
    xs: { track: 'h-3.5 w-6', thumb: 'size-2.5 peer-checked:translate-x-2.5', label: 'text-xs', desc: 'text-[10px]' },
    sm: { track: 'h-4 w-7', thumb: 'size-3 peer-checked:translate-x-3', label: 'text-xs', desc: 'text-[11px]' },
    md: { track: 'h-5 w-9', thumb: 'size-4 peer-checked:translate-x-4', label: 'text-sm', desc: 'text-xs' },
    lg: { track: 'h-6 w-11', thumb: 'size-5 peer-checked:translate-x-5', label: 'text-sm', desc: 'text-xs' },
    xl: { track: 'h-7 w-13', thumb: 'size-6 peer-checked:translate-x-6', label: 'text-base', desc: 'text-sm' },
};

const TRACK_COLORS: Record<ControlVariant, string> = {
    primary: 'bg-input border-border/70 peer-checked:bg-primary peer-checked:border-primary hover:brightness-98 dark:hover:brightness-110',
    secondary: 'bg-input border-border/70 peer-checked:bg-secondary-foreground/75 peer-checked:border-secondary-foreground/75 dark:peer-checked:bg-zinc-600 dark:peer-checked:border-zinc-500 hover:brightness-98 dark:hover:brightness-110',
    success: 'bg-input border-border/70 peer-checked:bg-success peer-checked:border-success hover:brightness-98 dark:hover:brightness-110',
    warning: 'bg-input border-border/70 peer-checked:bg-warning peer-checked:border-warning hover:brightness-98 dark:hover:brightness-110',
    danger: 'bg-input border-border/70 peer-checked:bg-destructive peer-checked:border-destructive hover:brightness-98 dark:hover:brightness-110',
    destructive: 'bg-input border-border/70 peer-checked:bg-destructive peer-checked:border-destructive hover:brightness-98 dark:hover:brightness-110',
    info: 'bg-input border-border/70 peer-checked:bg-info peer-checked:border-info hover:brightness-98 dark:hover:brightness-110',
};

const THUMB_COLORS: Record<ControlVariant, string> = {
    primary: 'bg-white text-zinc-900 dark:bg-zinc-200 dark:text-zinc-900 dark:peer-checked:bg-primary-foreground dark:peer-checked:text-primary shadow-xs',
    secondary: 'bg-white text-zinc-900 dark:bg-zinc-200 dark:text-zinc-900 dark:peer-checked:bg-secondary-foreground dark:peer-checked:text-zinc-900 shadow-xs',
    success: 'bg-white text-zinc-900 dark:bg-zinc-200 dark:text-zinc-900 dark:peer-checked:bg-primary-foreground dark:peer-checked:text-primary shadow-xs',
    warning: 'bg-white text-zinc-900 dark:bg-zinc-200 dark:text-zinc-900 dark:peer-checked:bg-warning-foreground dark:peer-checked:text-zinc-100 shadow-xs',
    danger: 'bg-white text-zinc-900 dark:bg-zinc-200 dark:text-zinc-900 dark:peer-checked:bg-primary-foreground dark:peer-checked:text-primary shadow-xs',
    destructive: 'bg-white text-zinc-900 dark:bg-zinc-200 dark:text-zinc-900 dark:peer-checked:bg-primary-foreground dark:peer-checked:text-primary shadow-xs',
    info: 'bg-white text-zinc-900 dark:bg-zinc-200 dark:text-zinc-900 dark:peer-checked:bg-primary-foreground dark:peer-checked:text-primary shadow-xs',
};

export const Switch = React.forwardRef<HTMLInputElement, SwitchProps>(function Switch(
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
        labelPlacement = 'right',
        thumbContent,
        disabled = false,
        onChange,
        onCheckedChange,
        wrapperClassName,
        className,
        ...props
    },
    ref,
) {
    const reactId = React.useId();
    const switchId = id ?? `vibe-switch-${reactId}`;
    const innerRef = React.useRef<HTMLInputElement | null>(null);
    const isGroupAll = Boolean((props as Record<string, unknown>)['data-vibe-group-all']);

    React.useImperativeHandle(ref, () => innerRef.current as HTMLInputElement);

    const {
        resolvedDisabled,
        resolvedChecked,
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

    const formError = useFieldError(errorName ?? name ?? '');
    const resolvedError = error !== undefined ? error : formError;
    const hasError = Boolean(resolvedError);
    const sc = SWITCH_SIZES[size] ?? SWITCH_SIZES.md;
    const isJustify = labelPlacement === 'justify';
    const isLeft = labelPlacement === 'left';
    const describedBy = buildDescribedBy(switchId, { error: resolvedError, description, info });

    const trackColor = hasError
        ? 'bg-destructive/20 border-destructive/40 peer-checked:bg-destructive peer-checked:border-destructive'
        : (TRACK_COLORS[variant] ?? TRACK_COLORS.primary);

    return (
        <div className={cn('vibe-switch', wrapperClassName)}>
            <label
                htmlFor={switchId}
                className={cn(
                    'flex select-none group/switch',
                    isJustify
                        ? 'flex-row-reverse items-center justify-between w-full'
                        : isLeft
                            ? 'flex-row-reverse items-center justify-end gap-3'
                            : description
                                ? 'items-start gap-2.5'
                                : 'items-center gap-2.5',
                    resolvedDisabled ? 'cursor-not-allowed opacity-60 pointer-events-none' : 'cursor-pointer',
                    'has-disabled:cursor-not-allowed has-disabled:opacity-60 has-disabled:pointer-events-none',
                    className,
                )}
            >
                <div className={cn('relative inline-flex items-center shrink-0', !isJustify && !isLeft && description && 'mt-0.5')}>
                    <input
                        ref={innerRef}
                        id={switchId}
                        name={name}
                        type="checkbox"
                        role="switch"
                        disabled={resolvedDisabled}
                        aria-invalid={hasError ? 'true' : 'false'}
                        aria-describedby={describedBy}
                        onChange={handleChange}
                        className="peer sr-only"
                        {...({ switch: '' } as Record<string, string>)}
                        {...props}
                        {...(resolvedChecked !== undefined ? { checked: resolvedChecked } : {})}
                    />
                    <span
                        aria-hidden="true"
                        className={cn(
                            sc.track,
                            trackColor,
                            'border rounded-full transition-colors duration-200 ease-in-out peer-focus-visible:ring-2 peer-focus-visible:ring-ring peer-focus-visible:ring-offset-2 peer-focus-visible:ring-offset-background peer-disabled:opacity-50 peer-disabled:pointer-events-none shadow-2xs inline-block',
                        )}
                    />
                    <span
                        aria-hidden="true"
                        className={cn(
                            sc.thumb,
                            THUMB_COLORS[variant] ?? THUMB_COLORS.primary,
                            'absolute left-0.5 top-0.5 pointer-events-none rounded-full transition-all duration-200 ease-in-out flex items-center justify-center [&>svg]:size-[70%] [&>svg]:shrink-0',
                        )}
                    >
                        {thumbContent}
                    </span>
                </div>

                {label || description ? (
                    <div className={cn('flex flex-col', isLeft ? 'text-right' : 'text-left', isJustify && 'flex-1 pr-4 min-w-0')}>
                        {label ? (
                            <span className={cn(sc.label, 'font-medium group-hover/switch:text-foreground/90 transition-colors leading-tight', hasError ? 'text-destructive' : 'text-foreground')}>
                                {label}
                            </span>
                        ) : null}
                        {description ? (
                            <span id={`${switchId}-description`} className={cn(sc.desc, 'text-muted-foreground mt-0.5 leading-normal')}>
                                {description}
                            </span>
                        ) : null}
                    </div>
                ) : null}
            </label>

            <FieldMessage id={switchId} error={resolvedError} info={info} marginClassName="mt-1" />
        </div>
    );
});

export type SwitchGroupAllProps = SwitchProps;

export const SwitchGroupAll = React.forwardRef<HTMLInputElement, SwitchGroupAllProps>(function SwitchGroupAll(
    { label = 'Select all', ...props },
    ref,
) {
    const group = useChoiceGroupContext();

    return (
        <Switch
            ref={ref}
            label={label}
            variant={props.variant ?? group?.variant}
            size={props.size ?? group?.size}
            labelPlacement={props.labelPlacement ?? group?.labelPlacement}
            data-vibe-group-all="true"
            {...props}
        />
    );
});

export type SwitchGroupProps = SharedChoiceGroupProps;

export const SwitchGroup = React.forwardRef<HTMLFieldSetElement, SwitchGroupProps>(function SwitchGroup(
    props,
    ref,
) {
    return (
        <ChoiceGroupBase
            ref={ref}
            mode="switch"
            baseClassName="vibe-switch-group"
            renderAllControl={({ label, description, variant, size, labelPlacement, disabled }) => (
                <SwitchGroupAll
                    label={label}
                    description={description}
                    variant={variant}
                    size={size}
                    labelPlacement={labelPlacement}
                    disabled={disabled}
                />
            )}
            {...props}
        />
    );
});
