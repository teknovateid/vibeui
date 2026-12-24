import * as React from 'react';
export interface ShortcutItem {
    id: string;
    label: string;
    description?: string;
    combo: string;
    altCombo?: string | string[];
    group?: string;
    available?: boolean;
    onRun?: () => void;
}
export interface ShortcutModalProps {
    id?: string;
    open?: boolean;
    onOpenChange?: (open: boolean) => void;
    shortcuts: ShortcutItem[];
    toggleCombo?: string;
    altToggleCombo?: string | string[] | false;
    title?: string;
    description?: string;
    className?: string;
    onChangeCombo?: (id: string, nextCombo: string) => void;
    onResetDefaults?: () => void;
}
export declare const ShortcutModal: React.ForwardRefExoticComponent<ShortcutModalProps & React.RefAttributes<HTMLDialogElement>>;
