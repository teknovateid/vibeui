@blaze

@props([
    'id' => null,
    'keyboard' => true,
    'animation' => 'auto',
])

@php
    $dropdownId = $id ?? uniqid('dropdown-');
    $animEnabled = $animation !== false && $animation !== 'false' && $animation !== 'none';
@endphp

<div id="{{ $dropdownId }}" {{ $attributes->twMerge(['class' => 'vibe-dropdown relative inline-block text-left']) }} x-data="{
    id: '{{ $dropdownId }}',
    open: false,
    animation: @js($animEnabled),
    lastTriggerTime: 0,
    init() {
        this.$watch('open', value => {
            if (value) {
                this.$nextTick(() => {
                    this.adjustPosition();
                    this.animatePanel();
                });
            } else {
                setTimeout(() => {
                    if (!this.open && this.$el?.isConnected) {
                        this.resetPosition();
                    }
                }, 80);
            }
        });
    },
    animatePanel() {
        if (!this.animation || !window.VibeMotion) return;
        const panel = this.$refs.menuContainer?.parentElement;
        if (!panel) return;
        const isUp = panel.classList.contains('bottom-full') || panel.classList.contains('origin-bottom-left') || panel.classList.contains('origin-bottom-right');
        const alignRight = panel.classList.contains('right-0') || panel.dataset.vibeAlign === 'right';
        panel.style.transformOrigin = (isUp ? 'bottom ' : 'top ') + (alignRight ? 'right' : 'left');
        window.VibeMotion.play(panel, { opacity: [0.001, 1], scale: [0.95, 1], y: [isUp ? 6 : -6, 0] }, window.VibeMotion.SPRING.popover);
    },
    show() {
        this.lastTriggerTime = Date.now();
        this.open = true;
    },
    toggle() {
        this.lastTriggerTime = Date.now();
        this.open = !this.open;
    },
    close(restoreFocus = false) {
        this.open = false;
        if (restoreFocus) {
            this.$nextTick(() => {
                const target = this.$el.querySelector('.vibe-dropdown-trigger button, .vibe-dropdown-trigger a, .vibe-dropdown-trigger [tabindex], .vibe-dropdown-trigger');
                if (target && typeof target.focus === 'function') {
                    target.focus();
                }
            });
        }
    },
    closeOutside() {
        if (Date.now() - this.lastTriggerTime < 150) return;
        this.close();
    },
    hasClippingAncestor() {
        let p = this.$el.parentElement;
        while (p && p !== document.body && p !== document.documentElement) {
            const cs = getComputedStyle(p);
            if (/(auto|scroll|hidden|clip)/.test(cs.overflow + cs.overflowX + cs.overflowY)) {
                return true;
            }
            p = p.parentElement;
        }
        return false;
    },
    resetPosition() {
        let menu = this.$refs.menuContainer?.parentElement;
        if (!menu || !menu._vibeFixed) return;
        if (menu.matches?.(':popover-open')) {
            try { menu.hidePopover(); } catch (e) {}
        }
        menu.removeAttribute('popover');
        menu.style.position = '';
        menu.style.inset = '';
        menu.style.margin = '';
        menu.style.top = '';
        menu.style.left = '';
        menu.style.background = '';
        menu.style.border = '';
        menu.style.padding = '';
        menu.style.overflow = '';
        menu._vibeFixed = false;
    },
    adjustPosition() {
        if (!this.$refs.menuContainer) return;
        let menu = this.$refs.menuContainer.parentElement;
        let isBottomFull = menu.classList.contains('bottom-full');

        if (this.hasClippingAncestor()) {
            menu.dataset.vibeAlign ||= (menu.classList.contains('right-0') ? 'right' : 'left');
            menu.style.position = 'fixed';
            menu.style.inset = 'auto';
            menu.style.margin = '0';
            menu.style.background = 'transparent';
            menu.style.border = '0';
            menu.style.padding = '0';
            menu.style.overflow = 'visible';
            if (typeof menu.showPopover === 'function') {
                if (menu.getAttribute('popover') !== 'manual') {
                    menu.setAttribute('popover', 'manual');
                }
                if (!menu.matches(':popover-open')) {
                    try { menu.showPopover(); } catch (e) {}
                }
            }
            menu._vibeFixed = true;

            const trigger = this.$el.querySelector('.vibe-dropdown-trigger') || this.$el;
            const tr = trigger.getBoundingClientRect();
            const mr = menu.getBoundingClientRect();
            const gap = 8;
            const spaceBelow = window.innerHeight - tr.bottom - 8;
            const spaceAbove = tr.top - 8;
            const openUp = isBottomFull ? (spaceAbove >= mr.height || spaceAbove > spaceBelow) : (spaceBelow < mr.height + gap && spaceAbove > spaceBelow);
            const top = openUp
                ? Math.max(8, tr.top - gap - mr.height)
                : Math.min(Math.max(8, window.innerHeight - mr.height - 8), tr.bottom + gap);
            const alignRight = menu.dataset.vibeAlign === 'right';
            let left = alignRight ? (tr.right - mr.width) : tr.left;
            if (!alignRight && left + mr.width > window.innerWidth - 8) left = tr.right - mr.width;
            else if (alignRight && left < 8) left = tr.left;
            left = Math.max(8, Math.min(left, Math.max(8, window.innerWidth - mr.width - 8)));

            menu.style.top = Math.round(top) + 'px';
            menu.style.left = Math.round(left) + 'px';
            return;
        }

        let rect = menu.getBoundingClientRect();

        if (rect.right > window.innerWidth) {
            menu.classList.remove('left-0', 'origin-top-left', 'origin-bottom-left');
            menu.classList.add('right-0', isBottomFull ? 'origin-bottom-right' : 'origin-top-right');
        } else if (rect.left < 0) {
            menu.classList.remove('right-0', 'origin-top-right', 'origin-bottom-right');
            menu.classList.add('left-0', isBottomFull ? 'origin-bottom-left' : 'origin-top-left');
        }

        const trigger = this.$el.querySelector('.vibe-dropdown-trigger') || this.$el;
        const tr = trigger.getBoundingClientRect();
        const spaceBelow = window.innerHeight - tr.bottom - 8;
        const spaceAbove = tr.top - 8;
        if (!isBottomFull && rect.bottom > window.innerHeight && spaceAbove > spaceBelow) {
            menu.classList.remove('top-full', 'mt-2', 'origin-top-left', 'origin-top-right', 'origin-top');
            menu.classList.add('bottom-full', 'mb-2', menu.classList.contains('right-0') ? 'origin-bottom-right' : 'origin-bottom-left');
        } else if (isBottomFull && rect.top < 0 && spaceBelow > spaceAbove) {
            menu.classList.remove('bottom-full', 'mb-2', 'origin-bottom-left', 'origin-bottom-right', 'origin-bottom');
            menu.classList.add('top-full', 'mt-2', menu.classList.contains('right-0') ? 'origin-top-right' : 'origin-top-left');
        }
    },
    getVisibleItems() {
        return Array.from(this.$refs.menuContainer ? this.$refs.menuContainer.querySelectorAll('[role=\'menuitem\']:not([disabled]):not([aria-disabled=\'true\']), button:not([disabled]):not([aria-disabled=\'true\']), a:not([aria-disabled=\'true\'])') : [])
            .filter(el => (el.offsetWidth > 0 || el.offsetHeight > 0) && (!el.closest('[role=\'menu\']') || el.closest('[role=\'menu\']') === this.$refs.menuContainer));
    },
    focusNext(e) {
        if (!this.open) return;
        e?.preventDefault();
        let items = this.getVisibleItems();
        if (!items.length) return;
        let currentIndex = items.indexOf(document.activeElement);
        let nextIndex = (currentIndex + 1) % items.length;
        if (items[nextIndex]) items[nextIndex].focus();
    },
    focusPrevious(e) {
        if (!this.open) return;
        e?.preventDefault();
        let items = this.getVisibleItems();
        if (!items.length) return;
        let currentIndex = items.indexOf(document.activeElement);
        let nextIndex = (currentIndex - 1 + items.length) % items.length;
        if (items[nextIndex]) items[nextIndex].focus();
    },
    focusFirst(e) {
        if (!this.open) return;
        e?.preventDefault();
        let items = this.getVisibleItems();
        if (items[0]) items[0].focus();
    },
    focusLast(e) {
        if (!this.open) return;
        e?.preventDefault();
        let items = this.getVisibleItems();
        if (items.length) items[items.length - 1].focus();
    }
}" @open-dropdown.window="let d = $event.detail; let t = Array.isArray(d) ? d[0] : (typeof d === 'object' && d !== null ? Object.values(d)[0] : d); if (t === id) show()"
    @close-dropdown.window="let d = $event.detail; let t = Array.isArray(d) ? d[0] : (typeof d === 'object' && d !== null ? Object.values(d)[0] : d); if (t === id || t === '*' || !t) close()"
    @toggle-dropdown.window="let d = $event.detail; let t = Array.isArray(d) ? d[0] : (typeof d === 'object' && d !== null ? Object.values(d)[0] : d); if (t === id) toggle()"
    @if ($keyboard)
    @keydown.escape.window="if (open && !$event.defaultPrevented) { $event.preventDefault(); close(true); }"
    @keydown.up.window="focusPrevious($event)"
    @keydown.down.window="focusNext($event)"
    @keydown.home.window="focusFirst($event)"
    @keydown.end.window="focusLast($event)"
    @keydown.tab="if (open) close()"
    @endif
    @click.outside="closeOutside()"
    @resize.window="open ? adjustPosition() : null"
    @scroll.capture.window="open && $refs.menuContainer?.parentElement?._vibeFixed ? adjustPosition() : null">

    @if (isset($trigger))
        <div @click="toggle()" aria-haspopup="menu" :aria-expanded="open ? 'true' : 'false'" :aria-controls="id + '-menu'" @if($keyboard) @keydown.arrow-down.prevent="if (!open) { show(); $nextTick(() => focusFirst()); }" @endif class="vibe-dropdown-trigger cursor-pointer inline-block w-full">
            {{ $trigger }}
        </div>

        {{ $slot }}
    @else
        {{ $slot }}
    @endif
</div>
