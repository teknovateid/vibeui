'use client';
import { useCallback, useEffect, useState } from "react";
//#region src/hooks/useVibeTheme.ts
var THEME_STORAGE_KEY = "vibe-theme";
var SCHEME_STORAGE_KEY = "color-scheme";
function resolveSystemDark() {
	if (typeof window === "undefined" || typeof window.matchMedia !== "function") return false;
	return window.matchMedia("(prefers-color-scheme: dark)").matches;
}
function isColorMode(value) {
	return value === "light" || value === "dark" || value === "system";
}
function readStoredMode() {
	if (typeof window === "undefined") return "system";
	try {
		const storedTheme = window.localStorage.getItem(THEME_STORAGE_KEY);
		if (storedTheme) {
			if (storedTheme.startsWith("{")) {
				const parsed = JSON.parse(storedTheme);
				if (isColorMode(parsed?.mode)) return parsed.mode;
			} else if (isColorMode(storedTheme)) return storedTheme;
		}
		const storedScheme = window.localStorage.getItem(SCHEME_STORAGE_KEY);
		if (storedScheme === "light" || storedScheme === "dark") return storedScheme;
		if (storedScheme === "light dark") return "system";
	} catch {}
	if (typeof document !== "undefined") {
		if (document.documentElement.classList.contains("dark")) return "dark";
		if (document.documentElement.classList.contains("light")) return "light";
	}
	return "system";
}
function persistColorMode(mode) {
	try {
		const existing = window.localStorage.getItem(THEME_STORAGE_KEY);
		if (existing && existing.startsWith("{")) {
			const parsed = JSON.parse(existing);
			if (parsed && typeof parsed === "object") window.localStorage.setItem(THEME_STORAGE_KEY, JSON.stringify({
				...parsed,
				mode
			}));
		} else window.localStorage.setItem(THEME_STORAGE_KEY, mode);
		if (mode === "system") window.localStorage.removeItem(SCHEME_STORAGE_KEY);
		else window.localStorage.setItem(SCHEME_STORAGE_KEY, mode);
	} catch {}
}
/**
* Apply color scheme to `<html class="dark|light">` and `<meta name="color-scheme">`
* so Tailwind `@custom-variant dark` and native UI controls stay synced across Blade and React.
*/
function applyVibeColorMode(mode) {
	if (typeof document === "undefined") return false;
	const isDark = mode === "dark" || mode === "system" && resolveSystemDark();
	document.documentElement.classList.toggle("dark", isDark);
	document.documentElement.classList.toggle("light", !isDark);
	const schemeContent = mode === "system" ? "light dark" : mode;
	document.querySelectorAll("meta[name=\"color-scheme\"]").forEach((meta) => {
		meta.content = schemeContent;
	});
	persistColorMode(mode);
	window.dispatchEvent(new CustomEvent("vibe-theme-changed", { detail: {
		mode,
		isDark
	} }));
	return isDark;
}
function useVibeTheme(defaultMode = "system") {
	const [mode, setModeState] = useState(defaultMode);
	const [isDark, setIsDark] = useState(false);
	useEffect(() => {
		const initialMode = readStoredMode();
		setModeState(initialMode);
		setIsDark(applyVibeColorMode(initialMode));
		const media = window.matchMedia?.("(prefers-color-scheme: dark)");
		const onMediaChange = () => {
			if (readStoredMode() === "system") setIsDark(applyVibeColorMode("system"));
		};
		const onExternalChange = (event) => {
			const detail = event.detail;
			if (detail?.mode && isColorMode(detail.mode)) setModeState(detail.mode);
			if (typeof detail?.isDark === "boolean") setIsDark(detail.isDark);
			else setIsDark(document.documentElement.classList.contains("dark"));
		};
		const onStorage = (event) => {
			if (event.key === THEME_STORAGE_KEY || event.key === SCHEME_STORAGE_KEY) {
				const nextMode = readStoredMode();
				setModeState(nextMode);
				setIsDark(applyVibeColorMode(nextMode));
			}
		};
		media?.addEventListener?.("change", onMediaChange);
		window.addEventListener("vibe-theme-changed", onExternalChange);
		window.addEventListener("storage", onStorage);
		return () => {
			media?.removeEventListener?.("change", onMediaChange);
			window.removeEventListener("vibe-theme-changed", onExternalChange);
			window.removeEventListener("storage", onStorage);
		};
	}, []);
	const setMode = useCallback((nextMode) => {
		setModeState(nextMode);
		setIsDark(applyVibeColorMode(nextMode));
	}, []);
	return {
		mode,
		isDark,
		setMode,
		toggle: useCallback(() => {
			setMode(isDark ? "light" : "dark");
		}, [isDark, setMode])
	};
}
//#endregion
export { applyVibeColorMode, useVibeTheme };
