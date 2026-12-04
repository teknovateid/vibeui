@blaze

@props([
    'position' => 'bottom-right',
    'timeout' => 2800,
    'sound' => null,
    'animation' => false,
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
        isCompact: {{ $isCompact ? 'true' : 'false' }},
        maxToasts: {{ $maxToasts }},
        dedupMs: {{ $dedupWindow }},
        expanded: false,
        hoverTimeout: null,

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
            success: 'bg-card/95 text-card-foreground border border-border/80',
            error: 'bg-card/95 text-card-foreground border border-destructive/30',
            danger: 'bg-card/95 text-card-foreground border border-destructive/30',
            destructive: 'bg-card/95 text-card-foreground border border-destructive/30',
            warning: 'bg-card/95 text-card-foreground border border-warning/30',
            info: 'bg-card/95 text-card-foreground border border-border/80'
        },
        iconClasses: {
            success: 'bg-success/15 text-success',
            error: 'bg-destructive/15 text-destructive',
            danger: 'bg-destructive/15 text-destructive',
            destructive: 'bg-destructive/15 text-destructive',
            warning: 'bg-warning/15 text-warning',
            info: 'bg-info/15 text-info'
        },

        icons: {
            success: `<svg class='size-4' fill='none' viewBox='0 0 24 24' stroke-width='2' stroke='currentColor' stroke-linecap='round' stroke-linejoin='round'><circle cx='12' cy='12' r='10' /><path d='m8.5 12.5 2 2 5-5' /></svg>`,
            error: `<svg class='size-4' fill='none' viewBox='0 0 24 24' stroke-width='2' stroke='currentColor' stroke-linecap='round' stroke-linejoin='round'><circle cx='12' cy='12' r='10' /><path d='m14.5 9.5-5 5m0-5 5 5' /></svg>`,
            danger: `<svg class='size-4' fill='none' viewBox='0 0 24 24' stroke-width='2' stroke='currentColor' stroke-linecap='round' stroke-linejoin='round'><circle cx='12' cy='12' r='10' /><path d='m14.5 9.5-5 5m0-5 5 5' /></svg>`,
            destructive: `<svg class='size-4' fill='none' viewBox='0 0 24 24' stroke-width='2' stroke='currentColor' stroke-linecap='round' stroke-linejoin='round'><circle cx='12' cy='12' r='10' /><path d='m14.5 9.5-5 5m0-5 5 5' /></svg>`,
            warning: `<svg class='size-4' fill='none' viewBox='0 0 24 24' stroke-width='2' stroke='currentColor' stroke-linecap='round' stroke-linejoin='round'><path d='M5.312 10.762C8.23 5.587 9.69 3 12 3c2.31 0 3.77 2.587 6.688 7.762l.364.644c2.425 4.3 3.638 6.45 2.542 8.022C20.498 21 17.786 21 12.364 21h-.728c-5.422 0-8.134 0-9.23-1.572-1.096-1.572.117-3.722 2.542-8.022l.364-.644Z' /><path d='M12 8v5M12 16h.01' /></svg>`,
            info: `<svg class='size-4' fill='none' viewBox='0 0 24 24' stroke-width='2' stroke='currentColor' stroke-linecap='round' stroke-linejoin='round'><circle cx='12' cy='12' r='10' /><path d='M12 7v6M12 16h.01' /></svg>`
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

        add(toast) {
            const normalized = this.normalizePayload(toast);
            if (!normalized || this.shouldSuppressToast(normalized)) {
                return;
            }

            let id = normalized.id || (Date.now() + Math.random().toString(36).slice(2, 11));

            let s = this.resolveSound(normalized.sound, normalized.type || 'info');

            let anim = normalized.animation !== undefined ? normalized.animation : this.globalAnimation;
            if (anim === 'false' || anim === '0' || anim === '') anim = false;

            let item = { ...normalized, id, timer: null, hover: false, sound: s, animation: anim };

            this.toasts.unshift(item);
            this.startTimer(item);
            this.playSound(item);

            while (this.toasts.length > this.maxToasts) {
                let oldest = this.toasts[this.toasts.length - 1];
                if (!oldest) break;
                this.remove(oldest.id);
            }
        },

        getAnimationClass(toast) {
            let anim = toast.animation;
            if (!anim || anim === false) return '';
            if (anim === true || anim === 'auto') {
                if (toast.type === 'error' || toast.type === 'destructive' || toast.type === 'danger') return 'animate-vibe-shake';
                if (toast.type === 'success') return 'animate-vibe-pop';
                if (toast.type === 'warning') return 'animate-vibe-pulse';
                return 'animate-vibe-pop';
            }
            const map = {
                shake: 'animate-vibe-shake',
                pop: 'animate-vibe-pop',
                bounce: 'animate-vibe-pop',
                pulse: 'animate-vibe-pulse',
                wobble: 'animate-vibe-wobble',
            };
            return map[anim] || '';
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
            const gap = 8;
            for (let i = 0; i < index; i++) {
                let t = this.toasts[i];
                let h = (t && this.heights[t.id]) ? this.heights[t.id] : (t && t.title ? 66 : 46);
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
    x-init="window.VibeCore?.preloadAudio?.(globalSound); $watch('toasts.length', () => syncPopover()); syncPopover();"
    popover="manual"
    role="region"
    aria-label="Notifications"
    x-on:toast.window="
        let d = $event.detail;
        let payload = Array.isArray(d) ? d[0] : (typeof d === 'object' && d !== null ? d : {message: d, type: 'info'});
        add(payload);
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
        class="relative w-full sm:w-85 flex flex-col items-center pointer-events-none"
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
                x-transition:enter="transition-all ease-out duration-250"
                x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition-all ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="vibe-toast absolute left-0 right-0 px-3.5 py-2.5 backdrop-blur-md shadow-lg pointer-events-auto flex gap-2.5 overflow-hidden"
                :class="[
                    typeClasses[toast.type] || typeClasses.info,
                    toast.title ? 'items-start' : 'items-center',
                    getActivePosition().includes('top') ? 'top-0 origin-top' : 'bottom-0 origin-bottom',
                    getAnimationClass(toast)
                ]"
                :style="`transform: ${getTransform(index)}; z-index: ${50 - index}; opacity: ${index > 2 && !expanded ? 0 : 1}; transition-property: transform, opacity; transition-duration: 250ms;`"
            >
                <!-- Ikon Status -->
                <div class="vibe-toast-icon shrink-0 size-7 rounded-lg flex items-center justify-center" :class="[iconClasses[toast.type] || iconClasses.info, toast.title ? 'mt-0.5' : '']">
                    <span x-html="toast.icon || icons[toast.type] || icons.info"></span>
                </div>

                <!-- Konten Ringkas -->
                <div class="flex-1 flex flex-col min-w-0">
                    <h4 class="text-[13px] font-semibold leading-snug text-foreground truncate" x-show="toast.title" x-text="toast.title"></h4>
                    <p
                        class="leading-snug line-clamp-2"
                        :class="toast.title ? 'text-xs text-muted-foreground mt-0.5' : 'text-[13px] font-medium text-foreground'"
                        x-text="toast.message"
                    ></p>
                </div>

                <!-- Tombol Close -->
                <button
                    type="button"
                    @click="remove(toast.id)"
                    aria-label="{{ __('vibe/toast.close') }}"
                    class="vibe-toast-close shrink-0 text-muted-foreground/60 hover:text-foreground p-1 -mr-1 rounded-lg hover:bg-muted transition-colors cursor-pointer"
                >
                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 5L5 19M19 19L5 5" />
                    </svg>
                </button>
            </div>
        </template>
    </div>
</div>

<script>
    if (typeof window.vibeToast === 'undefined') {
        window.vibeToast = function(payload, options = {}) {
            if (typeof payload === 'string') {
                payload = { ...(options && typeof options === 'object' ? options : {}), message: payload };
                if (!payload.type) payload.type = 'info';
            }

            let fired = false;
            let dispatchEvent = () => {
                if (fired) return;
                fired = true;
                window.dispatchEvent(new CustomEvent('toast', { detail: payload }));
            };

            if (document.readyState === 'loading') {
                document.addEventListener('alpine:initialized', () => setTimeout(dispatchEvent, 50));
                document.addEventListener('DOMContentLoaded', () => setTimeout(dispatchEvent, 150));
            } else if (document.querySelector('.vibe-toast-popover')?._x_dataStack) {
                dispatchEvent();
            } else {
                setTimeout(dispatchEvent, 50);
            }
        };
    }
</script>
