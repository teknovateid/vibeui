import * as React from 'react';

export const SidebarMinifiedContext = React.createContext<boolean>(false);

export function useSidebarMinified(): boolean {
    return React.useContext(SidebarMinifiedContext);
}
