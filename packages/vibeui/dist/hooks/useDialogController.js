'use client';
import * as React$1 from "react";
//#region src/hooks/useDialogController.ts
var cachedSupportsTopLayerExit;
function supportsTopLayerExit() {
	if (cachedSupportsTopLayerExit !== void 0) return cachedSupportsTopLayerExit;
	if (typeof window === "undefined" || !window.CSS?.supports?.("overlay", "auto")) return false;
	if (!window.CSS?.supports?.("transition-behavior", "allow-discrete") || !document.body) return false;
	try {
		const probe = document.createElement("div");
		probe.style.cssText = "transition: display 1s allow-discrete !important; display: block;";
		document.body.appendChild(probe);
		window.getComputedStyle(probe).display;
		probe.style.display = "none";
		cachedSupportsTopLayerExit = window.getComputedStyle(probe).display === "block";
		probe.remove();
		return cachedSupportsTopLayerExit;
	} catch {
		return false;
	}
}
function isPointerOutsideDialog(event, dialog) {
	if (event.target !== dialog) return false;
	const rect = dialog.getBoundingClientRect();
	if (rect.width === 0 && rect.height === 0) return true;
	return event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom;
}
function hasOpenAutoPopover(dialog) {
	if (!dialog) return false;
	try {
		return Boolean(dialog.querySelector("[popover]:not([popover=\"manual\"]):popover-open"));
	} catch {
		return false;
	}
}
/**
* Shared controller for native <dialog> Top Layer overlays (Modal & Sheet).
* Uses closedby="any"|"closerequest"|"none" where supported, bounding-rect light-dismiss guard,
* returnValue reset before showModal(), autofocus recovery, and transition exit fallback.
*/
function useDialogController({ open, onOpenChange, onDismiss, dismissible = true, escapeDismissible, autoFocusFirstField = false, shouldUseManagedMotion = false, onEnter, onExit, onPop }) {
	const canEscapeDismiss = escapeDismissible ?? dismissible;
	const dialogRef = React$1.useRef(null);
	const pointerDownOnBackdrop = React$1.useRef(false);
	const pointerDownInsideRef = React$1.useRef(false);
	const insideReleaseCleanupRef = React$1.useRef(null);
	const closeTimerRef = React$1.useRef(null);
	const feedbackTimerRef = React$1.useRef(null);
	const feedbackRafRef = React$1.useRef(null);
	const lastPointerActivityAtRef = React$1.useRef(0);
	const pendingProgrammaticClosesRef = React$1.useRef(0);
	const [popping, setPopping] = React$1.useState(false);
	const [entranceSettled, setEntranceSettled] = React$1.useState(false);
	const requestClose = React$1.useCallback(() => {
		onOpenChange?.(false);
	}, [onOpenChange]);
	const clearFeedbackTimers = React$1.useCallback(() => {
		if (feedbackRafRef.current !== null && typeof cancelAnimationFrame === "function") {
			cancelAnimationFrame(feedbackRafRef.current);
			feedbackRafRef.current = null;
		}
		if (feedbackTimerRef.current !== null) {
			window.clearTimeout(feedbackTimerRef.current);
			feedbackTimerRef.current = null;
		}
	}, []);
	const onEnterRef = React$1.useRef(onEnter);
	onEnterRef.current = onEnter;
	const onExitRef = React$1.useRef(onExit);
	onExitRef.current = onExit;
	const onPopRef = React$1.useRef(onPop);
	onPopRef.current = onPop;
	const onDismissRef = React$1.useRef(onDismiss);
	onDismissRef.current = onDismiss;
	const triggerPop = React$1.useCallback(() => {
		clearFeedbackTimers();
		setEntranceSettled(true);
		setPopping(false);
		const start = () => {
			setPopping(true);
			if (dialogRef.current) onPopRef.current?.(dialogRef.current);
			feedbackTimerRef.current = window.setTimeout(() => {
				feedbackTimerRef.current = null;
				setPopping(false);
			}, 450);
		};
		if (typeof requestAnimationFrame === "function") feedbackRafRef.current = requestAnimationFrame(() => {
			feedbackRafRef.current = null;
			start();
		});
		else start();
	}, [clearFeedbackTimers]);
	React$1.useLayoutEffect(() => {
		const dialog = dialogRef.current;
		if (!dialog) return;
		if (closeTimerRef.current !== null) {
			window.clearTimeout(closeTimerRef.current);
			closeTimerRef.current = null;
		}
		let cancelled = false;
		if (open) {
			dialog.classList.remove("is-closing");
			dialog.style.opacity = "";
			dialog.style.transform = "";
			if (shouldUseManagedMotion) dialog.classList.add("vibe-motion-managed");
			else dialog.classList.remove("vibe-motion-managed");
			if (!dialog.open) {
				setEntranceSettled(false);
				dialog.returnValue = "";
				dialog.showModal();
				const autoTarget = dialog.querySelector("[autofocus], .vibe-alert[tabindex=\"-1\"]");
				if (autoTarget) autoTarget.focus({ preventScroll: true });
				else if (autoFocusFirstField) {
					const active = typeof document !== "undefined" ? document.activeElement : null;
					if (!(active && active !== dialog && active !== document.body && dialog.contains(active))) dialog.querySelector("input:not([type=\"hidden\"]):not([disabled]), textarea:not([disabled]), select:not([disabled])")?.focus({ preventScroll: true });
				}
				onEnterRef.current?.(dialog, () => {
					if (!cancelled) setEntranceSettled(true);
				});
			}
		} else {
			clearFeedbackTimers();
			setPopping(false);
			setEntranceSettled(false);
			if (dialog.open) {
				const finishClose = () => {
					if (cancelled) return;
					if (dialog.open) {
						pendingProgrammaticClosesRef.current += 1;
						dialog.close();
					}
					dialog.classList.remove("is-closing", "vibe-motion-managed");
					dialog.style.opacity = "";
					dialog.style.transform = "";
				};
				if (!(onExitRef.current?.(dialog, finishClose) === true)) {
					const rect = dialog.getBoundingClientRect();
					const cs = typeof window !== "undefined" ? window.getComputedStyle(dialog) : null;
					const hasActiveTransition = rect.width > 0 && Boolean(cs?.transitionDuration && cs.transitionDuration !== "0s");
					if (!supportsTopLayerExit() && hasActiveTransition) {
						dialog.classList.add("is-closing");
						closeTimerRef.current = window.setTimeout(() => {
							closeTimerRef.current = null;
							finishClose();
						}, 550);
					} else finishClose();
				}
			}
		}
		return () => {
			cancelled = true;
		};
	}, [clearFeedbackTimers, open]);
	React$1.useEffect(() => {
		const dialog = dialogRef.current;
		if (!dialog || !open) return;
		const onKeyDown = (event) => {
			if (event.key === "Escape" && dialog.open) {
				if (hasOpenAutoPopover(dialog)) return;
				event.preventDefault();
				event.stopPropagation();
				if (canEscapeDismiss) {
					if (onDismissRef.current?.("escape") === true) return;
					requestClose();
				} else triggerPop();
			}
		};
		dialog.addEventListener("keydown", onKeyDown);
		return () => dialog.removeEventListener("keydown", onKeyDown);
	}, [
		canEscapeDismiss,
		open,
		requestClose,
		triggerPop
	]);
	const clearInsideReleaseListener = React$1.useCallback(() => {
		insideReleaseCleanupRef.current?.();
		insideReleaseCleanupRef.current = null;
	}, []);
	const trackInsidePress = React$1.useCallback(() => {
		if (pointerDownInsideRef.current) return;
		pointerDownInsideRef.current = true;
		clearInsideReleaseListener();
		if (typeof window === "undefined") return;
		const handleRelease = () => {
			pointerDownInsideRef.current = false;
			lastPointerActivityAtRef.current = Date.now();
			clearInsideReleaseListener();
		};
		window.addEventListener("pointerup", handleRelease, {
			capture: true,
			once: true
		});
		window.addEventListener("mouseup", handleRelease, {
			capture: true,
			once: true
		});
		window.addEventListener("pointercancel", handleRelease, {
			capture: true,
			once: true
		});
		window.addEventListener("touchend", handleRelease, {
			capture: true,
			once: true
		});
		insideReleaseCleanupRef.current = () => {
			window.removeEventListener("pointerup", handleRelease, { capture: true });
			window.removeEventListener("mouseup", handleRelease, { capture: true });
			window.removeEventListener("pointercancel", handleRelease, { capture: true });
			window.removeEventListener("touchend", handleRelease, { capture: true });
		};
	}, [clearInsideReleaseListener]);
	React$1.useEffect(() => {
		return () => {
			if (closeTimerRef.current !== null) window.clearTimeout(closeTimerRef.current);
			clearInsideReleaseListener();
			clearFeedbackTimers();
		};
	}, [clearFeedbackTimers, clearInsideReleaseListener]);
	const handleCancel = React$1.useCallback((event) => {
		const dialog = dialogRef.current;
		if (hasOpenAutoPopover(dialog)) {
			event.preventDefault();
			return;
		}
		event.preventDefault();
		event.stopPropagation();
		if (canEscapeDismiss) {
			if (onDismissRef.current?.("escape") === true) return;
			requestClose();
		} else triggerPop();
	}, [
		canEscapeDismiss,
		requestClose,
		triggerPop
	]);
	const handleClose = React$1.useCallback(() => {
		const dialog = dialogRef.current;
		if (dialog && "returnValue" in dialog) dialog.returnValue = "";
		if (pendingProgrammaticClosesRef.current > 0) {
			pendingProgrammaticClosesRef.current -= 1;
			return;
		}
		if (open && (!dialog || !dialog.open)) requestClose();
	}, [open, requestClose]);
	const handlePressStart = React$1.useCallback((event) => {
		lastPointerActivityAtRef.current = Date.now();
		const dialog = dialogRef.current;
		if (!dialog || !dialog.open || dialog.classList.contains("is-closing")) {
			pointerDownOnBackdrop.current = false;
			pointerDownInsideRef.current = false;
			clearInsideReleaseListener();
			return;
		}
		const outside = isPointerOutsideDialog(event, dialog);
		pointerDownOnBackdrop.current = outside;
		if (outside) {
			pointerDownInsideRef.current = false;
			clearInsideReleaseListener();
		} else trackInsidePress();
	}, [clearInsideReleaseListener, trackInsidePress]);
	return {
		dialogRef,
		popping,
		shaking: popping,
		entranceSettled,
		requestClose,
		dialogEventProps: {
			onCancel: handleCancel,
			onClose: handleClose,
			onPointerDown: handlePressStart,
			onMouseDown: handlePressStart,
			onPointerUp: React$1.useCallback((event) => {
				lastPointerActivityAtRef.current = Date.now();
				const dialog = dialogRef.current;
				const startedAndEndedOnBackdrop = pointerDownOnBackdrop.current && Boolean(dialog && dialog.open && !dialog.classList.contains("is-closing") && isPointerOutsideDialog(event, dialog));
				pointerDownOnBackdrop.current = false;
				pointerDownInsideRef.current = false;
				clearInsideReleaseListener();
				if (!startedAndEndedOnBackdrop) return;
				if (dismissible) {
					if (onDismissRef.current?.("backdrop", {
						clientX: event.clientX,
						clientY: event.clientY
					}) === true) return;
					requestClose();
				} else triggerPop();
			}, [
				clearInsideReleaseListener,
				dismissible,
				requestClose,
				triggerPop
			]),
			onClick: React$1.useCallback((event) => {
				if (pointerDownInsideRef.current || Date.now() - lastPointerActivityAtRef.current <= 150) return;
				const dialog = dialogRef.current;
				if (!dialog || !dialog.open || dialog.classList.contains("is-closing")) return;
				if (!isPointerOutsideDialog(event, dialog)) return;
				if (dismissible) {
					if (onDismissRef.current?.("backdrop", {
						clientX: event.clientX,
						clientY: event.clientY
					}) === true) return;
					requestClose();
				} else triggerPop();
			}, [
				dismissible,
				requestClose,
				triggerPop
			]),
			onAnimationEnd: React$1.useCallback((event) => {
				const dialog = dialogRef.current;
				if (!dialog || event.target !== dialog) return;
				if ((event.animationName === "vibe-dismiss-pop" || event.animationName === "vibe-sheet-dismiss-pop") && popping) return;
				setEntranceSettled(true);
			}, [popping])
		}
	};
}
//#endregion
export { supportsTopLayerExit, useDialogController };
