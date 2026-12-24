import * as React$1 from "react";
//#region src/lib/sidebar-context.ts
var SidebarMinifiedContext = React$1.createContext(false);
function useSidebarMinified() {
	return React$1.useContext(SidebarMinifiedContext);
}
//#endregion
export { SidebarMinifiedContext, useSidebarMinified };
