import { DEFAULT_ALERT_SOUNDS, DEFAULT_TOAST_SOUNDS, registerSounds } from "./lib/sound-engine.js";
//#region src/config.ts
var defaultVibeConfig = {
	sounds: {
		alert: { ...DEFAULT_ALERT_SOUNDS },
		toast: { ...DEFAULT_TOAST_SOUNDS }
	},
	alert: {
		position: "center",
		blur: true,
		ambient: true
	},
	toast: {
		position: "bottom-right",
		timeout: 2800,
		max: 3
	},
	motion: { enabled: true },
	customSounds: {}
};
function cloneDefaultConfig() {
	return {
		sounds: {
			alert: { ...DEFAULT_ALERT_SOUNDS },
			toast: { ...DEFAULT_TOAST_SOUNDS }
		},
		alert: { ...defaultVibeConfig.alert },
		toast: { ...defaultVibeConfig.toast },
		motion: { ...defaultVibeConfig.motion },
		customSounds: {}
	};
}
var activeConfig = cloneDefaultConfig();
function mergeSoundSetting(base, override) {
	if (override === void 0) return base;
	if (override && typeof override === "object" && !Array.isArray(override) && base && typeof base === "object" && !Array.isArray(base)) return {
		...base,
		...override
	};
	return override;
}
/** Type-safe identity helper for defining `vibe.config.ts` in user projects. */
function defineVibeConfig(config) {
	return config;
}
/**
* Configure global Vibe UI React defaults (sounds, custom Web Audio presets,
* and Alert/Toast defaults) from a single source of truth.
*/
function configureVibe(overrides = {}) {
	activeConfig = {
		sounds: {
			alert: mergeSoundSetting(activeConfig.sounds.alert, overrides.sounds?.alert),
			toast: mergeSoundSetting(activeConfig.sounds.toast, overrides.sounds?.toast)
		},
		alert: {
			...activeConfig.alert,
			...overrides.alert ?? {}
		},
		toast: {
			...activeConfig.toast,
			...overrides.toast ?? {}
		},
		motion: {
			...activeConfig.motion,
			...overrides.motion ?? {}
		},
		customSounds: {
			...activeConfig.customSounds,
			...overrides.customSounds ?? {}
		}
	};
	if (overrides.customSounds) registerSounds(overrides.customSounds);
	return activeConfig;
}
/** Return the active global Vibe UI React configuration. */
function getVibeConfig() {
	return activeConfig;
}
/** Reset global Vibe UI React configuration back to `defaultVibeConfig`. */
function resetVibeConfig() {
	activeConfig = cloneDefaultConfig();
	return activeConfig;
}
//#endregion
export { configureVibe, defaultVibeConfig, defineVibeConfig, getVibeConfig, resetVibeConfig };
