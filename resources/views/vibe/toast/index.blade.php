@blaze

@props([
    'position' => 'bottom-right',
    'timeout' => 2800,
    'sound' => null,
    'animation' => 'auto',
    'max' => 3,
    'dedupMs' => 1500,
    'compact' => true,
])

@php
    $maxToasts = max(1, (int) $max);
    $dedupWindow = max(0, (int) $dedupMs);
    $isCompact = filter_var($compact, FILTER_VALIDATE_BOOLEAN);
    $timeoutMs = max(500, (int) $timeout);
@endphp

<div
    x-data="{
        toasts: [],
        heights: {},
        recentSignatures: new Map(),
        globalPosition: @js($position),
        globalSound: @js(\Teknovate\VibeUi\Vibe::resolveSound('toast', $sound)),
        globalAnimation: @js($animation),
        actionsLabel: @js(__('vibe/toast.actions_available')),
        isCompact: {{ $isCompact ? 'true' : 'false' }},
        maxToasts: {{ $maxToasts }},
        dedupMs: {{ $dedupWindow }},
        expanded: false,
        hoverTimeout: null,
        previousFocus: null,

        redundantTitles: new Set([
            'berhasil',
            'berhasil!',
            'sukses',
            'sukses!',
            'tersimpan',
            'tersimpan!',
            'diperbarui',
            'dihapus',
            'info',
            'informasi',
            'pemberitahuan',
            'notifikasi',
            'status diperbarui',
            'pengaturan disimpan',
            'akses ditolak',
            'akses ditolak (403)',
            'akses dibatasi',
            'success',
            'success!',
            'saved',
            'updated',
            'deleted',
            'notice',
            'status updated',
            'settings saved',
            'access restricted',
        ]),

        typeClasses: {
            success: 'bg-card/95 text-card-foreground border border-success/30',
            error: 'bg-card/95 text-card-foreground border border-destructive/30',
            danger: 'bg-card/95 text-card-foreground border border-destructive/30',
            destructive: 'bg-card/95 text-card-foreground border border-destructive/30',
            warning: 'bg-card/95 text-card-foreground border border-warning/30',
            info: 'bg-card/95 text-card-foreground border border-info/30',
            loading: 'bg-card/95 text-card-foreground border border-primary/30'
        },
        iconClasses: {
            success: 'bg-success/15 text-success',
            error: 'bg-destructive/15 text-destructive',
            danger: 'bg-destructive/15 text-destructive',
            destructive: 'bg-destructive/15 text-destructive',
            warning: 'bg-warning/15 text-warning',
            info: 'bg-info/15 text-info',
            loading: 'bg-primary/15 text-primary'
        },

        icons: {
            success: `<svg aria-hidden='true' class='size-4.5' fill='none' viewBox='0 0 24 24' stroke-width='2' stroke='currentColor' stroke-linecap='round' stroke-linejoin='round'><circle cx='12' cy='12' r='10' /><path d='m8.5 12.5 2 2 5-5' /></svg>`,
            error: `<svg aria-hidden='true' class='size-4.5' fill='none' viewBox='0 0 24 24' stroke-width='2' stroke='currentColor' stroke-linecap='round' stroke-linejoin='round'><circle cx='12' cy='12' r='10' /><path d='m14.5 9.5-5 5m0-5 5 5' /></svg>`,
            danger: `<svg aria-hidden='true' class='size-4.5' fill='none' viewBox='0 0 24 24' stroke-width='2' stroke='currentColor' stroke-linecap='round' stroke-linejoin='round'><circle cx='12' cy='12' r='10' /><path d='m14.5 9.5-5 5m0-5 5 5' /></svg>`,
            destructive: `<svg aria-hidden='true' class='size-4.5' fill='none' viewBox='0 0 24 24' stroke-width='2' stroke='currentColor' stroke-linecap='round' stroke-linejoin='round'><circle cx='12' cy='12' r='10' /><path d='m14.5 9.5-5 5m0-5 5 5' /></svg>`,
            warning: `<svg aria-hidden='true' class='size-4.5' fill='none' viewBox='0 0 24 24' stroke-width='2' stroke='currentColor' stroke-linecap='round' stroke-linejoin='round'><path d='M5.312 10.762C8.23 5.587 9.69 3 12 3c2.31 0 3.77 2.587 6.688 7.762l.364.644c2.425 4.3 3.638 6.45 2.542 8.022C20.498 21 17.786 21 12.364 21h-.728c-5.422 0-8.134 0-9.23-1.572-1.096-1.572.117-3.722 2.542-8.022l.364-.644Z' /><line x1='12' y1='8.5' x2='12' y2='13.25' /><circle cx='12' cy='16.75' r='1.15' fill='currentColor' stroke='none' /></svg>`,
            info: `<svg aria-hidden='true' class='size-4.5' fill='none' viewBox='0 0 24 24' stroke-width='2' stroke='currentColor' stroke-linecap='round' stroke-linejoin='round'><circle cx='12' cy='12' r='10' /><line x1='12' y1='7.5' x2='12' y2='12.75' /><circle cx='12' cy='16.25' r='1.15' fill='currentColor' stroke='none' /></svg>`,
            loading: `<svg class='size-4.5 animate-spin' fill='none' viewBox='0 0 24 24' aria-hidden='true'><circle class='opacity-25' cx='12' cy='12' r='10' stroke='currentColor' stroke-width='3'></circle><path class='opacity-75' fill='currentColor' d='M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 0 1 4 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z'></path></svg>`
        },

        getActivePosition() {
            return this.toasts.length > 0 ? (this.toasts[0].position || this.globalPosition) : this.globalPosition;
        },

        getPositionClasses() {
            let pos = this.getActivePosition();
            const positions = {
                'top-right': 'top-0 left-0 right-0 bottom-auto sm:left-auto sm:right-0',
                'top-left': 'top-0 left-0 right-0 bottom-auto sm:right-auto sm:left-0',
                'bottom-right': 'bottom-0 left-0 right-0 top-auto sm:left-auto sm:right-0',
                'bottom-left': 'bottom-0 left-0 right-0 top-auto sm:right-auto sm:left-0',
                'top-center': 'top-0 left-0 right-0 bottom-auto sm:left-1/2 sm:right-auto sm:-translate-x-1/2',
                'bottom-center': 'bottom-0 left-0 right-0 top-auto sm:left-1/2 sm:right-auto sm:-translate-x-1/2',
            };
            return positions[pos] || positions['bottom-right'];
        },

        getMarginClasses() {
            let pos = this.getActivePosition();
            const margins = {
                'top-right': 'mt-3.5 sm:mt-5 sm:mr-5',
                'top-left': 'mt-3.5 sm:mt-5 sm:ml-5',
                'bottom-right': 'mb-3.5 sm:mb-5 sm:mr-5',
                'bottom-left': 'mb-3.5 sm:mb-5 sm:ml-5',
                'top-center': 'mt-3.5 sm:mt-5',
                'bottom-center': 'mb-3.5 sm:mb-5',
            };
            return margins[pos] || margins['bottom-right'];
        },

        cleanText(val) {
            return typeof val === 'string' ? val.replace(/\s+/g, ' ').trim() : '';
        },

        normalizePayload(raw) {
            if (typeof raw === 'string') {
                return { type: 'info', title: '', message: this.cleanText(raw) };
            }
            if (!raw || typeof raw !== 'object') {
                return null;
            }

            let title = this.cleanText(raw.title);
            let message = this.cleanText(raw.message);

            if (!message && title) {
                message = title;
                title = '';
            }

            if (title && message && title.toLowerCase() === message.toLowerCase()) {
                title = '';
            }

            if (this.isCompact && !raw.keepTitle && title && message && message.length <= 80 && this.redundantTitles.has(title.toLowerCase())) {
                title = '';
            }

            const rawType = raw.type || raw.variant || 'info';
            const isError = rawType === 'error' || rawType === 'danger' || rawType === 'destructive';
            if (this.isCompact && message.length > 115 && !isError) {
                message = `${message.slice(0, 112).trimEnd()}...`;
            }

            if (!message && !title) {
                return null;
            }

            return {
                ...raw,
                type: rawType,
                title,
                message,
            };
        },

        shouldSuppressToast(item) {
            if (item.fromBell) {
                const sheet = document.getElementById('notification-sheet');
                if (sheet && sheet.classList.contains('is-expanded')) {
                    return true;
                }
            }

            if (this.dedupMs > 0) {
                const now = Date.now();
                const sig = `${item.type || 'info'}|${item.title || ''}|${item.message || ''}`;
                const lastSeen = this.recentSignatures.get(sig);
                if (lastSeen && now - lastSeen < this.dedupMs) {
                    return true;
                }
                this.recentSignatures.set(sig, now);

                if (this.recentSignatures.size > 40) {
                    for (const [k, ts] of this.recentSignatures.entries()) {
                        if (now - ts > this.dedupMs) {
                            this.recentSignatures.delete(k);
                        }
                    }
                }
            }

            return false;
        },

        normalizeProgress(value) {
            if (value === true || value === 'indeterminate') return 'indeterminate';
            if (value === null || value === undefined || value === false || value === '') return null;
            const num = Number(value);
            if (!Number.isFinite(num)) return null;
            return Math.min(100, Math.max(0, Math.round(num)));
        },

        resolveTimeout(type, rawTimeout) {
            if (rawTimeout === false || rawTimeout === 0 || rawTimeout === 'false' || rawTimeout === '0') {
                return false;
            }
            if (rawTimeout !== undefined && rawTimeout !== null && rawTimeout !== '') {
                const parsed = Number(rawTimeout);
                return Number.isFinite(parsed) && parsed > 0 ? parsed : false;
            }
            return type === 'loading' ? false : {{ $timeoutMs }};
        },

        resolveItemSound(type, rawSound) {
            if (type === 'loading' && rawSound === undefined) {
                return false;
            }
            return this.resolveSound(rawSound, type || 'info');
        },

        progressClass(toast) {
            if (!toast) return '';
            if (toast.type === 'success') return 'is-success';
            if (toast.type === 'warning') return 'is-warning';
            if (toast.type === 'error' || toast.type === 'danger' || toast.type === 'destructive') return 'is-error';
            if (toast.type === 'info') return 'is-info';
            return '';
        },

        isSafeHref(h) {
            return typeof h === 'string' && h.trim() !== '' && !/^\s*(javascript|data|vbscript):/i.test(h);
        },

        actionClass(btn) {
            const base = 'vibe-toast-action inline-flex items-center justify-center gap-1.5 min-h-7.5 px-3 rounded-lg text-xs font-medium transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:opacity-50 disabled:pointer-events-none';
            const variants = {
                secondary: 'bg-secondary text-secondary-foreground border border-border hover:bg-secondary/80',
                primary: 'bg-primary text-primary-foreground hover:bg-primary/90',
                destructive: 'bg-destructive text-destructive-foreground hover:bg-destructive/90',
                ghost: 'text-muted-foreground hover:bg-muted hover:text-foreground',
            };
            const variantCls = variants[btn && btn.variant] || variants.secondary;
            return `${base} ${variantCls}${btn && btn.className ? ' ' + btn.className : ''}`;
        },

        normalizeActions(raw) {
            if (!raw || typeof raw !== 'object') return [];
            const list = [];
            const push = (entry, isCancel = false) => {
                if (!entry || list.length >= 3) return;
                if (typeof entry === 'string') {
                    const label = this.cleanText(entry);
                    if (label) list.push({ label, variant: isCancel ? 'ghost' : 'secondary' });
                    return;
                }
                if (typeof entry !== 'object') return;
                const label = this.cleanText(entry.label ?? entry.text);
                if (!label) return;
                list.push({ ...entry, label, variant: entry.variant || (isCancel ? 'ghost' : 'secondary') });
            };
            if (Array.isArray(raw.actions)) raw.actions.forEach(a => push(a, false));
            if (raw.action) push(raw.action, false);
            if (raw.cancel) push(raw.cancel, true);
            return list;
        },

        runAction(toast, btn, event) {
            if (!toast || !btn || btn.disabled) return;
            const ctx = {
                id: toast.id,
                dismiss: () => this.dismissByUser(toast.id),
                update: (patch) => this.update(toast.id, typeof patch === 'string' ? { message: patch } : patch),
            };
            const handler = btn.onClick ?? btn.action;
            try {
                if (typeof handler === 'function') handler(ctx, event);
                else if (typeof handler === 'string' && handler.trim() && window.VibeCore?.evalCallback) window.VibeCore.evalCallback(handler);
                if (btn.event) {
                    const detail = btn.payload !== undefined ? btn.payload : { id: toast.id };
                    window.dispatchEvent(new CustomEvent(btn.event, { detail }));
                    window.Livewire?.dispatch?.(btn.event, detail);
                }
            } catch (e) { console.error('Toast action failed:', e); }
            if (btn.dismissOnClick !== false) this.dismissByUser(toast.id);
        },

        announceToast(item) {
            if (!item || item.type === 'loading') return;
            let text = [item.title, item.message].filter(Boolean).join('. ');
            if (!text) return;
            if (item.actions && item.actions.length) {
                text += '. ' + this.actionsLabel;
            }
            if (typeof document === 'undefined' || typeof document.ariaNotify !== 'function') return;
            try {
                const priority = (item.type === 'error' || item.type === 'danger' || item.type === 'destructive') ? 'high' : 'normal';
                document.ariaNotify(text, { priority });
            } catch {}
        },

        add(toast) {
            if (toast && typeof toast === 'object' && toast.id && this.toasts.some(t => t.id === toast.id)) {
                this.update(toast.id, toast);
                return;
            }

            const normalized = this.normalizePayload(toast);
            if (!normalized || this.shouldSuppressToast(normalized)) {
                return;
            }

            let id = normalized.id || (Date.now() + Math.random().toString(36).slice(2, 11));
            let type = normalized.type || 'info';
            let actions = this.normalizeActions(normalized);
            let s = this.resolveItemSound(type, normalized.sound);
            let timeout = (normalized.timeout === undefined && actions.length > 0 && type !== 'loading')
                ? Math.max(5000, {{ $timeoutMs }})
                : this.resolveTimeout(type, normalized.timeout);
            let progress = this.normalizeProgress(normalized.progress);

            let anim = normalized.animation !== undefined ? normalized.animation : this.globalAnimation;
            if (anim === 'false' || anim === '0' || anim === '') anim = false;

            let item = { ...normalized, id, type, timeout, progress, actions, dismissible: normalized.dismissible !== false, timer: null, hover: false, sound: s, animation: anim };

            this.toasts.unshift(item);
            this.startTimer(item);
            this.playSound(item);
            this.announceToast(item);

            while (this.toasts.length > this.maxToasts) {
                let oldest = this.toasts[this.toasts.length - 1];
                if (!oldest) break;
                this.remove(oldest.id);
            }
        },

        update(id, patch = {}) {
            if (!id || !patch || typeof patch !== 'object') return;
            const idx = this.toasts.findIndex(t => t.id === id);
            if (idx === -1) return;

            const current = this.toasts[idx];
            this.pauseTimer(current);

            const nextType = patch.type || patch.variant || current.type || 'info';
            const typeChanged = nextType !== current.type;

            let nextTitle = patch.title !== undefined ? this.cleanText(patch.title) : current.title;
            let nextMessage = patch.message !== undefined ? this.cleanText(patch.message) : current.message;
            if (!nextMessage && nextTitle) {
                nextMessage = nextTitle;
                nextTitle = '';
            }
            if (nextTitle && nextMessage && nextTitle.toLowerCase() === nextMessage.toLowerCase()) {
                nextTitle = '';
            }
            const isError = nextType === 'error' || nextType === 'danger' || nextType === 'destructive';
            if (this.isCompact && nextMessage.length > 115 && !isError) {
                nextMessage = `${nextMessage.slice(0, 112).trimEnd()}...`;
            }

            const nextActions = (patch.action !== undefined || patch.actions !== undefined || patch.cancel !== undefined)
                ? this.normalizeActions(patch)
                : (current.actions || []);

            const nextTimeout = patch.timeout !== undefined
                ? this.resolveTimeout(nextType, patch.timeout)
                : (typeChanged
                    ? (nextActions.length > 0 && nextType !== 'loading' ? Math.max(5000, {{ $timeoutMs }}) : this.resolveTimeout(nextType, undefined))
                    : current.timeout);

            const nextProgress = patch.progress !== undefined
                ? this.normalizeProgress(patch.progress)
                : (typeChanged && nextType !== 'loading' ? null : current.progress);

            const shouldPlaySound = typeChanged || patch.sound !== undefined;
            const nextSound = shouldPlaySound
                ? this.resolveItemSound(nextType, patch.sound)
                : current.sound;

            let nextAnim = patch.animation !== undefined ? patch.animation : current.animation;
            if (nextAnim === 'false' || nextAnim === '0' || nextAnim === '') nextAnim = false;

            const nextIcon = patch.icon !== undefined ? patch.icon : (typeChanged ? undefined : current.icon);
            const nextDismissible = patch.dismissible !== undefined ? patch.dismissible !== false : (current.dismissible !== false);

            const updated = {
                ...current,
                ...patch,
                id,
                type: nextType,
                title: nextTitle,
                message: nextMessage,
                timeout: nextTimeout,
                progress: nextProgress,
                actions: nextActions,
                dismissible: nextDismissible,
                sound: nextSound,
                animation: nextAnim,
                icon: nextIcon,
                timer: null,
            };

            this.toasts.splice(idx, 1, updated);

            if (!this.expanded) {
                this.startTimer(updated);
            }
            if (shouldPlaySound) {
                this.playSound(updated);
            }
            if (nextType !== 'loading' && (typeChanged || nextTitle !== current.title || nextMessage !== current.message)) {
                this.announceToast(updated);
            }
        },

        getAnimationClass(toast) {
            let anim = toast.animation;
            if (!anim || anim === false || anim === 'false' || anim === 'none') return '';
            if (anim === true || anim === 'auto') {
                return 'animate-vibe-fade-up';
            }
            const map = {
                'fade-up': 'animate-vibe-fade-up',
                shake: 'animate-vibe-shake',
                pop: 'animate-vibe-pop',
                bounce: 'animate-vibe-pop',
                pulse: 'animate-vibe-pulse',
                wobble: 'animate-vibe-wobble',
            };
            return map[anim] || '';
        },

        runToastMotion(el, toast) {
            if (!el || !window.VibeMotion || window.VibeMotion.isReducedMotion()) return;
            const anim = toast?.animation;
            if (!anim || anim === false || anim === 'false' || anim === 'none') return;
            const isTop = this.getActivePosition().includes('top');
            let ctrl = null;
            if (anim === true || anim === 'auto' || anim === 'fade-up') {
                ctrl = window.VibeMotion.play(
                    el,
                    { opacity: [0, 1], y: [isTop ? -14 : 14, 0], scale: [0.95, 1] },
                    { ...window.VibeMotion.SPRING.snappy, keepTransform: true },
                );
            } else {
                ctrl = window.VibeMotion.preset(anim === 'bounce' ? 'pop' : anim, el, { keepTransform: true });
            }
            ctrl?.finished?.then?.(() => {
                if (!el.isConnected) return;
                const idx = this.toasts.indexOf(toast);
                if (idx >= 0) {
                    el.style.transform = this.getTransform(idx);
                }
            });
        },

        onFocusIn() {
            this.onMouseEnter();
        },

        onFocusOut(event) {
            if (!event.currentTarget?.contains(event.relatedTarget)) {
                this.onMouseLeave();
            }
        },

        syncPopover() {
            if (typeof this.$el?.showPopover !== 'function') return;
            if (this.toasts.length > 0) {
                try {
                    if (!this.$el.matches(':popover-open')) this.$el.showPopover();
                } catch {}
            } else {
                setTimeout(() => {
                    if (this.toasts.length === 0) {
                        try {
                            if (this.$el.matches(':popover-open')) this.$el.hidePopover();
                        } catch {}
                    }
                }, 180);
            }
        },

        resolveSound(rawSound, type = 'info') {
            if (window.VibeCore?.resolveAudio) {
                return window.VibeCore.resolveAudio(rawSound, this.globalSound, type);
            }
            const normalizedType = String(type || 'info').toLowerCase();
            let s = rawSound !== undefined ? rawSound : this.globalSound;
            if (s && typeof s === 'object' && !Array.isArray(s)) {
                if (Object.prototype.hasOwnProperty.call(s, normalizedType)) {
                    s = s[normalizedType];
                } else if ((normalizedType === 'danger' || normalizedType === 'destructive') && Object.prototype.hasOwnProperty.call(s, 'error')) {
                    s = s.error;
                } else {
                    s = s.default;
                }
            }
            if (s === 'true' || s === '1' || s === 1) return true;
            if (!s || s === 'false' || s === '0' || s === 'none' || s === 'null') return false;
            return s;
        },

        playSound(toast) {
            if (!toast || !toast.sound) return;
            if (window.VibeCore) {
                window.VibeCore.playAudio(toast.sound, { type: toast.type || 'info', channel: 'toast' });
                return;
            }
            if (typeof toast.sound === 'string' && (/^(https?:\/\/|\/|\.\/|\.\.\/|data:audio\/|blob:)/i.test(toast.sound) || /\.(mp3|wav|ogg|oga|m4a|aac|flac|webm)(\?.*)?$/i.test(toast.sound))) {
                try {
                    new Audio(toast.sound).play()?.catch((e) => console.warn('Audio play failed:', e));
                } catch (e) {
                    console.warn('Audio play failed:', e);
                }
            }
        },

        remove(id) {
            let t = this.toasts.find(t => t.id === id);
            if (t && t.timer) clearTimeout(t.timer);
            this.toasts = this.toasts.filter(t => t.id !== id);
            delete this.heights[id];
        },

        dismissByUser(id) {
            const idx = this.toasts.findIndex(t => t.id === id);
            const hadFocus = Boolean(typeof document !== 'undefined' && this.$el?.contains(document.activeElement));
            this.remove(id);
            if (!hadFocus) return;
            const restore = () => {
                const buttons = this.$el ? Array.from(this.$el.querySelectorAll('.vibe-toast-close')) : [];
                if (buttons.length > 0) {
                    const targetBtn = buttons[Math.min(Math.max(0, idx), buttons.length - 1)];
                    targetBtn?.focus?.({ preventScroll: true });
                    return;
                }
                const prev = this.previousFocus;
                this.previousFocus = null;
                if (prev && typeof prev.focus === 'function' && prev.isConnected) {
                    prev.focus({ preventScroll: true });
                }
            };
            if (typeof this.$nextTick === 'function') {
                this.$nextTick(restore);
            } else {
                restore();
            }
        },

        startTimer(toast) {
            if (toast.timeout !== false && (toast.timeout || {{ $timeoutMs }})) {
                let duration = toast.timeout || {{ $timeoutMs }};
                toast.timer = setTimeout(() => {
                    this.remove(toast.id);
                }, duration);
            }
        },

        pauseTimer(toast) {
            if (toast.timer) {
                clearTimeout(toast.timer);
                toast.timer = null;
            }
        },

        resumeTimer(toast) {
            this.startTimer(toast);
        },

        onMouseEnter() {
            if (this.hoverTimeout) {
                clearTimeout(this.hoverTimeout);
                this.hoverTimeout = null;
            }
            this.expanded = true;
            this.toasts.forEach(t => this.pauseTimer(t));
        },

        onMouseLeave() {
            this.hoverTimeout = setTimeout(() => {
                this.expanded = false;
                this.toasts.forEach(t => this.resumeTimer(t));
            }, 300);
        },

        updateHeight(id, height) {
            if (height > 0) {
                this.heights[id] = height;
            }
        },

        getExpandedOffset(index) {
            let offset = 0;
            const gap = 10;
            for (let i = 0; i < index; i++) {
                let t = this.toasts[i];
                let fallbackH = (t && t.title ? 82 : 60) + (t && t.actions && t.actions.length ? 42 : 0);
                let h = (t && this.heights[t.id]) ? this.heights[t.id] : fallbackH;
                offset += h + gap;
            }
            return offset;
        },

        getTransform(index) {
            let isTop = this.getActivePosition().includes('top');

            if (this.expanded) {
                let y = this.getExpandedOffset(index);
                return `translateY(${isTop ? y : -y}px) scale(1)`;
            }

            let scale = 1 - (index * 0.04);
            let y = index * 9;

            return `translateY(${isTop ? y : -y}px) scale(${scale})`;
        }
    }"
    x-init="
        window.VibeCore?.preloadAudio?.(globalSound);
        $el.addEventListener('focusin', (e) => { if (e.relatedTarget && !$el.contains(e.relatedTarget)) previousFocus = e.relatedTarget; });
        $watch('toasts.length', () => syncPopover());
        syncPopover();
    "
    popover="manual"
    role="region"
    aria-label="Notifications"
    x-on:toast.window="
        let d = $event.detail;
        let payload = Array.isArray(d) ? d[0] : (typeof d === 'object' && d !== null ? d : {message: d, type: 'info'});
        add(payload);
    "
    x-on:update-toast.window="
        let d = $event.detail;
        let payload = Array.isArray(d) ? d[0] : d;
        if (payload && typeof payload === 'object' && payload.id) {
            update(payload.id, payload);
        }
    "
    x-on:close-toast.window="
        let d = $event.detail;
        let t = Array.isArray(d) ? d[0] : (typeof d === 'object' && d !== null ? Object.values(d)[0] : d);
        if (!t || t === '*') {
            toasts.forEach(item => { if (item.timer) clearTimeout(item.timer); });
            toasts = [];
            heights = {};
        } else {
            remove(t);
        }
    "
    class="vibe-toast-popover fixed inset-auto z-100 flex flex-col pointer-events-none m-0 border-0 bg-transparent py-0 px-3.5 sm:px-0 w-full sm:w-fit overflow-visible"
    :class="[getPositionClasses(), getMarginClasses()]"
>
    @php
        $sessionToasts = [];
        if (session()->has('toast_success')) {
            $sessionToasts[] = ['type' => 'success', 'message' => session('toast_success'), 'title' => __('vibe/toast.success')];
        }
        if (session()->has('toast_error')) {
            $sessionToasts[] = ['type' => 'error', 'message' => session('toast_error'), 'title' => __('vibe/toast.error')];
        }
        if (session()->has('toast_warning')) {
            $sessionToasts[] = ['type' => 'warning', 'message' => session('toast_warning'), 'title' => __('vibe/toast.warning')];
        }
        if (session()->has('toast_info')) {
            $sessionToasts[] = ['type' => 'info', 'message' => session('toast_info'), 'title' => __('vibe/toast.info')];
        }
    @endphp
    @if ($sessionToasts !== [])
        <div
            class="hidden"
            data-flashes="{{ json_encode($sessionToasts, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) }}"
            x-init="try { JSON.parse($el.dataset.flashes || '[]').forEach(item => add(item)); } catch (e) {}"
        ></div>
    @endif

    <div
        class="relative w-full sm:w-100 flex flex-col items-center pointer-events-none"
        @mouseenter="onMouseEnter()"
        @mouseleave="onMouseLeave()"
        @focusin="onFocusIn()"
        @focusout="onFocusOut($event)"
    >
        <template x-for="(toast, index) in toasts" :key="toast.id">
            <div
                x-init="
                    $nextTick(() => {
                        updateHeight(toast.id, $el.offsetHeight);
                        runToastMotion($el, toast);
                    });
                    if (window.ResizeObserver) {
                        const ro = new ResizeObserver(() => {
                            if ($el) updateHeight(toast.id, $el.offsetHeight);
                        });
                        ro.observe($el);
                        if (typeof $cleanup === 'function') {
                            $cleanup(() => ro.disconnect());
                        }
                    }
                "
                role="status"
                aria-live="polite"
                aria-atomic="true"
                @keydown.escape.stop="dismissByUser(toast.id)"
                x-transition:enter="transition-all ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition-all ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 translate-y-2"
                class="vibe-toast absolute left-0 right-0 p-4 backdrop-blur-md pointer-events-auto flex gap-3.5 overflow-hidden"
                :class="[
                    typeClasses[toast.type] || typeClasses.info,
                    (toast.title || (toast.actions && toast.actions.length)) ? 'items-start' : 'items-center',
                    getActivePosition().includes('top') ? 'top-0 origin-top' : 'bottom-0 origin-bottom',
                    getAnimationClass(toast)
                ]"
                :style="`transform: ${getTransform(index)}; z-index: ${50 - index}; opacity: ${index > 2 && !expanded ? 0 : 1}; transition-property: transform, opacity; transition-duration: 250ms;`"
            >
                <!-- Ikon Status -->
                <div class="vibe-toast-icon shrink-0 size-9 rounded-xl flex items-center justify-center ring-1 ring-inset ring-current/15" :class="[iconClasses[toast.type] || iconClasses.info, (toast.title || (toast.actions && toast.actions.length)) ? 'mt-0.5' : '']">
                    <span x-html="toast.icon || icons[toast.type] || icons.info"></span>
                </div>

                <!-- Konten Ringkas -->
                <div class="flex-1 flex flex-col min-w-0">
                    <div class="flex items-center justify-between gap-2 min-w-0" x-show="toast.title">
                        <h4 class="text-sm font-semibold leading-snug text-foreground truncate" x-text="toast.title"></h4>
                        <span
                            x-show="typeof toast.progress === 'number'"
                            class="text-[11px] font-medium tabular-nums text-muted-foreground shrink-0"
                            x-text="`${toast.progress}%`"
                        ></span>
                    </div>
                    <div class="flex items-start justify-between gap-2 min-w-0" :class="toast.title ? 'mt-1' : ''">
                        <p
                            class="leading-relaxed line-clamp-3 min-w-0 flex-1"
                            :class="toast.title ? 'text-[13px] text-muted-foreground' : 'text-sm font-medium text-foreground'"
                            x-text="toast.message"
                        ></p>
                        <span
                            x-show="!toast.title && typeof toast.progress === 'number'"
                            class="text-[11px] font-medium tabular-nums text-muted-foreground shrink-0 mt-0.5"
                            x-text="`${toast.progress}%`"
                        ></span>
                    </div>
                    <template x-if="toast.progress !== null && toast.progress !== undefined">
                        <progress
                            class="vibe-toast-progress"
                            :class="progressClass(toast)"
                            max="100"
                            :value="typeof toast.progress === 'number' ? toast.progress : null"
                            :aria-label="toast.progressLabel || toast.title || toast.message || '{{ __('vibe/toast.loading') }}'"
                        ></progress>
                    </template>
                    <div class="vibe-toast-actions" x-show="toast.actions && toast.actions.length">
                        <template x-for="(btn, bi) in (toast.actions || [])" :key="bi">
                            <span class="contents">
                                <template x-if="isSafeHref(btn.href)">
                                    <a :href="btn.href" :target="btn.target || null" :rel="btn.target === '_blank' ? 'noopener noreferrer' : null" :class="actionClass(btn)" @click="runAction(toast, btn, $event)" x-text="btn.label"></a>
                                </template>
                                <template x-if="!isSafeHref(btn.href)">
                                    <button type="button" :disabled="btn.disabled" :class="actionClass(btn)" @click="runAction(toast, btn, $event)" x-text="btn.label"></button>
                                </template>
                            </span>
                        </template>
                    </div>
                </div>

                <!-- Tombol Close -->
                <button
                    type="button"
                    x-show="toast.dismissible !== false"
                    @click="dismissByUser(toast.id)"
                    aria-label="{{ __('vibe/toast.close') }}"
                    class="vibe-toast-close shrink-0 min-w-6 min-h-6 inline-flex items-center justify-center text-muted-foreground/60 hover:text-foreground p-1 -mr-1 rounded-lg hover:bg-muted transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                >
                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 5L5 19M19 19L5 5" />
                    </svg>
                </button>
            </div>
        </template>
    </div>
</div>

<script data-navigate-once="true">
    if (typeof window.vibeToast === 'undefined') {
        (() => {
            const genId = () => `vibe-toast-${Date.now().toString(36)}-${Math.random().toString(36).slice(2, 8)}`;

            const normalizeArgs = (msg, titleOrOpts, opts = {}) => {
                if (typeof msg === 'string') {
                    if (typeof titleOrOpts === 'object' && titleOrOpts !== null) {
                        return { ...titleOrOpts, message: msg };
                    }
                    return {
                        ...(opts && typeof opts === 'object' ? opts : {}),
                        ...(titleOrOpts ? { title: titleOrOpts } : {}),
                        message: msg,
                    };
                }
                const base = msg && typeof msg === 'object' ? { ...msg } : {};
                return typeof titleOrOpts === 'object' && titleOrOpts !== null ? { ...base, ...titleOrOpts } : base;
            };

            const emitToastEvent = (eventName, detail) => {
                let fired = false;
                const dispatchEvent = () => {
                    if (fired) return;
                    fired = true;
                    window.dispatchEvent(new CustomEvent(eventName, { detail }));
                };

                if (document.readyState === 'loading') {
                    document.addEventListener('alpine:initialized', () => setTimeout(dispatchEvent, 50), { once: true });
                    document.addEventListener('DOMContentLoaded', () => setTimeout(dispatchEvent, 150), { once: true });
                } else if (document.querySelector('.vibe-toast-popover')?._x_dataStack) {
                    dispatchEvent();
                } else {
                    setTimeout(dispatchEvent, 50);
                }
            };

            const makeHandle = (id) => ({
                id,
                update(next = {}) {
                    const patch = typeof next === 'string' ? { message: next } : (next && typeof next === 'object' ? { ...next } : {});
                    emitToastEvent('update-toast', { ...patch, id });
                    return this;
                },
                progress(progress, message, extra = {}) {
                    const patch = typeof message === 'object' && message !== null
                        ? { ...message, progress }
                        : { progress, ...(message !== undefined ? { message } : {}), ...(extra && typeof extra === 'object' ? extra : {}) };
                    emitToastEvent('update-toast', { ...patch, id });
                    return this;
                },
                loading(msg, titleOrOpts, opts) {
                    emitToastEvent('update-toast', { ...normalizeArgs(msg, titleOrOpts, opts), id, type: 'loading' });
                    return this;
                },
                success(msg, titleOrOpts, opts) {
                    emitToastEvent('update-toast', { ...normalizeArgs(msg, titleOrOpts, opts), id, type: 'success' });
                    return this;
                },
                error(msg, titleOrOpts, opts) {
                    emitToastEvent('update-toast', { ...normalizeArgs(msg, titleOrOpts, opts), id, type: 'error' });
                    return this;
                },
                warning(msg, titleOrOpts, opts) {
                    emitToastEvent('update-toast', { ...normalizeArgs(msg, titleOrOpts, opts), id, type: 'warning' });
                    return this;
                },
                info(msg, titleOrOpts, opts) {
                    emitToastEvent('update-toast', { ...normalizeArgs(msg, titleOrOpts, opts), id, type: 'info' });
                    return this;
                },
                close() {
                    emitToastEvent('close-toast', id);
                },
            });

            const resolveOutcomePayload = (entry, value, fallbackMsg) => {
                const resolved = typeof entry === 'function' ? entry(value) : entry;
                if (typeof resolved === 'string') return { message: resolved };
                if (resolved && typeof resolved === 'object') return { ...resolved };
                return { message: fallbackMsg };
            };

            window.vibeToast = Object.assign(function(payload, options = {}) {
                if (typeof payload === 'string') {
                    payload = { ...(options && typeof options === 'object' ? options : {}), message: payload };
                    if (!payload.type) payload.type = 'info';
                } else {
                    payload = payload && typeof payload === 'object' ? { ...payload } : {};
                }
                if (!payload.id) payload.id = genId();
                emitToastEvent('toast', payload);
                return makeHandle(payload.id);
            }, {
                loading: (msg, titleOrOpts, opts) => window.vibeToast({ ...normalizeArgs(msg, titleOrOpts, opts), type: 'loading' }),
                success: (msg, titleOrOpts, opts) => window.vibeToast({ ...normalizeArgs(msg, titleOrOpts, opts), type: 'success' }),
                error: (msg, titleOrOpts, opts) => window.vibeToast({ ...normalizeArgs(msg, titleOrOpts, opts), type: 'error' }),
                warning: (msg, titleOrOpts, opts) => window.vibeToast({ ...normalizeArgs(msg, titleOrOpts, opts), type: 'warning' }),
                info: (msg, titleOrOpts, opts) => window.vibeToast({ ...normalizeArgs(msg, titleOrOpts, opts), type: 'info' }),
                update: (id, next = {}) => makeHandle(id).update(next),
                close: (id) => emitToastEvent('close-toast', id),
                promise: (promiseOrFn, messages = {}, opts = {}) => {
                    const loadingPayload = typeof messages.loading === 'string'
                        ? { message: messages.loading }
                        : (messages.loading && typeof messages.loading === 'object' ? { ...messages.loading } : { message: @js(__('vibe/toast.loading')) });
                    const handle = window.vibeToast.loading({ ...(opts && typeof opts === 'object' ? opts : {}), ...loadingPayload });
                    const promise = typeof promiseOrFn === 'function' ? promiseOrFn(handle) : promiseOrFn;
                    return Promise.resolve(promise).then(
                        (res) => {
                            handle.success(resolveOutcomePayload(messages.success, res, @js(__('vibe/toast.success'))));
                            return res;
                        },
                        (err) => {
                            handle.error(resolveOutcomePayload(messages.error, err, err?.message || @js(__('vibe/toast.error'))));
                            throw err;
                        }
                    );
                },
            });
        })();
    }
</script>
