import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldLabel, FieldMessage, buildDescribedBy } from './Field';
import { INPUT_SIZE_CONFIG, getInputVariantClasses, type InputSize, type InputVariant } from './Input';

export type DateTimeMode = 'single' | 'datetime' | 'range' | 'multiple' | 'time' | 'month';

export interface DateTimeProps {
    id?: string;
    name?: string;
    label?: React.ReactNode;
    description?: React.ReactNode;
    info?: React.ReactNode;
    error?: string | boolean | null;
    type?: DateTimeMode;
    value?: string | string[];
    defaultValue?: string | string[];
    onValueChange?: (value: string | string[]) => void;
    placeholder?: string;
    minDate?: string;
    maxDate?: string;
    clearable?: boolean;
    defaultOpen?: boolean;
    presets?: boolean;
    inline?: boolean;
    time24?: boolean;
    size?: InputSize;
    variant?: InputVariant;
    disabled?: boolean;
    readOnly?: boolean;
    required?: boolean;
    wrapperClassName?: string;
    className?: string;
}

const WEEKDAYS = ['Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa', 'Su'];
const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

function toIsoDate(d: Date): string {
    const y = d.getFullYear();
    const m = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    return `${y}-${m}-${day}`;
}

function parseIsoDate(iso?: string): Date | null {
    if (!iso) return null;
    const match = /^(\d{4})-(\d{2})-(\d{2})/.exec(iso);
    if (!match) return null;
    return new Date(Number(match[1]), Number(match[2]) - 1, Number(match[3]));
}

export function DateTime({
    id,
    name,
    label,
    description,
    info,
    error,
    type = 'single',
    value,
    defaultValue = '',
    onValueChange,
    placeholder,
    minDate,
    maxDate,
    clearable = true,
    defaultOpen = false,
    presets = false,
    inline = false,
    size = 'md',
    variant = 'primary',
    disabled = false,
    readOnly = false,
    required = false,
    wrapperClassName,
    className,
}: DateTimeProps) {
    const reactId = React.useId();
    const inputId = id ?? name ?? `vibe-datetime-${reactId}`;
    const hasError = Boolean(error);
    const sc = INPUT_SIZE_CONFIG[size] ?? INPUT_SIZE_CONFIG.md;
    const describedBy = buildDescribedBy(inputId, { error, description, info });
    const rootRef = React.useRef<HTMLDivElement | null>(null);

    const [open, setOpen] = React.useState(inline || defaultOpen);
    const [uncontrolled, setUncontrolled] = React.useState<string | string[]>(defaultValue);
    const current = value !== undefined ? value : uncontrolled;

    const firstDate = React.useMemo(() => {
        const raw = Array.isArray(current) ? current[0] : current;
        return parseIsoDate(raw) ?? new Date(2026, 11, 1);
    }, [current]);

    const [viewYear, setViewYear] = React.useState(() => firstDate.getFullYear());
    const [viewMonth, setViewMonth] = React.useState(() => firstDate.getMonth());
    const [timeVal, setTimeVal] = React.useState(() => {
        const raw = Array.isArray(current) ? current[0] ?? '' : current;
        const m = /(\d{2}:\d{2})/.exec(raw);
        return m ? m[1] : '09:00';
    });

    React.useEffect(() => {
        if (inline || !open) return;
        const handleOutside = (event: MouseEvent) => {
            if (rootRef.current && !rootRef.current.contains(event.target as Node)) setOpen(false);
        };
        const handleEscape = (event: KeyboardEvent) => {
            if (event.key === 'Escape') setOpen(false);
        };
        document.addEventListener('mousedown', handleOutside);
        document.addEventListener('keydown', handleEscape);
        return () => {
            document.removeEventListener('mousedown', handleOutside);
            document.removeEventListener('keydown', handleEscape);
        };
    }, [inline, open]);

    const commit = (next: string | string[]) => {
        if (value === undefined) setUncontrolled(next);
        onValueChange?.(next);
    };

    const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();
    const firstWeekday = (new Date(viewYear, viewMonth, 1).getDay() + 6) % 7;
    const cells = Array.from({ length: firstWeekday + daysInMonth }, (_, i) =>
        i < firstWeekday ? null : i - firstWeekday + 1,
    );

    const isSelected = (iso: string): boolean => {
        if (Array.isArray(current)) return current.includes(iso);
        return typeof current === 'string' && current.startsWith(iso);
    };

    const isInRange = (iso: string): boolean => {
        if (type !== 'range' || !Array.isArray(current) || current.length !== 2) return false;
        return iso > current[0] && iso < current[1];
    };

    const handleDayClick = (iso: string) => {
        if (disabled || readOnly) return;
        if (type === 'range') {
            const arr = Array.isArray(current) ? current : [];
            if (arr.length === 0 || arr.length === 2) {
                commit([iso]);
            } else {
                const ordered = iso < arr[0] ? [iso, arr[0]] : [arr[0], iso];
                commit(ordered);
                if (!inline) setOpen(false);
            }
            return;
        }
        if (type === 'multiple') {
            const arr = Array.isArray(current) ? current : current ? [current] : [];
            const next = arr.includes(iso) ? arr.filter((d) => d !== iso) : [...arr, iso];
            commit(next);
            return;
        }
        if (type === 'datetime') {
            commit(`${iso} ${timeVal}`);
            return;
        }
        commit(iso);
        if (!inline) setOpen(false);
    };

    const displayLabel = React.useMemo(() => {
        if (Array.isArray(current)) {
            if (current.length === 0) return '';
            if (type === 'range') return current.length === 2 ? `${current[0]} → ${current[1]}` : `${current[0]} → ...`;
            return current.join(', ');
        }
        return current;
    }, [current, type]);

    const calendarPanel = (
        <div
            className={cn(
                'vibe-date-time-panel border border-border bg-popover text-popover-foreground p-3 shadow-lg w-72 space-y-3',
                inline ? 'relative' : 'absolute left-0 top-full z-50 mt-1.5',
            )}
        >
            {type === 'month' ? (
                <div className="space-y-2">
                    <div className="flex items-center justify-between text-xs font-semibold">
                        <button type="button" onClick={() => setViewYear((y) => y - 1)} className="px-2 py-1 rounded hover:bg-muted cursor-pointer">
                            ‹
                        </button>
                        <span>{viewYear}</span>
                        <button type="button" onClick={() => setViewYear((y) => y + 1)} className="px-2 py-1 rounded hover:bg-muted cursor-pointer">
                            ›
                        </button>
                    </div>
                    <div className="grid grid-cols-3 gap-1.5">
                        {MONTHS.map((m, idx) => {
                            const ym = `${viewYear}-${String(idx + 1).padStart(2, '0')}`;
                            const active = current === ym;
                            return (
                                <button
                                    key={m}
                                    type="button"
                                    onClick={() => {
                                        commit(ym);
                                        if (!inline) setOpen(false);
                                    }}
                                    className={cn(
                                        'rounded-md py-1.5 text-xs font-medium cursor-pointer transition-colors',
                                        active ? 'bg-primary text-primary-foreground' : 'hover:bg-muted',
                                    )}
                                >
                                    {m}
                                </button>
                            );
                        })}
                    </div>
                </div>
            ) : type !== 'time' ? (
                <>
                    <div className="flex items-center justify-between gap-2">
                        <button
                            type="button"
                            aria-label="Previous month"
                            onClick={() => {
                                if (viewMonth === 0) {
                                    setViewMonth(11);
                                    setViewYear((y) => y - 1);
                                } else {
                                    setViewMonth((m) => m - 1);
                                }
                            }}
                            className="inline-flex size-7 items-center justify-center rounded-md hover:bg-muted cursor-pointer"
                        >
                            ‹
                        </button>
                        <span className="text-xs font-semibold">
                            {MONTHS[viewMonth]} {viewYear}
                        </span>
                        <button
                            type="button"
                            aria-label="Next month"
                            onClick={() => {
                                if (viewMonth === 11) {
                                    setViewMonth(0);
                                    setViewYear((y) => y + 1);
                                } else {
                                    setViewMonth((m) => m + 1);
                                }
                            }}
                            className="inline-flex size-7 items-center justify-center rounded-md hover:bg-muted cursor-pointer"
                        >
                            ›
                        </button>
                    </div>

                    <div className="grid grid-cols-7 gap-1 text-center">
                        {WEEKDAYS.map((w) => (
                            <span key={w} className="text-[10px] font-semibold text-muted-foreground py-1">
                                {w}
                            </span>
                        ))}
                        {cells.map((day, i) => {
                            if (day === null) return <span key={`empty-${i}`} />;
                            const iso = toIsoDate(new Date(viewYear, viewMonth, day));
                            const disabledDay = Boolean((minDate && iso < minDate) || (maxDate && iso > maxDate));
                            const active = isSelected(iso);
                            const midRange = isInRange(iso);
                            return (
                                <button
                                    key={iso}
                                    type="button"
                                    disabled={disabledDay}
                                    onClick={() => handleDayClick(iso)}
                                    className={cn(
                                        'h-8 rounded-md text-xs font-medium tabular-nums cursor-pointer transition-colors disabled:opacity-30 disabled:pointer-events-none',
                                        active
                                            ? 'bg-primary text-primary-foreground font-semibold'
                                            : midRange
                                              ? 'bg-primary/15 text-primary'
                                              : 'hover:bg-muted text-foreground',
                                    )}
                                >
                                    {day}
                                </button>
                            );
                        })}
                    </div>
                </>
            ) : null}

            {type === 'time' || type === 'datetime' ? (
                <div className="flex items-center justify-between gap-2 border-t border-border pt-2">
                    <span className="text-xs text-muted-foreground font-medium">Time</span>
                    <input
                        type="time"
                        value={timeVal}
                        onChange={(e) => {
                            const nextTime = e.currentTarget.value;
                            setTimeVal(nextTime);
                            if (type === 'time') {
                                commit(nextTime);
                            } else if (typeof current === 'string' && current) {
                                const datePart = current.split(' ')[0];
                                commit(`${datePart} ${nextTime}`);
                            }
                        }}
                        className="rounded-md border border-input bg-background px-2 py-1 text-xs font-mono tabular-nums"
                    />
                </div>
            ) : null}

            {presets && (type === 'single' || type === 'range') ? (
                <div className="flex flex-wrap gap-1 border-t border-border pt-2">
                    {[
                        { label: 'Today', val: toIsoDate(new Date()) },
                        { label: '+7 Days', val: toIsoDate(new Date(Date.now() + 7 * 86400_000)) },
                    ].map((preset) => (
                        <button
                            key={preset.label}
                            type="button"
                            onClick={() => {
                                commit(
                                    type === 'range'
                                        ? [toIsoDate(new Date()), preset.val]
                                        : preset.val,
                                );
                                if (!inline) setOpen(false);
                            }}
                            className="rounded-md bg-muted px-2 py-1 text-[11px] font-medium hover:bg-muted/80 cursor-pointer"
                        >
                            {preset.label}
                        </button>
                    ))}
                </div>
            ) : null}
        </div>
    );

    return (
        <div ref={rootRef} className={cn('vibe-date-time relative w-full', wrapperClassName)}>
            <FieldLabel
                htmlFor={inputId}
                label={label}
                required={required}
                description={description}
                descriptionId={description ? `${inputId}-description` : undefined}
            />
            {name ? (
                <input type="hidden" name={name} value={Array.isArray(current) ? current.join(',') : current} />
            ) : null}

            {!inline ? (
                <div className="relative">
                    <button
                        id={inputId}
                        type="button"
                        disabled={disabled}
                        aria-expanded={open}
                        aria-invalid={hasError ? 'true' : 'false'}
                        aria-describedby={describedBy}
                        onClick={() => !readOnly && setOpen((prev) => !prev)}
                        className={cn(
                            'vibe-input-control relative w-full flex items-center justify-between gap-2 text-left transition-colors duration-150 cursor-pointer',
                            variant === 'flush' ? `${sc.heightText} rounded-none px-0` : `${sc.heightText} ${sc.radius} ${sc.plDefault} ${sc.prDefault}`,
                            getInputVariantClasses(variant, hasError),
                            disabled && 'opacity-50 pointer-events-none bg-muted/40',
                            className,
                        )}
                    >
                        <span className={cn('truncate tabular-nums', sc.inputFont, displayLabel ? 'text-foreground' : 'text-muted-foreground')}>
                            {displayLabel || placeholder || (type === 'range' ? 'Select date range...' : type === 'time' ? 'Select time...' : 'Select date...')}
                        </span>
                        <span className="flex items-center gap-1 shrink-0 text-muted-foreground">
                            {clearable && displayLabel && !disabled && !readOnly ? (
                                <span
                                    role="button"
                                    tabIndex={-1}
                                    aria-label="Clear date"
                                    onClick={(e) => {
                                        e.stopPropagation();
                                        commit(Array.isArray(current) ? [] : '');
                                    }}
                                    className="px-1 hover:text-destructive cursor-pointer"
                                >
                                    ×
                                </span>
                            ) : null}
                            <svg className={sc.iconSize} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <path d="M16 2v4M8 2v4M3 10h18" />
                            </svg>
                        </span>
                    </button>

                    {open ? calendarPanel : null}
                </div>
            ) : (
                calendarPanel
            )}

            <FieldMessage id={inputId} error={error} info={info} />
        </div>
    );
}
