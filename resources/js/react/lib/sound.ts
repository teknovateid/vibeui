export type VibeSoundSetting =
    | boolean
    | string
    | Partial<Record<string, boolean | string | null | undefined>>
    | null
    | undefined;

export interface PlayAudioOptions {
    type?: string;
    channel?: 'alert' | 'toast';
}

export const DEFAULT_ALERT_SOUNDS: Record<string, string> = {
    success: '/vibe/sounds/alert-toast-success.mp3',
    error: '/vibe/sounds/alert-toast-error.mp3',
    warning: '/vibe/sounds/alert-toast-warning.mp3',
    info: '/vibe/sounds/alert-toast-info.mp3',
    confirm: '/vibe/sounds/alert-confirm.mp3',
};

export const DEFAULT_TOAST_SOUNDS: Record<string, string> = {
    success: '/vibe/sounds/alert-toast-success.mp3',
    error: '/vibe/sounds/alert-toast-error.mp3',
    warning: '/vibe/sounds/alert-toast-warning.mp3',
    info: '/vibe/sounds/alert-toast-info.mp3',
};

const DISABLED_SOUND_TOKENS = new Set(['false', '0', 'none', 'null', 'off']);
const WEB_AUDIO_PRESETS = new Set(['auto', 'chime', 'pop', 'beep']);
const audioElementCache = new Map<string, HTMLAudioElement>();

let sharedAudioContext: AudioContext | null = null;

function isAudioUrl(value: unknown): boolean {
    if (typeof value !== 'string') return false;
    const trimmed = value.trim();
    if (!trimmed) return false;
    if (/^(https?:\/\/|\/|\.\/|\.\.\/|data:audio\/|blob:)/i.test(trimmed)) return true;
    return /\.(mp3|wav|ogg|oga|m4a|aac|flac|webm)(\?.*)?$/i.test(trimmed);
}

function normalizeSoundToken(value: unknown): boolean | string {
    if (value === null || value === false || value === undefined || value === 0) return false;
    if (value === true || value === 1) return true;
    if (typeof value !== 'string') return false;

    const trimmed = value.trim();
    const lower = trimmed.toLowerCase();
    if (!trimmed || DISABLED_SOUND_TOKENS.has(lower)) return false;
    if (lower === 'true' || lower === '1' || lower === 'on') return true;
    if (lower === 'default') return true;
    if (WEB_AUDIO_PRESETS.has(lower)) return lower;
    return trimmed;
}

function getCachedAudio(url: string): HTMLAudioElement | null {
    if (typeof Audio !== 'function' || !url) return null;
    let audio = audioElementCache.get(url);
    if (!audio || !(audio instanceof Audio)) {
        audio = new Audio(url);
        audio.preload = 'auto';
        try {
            audio.load?.();
        } catch {
            // Ignore preload restrictions in non-browser runtimes
        }
        audioElementCache.set(url, audio);
    }
    return audio;
}

interface SynthNote {
    delay: number;
    freq: number;
    endFreq?: number;
    duration: number;
    gain?: number;
    type?: OscillatorType;
    harmonic?: number;
    harmonicGain?: number;
}

interface SynthPatch {
    cutoff: number;
    notes: readonly SynthNote[];
}

const SOUND_PATCHES: Record<string, SynthPatch> = {
    // Warm Fmaj9 three-note crystalline glass chime
    chime: {
        cutoff: 3200,
        notes: [
            { delay: 0, freq: 698.46, duration: 0.34, gain: 0.72, harmonic: 2, harmonicGain: 0.16 },
            { delay: 0.065, freq: 880, duration: 0.38, gain: 0.76, harmonic: 2, harmonicGain: 0.14 },
            { delay: 0.13, freq: 1046.5, duration: 0.46, gain: 0.68, harmonic: 2, harmonicGain: 0.12 },
        ],
    },
    // Soft tactile droplet pop: damped thump + gentle upward lift
    pop: {
        cutoff: 2200,
        notes: [
            { delay: 0, freq: 190, endFreq: 130, duration: 0.055, gain: 0.55 },
            { delay: 0.006, freq: 340, endFreq: 540, duration: 0.075, gain: 0.85, harmonic: 2, harmonicGain: 0.08 },
        ],
    },
    // Polite restrained studio tone
    beep: {
        cutoff: 2400,
        notes: [{ delay: 0, freq: 659.25, duration: 0.14, gain: 0.75, harmonic: 2, harmonicGain: 0.12 }],
    },
    // Uplifting warm D5 -> A5 chime
    success: {
        cutoff: 3000,
        notes: [
            { delay: 0, freq: 587.33, duration: 0.24, gain: 0.72, harmonic: 2, harmonicGain: 0.15 },
            { delay: 0.075, freq: 880, duration: 0.38, gain: 0.8, harmonic: 2, harmonicGain: 0.14 },
        ],
    },
    // Warm muted wood-thump Eb4 -> C4
    error: {
        cutoff: 1200,
        notes: [
            { delay: 0, freq: 311.13, endFreq: 285, duration: 0.15, gain: 0.72, type: 'triangle', harmonic: 0.5, harmonicGain: 0.45 },
            { delay: 0.1, freq: 261.63, endFreq: 235, duration: 0.22, gain: 0.68, type: 'triangle', harmonic: 0.5, harmonicGain: 0.45 },
        ],
    },
    // Gentle two-tap wooden alert A4 -> G4
    warning: {
        cutoff: 1700,
        notes: [
            { delay: 0, freq: 440, endFreq: 415, duration: 0.15, gain: 0.7, harmonic: 2, harmonicGain: 0.12 },
            { delay: 0.115, freq: 392, endFreq: 370, duration: 0.21, gain: 0.66, harmonic: 2, harmonicGain: 0.1 },
        ],
    },
    // Open polite G4 -> D5 prompt
    confirm: {
        cutoff: 2600,
        notes: [
            { delay: 0, freq: 392, duration: 0.2, gain: 0.7, harmonic: 2, harmonicGain: 0.12 },
            { delay: 0.085, freq: 587.33, duration: 0.3, gain: 0.74, harmonic: 2, harmonicGain: 0.14 },
        ],
    },
    // Airy translucent E5 -> B5 droplet
    info: {
        cutoff: 2500,
        notes: [
            { delay: 0, freq: 659.25, duration: 0.18, gain: 0.62, harmonic: 2, harmonicGain: 0.12 },
            { delay: 0.08, freq: 987.77, duration: 0.26, gain: 0.56, harmonic: 2, harmonicGain: 0.1 },
        ],
    },
};

function resolveSynthPatch(preset: string, notifType: string): SynthPatch {
    if (preset === 'chime' || preset === 'pop' || preset === 'beep') {
        return SOUND_PATCHES[preset];
    }
    const mappedType =
        notifType === 'danger' || notifType === 'destructive' ? 'error' : notifType;
    return SOUND_PATCHES[mappedType] ?? SOUND_PATCHES.info;
}

function scheduleOscillatorVoice(
    ctx: AudioContext,
    dest: AudioNode,
    startTime: number,
    startFreq: number,
    endFreq: number,
    duration: number,
    volume: number,
    type: OscillatorType = 'sine',
): OscillatorNode {
    const osc = ctx.createOscillator();
    const gain = ctx.createGain();
    osc.connect(gain);
    gain.connect(dest);

    osc.type = type;
    osc.frequency.setValueAtTime(startFreq, startTime);
    if (endFreq !== startFreq && typeof osc.frequency.exponentialRampToValueAtTime === 'function') {
        osc.frequency.exponentialRampToValueAtTime(Math.max(20, endFreq), startTime + duration);
    }

    const attack = Math.min(0.008, duration * 0.2);
    const peak = Math.max(0.0002, volume);
    gain.gain.setValueAtTime(0.0001, startTime);
    gain.gain.linearRampToValueAtTime(peak, startTime + attack);
    gain.gain.exponentialRampToValueAtTime(0.0001, startTime + duration);

    osc.start(startTime);
    osc.stop(startTime + duration + 0.01);
    return osc;
}

function renderSynthPatch(ctx: AudioContext, patch: SynthPatch, masterVol: number): void {
    const now = (ctx.currentTime ?? 0) + 0.005;
    let filter: BiquadFilterNode | null = null;
    let dest: AudioNode = ctx.destination;

    if (typeof ctx.createBiquadFilter === 'function') {
        filter = ctx.createBiquadFilter();
        filter.type = 'lowpass';
        filter.frequency.setValueAtTime(patch.cutoff, now);
        filter.Q.setValueAtTime(0.6, now);
        filter.connect(ctx.destination);
        dest = filter;
    }

    let lastOsc: OscillatorNode | null = null;
    let latestEnd = -1;

    for (const note of patch.notes) {
        const t = now + note.delay;
        const noteVol = masterVol * (note.gain ?? 0.75);
        const mainOsc = scheduleOscillatorVoice(
            ctx,
            dest,
            t,
            note.freq,
            note.endFreq ?? note.freq,
            note.duration,
            noteVol,
            note.type ?? 'sine',
        );
        const noteEnd = t + note.duration;
        if (noteEnd > latestEnd) {
            latestEnd = noteEnd;
            lastOsc = mainOsc;
        }

        if (note.harmonic) {
            const hFreq = note.freq * note.harmonic;
            const hEnd = (note.endFreq ?? note.freq) * note.harmonic;
            scheduleOscillatorVoice(
                ctx,
                dest,
                t,
                hFreq,
                hEnd,
                note.duration * 0.65,
                noteVol * (note.harmonicGain ?? 0.14),
                'sine',
            );
        }
    }

    if (filter && lastOsc) {
        const activeFilter = filter;
        lastOsc.onended = () => {
            try {
                activeFilter.disconnect();
            } catch {
                // Ignore disconnect errors after context teardown
            }
        };
    }
}

function playWebAudioTone(preset: string, options: PlayAudioOptions): void {
    if (typeof window === 'undefined') return;

    try {
        const userActivation =
            typeof navigator !== 'undefined'
                ? (navigator as Navigator & { userActivation?: { hasBeenActive?: boolean; isActive?: boolean } }).userActivation
                : null;
        if (userActivation && !userActivation.hasBeenActive && !userActivation.isActive) {
            return;
        }

        if (!sharedAudioContext || sharedAudioContext.state === 'closed') {
            const AudioCtx =
                window.AudioContext ||
                (window as unknown as { webkitAudioContext?: typeof AudioContext }).webkitAudioContext;
            if (AudioCtx) {
                sharedAudioContext = new AudioCtx();
            }
        }
        const ctx = sharedAudioContext;
        if (!ctx) return;

        const notifType = typeof options.type === 'string' ? options.type.toLowerCase() : 'info';
        const masterVol = options.channel === 'toast' ? 0.15 : 0.21;
        const patch = resolveSynthPatch(preset, notifType);

        if (ctx.state === 'suspended' && typeof ctx.resume === 'function') {
            void ctx
                .resume()
                .then(() => {
                    renderSynthPatch(ctx, patch, masterVol);
                })
                .catch(() => {});
        } else {
            renderSynthPatch(ctx, patch, masterVol);
        }
    } catch {
        // Ignore audio playback blocks in restricted environments
    }
}

/** Preloads URL/asset sound entries configured on AlertProvider or ToastProvider. */
export function preloadAudioFeedback(soundConfig: VibeSoundSetting): void {
    if (typeof Audio !== 'function' || !soundConfig) return;
    const entries =
        typeof soundConfig === 'object' && !Array.isArray(soundConfig)
            ? Object.values(soundConfig)
            : [soundConfig];

    for (const entry of entries) {
        const token = normalizeSoundToken(entry);
        if (typeof token === 'string' && isAudioUrl(token)) {
            getCachedAudio(token);
        }
    }
}

/** Resolves effective sound token from explicit call options, provider map, and notification type. */
export function resolveAudioFeedback(
    explicitSound: VibeSoundSetting,
    globalSound: VibeSoundSetting,
    type = 'info',
): boolean | string {
    const normalizedType = typeof type === 'string' && type.trim() ? type.trim().toLowerCase() : 'info';

    if (explicitSound !== undefined) {
        return normalizeSoundToken(explicitSound);
    }

    if (globalSound && typeof globalSound === 'object' && !Array.isArray(globalSound)) {
        const map = globalSound as Record<string, boolean | string | null | undefined>;
        let candidate: boolean | string | null | undefined;
        if (Object.prototype.hasOwnProperty.call(map, normalizedType)) {
            candidate = map[normalizedType];
        } else if (
            (normalizedType === 'danger' || normalizedType === 'destructive' || normalizedType === 'confirm') &&
            Object.prototype.hasOwnProperty.call(map, 'error')
        ) {
            candidate = map.error;
        } else if (Object.prototype.hasOwnProperty.call(map, 'default')) {
            candidate = map.default;
        }
        return normalizeSoundToken(candidate);
    }

    return normalizeSoundToken(globalSound);
}

/** Plays configured MP3/WAV asset (falling back to Web Audio if missing/unplayable) or Web Audio preset. */
export function playAudioFeedback(sound: boolean | string | null | undefined, options: PlayAudioOptions = {}): void {
    const normalized = normalizeSoundToken(sound);
    if (!normalized) return;

    if (typeof normalized === 'string' && isAudioUrl(normalized)) {
        let fellBack = false;
        const fallbackToSynth = () => {
            if (fellBack) return;
            fellBack = true;
            playWebAudioTone('auto', options);
        };

        try {
            const cached = getCachedAudio(normalized);
            const player = cached && (cached.paused || cached.ended) ? cached : new Audio(normalized);
            if (player === cached) {
                try {
                    player.currentTime = 0;
                } catch {
                    // Ignore non-seekable buffer errors
                }
            }
            player.addEventListener?.('error', fallbackToSynth, { once: true });
            const playback = player.play?.();
            if (playback && typeof playback.catch === 'function') {
                playback.catch((err: unknown) => {
                    const name = err && typeof err === 'object' && 'name' in err ? (err as { name?: string }).name : undefined;
                    if (name !== 'NotAllowedError') {
                        fallbackToSynth();
                    }
                });
            }
        } catch {
            fallbackToSynth();
        }
        return;
    }

    const preset = typeof normalized === 'string' ? normalized : 'auto';
    playWebAudioTone(preset, options);
}
