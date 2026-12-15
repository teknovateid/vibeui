export interface SynthNote {
    delay?: number;
    freq: number;
    endFreq?: number;
    duration: number;
    gain?: number;
    type?: OscillatorType;
    harmonic?: number;
    harmonicGain?: number;
}

export interface SynthPatch {
    cutoff?: number;
    notes: readonly SynthNote[];
}

export interface SoundRenderContext {
    destination: AudioNode;
    volume: number;
    channel: 'alert' | 'toast';
    type: string;
    scheduleTone: (
        startTime: number,
        startFreq: number,
        endFreq: number,
        duration: number,
        volume?: number,
        oscType?: OscillatorType,
    ) => OscillatorNode;
    playPatch: (patch: SynthPatch | readonly SynthNote[]) => void;
}

export type SoundRenderer = (ctx: AudioContext, context: SoundRenderContext) => void;

export type SoundDefinition = SynthPatch | readonly SynthNote[] | SoundRenderer;

export type VibeSoundSetting =
    | boolean
    | string
    | SoundRenderer
    | Partial<Record<string, boolean | string | SoundRenderer | null | undefined>>
    | null
    | undefined;

export interface PlayAudioOptions {
    type?: string;
    channel?: 'alert' | 'toast';
}

export declare const DEFAULT_ALERT_SOUNDS: Record<string, string>;
export declare const DEFAULT_TOAST_SOUNDS: Record<string, string>;
export declare const SOUND_PRESETS: Record<string, SynthPatch>;

export declare function registerSound(name: string, definition: SoundDefinition): boolean;
export declare function registerSounds(map: Record<string, SoundDefinition>): void;
export declare function unregisterSound(name: string): boolean;
export declare function getSoundPresets(): string[];
export declare function isAudioUrl(value: unknown): boolean;
export declare function preloadAudioFeedback(soundConfig: VibeSoundSetting): void;
export declare function resolveAudioFeedback(
    explicitSound: VibeSoundSetting,
    globalSound: VibeSoundSetting,
    type?: string,
): boolean | string | SoundRenderer;
export declare function playAudioFeedback(
    sound: boolean | string | SoundRenderer | null | undefined,
    options?: PlayAudioOptions,
): void;
