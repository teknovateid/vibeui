import * as React from 'react';
export interface ChatBlockingContextValue {
    isLocked: boolean;
    lockMessage: string;
    locale?: string;
    registerBlocking: (id: string, message: string, element: HTMLElement | null) => void;
    unregisterBlocking: (id: string) => void;
    jumpToBlocking: () => void;
    notifyConfirmResize: () => void;
}
export declare const ChatBlockingContext: React.Context<ChatBlockingContextValue | null>;
export declare function useOptionalChatBlockingContext(): ChatBlockingContextValue | null;
