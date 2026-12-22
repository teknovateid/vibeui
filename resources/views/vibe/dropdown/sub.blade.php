@blaze(fold: true)

@props([
    'label' => '',
    'isOpen' => false,
    'position' => 'absolute',
    'align' => 'right',
    'width' => '48',
])

<div x-data="{ 
        subOpen: @js($isOpen),
        position: @js($position),
        align: @js($align),
        init() {
            this.$watch('open', value => {
                if (!value) this.subOpen = @js($isOpen);
            });
            this.$watch('subOpen', value => {
                if (value) {
                    this.$nextTick(() => {
                        if (this.position === 'absolute') this.adjustPosition();
                        if ((typeof this.animation === 'undefined' || this.animation) && window.VibeMotion && this.$refs.menu) {
                            this.$refs.menu.style.transformOrigin = 'left top';
                            window.VibeMotion.play(this.$refs.menu, { opacity: [0.001, 1], scale: [0.95, 1], x: [-6, 0] }, window.VibeMotion.SPRING.popover);
                        }
                    });
                }
            });
        },
        closeSub(restoreFocus = true) {
            this.subOpen = false;
            if (restoreFocus && this.$refs.trigger) this.$refs.trigger.focus();
        },
        focusSubFirst() {
            if (!this.$refs.menu) return;
            const first = this.$refs.menu.querySelector('[role=\'menuitem\']:not([disabled]):not([aria-disabled=\'true\']), button:not([disabled]):not([aria-disabled=\'true\']), a:not([aria-disabled=\'true\'])');
            if (first && typeof first.focus === 'function') first.focus();
        },
        adjustPosition() {
            if (!this.$refs.menu) return;
            
            // Remove previous dynamic classes
            this.$refs.menu.classList.remove('right-full', 'mr-1', 'left-full', 'ml-1', 'left-0', 'mt-10');
            
            const preferLeft = this.align === 'left';
            if (preferLeft) {
                this.$refs.menu.classList.add('right-full', 'mr-1');
            } else {
                this.$refs.menu.classList.add('left-full', 'ml-1');
            }
            
            let rect = this.$refs.menu.getBoundingClientRect();
            
            if (!preferLeft && rect.right > window.innerWidth) {
                this.$refs.menu.classList.remove('left-full', 'ml-1');
                this.$refs.menu.classList.add('right-full', 'mr-1');
                
                let newRect = this.$refs.menu.getBoundingClientRect();
                if (newRect.left < 0) {
                    this.$refs.menu.classList.remove('right-full', 'mr-1');
                    this.$refs.menu.classList.add('left-0', 'mt-10'); 
                }
            } else if (preferLeft && rect.left < 0) {
                this.$refs.menu.classList.remove('right-full', 'mr-1');
                this.$refs.menu.classList.add('left-full', 'ml-1');

                let newRect = this.$refs.menu.getBoundingClientRect();
                if (newRect.right > window.innerWidth) {
                    this.$refs.menu.classList.remove('left-full', 'ml-1');
                    this.$refs.menu.classList.add('left-0', 'mt-10');
                }
            }
        }
     }" 
     @keydown.right.prevent.stop="subOpen = true; $nextTick(() => focusSubFirst())"
     @keydown.left.prevent.stop="closeSub(true)"
     @keydown.escape.prevent.stop="if (subOpen) closeSub(true)"
     @resize.window="subOpen && position === 'absolute' ? adjustPosition() : null"
     {{ $attributes->twMerge(['class' => 'vibe-dropdown-sub relative w-full']) }}>

    <vibe:button 
        x-ref="trigger"
        variant="ghost" 
        class="vibe-dropdown-sub-trigger w-full justify-between font-normal px-3 py-1.5 text-sm text-foreground hover:bg-muted hover:text-foreground focus-visible:bg-muted focus-visible:text-foreground"
        role="menuitem"
        aria-haspopup="menu"
        x-bind:aria-expanded="subOpen ? 'true' : 'false'"
        tabindex="-1"
        @click.stop.prevent="subOpen = !subOpen"
    >
        <span class="flex items-center gap-2">
            @if(isset($trigger))
                {{ $trigger }}
            @else
                {{ $label }}
            @endif
        </span>
        <svg class="w-4 h-4 text-muted-foreground transition-transform duration-200" :class="{ 'rotate-90': subOpen }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M9 5l7 7-7 7" />
        </svg>
    </vibe:button>

    @php
        if ($position === 'absolute') {
            $positionClasses = match ($align) {
                'left' => 'absolute top-0 right-full mr-1 z-50',
                'right', 'default' => 'absolute top-0 left-full ml-1 z-50',
            };
            $widthClasses = match ((string) $width) {
                '48', 'xs' => 'w-48',
                '56' => 'w-56',
                '64', 'sm' => 'w-64',
                '72' => 'w-72',
                '80', 'md' => 'w-80',
                '96', 'lg' => 'w-96',
                'xl' => 'w-[28rem]',
                '2xl' => 'w-[32rem]',
                'min' => 'min-w-min',
                'full' => 'w-full',
                default => str_starts_with((string) $width, 'w-') || str_starts_with((string) $width, 'max-w-') ? (string) $width : "w-{$width}",
            };
            $wrapperClasses = "vibe-dropdown-sub-surface $positionClasses $widthClasses shadow-lg";
            $innerClasses = "vibe-dropdown-sub-surface shadow-sm p-1 bg-popover text-popover-foreground border border-border";
        } else {
            $wrapperClasses = "relative w-full mt-1";
            $treeStyles = 
                "[&>*]:relative " .
                "[&>*:before]:content-[''] [&>*:before]:absolute [&>*:before]:top-0 [&>*:before]:-left-3 [&>*:before]:w-3 [&>*:before]:h-1/2 [&>*:before]:border-l [&>*:before]:border-b [&>*:before]:border-border [&>*:before]:rounded-bl-md " .
                "[&>*:first-child:before]:-top-1 [&>*:first-child:before]:h-[calc(50%+0.25rem)] " .
                "[&>*:not(:last-child):after]:content-[''] [&>*:not(:last-child):after]:absolute [&>*:not(:last-child):after]:top-0 [&>*:not(:last-child):after]:-left-3 [&>*:not(:last-child):after]:w-px [&>*:not(:last-child):after]:h-[calc(100%+0.25rem)] [&>*:not(:last-child):after]:bg-border";
            $innerClasses = "pl-3 ml-3 flex flex-col gap-1 $treeStyles";
        }
    @endphp

    <div x-show="subOpen"
        x-ref="menu"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        class="vibe-dropdown-sub-menu {{ $wrapperClasses }}"
        style="display: none;"
    >
        <div class="{{ $innerClasses }}" role="menu" aria-orientation="vertical">
            {{ $slot }}
        </div>
    </div>
</div>
