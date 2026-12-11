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

export interface ShowModalProps {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    mode?: 'modal' | 'sheet';
    sheetPosition?: 'right' | 'left' | 'top' | 'bottom';
    title?: React.ReactNode;
    description?: React.ReactNode;
    fields?: ShowFieldItem[];
    asyncData?: () => Promise<ShowFieldItem[]>;
    loading?: boolean;
    columns?: 1 | 2 | 3 | 4;
    variant?: ShowListVariant;
    footer?: React.ReactNode;
    size?: 'sm' | 'md' | 'lg' | 'xl' | '2xl';
}

export function ShowModal({
    open,
    onOpenChange,
    mode = 'modal',
    sheetPosition = 'right',
    title = 'Record Details',
    description,
    fields = [],
    asyncData,
    loading = false,
    columns = 2,
    variant = 'cards',
    footer,
    size = 'lg',
}: ShowModalProps) {
    const [remoteFields, setRemoteFields] = React.useState<ShowFieldItem[] | null>(null);
    const [fetching, setFetching] = React.useState(false);

    React.useEffect(() => {
        if (!open || !asyncData) return;
        let cancelled = false;
        setFetching(true);
        void asyncData()
            .then((result) => {
                if (!cancelled) setRemoteFields(result);
            })
            .finally(() => {
                if (!cancelled) setFetching(false);
            });
        return () => {
            cancelled = true;
        };
    }, [asyncData, open]);

    const resolvedFields = remoteFields ?? fields;
    const isBusy = loading || fetching;
    const defaultFooter = (
        <Button variant="secondary" size="sm" onClick={() => onOpenChange(false)}>
            Close
        </Button>
    );

    const body = isBusy ? (
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-3.5" aria-busy="true">
            {Array.from({ length: 4 }, (_, i) => (
                <div key={i} className="rounded-xl border border-border/70 p-3 space-y-2">
                    <Skeleton className="h-3 w-20" />
                    <Skeleton className="h-4 w-3/4" />
                </div>
            ))}
        </div>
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

export function ShowList({
    fields,
    columns = 2,
    variant = 'cards',
    className,
    ...props
}: ShowListProps) {
    const itemVariantClass =
        variant === 'bordered'
            ? 'py-2.5 border-b border-border/70 space-y-1'
            : variant === 'minimal'
              ? 'py-1 space-y-1'
              : variant === 'flat'
                ? 'rounded-lg bg-muted/40 p-3 space-y-1'
                : 'rounded-xl border border-border/70 bg-muted/20 p-3 space-y-1';

    return (
        <dl className={cn('vibe-show-list grid gap-3.5', COLUMN_CLASSES[columns], className)} {...props}>
            {fields.map((field, idx) => (
                <div
                    key={`${field.label}-${idx}`}
                    className={cn(itemVariantClass, field.fullWidth && FULL_WIDTH_SPAN[columns])}
                >
                    <dt className="text-[11px] font-semibold uppercase tracking-wider text-muted-foreground">
                        {field.label}
                    </dt>
                    <dd className={cn('text-sm text-foreground', field.mono && 'font-mono text-xs')}>
                        {field.badge ? (
                            <Badge variant="secondary" size="sm">
                                {field.value}
                            </Badge>
                        ) : (
                            field.value
                        )}
                    </dd>
                </div>
            ))}
        </dl>
    );
}

export interface ShowProps extends React.HTMLAttributes<HTMLElement> {
    as?: React.ElementType;
    value?: React.ReactNode;
    empty?: React.ReactNode;
}

export function Show({ as: Component = 'span', value, empty = '—', className, children, ...props }: ShowProps) {
    const content = children ?? (value !== undefined && value !== null && value !== '' ? value : empty);
    return (
        <Component className={cn('vibe-show', className)} {...props}>
            {content}
        </Component>
    );
}

export interface ShowEachProps<T> {
    items?: T[] | null;
    as?: React.ElementType;
    empty?: React.ReactNode;
    emptyColSpan?: number;
    className?: string;
    children: (item: T, index: number) => React.ReactNode;
}

export function ShowEach<T>({
    items,
    as: Component = 'div',
    empty = 'No items available.',
    emptyColSpan,
    className,
    children,
}: ShowEachProps<T>) {
    const list = items ?? [];
    if (list.length === 0) {
        if (Component === 'tbody') {
            return (
                <tbody className={cn('vibe-show-each', className)}>
                    <tr className="vibe-show-empty">
                        <td colSpan={emptyColSpan} className="py-4 text-center text-xs text-muted-foreground">
                            {empty}
                        </td>
                    </tr>
                </tbody>
            );
        }
        return <div className={cn('vibe-show-empty py-4 text-center text-xs text-muted-foreground', className)}>{empty}</div>;
    }

    return <Component className={cn('vibe-show-each', className)}>{list.map((item, idx) => children(item, idx))}</Component>;
}

