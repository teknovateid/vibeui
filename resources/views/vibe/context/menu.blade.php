@blaze

@props([
    'id' => null,
    'width' => '48',
    'closeOnClick' => true,
    'label' => null,
    'animation' => 'auto',
])

@php
    $contextId = $id ?? uniqid('context-');
    $closeOnClick = filter_var($closeOnClick, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? true;

    $widthClasses = match ((string) $width) {
        '36'       => 'w-36',
        '40'       => 'w-40',
        '44'       => 'w-44',
        '48', 'xs' => 'w-48',
        '52'       => 'w-52',
        '56', 'sm' => 'w-56',
        '64', 'md' => 'w-64',
        '72'       => 'w-72',
        '80', 'lg' => 'w-80',
        '96', 'xl' => 'w-96',
        'min'      => 'min-w-min',
        'auto', 'fit', 'max' => 'w-max min-w-40',
        default    => str_starts_with((string) $width, 'w-') ? (string) $width : "w-{$width}",
    };
@endphp

<div
    id="{{ $contextId }}"
    x-data="{
        id: '{{ $contextId }}',
        open: false,
        x: 0,
        y: 0,
        data: {},
        lastOpenTime: 0,
        previousFocus: null,
        closeOnClick: {{ $closeOnClick ? 'true' : 'false' }},
        animation: @js($animation !== false && $animation !== 'false' && $animation !== 'none'),

        get $context() {
            return { data: this.data };
        },

        handleScroll() {
            // Close context menu on ANY scroll across the document or inside scrollable containers
            if (this.open && Date.now() - this.lastOpenTime > 60) {
                this.close();
            }
        },

        show(x, y, data = {}) {
            this.previousFocus = typeof document !== 'undefined' ? document.activeElement : null;
            this.lastOpenTime = Date.now();
            this.x = x;
            this.y = y;
            this.data = data;
            this.open = true;
            this.$nextTick(() => {
                this.adjustPosition();
                this.focusFirst();
                if (this.animation && window.VibeMotion && this.$refs.menu) {
                    this.$refs.menu.style.transformOrigin = 'top left';
                    window.VibeMotion.play(this.$refs.menu, { opacity: [0.001, 1], scale: [0.95, 1], y: [-6, 0] }, window.VibeMotion.SPRING.popover);
                }
            });
        },

        close(restoreFocus = false) {
            this.open = false;
            if (restoreFocus && this.previousFocus && this.previousFocus.isConnected && typeof this.previousFocus.focus === 'function') {
                const target = this.previousFocus;
                this.previousFocus = null;
                this.$nextTick(() => {
                    if (target.isConnected) {
                        try { target.focus(); } catch {}
                    }
                });
            } else {
                this.previousFocus = null;
            }
        },

        getVisibleItems() {
            const container = this.$refs.menuContainer;
            if (!container) return [];
            return Array.from(container.querySelectorAll('[role=\'menuitem\']:not([disabled]):not([aria-disabled=\'true\']), button:not([disabled]):not([aria-disabled=\'true\']), a:not([aria-disabled=\'true\'])'))
                .filter(el => (el.offsetWidth > 0 || el.offsetHeight > 0) && (!el.closest('[role=\'menu\']') || el.closest('[role=\'menu\']') === container));
        },

        focusNext(e) {
            if (!this.open) return;
            e?.preventDefault();
            const items = this.getVisibleItems();
            if (!items.length) return;
            const current = items.indexOf(document.activeElement);
            const next = (current + 1) % items.length;
            items[next]?.focus();
        },

        focusPrevious(e) {
            if (!this.open) return;
            e?.preventDefault();
            const items = this.getVisibleItems();
            if (!items.length) return;
            const current = items.indexOf(document.activeElement);
            const next = (current - 1 + items.length) % items.length;
            items[next]?.focus();
        },

        focusFirst(e) {
            if (!this.open) return;
            e?.preventDefault();
            const items = this.getVisibleItems();
            items[0]?.focus();
        },

        focusLast(e) {
            if (!this.open) return;
            e?.preventDefault();
            const items = this.getVisibleItems();
            items[items.length - 1]?.focus();
        },

        handleMenuClick(e) {
            if (!this.closeOnClick) return;
            // Ignore clicks on submenu triggers (which toggle/open the nested submenu)
            if (e.target.closest('.vibe-context-sub-trigger, [vibe\\:context\\:sub-trigger]')) return;
            // Ignore separator or static header clicks
            if (e.target.closest('[role=separator], .vibe-context-static, [vibe\\:context\\:static]')) return;

            // Check if clicking an interactive item
            const item = e.target.closest('[role=menuitem], button, a');
            if (item && !item.hasAttribute('disabled')) {
                if (item.getAttribute('vibe:context:close-on-click') === 'false') return;
                this.close();
            }
        },

        closeOutside() {
            if (Date.now() - this.lastOpenTime < 100) return;
            this.close();
        },

        closeOnContextmenu() {
            // Guard: don't close if we just opened (event bubbling from trigger)
            if (Date.now() - this.lastOpenTime < 150) return;
            this.close();
        },

        adjustPosition() {
            const menu = this.$refs.menu;
            if (!menu) return;

            const rect = menu.getBoundingClientRect();
            const vw = window.innerWidth;
            const vh = window.innerHeight;

            let finalX = this.x;
            let finalY = this.y;

            // Flip horizontally if overflows right edge
            if (this.x + rect.width > vw) {
                finalX = this.x - rect.width;
            }

            // Flip vertically if overflows bottom edge
            if (this.y + rect.height > vh) {
                finalY = this.y - rect.height;
            }

            // Clamp to viewport boundaries
            finalX = Math.max(4, finalX);
            finalY = Math.max(4, finalY);

            menu.style.left = finalX + 'px';
            menu.style.top = finalY + 'px';
        }
    }"
    @open-context.window="
        const d = $event.detail;
        const target = Array.isArray(d) ? d[0]?.menu : d?.menu;
        if (target === id) show(d.x ?? 0, d.y ?? 0, d.data ?? {})
    "
    @close-context.window="
        const d = $event.detail;
        const target = Array.isArray(d) ? d[0] : d;
        if (target === id || target === '*' || !target) close()
    "
    @click.outside="closeOutside()"
    @keydown.escape.window="if (open && !$event.defaultPrevented) { $event.preventDefault(); close(true); }"
    @keydown.down.window="focusNext($event)"
    @keydown.up.window="focusPrevious($event)"
    @keydown.home.window="focusFirst($event)"
    @keydown.end.window="focusLast($event)"
    @keydown.tab="if (open) close()"
    @contextmenu.window="closeOnContextmenu()"
    @scroll.window.capture.passive="handleScroll()"
>
    {{-- Portal overlay: fixed position, rendered at body level via absolute stacking --}}
    <div
        x-show="open"
        x-ref="menu"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        class="{{ $widthClasses }}"
        :style="'position: fixed; z-index: 50; left: ' + x + 'px; top: ' + y + 'px;'"
        style="display: none;"
        role="menu"
        aria-orientation="vertical"
        aria-label="{{ $label ?? 'Context menu' }}"
    >
        <div
            x-ref="menuContainer"
            {{ $attributes->twMerge(['class' => 'vibe-context-menu w-full flex flex-col gap-0.5 shadow-lg p-1 bg-popover text-popover-foreground border border-border']) }}
            @click.capture="handleMenuClick($event)"
        >
            {{ $slot }}
        </div>
    </div>
</div>
