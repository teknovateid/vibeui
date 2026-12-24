import * as React from 'react';
export type EditorPreset = 'minimal' | 'basic' | 'standard' | 'full';
export type EditorVariableStyle = 'badge' | 'raw';
export interface EditorVariableItem {
    key: string;
    label: string;
    group?: string;
}
export interface EditorVariableGroup {
    group: string;
    items: EditorVariableItem[];
}
export type EditorVariablesInput = string | string[] | Record<string, string | Record<string, string> | {
    label?: string;
    items?: Record<string, string> | string[];
} | string[]>;
export interface EditorProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'defaultValue' | 'onChange' | 'onFocus' | 'onBlur'> {
    label?: React.ReactNode;
    id?: string;
    name?: string;
    value?: string;
    defaultValue?: string;
    onChange?: (html: string) => void;
    onValueChange?: (html: string) => void;
    placeholder?: string;
    preset?: EditorPreset;
    height?: number | string;
    minHeight?: number | string;
    maxHeight?: number | string;
    autoresize?: boolean;
    menubar?: boolean;
    toolbar?: string | string[] | false | null;
    toolbarMode?: 'sliding' | 'floating' | 'wrap' | 'scrolling';
    toolbarSticky?: boolean;
    statusbar?: boolean;
    readonly?: boolean;
    readOnly?: boolean;
    disabled?: boolean;
    required?: boolean;
    variables?: EditorVariablesInput;
    variableStyle?: EditorVariableStyle;
    variablePrefix?: string;
    variableSuffix?: string;
    variableButtonLabel?: string;
    uploadUrl?: string;
    uploadParam?: string;
    headers?: Record<string, string>;
    params?: Record<string, string>;
    credentials?: RequestCredentials;
    onImageUpload?: (file: File) => Promise<string>;
    description?: React.ReactNode;
    info?: React.ReactNode;
    error?: string | boolean | null;
    errorName?: string;
    wrapperClass?: string;
    onFocus?: React.FocusEventHandler<HTMLDivElement>;
    onBlur?: React.FocusEventHandler<HTMLDivElement>;
    ref?: React.Ref<HTMLDivElement>;
}
export declare function normalizeEditorVariables(input?: EditorVariablesInput): {
    flat: EditorVariableItem[];
    groups: EditorVariableGroup[];
};
export declare function parseEditorTemplate(template: string, style?: EditorVariableStyle, prefix?: string, suffix?: string): string;
export declare function serializeEditorHtml(html: string, style?: EditorVariableStyle, prefix?: string, suffix?: string): string;
export declare function Editor({ label, id: providedId, name, value, defaultValue, onChange, onValueChange, placeholder, preset, height, minHeight, maxHeight, autoresize, menubar, toolbar, toolbarMode, toolbarSticky, statusbar, readonly, readOnly, disabled, required, variables, variableStyle, variablePrefix, variableSuffix, variableButtonLabel, uploadUrl, uploadParam, headers, params, credentials, onImageUpload, description, info, error, errorName, wrapperClass, className, style, onFocus, onBlur, ref, ...rest }: EditorProps): React.JSX.Element;
export declare namespace Editor {
    var displayName: string;
}
