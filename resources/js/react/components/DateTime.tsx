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
    dualMonth?: boolean;
    firstDayOfWeek?: 0 | 1;
    disabledDates?: string[];
    disabledDaysOfWeek?: number[];
    markers?: Record<string, string>;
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

const MONTHS_FULL = [
    'January', 'February', 'March', 'April', 'May', 'June',
    'July', 'August', 'September', 'October', 'November', 'December',
];
const MONTHS_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
const DAYS_SHORT = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

const TRIGGER_SIZE_CLASSES: Record<InputSize, { base: string; padClear: string; padPlain: string; leading: string }> = {
    xs: { base: 'h-7 text-xs rounded-md pl-7', padClear: 'pr-12', padPlain: 'pr-7', leading: 'size-3.5 left-2' },
    sm: { base: 'h-8 text-xs rounded-md pl-8', padClear: 'pr-13', padPlain: 'pr-8', leading: 'size-3.5 left-2.5' },
    md: { base: 'h-9 text-sm rounded-lg pl-9', padClear: 'pr-13', padPlain: 'pr-9', leading: 'size-4 left-3' },
    lg: { base: 'h-10 text-sm rounded-lg pl-10', padClear: 'pr-14', padPlain: 'pr-10', leading: 'size-4.5 left-3' },
    xl: { base: 'h-11 text-base rounded-xl pl-11', padClear: 'pr-15', padPlain: 'pr-11', leading: 'size-5 left-3.5' },
};

function toIsoDate(d: Date): string {
    const y = d.getFullYear();
    const m = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    return `${y}-${m}-${day}`;
}

function parseIsoDate(iso?: string): Date | null {
    if (!iso) return null;
    const match = /^(\d{4})-(\d{1,2})-(\d{1,2})/.exec(iso.trim());
    if (!match) return null;
    return new Date(Number(match[1]), Number(match[2]) - 1, Number(match[3]));
}

function formatReadableDate(iso: string): string {
    const d = parseIsoDate(iso);
    if (!d) return iso;
    return `${d.getDate()} ${MONTHS_SHORT[d.getMonth()]} ${d.getFullYear()}`;
}

function format12HourTime(hhmm: string): string {
    const [hStr = '09', mStr = '00'] = hhmm.split(':');
    const h = Number.parseInt(hStr, 10) || 0;
    const suffix = h >= 12 ? 'PM' : 'AM';
    const hour12 = h % 12 === 0 ? 12 : h % 12;
    return `${String(hour12).padStart(2, '0')}:${mStr} ${suffix}`;
}

interface CalendarCell {
    iso: string;
    year: number;
    month: number;
    dayNumber: number;
    isCurrentMonth: boolean;
}

function buildMonthCells(year: number, month: number, firstDayOfWeek: 0 | 1): CalendarCell[] {
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    let startingDay = new Date(year, month, 1).getDay();
    if (firstDayOfWeek === 1) {
        startingDay = startingDay === 0 ? 6 : startingDay - 1;
    }

    const cells: CalendarCell[] = [];
    const prevMonthLastDay = new Date(year, month, 0).getDate();

    for (let i = startingDay - 1; i >= 0; i--) {
        const d = new Date(year, month - 1, prevMonthLastDay - i);
        cells.push({
            iso: toIsoDate(d),
            year: d.getFullYear(),
            month: d.getMonth(),
            dayNumber: d.getDate(),
            isCurrentMonth: false,
        });
    }

    for (let i = 1; i <= daysInMonth; i++) {
        const d = new Date(year, month, i);
        cells.push({
            iso: toIsoDate(d),
            year: d.getFullYear(),
            month: d.getMonth(),
            dayNumber: i,
            isCurrentMonth: true,
        });
    }

    const totalCells = cells.length <= 35 ? 35 : 42;
    const trailingCount = totalCells - cells.length;
    for (let i = 1; i <= trailingCount; i++) {
        const d = new Date(year, month + 1, i);
        cells.push({
            iso: toIsoDate(d),
            year: d.getFullYear(),
            month: d.getMonth(),
            dayNumber: i,
            isCurrentMonth: false,
        });
    }

    return cells;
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
    dualMonth = false,
    firstDayOfWeek = 1,
    disabledDates = [],
    disabledDaysOfWeek = [],
    markers = {},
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
    const tsc = TRIGGER_SIZE_CLASSES[size] ?? TRIGGER_SIZE_CLASSES.md;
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

    const [viewMode, setViewMode] = React.useState<'days' | 'months' | 'years'>(() =>
        type === 'month' ? 'months' : 'days',
    );
    const [viewYear, setViewYear] = React.useState(() => firstDate.getFullYear());
    const [viewMonth, setViewMonth] = React.useState(() => firstDate.getMonth());
    const [yearsStart, setYearsStart] = React.useState(() => Math.floor(firstDate.getFullYear() / 12) * 12);
    const [hoverIso, setHoverIso] = React.useState<string | null>(null);
    const [activePreset, setActivePreset] = React.useState<string | null>(null);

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
        if (!open) return;
        setViewMode(type === 'month' ? 'months' : 'days');
        const anchorDate = firstDate;
        setViewYear(anchorDate.getFullYear());
        setViewMonth(anchorDate.getMonth());
        setYearsStart(Math.floor(anchorDate.getFullYear() / 12) * 12);
    }, [firstDate, open, type]);

    React.useEffect(() => {
        if (inline || !open) return;
        const handleOutside = (event: MouseEvent) => {
            const target = event.target as Node | null;
            if (!target) return;
            if (rootRef.current?.contains(target) || panelRef.current?.contains(target)) {
                return;
            }
            setOpen(false);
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

    const weekDayNames = React.useMemo(() => {
        const names = [...DAYS_SHORT];
        if (firstDayOfWeek === 1) {
            const sunday = names.shift();
            if (sunday) names.push(sunday);
        }
        return names;
    }, [firstDayOfWeek]);

    const primaryCells = React.useMemo(
        () => buildMonthCells(viewYear, viewMonth, firstDayOfWeek),
        [firstDayOfWeek, viewMonth, viewYear],
    );

    const secondYear = viewMonth === 11 ? viewYear + 1 : viewYear;
    const secondMonth = viewMonth === 11 ? 0 : viewMonth + 1;
    const secondaryCells = React.useMemo(
        () => (dualMonth ? buildMonthCells(secondYear, secondMonth, firstDayOfWeek) : []),
        [dualMonth, firstDayOfWeek, secondMonth, secondYear],
    );

    const yearsList = React.useMemo(
        () => Array.from({ length: 12 }, (_, idx) => yearsStart + idx),
        [yearsStart],
    );

    const isDayDisabled = (iso: string): boolean => {
        if (disabled || readOnly) return true;
        if (minDate && iso < minDate.slice(0, 10)) return true;
        if (maxDate && iso > maxDate.slice(0, 10)) return true;
        if (disabledDates.includes(iso)) return true;
        if (disabledDaysOfWeek.length > 0) {
            const parsed = parseIsoDate(iso);
            if (parsed && disabledDaysOfWeek.includes(parsed.getDay())) return true;
        }
        return false;
    };

    const isMonthDisabled = (mIdx: number): boolean => {
        const minY = minDate ? Number(minDate.slice(0, 4)) : null;
        const minM = minDate ? Number(minDate.slice(5, 7)) - 1 : null;
        const maxY = maxDate ? Number(maxDate.slice(0, 4)) : null;
        const maxM = maxDate ? Number(maxDate.slice(5, 7)) - 1 : null;
        if (minY !== null && minM !== null && (viewYear < minY || (viewYear === minY && mIdx < minM))) return true;
        if (maxY !== null && maxM !== null && (viewYear > maxY || (viewYear === maxY && mIdx > maxM))) return true;
        return false;
    };

    const isYearDisabled = (yr: number): boolean => {
        if (minDate && yr < Number(minDate.slice(0, 4))) return true;
        if (maxDate && yr > Number(maxDate.slice(0, 4))) return true;
        return false;
    };

    const selectedStartIso = isRangeMode && Array.isArray(current) && current[0] ? current[0].slice(0, 10) : null;
    const selectedEndIso = isRangeMode && Array.isArray(current) && current[1] ? current[1].slice(0, 10) : null;
    const effectiveEndIso = selectedEndIso ?? hoverIso;

    const rangeMinIso = selectedStartIso && effectiveEndIso
        ? (selectedStartIso <= effectiveEndIso ? selectedStartIso : effectiveEndIso)
        : null;
    const rangeMaxIso = selectedStartIso && effectiveEndIso
        ? (selectedStartIso <= effectiveEndIso ? effectiveEndIso : selectedStartIso)
        : null;

    const rangeDaysCount = React.useMemo(() => {
        if (!isRangeMode || !selectedStartIso || !selectedEndIso) return 0;
        const d0 = parseIsoDate(selectedStartIso);
        const d1 = parseIsoDate(selectedEndIso);
        if (!d0 || !d1) return 0;
        const utc0 = Date.UTC(d0.getFullYear(), d0.getMonth(), d0.getDate());
        const utc1 = Date.UTC(d1.getFullYear(), d1.getMonth(), d1.getDate());
        return Math.round(Math.abs(utc1 - utc0) / 86400_000) + 1;
    }, [isRangeMode, selectedEndIso, selectedStartIso]);

    const isSelectedDay = (iso: string): boolean => {
        if (Array.isArray(current)) return current.some((v) => v.slice(0, 10) === iso);
        return typeof current === 'string' && current.slice(0, 10) === iso;
    };

    const isInMidRange = (iso: string): boolean => {
        if (!isRangeMode || !rangeMinIso || !rangeMaxIso) return false;
        return iso > rangeMinIso && iso < rangeMaxIso;
    };

    const handleDayClick = (cell: CalendarCell) => {
        if (isDayDisabled(cell.iso)) return;
        setActivePreset(null);
        setViewYear(cell.year);
        setViewMonth(cell.month);

        if (isRangeMode) {
            const arr = Array.isArray(current) ? current : [];
            const fmtStart = (d: string) => (type === 'datetime-range' ? `${d} ${startTime}` : d);
            const fmtEnd = (d: string) => (type === 'datetime-range' ? `${d} ${endTime}` : d);
            if (arr.length === 0 || arr.length === 2) {
                commit([fmtStart(cell.iso)]);
                setHoverIso(null);
            } else {
                const d0 = arr[0].slice(0, 10);
                const ordered = cell.iso < d0 ? [fmtStart(cell.iso), fmtEnd(d0)] : [fmtStart(d0), fmtEnd(cell.iso)];
                commit(ordered);
                setHoverIso(null);
                if (!inline && type === 'range') setOpen(false);
            }
            return;
        }

        if (type === 'multiple') {
            const arr = Array.isArray(current) ? current : current ? [current] : [];
            const next = arr.includes(cell.iso) ? arr.filter((d) => d !== cell.iso) : [...arr, cell.iso].sort();
            commit(next);
            return;
        }

        if (type === 'datetime') {
            commit(`${cell.iso} ${startTime}`);
            return;
        }

        commit(cell.iso);
        if (!inline) setOpen(false);
    };

    const displayLabel = React.useMemo(() => {
        const formatSingleItem = (raw: string): string => {
            if (!raw) return '';
            if (type === 'month') {
                const m = /^(\d{4})-(\d{2})$/.exec(raw.trim());
                if (m) {
                    const monthIdx = Math.max(0, Math.min(11, Number(m[2]) - 1));
                    return `${MONTHS_FULL[monthIdx]} ${m[1]}`;
                }
            }
            if (type === 'time' || type === 'time-range') {
                return time24 ? raw : format12HourTime(raw);
            }
            const dtMatch = /^(\d{4}-\d{2}-\d{2})(?:\s+(\d{2}:\d{2}))?/.exec(raw.trim());
            if (dtMatch) {
                const datePart = formatReadableDate(dtMatch[1]);
                if (dtMatch[2]) {
                    const timePart = time24 ? dtMatch[2] : format12HourTime(dtMatch[2]);
                    return `${datePart} ${timePart}`;
                }
                return datePart;
            }
            return raw;
        };

        if (Array.isArray(current)) {
            if (current.length === 0) return '';
            if (isRangeMode || type === 'time-range') {
                return current.length === 2
                    ? `${formatSingleItem(current[0])} — ${formatSingleItem(current[1])}`
                    : `${formatSingleItem(current[0])} — ...`;
            }
            if (current.length === 1) return formatSingleItem(current[0]);
            return `${current.length} dates selected`;
        }
        return formatSingleItem(current);
    }, [current, isRangeMode, time24, type]);

    const todayIso = toIsoDate(new Date());
    const presetButtons = React.useMemo(() => {
        if (!presets || !hasCalendar || type === 'month' || type === 'multiple') return [];
        const addDays = (days: number) => toIsoDate(new Date(Date.now() + days * 86400_000));
        if (isRangeMode) {
            const now = new Date();
            const startOfMonth = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-01`;
            const lastMonthStart = new Date(now.getFullYear(), now.getMonth() - 1, 1);
            const lastMonthEnd = new Date(now.getFullYear(), now.getMonth(), 0);
            return [
                { key: 'today', label: 'Today', val: [todayIso, todayIso] },
                { key: 'yesterday', label: 'Yesterday', val: [addDays(-1), addDays(-1)] },
                { key: 'last7Days', label: 'Last 7 Days', val: [addDays(-6), todayIso] },
                { key: 'next7Days', label: 'Next 7 Days', val: [todayIso, addDays(6)] },
                { key: 'thisMonth', label: 'This Month', val: [startOfMonth, todayIso] },
                { key: 'lastMonth', label: 'Last Month', val: [toIsoDate(lastMonthStart), toIsoDate(lastMonthEnd)] },
            ];
        }
        return [
            { key: 'today', label: 'Today', val: todayIso },
            { key: 'yesterday', label: 'Yesterday', val: addDays(-1) },
            { key: 'tomorrow', label: 'Tomorrow', val: addDays(1) },
            { key: 'next7Days', label: '+7 Days', val: addDays(7) },
        ];
    }, [hasCalendar, isRangeMode, presets, todayIso, type]);

    const stepPrev = () => {
        if (viewMode === 'days') {
            if (viewMonth === 0) {
                setViewMonth(11);
                setViewYear((y) => y - 1);
            } else {
                setViewMonth((m) => m - 1);
            }
        } else if (viewMode === 'months') {
            setViewYear((y) => y - 1);
        } else {
            setYearsStart((s) => s - 12);
        }
    };

    const stepNext = () => {
        if (viewMode === 'days') {
            if (viewMonth === 11) {
                setViewMonth(0);
                setViewYear((y) => y + 1);
            } else {
                setViewMonth((m) => m + 1);
            }
        } else if (viewMode === 'months') {
            setViewYear((y) => y + 1);
        } else {
            setYearsStart((s) => s + 12);
        }
    };

    const renderMonthGrid = (gridCells: CalendarCell[], title?: string) => (
        <div className={cn('w-65', dualMonth && 'shrink-0')}>
            {title ? <div className="text-xs font-semibold text-center pb-2 text-foreground/80">{title}</div> : null}
            <div className="grid grid-cols-7 text-center gap-1 mb-1">
                {weekDayNames.map((w) => (
                    <div key={w} className="text-[11px] font-semibold text-muted-foreground py-1 select-none">
                        {w}
                    </div>
                ))}
            </div>
            <div className="grid grid-cols-7 gap-y-1 text-center">
                {gridCells.map((cell) => {
                    const disabledDay = isDayDisabled(cell.iso);
                    const isSelected = isSelectedDay(cell.iso);
                    const isStart = Boolean(selectedStartIso && cell.iso === rangeMinIso);
                    const isEnd = Boolean(rangeMaxIso && cell.iso === rangeMaxIso);
                    const midRange = isInMidRange(cell.iso);
                    const isToday = cell.iso === todayIso;
                    const marker = markers[cell.iso];

                    return (
                        <div
                            key={cell.iso}
                            className={cn(
                                'relative p-0.5',
                                midRange && 'bg-primary/15',
                                isStart && effectiveEndIso && rangeMinIso !== rangeMaxIso && 'rounded-l-lg bg-primary/15',
                                isEnd && selectedStartIso && rangeMinIso !== rangeMaxIso && 'rounded-r-lg bg-primary/15',
                            )}
                        >
                            <button
                                type="button"
                                disabled={disabledDay}
                                onMouseEnter={() => isRangeMode && selectedStartIso && !selectedEndIso && setHoverIso(cell.iso)}
                                onClick={() => handleDayClick(cell)}
                                className={cn(
                                    'relative size-8 mx-auto flex flex-col items-center justify-center text-xs rounded-lg transition-colors select-none font-medium tabular-nums cursor-pointer',
                                    isSelected || isStart || isEnd
                                        ? 'bg-primary text-primary-foreground font-bold shadow-xs hover:bg-primary/90'
                                        : midRange
                                          ? 'text-primary font-semibold hover:bg-primary/20'
                                          : !cell.isCurrentMonth
                                            ? 'text-muted-foreground/40 hover:bg-muted/50'
                                            : 'hover:bg-muted text-foreground',
                                    isToday && !isSelected && !midRange && 'ring-1 ring-primary/40 font-semibold',
                                    disabledDay && 'opacity-25 cursor-not-allowed pointer-events-none line-through',
                                )}
                            >
                                <span>{cell.dayNumber}</span>
                                {marker ? (
                                    <span
                                        className={cn(
                                            'size-1 rounded-full absolute bottom-1',
                                            isSelected || isStart || isEnd
                                                ? 'bg-primary-foreground'
                                                : marker === 'emerald' || marker === 'success'
                                                  ? 'bg-emerald-500'
                                                  : marker === 'amber' || marker === 'warning'
                                                    ? 'bg-amber-500'
                                                    : marker === 'rose' || marker === 'destructive'
                                                      ? 'bg-rose-500'
                                                      : 'bg-primary',
                                        )}
                                    />
                                ) : null}
                            </button>
                        </div>
                    );
                })}
            </div>
        </div>
    );

    const handleClear = () => {
        setActivePreset(null);
        setHoverIso(null);
        commit(Array.isArray(current) ? [] : '');
    };

    const hiddenValue = Array.isArray(current)
        ? (isRangeMode || type === 'time-range') && current.length === 2
            ? `${current[0]} to ${current[1]}`
            : current.join(',')
        : current;

    const calendarPanel = (
        <div
            ref={!inline ? panelRef : undefined}
            className={cn(
                'vibe-date-time-panel rounded-xl border border-border bg-card text-card-foreground shadow-xl overflow-hidden focus:outline-none w-max max-w-[calc(100vw-2rem)]',
                inline ? 'shadow-2xs w-full sm:w-max' : cn('absolute left-0 z-50 animate-vibe-fade-up', flippedUp ? 'bottom-full mb-1.5' : 'top-full mt-1.5'),
            )}
        >
            <div className="flex flex-col sm:flex-row w-full sm:items-stretch">
                {presetButtons.length > 0 ? (
                    <div className="vibe-date-time-presets w-full sm:w-44 sm:shrink-0 relative">
                        <div className="sm:absolute sm:inset-0 w-full h-full flex flex-row sm:flex-col gap-1 p-2 sm:p-2.5 sm:border-r border-b sm:border-b-0 border-border/70 overflow-x-auto sm:overflow-y-auto scrollbar bg-muted/20 select-none">
                            {presetButtons.map((preset) => {
                                const isActivePreset = activePreset === preset.key;
                                return (
                                    <button
                                        key={preset.key}
                                        type="button"
                                        disabled={disabled || readOnly}
                                        onClick={() => {
                                            if (disabled || readOnly) return;
                                            setActivePreset(preset.key);
                                            const nextVal = Array.isArray(preset.val)
                                                ? type === 'datetime-range'
                                                    ? [`${preset.val[0]} ${startTime}`, `${preset.val[1]} ${endTime}`]
                                                    : preset.val
                                                : type === 'datetime'
                                                    ? `${preset.val} ${startTime}`
                                                    : preset.val;
                                            commit(nextVal);
                                            const targetDate = parseIsoDate(Array.isArray(nextVal) ? nextVal[0] : nextVal);
                                            if (targetDate) {
                                                setViewYear(targetDate.getFullYear());
                                                setViewMonth(targetDate.getMonth());
                                            }
                                            if (!inline) setOpen(false);
                                        }}
                                        className={cn(
                                            'flex items-center justify-between text-left whitespace-nowrap px-2.5 py-1.5 rounded-lg text-xs font-medium shrink-0 transition-colors cursor-pointer disabled:opacity-40',
                                            isActivePreset
                                                ? 'bg-primary text-primary-foreground font-semibold shadow-2xs hover:bg-primary/90'
                                                : 'text-muted-foreground hover:text-foreground hover:bg-muted',
                                        )}
                                    >
                                        <span>{preset.label}</span>
                                    </button>
                                );
                            })}
                        </div>
                    </div>
                ) : null}

                <div className="shrink-0">
                    {hasCalendar ? (
                        <>
                            {/* Blade-exact Header with Interactive Month/Year Fast-Jump */}
                            <div className="vibe-date-time-header flex items-center justify-between px-3.5 py-2.5 border-b border-border/70 select-none">
                                <div className="flex items-center gap-1.5 font-semibold text-sm">
                                    {viewMode === 'days' ? (
                                        <div className="flex items-center gap-1">
                                            <button
                                                type="button"
                                                aria-label="Select month"
                                                onClick={() => setViewMode('months')}
                                                className="inline-flex items-center gap-1 h-7 px-2 py-1 rounded-md text-xs font-semibold text-foreground hover:bg-muted transition-colors cursor-pointer"
                                            >
                                                <span>{MONTHS_FULL[viewMonth]}</span>
                                                <svg className="size-3 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                                    <path d="M19 9l-7 6-7-6" />
                                                </svg>
                                            </button>
                                            <button
                                                type="button"
                                                aria-label="Select year"
                                                onClick={() => setViewMode('years')}
                                                className="inline-flex items-center gap-1 h-7 px-2 py-1 rounded-md text-xs font-semibold text-foreground hover:bg-muted transition-colors cursor-pointer"
                                            >
                                                <span>{viewYear}</span>
                                                <svg className="size-3 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                                    <path d="M19 9l-7 6-7-6" />
                                                </svg>
                                            </button>
                                        </div>
                                    ) : viewMode === 'months' ? (
                                        <button
                                            type="button"
                                            onClick={() => setViewMode('years')}
                                            className="inline-flex items-center gap-1.5 h-7 px-2 py-1 rounded-md text-xs font-semibold text-foreground hover:bg-muted transition-colors cursor-pointer"
                                        >
                                            <span>{viewYear}</span>
                                            <span className="text-xs font-normal text-muted-foreground">(Select Month)</span>
                                            <svg className="size-3 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                                <path d="M19 9l-7 6-7-6" />
                                            </svg>
                                        </button>
                                    ) : (
                                        <div className="px-2 py-1 text-foreground text-xs font-semibold flex items-center gap-1">
                                            <span>{yearsStart} — {yearsStart + 11}</span>
                                            <span className="text-xs font-normal text-muted-foreground">(Select Year)</span>
                                        </div>
                                    )}
                                </div>

                                <div className="flex items-center gap-1">
                                    <button
                                        type="button"
                                        disabled={disabled || readOnly}
                                        aria-label="Previous"
                                        onClick={stepPrev}
                                        className="inline-flex items-center justify-center size-7 rounded-lg text-muted-foreground hover:bg-muted hover:text-foreground transition-colors cursor-pointer disabled:opacity-40"
                                    >
                                        <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                            <path d="M15 19l-7-7 7-7" />
                                        </svg>
                                    </button>
                                    <button
                                        type="button"
                                        disabled={disabled || readOnly}
                                        aria-label="Next"
                                        onClick={stepNext}
                                        className="inline-flex items-center justify-center size-7 rounded-lg text-muted-foreground hover:bg-muted hover:text-foreground transition-colors cursor-pointer disabled:opacity-40"
                                    >
                                        <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                            <path d="M9 5l7 7-7 7" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            {/* Calendar / Month / Year Grid */}
                            <div className="vibe-date-time-calendar p-3">
                                {viewMode === 'days' ? (
                                    <div className="flex flex-col sm:flex-row gap-4">
                                        {renderMonthGrid(primaryCells, dualMonth ? `${MONTHS_FULL[viewMonth]} ${viewYear}` : undefined)}
                                        {dualMonth ? (
                                            <div className="hidden sm:block border-l border-border/70 pl-4">
                                                {renderMonthGrid(secondaryCells, `${MONTHS_FULL[secondMonth]} ${secondYear}`)}
                                            </div>
                                        ) : null}
                                    </div>
                                ) : viewMode === 'months' ? (
                                    <div className="w-65 grid grid-cols-3 gap-2 py-2">
                                        {MONTHS_FULL.map((mName, mIdx) => {
                                            const mDisabled = isMonthDisabled(mIdx);
                                            const ym = `${viewYear}-${String(mIdx + 1).padStart(2, '0')}`;
                                            const isCurrentM = type === 'month' ? current === ym : viewMonth === mIdx;
                                            return (
                                                <button
                                                    key={mName}
                                                    type="button"
                                                    disabled={disabled || readOnly || mDisabled}
                                                    onClick={() => {
                                                        if (type === 'month') {
                                                            commit(ym);
                                                            if (!inline) setOpen(false);
                                                        } else {
                                                            setViewMonth(mIdx);
                                                            setViewMode('days');
                                                        }
                                                    }}
                                                    className={cn(
                                                        'py-2.5 px-2 text-xs rounded-lg font-medium transition-colors text-center cursor-pointer',
                                                        isCurrentM
                                                            ? 'bg-primary text-primary-foreground font-bold shadow-xs'
                                                            : 'hover:bg-muted text-foreground',
                                                        mDisabled && 'opacity-25 cursor-not-allowed pointer-events-none line-through',
                                                    )}
                                                >
                                                    {type === 'month' ? MONTHS_SHORT[mIdx] : mName}
                                                </button>
                                            );
                                        })}
                                    </div>
                                ) : (
                                    <div className="w-65 grid grid-cols-3 gap-2 py-2">
                                        {yearsList.map((yNum) => {
                                            const yDisabled = isYearDisabled(yNum);
                                            const isCurrentY = viewYear === yNum;
                                            return (
                                                <button
                                                    key={yNum}
                                                    type="button"
                                                    disabled={disabled || readOnly || yDisabled}
                                                    onClick={() => {
                                                        setViewYear(yNum);
                                                        setViewMode(type === 'month' ? 'months' : 'days');
                                                    }}
                                                    className={cn(
                                                        'py-2.5 px-2 text-xs rounded-lg font-medium font-mono transition-colors text-center cursor-pointer',
                                                        isCurrentY
                                                            ? 'bg-primary text-primary-foreground font-bold shadow-xs'
                                                            : 'hover:bg-muted text-foreground',
                                                        yDisabled && 'opacity-25 cursor-not-allowed pointer-events-none',
                                                    )}
                                                >
                                                    {yNum}
                                                </button>
                                            );
                                        })}
                                    </div>
                                )}
                            </div>
                        </>
                    ) : null}

                    {hasTime ? (
                        <div className={cn('vibe-date-time-time px-3.5 py-2.5 bg-muted/20 space-y-2', hasCalendar && 'border-t border-border/70')}>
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

                    {/* Blade Footer Action Bar (Clear, Range Days Badge & Apply) */}
                    {canClear || rangeDaysCount > 0 || !inline ? (
                        <div className="flex items-center justify-between gap-2 px-3.5 py-2 border-t border-border/70 bg-muted/20 text-xs">
                            <div className="flex items-center gap-2">
                                {canClear ? (
                                    <button
                                        type="button"
                                        disabled={disabled || readOnly}
                                        onClick={handleClear}
                                        className="inline-flex items-center justify-center rounded-md hover:bg-muted text-xs font-medium text-muted-foreground hover:text-foreground px-2 h-7 transition-colors cursor-pointer disabled:opacity-40"
                                    >
                                        Clear
                                    </button>
                                ) : null}
                                {rangeDaysCount > 0 ? (
                                    <span className="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-semibold bg-primary/10 text-primary border border-primary/20">
                                        {rangeDaysCount} days
                                    </span>
                                ) : null}
                            </div>
                            {!inline ? (
                                <button
                                    type="button"
                                    disabled={disabled || readOnly}
                                    onClick={() => setOpen(false)}
                                    className="inline-flex items-center justify-center font-medium h-8 rounded-md bg-primary text-primary-foreground shadow-xs hover:bg-primary/90 px-3 text-xs transition-colors cursor-pointer disabled:opacity-40"
                                >
                                    Apply
                                </button>
                            ) : null}
                        </div>
                    ) : null}
                </div>
            </div>
        </div>
    );

    const placeholderText =
        placeholder ||
        (isRangeMode
            ? 'Select date range...'
            : type === 'time-range'
              ? 'Select time range...'
              : type === 'time'
                ? 'Select time...'
                : type === 'month'
                  ? 'Select month & year...'
                  : 'Select date...');

    return (
        <div ref={rootRef} className={cn('vibe-date-time relative w-full', wrapperClassName)}>
            <FieldLabel
                htmlFor={inputId}
                label={label}
                required={required}
                description={description}
                descriptionId={description ? `${inputId}-description` : undefined}
            />
            {name ? <input type="hidden" name={name} value={hiddenValue} /> : null}

            {!inline ? (
                <div className={cn('relative w-full', open && 'z-50')}>
                    {/* Leading Icon (Clock or Calendar) */}
                    <span className={cn('pointer-events-none absolute top-1/2 -translate-y-1/2 flex items-center justify-center text-muted-foreground z-10', tsc.leading)}>
                        {type === 'time' || type === 'time-range' ? (
                            <svg className="size-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M12 6v6l4 2" />
                            </svg>
                        ) : (
                            <svg className="size-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <path d="M8 2v3M16 2v3M3.5 9.09h17M21 8.5V17c0 3-1.5 5-5 5H8c-3.5 0-5-2-5-5V8.5c0-3 1.5-5 5-5h8c3.5 0 5 2 5 5Z" />
                            </svg>
                        )}
                    </span>

                    <button
                        ref={triggerRef}
                        id={inputId}
                        type="button"
                        disabled={disabled}
                        aria-haspopup="dialog"
                        aria-expanded={open}
                        aria-invalid={hasError ? 'true' : 'false'}
                        aria-describedby={describedBy}
                        onClick={() => !readOnly && setOpen((prev) => !prev)}
                        className={cn(
                            'vibe-date-time-trigger vibe-input-control w-full flex items-center text-left transition-colors duration-150 cursor-pointer focus-visible:outline-none',
                            variant === 'flush'
                                ? `${sc.heightText} rounded-none pl-7 ${canClear ? 'pr-12' : 'pr-7'}`
                                : `${tsc.base} ${canClear ? tsc.padClear : tsc.padPlain}`,
                            getInputVariantClasses(variant, hasError),
                            disabled && 'opacity-50 pointer-events-none bg-muted/40',
                            className,
                        )}
                    >
                        <span className={cn('truncate tabular-nums', sc.inputFont, displayLabel ? 'text-foreground' : 'text-muted-foreground')}>
                            {displayLabel || placeholderText}
                        </span>
                    </button>

                    {/* Precision Trailing Controls (Clear X SVG + Chevron Indicator as sibling buttons) */}
                    <div className="absolute right-2.5 top-1/2 -translate-y-1/2 flex items-center gap-1">
                        {canClear && displayLabel && !disabled && !readOnly ? (
                            <button
                                type="button"
                                aria-label="Clear date"
                                title="Clear"
                                onClick={(e) => {
                                    e.stopPropagation();
                                    handleClear();
                                }}
                                className="inline-flex items-center justify-center size-5 rounded-md text-muted-foreground hover:bg-muted hover:text-foreground transition-colors cursor-pointer"
                            >
                                <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                    <path d="M18 6L6 18M6 6l12 12" />
                                </svg>
                            </button>
                        ) : null}
                        <button
                            type="button"
                            tabIndex={-1}
                            disabled={disabled}
                            aria-label="Toggle calendar"
                            onClick={() => !disabled && !readOnly && setOpen((prev) => !prev)}
                            className={cn(
                                'inline-flex items-center justify-center size-5 rounded-md text-muted-foreground hover:bg-muted hover:text-foreground transition-transform duration-200 cursor-pointer',
                                open && 'rotate-180 text-foreground',
                            )}
                        >
                            <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <path d="M19 9l-7 6-7-6" />
                            </svg>
                        </button>
                    </div>

                    {open ? calendarPanel : null}
                </div>
            ) : (
                calendarPanel
            )}

            <FieldMessage id={inputId} error={resolvedError} info={info} />
        </div>
    );
}
