import * as React from 'react';
import { cn } from '../lib/cn';

export type StepperVariant = 'default' | 'dots' | 'progress' | 'cards' | 'pill';
export type StepperSize = 'sm' | 'md' | 'lg';
export type StepperOrientation = 'horizontal' | 'vertical';

export interface StepperStepItem {
    title: string;
    description?: string;
    content?: React.ReactNode;
}

export interface StepperProps extends React.HTMLAttributes<HTMLDivElement> {
    steps: StepperStepItem[];
    step?: number;
    defaultStep?: number;
    onStepChange?: (step: number) => void;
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
    steps,
    step,
    defaultStep = 0,
    onStepChange,
    variant = 'default',
    size = 'md',
    orientation = 'horizontal',
    clickable = true,
    linear = false,
    className,
    children,
    ...props
}: StepperProps) {
    const [uncontrolled, setUncontrolled] = React.useState(defaultStep);
    const active = step !== undefined ? step : uncontrolled;
    const sc = STEP_SIZES[size] ?? STEP_SIZES.md;

    const selectStep = (idx: number) => {
        if (!clickable) return;
        if (linear && idx > active + 1) return;
        if (step === undefined) setUncontrolled(idx);
        onStepChange?.(idx);
    };

    const pct = steps.length > 1 ? Math.round(((active + 1) / steps.length) * 100) : 100;

    return (
        <div className={cn('vibe-stepper w-full space-y-4', className)} {...props}>
            {variant === 'progress' ? (
                <div className="space-y-2">
                    <div className="flex items-center justify-between text-xs font-medium text-muted-foreground">
                        <span>
                            Step {active + 1} of {steps.length}: <strong className="text-foreground">{steps[active]?.title}</strong>
                        </span>
                        <span className="tabular-nums">{pct}%</span>
                    </div>
                    <div className="h-2 w-full rounded-full bg-muted overflow-hidden">
                        <div className="h-full bg-primary transition-all duration-300" style={{ width: `${pct}%` }} />
                    </div>
                </div>
            ) : (
                <ol
                    className={cn(
                        'flex list-none p-0 m-0',
                        orientation === 'vertical' ? 'flex-col gap-3' : 'flex-wrap items-center gap-3',
                    )}
                >
                    {steps.map((s, idx) => {
                        const completed = idx < active;
                        const current = idx === active;
                        const locked = !clickable || (linear && idx > active + 1);
                        return (
                            <li
                                key={`${s.title}-${idx}`}
                                className={cn(
                                    'flex items-center gap-2.5',
                                    orientation === 'horizontal' && 'flex-1 min-w-36',
                                )}
                            >
                                <button
                                    type="button"
                                    disabled={locked}
                                    aria-current={current ? 'step' : undefined}
                                    onClick={() => selectStep(idx)}
                                    className={cn(
                                        'vibe-stepper-step flex items-center gap-2.5 text-left transition-colors w-full cursor-pointer disabled:cursor-default focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                                        variant === 'cards' && 'vibe-stepper-card border p-3',
                                        variant === 'cards' && (current ? 'border-primary bg-primary/5' : 'border-border bg-card'),
                                        variant === 'pill' && 'rounded-full border px-3 py-1.5',
                                        variant === 'pill' && (current ? 'border-primary bg-primary text-primary-foreground' : 'border-border bg-card'),
                                    )}
                                >
                                    {variant === 'dots' ? (
                                        <span
                                            className={cn(
                                                'size-3 rounded-full shrink-0 transition-all',
                                                completed || current ? 'bg-primary ring-4 ring-primary/20' : 'bg-muted-foreground/30',
                                            )}
                                        />
                                    ) : (
                                        <span
                                            className={cn(
                                                'inline-flex shrink-0 items-center justify-center rounded-full border font-semibold tabular-nums transition-colors',
                                                sc.circle,
                                                variant === 'pill' && current
                                                    ? 'bg-primary-foreground text-primary border-transparent'
                                                    : completed || current
                                                      ? 'bg-primary text-primary-foreground border-primary'
                                                      : 'bg-muted text-muted-foreground border-border',
                                            )}
                                        >
                                            {completed ? '✓' : idx + 1}
                                        </span>
                                    )}
                                    <span className="min-w-0">
                                        <span className={cn('block font-semibold truncate', sc.title, variant === 'pill' && current ? 'text-primary-foreground' : 'text-foreground')}>
                                            {s.title}
                                        </span>
                                        {s.description ? (
                                            <span className={cn('block truncate', sc.desc, variant === 'pill' && current ? 'text-primary-foreground/80' : 'text-muted-foreground')}>
                                                {s.description}
                                            </span>
                                        ) : null}
                                    </span>
                                </button>
                                {orientation === 'horizontal' && idx < steps.length - 1 && variant === 'default' ? (
                                    <span aria-hidden="true" className="hidden sm:block h-px flex-1 bg-border min-w-4" />
                                ) : null}
                            </li>
                        );
                    })}
                </ol>
            )}

            {steps[active]?.content ? (
                <div className="rounded-xl border border-border bg-card p-4 text-sm text-card-foreground">
                    {steps[active].content}
                </div>
            ) : null}

            {children}
        </div>
    );
}
