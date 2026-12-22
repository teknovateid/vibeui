import {
    DEFAULT_ALERT_SOUNDS,
    DEFAULT_TOAST_SOUNDS,
    registerSounds,
    type SoundDefinition,
    type VibeSoundSetting,
} from './lib/sound';

export interface VibeSoundConfig {
    alert: VibeSoundSetting;
    toast: VibeSoundSetting;
}

export interface VibeAlertDefaults {
    position: 'center' | 'top-left' | 'top-right' | 'bottom-left' | 'bottom-right';
    blur: boolean;
    ambient: boolean;
}

export interface VibeToastDefaults {
    position: 'top-left' | 'top-center' | 'top-right' | 'bottom-left' | 'bottom-center' | 'bottom-right';
    timeout: number;
    max: number;
}

export interface VibeMotionDefaults {
    enabled: boolean;
}

export interface VibeReactConfig {
    sounds: VibeSoundConfig;
    alert: VibeAlertDefaults;
    toast: VibeToastDefaults;
    motion: VibeMotionDefaults;
    customSounds: Record<string, SoundDefinition>;
}

export interface VibeReactConfigInput {
    sounds?: Partial<VibeSoundConfig>;
    alert?: Partial<VibeAlertDefaults>;
    toast?: Partial<VibeToastDefaults>;
    motion?: Partial<VibeMotionDefaults>;
    customSounds?: Record<string, SoundDefinition>;
}

export const defaultVibeConfig: VibeReactConfig = {
    sounds: {
        alert: { ...DEFAULT_ALERT_SOUNDS },
        toast: { ...DEFAULT_TOAST_SOUNDS },
    },
    alert: {
        position: 'center',
        blur: true,
        ambient: true,
    },
    toast: {
        position: 'bottom-right',
        timeout: 2800,
        max: 3,
    },
    motion: {
        enabled: true,
    },
    customSounds: {},
};

function cloneDefaultConfig(): VibeReactConfig {
    return {
        sounds: {
            alert: { ...DEFAULT_ALERT_SOUNDS },
            toast: { ...DEFAULT_TOAST_SOUNDS },
        },
        alert: { ...defaultVibeConfig.alert },
        toast: { ...defaultVibeConfig.toast },
        motion: { ...defaultVibeConfig.motion },
        customSounds: {},
    };
}

let activeConfig: VibeReactConfig = cloneDefaultConfig();

function mergeSoundSetting(
    base: VibeSoundSetting,
    override: VibeSoundSetting | undefined,
): VibeSoundSetting {
    if (override === undefined) return base;
    if (
        override &&
        typeof override === 'object' &&
        !Array.isArray(override) &&
        base &&
        typeof base === 'object' &&
        !Array.isArray(base)
    ) {
        return { ...base, ...override };
    }
    return override;
}

/** Type-safe identity helper for defining `vibe.config.ts` in user projects. */
export function defineVibeConfig<T extends VibeReactConfigInput>(config: T): T {
    return config;
}

/**
 * Configure global Vibe UI React defaults (sounds, custom Web Audio presets,
 * and Alert/Toast defaults) from a single source of truth.
 */
export function configureVibe(overrides: VibeReactConfigInput = {}): VibeReactConfig {
    activeConfig = {
        sounds: {
            alert: mergeSoundSetting(activeConfig.sounds.alert, overrides.sounds?.alert),
            toast: mergeSoundSetting(activeConfig.sounds.toast, overrides.sounds?.toast),
        },
        alert: {
            ...activeConfig.alert,
            ...(overrides.alert ?? {}),
        },
        toast: {
            ...activeConfig.toast,
            ...(overrides.toast ?? {}),
        },
        motion: {
            ...activeConfig.motion,
            ...(overrides.motion ?? {}),
        },
        customSounds: {
            ...activeConfig.customSounds,
            ...(overrides.customSounds ?? {}),
        },
    };

    if (overrides.customSounds) {
        registerSounds(overrides.customSounds);
    }

    return activeConfig;
}

/** Return the active global Vibe UI React configuration. */
export function getVibeConfig(): VibeReactConfig {
    return activeConfig;
}

/** Reset global Vibe UI React configuration back to `defaultVibeConfig`. */
export function resetVibeConfig(): VibeReactConfig {
    activeConfig = cloneDefaultConfig();
    return activeConfig;
}
