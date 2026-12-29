@blaze

@props([
    'id' => null,
    'persist' => false,
    'dismissible' => true,
    'dismissibleButton' => true,
    'show' => false,
    'position' => 'center',
    'maxWidth' => '2xl',
    'size' => null,
    'teleport' => true,
    'variant' => 'default',
    'animation' => 'fade-up',
    'containerClass' => null,
    'backdropClass' => null,
])

@php
    $modalId = $id ?? uniqid('modal-');
    $effectiveMaxWidth = $size ?? $maxWidth;

    $positionClasses = match ($position) {
        'top' => 'mt-16 sm:mt-24 mb-auto mx-auto',
        'center' => 'm-auto',
        'bottom' => 'mt-auto mb-16 sm:mb-24 mx-auto',
        default => 'm-auto',
    };

    $maxWidthClasses = match ($effectiveMaxWidth) {
        'xs' => 'sm:max-w-xs',
        'sm' => 'sm:max-w-sm',
        'md' => 'sm:max-w-md',
        'lg' => 'sm:max-w-lg',
        'xl' => 'sm:max-w-xl',
        '2xl' => 'sm:max-w-2xl',
        '3xl' => 'sm:max-w-3xl',
        '4xl' => 'sm:max-w-4xl',
        '5xl' => 'sm:max-w-5xl',
        '6xl' => 'sm:max-w-6xl',
        '7xl' => 'sm:max-w-7xl',
        'full' => 'sm:max-w-full',
        default => $effectiveMaxWidth,
    };

    $variantClasses = match ($variant) {
        'elevated' => 'bg-card border border-border shadow-md',
        'container' => 'bg-container text-container-foreground border border-container-border shadow-xs',
        default => 'bg-card border border-border',
    };

    $dialogClasses = trim("vibe-modal vibe-modal-container relative overflow-hidden text-left shadow-2xl w-[calc(100%-2rem)] {$maxWidthClasses} max-h-[calc(100dvh-2rem)] overflow-y-auto text-card-foreground {$variantClasses} {$positionClasses} backdrop:bg-black/60 backdrop:backdrop-blur-xs {$containerClass} {$backdropClass}" . ($dismissible ? ' vibe-modal-dismissible' : ''));

    $initialOpenExpr = $persist
        ? "(() => { const s = window.VibeModal?.getStored('{$modalId}'); return s ? !!s.open : (\$el.getAttribute('vibe:show') === 'true'); })()"
        : "(\$el.getAttribute('vibe:show') === 'true')";
@endphp

@pushOnce('head', 'vibe-modal-scripts')
    @vite(['resources/js/vibe/modal.js'])
@endPushOnce

<div vibe:show="{{ $show ? 'true' : 'false' }}" x-data="{
    open: {!! $initialOpenExpr !!},
    modalId: '{{ $modalId }}',
    persist: {{ $persist ? 'true' : 'false' }},
    dismissible: {{ $dismissible ? 'true' : 'false' }},
    animation: (() => {
        const a = @js($animation);
        if (!a || a === false || a === 'false' || a === 'none') return false;
        if (a === true || a === 'auto') return 'fade-up';
        return a;
    })(),
    isPopping: false,
    isEntering: false,
    isClosing: false,
    _enterTimer: null,
    _popTimer: null,

    triggerPop() {
        clearTimeout(this._enterTimer);
        this.isEntering = false;
        const dialog = document.getElementById(this.modalId);
        if (window.VibeModalCore) {
            window.VibeModalCore.triggerDialogPop(dialog, this);
            return;
        }
        clearTimeout(this._popTimer);
        this.isPopping = false;
        this.$nextTick(() => {
            this.isPopping = true;
            this._popTimer = setTimeout(() => { this.isPopping = false; }, 450);
        });
    },

    onBackdropClick() {
        if (this.dismissible) {
            this.close();
        } else {
            this.triggerPop();
        }
    },

    startEntryAnimation() {
        clearTimeout(this._enterTimer);
        if (this.animation === false) {
            this.isEntering = false;
            return;
        }
        if (this.animation === 'fade-up' || this.animation === 'pop' || this.animation === 'bounce' || this.animation === 'wobble' || this.animation === 'shake') {
            this.isEntering = true;
            this._enterTimer = setTimeout(() => { this.isEntering = false; }, 550);
        } else {
            this.isEntering = false;
        }
    },

    syncDialog(value) {
        const dialog = document.getElementById(this.modalId);
        if (!dialog) return;
        const opts = {
            dismissible: this.dismissible,
            animation: this.animation,
            onDismiss: () => this.close(),
            onBlockedDismiss: () => this.triggerPop(),
        };
        if (value) {
            this.isClosing = false;
            const wasClosed = !dialog.open || dialog.classList.contains('is-closing');
            if (window.VibeModalCore) {
                window.VibeModalCore.openDialog(dialog, opts);
            } else {
                if (!dialog.open) {
                    if (typeof dialog.showModal === 'function') dialog.showModal();
                    else dialog.setAttribute('open', '');
                }
                if (this.dismissible) {
                    window.VibeCore?.bindDialogLightDismissFallback(dialog, () => this.close());
                }
                setTimeout(() => {
                    const autoTarget = dialog.querySelector('[autofocus]');
                    if (autoTarget && typeof autoTarget.focus === 'function') {
                        autoTarget.focus();
                        return;
                    }
                    const input = dialog.querySelector('input:not([type=hidden]):not([disabled]), textarea:not([disabled]), select:not([disabled])');
                    if (input) input.focus();
                }, 60);
            }
            if (wasClosed) {
                this.startEntryAnimation();
            }
        } else {
            clearTimeout(this._enterTimer);
            clearTimeout(this._popTimer);
            this.isEntering = false;
            this.isPopping = false;
            if (window.VibeModalCore) {
                window.VibeModalCore.closeDialog(dialog, {
                    animation: this.animation,
                    onBeforeClose: () => { this.isClosing = true; },
                    onAfterClose: () => { this.isClosing = false; },
                });
            } else if (dialog.open || dialog.hasAttribute('open')) {
                if (typeof dialog.close === 'function') dialog.close();
                else dialog.removeAttribute('open');
            }
        }
    },

    init() {
        if (this.persist && this.modalId) {
            let stored = window.VibeModal?.getStored(this.modalId);
            if (stored) {
                this.open = !!stored.open;
            }
        }

        const bindInteractions = () => {
            const dialog = document.getElementById(this.modalId);
            if (dialog && window.VibeModalCore) {
                window.VibeModalCore.bindDialogInteractions(dialog, {
                    dismissible: this.dismissible,
                    onDismiss: () => this.close(),
                    onBlockedDismiss: () => this.triggerPop(),
                });
            }
        };

        this.$nextTick(() => {
            bindInteractions();
            if (!window.VibeModalCore) {
                window.addEventListener('vibe-modal-ready', bindInteractions, { once: true });
            }
            if (this.open) {
                const openPersisted = () => {
                    if (this.open) this.syncDialog(true);
                };
                if (this.persist && !window.VibeModalCore) {
                    let opened = false;
                    const run = () => {
                        if (opened) return;
                        opened = true;
                        openPersisted();
                    };
                    window.addEventListener('vibe-modal-ready', run, { once: true });
                    setTimeout(run, 150);
                } else if (this.persist && typeof requestAnimationFrame === 'function') {
                    requestAnimationFrame(openPersisted);
                } else {
                    openPersisted();
                }
            }
        });

        this.$watch('open', value => {
            this.$nextTick(() => this.syncDialog(this.open));
            if (this.persist && this.modalId) {
                if (window.Alpine && Alpine.store && Alpine.store('vibeModals')) {
                    Alpine.store('vibeModals').setOpen(this.modalId, !!value);
                } else if (window.VibeModal) {
                    window.VibeModal.setOpen(this.modalId, !!value);
                }
            }
        });
    },

    close() {
        this.open = false;
        this.syncDialog(false);
        if (this.persist && this.modalId) {
            if (window.Alpine && Alpine.store && Alpine.store('vibeModals')) {
                Alpine.store('vibeModals').dismiss(this.modalId);
            } else if (window.VibeModal) {
                window.VibeModal.dismiss(this.modalId);
            }
        }
    }
}" @open-modal.window="let d = $event.detail; let t = Array.isArray(d) ? d[0] : (typeof d === 'object' && d !== null ? Object.values(d)[0] : d); if (t === modalId) open = true" @close-modal.window="let d = $event.detail; let t = Array.isArray(d) ? d[0] : (typeof d === 'object' && d !== null ? Object.values(d)[0] : d); if (t === modalId || t === '*' || !t) close()" @toggle-modal.window="let d = $event.detail; let t = Array.isArray(d) ? d[0] : (typeof d === 'object' && d !== null ? Object.values(d)[0] : d); if (t === modalId) { open ? close() : open = true; }" class="vibe-modal-root">
    @if ($teleport)
        <template x-teleport="body">
    @endif

    <dialog id="{{ $modalId }}" closedby="{{ $dismissible ? 'any' : 'none' }}" x-init="$nextTick(() => { if (!$el.hasAttribute('aria-labelledby') && !$el.hasAttribute('aria-label')) { const h = $el.querySelector('.vibe-modal-header'); if (h) { if (!h.id) h.id = '{{ $modalId }}-title'; $el.setAttribute('aria-labelledby', h.id); } } if (!$el.hasAttribute('aria-describedby')) { const c = $el.querySelector('.vibe-modal-content[id]'); if (c) $el.setAttribute('aria-describedby', c.id); } })" @cancel.prevent="if (dismissible) { close(); } else { triggerPop(); }" @close="if (open) close()" @animationend="if ($event.target === $el && !($event.animationName === 'vibe-dismiss-pop' && isPopping)) { clearTimeout(_enterTimer); isEntering = false; }" :class="{ 'animate-vibe-dismiss-pop': isPopping, 'animate-vibe-shake': isEntering && animation === 'shake', 'animate-vibe-fade-up': isEntering && animation === 'fade-up', 'animate-vibe-pop': isEntering && animation === 'pop', 'animate-vibe-bounce': isEntering && animation === 'bounce', 'animate-vibe-pulse': open && !isClosing && animation === 'pulse', 'animate-vibe-wobble': isEntering && animation === 'wobble' }" {{ $attributes->twMerge(['class' => $dialogClasses]) }}>
        @if ($dismissibleButton)
            <div class="absolute top-4 right-4 z-10">
                <vibe:modal.close />
            </div>
        @endif

        {{ $slot }}
    </dialog>
    @if ($teleport)
        </template>
    @endif
</div>
