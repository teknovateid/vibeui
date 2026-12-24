import * as React from 'react';
import { type SelectProps, type VibeSelectOption } from './Select';
export interface SelectRemoteBeforeRequestContext {
    url: string;
    method: string;
    headers: Record<string, string | null>;
    params: Record<string, string | number | boolean | null | undefined>;
    query: string;
    searchParam: string;
}
export interface SelectRemoteProps extends Omit<SelectProps, 'options' | 'children' | 'searchable'> {
    api: string;
    method?: 'GET' | 'POST' | 'PUT' | 'PATCH';
    searchParam?: string;
    minChars?: number;
    debounce?: number;
    headers?: Record<string, string | null>;
    params?: Record<string, string | number | boolean | null | undefined>;
    credentials?: RequestCredentials;
    beforeRequest?: (ctx: SelectRemoteBeforeRequestContext) => void | (Partial<Pick<SelectRemoteBeforeRequestContext, 'url' | 'headers' | 'params'>> & {
        body?: unknown;
    }) | Promise<void | (Partial<Pick<SelectRemoteBeforeRequestContext, 'url' | 'headers' | 'params'>> & {
        body?: unknown;
    })>;
    request?: RequestInit;
    initialLabel?: string | string[];
    initialAvatar?: string | string[];
    initialIcon?: React.ReactNode | string | Array<React.ReactNode | string>;
    initialOptions?: VibeSelectOption[];
    selectedLabel?: string | string[];
    selectedAvatar?: string | string[];
    selectedIcon?: React.ReactNode | string | Array<React.ReactNode | string>;
    avatar?: string;
    icon?: React.ReactNode;
    dataKey?: string;
    valueKey?: string;
    labelKey?: string;
    mapOption?: (raw: Record<string, unknown>) => VibeSelectOption;
}
export declare const SelectRemote: React.ForwardRefExoticComponent<SelectRemoteProps & React.RefAttributes<HTMLElement>>;
