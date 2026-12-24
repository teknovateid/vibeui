'use client';
import { useEffect, useRef } from "react";
//#region src/hooks/useVibeShortcut.ts
var SHIFTED_SYMBOLS = /* @__PURE__ */ new Set([
	"/",
	"?",
	"+",
	"{",
	"}",
	"|",
	":",
	"\"",
	"<",
	">",
	"!",
	"@",
	"#",
	"$",
	"%",
	"^",
	"&",
	"*",
	"(",
	")",
	"~",
	"_"
]);
var CODE_KEY_MAP = {
	Slash: "/",
	BracketLeft: "[",
	BracketRight: "]",
	Space: "space"
};
var TOKEN_ALIASES = {
	ctrl: "control",
	cmd: "meta",
	command: "meta",
	esc: "escape",
	del: "delete",
	plus: "+"
};
var KEY_LABELS = {
	control: "Ctrl",
	ctrl: "Ctrl",
	meta: "⌘",
	cmd: "⌘",
	shift: "Shift",
	plus: "+",
	space: "Space",
	arrowleft: "←",
	arrowright: "→",
	arrowup: "↑",
	arrowdown: "↓",
	escape: "Esc",
	esc: "Esc",
	delete: "Delete",
	del: "Delete",
	backspace: "Backspace",
	enter: "Enter"
};
function isApplePlatform() {
	if (typeof navigator === "undefined") return false;
	const uaData = navigator.userAgentData;
	return /mac|iphone|ipad|ipod/i.test(uaData?.platform || navigator.platform || "");
}
function parseShortcutCombo(combo) {
	if (Array.isArray(combo)) return combo;
	const trimmed = String(combo || "").trim();
	if (trimmed === "+") return ["+"];
	return trimmed.split("+").map((part) => part.trim()).filter(Boolean);
}
function formatShortcutKeys(combo) {
	const apple = isApplePlatform();
	return parseShortcutCombo(combo).map((token) => {
		const lower = token.toLowerCase();
		if (lower === "mod") return apple ? "⌘" : "Ctrl";
		if (lower === "alt") return apple ? "⌥" : "Alt";
		return KEY_LABELS[lower] ?? token.toUpperCase();
	});
}
function normalizeEventCode(event) {
	const code = event.code || "";
	if (/^Key[A-Z]$/.test(code)) return code.slice(3).toLowerCase();
	if (/^Digit[0-9]$/.test(code)) return code.slice(5);
	return CODE_KEY_MAP[code] || "";
}
function normalizeToken(token) {
	const lower = token.toLowerCase();
	if (lower === "mod") return isApplePlatform() ? "meta" : "control";
	return TOKEN_ALIASES[lower] ?? lower;
}
function matchesShortcutCombo(event, combo) {
	if (combo.length === 0) return false;
	let ctrl = false;
	let meta = false;
	let alt = false;
	let shift = false;
	let target = null;
	for (const raw of combo) {
		const k = normalizeToken(raw);
		if (k === "control") ctrl = true;
		else if (k === "meta") meta = true;
		else if (k === "alt") alt = true;
		else if (k === "shift") shift = true;
		else target = k;
	}
	if (!target || event.ctrlKey !== ctrl || event.metaKey !== meta || event.altKey !== alt) return false;
	if (shift ? !event.shiftKey : event.shiftKey && !SHIFTED_SYMBOLS.has(target)) return false;
	if ((event.key === " " ? "space" : String(event.key || "").toLowerCase()) === target) return true;
	return (alt || ctrl || meta) && normalizeEventCode(event) === target;
}
function isEditableElement(el) {
	if (!el) return false;
	return Boolean(el.isContentEditable || [
		"INPUT",
		"TEXTAREA",
		"SELECT"
	].includes(el.tagName) || el.closest("[contenteditable=\"true\"], [role=\"textbox\"], [role=\"searchbox\"]"));
}
/**
* Declarative, SSR-safe React hook for registering keyboard shortcuts that automatically
* clean up on component unmount and guard against IME composition.
*/
function useVibeShortcut(bindings, enabled = true) {
	const latestBindings = useRef(bindings);
	latestBindings.current = bindings;
	useEffect(() => {
		if (!enabled || typeof document === "undefined") return;
		const handleKeydown = (event) => {
			if (event.isComposing || event.keyCode === 229 || event.defaultPrevented) return;
			const inInput = isEditableElement(document.activeElement);
			const hasBlockingModal = Boolean(document.querySelector("dialog[open], [role=\"alertdialog\"], .vibe-sheet.is-expanded.vibe-sheet-fixed, .vibe-sheet.is-expanded.vibe-sheet-absolute, [role=\"menu\"], [role=\"listbox\"], [role=\"combobox\"][aria-expanded=\"true\"]"));
			for (const binding of latestBindings.current) {
				const matchIndex = [parseShortcutCombo(binding.keys), ...(binding.altKeys ?? []).map(parseShortcutCombo)].findIndex((combo) => matchesShortcutCombo(event, combo));
				if (matchIndex === -1) continue;
				const allowInput = typeof binding.triggerInInputs === "function" ? binding.triggerInInputs(event, matchIndex) : Boolean(binding.triggerInInputs);
				if (hasBlockingModal && !binding.allowInModal && !allowInput || inInput && !allowInput || event.repeat && !binding.allowRepeat) continue;
				if (binding.available && !binding.available()) continue;
				if (binding.preventDefault !== false) event.preventDefault();
				binding.action(event);
				return;
			}
		};
		document.addEventListener("keydown", handleKeydown);
		return () => {
			document.removeEventListener("keydown", handleKeydown);
		};
	}, [enabled]);
}
//#endregion
export { formatShortcutKeys, isApplePlatform, matchesShortcutCombo, parseShortcutCombo, useVibeShortcut };
