@blaze(fold: true)

@props([
    'label' => '',
    'align' => 'right',
    'width' => '48',
])

@php
    $widthClasses = match ((string) $width) {
        '48', 'xs' => 'w-48',
        '56'       => 'w-56',
        '64', 'sm' => 'w-64',
        '72'       => 'w-72',
        '80', 'md' => 'w-80',
        '96', 'lg' => 'w-96',
        'xl'       => 'w-[28rem]',
        '2xl'      => 'w-[32rem]',
        'min'      => 'min-w-min',
        default    => str_starts_with((string) $width, 'w-') ? (string) $width : "w-{$width}",
    };
@endphp

<div
    x-data="{
        subOpen: false,
        align: @js($align),
        init() {
            this.$watch('open', v => { if (!v) this.subOpen = false; });
            this.$watch('subOpen', v => {
                if (v) {
                    this.$nextTick(() => {
                        this.adjustSubPosition();
                        if ((typeof this.animation === 'undefined' || this.animation) && window.VibeMotion && this.$refs.subMenu) {
                            this.$refs.subMenu.style.transformOrigin = 'left top';
                            window.VibeMotion.play(this.$refs.subMenu, { opacity: [0.001, 1], scale: [0.95, 1], x: [-6, 0] }, window.VibeMotion.SPRING.popover);
                        }
                    });
                }
            });
        },
        toggleSub() { this.subOpen = !this.subOpen; },
        closeSub(restoreFocus = false) {
            this.subOpen = false;
            if (restoreFocus && this.$refs.trigger && typeof this.$refs.trigger.focus === 'function') {
                this.$refs.trigger.focus();
            }
        },
        focusSubFirst() {
            const container = this.$refs.subMenu;
            if (!container) return;
            const first = container.querySelector('[role=\'menuitem\']:not([disabled]):not([aria-disabled=\'true\']), button:not([disabled]):not([aria-disabled=\'true\']), a:not([aria-disabled=\'true\'])');
            if (first && typeof first.focus === 'function') first.focus();
        },
        adjustSubPosition() {
            const menu = this.$refs.subMenu;
            if (!menu) return;

            // Remove previous direction classes
            menu.classList.remove('left-full', 'ml-1', 'right-full', 'mr-1');

            const preferLeft = this.align === 'left';
            if (preferLeft) {
                menu.classList.add('right-full', 'mr-1');
            } else {
                menu.classList.add('left-full', 'ml-1');
            }

            const rect = menu.getBoundingClientRect();
            if (!preferLeft && rect.right > window.innerWidth) {
                menu.classList.remove('left-full', 'ml-1');
                menu.classList.add('right-full', 'mr-1');
            } else if (preferLeft && rect.left < 0) {
                menu.classList.remove('right-full', 'mr-1');
                menu.classList.add('left-full', 'ml-1');
            }
        }
    }"
    @keydown.right.prevent.stop="subOpen = true; $nextTick(() => focusSubFirst())"
    @keydown.left.prevent.stop="closeSub(true)"
    @keydown.escape.prevent.stop="if (subOpen) closeSub(true)"
    {{ $attributes->twMerge(['class' => 'vibe-context-sub relative w-full']) }}
>
    <vibe:button
        x-ref="trigger"
        variant="ghost"
        class="vibe-context-sub-trigger w-full justify-between font-normal px-3 py-1.5 text-sm text-foreground hover:bg-muted hover:text-foreground focus-visible:bg-muted focus-visible:text-foreground"
        role="menuitem"
        aria-haspopup="menu"
        x-bind:aria-expanded="subOpen ? 'true' : 'false'"
        tabindex="-1"
        vibe:context:sub-trigger
        @click.stop="toggleSub()"
    >
        <span class="flex items-center gap-2">
            @if (isset($trigger))
                {{ $trigger }}
            @else
                {{ $label }}
            @endif
        </span>
        <svg class="w-4 h-4 text-muted-foreground transition-transform duration-200" :class="{ 'rotate-90': subOpen }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M9 5l7 7-7 7" />
        </svg>
    </vibe:button>

    <div
        x-show="subOpen"
        x-ref="subMenu"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        class="vibe-context-sub-menu absolute top-0 left-full ml-1 z-50 {{ $widthClasses }} rounded-md shadow-lg"
        style="display: none;"
        @click.stop
    >
        <div class="flex flex-col gap-0.5 rounded-md shadow-sm p-1 bg-popover text-popover-foreground border border-border" role="menu" aria-orientation="vertical">
            {{ $slot }}
        </div>
    </div>
</div>
