export interface VibeShortcutBinding {
    id: string;
    keys: string | string[];
    altKeys?: Array<string | string[]>;
    title?: string;
    description?: string;
    category?: string;
    triggerInInputs?: boolean | ((event: KeyboardEvent, comboIndex: number) => boolean);
    allowRepeat?: boolean;
    preventDefault?: boolean;
    available?: () => boolean;
    allowInModal?: boolean;
    action: (event: KeyboardEvent) => void;
}
export declare function isApplePlatform(): boolean;
export declare function parseShortcutCombo(combo: string | string[]): string[];
export declare function formatShortcutKeys(combo: string | string[]): string[];
export declare function matchesShortcutCombo(event: KeyboardEvent, combo: string[]): boolean;
/**
 * Declarative, SSR-safe React hook for registering keyboard shortcuts that automatically
 * clean up on component unmount and guard against IME composition.
 */
export declare function useVibeShortcut(bindings: VibeShortcutBinding[], enabled?: boolean): void;
