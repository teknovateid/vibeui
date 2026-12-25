import * as React from 'react';
import { type MotionControlGroup, type MotionOptions, type MotionPresetName } from './motion-engine.js';
export { MOTION_EASE, MOTION_SPRING, VibeMotion, animatePage, animateTableBody, countMotionTo, destroyVibeMotion, getMotionPresets, initVibeMotion, isReducedMotion, onRevealMotion, playMotion, presetMotion, registerMotion, resetMotionElement, safeAnimate, scrollMotion, sequenceMotion, staggerMotion, unregisterMotion, type MotionControl, type MotionControlGroup, type MotionCountOptions, type MotionEaseName, type MotionOptions, type MotionPresetDefinition, type MotionPresetFactory, type MotionPresetName, type MotionRevealOptions, type MotionScrollOptions, type MotionSequenceStep, type MotionStaggerOptions, type MotionTarget, type VibeMotionApi, } from './motion-engine.js';
export declare function usePageMotion(containerRef: React.RefObject<HTMLElement | null>, deps?: React.DependencyList): void;
export declare function hasWaapiSupport(): boolean;
export declare function canAnimateElement(animation?: unknown): boolean;
export declare function playManagedMotion(el: Element | null | undefined, keyframes: Record<string, unknown>, options?: MotionOptions & {
    onSettled?: () => void;
    keepManagedClass?: boolean;
}): MotionControlGroup | null;
export declare function presetManagedMotion(name: MotionPresetName | (string & {}), el: Element | null | undefined, options?: MotionOptions & {
    onSettled?: () => void;
    keepManagedClass?: boolean;
}): MotionControlGroup | null;
