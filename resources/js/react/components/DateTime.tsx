import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldLabel, FieldMessage, buildDescribedBy } from './Field';
import { useFieldError } from './Form';
import { useFloatingPosition } from '../hooks/useFloatingPosition';
import { INPUT_SIZE_CONFIG, getInputVariantClasses, type InputSize, type InputVariant } from './Input';

export type DateTimeMode =
    | 'single'
    | 'multiple'
    | 'range'
    | 'datetime'
    | 'datetime-range'
    | 'time'
    | 'time-range'
    | 'month';

export interface DateTimeProps {
    id?: string;
    name?: string;
    label?: React.ReactNode;
    description?: React.ReactNode;
    info?: React.ReactNode;
    error?: string | boolean | null;
    errorName?: string;
    type?: DateTimeMode;
    value?: string | string[];
    defaultValue?: string | string[];
    onValueChange?: (value: string | string[]) => void;
    placeholder?: string;
    minDate?: string;
    maxDate?: string;
    minTime?: string;
    maxTime?: string;
    time24?: boolean;
    clearable?: boolean;
    allowClear?: boolean;
    defaultOpen?: boolean;
    presets?: boolean;
    inline?: boolean;
    placement?: 'auto' | 'bottom' | 'top';
    size?: InputSize;
    variant?: InputVariant;
    disabled?: boolean;
    readOnly?: boolean;
    required?: boolean;
    wrapperClassName?: string;
    className?: string;
}

const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
const WEEKDAYS = ['Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa', 'Su'];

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

function format12HourTime(hhmm: string): string {
    const [hStr = '09', mStr = '00'] = hhmm.split(':');
    const h = Number.parseInt(hStr, 10) || 0;
    const suffix = h >= 12 ? 'PM' : 'AM';
    const hour12 = h % 12 === 0 ? 12 : h % 12;
    return `${String(hour12).padStart(2, '0')}:${mStr} ${suffix}`;
}

export function DateTime({
    id,
    name,
    label,
    description,
    info,
    error,
    errorName,
    type = 'single',
    value,
    defaultValue = '',
    onValueChange,
    placeholder,
    minDate,
    maxDate,
    minTime,
    maxTime,
    time24 = true,
    clearable = true,
    allowClear,
    defaultOpen = false,
    presets = false,
    inline = false,
    placement = 'auto',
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
    const formError = useFieldError(errorName ?? name ?? '');
    const resolvedError = error !== undefined ? error : formError;
    const hasError = Boolean(resolvedError);
    const sc = INPUT_SIZE_CONFIG[size] ?? INPUT_SIZE_CONFIG.md;
    const describedBy = buildDescribedBy(inputId, { error: resolvedError, description, info });
    const canClear = allowClear ?? clearable;

    const rootRef = React.useRef<HTMLDivElement | null>(null);
    const triggerRef = React.useRef<HTMLButtonElement | null>(null);
    const panelRef = React.useRef<HTMLDivElement | null>(null);

    const [open, setOpen] = React.useState(inline || defaultOpen);
    const [uncontrolled, setUncontrolled] = React.useState<string | string[]>(defaultValue);
    const current = value !== undefined ? value : uncontrolled;

    const { flippedUp } = useFloatingPosition({
        open: !inline && open,
        anchorRef: triggerRef,
        floatingRef: panelRef,
        align: 'start',
        placement,
        gap: 6,
    });

    const firstDate = React.useMemo(() => {
        const raw = Array.isArray(current) ? current[0] : current;
        return parseIsoDate(raw) ?? new Date();
    }, [current]);

    const [viewYear, setViewYear] = React.useState(() => firstDate.getFullYear());
    const [viewMonth, setViewMonth] = React.useState(() => firstDate.getMonth());
    const [startTime, setStartTime] = React.useState(() => {
        const raw = Array.isArray(current) ? (current[0] ?? '') : current;
        const m = /(\d{2}:\d{2})/.exec(raw);
        return m ? m[1] : '09:00';
    });
    const [endTime, setEndTime] = React.useState(() => {
        const raw = Array.isArray(current) ? (current[1] ?? '') : '';
        const m = /(\d{2}:\d{2})/.exec(raw);
        return m ? m[1] : '17:00';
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
        if (disabled || readOnly) return;
        if (value === undefined) setUncontrolled(next);
        onValueChange?.(next);
    };

    const isRangeMode = type === 'range' || type === 'datetime-range';
    const hasCalendar = type !== 'time' && type !== 'time-range';
    const hasTime = type === 'time' || type === 'time-range' || type === 'datetime' || type === 'datetime-range';

    const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();
    const firstWeekday = (new Date(viewYear, viewMonth, 1).getDay() + 6) % 7;
    const cells = Array.from({ length: firstWeekday + daysInMonth }, (_, i) =>
        i < firstWeekday ? null : i - firstWeekday + 1,
    );

    const isSelected = (iso: string): boolean => {
        if (Array.isArray(current)) return current.some((v) => v.startsWith(iso));
        return typeof current === 'string' && current.startsWith(iso);
    };

    const isInRange = (iso: string): boolean => {
        if (!isRangeMode || !Array.isArray(current) || current.length !== 2) return false;
        const d0 = current[0].slice(0, 10);
        const d1 = current[1].slice(0, 10);
        return iso > d0 && iso < d1;
    };

    const handleDayClick = (iso: string) => {
        if (disabled || readOnly) return;
        if (isRangeMode) {
            const arr = Array.isArray(current) ? current : [];
            const fmtStart = (d: string) => (type === 'datetime-range' ? `${d} ${startTime}` : d);
            const fmtEnd = (d: string) => (type === 'datetime-range' ? `${d} ${endTime}` : d);
            if (arr.length === 0 || arr.length === 2) {
                commit([fmtStart(iso)]);
            } else {
                const d0 = arr[0].slice(0, 10);
                const ordered = iso < d0 ? [fmtStart(iso), fmtEnd(d0)] : [fmtStart(d0), fmtEnd(iso)];
                commit(ordered);
                if (!inline && type === 'range') setOpen(false);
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
            commit(`${iso} ${startTime}`);
            return;
        }
        commit(iso);
        if (!inline) setOpen(false);
    };

    const displayLabel = React.useMemo(() => {
        const formatItem = (raw: string) => {
            if (!time24 && raw.includes(':')) {
                const match = /^(\d{4}-\d{2}-\d{2}\s+)?(\d{2}:\d{2})$/.exec(raw);
                if (match) return `${match[1] ?? ''}${format12HourTime(match[2])}`;
            }
            return raw;
        };
        if (Array.isArray(current)) {
            if (current.length === 0) return '';
            if (isRangeMode || type === 'time-range') {
                return current.length === 2
                    ? `${formatItem(current[0])} → ${formatItem(current[1])}`
                    : `${formatItem(current[0])} → ...`;
            }
            return current.map(formatItem).join(', ');
        }
        return formatItem(current);
    }, [current, isRangeMode, time24, type]);

    const todayIso = toIsoDate(new Date());
    const presetButtons = React.useMemo(() => {
        if (!presets || !hasCalendar || type === 'month' || type === 'multiple') return [];
        const addDays = (days: number) => toIsoDate(new Date(Date.now() + days * 86400_000));
        if (isRangeMode) {
            const startOfMonth = `${new Date().getFullYear()}-${String(new Date().getMonth() + 1).padStart(2, '0')}-01`;
            return [
                { label: 'Today', val: [todayIso, todayIso] },
                { label: 'Last 7 Days', val: [addDays(-6), todayIso] },
                { label: 'Next 7 Days', val: [todayIso, addDays(7)] },
                { label: 'This Month', val: [startOfMonth, todayIso] },
            ];
        }
        return [
            { label: 'Yesterday', val: addDays(-1) },
            { label: 'Today', val: todayIso },
            { label: 'Tomorrow', val: addDays(1) },
            { label: '+7 Days', val: addDays(7) },
        ];
    }, [hasCalendar, isRangeMode, presets, todayIso, type]);

    const calendarPanel = (
        <div
            ref={!inline ? panelRef : undefined}
            className={cn(
                'vibe-date-time-panel border border-border bg-popover text-popover-foreground p-3 shadow-lg w-72 space-y-3',
                inline ? 'relative' : cn('absolute left-0 z-50', flippedUp ? 'bottom-full mb-1.5' : 'top-full mt-1.5'),
            )}
        >
            {type === 'month' ? (
                <div className="space-y-2">
                    <div className="flex items-center justify-between text-xs font-semibold">
                        <button
                            type="button"
                            disabled={disabled || readOnly}
                            aria-label="Previous year"
                            onClick={() => !disabled && !readOnly && setViewYear((y) => y - 1)}
                            className="inline-flex size-7 items-center justify-center rounded-md hover:bg-muted disabled:opacity-40 cursor-pointer"
                        >
                            <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} aria-hidden="true">
                                <path d="m15 18-6-6 6-6" />
                            </svg>
                        </button>
                        <span>{viewYear}</span>
                        <button
                            type="button"
                            disabled={disabled || readOnly}
                            aria-label="Next year"
                            onClick={() => !disabled && !readOnly && setViewYear((y) => y + 1)}
                            className="inline-flex size-7 items-center justify-center rounded-md hover:bg-muted disabled:opacity-40 cursor-pointer"
                        >
                            <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} aria-hidden="true">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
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
                                    disabled={disabled || readOnly}
                                    onClick={() => {
                                        commit(ym);
                                        if (!inline) setOpen(false);
                                    }}
                                    className={cn(
                                        'rounded-md py-1.5 text-xs font-medium cursor-pointer transition-colors disabled:opacity-40',
                                        active ? 'bg-primary text-primary-foreground' : 'hover:bg-muted',
                                    )}
                                >
                                    {m}
                                </button>
                            );
                        })}
                    </div>
                </div>
            ) : hasCalendar ? (
                <>
                    <div className="flex items-center justify-between gap-2">
                        <button
                            type="button"
                            disabled={disabled || readOnly}
                            aria-label="Previous month"
                            onClick={() => {
                                if (disabled || readOnly) return;
                                if (viewMonth === 0) {
                                    setViewMonth(11);
                                    setViewYear((y) => y - 1);
                                } else {
                                    setViewMonth((m) => m - 1);
                                }
                            }}
                            className="inline-flex size-7 items-center justify-center rounded-md hover:bg-muted disabled:opacity-40 cursor-pointer"
                        >
                            <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} aria-hidden="true">
                                <path d="m15 18-6-6 6-6" />
                            </svg>
                        </button>
                        <span className="text-xs font-semibold">
                            {MONTHS[viewMonth]} {viewYear}
                        </span>
                        <button
                            type="button"
                            disabled={disabled || readOnly}
                            aria-label="Next month"
                            onClick={() => {
                                if (disabled || readOnly) return;
                                if (viewMonth === 11) {
                                    setViewMonth(0);
                                    setViewYear((y) => y + 1);
                                } else {
                                    setViewMonth((m) => m + 1);
                                }
                            }}
                            className="inline-flex size-7 items-center justify-center rounded-md hover:bg-muted disabled:opacity-40 cursor-pointer"
                        >
                            <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} aria-hidden="true">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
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
                            const disabledDay = Boolean(
                                disabled || readOnly || (minDate && iso < minDate) || (maxDate && iso > maxDate),
                            );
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
                                              : iso === todayIso
                                                ? 'border border-primary/40 hover:bg-muted text-foreground'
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

            {hasTime ? (
                <div className="space-y-2 border-t border-border pt-2">
                    <div className="flex items-center justify-between gap-2">
                        <span className="text-xs text-muted-foreground font-medium">
                            {type === 'time-range' || type === 'datetime-range' ? 'Start time' : 'Time'}
                        </span>
                        <input
                            type="time"
                            min={minTime}
                            max={maxTime}
                            disabled={disabled || readOnly}
                            value={startTime}
                            onChange={(e) => {
                                if (disabled || readOnly) return;
                                const nextTime = e.currentTarget.value;
                                setStartTime(nextTime);
                                if (type === 'time') {
                                    commit(nextTime);
                                } else if (type === 'time-range') {
                                    commit([nextTime, endTime]);
                                } else if (type === 'datetime-range' && Array.isArray(current) && current[0]) {
                                    const d0 = current[0].slice(0, 10);
                                    const updated = current.length === 2
                                        ? [`${d0} ${nextTime}`, current[1]]
                                        : [`${d0} ${nextTime}`];
                                    commit(updated);
                                } else if (typeof current === 'string' && current) {
                                    const datePart = current.split(' ')[0];
                                    commit(`${datePart} ${nextTime}`);
                                }
                            }}
                            className="rounded-md border border-input bg-background px-2 py-1 text-xs font-mono tabular-nums disabled:opacity-50"
                        />
                    </div>
                    {(type === 'time-range' || type === 'datetime-range') && (
                        <div className="flex items-center justify-between gap-2">
                            <span className="text-xs text-muted-foreground font-medium">End time</span>
                            <input
                                type="time"
                                min={minTime}
                                max={maxTime}
                                disabled={disabled || readOnly}
                                value={endTime}
                                onChange={(e) => {
                                    if (disabled || readOnly) return;
                                    const nextTime = e.currentTarget.value;
                                    setEndTime(nextTime);
                                    if (type === 'time-range') {
                                        commit([startTime, nextTime]);
                                    } else if (type === 'datetime-range' && Array.isArray(current) && current.length === 2) {
                                        commit([current[0], `${current[1].slice(0, 10)} ${nextTime}`]);
                                    }
                                }}
                                className="rounded-md border border-input bg-background px-2 py-1 text-xs font-mono tabular-nums disabled:opacity-50"
                            />
                        </div>
                    )}
                </div>
            ) : null}

            {presetButtons.length > 0 ? (
                <div className="flex flex-wrap gap-1 border-t border-border pt-2">
                    {presetButtons.map((preset) => (
                        <button
                            key={preset.label}
                            type="button"
                            disabled={disabled || readOnly}
                            onClick={() => {
                                if (disabled || readOnly) return;
                                const nextVal = Array.isArray(preset.val)
                                    ? type === 'datetime-range'
                                        ? [`${preset.val[0]} ${startTime}`, `${preset.val[1]} ${endTime}`]
                                        : preset.val
                                    : type === 'datetime'
                                        ? `${preset.val} ${startTime}`
                                        : preset.val;
                                commit(nextVal);
                                if (!inline) setOpen(false);
                            }}
                            className="rounded-md bg-muted px-2 py-1 text-[11px] font-medium hover:bg-muted/80 disabled:opacity-40 cursor-pointer"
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
                        ref={triggerRef}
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
                            {displayLabel ||
                                placeholder ||
                                (isRangeMode
                                    ? 'Select date range...'
                                    : type === 'time-range'
                                        ? 'Select time range...'
                                        : type === 'time'
                                            ? 'Select time...'
                                            : 'Select date...')}
                        </span>
                        <span className="flex items-center gap-1 shrink-0 text-muted-foreground">
                            {canClear && displayLabel && !disabled && !readOnly ? (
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

            <FieldMessage id={inputId} error={resolvedError} info={info} />
        </div>
    );
}
