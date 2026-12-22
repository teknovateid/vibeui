import * as React from 'react';
import {
    VibeMotion,
    type MotionControl,
    type MotionControlGroup,
    type MotionCountOptions,
    type MotionOptions,
    type MotionPresetName,
} from '../lib/motion';

export type VibeMotionTrigger = 'load' | 'scroll' | 'hover' | 'click';

export interface UseVibeMotionOptions extends MotionOptions {
    preset?: MotionPresetName | 'count' | 'custom';
    keyframes?: Record<string, unknown>;
    trigger?: VibeMotionTrigger;
    once?: boolean;
    threshold?: number;
    stagger?: boolean | number;
    staggerSelector?: string;
    step?: number;
    from?: number | string;
    to?: number | string;
    bounce?: boolean;
    enabled?: boolean;
}

/**
 * Declarative React 19 hook to attach `VibeMotion` presets, stagger groups,
 * numeric count-up, or custom keyframes to a ref with StrictMode/unmount cleanup.
 */
export function useVibeMotion<T extends Element = HTMLElement>(
    ref: React.RefObject<T | null>,
    options: UseVibeMotionOptions = {},
    deps: React.DependencyList = [],
): void {
    const {
        preset = 'fade-up',
        keyframes,
        trigger = 'load',
        once = true,
        threshold = 0.1,
        stagger = false,
        staggerSelector,
        step = 0.06,
        from = 0,
        to,
        bounce = true,
        enabled = true,
        duration,
        delay,
        distance,
        scale,
        ease,
        repeat,
        keepTransform,
    } = options;

    React.useEffect(() => {
        const el = ref.current;
        if (!el || !enabled || typeof window === 'undefined') return;

        let activeControl: MotionControl | MotionControlGroup | null = null;
        let stopReveal: (() => void) | null = null;
        let disposed = false;

        const run = () => {
            if (disposed || !el.isConnected) return;
            activeControl?.stop?.();

            const animOpts: MotionOptions = {
                ...(duration !== undefined ? { duration } : {}),
                ...(delay !== undefined ? { delay } : {}),
                ...(distance !== undefined ? { distance } : {}),
                ...(scale !== undefined ? { scale } : {}),
                ...(ease !== undefined ? { ease } : {}),
                ...(repeat !== undefined ? { repeat } : {}),
                ...(keepTransform !== undefined ? { keepTransform } : {}),
            };

            if (preset === 'count') {
                const countOpts: MotionCountOptions = {
                    ...(duration !== undefined ? { duration } : {}),
                    ...(delay !== undefined ? { delay } : {}),
                    bounce,
                };
                activeControl = VibeMotion.countTo(el, from, to, countOpts);
                return;
            }

            const staggerStep = typeof stagger === 'number' ? stagger : step;
            const useStagger = Boolean(stagger);

            if (keyframes && (preset === 'custom' || !options.preset)) {
                if (useStagger) {
                    const targets = staggerSelector ? el.querySelectorAll(staggerSelector) : el.children;
                    activeControl = VibeMotion.stagger(
                        targets,
                        (node, index, baseOpts) => VibeMotion.play(node, keyframes, { ...baseOpts, delay: (baseOpts.delay ?? 0) + index * staggerStep }),
                        animOpts,
                    );
                } else {
                    activeControl = VibeMotion.play(el, keyframes, animOpts);
                }
                return;
            }

            if (useStagger) {
                const targets = staggerSelector ? el.querySelectorAll(staggerSelector) : el.children;
                activeControl = VibeMotion.stagger(targets, preset, { ...animOpts, step: staggerStep });
                return;
            }

            activeControl = VibeMotion.preset(preset, el, animOpts);
        };

        if (trigger === 'scroll') {
            stopReveal = VibeMotion.onReveal(el, run, { once, threshold });
        } else if (trigger === 'hover' || trigger === 'click') {
            const eventName = trigger === 'hover' ? 'mouseenter' : 'click';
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
        } else {
            run();
        }

        return () => {
            disposed = true;
            stopReveal?.();
            activeControl?.stop?.();
        };
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [ref, preset, trigger, once, threshold, stagger, staggerSelector, step, enabled, ...deps]);
}
