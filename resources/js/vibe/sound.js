export const DEFAULT_ALERT_SOUNDS = {
    success: '/vibe/sounds/alert-toast-success.mp3',
    error: '/vibe/sounds/alert-toast-error.mp3',
    warning: '/vibe/sounds/alert-toast-warning.mp3',
    info: '/vibe/sounds/alert-toast-info.mp3',
    confirm: '/vibe/sounds/alert-confirm.mp3',
};

export const DEFAULT_TOAST_SOUNDS = {
    success: '/vibe/sounds/alert-toast-success.mp3',
    error: '/vibe/sounds/alert-toast-error.mp3',
    warning: '/vibe/sounds/alert-toast-warning.mp3',
    info: '/vibe/sounds/alert-toast-info.mp3',
};

const DISABLED_SOUND_TOKENS = new Set(['false', '0', 'none', 'null', 'off']);
const BUILTIN_PRESET_NAMES = new Set(['auto', 'chime', 'pop', 'beep']);
const audioElementCache = new Map();
const customSoundRegistry = new Map();

let sharedAudioContext = null;

/**
 * Editable built-in Web Audio API sound patches.
 * Developers can edit entries here or register new ones at runtime via `registerSound()`.
 */
export const SOUND_PRESETS = {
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
        cutoff: 2600,
        notes: [
            { delay: 0, freq: 190, endFreq: 130, duration: 0.065, gain: 0.72 },
            { delay: 0.006, freq: 340, endFreq: 540, duration: 0.09, gain: 0.95, harmonic: 2, harmonicGain: 0.14 },
        ],
    },
    // Polite restrained studio tone
    beep: {
        cutoff: 2800,
        notes: [{ delay: 0, freq: 659.25, duration: 0.16, gain: 0.88, harmonic: 2, harmonicGain: 0.16 }],
    },
    // Uplifting warm D5 -> A5 chime
    success: {
        cutoff: 3200,
        notes: [
            { delay: 0, freq: 587.33, duration: 0.25, gain: 0.82, harmonic: 2, harmonicGain: 0.18 },
            { delay: 0.075, freq: 880, duration: 0.4, gain: 0.9, harmonic: 2, harmonicGain: 0.16 },
        ],
    },
    // Warm muted wood-thump Eb4 -> C4
    error: {
        cutoff: 1650,
        notes: [
            { delay: 0, freq: 311.13, endFreq: 285, duration: 0.17, gain: 0.9, type: 'triangle', harmonic: 0.5, harmonicGain: 0.5 },
            { delay: 0.1, freq: 261.63, endFreq: 235, duration: 0.24, gain: 0.85, type: 'triangle', harmonic: 0.5, harmonicGain: 0.5 },
        ],
    },
    // Gentle two-tap wooden alert A4 -> G4
    warning: {
        cutoff: 2100,
        notes: [
            { delay: 0, freq: 440, endFreq: 415, duration: 0.16, gain: 0.84, harmonic: 2, harmonicGain: 0.16 },
            { delay: 0.115, freq: 392, endFreq: 370, duration: 0.22, gain: 0.8, harmonic: 2, harmonicGain: 0.14 },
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

function normalizePatchDefinition(definition) {
    if (typeof definition === 'function') {
        return definition;
    }
    if (Array.isArray(definition)) {
        return { cutoff: 3000, notes: definition };
    }
    if (definition && typeof definition === 'object' && Array.isArray(definition.notes)) {
        return {
            cutoff: typeof definition.cutoff === 'number' ? definition.cutoff : 3000,
            notes: definition.notes,
        };
    }
    return null;
}

/**
 * Register a custom Web Audio synthesized sound by name (patch object, note array, or callback).
 */
export function registerSound(name, definition) {
    if (typeof name !== 'string') return false;
    const key = name.trim().toLowerCase();
    if (!key) return false;
    const normalized = normalizePatchDefinition(definition);
    if (!normalized) return false;
    customSoundRegistry.set(key, normalized);
    return true;
}

/**
 * Bulk-register custom synthesized sound presets.
 */
export function registerSounds(map) {
    if (!map || typeof map !== 'object') return;
    for (const [name, definition] of Object.entries(map)) {
        registerSound(name, definition);
    }
}

/**
 * Remove a previously registered custom sound preset.
 */
export function unregisterSound(name) {
    if (typeof name !== 'string') return false;
    return customSoundRegistry.delete(name.trim().toLowerCase());
}

/**
 * Return all available built-in and custom-registered Web Audio preset names.
 */
export function getSoundPresets() {
    const names = new Set([...Object.keys(SOUND_PRESETS), ...customSoundRegistry.keys()]);
    return Array.from(names);
}

export function isAudioUrl(value) {
    if (typeof value !== 'string') return false;
    const trimmed = value.trim();
    if (!trimmed) return false;
    if (/^(https?:\/\/|\/|\.\/|\.\.\/|data:audio\/|blob:)/i.test(trimmed)) return true;
    return /\.(mp3|wav|ogg|oga|m4a|aac|flac|webm)(\?.*)?$/i.test(trimmed);
}

function normalizeSoundToken(value) {
    if (typeof value === 'function') return value;
    if (value === null || value === false || value === undefined || value === 0) return false;
    if (value === true || value === 1) return true;
    if (typeof value !== 'string') return false;

    const trimmed = value.trim();
    const lower = trimmed.toLowerCase();
    if (!trimmed || DISABLED_SOUND_TOKENS.has(lower)) return false;
    if (lower === 'true' || lower === '1' || lower === 'on' || lower === 'default') return true;
    if (customSoundRegistry.has(lower) || BUILTIN_PRESET_NAMES.has(lower)) return lower;
    return trimmed;
}

function getCachedAudio(url) {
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

function resolveSynthDefinition(preset, notifType) {
    if (typeof preset === 'string') {
        const lower = preset.toLowerCase();
        if (customSoundRegistry.has(lower)) {
            return customSoundRegistry.get(lower);
        }
        if (lower === 'chime' || lower === 'pop' || lower === 'beep') {
            return SOUND_PRESETS[lower];
        }
    }

    const mappedType = notifType === 'danger' || notifType === 'destructive' ? 'error' : notifType;
    if (customSoundRegistry.has(mappedType)) {
        return customSoundRegistry.get(mappedType);
    }
    return SOUND_PRESETS[mappedType] ?? SOUND_PRESETS.info;
}

function scheduleOscillatorVoice(ctx, dest, startTime, startFreq, endFreq, duration, volume, type = 'sine') {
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
    const peak = Math.min(0.85, Math.max(0.0002, volume));
    gain.gain.setValueAtTime(0.0001, startTime);
    gain.gain.linearRampToValueAtTime(peak, startTime + attack);
    gain.gain.exponentialRampToValueAtTime(Math.max(0.0002, peak * 0.45), startTime + duration * 0.35);
    gain.gain.exponentialRampToValueAtTime(0.0001, startTime + duration);

    osc.start(startTime);
    osc.stop(startTime + duration + 0.01);
    return osc;
}

function renderSynthPatch(ctx, patch, masterVol, outputNode) {
    const now = (ctx.currentTime ?? 0) + 0.005;
    let filter = null;
    let dest = outputNode;

    if (typeof ctx.createBiquadFilter === 'function') {
        filter = ctx.createBiquadFilter();
        filter.type = 'lowpass';
        filter.frequency.setValueAtTime(patch.cutoff ?? 3000, now);
        filter.Q.setValueAtTime(0.6, now);
        filter.connect(outputNode);
        dest = filter;
    }

    let lastOsc = null;
    let latestEnd = -1;

    for (const note of patch.notes) {
        const t = now + (note.delay ?? 0);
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

    return { filter, lastOsc };
}

function executeSynth(definition, options = {}) {
    if (typeof window === 'undefined') return;

    try {
        const userActivation =
            typeof navigator !== 'undefined' ? navigator.userActivation : null;
        if (userActivation && !userActivation.hasBeenActive && !userActivation.isActive) {
            return;
        }

        if (!sharedAudioContext || sharedAudioContext.state === 'closed') {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (AudioCtx) {
                sharedAudioContext = new AudioCtx();
            }
        }
        const ctx = sharedAudioContext;
        if (!ctx) return;

        const notifType = typeof options.type === 'string' ? options.type.toLowerCase() : 'info';
        const channel = options.channel === 'toast' ? 'toast' : 'alert';
        const masterVol = channel === 'toast' ? 0.42 : 0.55;

        const run = () => {
            const now = (ctx.currentTime ?? 0) + 0.005;
            let compressor = null;
            let outputNode = ctx.destination;

            if (typeof ctx.createDynamicsCompressor === 'function') {
                compressor = ctx.createDynamicsCompressor();
                compressor.threshold?.setValueAtTime(-12, now);
                compressor.knee?.setValueAtTime(12, now);
                compressor.ratio?.setValueAtTime(4, now);
                compressor.attack?.setValueAtTime(0.003, now);
                compressor.release?.setValueAtTime(0.15, now);
                compressor.connect(ctx.destination);
                outputNode = compressor;
            }

            if (typeof definition === 'function') {
                definition(ctx, {
                    destination: outputNode,
                    volume: masterVol,
                    channel,
                    type: notifType,
                    scheduleTone: (startTime, startFreq, endFreq, duration, volume = masterVol, oscType = 'sine') =>
                        scheduleOscillatorVoice(ctx, outputNode, startTime, startFreq, endFreq, duration, volume, oscType),
                    playPatch: (patch) => {
                        const normalized = normalizePatchDefinition(patch);
                        if (normalized && typeof normalized !== 'function') {
                            renderSynthPatch(ctx, normalized, masterVol, outputNode);
                        }
                    },
                });
                return;
            }

            const { filter, lastOsc } = renderSynthPatch(ctx, definition, masterVol, outputNode);
            if ((filter || compressor) && lastOsc) {
                const activeFilter = filter;
                const activeCompressor = compressor;
                lastOsc.onended = () => {
                    try {
                        activeFilter?.disconnect();
                        activeCompressor?.disconnect();
                    } catch {
                        // Ignore disconnect errors after context teardown
                    }
                };
            }
        };

        if (ctx.state === 'suspended' && typeof ctx.resume === 'function') {
            void ctx.resume().then(run).catch(() => {});
        } else {
            run();
        }
    } catch {
        // Ignore audio playback blocks in restricted environments
    }
}

/** Preloads URL/asset sound entries configured on providers or Blade globals. */
export function preloadAudioFeedback(soundConfig) {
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
export function resolveAudioFeedback(explicitSound, globalSound, type = 'info') {
    const normalizedType = typeof type === 'string' && type.trim() ? type.trim().toLowerCase() : 'info';

    if (explicitSound !== undefined) {
        return normalizeSoundToken(explicitSound);
    }

    if (globalSound && typeof globalSound === 'object' && !Array.isArray(globalSound)) {
        let candidate;
        if (Object.prototype.hasOwnProperty.call(globalSound, normalizedType)) {
            candidate = globalSound[normalizedType];
        } else if (
            (normalizedType === 'danger' || normalizedType === 'destructive' || normalizedType === 'confirm') &&
            Object.prototype.hasOwnProperty.call(globalSound, 'error')
        ) {
            candidate = globalSound.error;
        } else if (Object.prototype.hasOwnProperty.call(globalSound, 'default')) {
            candidate = globalSound.default;
        }
        return normalizeSoundToken(candidate);
    }

    return normalizeSoundToken(globalSound);
}

/** Plays configured MP3/WAV asset (with Web Audio fallback), custom sound function, or Web Audio preset. */
export function playAudioFeedback(sound, options = {}) {
    const normalized = normalizeSoundToken(sound);
    if (!normalized) return;

    if (typeof normalized === 'function') {
        executeSynth(normalized, options);
        return;
    }

    if (typeof normalized === 'string' && isAudioUrl(normalized)) {
        let fellBack = false;
        const fallbackToSynth = () => {
            if (fellBack) return;
            fellBack = true;
            const notifType = typeof options.type === 'string' ? options.type.toLowerCase() : 'info';
            executeSynth(resolveSynthDefinition('auto', notifType), options);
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
                playback.catch((err) => {
                    const name = err && typeof err === 'object' && 'name' in err ? err.name : undefined;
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
    const notifType = typeof options.type === 'string' ? options.type.toLowerCase() : 'info';
    executeSynth(resolveSynthDefinition(preset, notifType), options);
}
