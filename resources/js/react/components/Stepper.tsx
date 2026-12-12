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
    const { orientation, variant, steps } = useStepperContext();
    const total = steps.length;
    const listClasses =
        orientation === 'vertical'
            ? 'flex flex-col items-stretch w-full'
            : variant === 'cards'
              ? total === 2
                  ? 'grid grid-cols-1 sm:grid-cols-2 gap-3.5 w-full'
                  : total >= 4
                    ? 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 w-full'
                    : 'grid grid-cols-1 sm:grid-cols-3 gap-3.5 w-full'
              : variant === 'progress'
                ? total === 2
                    ? 'grid grid-cols-1 sm:grid-cols-2 gap-3 w-full'
                    : total >= 4
                      ? 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 w-full'
                      : 'grid grid-cols-1 sm:grid-cols-3 gap-3 w-full'
                : 'flex flex-row items-center justify-between gap-2 sm:gap-3 overflow-x-auto hide-scroll py-1 w-full';

    return (
        <nav aria-label="Progress" className={cn('vibe-stepper-header w-full', className)} {...props}>
            <ol
                role="tablist"
                className={cn(
                    'vibe-stepper-list transition-all duration-200 list-none p-0 m-0',
                    listClasses,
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
    const verticalRailCls =
        size === 'sm' ? 'left-3.5 top-7 bottom-0' : size === 'lg' ? 'left-5.5 top-11 bottom-0' : 'left-4.5 top-9 bottom-0';

    const dotIndicatorCls = error
        ? 'size-3.5 bg-destructive ring-4 ring-destructive/20'
        : isCurrent
          ? 'size-3.5 bg-primary ring-4 ring-primary/20 shadow-xs'
          : isCompleted
            ? 'size-3 bg-primary'
            : 'size-2.5 bg-muted-foreground/40 group-hover/step:bg-muted-foreground/60';

    return (
        <li
            role="none"
            className={cn(
                'vibe-stepper-item relative group',
                orientation === 'vertical'
                    ? 'w-full flex items-start gap-4 pb-8 last:pb-0'
                    : variant === 'cards' || variant === 'progress'
                      ? 'w-full flex items-stretch'
                      : isLast
                        ? 'flex-none flex items-center'
                        : 'flex-1 flex items-center min-w-fit',
                className,
            )}
        >
            {orientation === 'vertical' && !isLast ? (
                <div
                    className={cn('absolute w-0.5 bg-border -translate-x-1/2 overflow-hidden pointer-events-none', verticalRailCls)}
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
                    'vibe-stepper-step group/step relative text-left transition-all duration-200 select-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed',
                    canInteract ? 'cursor-pointer' : 'cursor-default',
                    variant === 'cards' &&
                        cn(
                            'vibe-stepper-card w-full p-4 border flex flex-row items-start gap-3.5 h-full',
                            error
                                ? 'border-destructive bg-destructive/5 ring-2 ring-destructive/20'
                                : isCurrent
                                  ? 'border-primary bg-primary/5 ring-2 ring-primary/20 shadow-xs'
                                  : isCompleted
                                    ? 'border-border bg-card hover:bg-muted/40 hover:border-primary/40 shadow-2xs'
                                    : 'border-border/60 bg-muted/15 opacity-80 hover:opacity-100 hover:border-border',
                        ),
                    variant === 'pill' &&
                        cn(
                            'px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-full border text-xs sm:text-sm font-medium gap-2 inline-flex flex-row items-center justify-center shrink-0',
                            error
                                ? 'border-destructive bg-destructive text-destructive-foreground ring-2 ring-destructive/20'
                                : isCurrent
                                  ? 'border-primary bg-primary text-primary-foreground shadow-xs ring-2 ring-primary/20'
                                  : isCompleted
                                    ? 'border-primary/40 bg-primary/10 text-primary hover:bg-primary/15'
                                    : 'border-border bg-muted/40 text-muted-foreground hover:bg-muted/70 hover:text-foreground',
                        ),
                    variant === 'progress' && 'flex flex-col items-start gap-2.5 w-full py-1',
                    (variant === 'default' || variant === 'dots') &&
                        (orientation === 'vertical'
                            ? 'inline-flex flex-row items-start gap-3.5'
                            : 'inline-flex flex-row items-center gap-3 shrink-0'),
                    disabled && 'opacity-50',
                )}
            >
                {variant === 'progress' ? (
                    <div className="w-full space-y-1.5">
                        <div className="w-full h-2 bg-muted rounded-full overflow-hidden">
                            <div
                                className={cn(
                                    'h-full rounded-full transition-all duration-300',
                                    error ? 'bg-destructive w-full' : isCompleted || isCurrent ? 'bg-primary w-full' : 'w-0 bg-primary',
                                )}
                            />
                        </div>
                        {title ? <span className={cn('block font-medium', sc.title)}>{title}</span> : null}
                    </div>
                ) : (
                    <>
                        {variant === 'pill' && (isCompleted || error) ? (
                            <span className="inline-flex items-center justify-center shrink-0 -ml-0.5">
                                {error ? (
                                    <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                        <line x1="12" y1="8" x2="12" y2="12" />
                                        <line x1="12" y1="16" x2="12.01" y2="16" />
                                    </svg>
                                ) : (
                                    <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>
                                )}
                            </span>
                        ) : null}

                        {variant === 'dots' ? (
                            <span className="size-5 flex items-center justify-center shrink-0">
                                <span className={cn('rounded-full transition-all duration-200', dotIndicatorCls)} />
                            </span>
                        ) : variant !== 'pill' ? (
                            <span
                                className={cn(
                                    'inline-flex shrink-0 items-center justify-center rounded-full border font-semibold tabular-nums transition-all duration-200',
                                    sc.circle,
                                    error
                                        ? 'bg-destructive text-destructive-foreground border-destructive ring-4 ring-destructive/20 shadow-xs'
                                        : isCurrent
                                          ? 'bg-primary text-primary-foreground border-primary ring-4 ring-primary/20 shadow-xs'
                                          : isCompleted
                                            ? 'bg-primary text-primary-foreground border-primary shadow-2xs'
                                            : 'bg-muted/50 text-muted-foreground border-border group-hover/step:border-muted-foreground/40 group-hover/step:bg-muted',
                                )}
                            >
                                {error ? (
                                    <svg className="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                        <line x1="12" y1="8" x2="12" y2="12" />
                                        <line x1="12" y1="16" x2="12.01" y2="16" />
                                    </svg>
                                ) : isCompleted && !isCurrent ? (
                                    completedIcon ?? (
                                        <svg className="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                    )
                                ) : (
                                    icon ?? (idx >= 0 ? idx + 1 : '•')
                                )}
                            </span>
                        ) : null}

                        {title || description ? (
                            <span className="flex flex-col min-w-0 flex-1 text-left">
                                {title ? (
                                    <span
                                        className={cn(
                                            'transition-colors leading-snug text-left',
                                            sc.title,
                                            variant !== 'cards' && orientation !== 'vertical' && 'truncate',
                                            variant === 'pill'
                                                ? error
                                                    ? 'text-destructive-foreground font-semibold'
                                                    : isCurrent
                                                      ? 'text-primary-foreground font-semibold'
                                                      : isCompleted
                                                        ? 'text-primary font-medium'
                                                        : 'text-muted-foreground font-medium'
                                                : error
                                                  ? 'text-destructive font-semibold'
                                                  : isCurrent
                                                    ? 'text-foreground font-semibold'
                                                    : isCompleted
                                                      ? 'text-foreground font-medium'
                                                      : 'text-muted-foreground font-medium',
                                        )}
                                    >
                                        {title}
                                    </span>
                                ) : null}
                                {description ? (
                                    <span
                                        className={cn(
                                            'transition-colors leading-relaxed mt-0.5 text-left',
                                            sc.desc,
                                            variant !== 'cards' && orientation !== 'vertical' && 'truncate',
                                            variant === 'pill'
                                                ? error
                                                    ? 'text-destructive-foreground/85'
                                                    : isCurrent
                                                      ? 'text-primary-foreground/80'
                                                      : isCompleted
                                                        ? 'text-primary/80'
                                                        : 'text-muted-foreground'
                                                : error
                                                  ? 'text-destructive/80'
                                                  : 'text-muted-foreground',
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

            {orientation === 'horizontal' && variant !== 'cards' && variant !== 'progress' && !isLast ? (
                <div className="hidden sm:block flex-1 mx-3 h-0.5 bg-border relative overflow-hidden rounded-full min-w-6" aria-hidden="true">
                    <div className={cn('absolute inset-y-0 left-0 bg-primary transition-all duration-300 rounded-full', isCompleted ? 'w-full' : 'w-0')} />
                </div>
            ) : null}
        </li>
    );
}

export function StepperPanels({ className, ...props }: React.HTMLAttributes<HTMLDivElement>) {
    return <div className={cn('vibe-stepper-panels w-full mt-6 transition-all duration-200', className)} {...props} />;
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
            className={cn('vibe-stepper-panel rounded-[var(--vibe-component-radius,var(--radius-lg))] border border-border bg-card p-4 text-sm text-card-foreground', className)}
            {...props}
        >
            {children}
        </div>
    );
}

export function StepperActions({ className, ...props }: React.HTMLAttributes<HTMLDivElement>) {
    return <div className={cn('vibe-stepper-actions flex items-center justify-between gap-3 mt-8 pt-4 border-t border-border/60 w-full', className)} {...props} />;
}

export function StepperPrevious({
    children,
    onClick,
    className,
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
            className={cn('vibe-stepper-previous inline-flex items-center gap-1.5', className)}
            {...props}
        >
            <svg className="size-4 shrink-0 -ml-0.5 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <path d="m15 18-6-6 6-6" />
            </svg>
            <span>{children ?? 'Previous'}</span>
        </Button>
    );
}

export function StepperNext({
    children,
    onClick,
    className,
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
            className={cn('vibe-stepper-next inline-flex items-center gap-1.5', className)}
            {...props}
        >
            <span>{children ?? 'Next'}</span>
            <svg className="size-4 shrink-0 -mr-0.5 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <path d="m9 18 6-6-6-6" />
            </svg>
        </Button>
    );
}

export function StepperFinish({
    children,
    onClick,
    className,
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
            className={cn('vibe-stepper-finish inline-flex items-center gap-1.5', className)}
            {...props}
        >
            <svg className="size-4 shrink-0 -ml-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <path d="M20 6 9 17l-5-5" />
            </svg>
            <span>{children ?? 'Finish'}</span>
        </Button>
    );
}

