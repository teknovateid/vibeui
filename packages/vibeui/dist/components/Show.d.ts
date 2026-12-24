import * as React from 'react';
export interface ShowFieldItem {
    label: string;
    value: React.ReactNode;
    badge?: boolean;
    mono?: boolean;
    fullWidth?: boolean;
}
export type ShowListVariant = 'cards' | 'bordered' | 'minimal' | 'flat';
export type ShowValueFormat = 'text' | 'date' | 'datetime' | 'currency' | 'number' | 'boolean';
export declare function useShowData<TData = Record<string, unknown>>(): TData | null;
export interface ShowProviderProps {
    data?: Record<string, unknown> | null;
    children: React.ReactNode;
}
export declare function ShowProvider({ data, children }: ShowProviderProps): React.JSX.Element;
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
export declare function ShowModal({ open, onOpenChange, mode, sheetPosition, title, description, fields, url, method, headers, mapDataToFields, asyncData, loading, columns, variant, footer, size, children, }: ShowModalProps): React.JSX.Element;
export interface ShowListProps extends React.HTMLAttributes<HTMLDListElement> {
    fields: ShowFieldItem[];
    columns?: 1 | 2 | 3 | 4;
    variant?: ShowListVariant;
}
export declare const ShowList: React.ForwardRefExoticComponent<ShowListProps & React.RefAttributes<HTMLDListElement>>;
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
export declare const Show: React.ForwardRefExoticComponent<ShowProps & React.RefAttributes<HTMLElement>>;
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
export declare const ShowEach: (<T>(props: ShowEachProps<T> & {
    ref?: React.ForwardedRef<HTMLElement>;
}) => React.ReactElement | null) & {
    displayName?: string;
};
