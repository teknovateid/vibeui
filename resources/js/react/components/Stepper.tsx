import * as React from 'react';
import { cn } from '../lib/cn';
import { Button } from './Button';

export type StepperVariant = 'default' | 'dots' | 'progress' | 'cards' | 'pill';
export type StepperSize = 'sm' | 'md' | 'lg';
export type StepperOrientation = 'horizontal' | 'vertical';

export interface StepperStepItem {
    value?: string | number;
    title: React.ReactNode;
    description?: React.ReactNode;
    icon?: React.ReactNode;
    completedIcon?: React.ReactNode;
    content?: React.ReactNode;
    disabled?: boolean;
    error?: boolean;
}

interface StepEntry {
    value: string;
    disabled: boolean;
    error: boolean;
    clickable: boolean | null;
}

interface StepperContextValue {
    stepperId: string;
    activeValue: string;
    activeIndex: number;
    steps: StepEntry[];
    variant: StepperVariant;
    size: StepperSize;
    orientation: StepperOrientation;
    clickable: boolean;
    linear: boolean;
    registerStep: (entry: StepEntry) => void;
    goTo: (val: string) => void;
    next: () => void;
    prev: () => void;
    finish: () => void;
    isFirst: boolean;
    isLast: boolean;
}

const StepperContext = React.createContext<StepperContextValue | null>(null);

function useStepperContext(): StepperContextValue {
    const ctx = React.useContext(StepperContext);
    if (!ctx) throw new Error('Stepper compound components must be rendered inside <Stepper>.');
    return ctx;
}

export interface StepperProps extends React.HTMLAttributes<HTMLDivElement> {
    steps?: StepperStepItem[];
    step?: number | string;
    value?: string | number;
    defaultStep?: number | string;
    default?: number | string;
    onStepChange?: (step: number) => void;
    onValueChange?: (value: string) => void;
    onFinish?: () => void;
    variant?: StepperVariant;
    size?: StepperSize;
    orientation?: StepperOrientation;
    clickable?: boolean;
    linear?: boolean;
}

const STEP_SIZES: Record<StepperSize, { circle: string; title: string; desc: string }> = {
    sm: { circle: 'size-7 text-xs', title: 'text-xs', desc: 'text-[11px]' },
    md: { circle: 'size-9 text-sm', title: 'text-sm', desc: 'text-xs' },
    lg: { circle: 'size-11 text-base', title: 'text-base', desc: 'text-xs' },
};

export function Stepper({
    id,
    steps: itemsProp,
    step,
    value,
    defaultStep = 0,
    default: defaultAlias,
    onStepChange,
    onValueChange,
    onFinish,
    variant = 'default',
    size = 'md',
    orientation = 'horizontal',
    clickable = true,
    linear = false,
    className,
    children,
    ...props
}: StepperProps) {
    const reactId = React.useId();
    const stepperId = id ?? `vibe-stepper-${reactId.replace(/:/g, '')}`;
    const sc = STEP_SIZES[size] ?? STEP_SIZES.md;

    const [registeredSteps, setRegisteredSteps] = React.useState<StepEntry[]>([]);

    const itemsStepEntries = React.useMemo<StepEntry[] | null>(
        () =>
            itemsProp
                ? itemsProp.map((s, idx) => ({
                      value: String(s.value ?? idx),
                      disabled: Boolean(s.disabled),
                      error: Boolean(s.error),
                      clickable: null,
                  }))
                : null,
        [itemsProp],
    );

    const activeStepList = itemsStepEntries ?? registeredSteps;

    const controlledRaw = value ?? step;
    const isControlled = controlledRaw !== undefined;
    const initialRaw = defaultAlias ?? defaultStep;
    const [uncontrolledVal, setUncontrolledVal] = React.useState<string>(() =>
        initialRaw !== undefined ? String(initialRaw) : '0',
    );

    const resolvedVal = isControlled ? String(controlledRaw) : uncontrolledVal;
    const activeIndex = Math.max(
        0,
        activeStepList.findIndex((s) => s.value === resolvedVal),
    );
    const activeValue = activeStepList[activeIndex]?.value ?? resolvedVal;

    const registerStep = React.useCallback((entry: StepEntry) => {
        setRegisteredSteps((prev) => {
            const idx = prev.findIndex((p) => p.value === entry.value);
            if (idx === -1) return [...prev, entry];
            const cur = prev[idx];
            if (cur.disabled === entry.disabled && cur.error === entry.error && cur.clickable === entry.clickable) {
                return prev;
            }
            const next = prev.slice();
            next[idx] = entry;
            return next;
        });
    }, []);

    const isStepAccessible = React.useCallback(
        (targetIdx: number, entry?: StepEntry) => {
            if (!entry || entry.disabled) return false;
            const canClick = entry.clickable ?? clickable;
            if (!canClick) return false;
            if (linear && targetIdx > activeIndex + 1) return false;
            return true;
        },
        [activeIndex, clickable, linear],
    );

    const goTo = React.useCallback(
        (val: string) => {
            const idx = activeStepList.findIndex((s) => s.value === val);
            if (idx === -1) return;
            if (!isStepAccessible(idx, activeStepList[idx])) return;
            if (!isControlled) setUncontrolledVal(val);
            onValueChange?.(val);
            onStepChange?.(idx);
        },
        [activeStepList, isControlled, isStepAccessible, onStepChange, onValueChange],
    );

    const next = React.useCallback(() => {
        const nextEntry = activeStepList[activeIndex + 1];
        if (!nextEntry || nextEntry.disabled) return;
        const val = nextEntry.value;
        if (!isControlled) setUncontrolledVal(val);
        onValueChange?.(val);
        onStepChange?.(activeIndex + 1);
    }, [activeIndex, activeStepList, isControlled, onStepChange, onValueChange]);

    const prev = React.useCallback(() => {
        const prevEntry = activeStepList[activeIndex - 1];
        if (!prevEntry || prevEntry.disabled) return;
        const val = prevEntry.value;
        if (!isControlled) setUncontrolledVal(val);
        onValueChange?.(val);
        onStepChange?.(activeIndex - 1);
    }, [activeIndex, activeStepList, isControlled, onStepChange, onValueChange]);

    const ctxValue: StepperContextValue = {
        stepperId,
        activeValue,
        activeIndex,
        steps: activeStepList,
        variant,
        size,
        orientation,
        clickable,
        linear,
        registerStep,
        goTo,
        next,
        prev,
        finish: () => onFinish?.(),
        isFirst: activeIndex <= 0,
        isLast: activeStepList.length > 0 && activeIndex >= activeStepList.length - 1,
    };

    const pct = itemsProp && itemsProp.length > 0 ? Math.round(((activeIndex + 1) / itemsProp.length) * 100) : 100;

    return (
        <StepperContext.Provider value={ctxValue}>
            <div
                id={stepperId}
                className={cn(
                    'vibe-stepper w-full',
                    orientation === 'vertical' ? 'flex flex-col gap-6' : 'flex flex-col gap-4',
                    className,
                )}
                {...props}
            >
                {itemsProp ? (
                    <>
                        {variant === 'progress' ? (
                            <div className="space-y-2">
                                <div className="flex items-center justify-between text-xs font-medium text-muted-foreground">
                                    <span>
                                        Step {activeIndex + 1} of {itemsProp.length}:{' '}
                                        <strong className="text-foreground">{itemsProp[activeIndex]?.title}</strong>
                                    </span>
                                    <span className="tabular-nums">{pct}%</span>
                                </div>
                                <div className="h-2 w-full rounded-full bg-muted overflow-hidden">
                                    <div className="h-full bg-primary transition-all duration-300" style={{ width: `${pct}%` }} />
                                </div>
                            </div>
                        ) : (
                            <StepperHeader>
                                {itemsProp.map((s, idx) => (
                                    <StepperStep
                                        key={`${idx}-${String(s.value ?? idx)}`}
                                        value={String(s.value ?? idx)}
                                        indexOverride={idx}
                                        title={s.title}
                                        description={s.description}
                                        icon={s.icon}
                                        completedIcon={s.completedIcon}
                                        disabled={s.disabled}
                                        error={s.error}
                                    />
                                ))}
                            </StepperHeader>
                        )}
                        {itemsProp[activeIndex]?.content ? (
                            <div className="rounded-xl border border-border bg-card p-4 text-sm text-card-foreground">
                                {itemsProp[activeIndex].content}
                            </div>
                        ) : null}
                        {children}
                    </>
                ) : (
                    children
                )}
            </div>
        </StepperContext.Provider>
    );
}

export function StepperHeader({
    className,
    children,
    ...props
}: React.HTMLAttributes<HTMLElement>) {
    const { orientation, variant } = useStepperContext();
    return (
        <nav aria-label="Progress" className={cn('vibe-stepper-header w-full', className)} {...props}>
            <ol
                role="tablist"
                className={cn(
                    'vibe-stepper-list flex list-none p-0 m-0 transition-all duration-200',
                    orientation === 'vertical'
                        ? 'flex-col gap-4'
                        : variant === 'cards'
                          ? 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3'
                          : 'flex-wrap items-center gap-3',
                )}
            >
                {children}
            </ol>
        </nav>
    );
}

export interface StepperStepProps {
    step?: string | number;
    value?: string | number;
    indexOverride?: number;
    title?: React.ReactNode;
    description?: React.ReactNode;
    icon?: React.ReactNode;
    completedIcon?: React.ReactNode;
    disabled?: boolean;
    error?: boolean;
    clickable?: boolean | null;
    className?: string;
}

export function StepperStep({
    step,
    value,
    indexOverride,
    title,
    description,
    icon,
    completedIcon,
    disabled = false,
    error = false,
    clickable: stepClickable = null,
    className,
}: StepperStepProps) {
    const reactId = React.useId();
    const stepVal = String(step ?? value ?? reactId);
    const { stepperId, activeValue, activeIndex, steps, variant, size, orientation, clickable, linear, registerStep, goTo } =
        useStepperContext();
    const sc = STEP_SIZES[size] ?? STEP_SIZES.md;

    React.useLayoutEffect(() => {
        if (indexOverride === undefined) {
            registerStep({ value: stepVal, disabled, error, clickable: stepClickable });
        }
    }, [disabled, error, indexOverride, registerStep, stepClickable, stepVal]);

    const idx = indexOverride ?? steps.findIndex((s) => s.value === stepVal);
    const isCurrent = stepVal === activeValue;
    const isCompleted = !error && idx !== -1 && idx < activeIndex;
    const isLast = idx === steps.length - 1;
    const canInteract = !disabled && (stepClickable ?? clickable) && !(linear && idx > activeIndex + 1);

    return (
        <li
            role="none"
            className={cn(
                'vibe-stepper-item relative group flex items-center gap-2.5',
                orientation === 'horizontal' && variant !== 'cards' && !isLast && 'flex-1 min-w-32',
                className,
            )}
        >
            {orientation === 'vertical' && !isLast ? (
                <div
                    className="absolute left-4.5 top-10 bottom-0 -mb-4 w-0.5 bg-border overflow-hidden pointer-events-none"
                    aria-hidden="true"
                >
                    <div className={cn('w-full bg-primary transition-all duration-300', isCompleted ? 'h-full' : 'h-0')} />
                </div>
            ) : null}

            <button
                type="button"
                role="tab"
                id={`${stepperId}-step-${stepVal}`}
                aria-selected={isCurrent}
                aria-current={isCurrent ? 'step' : undefined}
                disabled={!canInteract}
                onClick={() => goTo(stepVal)}
                className={cn(
                    'vibe-stepper-step group/step relative flex items-center gap-2.5 text-left transition-all duration-200 select-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed',
                    variant === 'cards' && 'vibe-stepper-card w-full border p-3.5 rounded-xl',
                    variant === 'cards' &&
                        (error
                            ? 'border-destructive/60 bg-destructive/5'
                            : isCurrent
                              ? 'border-primary bg-primary/5 ring-1 ring-primary/20'
                              : isCompleted
                                ? 'border-primary/40 bg-card'
                                : 'border-border bg-card'),
                    variant === 'pill' && 'rounded-full border px-3 py-1.5',
                    variant === 'pill' &&
                        (error
                            ? 'border-destructive bg-destructive text-destructive-foreground'
                            : isCurrent
                              ? 'border-primary bg-primary text-primary-foreground'
                              : isCompleted
                                ? 'border-primary/40 bg-primary/10 text-primary'
                                : 'border-border bg-card text-foreground'),
                    variant === 'progress' && 'w-full',
                    disabled && 'opacity-50',
                )}
            >
                {variant === 'progress' ? (
                    <div className="w-full space-y-1.5">
                        <div className="w-full h-2 bg-muted rounded-full overflow-hidden">
                            <div
                                className={cn(
                                    'h-full rounded-full transition-all duration-300',
                                    error ? 'bg-destructive' : isCompleted || isCurrent ? 'bg-primary' : 'bg-transparent',
                                )}
                            />
                        </div>
                        {title ? <span className={cn('block font-medium', sc.title)}>{title}</span> : null}
                    </div>
                ) : (
                    <>
                        {variant === 'dots' ? (
                            <span
                                className={cn(
                                    'size-3 rounded-full shrink-0 transition-all',
                                    error
                                        ? 'bg-destructive ring-4 ring-destructive/20'
                                        : isCompleted || isCurrent
                                          ? 'bg-primary ring-4 ring-primary/20'
                                          : 'bg-muted-foreground/30',
                                )}
                            />
                        ) : (
                            <span
                                className={cn(
                                    'inline-flex shrink-0 items-center justify-center rounded-full border font-semibold tabular-nums transition-colors',
                                    sc.circle,
                                    error
                                        ? 'bg-destructive text-destructive-foreground border-destructive'
                                        : variant === 'pill' && isCurrent
                                          ? 'bg-primary-foreground text-primary border-transparent'
                                          : isCompleted || isCurrent
                                            ? 'bg-primary text-primary-foreground border-primary'
                                            : 'bg-muted text-muted-foreground border-border',
                                )}
                            >
                                {isCompleted ? (completedIcon ?? '✓') : (icon ?? (idx >= 0 ? idx + 1 : '•'))}
                            </span>
                        )}
                        {title || description ? (
                            <span className="min-w-0">
                                {title ? (
                                    <span
                                        className={cn(
                                            'block font-semibold truncate',
                                            sc.title,
                                            variant === 'pill' && isCurrent ? 'text-primary-foreground' : 'text-foreground',
                                        )}
                                    >
                                        {title}
                                    </span>
                                ) : null}
                                {description ? (
                                    <span
                                        className={cn(
                                            'block truncate',
                                            sc.desc,
                                            variant === 'pill' && isCurrent ? 'text-primary-foreground/80' : 'text-muted-foreground',
                                        )}
                                    >
                                        {description}
                                    </span>
                                ) : null}
                            </span>
                        ) : null}
                    </>
                )}
            </button>

            {orientation === 'horizontal' && !isLast && (variant === 'default' || variant === 'dots') ? (
                <div className="hidden sm:block h-0.5 flex-1 bg-border min-w-4 overflow-hidden" aria-hidden="true">
                    <div className={cn('h-full bg-primary transition-all duration-300', isCompleted ? 'w-full' : 'w-0')} />
                </div>
            ) : null}
        </li>
    );
}

export function StepperPanels({ className, ...props }: React.HTMLAttributes<HTMLDivElement>) {
    return <div className={cn('vibe-stepper-panels w-full', className)} {...props} />;
}

export interface StepperPanelProps extends React.HTMLAttributes<HTMLDivElement> {
    step?: string | number;
    value?: string | number;
}

export function StepperPanel({ step, value, className, children, ...props }: StepperPanelProps) {
    const { stepperId, activeValue } = useStepperContext();
    const val = String(step ?? value ?? '');
    const isActive = val === activeValue;
    return (
        <div
            role="tabpanel"
            aria-labelledby={`${stepperId}-step-${val}`}
            hidden={!isActive}
            className={cn('vibe-stepper-panel rounded-xl border border-border bg-card p-4 text-sm text-card-foreground', className)}
            {...props}
        >
            {children}
        </div>
    );
}

export function StepperActions({ className, ...props }: React.HTMLAttributes<HTMLDivElement>) {
    return <div className={cn('vibe-stepper-actions flex items-center justify-between gap-2 pt-2', className)} {...props} />;
}

export function StepperPrevious({
    children,
    onClick,
    ...props
}: React.ButtonHTMLAttributes<HTMLButtonElement>) {
    const { isFirst, prev } = useStepperContext();
    return (
        <Button
            type="button"
            variant="secondary"
            disabled={isFirst || props.disabled}
            onClick={(e) => {
                onClick?.(e);
                if (!e.defaultPrevented) prev();
            }}
            {...props}
        >
            {children ?? 'Previous'}
        </Button>
    );
}

export function StepperNext({
    children,
    onClick,
    ...props
}: React.ButtonHTMLAttributes<HTMLButtonElement>) {
    const { isLast, next } = useStepperContext();
    if (isLast) return null;
    return (
        <Button
            type="button"
            variant="primary"
            onClick={(e) => {
                onClick?.(e);
                if (!e.defaultPrevented) next();
            }}
            {...props}
        >
            {children ?? 'Next'}
        </Button>
    );
}

export function StepperFinish({
    children,
    onClick,
    ...props
}: React.ButtonHTMLAttributes<HTMLButtonElement>) {
    const { isLast, finish } = useStepperContext();
    if (!isLast) return null;
    return (
        <Button
            type="button"
            variant="primary"
            onClick={(e) => {
                onClick?.(e);
                if (!e.defaultPrevented) finish();
            }}
            {...props}
        >
            {children ?? 'Finish'}
        </Button>
    );
}

