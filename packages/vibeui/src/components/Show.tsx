import * as React from 'react';
import { cn } from '../lib/cn';
import { Badge } from './Badge';
import { Button } from './Button';
import { Modal } from './Modal';
import { Sheet } from './Sheet';
import { Skeleton } from './Skeleton';

export interface ShowFieldItem {
    label: string;
    value: React.ReactNode;
    badge?: boolean;
    mono?: boolean;
    fullWidth?: boolean;
}

export type ShowListVariant = 'cards' | 'bordered' | 'minimal' | 'flat';
export type ShowValueFormat = 'text' | 'date' | 'datetime' | 'currency' | 'number' | 'boolean';

interface ShowContextValue {
    data: Record<string, unknown> | null;
}

const ShowDataContext = React.createContext<ShowContextValue>({ data: null });

export function useShowData<TData = Record<string, unknown>>(): TData | null {
    return React.useContext(ShowDataContext).data as TData | null;
}

export interface ShowProviderProps {
    data?: Record<string, unknown> | null;
    children: React.ReactNode;
}

export function ShowProvider({ data = null, children }: ShowProviderProps) {
    return <ShowDataContext.Provider value={{ data }}>{children}</ShowDataContext.Provider>;
}

function isSafeUrl(url: string, allowDataImage = false): boolean {
    const trimmed = url.trim();
    if (!trimmed) return false;
    if (trimmed.startsWith('/') || trimmed.startsWith('#') || trimmed.startsWith('./') || trimmed.startsWith('../')) {
        return !trimmed.startsWith('//');
    }
    const lower = trimmed.toLowerCase();
    if (allowDataImage && lower.startsWith('data:image/')) {
        return true;
    }
    return lower.startsWith('http://') || lower.startsWith('https://') || lower.startsWith('mailto:') || lower.startsWith('tel:');
}

function getByPath(source: unknown, path?: string): unknown {
    if (source === null || source === undefined) return undefined;
    if (!path || path === '.') return source;
    const normalized = path.replace(/\[(\w+)\]/g, '.$1').replace(/^\./, '');
    let current: unknown = source;
    for (const part of normalized.split('.')) {
        if (part === '__proto__' || part === 'constructor' || part === 'prototype') return undefined;
        if (current === null || current === undefined || typeof current !== 'object') return undefined;
        if (!Object.prototype.hasOwnProperty.call(current, part)) return undefined;
        current = (current as Record<string, unknown>)[part];
    }
    return current;
}

function formatShowValue(
    raw: unknown,
    format: ShowValueFormat = 'text',
    locale = 'en-US',
    currency = 'USD',
): React.ReactNode {
    if (raw === null || raw === undefined || raw === '') return undefined;
    if (React.isValidElement(raw)) return raw;

    if (format === 'boolean') {
        return Boolean(raw) && raw !== '0' && raw !== 'false' ? 'Yes' : 'No';
    }
    if (format === 'number' && !Number.isNaN(Number(raw))) {
        return new Intl.NumberFormat(locale).format(Number(raw));
    }
    if (format === 'currency' && !Number.isNaN(Number(raw))) {
        return new Intl.NumberFormat(locale, { style: 'currency', currency }).format(Number(raw));
    }
    if ((format === 'date' || format === 'datetime') && (typeof raw === 'string' || typeof raw === 'number' || raw instanceof Date)) {
        const dt = raw instanceof Date ? raw : new Date(raw);
        if (!Number.isNaN(dt.getTime())) {
            return format === 'datetime'
                ? new Intl.DateTimeFormat(locale, { dateStyle: 'medium', timeStyle: 'short' }).format(dt)
                : new Intl.DateTimeFormat(locale, { dateStyle: 'medium' }).format(dt);
        }
    }
    if (typeof raw === 'object') return JSON.stringify(raw);
    return String(raw);
}

export interface ShowModalProps {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    mode?: 'modal' | 'sheet';
    sheetPosition?: 'right' | 'left' | 'top' | 'bottom';
    title?: React.ReactNode;
    description?: React.ReactNode;
    fields?: ShowFieldItem[];
    url?: string;
    method?: string;
    headers?: HeadersInit;
    mapDataToFields?: (payload: Record<string, unknown>) => ShowFieldItem[];
    asyncData?: () => Promise<ShowFieldItem[]>;
    loading?: boolean;
    columns?: 1 | 2 | 3 | 4;
    variant?: ShowListVariant;
    footer?: React.ReactNode;
    size?: 'sm' | 'md' | 'lg' | 'xl' | '2xl';
    children?: React.ReactNode;
}

function recordToShowFields(payload: Record<string, unknown>): ShowFieldItem[] {
    const source =
        payload.data && typeof payload.data === 'object' && !Array.isArray(payload.data)
            ? (payload.data as Record<string, unknown>)
            : payload;
    return Object.entries(source).map(([key, val]) => ({
        label: key.replace(/[_-]+/g, ' ').replace(/\b\w/g, (c) => c.toUpperCase()),
        value: val === null || val === undefined || val === '' ? '—' : typeof val === 'object' ? JSON.stringify(val) : String(val),
    }));
}

export function ShowModal({
    open,
    onOpenChange,
    mode = 'modal',
    sheetPosition = 'right',
    title = 'Record Details',
    description,
    fields = [],
    url,
    method = 'GET',
    headers,
    mapDataToFields,
    asyncData,
    loading = false,
    columns = 2,
    variant = 'cards',
    footer,
    size = 'lg',
    children,
}: ShowModalProps) {
    const [remoteFields, setRemoteFields] = React.useState<ShowFieldItem[] | null>(null);
    const [remoteRecord, setRemoteRecord] = React.useState<Record<string, unknown> | null>(null);
    const [fetchError, setFetchError] = React.useState<string | null>(null);
    const [fetching, setFetching] = React.useState(false);

    const asyncDataRef = React.useRef(asyncData);
    asyncDataRef.current = asyncData;
    const mapDataToFieldsRef = React.useRef(mapDataToFields);
    mapDataToFieldsRef.current = mapDataToFields;
    const headersRef = React.useRef(headers);
    headersRef.current = headers;
    const hasRemoteSource = Boolean(asyncData || url);

    React.useEffect(() => {
        if (!open) {
            setRemoteFields(null);
            setRemoteRecord(null);
            setFetchError(null);
            setFetching(false);
            return;
        }
        if (!hasRemoteSource) return;

        const controller = typeof AbortController !== 'undefined' ? new AbortController() : null;
        let cancelled = false;
        setFetching(true);
        setFetchError(null);
        setRemoteFields(null);
        setRemoteRecord(null);

        const runAsync = async () => {
            if (asyncDataRef.current) {
                const result = await asyncDataRef.current();
                if (!cancelled) setRemoteFields(result);
                return;
            }
            if (!url) return;
            if (!isSafeUrl(url)) {
                throw new Error('Blocked unsafe API endpoint URL.');
            }
            const response = await fetch(url, {
                method,
                headers: { Accept: 'application/json', ...(headersRef.current as Record<string, string>) },
                ...(controller ? { signal: controller.signal } : {}),
            });
            if (!response.ok) throw new Error(`Failed to load record (${response.status})`);
            const json = (await response.json()) as Record<string, unknown>;
            if (cancelled) return;
            const unwrapped =
                json.data && typeof json.data === 'object' && !Array.isArray(json.data)
                    ? (json.data as Record<string, unknown>)
                    : json;
            setRemoteRecord(unwrapped);
            setRemoteFields(mapDataToFieldsRef.current ? mapDataToFieldsRef.current(unwrapped) : recordToShowFields(unwrapped));
        };

        void runAsync()
            .catch((err) => {
                if (err instanceof Error && err.name === 'AbortError') return;
                if (!cancelled) {
                    setFetchError(err instanceof Error ? err.message : 'Unable to load record.');
                }
            })
            .finally(() => {
                if (!cancelled) setFetching(false);
            });

        return () => {
            cancelled = true;
            controller?.abort();
        };
    }, [hasRemoteSource, method, open, url]);

    const resolvedFields = remoteFields ?? fields;
    const isBusy = loading || fetching;
    const defaultFooter = (
        <Button variant="secondary" size="sm" onClick={() => onOpenChange(false)}>
            Close
        </Button>
    );

    const body = isBusy ? (
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-3.5" role="status" aria-busy="true">
            <span className="sr-only">Loading details...</span>
            {Array.from({ length: 4 }, (_, i) => (
                <div key={i} className="rounded-xl border border-border/70 p-3 space-y-2">
                    <Skeleton className="h-3 w-20" />
                    <Skeleton className="h-4 w-3/4" />
                </div>
            ))}
        </div>
    ) : fetchError ? (
        <div role="alert" className="rounded-xl border border-destructive/30 bg-destructive/10 px-4 py-3 text-sm text-destructive">
            {fetchError}
        </div>
    ) : children ? (
        <ShowProvider data={remoteRecord}>{children}</ShowProvider>
    ) : (
        <ShowList fields={resolvedFields} columns={columns} variant={variant} />
    );

    if (mode === 'sheet') {
        return (
            <Sheet
                open={open}
                onOpenChange={onOpenChange}
                position={sheetPosition}
                size={size}
                title={title}
                description={description}
                footer={footer ?? defaultFooter}
            >
                {body}
            </Sheet>
        );
    }

    return (
        <Modal
            open={open}
            onOpenChange={onOpenChange}
            size={size}
            title={title}
            description={description}
            footer={footer ?? defaultFooter}
        >
            {body}
        </Modal>
    );
}

const COLUMN_CLASSES: Record<1 | 2 | 3 | 4, string> = {
    1: 'grid-cols-1',
    2: 'grid-cols-1 sm:grid-cols-2',
    3: 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3',
    4: 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4',
};

const FULL_WIDTH_SPAN: Record<1 | 2 | 3 | 4, string> = {
    1: '',
    2: 'sm:col-span-2',
    3: 'sm:col-span-2 lg:col-span-3',
    4: 'sm:col-span-2 lg:col-span-4',
};

export interface ShowListProps extends React.HTMLAttributes<HTMLDListElement> {
    fields: ShowFieldItem[];
    columns?: 1 | 2 | 3 | 4;
    variant?: ShowListVariant;
}

export const ShowList = React.forwardRef<HTMLDListElement, ShowListProps>(function ShowList(
    { fields, columns = 2, variant = 'cards', className, ...props },
    ref,
) {
    const itemVariantClass =
        variant === 'bordered'
            ? 'py-2.5 border-b border-border/70 space-y-1'
            : variant === 'minimal'
              ? 'py-1 space-y-1'
              : variant === 'flat'
                ? 'rounded-lg bg-muted/40 p-3 space-y-1'
                : 'rounded-xl border border-border/70 bg-muted/20 p-3 space-y-1';

    return (
        <dl ref={ref} className={cn('vibe-show-list grid gap-3.5', COLUMN_CLASSES[columns], className)} {...props}>
            {fields.map((field, idx) => {
                const isEmptyVal = field.value === null || field.value === undefined || field.value === '';
                const renderedVal = isEmptyVal ? '—' : field.value;
                return (
                    <div
                        key={`${field.label}-${idx}`}
                        className={cn(itemVariantClass, field.fullWidth && FULL_WIDTH_SPAN[columns])}
                    >
                        <dt className="text-[11px] font-semibold uppercase tracking-wider text-muted-foreground">
                            {field.label}
                        </dt>
                        <dd className={cn('text-sm text-foreground break-words', field.mono && 'font-mono text-xs')}>
                            {field.badge && !isEmptyVal ? (
                                <Badge variant="secondary" size="sm">
                                    {renderedVal}
                                </Badge>
                            ) : (
                                renderedVal
                            )}
                        </dd>
                    </div>
                );
            })}
        </dl>
    );
});

ShowList.displayName = 'ShowList';

export interface ShowProps extends React.HTMLAttributes<HTMLElement> {
    as?: React.ElementType;
    field?: string;
    record?: Record<string, unknown> | null;
    value?: React.ReactNode;
    attr?: string;
    empty?: React.ReactNode;
    format?: ShowValueFormat;
    locale?: string;
    currency?: string;
}

const URL_ATTRS = new Set(['href', 'src', 'action', 'formaction', 'poster']);

export const Show = React.forwardRef<HTMLElement, ShowProps>(function Show(
    {
        as: Component = 'span',
        field,
        record,
        value,
        attr,
        empty = '—',
        format = 'text',
        locale = 'en-US',
        currency = 'USD',
        className,
        children,
        ...props
    },
    ref,
) {
    const ctxData = useShowData();
    const resolvedSource = record ?? ctxData;
    const rawValue =
        value !== undefined
            ? value
            : field && resolvedSource
              ? getByPath(resolvedSource, field)
              : undefined;

    if (attr) {
        const attrLower = attr.toLowerCase();
        const attrString = rawValue !== undefined && rawValue !== null ? String(rawValue) : '';
        const safeAttrValue = URL_ATTRS.has(attrLower)
            ? isSafeUrl(attrString, attrLower === 'src')
                ? attrString
                : undefined
            : rawValue !== undefined && rawValue !== null
              ? attrString
              : undefined;

        const boundProps: Record<string, unknown> = {
            ...props,
            ...(safeAttrValue !== undefined ? { [attr]: safeAttrValue } : {}),
        };

        return (
            <Component ref={ref} className={cn('vibe-show', className)} {...boundProps}>
                {children}
            </Component>
        );
    }

    const formatted =
        rawValue !== undefined && rawValue !== null && rawValue !== ''
            ? formatShowValue(rawValue, format, locale, currency)
            : undefined;

    const content = children ?? (formatted !== undefined ? formatted : empty);

    return (
        <Component ref={ref} className={cn('vibe-show', className)} {...props}>
            {content}
        </Component>
    );
});

Show.displayName = 'Show';

export interface ShowEachProps<T> extends Omit<React.HTMLAttributes<HTMLElement>, 'children'> {
    items?: T[] | null;
    path?: string;
    record?: Record<string, unknown> | null;
    as?: React.ElementType;
    empty?: React.ReactNode;
    emptyColSpan?: number;
    className?: string;
    children: (item: T, index: number) => React.ReactNode;
}

function ShowEachInner<T>(
    {
        items,
        path,
        record,
        as: Component = 'div',
        empty = 'No items available.',
        emptyColSpan,
        className,
        children,
        ...props
    }: ShowEachProps<T>,
    ref: React.ForwardedRef<HTMLElement>,
) {
    const ctxData = useShowData();
    const resolvedFromPath =
        items === undefined && path ? getByPath(record ?? ctxData, path) : items;
    const list = Array.isArray(resolvedFromPath) ? (resolvedFromPath as T[]) : [];

    if (list.length === 0) {
        if (Component === 'tbody') {
            return (
                <tbody ref={ref as React.ForwardedRef<HTMLTableSectionElement>} className={cn('vibe-show-each', className)} {...(props as React.HTMLAttributes<HTMLTableSectionElement>)}>
                    <tr className="vibe-show-empty">
                        <td colSpan={emptyColSpan} className="py-4 text-center text-xs text-muted-foreground">
                            {empty}
                        </td>
                    </tr>
                </tbody>
            );
        }
        if (Component === 'ul' || Component === 'ol') {
            return React.createElement(
                Component,
                { ref, className: cn('vibe-show-each', className), ...props },
                <li className="vibe-show-empty py-4 text-center text-xs text-muted-foreground list-none">{empty}</li>,
            );
        }
        return (
            <Component ref={ref} className={cn('vibe-show-each', className)} {...props}>
                <div className="vibe-show-empty py-4 text-center text-xs text-muted-foreground">{empty}</div>
            </Component>
        );
    }

    return (
        <Component ref={ref} className={cn('vibe-show-each', className)} {...props}>
            {list.map((item, idx) => children(item, idx))}
        </Component>
    );
}

export const ShowEach = React.forwardRef(ShowEachInner) as (<T>(
    props: ShowEachProps<T> & { ref?: React.ForwardedRef<HTMLElement> },
) => React.ReactElement | null) & { displayName?: string };

ShowEach.displayName = 'ShowEach';
