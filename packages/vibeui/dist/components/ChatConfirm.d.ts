import * as React from 'react';
export type ChatConfirmType = 'action' | 'code' | 'question' | 'summary';
export type ChatConfirmStatus = 'pending' | 'submitting' | 'approved' | 'answered' | 'rejected' | 'skipped' | 'expired' | 'error';
export type ChatConfirmRisk = 'info' | 'warning' | 'destructive';
export type ChatConfirmDecision = 'approved' | 'rejected' | 'answered' | 'skipped';
export interface ChatConfirmOption {
    value: string;
    label?: string;
    description?: string;
    badge?: string;
    disabled?: boolean;
}
export interface ChatConfirmSummaryItem {
    label: string;
    value: string;
    meta?: string;
    emphasis?: boolean;
}
export interface ChatConfirmEventDetail {
    id: string;
    type: ChatConfirmType;
    tool: string | null;
    decision: ChatConfirmDecision;
    payload: Record<string, unknown>;
    remember: boolean;
    edited: boolean;
}
export interface ChatConfirmProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    id?: string;
    type?: ChatConfirmType;
    status?: ChatConfirmStatus;
    defaultStatus?: ChatConfirmStatus;
    risk?: ChatConfirmRisk;
    title?: React.ReactNode;
    description?: React.ReactNode;
    tool?: string | null;
    badge?: string;
    params?: Record<string, unknown> | string | null;
    paramsView?: 'table' | 'json';
    paramsOpen?: boolean;
    approveLabel?: string;
    rejectLabel?: string;
    showReject?: boolean;
    errorMessage?: string | null;
    resolvedBy?: string | null;
    resolvedAt?: string | null;
    resolvedSummary?: string | null;
    autoResolve?: boolean;
    embedded?: boolean;
    grouped?: boolean;
    locale?: 'en' | 'id' | string;
    code?: string | null;
    language?: string;
    filename?: string;
    lineNumbers?: boolean;
    codeMaxHeight?: number | string;
    copyable?: boolean;
    options?: Array<string | ChatConfirmOption>;
    multiple?: boolean;
    optionsLayout?: 'list' | 'chips';
    selected?: string | string[] | null;
    allowOther?: boolean;
    otherLabel?: string;
    otherPlaceholder?: string;
    allowSkip?: boolean;
    summary?: ChatConfirmSummaryItem[] | Record<string, string | number>;
    total?: {
        label?: string;
        value: string;
    } | string | null;
    note?: React.ReactNode;
    expiresAt?: string | number | null;
    ttl?: number | null;
    editableParams?: boolean;
    allowSessionRemember?: boolean;
    sessionRememberLabel?: string;
    blocking?: boolean;
    blockingMessage?: string;
    escapeToReject?: boolean;
    headerSlot?: React.ReactNode;
    bodySlot?: React.ReactNode;
    actionsSlot?: React.ReactNode;
    resolvedSlot?: React.ReactNode;
    onDecision?: (detail: ChatConfirmEventDetail) => void | Promise<void>;
    onExpire?: (id: string) => void;
}
/**
 * Human-in-the-loop confirmation card for AI tool approvals, code/command runs, clarification questions, and summaries.
 */
export declare const ChatConfirm: React.ForwardRefExoticComponent<ChatConfirmProps & React.RefAttributes<HTMLDivElement>>;
