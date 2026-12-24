import { type SoundDefinition, type VibeSoundSetting } from './lib/sound';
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
export declare const defaultVibeConfig: VibeReactConfig;
/** Type-safe identity helper for defining `vibe.config.ts` in user projects. */
export declare function defineVibeConfig<T extends VibeReactConfigInput>(config: T): T;
/**
 * Configure global Vibe UI React defaults (sounds, custom Web Audio presets,
 * and Alert/Toast defaults) from a single source of truth.
 */
export declare function configureVibe(overrides?: VibeReactConfigInput): VibeReactConfig;
/** Return the active global Vibe UI React configuration. */
export declare function getVibeConfig(): VibeReactConfig;
/** Reset global Vibe UI React configuration back to `defaultVibeConfig`. */
export declare function resetVibeConfig(): VibeReactConfig;
