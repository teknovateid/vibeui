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

export const ChatBlockingContext = React.createContext<ChatBlockingContextValue | null>(null);

export function useOptionalChatBlockingContext(): ChatBlockingContextValue | null {
    return React.useContext(ChatBlockingContext);
}
