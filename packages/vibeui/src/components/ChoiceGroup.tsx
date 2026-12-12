import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldMessage, buildDescribedBy } from './Field';
import { useFieldError } from './Form';
import type { ControlSize, ControlVariant } from './Checkbox';

export type ChoiceGroupMode = 'checkbox' | 'switch';
export type ChoiceGroupOrientation = 'vertical' | 'horizontal' | 'grid';
export type ChoiceGroupColumns = 1 | 2 | 3 | 4;

export interface RegisteredChoiceItem {
    id: string;
    inputRef: React.RefObject<HTMLInputElement | null>;
    getValue: () => string | undefined;
    isDisabled: () => boolean;
    getCheckedProp: () => boolean | undefined;
}

export interface ChoiceGroupContextValue {
    mode: ChoiceGroupMode;
    disabled: boolean;
    hasValueControl: boolean;
    values: string[];
    toggleValue: (itemValue: string, nextChecked: boolean) => void;
    registerItem: (item: RegisteredChoiceItem) => () => void;
    notifyItemChange: () => void;
    allChecked: boolean;
    indeterminate: boolean;
    toggleAll: (nextChecked: boolean) => void;
    variant: ControlVariant;
    size: ControlSize;
    labelPlacement: 'right' | 'left' | 'justify';
}

const ChoiceGroupContext = React.createContext<ChoiceGroupContextValue | null>(null);

export function useChoiceGroupContext(): ChoiceGroupContextValue | null {
    return React.useContext(ChoiceGroupContext);
}

export function useChoiceGroupItem({
    inputRef,
    value,
    checkedProp,
    disabled,
    isGroupAll,
    onChange,
    onCheckedChange,
}: {
    inputRef: React.RefObject<HTMLInputElement | null>;
    value: string | number | readonly string[] | undefined;
    checkedProp: boolean | undefined;
    disabled: boolean;
    isGroupAll: boolean;
    onChange?: (event: React.ChangeEvent<HTMLInputElement>) => void;
    onCheckedChange?: (checked: boolean) => void;
}) {
    const group = useChoiceGroupContext();
    const itemId = React.useId();
    const valueStr = value !== undefined && !Array.isArray(value) ? String(value) : undefined;

    const valueRef = React.useRef(valueStr);
    const checkedPropRef = React.useRef(checkedProp);
    const disabledRef = React.useRef(disabled);
    const mountedRef = React.useRef(false);

    valueRef.current = valueStr;
    checkedPropRef.current = checkedProp;
    disabledRef.current = disabled;

    React.useEffect(() => {
        if (!group || isGroupAll) return;
        return group.registerItem({
            id: itemId,
            inputRef,
            getValue: () => valueRef.current,
            isDisabled: () => Boolean(disabledRef.current || group.disabled),
            getCheckedProp: () => checkedPropRef.current,
        });
    }, [group, isGroupAll, itemId, inputRef]);

    React.useEffect(() => {
        if (!group || isGroupAll) return;
        if (!mountedRef.current) {
            mountedRef.current = true;
            return;
        }
        group.notifyItemChange();
    }, [group, isGroupAll, disabled, valueStr, checkedProp]);

    const resolvedDisabled = disabled || Boolean(group?.disabled);
    const isManagedByGroupValue = Boolean(group && !isGroupAll && group.hasValueControl && valueStr !== undefined && checkedProp === undefined);
    const resolvedChecked = isGroupAll && group
        ? group.allChecked
        : isManagedByGroupValue && group
            ? group.values.includes(valueStr!)
            : checkedProp;

    const handleChange = React.useCallback(
        (event: React.ChangeEvent<HTMLInputElement>) => {
            const nextChecked = event.currentTarget.checked;
            onChange?.(event);
            onCheckedChange?.(nextChecked);

            if (!group) return;
            if (isGroupAll) {
                group.toggleAll(nextChecked);
                return;
            }
            if (group.hasValueControl && valueStr !== undefined && checkedProp === undefined) {
                group.toggleValue(valueStr, nextChecked);
                return;
            }
            group.notifyItemChange();
        },
        [onChange, onCheckedChange, group, isGroupAll, valueStr, checkedProp],
    );

    return {
        group,
        resolvedDisabled,
        resolvedChecked,
        resolvedIndeterminate: isGroupAll && group ? group.indeterminate : undefined,
        handleChange,
    };
}

const GRID_COLS: Record<ChoiceGroupColumns, string> = {
    1: 'grid-cols-1',
    2: 'grid-cols-1 sm:grid-cols-2',
    3: 'grid-cols-1 sm:grid-cols-2 md:grid-cols-3',
    4: 'grid-cols-1 sm:grid-cols-2 md:grid-cols-4',
};

export interface SharedChoiceGroupProps extends Omit<React.HTMLAttributes<HTMLFieldSetElement>, 'defaultValue' | 'value'> {
    name?: string;
    label?: React.ReactNode;
    legend?: React.ReactNode;
    description?: React.ReactNode;
    error?: string | boolean | null;
    errorName?: string;
    orientation?: ChoiceGroupOrientation;
    columns?: ChoiceGroupColumns;
    required?: boolean;
    disabled?: boolean;
    value?: string[];
    defaultValue?: string[];
    onValueChange?: (values: string[]) => void;
    checkAll?: boolean | string;
    checkAllLabel?: React.ReactNode;
    checkAllDescription?: React.ReactNode;
    variant?: ControlVariant;
    size?: ControlSize;
    labelPlacement?: 'right' | 'left' | 'justify';
}

interface ChoiceGroupBaseProps extends SharedChoiceGroupProps {
    mode: ChoiceGroupMode;
    baseClassName: string;
    renderAllControl: (props: {
        label: React.ReactNode;
        description?: React.ReactNode;
        variant: ControlVariant;
        size: ControlSize;
        labelPlacement: 'right' | 'left' | 'justify';
        disabled: boolean;
    }) => React.ReactNode;
}

export const ChoiceGroupBase = React.forwardRef<HTMLFieldSetElement, ChoiceGroupBaseProps>(function ChoiceGroupBase(
    {
        mode,
        baseClassName,
        renderAllControl,
        name,
        label,
        legend,
        description,
        error,
        errorName,
        orientation = 'vertical',
        columns = 2,
        required = false,
        disabled = false,
        value,
        defaultValue,
        onValueChange,
        checkAll = false,
        checkAllLabel,
        checkAllDescription,
        variant = 'primary',
        size = 'md',
        labelPlacement = 'right',
        className,
        children,
        ...props
    },
    ref,
) {
    const groupId = React.useId();
    const resolvedGroupId = props.id ?? `${baseClassName}-${groupId}`;
    const formError = useFieldError(errorName ?? name ?? '');
    const resolvedError = error !== undefined ? error : formError;
    const hasError = Boolean(resolvedError);
    const describedBy = buildDescribedBy(resolvedGroupId, { error: resolvedError, description });
    const hasValueControl = value !== undefined || defaultValue !== undefined;
    const [uncontrolledValues, setUncontrolledValues] = React.useState<string[]>(() => defaultValue ?? []);
    const currentValues = value !== undefined ? value : uncontrolledValues;

    const valuesRef = React.useRef(currentValues);
    valuesRef.current = currentValues;
    const onValueChangeRef = React.useRef(onValueChange);
    onValueChangeRef.current = onValueChange;
    const isControlledValue = value !== undefined;

    const itemsRef = React.useRef<Map<string, RegisteredChoiceItem>>(new Map());
    const applyingAllRef = React.useRef(false);
    const [, setRevision] = React.useState(0);

    const bumpRevision = React.useCallback(() => {
        setRevision((r) => r + 1);
    }, []);

    const registerItem = React.useCallback(
        (item: RegisteredChoiceItem) => {
            itemsRef.current.set(item.id, item);
            bumpRevision();
            return () => {
                itemsRef.current.delete(item.id);
                bumpRevision();
            };
        },
        [bumpRevision],
    );

    const notifyItemChange = React.useCallback(() => {
        if (applyingAllRef.current) return;
        bumpRevision();
    }, [bumpRevision]);

    const isItemChecked = React.useCallback(
        (item: RegisteredChoiceItem): boolean => {
            const val = item.getValue();
            const checkedProp = item.getCheckedProp();
            if (hasValueControl && val !== undefined && checkedProp === undefined) {
                return valuesRef.current.includes(val);
            }
            if (checkedProp !== undefined) {
                return checkedProp;
            }
            return Boolean(item.inputRef.current?.checked);
        },
        [hasValueControl],
    );

    const toggleValue = React.useCallback(
        (itemValue: string, nextChecked: boolean) => {
            const base = valuesRef.current;
            const exists = base.includes(itemValue);
            const nextValues = nextChecked
                ? (exists ? base : [...base, itemValue])
                : base.filter((v) => v !== itemValue);

            if (!isControlledValue) {
                setUncontrolledValues(nextValues);
            }
            onValueChangeRef.current?.(nextValues);
        },
        [isControlledValue],
    );

    const toggleAll = React.useCallback(
        (nextChecked: boolean) => {
            const items = Array.from(itemsRef.current.values());

            if (hasValueControl) {
                const enabledValues = new Set<string>();
                items.forEach((item) => {
                    const val = item.getValue();
                    if (val !== undefined && !item.isDisabled()) {
                        enabledValues.add(val);
                    }
                });

                const preserved = valuesRef.current.filter((v) => !enabledValues.has(v));
                const nextValues = nextChecked
                    ? Array.from(new Set([...preserved, ...enabledValues]))
                    : preserved;

                if (!isControlledValue) {
                    setUncontrolledValues(nextValues);
                }
                onValueChangeRef.current?.(nextValues);
                return;
            }

            applyingAllRef.current = true;
            try {
                items.forEach((item) => {
                    if (item.isDisabled()) return;
                    const input = item.inputRef.current;
                    if (!input) return;
                    if (input.checked !== nextChecked) {
                        input.click();
                    }
                });
            } finally {
                applyingAllRef.current = false;
            }
            bumpRevision();
        },
        [hasValueControl, isControlledValue, bumpRevision],
    );

    const items = Array.from(itemsRef.current.values());
    const enabledItems = items.filter((item) => !item.isDisabled());
    const totalCount = enabledItems.length;
    const checkedCount = enabledItems.filter((item) => isItemChecked(item)).length;
    const allChecked = totalCount > 0 && checkedCount === totalCount;
    const isMixed = totalCount > 0 && checkedCount > 0 && checkedCount < totalCount;
    const indeterminate = mode === 'checkbox' && isMixed;

    const contextValue = React.useMemo<ChoiceGroupContextValue>(
        () => ({
            mode,
            disabled,
            hasValueControl,
            values: currentValues,
            toggleValue,
            registerItem,
            notifyItemChange,
            allChecked,
            indeterminate,
            toggleAll,
            variant,
            size,
            labelPlacement,
        }),
        [mode, disabled, hasValueControl, currentValues, toggleValue, registerItem, notifyItemChange, allChecked, indeterminate, toggleAll, variant, size, labelPlacement],
    );

    const resolvedLegend = label ?? legend;
    const isCheckAllString = typeof checkAll === 'string' && checkAll.trim().length > 0;
    const showCheckAll = Boolean(checkAll);
    const resolvedCheckAllLabel = checkAllLabel ?? (isCheckAllString ? checkAll : 'Select all');

    const state = allChecked ? 'all' : (isMixed ? 'mixed' : 'none');

    const layoutClasses = orientation === 'horizontal'
        ? 'flex flex-wrap items-center gap-4 sm:gap-6'
        : orientation === 'grid'
            ? cn('grid gap-3', GRID_COLS[columns] ?? GRID_COLS[2])
            : 'flex flex-col gap-2.5';

    return (
        <ChoiceGroupContext.Provider value={contextValue}>
            <fieldset
                ref={ref}
                disabled={disabled}
                aria-invalid={hasError ? 'true' : undefined}
                aria-describedby={describedBy}
                data-state={state}
                className={cn(baseClassName, 'space-y-2', allChecked && 'is-all', isMixed && 'is-mixed', className)}
                {...props}
            >
                {resolvedLegend ? (
                    <legend className="text-xs font-semibold text-foreground select-none">
                        {resolvedLegend}
                        {required ? <span className="text-destructive font-bold ml-0.5" aria-hidden="true">*</span> : null}
                    </legend>
                ) : null}

                {description ? <p id={`${resolvedGroupId}-description`} className="text-xs text-muted-foreground">{description}</p> : null}

                {showCheckAll ? (
                    <div className="pb-2 border-b border-border/60">
                        {renderAllControl({
                            label: resolvedCheckAllLabel,
                            description: checkAllDescription,
                            variant,
                            size,
                            labelPlacement,
                            disabled,
                        })}
                    </div>
                ) : null}

                <div className={cn(layoutClasses, 'pt-0.5')}>
                    {children}
                </div>

                <FieldMessage id={resolvedGroupId} error={resolvedError} marginClassName="mt-1" />
            </fieldset>
        </ChoiceGroupContext.Provider>
    );
});
