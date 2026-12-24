//#region src/lib/sound-engine.js
var DEFAULT_ALERT_SOUNDS = {
	success: "/vibe/sounds/alert-toast-success.mp3",
	error: "/vibe/sounds/alert-toast-error.mp3",
	warning: "/vibe/sounds/alert-toast-warning.mp3",
	info: "/vibe/sounds/alert-toast-info.mp3",
	confirm: "/vibe/sounds/alert-confirm.mp3"
};
var DEFAULT_TOAST_SOUNDS = {
	success: "/vibe/sounds/alert-toast-success.mp3",
	error: "/vibe/sounds/alert-toast-error.mp3",
	warning: "/vibe/sounds/alert-toast-warning.mp3",
	info: "/vibe/sounds/alert-toast-info.mp3"
};
var DISABLED_SOUND_TOKENS = /* @__PURE__ */ new Set([
	"false",
	"0",
	"none",
	"null",
	"off"
]);
var BUILTIN_PRESET_NAMES = /* @__PURE__ */ new Set([
	"auto",
	"chime",
	"pop",
	"beep"
]);
var audioElementCache = /* @__PURE__ */ new Map();
var customSoundRegistry = /* @__PURE__ */ new Map();
var sharedAudioContext = null;
/**
* Editable built-in Web Audio API sound patches.
* Developers can edit entries here or register new ones at runtime via `registerSound()`.
*/
var SOUND_PRESETS = {
	chime: {
		cutoff: 3200,
		notes: [
			{
				delay: 0,
				freq: 698.46,
				duration: .34,
				gain: .72,
				harmonic: 2,
				harmonicGain: .16
			},
			{
				delay: .065,
				freq: 880,
				duration: .38,
				gain: .76,
				harmonic: 2,
				harmonicGain: .14
			},
			{
				delay: .13,
				freq: 1046.5,
				duration: .46,
				gain: .68,
				harmonic: 2,
				harmonicGain: .12
			}
		]
	},
	pop: {
		cutoff: 2600,
		notes: [{
			delay: 0,
			freq: 190,
			endFreq: 130,
			duration: .065,
			gain: .72
		}, {
			delay: .006,
			freq: 340,
			endFreq: 540,
			duration: .09,
			gain: .95,
			harmonic: 2,
			harmonicGain: .14
		}]
	},
	beep: {
		cutoff: 2800,
		notes: [{
			delay: 0,
			freq: 659.25,
			duration: .16,
			gain: .88,
			harmonic: 2,
			harmonicGain: .16
		}]
	},
	success: {
		cutoff: 3200,
		notes: [{
			delay: 0,
			freq: 587.33,
			duration: .25,
			gain: .82,
			harmonic: 2,
			harmonicGain: .18
		}, {
			delay: .075,
			freq: 880,
			duration: .4,
			gain: .9,
			harmonic: 2,
			harmonicGain: .16
		}]
	},
	error: {
		cutoff: 1650,
		notes: [{
			delay: 0,
			freq: 311.13,
			endFreq: 285,
			duration: .17,
			gain: .9,
			type: "triangle",
			harmonic: .5,
			harmonicGain: .5
		}, {
			delay: .1,
			freq: 261.63,
			endFreq: 235,
			duration: .24,
			gain: .85,
			type: "triangle",
			harmonic: .5,
			harmonicGain: .5
		}]
	},
	warning: {
		cutoff: 2100,
		notes: [{
			delay: 0,
			freq: 440,
			endFreq: 415,
			duration: .16,
			gain: .84,
			harmonic: 2,
			harmonicGain: .16
		}, {
			delay: .115,
			freq: 392,
			endFreq: 370,
			duration: .22,
			gain: .8,
			harmonic: 2,
			harmonicGain: .14
		}]
	},
	confirm: {
		cutoff: 2600,
		notes: [{
			delay: 0,
			freq: 392,
			duration: .2,
			gain: .7,
			harmonic: 2,
			harmonicGain: .12
		}, {
			delay: .085,
			freq: 587.33,
			duration: .3,
			gain: .74,
			harmonic: 2,
			harmonicGain: .14
		}]
	},
	info: {
		cutoff: 2500,
		notes: [{
			delay: 0,
			freq: 659.25,
			duration: .18,
			gain: .62,
			harmonic: 2,
			harmonicGain: .12
		}, {
			delay: .08,
			freq: 987.77,
			duration: .26,
			gain: .56,
			harmonic: 2,
			harmonicGain: .1
		}]
	}
};
function normalizePatchDefinition(definition) {
	if (typeof definition === "function") return definition;
	if (Array.isArray(definition)) return {
		cutoff: 3e3,
		notes: definition
	};
	if (definition && typeof definition === "object" && Array.isArray(definition.notes)) return {
		cutoff: typeof definition.cutoff === "number" ? definition.cutoff : 3e3,
		notes: definition.notes
	};
	return null;
}
/**
* Register a custom Web Audio synthesized sound by name (patch object, note array, or callback).
*/
function registerSound(name, definition) {
	if (typeof name !== "string") return false;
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
function registerSounds(map) {
	if (!map || typeof map !== "object") return;
	for (const [name, definition] of Object.entries(map)) registerSound(name, definition);
}
/**
* Remove a previously registered custom sound preset.
*/
function unregisterSound(name) {
	if (typeof name !== "string") return false;
	return customSoundRegistry.delete(name.trim().toLowerCase());
}
/**
* Return all available built-in and custom-registered Web Audio preset names.
*/
function getSoundPresets() {
	const names = /* @__PURE__ */ new Set([...Object.keys(SOUND_PRESETS), ...customSoundRegistry.keys()]);
	return Array.from(names);
}
function isAudioUrl(value) {
	if (typeof value !== "string") return false;
	const trimmed = value.trim();
	if (!trimmed) return false;
	if (/^(https?:\/\/|\/|\.\/|\.\.\/|data:audio\/|blob:)/i.test(trimmed)) return true;
	return /\.(mp3|wav|ogg|oga|m4a|aac|flac|webm)(\?.*)?$/i.test(trimmed);
}
function normalizeSoundToken(value) {
	if (typeof value === "function") return value;
	if (value === null || value === false || value === void 0 || value === 0) return false;
	if (value === true || value === 1) return true;
	if (typeof value !== "string") return false;
	const trimmed = value.trim();
	const lower = trimmed.toLowerCase();
	if (!trimmed || DISABLED_SOUND_TOKENS.has(lower)) return false;
	if (lower === "true" || lower === "1" || lower === "on" || lower === "default") return true;
	if (customSoundRegistry.has(lower) || BUILTIN_PRESET_NAMES.has(lower)) return lower;
	return trimmed;
}
function getCachedAudio(url) {
	if (typeof Audio !== "function" || !url) return null;
	let audio = audioElementCache.get(url);
	if (!audio || !(audio instanceof Audio)) {
		audio = new Audio(url);
		audio.preload = "auto";
		try {
			audio.load?.();
		} catch {}
		audioElementCache.set(url, audio);
	}
	return audio;
}
function resolveSynthDefinition(preset, notifType) {
	if (typeof preset === "string") {
		const lower = preset.toLowerCase();
		if (customSoundRegistry.has(lower)) return customSoundRegistry.get(lower);
		if (lower === "chime" || lower === "pop" || lower === "beep") return SOUND_PRESETS[lower];
	}
	const mappedType = notifType === "danger" || notifType === "destructive" ? "error" : notifType;
	if (customSoundRegistry.has(mappedType)) return customSoundRegistry.get(mappedType);
	return SOUND_PRESETS[mappedType] ?? SOUND_PRESETS.info;
}
function scheduleOscillatorVoice(ctx, dest, startTime, startFreq, endFreq, duration, volume, type = "sine") {
	const osc = ctx.createOscillator();
	const gain = ctx.createGain();
	osc.connect(gain);
	gain.connect(dest);
	osc.type = type;
	osc.frequency.setValueAtTime(startFreq, startTime);
	if (endFreq !== startFreq && typeof osc.frequency.exponentialRampToValueAtTime === "function") osc.frequency.exponentialRampToValueAtTime(Math.max(20, endFreq), startTime + duration);
	const attack = Math.min(.008, duration * .2);
	const peak = Math.min(.85, Math.max(2e-4, volume));
	gain.gain.setValueAtTime(1e-4, startTime);
	gain.gain.linearRampToValueAtTime(peak, startTime + attack);
	gain.gain.exponentialRampToValueAtTime(Math.max(2e-4, peak * .45), startTime + duration * .35);
	gain.gain.exponentialRampToValueAtTime(1e-4, startTime + duration);
	osc.start(startTime);
	osc.stop(startTime + duration + .01);
	return osc;
}
function renderSynthPatch(ctx, patch, masterVol, outputNode) {
	const now = (ctx.currentTime ?? 0) + .005;
	let filter = null;
	let dest = outputNode;
	if (typeof ctx.createBiquadFilter === "function") {
		filter = ctx.createBiquadFilter();
		filter.type = "lowpass";
		filter.frequency.setValueAtTime(patch.cutoff ?? 3e3, now);
		filter.Q.setValueAtTime(.6, now);
		filter.connect(outputNode);
		dest = filter;
	}
	let lastOsc = null;
	let latestEnd = -1;
	for (const note of patch.notes) {
		const t = now + (note.delay ?? 0);
		const noteVol = masterVol * (note.gain ?? .75);
		const mainOsc = scheduleOscillatorVoice(ctx, dest, t, note.freq, note.endFreq ?? note.freq, note.duration, noteVol, note.type ?? "sine");
		const noteEnd = t + note.duration;
		if (noteEnd > latestEnd) {
			latestEnd = noteEnd;
			lastOsc = mainOsc;
		}
		if (note.harmonic) {
			const hFreq = note.freq * note.harmonic;
			const hEnd = (note.endFreq ?? note.freq) * note.harmonic;
			scheduleOscillatorVoice(ctx, dest, t, hFreq, hEnd, note.duration * .65, noteVol * (note.harmonicGain ?? .14), "sine");
		}
	}
	return {
		filter,
		lastOsc
	};
}
function executeSynth(definition, options = {}) {
	if (typeof window === "undefined") return;
	try {
		const userActivation = typeof navigator !== "undefined" ? navigator.userActivation : null;
		if (userActivation && !userActivation.hasBeenActive && !userActivation.isActive) return;
		if (!sharedAudioContext || sharedAudioContext.state === "closed") {
			const AudioCtx = window.AudioContext || window.webkitAudioContext;
			if (AudioCtx) sharedAudioContext = new AudioCtx();
		}
		const ctx = sharedAudioContext;
		if (!ctx) return;
		const notifType = typeof options.type === "string" ? options.type.toLowerCase() : "info";
		const channel = options.channel === "toast" ? "toast" : "alert";
		const masterVol = channel === "toast" ? .42 : .55;
		const run = () => {
			const now = (ctx.currentTime ?? 0) + .005;
			let compressor = null;
			let outputNode = ctx.destination;
			if (typeof ctx.createDynamicsCompressor === "function") {
				compressor = ctx.createDynamicsCompressor();
				compressor.threshold?.setValueAtTime(-12, now);
				compressor.knee?.setValueAtTime(12, now);
				compressor.ratio?.setValueAtTime(4, now);
				compressor.attack?.setValueAtTime(.003, now);
				compressor.release?.setValueAtTime(.15, now);
				compressor.connect(ctx.destination);
				outputNode = compressor;
			}
			if (typeof definition === "function") {
				definition(ctx, {
					destination: outputNode,
					volume: masterVol,
					channel,
					type: notifType,
					scheduleTone: (startTime, startFreq, endFreq, duration, volume = masterVol, oscType = "sine") => scheduleOscillatorVoice(ctx, outputNode, startTime, startFreq, endFreq, duration, volume, oscType),
					playPatch: (patch) => {
						const normalized = normalizePatchDefinition(patch);
						if (normalized && typeof normalized !== "function") renderSynthPatch(ctx, normalized, masterVol, outputNode);
					}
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
					} catch {}
				};
			}
		};
		if (ctx.state === "suspended" && typeof ctx.resume === "function") ctx.resume().then(run).catch(() => {});
		else run();
	} catch {}
}
/** Preloads URL/asset sound entries configured on providers or Blade globals. */
function preloadAudioFeedback(soundConfig) {
	if (typeof Audio !== "function" || !soundConfig) return;
	const entries = typeof soundConfig === "object" && !Array.isArray(soundConfig) ? Object.values(soundConfig) : [soundConfig];
	for (const entry of entries) {
		const token = normalizeSoundToken(entry);
		if (typeof token === "string" && isAudioUrl(token)) getCachedAudio(token);
	}
}
/** Resolves effective sound token from explicit call options, provider map, and notification type. */
function resolveAudioFeedback(explicitSound, globalSound, type = "info") {
	const normalizedType = typeof type === "string" && type.trim() ? type.trim().toLowerCase() : "info";
	if (explicitSound !== void 0) return normalizeSoundToken(explicitSound);
	if (globalSound && typeof globalSound === "object" && !Array.isArray(globalSound)) {
		let candidate;
		if (Object.prototype.hasOwnProperty.call(globalSound, normalizedType)) candidate = globalSound[normalizedType];
		else if ((normalizedType === "danger" || normalizedType === "destructive" || normalizedType === "confirm") && Object.prototype.hasOwnProperty.call(globalSound, "error")) candidate = globalSound.error;
		else if (Object.prototype.hasOwnProperty.call(globalSound, "default")) candidate = globalSound.default;
		return normalizeSoundToken(candidate);
	}
	return normalizeSoundToken(globalSound);
}
/** Plays configured MP3/WAV asset (with Web Audio fallback), custom sound function, or Web Audio preset. */
function playAudioFeedback(sound, options = {}) {
	const normalized = normalizeSoundToken(sound);
	if (!normalized) return;
	if (typeof normalized === "function") {
		executeSynth(normalized, options);
		return;
	}
	if (typeof normalized === "string" && isAudioUrl(normalized)) {
		let fellBack = false;
		const fallbackToSynth = () => {
			if (fellBack) return;
			fellBack = true;
			executeSynth(resolveSynthDefinition("auto", typeof options.type === "string" ? options.type.toLowerCase() : "info"), options);
		};
		try {
			const cached = getCachedAudio(normalized);
			const player = cached && (cached.paused || cached.ended) ? cached : new Audio(normalized);
			if (player === cached) try {
				player.currentTime = 0;
			} catch {}
			player.addEventListener?.("error", fallbackToSynth, { once: true });
			const playback = player.play?.();
			if (playback && typeof playback.catch === "function") playback.catch((err) => {
				if ((err && typeof err === "object" && "name" in err ? err.name : void 0) !== "NotAllowedError") fallbackToSynth();
			});
		} catch {
			fallbackToSynth();
		}
		return;
	}
	executeSynth(resolveSynthDefinition(typeof normalized === "string" ? normalized : "auto", typeof options.type === "string" ? options.type.toLowerCase() : "info"), options);
}
//#endregion
export { DEFAULT_ALERT_SOUNDS, DEFAULT_TOAST_SOUNDS, SOUND_PRESETS, getSoundPresets, isAudioUrl, playAudioFeedback, preloadAudioFeedback, registerSound, registerSounds, resolveAudioFeedback, unregisterSound };
