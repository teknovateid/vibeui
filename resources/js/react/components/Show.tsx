import * as React from 'react';
import { cn } from '../lib/cn';
import { Badge } from './Badge';
import { Button } from './Button';
import { Modal } from './Modal';

export interface ShowFieldItem {
    label: string;
    value: React.ReactNode;
    badge?: boolean;
    mono?: boolean;
    fullWidth?: boolean;
}

export interface ShowModalProps {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    title?: React.ReactNode;
    description?: React.ReactNode;
    fields: ShowFieldItem[];
    footer?: React.ReactNode;
    size?: 'sm' | 'md' | 'lg' | 'xl' | '2xl';
}

export function ShowModal({
    open,
    onOpenChange,
    title = 'Record Details',
    description,
    fields,
    footer,
    size = 'lg',
}: ShowModalProps) {
    return (
        <Modal
            open={open}
            onOpenChange={onOpenChange}
            size={size}
            title={title}
            description={description}
            footer={
                footer ?? (
                    <Button variant="secondary" size="sm" onClick={() => onOpenChange(false)}>
                        Close
                    </Button>
                )
            }
        >
            <ShowList fields={fields} />
        </Modal>
    );
}

export interface ShowListProps extends React.HTMLAttributes<HTMLDListElement> {
    fields: ShowFieldItem[];
}

export function ShowList({ fields, className, ...props }: ShowListProps) {
    return (
        <dl className={cn('vibe-show-list grid grid-cols-1 sm:grid-cols-2 gap-3.5', className)} {...props}>
            {fields.map((field, idx) => (
                <div
                    key={`${field.label}-${idx}`}
                    className={cn(
                        'rounded-xl border border-border/70 bg-muted/20 p-3 space-y-1',
                        field.fullWidth && 'sm:col-span-2',
                    )}
                >
                    <dt className="text-[11px] font-semibold uppercase tracking-wider text-muted-foreground">
                        {field.label}
                    </dt>
                    <dd className={cn('text-sm text-foreground', field.mono && 'font-mono text-xs')}>
                        {field.badge ? <Badge variant="secondary" size="sm">{field.value}</Badge> : field.value}
                    </dd>
                </div>
            ))}
        </dl>
    );
}
