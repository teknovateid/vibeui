@blaze

@props([
    'position' => 'center', // center, top-right, top-left, bottom-right, bottom-left, top-center, bottom-center
    'align' => 'center', // start, center, end
    'timeout' => 3000,
    'sound' => null,
    'blur' => true, // false, true, xs, sm, md, lg, xl, 2xl, 3xl, none
    'closeOnOutside' => null, // null (auto: true for non-confirm, false for confirm), or boolean
    'persist' => false, // simpan status tampil alert ke storage
    'animation' => 'auto', // 'auto' (default), false/'none', shake, pop/bounce, pulse, wobble, fade-up
])

<div x-data="{
    alerts: [],
    queuedConfirmAlerts: [],
    _previousFocus: null,
    globalPosition: @js($position),
    globalAlign: @js($align),
    globalSound: @js(\Teknovate\VibeUi\Vibe::resolveSound('alert', $sound)),
    globalBlur: @js($blur),
    globalCloseOnOutside: @js($closeOnOutside),
    globalPersist: @js($persist),
    globalAnimation: @js($animation),

    init() {
        window.VibeCore?.preloadAudio?.(this.globalSound);
        let key = '{{ config('vibe.prefix', 'vibe') }}-alert';
        [window.localStorage, window.sessionStorage].forEach(storage => {
            try {
                let stored = storage.getItem(key);
                if (stored) {
                    let data = JSON.parse(stored);
                    if (Array.isArray(data)) {
                        data.forEach(item => {
                            if (item && item.status === 'open' && item.payload) {
                                this.add({ ...item.payload, fromStorage: true });
                            }
                        });
                    }
                }
            } catch (e) {}
        });
    },

    typeClasses: {
        success: 'text-success',
        error: 'text-destructive',
        danger: 'text-destructive',
        destructive: 'text-destructive',
        confirm: 'text-destructive',
        warning: 'text-warning',
        info: 'text-info'
    },

    blurClasses: {
        'none': 'backdrop-blur-none',
        'xs': 'backdrop-blur-xs',
        'sm': 'backdrop-blur-sm',
        'md': 'backdrop-blur-md',
        'lg': 'backdrop-blur-lg',
        'xl': 'backdrop-blur-xl',
        '2xl': 'backdrop-blur-2xl',
        '3xl': 'backdrop-blur-3xl'
    },

    icons: {
        success: `<svg aria-hidden='true' class='size-9' xmlns='http://www.w3.org/2000/svg' width='1em' height='1em' viewBox='0 0 24 24'><path d='M0 0h24v24H0z' fill='none' /><g fill='none' stroke='currentColor' stroke-width='1.5'><circle cx='12' cy='12' r='10' /><path stroke-linecap='round' stroke-linejoin='round' d='M8.5 12.5L10.5 14.5L15.5 9.5' /></g></svg>`,
        error: `<svg aria-hidden='true' class='size-9' xmlns='http://www.w3.org/2000/svg' width='1em' height='1em' viewBox='0 0 24 24'><path d='M0 0h24v24H0z' fill='none' /><g fill='none' stroke='currentColor' stroke-width='1.5'><circle cx='12' cy='12' r='10' /><path stroke-linecap='round' d='M14.5 9.50002L9.5 14.5M9.49998 9.5L14.5 14.5' /></g></svg>`,
        confirm: `<svg aria-hidden='true' class='size-9' xmlns='http://www.w3.org/2000/svg' width='1em' height='1em' viewBox='0 0 24 24'><path d='M0 0h24v24H0z' fill='none' /><g fill='none' stroke='currentColor' stroke-width='1.5'><circle cx='12' cy='12' r='10' /><line stroke-linecap='round' x1='12' y1='7.5' x2='12' y2='12.75' /><circle cx='12' cy='16.25' r='1.15' fill='currentColor' stroke='none' /></g></svg>`,
        warning: `<svg aria-hidden='true' class='size-9' xmlns='http://www.w3.org/2000/svg' width='1em' height='1em' viewBox='0 0 24 24'><path d='M0 0h24v24H0z' fill='none' /><g fill='none' stroke='currentColor' stroke-width='1.5'><path d='M5.31171 10.7615C8.23007 5.58716 9.68925 3 12 3C14.3107 3 15.7699 5.58716 18.6883 10.7615L19.0519 11.4063C21.4771 15.7061 22.6897 17.856 21.5937 19.428C20.4978 21 17.7864 21 12.3637 21H11.6363C6.21356 21 3.50217 21 2.40626 19.428C1.31034 17.856 2.52291 15.7061 4.94805 11.4063L5.31171 10.7615Z' /><line stroke-linecap='round' x1='12' y1='8.5' x2='12' y2='13.25' /><circle cx='12' cy='16.75' r='1.15' fill='currentColor' stroke='none' /></g></svg>`,
        info: `<svg aria-hidden='true' class='size-9' xmlns='http://www.w3.org/2000/svg' width='1em' height='1em' viewBox='0 0 24 24'><path d='M0 0h24v24H0z' fill='none' /><g fill='none' stroke='currentColor' stroke-width='1.5'><circle cx='12' cy='12' r='10' /><line stroke-linecap='round' x1='12' y1='7.5' x2='12' y2='12.75' /><circle cx='12' cy='16.25' r='1.15' fill='currentColor' stroke='none' /></g></svg>`
    },

    getPositionClasses() {
        let pos = this.alerts.length > 0 ? (this.alerts[this.alerts.length - 1].position || this.globalPosition) : this.globalPosition;
        const positions = {
            'top-right': 'items-start justify-end pt-4 sm:pt-6 pr-4 sm:pr-6',
            'top-left': 'items-start justify-start pt-4 sm:pt-6 pl-4 sm:pl-6',
            'bottom-right': 'items-end justify-end pb-4 sm:pb-6 pr-4 sm:pr-6',
            'bottom-left': 'items-end justify-start pb-4 sm:pb-6 pl-4 sm:pl-6',
            'top-center': 'items-start justify-center pt-4 sm:pt-6',
            'bottom-center': 'items-end justify-center pb-4 sm:pb-6',
            'center': 'items-center justify-center p-4 sm:p-6'
        };
        return positions[pos] || positions['center'];
    },

    getAlignClasses(alert) {
        let align = alert ? (alert.align || this.globalAlign) : this.globalAlign;
        const aligns = {
            'start': 'text-left items-start',
            'center': 'text-center items-center',
            'end': 'text-right items-end'
        };
        return aligns[align] || aligns['center'];
    },

    isCenter() {
        let pos = this.alerts.length > 0 ? (this.alerts[this.alerts.length - 1].position || this.globalPosition) : this.globalPosition;
        return pos === 'center';
    },

    hasBackdrop() {
        return this.alerts.some(a => {
            if (a.blocking === false || a.blocking === 'false') {
                return false;
            }
            if (a.blocking === true || a.blocking === 'true') {
                return true;
            }
            let b = a.blur !== undefined ? a.blur : this.globalBlur;
            if (b !== false && b !== 'none' && b !== 'false' && b !== null && b !== undefined && b !== '') {
                return true;
            }
            return a.type === 'confirm';
        });
    },

    getBackdropBlurClass() {
        let activeAlert = this.alerts.slice().reverse().find(a => {
            if (a.blocking === false || a.blocking === 'false') return false;
            let b = a.blur !== undefined ? a.blur : this.globalBlur;
            return a.blocking || (b !== false && b !== 'none' && b !== 'false' && b !== null && b !== undefined && b !== '');
        });
        let blurVal = activeAlert && activeAlert.blur !== undefined ? activeAlert.blur : this.globalBlur;

        if (blurVal === false || blurVal === 'none' || blurVal === 'false') {
            return this.blurClasses['none'];
        }
        if (blurVal === true || blurVal === 'sm' || blurVal === 'true') {
            return this.blurClasses['sm'];
        }
        if (blurVal && this.blurClasses[blurVal]) {
            return this.blurClasses[blurVal];
        }
        if (typeof blurVal === 'string' && blurVal.startsWith('backdrop-blur')) {
            return blurVal;
        }
        return this.blurClasses['xs'];
    },

    isBlurEnabled(alert) {
        let b = alert?.blur !== undefined ? alert.blur : this.globalBlur;
        return b !== false && b !== 'none' && b !== 'false' && b !== null && b !== undefined && b !== '';
    },

    isAlertCentered(alert) {
        let pos = alert?.position || this.globalPosition;
        return !pos || pos === 'center';
    },

    isCenterAmbient(alert) {
        return this.isBlurEnabled(alert) && this.isAlertCentered(alert);
    },

    normalizeAlertType(alert) {
        const type = alert?.type || 'info';
        if (type === 'danger' || type === 'destructive' || type === 'confirm') return 'error';
        return ['success', 'error', 'warning', 'info'].includes(type) ? type : 'info';
    },

    getAmbientClasses(alert) {
        if (!this.isBlurEnabled(alert)) return '';
        const toneClass = 'vibe-alert-' + this.normalizeAlertType(alert);
        return (this.isAlertCentered(alert) ? 'vibe-alert-ambient ' : 'vibe-alert-ambient-subtle ') + toneClass;
    },

    getIconTypeClass(alert) {
        return this.typeClasses[alert?.type] || this.typeClasses[this.normalizeAlertType(alert)] || this.typeClasses.info;
    },

    getAlertIcon(alert) {
        return this.icons[alert?.type] || this.icons[this.normalizeAlertType(alert)] || this.icons.info;
    },

    getDefaultTitle(alert) {
        const type = alert?.type || 'info';
        if (type === 'error' || type === 'danger' || type === 'destructive') return '{{ __('vibe/alert.error') }}';
        if (type === 'success') return '{{ __('vibe/alert.success') }}';
        if (type === 'warning') return '{{ __('vibe/alert.warning') }}';
        if (type === 'info') return '{{ __('vibe/alert.info') }}';
        if (type === 'confirm') return '{{ __('vibe/alert.confirm') }}';
        return '{{ __('vibe/alert.notice') }}';
    },

    shouldUseWaapiEntry(alert) {
        let anim = alert?.animation !== undefined ? alert.animation : this.globalAnimation;
        if (!anim || anim === 'none' || anim === 'false' || anim === 'pulse') return false;
        return Boolean(
            typeof window !== 'undefined' &&
            window.VibeMotion &&
            !window.VibeMotion.isReducedMotion() &&
            typeof Element !== 'undefined' &&
            typeof Element.prototype?.animate === 'function'
        );
    },

    getAnimationClass(alert) {
        if (alert.isPopping) return '';
        let anim = alert.animation !== undefined ? alert.animation : this.globalAnimation;
        if (!anim || anim === 'none' || anim === 'false') return '';
        if (anim === 'pulse') return 'animate-vibe-pulse';
        if (this.shouldUseWaapiEntry(alert)) return '';
        if (!alert.isEntering) return '';
        if (anim === true || anim === 'auto' || anim === 'fade-up') {
            return 'animate-vibe-fade-up';
        }
        if (anim === 'shake') return 'animate-vibe-shake';
        if (anim === 'pop' || anim === 'bounce') return 'animate-vibe-pop';
        if (anim === 'wobble') return 'animate-vibe-wobble';
        return 'animate-vibe-' + anim;
    },

    runEntryMotion(el, alert) {
        if (!el || !this.shouldUseWaapiEntry(alert)) return;
        let anim = alert.animation !== undefined ? alert.animation : this.globalAnimation;
        const type = alert?.type || 'info';
        const isDanger = type === 'danger' || type === 'error' || type === 'destructive' || type === 'confirm';
        el.classList.add('vibe-motion-managed');
        const halo = el.previousElementSibling;
        if (halo?.classList?.contains('vibe-alert-ambient-halo') && anim !== 'shake' && anim !== 'wiggle' && anim !== 'wobble') {
            window.VibeMotion.play(halo, { opacity: [0.001, 1] }, { duration: 0.28, ease: window.VibeMotion.EASE.outExpo });
        }
        let ctrl = null;
        if (anim === true || anim === 'auto') {
            if (isDanger) {
                ctrl = window.VibeMotion.play(el, { opacity: [0.001, 1], scale: [0.94, 1], x: [0, -5, 5, -3, 3, 0] }, { duration: 0.36, ease: window.VibeMotion.EASE.outQuart });
            } else {
                ctrl = window.VibeMotion.play(el, { opacity: [0.001, 1], scale: [0.94, 1], y: [8, 0] }, { ...window.VibeMotion.SPRING.snappy });
            }
        } else if (anim === 'fade-up') {
            ctrl = window.VibeMotion.play(el, { opacity: [0.001, 1], scale: [0.96, 1], y: [10, 0] }, { ...window.VibeMotion.SPRING.snappy });
        } else {
            ctrl = window.VibeMotion.preset(anim === 'bounce' ? 'pop' : anim, el);
        }
        if (ctrl?.finished) {
            Promise.resolve(ctrl.finished).catch(() => {}).finally(() => {
                alert.isEntering = false;
                if (alert._enterTimer) {
                    clearTimeout(alert._enterTimer);
                    alert._enterTimer = null;
                }
            });
        }
    },

    popAlert(alert) {
        if (alert._enterTimer) {
            clearTimeout(alert._enterTimer);
            alert._enterTimer = null;
        }
        alert.isEntering = false;
        alert.isPopping = true;
        let el = document.getElementById('vibe-alert-' + alert.id);
        if (el) {
            if (el._vibeDismissPopTimer) {
                clearTimeout(el._vibeDismissPopTimer);
            }
            el.classList.remove('animate-vibe-dismiss-pop', 'animate-vibe-shake', 'animate-vibe-pop', 'animate-vibe-bounce', 'animate-vibe-wobble', 'animate-vibe-fade-up');
            const useWaapiPop = Boolean(
                window.VibeMotion &&
                !window.VibeMotion.isReducedMotion() &&
                typeof Element !== 'undefined' &&
                typeof Element.prototype?.animate === 'function'
            );
            if (useWaapiPop) {
                const type = alert?.type || 'info';
                const isDanger = type === 'danger' || type === 'error' || type === 'destructive';
                window.VibeMotion.play(
                    el,
                    isDanger ? { scale: [1, 1.02, 0.99, 1], x: [0, -5, 5, -3, 3, 0] } : { scale: [1, 1.03, 0.99, 1] },
                    { duration: 0.28, ease: window.VibeMotion.EASE.outQuart },
                );
            } else {
                void el.offsetWidth;
                el.classList.add('animate-vibe-dismiss-pop');
            }
            el._vibeDismissPopTimer = setTimeout(() => {
                el.classList.remove('animate-vibe-dismiss-pop');
                el._vibeDismissPopTimer = null;
                alert.isPopping = false;
            }, 450);
        } else {
            alert.isPopping = false;
        }
    },

    add(alert) {
        if (alert.type === 'confirm' && this.alerts.some(a => a.type === 'confirm')) {
            const alreadyQueued = alert.id && this.queuedConfirmAlerts.some(a => a.id === alert.id);
            if (!alreadyQueued) {
                this.queuedConfirmAlerts.push({ ...alert });
            }
            return;
        }

        let existing = this.alerts.find(a => (alert.id && a.id === alert.id) || (a.title === alert.title && a.message === alert.message && a.type === alert.type));
        if (existing) {
            let s = alert.sound !== undefined ? this.resolveSound(alert.sound, alert.type || existing.type) : (existing.sound !== undefined ? existing.sound : this.resolveSound(undefined, alert.type || existing.type));
            this.playSound({ sound: s, type: alert.type || existing.type || 'info' });
            this.startTimer(existing);
            return;
        }

        let id = alert.id ? alert.id : (Date.now() + Math.random().toString(36).substr(2, 9));
        alert.id = id;

        if (alert.type === 'confirm') {
            alert.timeout = false;
            alert.position = alert.position || 'center';
            alert.blocking = alert.blocking !== undefined ? alert.blocking : true;
        }

        if (alert.blur === undefined && this.globalBlur !== undefined) {
            alert.blur = this.globalBlur;
        }

        if (alert.blocking === undefined) {
            let b = alert.blur !== undefined ? alert.blur : this.globalBlur;
            alert.blocking = (b !== false && b !== 'none' && b !== 'false' && b !== null && b !== undefined && b !== '');
        }

        if (alert.confirmButton !== undefined) {
            if (typeof alert.confirmButton === 'string') alert.confirmButton = { text: alert.confirmButton };
        } else if (alert.primaryAction !== undefined || alert.primaryCallback !== undefined) {
            alert.confirmButton = { text: alert.primaryAction, action: alert.primaryCallback };
        } else if (alert.type === 'confirm') {
            alert.confirmButton = { text: '{{ __('vibe/alert.confirm') }}' };
        } else {
            alert.confirmButton = { text: '{{ __('vibe/alert.close') }}' };
        }

        if (alert.closeButton !== undefined) {
            if (typeof alert.closeButton === 'string') alert.closeButton = { text: alert.closeButton };
        } else if (alert.secondaryAction !== undefined || alert.secondaryCallback !== undefined) {
            alert.closeButton = { text: alert.secondaryAction, action: alert.secondaryCallback };
        } else if (alert.type === 'confirm') {
            alert.closeButton = { text: '{{ __('vibe/alert.cancel') }}' };
        }

        let s = this.resolveSound(alert.sound, alert.type || 'info');

        let item = { ...alert, id, timer: null, hover: false, sound: s, ready: false, isEntering: true, isPopping: false, _enterTimer: null };

        if (this.alerts.length === 0 && typeof document !== 'undefined') {
            this._previousFocus = document.activeElement;
        }

        this.alerts.push(item);
        let reactiveItem = this.alerts[this.alerts.length - 1];
        this.startTimer(reactiveItem);
        this.playSound(reactiveItem);
        reactiveItem._enterTimer = setTimeout(() => {
            reactiveItem.isEntering = false;
            reactiveItem._enterTimer = null;
        }, 750);
        setTimeout(() => { reactiveItem.ready = true; }, 80);

        if (this.shouldPersist(reactiveItem) && !reactiveItem.fromStorage) {
            this.saveToStorage(reactiveItem, 'open');
        }
    },

    canCloseOutside(alert) {
        if (!alert) return false;
        if (alert.closeOnOutside !== undefined) {
            return !!alert.closeOnOutside;
        }
        if (this.globalCloseOnOutside !== null && this.globalCloseOnOutside !== undefined) {
            return !!this.globalCloseOnOutside;
        }
        return alert.type !== 'confirm';
    },

    closeOutsideAlerts() {
        this.alerts.slice().forEach(a => {
            if (a.ready && this.canCloseOutside(a)) {
                this.handleClose(a);
            } else if (a.ready && !this.canCloseOutside(a)) {
                this.popAlert(a);
            }
        });
    },

    resolveSound(rawSound, type = 'info') {
        if (window.VibeCore?.resolveAudio) {
            return window.VibeCore.resolveAudio(rawSound, this.globalSound, type);
        }
        const normalizedType = String(type || 'info').toLowerCase();
        let s = rawSound !== undefined ? rawSound : this.globalSound;
        if (s && typeof s === 'object' && !Array.isArray(s)) {
            s = Object.prototype.hasOwnProperty.call(s, normalizedType) ? s[normalizedType] : s.default;
        }
        if (s === 'true' || s === '1' || s === 1) return true;
        if (!s || s === 'false' || s === '0' || s === 'none' || s === 'null') return false;
        return s;
    },

    playSound(alert) {
        if (!alert || !alert.sound) return;
        if (window.VibeCore) {
            window.VibeCore.playAudio(alert.sound, { type: alert.type || 'info', channel: 'alert' });
            return;
        }
        if (typeof alert.sound === 'string' && (/^(https?:\/\/|\/|\.\/|\.\.\/|data:audio\/|blob:)/i.test(alert.sound) || /\.(mp3|wav|ogg|oga|m4a|aac|flac|webm)(\?.*)?$/i.test(alert.sound))) {
            try {
                new Audio(alert.sound).play()?.catch((e) => console.warn('Audio play failed:', e));
            } catch (e) {
                console.warn('Audio play failed:', e);
            }
        }
    },
    startTimer(alert) {
        if (alert.timer) {
            clearTimeout(alert.timer);
            alert.timer = null;
        }
        if (alert.timeout !== false && (alert.timeout || {{ $timeout }})) {
            let duration = alert.timeout || {{ $timeout }};
            alert.timer = setTimeout(() => {
                if (!alert.hover) {
                    this.remove(alert.id);
                }
            }, duration);
        }
    },
    pauseTimer(alert) {
        alert.hover = true;
        if (alert.timer) {
            clearTimeout(alert.timer);
        }
    },
    resumeTimer(alert) {
        alert.hover = false;
        this.startTimer(alert);
    },
    shouldPersist(alert) {
        if (!alert) return false;
        if (alert.persist !== undefined) {
            return alert.persist !== false && alert.persist !== 'false' && alert.persist !== 'none';
        }
        return !!this.globalPersist && !!alert.id;
    },

    getAlertPersistId(alert) {
        if (!alert) return null;
        if (typeof alert.persist === 'string' && alert.persist !== 'local' && alert.persist !== 'session') {
            return alert.persist;
        }
        return alert.id || null;
    },

    serializeAlert(alert) {
        let clean = {
            id: alert.id,
            type: alert.type || 'info',
            title: alert.title || null,
            message: alert.message || '',
            position: alert.position || null,
            align: alert.align || null,
            timeout: alert.timeout !== undefined ? alert.timeout : false,
            blur: alert.blur !== undefined ? alert.blur : null,
            blocking: alert.blocking !== undefined ? alert.blocking : null,
            closeOnOutside: alert.closeOnOutside !== undefined ? alert.closeOnOutside : null,
            buttonLayout: alert.buttonLayout || null,
            persist: alert.persist !== undefined ? alert.persist : true,
            animation: alert.animation !== undefined ? alert.animation : null,
        };
        if (alert.confirmButton) {
            clean.confirmButton = typeof alert.confirmButton === 'string'
                ? { text: alert.confirmButton }
                : { text: alert.confirmButton.text, class: alert.confirmButton.class };
        }
        if (alert.closeButton) {
            clean.closeButton = typeof alert.closeButton === 'string'
                ? { text: alert.closeButton }
                : { text: alert.closeButton.text, class: alert.closeButton.class };
        }
        return clean;
    },

    saveToStorage(alert, status = 'open') {
        if (!this.shouldPersist(alert)) return;
        let alertId = this.getAlertPersistId(alert);
        if (!alertId) return;

        let key = '{{ config('vibe.prefix', 'vibe') }}-alert';
        let storage = (alert.persist === 'session' || alert.persistType === 'session') ? window.sessionStorage : window.localStorage;
        let stored = storage.getItem(key);
        let data = [];
        if (stored) {
            try {
                let parsed = JSON.parse(stored);
                if (Array.isArray(parsed)) {
                    data = parsed;
                }
            } catch (e) {}
        }

        let index = data.findIndex(i => i.id === alertId);
        let newItem = {
            id: alertId,
            status: status,
            payload: this.serializeAlert(alert),
            timestamp: Date.now()
        };

        if (index !== -1) {
            data[index] = newItem;
        } else {
            data.push(newItem);
        }

        storage.setItem(key, JSON.stringify(data));
    },

    restorePreviousFocus() {
        const prev = this._previousFocus;
        this._previousFocus = null;
        if (prev && typeof prev.focus === 'function' && prev.isConnected) {
            this.$nextTick(() => {
                if (prev.isConnected) prev.focus({ preventScroll: true });
            });
        }
    },

    remove(id) {
        let item = this.alerts.find(a => a.id === id);
        if (item) {
            if (item.timer) clearTimeout(item.timer);
            if (item._enterTimer) clearTimeout(item._enterTimer);
            this.saveToStorage(item, 'closed');
        }
        this.alerts = this.alerts.filter(a => a.id !== id);
        if (!this.alerts.some(a => a.type === 'confirm') && this.queuedConfirmAlerts.length > 0) {
            const nextConfirm = this.queuedConfirmAlerts.shift();
            if (nextConfirm) {
                this.$nextTick(() => this.add(nextConfirm));
                return;
            }
        }
        if (this.alerts.length === 0 && this.queuedConfirmAlerts.length === 0) {
            this.restorePreviousFocus();
        }
    },
    handleClose(alert) {
        const action = alert?.closeButton?.action;
        this.remove(alert.id);
        if (action) {
            this.executeCallback(action);
        }
    },
    handleConfirm(alert) {
        const action = alert?.confirmButton?.action;
        this.remove(alert.id);
        if (action) {
            this.executeCallback(action);
        }
    },
    executeCallback(cb) {
        try {
            if (window.VibeCore) {
                window.VibeCore.evalCallback(cb);
                return;
            }
            if (typeof cb === 'function') {
                cb();
            } else if (typeof cb === 'string') {
                if (cb.trim().startsWith('function') || cb.includes('=>')) {
                    (new Function('return (' + cb + ')'))()();
                } else {
                    (new Function(cb))();
                }
            }
        } catch (e) {
            console.error('Error executing alert callback:', e);
        }
    }
}" @keydown.escape.window="
        if (!$event.defaultPrevented && alerts.length > 0) {
            let top = alerts[alerts.length - 1];
            if (top.ready) {
                if (top.type === 'confirm' || canCloseOutside(top)) handleClose(top);
                else popAlert(top);
            }
        }
    " @keydown.enter.window="
        if (!$event.defaultPrevented && alerts.length > 0 && !($event.target && $event.target.closest && $event.target.closest('button, a, input, textarea, select, [contenteditable=&quot;true&quot;]'))) {
            let top = alerts[alerts.length - 1];
            if (top.ready && top.confirmButton) {
                $event.preventDefault();
                handleConfirm(top);
            }
        }
    " x-on:alert.window="
        let d = $event.detail;
        let payload = Array.isArray(d) ? d[0] : (typeof d === 'object' && d !== null ? d : {message: d, type: 'info'});
        add(payload);
    " x-on:close-alert.window="
        let d = $event.detail;
        let t = Array.isArray(d) ? d[0] : (typeof d === 'object' && d !== null ? Object.values(d)[0] : d);
        if (!t || t === '*') {
            alerts.forEach(item => {
                if (item.timer) clearTimeout(item.timer);
                saveToStorage(item, 'closed');
            });
            alerts = [];
            queuedConfirmAlerts = [];
            restorePreviousFocus();
        } else {
            queuedConfirmAlerts = queuedConfirmAlerts.filter(a => a.id !== t);
            remove(t);
        }
    " wire:ignore class="vibe-alert-root fixed inset-0 z-100 flex pointer-events-none" id="vibe-alert-container" :class="getPositionClasses()">
    @php
        $sessionAlerts = [];
        if (session()->has('alert_success')) {
            $sessionAlerts[] = ['type' => 'success', 'message' => session('alert_success'), 'title' => __('vibe/alert.success')];
        } elseif (session()->has('success')) {
            $sessionAlerts[] = ['type' => 'success', 'message' => session('success'), 'title' => __('vibe/alert.success')];
        }
        if (session()->has('alert_error')) {
            $sessionAlerts[] = ['type' => 'error', 'message' => session('alert_error'), 'title' => __('vibe/alert.error')];
        } elseif (session()->has('error')) {
            $sessionAlerts[] = ['type' => 'error', 'message' => session('error'), 'title' => __('vibe/alert.error')];
        }
        if (session()->has('alert_warning')) {
            $sessionAlerts[] = ['type' => 'warning', 'message' => session('alert_warning'), 'title' => __('vibe/alert.warning')];
        } elseif (session()->has('warning')) {
            $sessionAlerts[] = ['type' => 'warning', 'message' => session('warning'), 'title' => __('vibe/alert.warning')];
        }
        if (session()->has('alert_info')) {
            $sessionAlerts[] = ['type' => 'info', 'message' => session('alert_info'), 'title' => __('vibe/alert.info')];
        } elseif (session()->has('info')) {
            $sessionAlerts[] = ['type' => 'info', 'message' => session('info'), 'title' => __('vibe/alert.info')];
        }
    @endphp
    @if ($sessionAlerts !== [])
        <div
            class="hidden"
            data-flashes="{{ json_encode($sessionAlerts, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) }}"
            x-init="try { JSON.parse($el.dataset.flashes || '[]').forEach(item => add(item)); } catch (e) {}"
        ></div>
    @endif

    <!-- Backdrop -->
    <div x-show="hasBackdrop()" x-transition:enter="transition-opacity ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="vibe-alert-backdrop fixed inset-0 bg-black/40 pointer-events-auto transition-opacity duration-200" :class="getBackdropBlurClass()" @click="closeOutsideAlerts()" style="display: none; z-index: -1;"></div>


    <div class="w-full max-w-88 sm:max-w-md flex flex-col gap-4 pointer-events-none">
        <template x-for="alert in alerts" :key="alert.id">
            <div class="relative w-full isolate pointer-events-none" :class="['pos-' + (alert.position || globalPosition)]">
                <div aria-hidden="true" x-show="isCenterAmbient(alert)" class="vibe-alert-ambient-halo pointer-events-none" :class="'vibe-alert-' + normalizeAlertType(alert)"></div>
                <div :id="'vibe-alert-' + alert.id" role="alertdialog" aria-modal="true" x-bind:aria-modal="alert.blocking === false ? 'false' : 'true'" tabindex="-1" :aria-labelledby="'vibe-alert-title-' + alert.id" :aria-describedby="'vibe-alert-desc-' + alert.id" x-init="runEntryMotion($el, alert); $nextTick(() => { if (alert.type === 'confirm') $el.focus({ preventScroll: true }); })" :class="[getAnimationClass(alert), getAmbientClasses(alert), { 'shadow-2xl': !isBlurEnabled(alert) }]" @animationend="if ($event.target === $el && !($event.animationName === 'vibe-dismiss-pop' && alert.isPopping)) { if (alert._enterTimer) { clearTimeout(alert._enterTimer); alert._enterTimer = null; } alert.isEntering = false; }" @mouseenter="pauseTimer(alert)" @mouseleave="resumeTimer(alert)" @focusin="pauseTimer(alert)" @focusout="if (!$el.contains($event.relatedTarget)) resumeTimer(alert)" @click.outside="if (alert.ready) { if (canCloseOutside(alert)) { handleClose(alert); } else { popAlert(alert); } }" class="vibe-alert relative w-full bg-card text-card-foreground select-none flex flex-col overflow-hidden border border-border pointer-events-auto focus:outline-none focus-visible:outline-none">
                <div class="p-5 sm:p-6 flex flex-col" :class="getAlignClasses(alert)">
                    <div class="inline-flex items-center justify-center mb-3.5 shrink-0 [&>svg]:size-9" :class="getIconTypeClass(alert)" x-html="alert.icon || getAlertIcon(alert)"></div>
                    <h3 :id="'vibe-alert-title-' + alert.id" class="text-lg font-bold text-foreground tracking-tight" x-text="alert.title || getDefaultTitle(alert)"></h3>
                    <p :id="'vibe-alert-desc-' + alert.id" class="mt-1.5 text-sm text-muted-foreground leading-relaxed" x-text="alert.message"></p>
                </div>

                <!-- Footer -->
                <div class="px-5 pb-5 sm:px-6 sm:pb-6 flex w-full" :class="{
                    'flex-col-reverse gap-2.5': alert.buttonLayout === 'col',
                    'flex-row gap-2.5 sm:gap-3': alert.buttonLayout === 'row' || (!alert.buttonLayout && (alert.align || globalAlign) === 'center'),
                    'justify-end gap-2.5 sm:gap-3': !alert.buttonLayout && (alert.align || globalAlign) !== 'center',
                }">

                    <vibe:button variant="secondary" size="md" vibe:alert:cancel="true" class="vibe-alert-cancel" x-show="alert.closeButton" @click="handleClose(alert)" x-bind:class="[
                        (alert.closeButton && alert.closeButton.class) ? alert.closeButton.class : '',
                        (alert.closeButton && alert.closeButton.class && alert.closeButton.class.includes('bg-transparent')) ? 'bg-transparent! border-transparent! shadow-none!' : '',
                        (alert.buttonLayout === 'col' && alert.closeButton && alert.closeButton.class && alert.closeButton.class.includes('bg-transparent')) ?
                        'w-full h-10 text-sm font-medium text-muted-foreground' :
                        (alert.buttonLayout === 'col' ? 'w-full h-12! text-sm sm:text-base font-semibold' : 'h-9 px-4 text-sm font-medium'),
                        (alert.buttonLayout === 'col' || alert.buttonLayout === 'row' || (!alert.buttonLayout && (alert.align || globalAlign) === 'center')) ? 'flex-1' : ''
                    ]">
                        <span x-text="alert.closeButton ? alert.closeButton.text : ''"></span>
                    </vibe:button>

                    <vibe:button variant="primary" size="md" vibe:alert:confirm="true" class="vibe-alert-confirm" x-show="alert.confirmButton" @click="handleConfirm(alert)" x-bind:class="[
                        (alert.destructive === true || (alert.confirmButton && alert.confirmButton.variant === 'destructive')) ? 'bg-destructive text-destructive-foreground hover:bg-destructive/90' : '',
                        (alert.confirmButton && alert.confirmButton.class) ? alert.confirmButton.class : '',
                        alert.buttonLayout === 'col' ? 'w-full h-12! text-sm sm:text-base font-semibold' : 'h-9 px-4 text-sm font-medium',
                        (alert.buttonLayout === 'col' || alert.buttonLayout === 'row' || (!alert.buttonLayout && (alert.align || globalAlign) === 'center')) ? 'flex-1' : ''
                    ]">
                        <span x-text="alert.confirmButton ? alert.confirmButton.text : ''"></span>
                    </vibe:button>
                </div>
                </div>
            </div>
        </template>
    </div>
</div>

<script data-navigate-once="true">
    if (typeof window.vibeAlert === 'undefined') {
        window.vibeAlert = function(payload) {
            if (typeof payload === 'string') {
                payload = {
                    message: payload,
                    type: 'info'
                };
            }

            let fired = false;
            let dispatchEvent = () => {
                if (fired) return;
                fired = true;
                window.dispatchEvent(new CustomEvent('alert', {
                    detail: payload
                }));
            };

            if (document.readyState === 'loading') {
                document.addEventListener('alpine:initialized', dispatchEvent, { once: true });
                // Fallback for non-Alpine/late-Alpine loads
                document.addEventListener('DOMContentLoaded', () => {
                    setTimeout(dispatchEvent, 150);
                }, { once: true });
            } else if (document.getElementById('vibe-alert-container')?._x_dataStack) {
                dispatchEvent();
            } else {
                // If DOM is ready, wait a tiny bit to ensure Alpine has mounted
                setTimeout(dispatchEvent, 50);
            }
        };

        window.vibeAlert.reset = function(id) {
            let key = '{{ config('vibe.prefix', 'vibe') }}-alert';
            [window.localStorage, window.sessionStorage].forEach(storage => {
                try {
                    if (!id) {
                        storage.removeItem(key);
                        return;
                    }
                    let stored = storage.getItem(key);
                    if (stored) {
                        let data = JSON.parse(stored);
                        if (Array.isArray(data)) {
                            data = data.filter(i => i.id !== id);
                            storage.setItem(key, JSON.stringify(data));
                        } else if (typeof data === 'object') {
                            delete data[id];
                            storage.setItem(key, JSON.stringify(data));
                        }
                    }
                } catch (e) {}
            });
        };
    }

    if (typeof window.vibeConfirmDelete === 'undefined') {
        window.vibeConfirmDelete = function(target, callback) {
            var options = {};
            var cb = callback;

            if (target instanceof Element) {
                options = {
                    title: target.getAttribute('vibe:confirm:title'),
                    message: target.getAttribute('vibe:confirm:message'),
                    confirmText: target.getAttribute('vibe:confirm:text'),
                    cancelText: target.getAttribute('vibe:confirm:cancel')
                };
            } else if (typeof target === 'object' && target !== null) {
                options = target;
                cb = callback || target.callback;
            }

            if (typeof vibeAlert !== 'undefined') {
                vibeAlert({
                    type: 'confirm',
                    title: options.title,
                    message: options.message,
                    animation: options.animation !== undefined ? options.animation : 'pop',
                    confirmButton: {
                        text: options.confirmText,
                        class: 'bg-destructive text-destructive-foreground hover:bg-destructive/90',
                        action: cb
                    },
                    closeButton: {
                        text: options.cancelText
                    }
                });
            } else if (confirm(options.message)) {
                if (typeof cb === 'function') {
                    cb();
                }
            }
        };
    }
</script>
