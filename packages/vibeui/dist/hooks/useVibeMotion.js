'use client';
import { VibeMotion } from "../lib/motion-engine.js";
import "../lib/motion.js";
import * as React$1 from "react";
//#region src/hooks/useVibeMotion.ts
/**
* Declarative React 19 hook to attach `VibeMotion` presets, stagger groups,
* numeric count-up, or custom keyframes to a ref with StrictMode/unmount cleanup.
*/
function useVibeMotion(ref, options = {}, deps = []) {
	const { preset = "fade-up", keyframes, trigger = "load", once = true, threshold = .1, stagger = false, staggerSelector, step = .06, from = 0, to, bounce = true, enabled = true, duration, delay, distance, scale, ease, repeat, keepTransform } = options;
	React$1.useEffect(() => {
		const el = ref.current;
		if (!el || !enabled || typeof window === "undefined") return;
		let activeControl = null;
		let stopReveal = null;
		let disposed = false;
		const run = () => {
			if (disposed || !el.isConnected) return;
			activeControl?.stop?.();
			const animOpts = {
				...duration !== void 0 ? { duration } : {},
				...delay !== void 0 ? { delay } : {},
				...distance !== void 0 ? { distance } : {},
				...scale !== void 0 ? { scale } : {},
				...ease !== void 0 ? { ease } : {},
				...repeat !== void 0 ? { repeat } : {},
				...keepTransform !== void 0 ? { keepTransform } : {}
			};
			if (preset === "count") {
				const countOpts = {
					...duration !== void 0 ? { duration } : {},
					...delay !== void 0 ? { delay } : {},
					bounce
				};
				activeControl = VibeMotion.countTo(el, from, to, countOpts);
				return;
			}
			const staggerStep = typeof stagger === "number" ? stagger : step;
			const useStagger = Boolean(stagger);
			if (keyframes && (preset === "custom" || !options.preset)) {
				if (useStagger) {
					const targets = staggerSelector ? el.querySelectorAll(staggerSelector) : el.children;
					activeControl = VibeMotion.stagger(targets, (node, index, baseOpts) => VibeMotion.play(node, keyframes, {
						...baseOpts,
						delay: (baseOpts.delay ?? 0) + index * staggerStep
					}), animOpts);
				} else activeControl = VibeMotion.play(el, keyframes, animOpts);
				return;
			}
			if (useStagger) {
				const targets = staggerSelector ? el.querySelectorAll(staggerSelector) : el.children;
				activeControl = VibeMotion.stagger(targets, preset, {
					...animOpts,
					step: staggerStep
				});
				return;
			}
			activeControl = VibeMotion.preset(preset, el, animOpts);
		};
		if (trigger === "scroll") stopReveal = VibeMotion.onReveal(el, run, {
			once,
			threshold
		});
		else if (trigger === "hover" || trigger === "click") {
			const eventName = trigger === "hover" ? "mouseenter" : "click";
			let fired = false;
			const onEvent = () => {
				if (once && fired) return;
				fired = true;
				run();
			};
			el.addEventListener(eventName, onEvent);
			return () => {
				disposed = true;
				el.removeEventListener(eventName, onEvent);
				activeControl?.stop?.();
			};
		} else run();
		return () => {
			disposed = true;
			stopReveal?.();
			activeControl?.stop?.();
		};
	}, [
		ref,
		preset,
		trigger,
		once,
		threshold,
		stagger,
		staggerSelector,
		step,
		enabled,
		...deps
	]);
}
//#endregion
export { useVibeMotion };
