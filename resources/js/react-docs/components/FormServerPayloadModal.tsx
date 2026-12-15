import * as React from 'react';
import { Badge } from '../../react/components/Badge';
import { Button } from '../../react/components/Button';
import { Modal, ModalContent, ModalFooter, ModalHeader } from '../../react/components/Modal';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '../../react/components/Table';
import { cn } from '../../react/lib/cn';
import type { LocaleCode } from '../types';

export const VIBE_REACT_FORM_SUBMITTED_EVENT = 'vibe-react-form-submitted';

export interface FormServerPayloadDetail {
    submittedData: Record<string, unknown>;
    submittedAt: string;
    formLabel?: string;
}

/**
 * Normalize Laravel FormController::store() or generic JSON payload and broadcast it
 * so FormServerPayloadModal opens automatically on the active React docs page.
 */
export function emitFormServerPayload(rawData: unknown, formLabel?: string): void {
    if (typeof window === 'undefined') return;
    const obj =
        rawData && typeof rawData === 'object' && !Array.isArray(rawData)
            ? (rawData as Record<string, unknown>)
            : { value: rawData };
    const submittedData =
        obj.submitted_data && typeof obj.submitted_data === 'object' && !Array.isArray(obj.submitted_data)
            ? (obj.submitted_data as Record<string, unknown>)
            : obj;
    const submittedAt =
        typeof obj.submitted_at === 'string' && obj.submitted_at.length > 0
            ? obj.submitted_at
            : new Date().toLocaleTimeString();

    window.dispatchEvent(
        new CustomEvent<FormServerPayloadDetail>(VIBE_REACT_FORM_SUBMITTED_EVENT, {
            detail: { submittedData, submittedAt, formLabel },
        }),
    );
}

const MODAL_STRINGS: Record<
    LocaleCode,
    {
        pillLabel: string;
        keysSuffix: string;
        title: string;
        desc: string;
        tabJson: string;
        tabTable: string;
        colField: string;
        colValue: string;
        emptyValue: string;
        responseTime: string;
        close: string;
    }
> = {
    en: {
        pillLabel: 'Server Data',
        keysSuffix: 'keys',
        title: 'Server Payload Received',
        desc: 'HTTP multipart/JSON payload parsed by FormController::store() on the backend.',
        tabJson: 'JSON Payload',
        tabTable: 'Table View',
        colField: 'Field Name',
        colValue: 'Received Value',
        emptyValue: '(empty)',
        responseTime: 'Server Response:',
        close: 'Close',
    },
    id: {
        pillLabel: 'Data Server',
        keysSuffix: 'field',
        title: 'Data Diterima di Server',
        desc: 'Payload HTTP multipart/JSON hasil parsing FormController::store() di backend Laravel.',
        tabJson: 'Payload JSON',
        tabTable: 'Tampilan Tabel',
        colField: 'Nama Field',
        colValue: 'Nilai Diterima',
        emptyValue: '(kosong)',
        responseTime: 'Waktu Respons Server:',
        close: 'Tutup',
    },
};

export function FormServerPayloadModal({ locale = 'en' }: { locale?: LocaleCode }) {
    const [submittedData, setSubmittedData] = React.useState<Record<string, unknown> | null>(null);
    const [submittedAt, setSubmittedAt] = React.useState('');
    const [formLabel, setFormLabel] = React.useState<string | undefined>(undefined);
    const [open, setOpen] = React.useState(false);
    const [activeTab, setActiveTab] = React.useState<'json' | 'table'>('json');

    React.useEffect(() => {
        if (typeof window === 'undefined') return;
        const onSubmitted = (event: Event) => {
            const detail = (event as CustomEvent<FormServerPayloadDetail>).detail;
            if (!detail?.submittedData) return;
            setSubmittedData(detail.submittedData);
            setSubmittedAt(detail.submittedAt || new Date().toLocaleTimeString());
            setFormLabel(detail.formLabel);
            setActiveTab('json');
            setOpen(true);
        };
        window.addEventListener(VIBE_REACT_FORM_SUBMITTED_EVENT, onSubmitted);
        return () => window.removeEventListener(VIBE_REACT_FORM_SUBMITTED_EVENT, onSubmitted);
    }, []);

    const copy = MODAL_STRINGS[locale] ?? MODAL_STRINGS.en;
    const entries = React.useMemo(() => Object.entries(submittedData ?? {}), [submittedData]);

    return (
        <>
            {entries.length > 0 ? (
                <div className="fixed bottom-6 right-6 z-40">
                    <Button
                        type="button"
                        variant="primary"
                        onClick={() => setOpen(true)}
                        className="rounded-full shadow-xl border border-primary-foreground/20"
                    >
                        <span className="flex size-2 rounded-full bg-success animate-pulse" aria-hidden="true" />
                        <span>{copy.pillLabel}</span>
                        <Badge variant="secondary" size="xs" className="rounded-full font-mono">
                            {entries.length} {copy.keysSuffix}
                        </Badge>
                    </Button>
                </div>
            ) : null}

            <Modal open={open} onOpenChange={setOpen} size="2xl">
                <ModalHeader>
                    <div className="flex items-start gap-3">
                        <span className="flex size-10 shrink-0 items-center justify-center rounded-xl bg-success/15 text-success">
                            <svg className="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <path d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <div className="space-y-1">
                            <div className="flex flex-wrap items-center gap-2">
                                <span>{copy.title}</span>
                                <Badge variant="success">200 OK · AJAX</Badge>
                                {formLabel ? <Badge variant="secondary">{formLabel}</Badge> : null}
                            </div>
                            <p className="text-sm font-normal text-muted-foreground">{copy.desc}</p>
                        </div>
                    </div>
                </ModalHeader>

                <ModalContent className="space-y-4">
                    <div className="flex items-center gap-1 border-b border-border pb-1.5" role="tablist">
                        <button
                            type="button"
                            role="tab"
                            aria-selected={activeTab === 'json'}
                            onClick={() => setActiveTab('json')}
                            className={cn(
                                'px-3 py-1.5 text-xs font-semibold rounded-lg transition-colors cursor-pointer',
                                activeTab === 'json'
                                    ? 'bg-primary text-primary-foreground shadow-2xs'
                                    : 'text-muted-foreground hover:text-foreground hover:bg-muted/50',
                            )}
                        >
                            {copy.tabJson}
                        </button>
                        <button
                            type="button"
                            role="tab"
                            aria-selected={activeTab === 'table'}
                            onClick={() => setActiveTab('table')}
                            className={cn(
                                'px-3 py-1.5 text-xs font-semibold rounded-lg transition-colors cursor-pointer',
                                activeTab === 'table'
                                    ? 'bg-primary text-primary-foreground shadow-2xs'
                                    : 'text-muted-foreground hover:text-foreground hover:bg-muted/50',
                            )}
                        >
                            {copy.tabTable}
                        </button>
                    </div>

                    {activeTab === 'json' ? (
                        <div className="relative rounded-xl border border-border bg-background p-4 text-xs font-mono text-foreground overflow-x-auto shadow-inner max-h-80">
                            <pre>
                                <code>{JSON.stringify(submittedData, null, 2)}</code>
                            </pre>
                        </div>
                    ) : (
                        <div className="max-h-80 overflow-y-auto">
                            <Table variant="bordered" dense>
                                <TableHeader>
                                    <TableRow>
                                        <TableHead className="whitespace-nowrap">{copy.colField}</TableHead>
                                        <TableHead>{copy.colValue}</TableHead>
                                    </TableRow>
                                </TableHeader>
                                <TableBody>
                                    {entries.map(([key, val]) => {
                                        const formatted =
                                            val !== null && typeof val === 'object'
                                                ? JSON.stringify(val)
                                                : val === '' || val === null || val === undefined
                                                  ? copy.emptyValue
                                                  : String(val);
                                        return (
                                            <TableRow key={key}>
                                                <TableCell className="font-mono font-semibold text-foreground whitespace-nowrap">
                                                    {key}
                                                </TableCell>
                                                <TableCell className="font-mono text-muted-foreground break-all">
                                                    {formatted}
                                                </TableCell>
                                            </TableRow>
                                        );
                                    })}
                                </TableBody>
                            </Table>
                        </div>
                    )}
                </ModalContent>

                <ModalFooter className="justify-between">
                    <p className="text-[11px] text-muted-foreground">
                        {copy.responseTime}{' '}
                        <span className="font-mono text-foreground font-medium">{submittedAt}</span>
                    </p>
                    <Button type="button" variant="primary" onClick={() => setOpen(false)}>
                        {copy.close}
                    </Button>
                </ModalFooter>
            </Modal>
        </>
    );
}
