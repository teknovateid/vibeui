'use client';
import * as React$1 from "react";
//#region src/hooks/useResizableSize.ts
function getClientCoord(event, horizontal) {
	if ("touches" in event && event.touches.length > 0) return horizontal ? event.touches[0].clientX : event.touches[0].clientY;
	if ("changedTouches" in event && event.changedTouches.length > 0) return horizontal ? event.changedTouches[0].clientX : event.changedTouches[0].clientY;
	const mouseEvent = event;
	return horizontal ? mouseEvent.clientX : mouseEvent.clientY;
}
/** Shared drag & keyboard resize controller matching Blade `vibeSheet` resize semantics. */
function useResizableSize({ enabled, edge, size, onSizeChange, minSize, maxSize, behavior = "collapsible", minifiedSize = 80, isMinified = false, isCollapsed = false, onMinifiedChange, onCollapsedChange, desktopOnly = false }) {
	const [isResizing, setIsResizing] = React$1.useState(false);
	const [isSnapping, setIsSnapping] = React$1.useState(false);
	const cleanupRef = React$1.useRef(null);
	const snapTimerRef = React$1.useRef(null);
	const minifiedRef = React$1.useRef(isMinified);
	minifiedRef.current = isMinified;
	const isHorizontal = edge === "left" || edge === "right";
	const clearSnapTimer = React$1.useCallback(() => {
		if (snapTimerRef.current !== null) {
			window.clearTimeout(snapTimerRef.current);
			snapTimerRef.current = null;
		}
	}, []);
	const triggerSnapTransition = React$1.useCallback(() => {
		clearSnapTimer();
		setIsSnapping(true);
		if (typeof window !== "undefined") snapTimerRef.current = window.setTimeout(() => {
			snapTimerRef.current = null;
			setIsSnapping(false);
		}, 220);
	}, [clearSnapTimer]);
	React$1.useEffect(() => {
		return () => {
			cleanupRef.current?.();
			clearSnapTimer();
		};
	}, [clearSnapTimer]);
	const computeBounds = React$1.useCallback(() => {
		const viewportMax = typeof window === "undefined" ? maxSize : (isHorizontal ? window.innerWidth : window.innerHeight) - 16;
		const dynamicMax = Math.max(0, Math.min(maxSize, viewportMax));
		return {
			dynamicMax,
			effectiveMin: Math.min(minSize, dynamicMax)
		};
	}, [
		isHorizontal,
		maxSize,
		minSize
	]);
	const applySizeWithBehavior = React$1.useCallback((candidate, fromDrag = true) => {
		const { dynamicMax, effectiveMin } = computeBounds();
		let nextSize = Math.min(candidate, dynamicMax);
		if (behavior === "minify") {
			const midpoint = Math.round((effectiveMin + minifiedSize) / 2);
			const collapseThreshold = effectiveMin > minifiedSize + 20 ? Math.min(effectiveMin - 16, Math.max(minifiedSize + 20, midpoint)) : minifiedSize + 20;
			const expandThreshold = Math.min(effectiveMin, collapseThreshold + 12);
			if (!fromDrag) {
				if (!minifiedRef.current && candidate < effectiveMin) {
					minifiedRef.current = true;
					onMinifiedChange?.(true);
					triggerSnapTransition();
					return;
				}
				if (minifiedRef.current && candidate > minifiedSize) {
					minifiedRef.current = false;
					onMinifiedChange?.(false);
					onSizeChange(Math.max(effectiveMin, Math.min(candidate, dynamicMax)));
					triggerSnapTransition();
					return;
				}
			}
			if (!minifiedRef.current) {
				if (nextSize <= collapseThreshold) {
					minifiedRef.current = true;
					onMinifiedChange?.(true);
					triggerSnapTransition();
					return;
				}
				nextSize = effectiveMin > 0 ? Math.max(effectiveMin, nextSize) : Math.max(0, nextSize);
				if (nextSize > effectiveMin + 8) {
					clearSnapTimer();
					setIsSnapping(false);
				}
				onSizeChange(nextSize);
				return;
			}
			if (nextSize >= expandThreshold) {
				minifiedRef.current = false;
				onMinifiedChange?.(false);
				onSizeChange(effectiveMin > 0 ? Math.max(effectiveMin, nextSize) : Math.max(0, nextSize));
				triggerSnapTransition();
				return;
			}
			return;
		}
		if (behavior === "static") nextSize = Math.max(effectiveMin, nextSize);
		else if (fromDrag && nextSize <= 0) nextSize = 0;
		else nextSize = Math.max(effectiveMin, nextSize);
		if (nextSize > 0 && isCollapsed) onCollapsedChange?.(false);
		onSizeChange(nextSize);
	}, [
		behavior,
		clearSnapTimer,
		computeBounds,
		isCollapsed,
		minifiedSize,
		onCollapsedChange,
		onMinifiedChange,
		onSizeChange,
		triggerSnapTransition
	]);
	const startResize = React$1.useCallback((event) => {
		if (!enabled) return;
		if ("button" in event && event.button !== 0) return;
		if (desktopOnly && typeof window !== "undefined" && window.innerWidth < 768) return;
		event.preventDefault();
		cleanupRef.current?.();
		const startCoord = getClientCoord(event, isHorizontal);
		const initialSize = isMinified ? minifiedSize : isCollapsed ? 0 : size;
		const prevCursor = document.body.style.cursor;
		const prevSelect = document.body.style.userSelect;
		document.body.style.cursor = isHorizontal ? "col-resize" : "row-resize";
		document.body.style.userSelect = "none";
		setIsResizing(true);
		const handleMove = (moveEvent) => {
			const currentCoord = getClientCoord(moveEvent, isHorizontal);
			const delta = edge === "right" || edge === "bottom" ? startCoord - currentCoord : currentCoord - startCoord;
			applySizeWithBehavior(initialSize + delta, true);
		};
		const finish = () => {
			setIsResizing(false);
			document.body.style.cursor = prevCursor;
			document.body.style.userSelect = prevSelect;
			window.removeEventListener("mousemove", handleMove);
			window.removeEventListener("mouseup", finish);
			window.removeEventListener("touchmove", handleMove);
			window.removeEventListener("touchend", finish);
			window.removeEventListener("touchcancel", finish);
			cleanupRef.current = null;
		};
		cleanupRef.current = finish;
		window.addEventListener("mousemove", handleMove);
		window.addEventListener("mouseup", finish);
		window.addEventListener("touchmove", handleMove);
		window.addEventListener("touchend", finish);
		window.addEventListener("touchcancel", finish);
	}, [
		applySizeWithBehavior,
		desktopOnly,
		edge,
		enabled,
		isCollapsed,
		isHorizontal,
		isMinified,
		minifiedSize,
		size
	]);
	const stepResize = React$1.useCallback((event) => {
		if (!enabled) return;
		const step = event.shiftKey ? 48 : 16;
		const incKey = isHorizontal ? edge === "right" ? "ArrowLeft" : "ArrowRight" : edge === "bottom" ? "ArrowUp" : "ArrowDown";
		const decKey = isHorizontal ? edge === "right" ? "ArrowRight" : "ArrowLeft" : edge === "bottom" ? "ArrowDown" : "ArrowUp";
		if (event.key !== incKey && event.key !== decKey) return;
		event.preventDefault();
		applySizeWithBehavior((isMinified ? minifiedSize : isCollapsed ? 0 : size) + (event.key === incKey ? step : -step), false);
	}, [
		applySizeWithBehavior,
		edge,
		enabled,
		isCollapsed,
		isHorizontal,
		isMinified,
		minifiedSize,
		size
	]);
	const { dynamicMax, effectiveMin } = computeBounds();
	return {
		isResizing,
		isSnapping,
		startResize,
		stepResize,
		minBound: effectiveMin,
		maxBound: dynamicMax
	};
}
//#endregion
export { useResizableSize };
