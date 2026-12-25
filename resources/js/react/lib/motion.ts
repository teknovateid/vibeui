import * as React from 'react';
import { getVibeConfig } from '../config';
import {
    VibeMotion,
    animatePage as vibeAnimatePage,
    type MotionControlGroup,
    type MotionOptions,
    type MotionPresetName,
} from '../../vibe/motion.js';

export {
    MOTION_EASE,
    MOTION_SPRING,
    VibeMotion,
    animatePage,
    animateTableBody,
    countMotionTo,
    destroyVibeMotion,
    getMotionPresets,
    initVibeMotion,
    isReducedMotion,
    onRevealMotion,
    playMotion,
    presetMotion,
    registerMotion,
    resetMotionElement,
    safeAnimate,
    scrollMotion,
    sequenceMotion,
    staggerMotion,
    unregisterMotion,
    type MotionControl,
    type MotionControlGroup,
    type MotionCountOptions,
    type MotionEaseName,
    type MotionOptions,
    type MotionPresetDefinition,
    type MotionPresetFactory,
    type MotionPresetName,
    type MotionRevealOptions,
    type MotionScrollOptions,
    type MotionSequenceStep,
    type MotionStaggerOptions,
    type MotionTarget,
    type VibeMotionApi,
} from '../../vibe/motion.js';

export function usePageMotion(containerRef: React.RefObject<HTMLElement | null>, deps: React.DependencyList = []): void {
    React.useEffect(() => {
        const el = containerRef.current;
        if (!el || !canAnimateElement() || !hasWaapiSupport()) return;
        return vibeAnimatePage(el);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, deps);
}

export function hasWaapiSupport(): boolean {
    return typeof Element !== 'undefined' && typeof Element.prototype.animate === 'function';
}

export function canAnimateElement(animation?: unknown): boolean {
    if (typeof window === 'undefined') return false;
    if (!getVibeConfig().motion.enabled) return false;
    if (animation === false || animation === 'false' || animation === 'none') return false;
    return !VibeMotion.isReducedMotion();
}

export function playManagedMotion(
    el: Element | null | undefined,
    keyframes: Record<string, unknown>,
    options: MotionOptions & { onSettled?: () => void; keepManagedClass?: boolean } = {},
): MotionControlGroup | null {
    if (!el || !hasWaapiSupport()) {
        return null;
    }
    const { onSettled, keepManagedClass = false, ...motionOpts } = options;
    el.classList.add('vibe-motion-managed');
    const ctrl = VibeMotion.play(el, keyframes, motionOpts);
    Promise.resolve(ctrl?.finished)
        .catch(() => {})
        .finally(() => {
            if (!keepManagedClass && el.isConnected) {
                el.classList.remove('vibe-motion-managed');
            }
            onSettled?.();
        });
    return ctrl;
}

export function presetManagedMotion(
    name: MotionPresetName | (string & {}),
    el: Element | null | undefined,
    options: MotionOptions & { onSettled?: () => void; keepManagedClass?: boolean } = {},
): MotionControlGroup | null {
    if (!el || !hasWaapiSupport()) {
        return null;
    }
    const { onSettled, keepManagedClass = false, ...motionOpts } = options;
    el.classList.add('vibe-motion-managed');
    const ctrl = VibeMotion.preset(name, el, motionOpts);
    Promise.resolve(ctrl?.finished)
        .catch(() => {})
        .finally(() => {
            if (!keepManagedClass && el.isConnected) {
                el.classList.remove('vibe-motion-managed');
            }
            onSettled?.();
        });
    return ctrl;
}
