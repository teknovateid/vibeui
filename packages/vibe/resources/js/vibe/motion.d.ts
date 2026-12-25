export type MotionPresetName =
    | 'fade-in'
    | 'fade-up'
    | 'fade-down'
    | 'slide-left'
    | 'slide-right'
    | 'zoom-in'
    | 'zoom-out'
    | 'blur-in'
    | 'flip-up'
    | 'pop'
    | 'fadeIn'
    | 'fadeUp'
    | 'fadeDown'
    | 'slideLeft'
    | 'slideRight'
    | 'zoomIn'
    | 'zoomOut'
    | 'blurIn'
    | 'flipUp'
    | 'popIn'
    | 'bounce'
    | 'pulse'
    | 'shake'
    | 'wiggle'
    | 'wobble'
    | 'float'
    | (string & {});

export type MotionEaseName = 'outExpo' | 'outQuart' | 'exit' | 'snappy' | 'popover' | 'bouncy' | 'soft' | 'sheet';

export type MotionTarget = string | Element | Iterable<Element> | null | undefined;

export interface MotionControl {
    finished: Promise<unknown>;
    stop: () => void;
    pause?: () => void;
    play?: () => void;
}

export interface MotionControlGroup extends Array<MotionControl | null> {
    finished: Promise<unknown[]>;
    stop: () => void;
    pause: () => void;
    play: () => void;
}

export interface MotionOptions {
    duration?: number;
    delay?: number;
    distance?: number;
    scale?: number;
    ease?: MotionEaseName | number[] | string;
    repeat?: number | 'infinite';
    keepTransform?: boolean;
    times?: number[];
    type?: unknown;
    stiffness?: number;
    damping?: number;
    mass?: number;
    [key: string]: unknown;
}

export interface MotionStaggerOptions extends MotionOptions {
    step?: number;
    stagger?: number;
}

export interface MotionCountOptions {
    duration?: number;
    delay?: number;
    bounce?: boolean;
    tickInterval?: number;
    format?: (value: number) => string;
}

export interface MotionRevealOptions {
    once?: boolean;
    threshold?: number;
    rootMargin?: string;
}

export interface MotionScrollOptions {
    axis?: 'x' | 'y';
    container?: Element | string | 'auto';
    target?: Element | string;
    source?: Element;
    offset?: string[];
    animate?: MotionOptions;
}

export interface MotionPresetDefinition {
    keyframes: Record<string, unknown>;
    options?: MotionOptions;
}

export type MotionPresetFactory =
    | MotionPresetDefinition
    | Record<string, unknown>
    | ((opts?: { distance?: number; scale?: number; [key: string]: unknown }) => MotionPresetDefinition);

export type MotionSequenceStep =
    | [MotionTarget, MotionPresetName | 'count' | Record<string, unknown>, (MotionOptions & { at?: number | string })?]
    | {
          target: MotionTarget;
          preset?: MotionPresetName | 'count';
          keyframes?: Record<string, unknown>;
          options?: MotionOptions & { at?: number | string; from?: number | string; to?: number | string };
          wait?: boolean;
      };

export interface VibeMotionRuntimeConfig {
    enabled: boolean;
    page: boolean;
    feel: 'popover' | 'snappy' | 'soft' | 'outExpo';
    preset: MotionPresetName;
}

export interface VibeMotionApi {
    EASE: {
        outExpo: number[];
        outQuart: number[];
        exit: number[];
    };
    SPRING: {
        snappy: MotionOptions;
        popover: MotionOptions;
        bouncy: MotionOptions;
        soft: MotionOptions;
        sheet: MotionOptions;
    };
    configure: (opts?: {
        enabled?: boolean | null;
        page?: boolean | null;
        feel?: 'popover' | 'snappy' | 'soft' | 'outExpo' | null;
        preset?: MotionPresetName | null;
    }) => VibeMotionRuntimeConfig;
    getConfig: () => VibeMotionRuntimeConfig;
    isReducedMotion: () => boolean;
    animate: (target: unknown, keyframes: unknown, options?: MotionOptions) => MotionControl;
    fadeIn: (target: MotionTarget, opts?: MotionOptions) => MotionControlGroup;
    fadeUp: (target: MotionTarget, opts?: MotionOptions) => MotionControlGroup;
    fadeDown: (target: MotionTarget, opts?: MotionOptions) => MotionControlGroup;
    slideLeft: (target: MotionTarget, opts?: MotionOptions) => MotionControlGroup;
    slideRight: (target: MotionTarget, opts?: MotionOptions) => MotionControlGroup;
    zoomIn: (target: MotionTarget, opts?: MotionOptions) => MotionControlGroup;
    zoomOut: (target: MotionTarget, opts?: MotionOptions) => MotionControlGroup;
    blurIn: (target: MotionTarget, opts?: MotionOptions) => MotionControlGroup;
    flipUp: (target: MotionTarget, opts?: MotionOptions) => MotionControlGroup;
    popIn: (target: MotionTarget, opts?: MotionOptions) => MotionControlGroup;
    bounce: (target: MotionTarget, opts?: MotionOptions) => MotionControlGroup;
    pulse: (target: MotionTarget, opts?: MotionOptions) => MotionControlGroup;
    shake: (target: MotionTarget, opts?: MotionOptions) => MotionControlGroup;
    wiggle: (target: MotionTarget, opts?: MotionOptions) => MotionControlGroup;
    wobble: (target: MotionTarget, opts?: MotionOptions) => MotionControlGroup;
    float: (target: MotionTarget, opts?: MotionOptions) => MotionControlGroup;
    preset: (name: MotionPresetName, target: MotionTarget, opts?: MotionOptions) => MotionControlGroup;
    presets: () => string[];
    register: (name: string, definition: MotionPresetFactory, defaultOpts?: MotionOptions) => boolean;
    unregister: (name: string) => boolean;
    play: (target: MotionTarget, keyframes: Record<string, unknown>, opts?: MotionOptions) => MotionControlGroup;
    reset: (target: MotionTarget) => void;
    stagger: (
        targets: MotionTarget,
        presetOrFn?: MotionPresetName | ((el: Element, index: number, opts: MotionOptions) => MotionControl | MotionControlGroup | null),
        opts?: MotionStaggerOptions,
    ) => MotionControlGroup;
    sequence: (steps?: MotionSequenceStep[]) => { finished: Promise<void>; stop: () => void };
    onReveal: (target: MotionTarget, callback: (el: Element) => void, opts?: MotionRevealOptions) => () => void;
    scroll: (
        targetOrCallback: MotionTarget | ((progress: number, info?: unknown) => void),
        keyframes?: Record<string, unknown>,
        opts?: MotionScrollOptions,
    ) => () => void;
    countTo: (target: MotionTarget, from?: number | string, to?: number | string, opts?: MotionCountOptions) => MotionControl | null;
    init: (root?: ParentNode | null) => () => void;
    animatePage: (root?: ParentNode | null, opts?: { force?: boolean; deferFrame?: boolean }) => () => void;
    destroy: () => void;
}

export declare const MOTION_EASE: VibeMotionApi['EASE'];
export declare const MOTION_SPRING: VibeMotionApi['SPRING'];
export declare const configureMotion: VibeMotionApi['configure'];
export declare const getMotionConfig: VibeMotionApi['getConfig'];
export declare const isReducedMotion: VibeMotionApi['isReducedMotion'];
export declare const safeAnimate: VibeMotionApi['animate'];
export declare const playMotion: VibeMotionApi['play'];
export declare const resetMotionElement: VibeMotionApi['reset'];
export declare const registerMotion: VibeMotionApi['register'];
export declare const unregisterMotion: VibeMotionApi['unregister'];
export declare const getMotionPresets: VibeMotionApi['presets'];
export declare const presetMotion: VibeMotionApi['preset'];
export declare const staggerMotion: VibeMotionApi['stagger'];
export declare const sequenceMotion: VibeMotionApi['sequence'];
export declare const animateTableBody: (tbody: Element | null | undefined, opts?: { force?: boolean }) => MotionControlGroup | null;
export declare const onRevealMotion: VibeMotionApi['onReveal'];
export declare const scrollMotion: VibeMotionApi['scroll'];
export declare const countMotionTo: VibeMotionApi['countTo'];
export declare const initVibeMotion: VibeMotionApi['init'];
export declare const animatePage: VibeMotionApi['animatePage'];
export declare const destroyVibeMotion: VibeMotionApi['destroy'];
export declare const VibeMotion: VibeMotionApi;
export default VibeMotion;
