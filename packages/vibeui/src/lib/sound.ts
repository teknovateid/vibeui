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

function scheduleTone(
    ctx: AudioContext,
    startTime: number,
    startFreq: number,
    endFreq: number,
    duration: number,
    volume: number,
    type: OscillatorType = 'sine',
) {
    const osc = ctx.createOscillator();
    const gain = ctx.createGain();
    osc.connect(gain);
    gain.connect(ctx.destination);

    osc.type = type;
    osc.frequency.setValueAtTime(startFreq, startTime);
    if (endFreq !== startFreq) {
        osc.frequency.exponentialRampToValueAtTime(endFreq, startTime + duration);
    }

    gain.gain.setValueAtTime(0.001, startTime);
    gain.gain.linearRampToValueAtTime(volume, startTime + 0.01);
    gain.gain.exponentialRampToValueAtTime(0.001, startTime + duration);

    osc.start(startTime);
    osc.stop(startTime + duration);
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
        if (ctx.state === 'suspended') {
            ctx.resume().catch(() => {});
        }

        const now = ctx.currentTime;
        const notifType = typeof options.type === 'string' ? options.type.toLowerCase() : 'info';
        const vol = options.channel === 'toast' ? 0.18 : 0.24;

        if (preset === 'pop') {
            scheduleTone(ctx, now, 620, 260, 0.08, vol);
        } else if (preset === 'chime') {
            scheduleTone(ctx, now, 587.33, 587.33, 0.09, vol);
            scheduleTone(ctx, now + 0.08, 880, 880, 0.14, vol * 0.9);
        } else if (preset === 'beep') {
            scheduleTone(ctx, now, 800, 300, 0.12, vol);
        } else if (notifType === 'success') {
            scheduleTone(ctx, now, 523.25, 523.25, 0.08, vol);
            scheduleTone(ctx, now + 0.075, 783.99, 783.99, 0.14, vol);
        } else if (notifType === 'error' || notifType === 'danger' || notifType === 'destructive') {
            scheduleTone(ctx, now, 320, 240, 0.1, vol, 'triangle');
            scheduleTone(ctx, now + 0.11, 240, 190, 0.14, vol, 'triangle');
        } else if (notifType === 'warning') {
            scheduleTone(ctx, now, 520, 440, 0.09, vol);
            scheduleTone(ctx, now + 0.11, 520, 440, 0.11, vol * 0.9);
        } else if (notifType === 'confirm') {
            scheduleTone(ctx, now, 440, 587.33, 0.13, vol);
        } else {
            scheduleTone(ctx, now, 800, 300, 0.12, vol);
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
