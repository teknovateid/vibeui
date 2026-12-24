'use client';
import * as React$1 from "react";
//#region src/components/ChatBlockingContext.ts
var ChatBlockingContext = React$1.createContext(null);
function useOptionalChatBlockingContext() {
	return React$1.useContext(ChatBlockingContext);
}
//#endregion
export { ChatBlockingContext, useOptionalChatBlockingContext };
