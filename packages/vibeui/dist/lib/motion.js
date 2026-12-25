import { getVibeConfig } from "../config.js";
import { MOTION_EASE, MOTION_SPRING, VibeMotion, animatePage, animateTableBody, countMotionTo, destroyVibeMotion, getMotionPresets, initVibeMotion, isReducedMotion, onRevealMotion, playMotion, presetMotion, registerMotion, safeAnimate, scrollMotion, sequenceMotion, staggerMotion, unregisterMotion } from "./motion-engine.js";
import * as React$1 from "react";
//#region src/lib/motion.ts
function usePageMotion(containerRef, deps = []) {
	React$1.useEffect(() => {
		const el = containerRef.current;
		if (!el || !canAnimateElement() || !hasWaapiSupport()) return;
		return animatePage(el);
	}, deps);
}
function hasWaapiSupport() {
	return typeof Element !== "undefined" && typeof Element.prototype.animate === "function";
}
function canAnimateElement(animation) {
	if (typeof window === "undefined") return false;
	if (!getVibeConfig().motion.enabled) return false;
	if (animation === false || animation === "false" || animation === "none") return false;
	return !VibeMotion.isReducedMotion();
}
function playManagedMotion(el, keyframes, options = {}) {
	if (!el || !hasWaapiSupport()) return null;
	const { onSettled, keepManagedClass = false, ...motionOpts } = options;
	el.classList.add("vibe-motion-managed");
	const ctrl = VibeMotion.play(el, keyframes, motionOpts);
	Promise.resolve(ctrl?.finished).catch(() => {}).finally(() => {
		if (!keepManagedClass && el.isConnected) el.classList.remove("vibe-motion-managed");
		onSettled?.();
	});
	return ctrl;
}
function presetManagedMotion(name, el, options = {}) {
	if (!el || !hasWaapiSupport()) return null;
	const { onSettled, keepManagedClass = false, ...motionOpts } = options;
	el.classList.add("vibe-motion-managed");
	const ctrl = VibeMotion.preset(name, el, motionOpts);
	Promise.resolve(ctrl?.finished).catch(() => {}).finally(() => {
		if (!keepManagedClass && el.isConnected) el.classList.remove("vibe-motion-managed");
		onSettled?.();
	});
	return ctrl;
}
//#endregion
export { MOTION_EASE, MOTION_SPRING, VibeMotion, animatePage, animateTableBody, canAnimateElement, countMotionTo, destroyVibeMotion, getMotionPresets, hasWaapiSupport, initVibeMotion, isReducedMotion, onRevealMotion, playManagedMotion, playMotion, presetManagedMotion, presetMotion, registerMotion, safeAnimate, scrollMotion, sequenceMotion, staggerMotion, unregisterMotion, usePageMotion };
