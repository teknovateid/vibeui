import { clsx } from "clsx";
import { twMerge } from "tailwind-merge";
//#region src/lib/cn.ts
/**
* Merge Tailwind CSS class names cleanly, matching Vibe UI's `twMerge` convention.
*/
function cn(...inputs) {
	return twMerge(clsx(inputs));
}
//#endregion
export { cn };
