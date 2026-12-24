import * as React from 'react';
import { type MotionOptions, type MotionPresetName } from '../lib/motion';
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
export declare function useVibeMotion<T extends Element = HTMLElement>(ref: React.RefObject<T | null>, options?: UseVibeMotionOptions, deps?: React.DependencyList): void;
