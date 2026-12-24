import * as React$1 from "react";
//#region src/lib/alert-context.ts
var AlertContext = React$1.createContext(null);
function useVibeAlert() {
	const ctx = React$1.useContext(AlertContext);
	if (!ctx) throw new Error("useVibeAlert must be used inside <AlertProvider>.");
	return ctx;
}
function useOptionalVibeAlert() {
	return React$1.useContext(AlertContext);
}
//#endregion
export { AlertContext, useOptionalVibeAlert, useVibeAlert };
