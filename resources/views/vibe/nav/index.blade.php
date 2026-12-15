@blaze

@props([
    'collapsed' => false,
    'pinnable' => false,
    'maxpin' => null, // optional max number of pinned items
    'id' => null,
    'variant' => null, // 'sidebar' | 'primary' | 'subtle' | 'line'
    'density' => null, // 'compact' | 'default' | 'relaxed'
    'indicator' => false, // bool
])

@php
    $navId = $id ?? $attributes->get('id') ?? 'sidebar-menu';
    $pinnedContainerId = 'vibe-nav-pinned-' . Str::random(6);
    $navBaseClasses = trim(
        'vibe-nav flex flex-col gap-1 w-full'
        . ($variant ? " vibe-nav-variant-{$variant}" : '')
        . ($density ? " vibe-nav-density-{$density}" : '')
        . ($indicator ? ' vibe-nav-indicator' : '')
        . ($collapsed ? ' is-collapsed' : '')
    );
@endphp

<nav id="{{ $navId }}" vibe:nav:id="{{ $navId }}" x-data="(function() {
    var key = (window.VIBE_PREFIX || 'vibe') + '-nav';
    var navId = '{{ $navId }}';
    var pinned = [];
    try { 
        var stored = localStorage.getItem(key);
        if (stored) {
            var data = JSON.parse(stored);
            if (Array.isArray(data)) {
                var item = data.find(i => i.id === navId);
                if (item) pinned = item.pinned || [];
            }
        }
    } catch (e) {}
    return {
        id: navId,
        pinnable: {{ $pinnable ? 'true' : 'false' }},
        maxpin: {{ $maxpin ?? 'null' }},
        pinned: pinned,
        init() {
            // Intercept pin clicks in CAPTURE phase so wire:navigate / anchor navigation NEVER triggers
            this.$el.addEventListener('click', (e) => {
                let pinBtn = e.target.closest('.vibe-nav-pin-btn, [vibe\\:nav\\:pin-btn]');
                if (pinBtn) {
                    e.preventDefault();
                    e.stopPropagation();
                    e.stopImmediatePropagation();
                    let target = pinBtn.closest('[vibe\\:nav\\:pin-id]');
                    let pinId = target?.getAttribute('vibe:nav:pin-id');
                    if (pinId) {
                        this.togglePin(pinId);
                    }
                }
            }, true);

            this.$nextTick(() => {
                let container = this.$el.querySelector('.vibe-nav-pinned-container, [vibe\\:nav\\:pinned-container]');
                if (!container && !this.pinnable) return;

                // syncValidPinned may prune stale IDs — run it first
                let prevCount = this.pinned.length;
                this.syncValidPinned();
                let wasPruned = this.pinned.length !== prevCount;

                // If anti-FOUC script already populated items correctly AND no IDs were pruned,
                // skip _movePinnedItems() to avoid the remove+re-add FOUC flash.
                let foucCount = container && typeof container._vibeFoucPopulated === 'number' ? container._vibeFoucPopulated : -1;
                let alreadyCorrect = !wasPruned && foucCount === this.pinned.length;

                if (alreadyCorrect) {
                    if (container) container.style.display = this.pinned.length > 0 ? '' : 'none';
                } else {
                    this._movePinnedItems();
                }
            });
        },

        syncValidPinned() {
            let allPinnable = Array.from(this.$el.querySelectorAll('[vibe\\:nav\\:pin-id]:not(.vibe-nav-pinned-shortcut):not([vibe\\:nav\\:pinned-shortcut-for]):not(.vibe-nav-group-flyout-content *):not([vibe\\:nav\\:group-flyout-content] *)'));
            let validIds = allPinnable
                .filter(e => !(e.closest('.vibe-nav-type-group, [vibe\\:nav\\:pin-type=group]') && e.getAttribute('vibe:nav:pin-type') !== 'group'))
                .map(e => e.getAttribute('vibe:nav:pin-id'));
            let filtered = this.pinned.filter(id => validIds.includes(id));
            if (filtered.length !== this.pinned.length) {
                this.pinned = filtered;
                this.saveToStorage();
            }
        },
        saveToStorage() {
            let key = (window.VIBE_PREFIX || 'vibe') + '-nav';
            let stored = localStorage.getItem(key);
            let data = [];
            if (stored) {
                try {
                    let parsed = JSON.parse(stored);
                    if (Array.isArray(parsed)) data = parsed;
                } catch (e) {}
            }
            let index = data.findIndex(i => i.id === this.id);
            let existing = index !== -1 ? data[index] : { id: this.id, pinned: [], groups: {}, labels: {} };
            existing.id = this.id;
            existing.pinned = this.pinned;
            if (!existing.groups) existing.groups = {};
            if (!existing.labels) existing.labels = {};

            if (index !== -1) {
                data[index] = existing;
            } else {
                data.push(existing);
            }
            localStorage.setItem(key, JSON.stringify(data));
        },
        togglePin(id) {
            this.syncValidPinned();
            if (this.pinned.includes(id)) {
                this.pinned = this.pinned.filter(p => p !== id);
            } else {
                if (this.maxpin !== null && this.pinned.length >= this.maxpin) return;
                this.pinned = [...this.pinned, id];
            }
            this._movePinnedItems();
            this.saveToStorage();
        },
        isPinned(id) {
            return this.pinned.includes(id);
        },
        _movePinnedItems() {
            let container = this.$el.querySelector('.vibe-nav-pinned-container, [vibe\\:nav\\:pinned-container]');
            if (!container) return;

            let pinnedWrapper = container.querySelector('.vibe-nav-pinned-items, [vibe\\:nav\\:pinned-items]');
            if (!pinnedWrapper) return;

            // Remove all existing shortcuts
            pinnedWrapper.querySelectorAll('.vibe-nav-pinned-shortcut, [vibe\\:nav\\:pinned-shortcut-for]').forEach(el => el.remove());

            // Update .is-pinned class on all source pinnable items immediately
            let allPinnable = this.$el.querySelectorAll('[vibe\\:nav\\:pin-id]:not(.vibe-nav-pinned-shortcut):not([vibe\\:nav\\:pinned-shortcut-for]):not(.vibe-nav-group-flyout-content *):not([vibe\\:nav\\:group-flyout-content] *)');
            allPinnable.forEach(el => {
                if (el.closest('.vibe-nav-type-group, [vibe\\:nav\\:pin-type=group]') && el.getAttribute('vibe:nav:pin-type') !== 'group') return;
                let btn = el.querySelector('.vibe-nav-pin-btn, [vibe\\:nav\\:pin-btn]');
                if (btn) {
                    let isPinned = this.pinned.includes(el.getAttribute('vibe:nav:pin-id'));
                    btn.classList.toggle('is-pinned', isPinned);
                }
            });

            // Build shortcuts for currently pinned items that exist in DOM
            let actualCount = 0;
            this.pinned.forEach(id => {
                let el = Array.from(allPinnable).find(e => e.getAttribute('vibe:nav:pin-id') === id);
                if (el && window.VibeNavBuilder) {
                    pinnedWrapper.appendChild(window.VibeNavBuilder.buildShortcut(el));
                    actualCount++;
                }
            });

            container.style.display = actualCount > 0 ? '' : 'none';
        }
    };
})()" @if(!$attributes->has('aria-label') && !$attributes->has('aria-labelledby')) aria-label="Navigation" @endif {{ $attributes->twMerge(['class' => $navBaseClasses]) }}>

    {{ $slot }}

    @pushOnce('head', 'vibe-nav-builder-script')
    <script>
        if (!window.VibeNavBuilder) {
            window.VibeNavBuilder = {
                buildShortcut: function(el) {
                    let clone = el.cloneNode(true);
                    let pinId = el.getAttribute('vibe:nav:pin-id');
                    clone.classList.add('vibe-nav-pinned-shortcut');
                    if (pinId) clone.setAttribute('vibe:nav:pinned-shortcut-for', pinId);

                    // Reset active state on shortcut clones
                    let targets = [clone, ...clone.querySelectorAll('a, button')];
                    targets.forEach(t => {
                        t.classList.remove('font-semibold', 'bg-primary', 'text-primary-foreground', 'bg-muted', 'vibe-nav-item-active', 'shadow-xs');
                        t.classList.add('text-muted-foreground');
                    });

                    let icons = clone.querySelectorAll('.vibe-nav-pin-icon, [vibe\\:nav\\:pin-icon]');
                    icons.forEach(icon => {
                        icon.classList.remove('text-foreground');
                        icon.classList.add('text-muted-foreground', 'group-hover/nav-item:text-foreground');
                    });

                    // If cloned item is a group, ensure it starts collapsed
                    if (clone.getAttribute('vibe:nav:pin-type') === 'group' || clone.classList.contains('vibe-nav-type-group')) {
                        let grid = clone.querySelector('[id^="nav-group-grid"]');
                        let chevron = clone.querySelector('[id^="nav-group-chevron"]');
                        if (grid) {
                            grid.style.gridTemplateRows = '0fr';
                            grid.classList.remove('is-open');
                            grid.setAttribute('aria-hidden', 'true');
                            grid.setAttribute('inert', '');
                        }
                        if (chevron) chevron.style.transform = 'rotate(-90deg)';
                    }

                    // Pre-set pin button state on clone — item in pinned section is ALWAYS pinned.
                    // Uses .is-pinned class for pure CSS icon and opacity management.
                    let pinBtn = clone.querySelector('.vibe-nav-pin-btn, [vibe\\:nav\\:pin-btn]');
                    if (pinBtn) {
                        pinBtn.classList.add('is-pinned');
                        pinBtn.style.display = '';
                        pinBtn.addEventListener('click', function(e) {
                            e.preventDefault();
                            e.stopPropagation();
                            let nav = clone.closest('nav');
                            if (nav && nav._x_dataStack && nav._x_dataStack[0]) {
                                nav._x_dataStack[0].togglePin(pinId);
                            }
                        }, true);
                    }

                    return clone;
                }
            };
        }
    </script>
    @endPushOnce

    <script>
        (function() {
            try {
                let scriptEl = document.currentScript;
                let nav = scriptEl ? scriptEl.closest('nav') : document.getElementById('{{ $navId }}');
                if (!nav) return;

                let container = nav.querySelector('.vibe-nav-pinned-container, [vibe\\:nav\\:pinned-container]');
                let pinnableNav = {{ $pinnable ? 'true' : 'false' }};
                if (!container && !pinnableNav) return;

                let key = (window.VIBE_PREFIX || 'vibe') + '-nav';
                let stored = localStorage.getItem(key);
                let pinned = [];
                let navId = nav.getAttribute('vibe:nav:id') || nav.id || '{{ $navId }}';
                if (stored) {
                    let data = JSON.parse(stored);
                    if (Array.isArray(data)) {
                        let item = data.find(i => i.id === navId);
                        if (item) pinned = item.pinned || [];
                    }
                }
                
                let allPinnables = nav.querySelectorAll('[vibe\\:nav\\:pin-id]:not(.vibe-nav-pinned-shortcut):not([vibe\\:nav\\:pinned-shortcut-for]):not(.vibe-nav-group-flyout-content *):not([vibe\\:nav\\:group-flyout-content] *)');
                let validPinnables = Array.from(allPinnables).filter(e => !(e.closest('.vibe-nav-type-group, [vibe\\:nav\\:pin-type="group"]') && e.getAttribute('vibe:nav:pin-type') !== 'group'));
                let validIds = validPinnables.map(e => e.getAttribute('vibe:nav:pin-id'));
                let validPinned = pinned.filter(id => validIds.includes(id));
                
                // 1. Fix FOUC for pinned count
                if (container) {
                    let maxpin = {{ $maxpin ?? 'null' }};
                    if (maxpin) {
                        let countEl = container.querySelector('[x-text*="pinned.length"]');
                        if (countEl) countEl.textContent = validPinned.length + ' / ' + maxpin;
                    }
                }

                // 2. Pre-set pin button state using .is-pinned class
                validPinnables.forEach(el => {
                    let btn = el.querySelector('.vibe-nav-pin-btn, [vibe\\:nav\\:pin-btn]');
                    if (btn) {
                        let isPinned = validPinned.includes(el.getAttribute('vibe:nav:pin-id'));
                        btn.classList.toggle('is-pinned', isPinned);
                        if (pinnableNav) {
                            btn.style.display = '';
                        }
                    }
                });

                if (!container) return;

                // Mark with count=0 so Alpine init() knows script ran with 0 items
                container._vibeFoucPopulated = 0;

                if (!validPinned.length) return;

                let pinnedWrapper = container.querySelector('.vibe-nav-pinned-items, [vibe\\:nav\\:pinned-items]');
                if (!pinnedWrapper) return;

                // Clear any existing shortcuts first to guarantee no duplicate
                pinnedWrapper.querySelectorAll('.vibe-nav-pinned-shortcut, [vibe\\:nav\\:pinned-shortcut-for]').forEach(el => el.remove());

                let insertedCount = 0;
                validPinned.forEach(id => {
                    let el = Array.from(allPinnables).find(e => e.getAttribute('vibe:nav:pin-id') === id);
                    if (el && window.VibeNavBuilder) {
                        pinnedWrapper.appendChild(window.VibeNavBuilder.buildShortcut(el));
                        insertedCount++;
                    }
                });

                // Tell Alpine how many items were inserted — used to skip _movePinnedItems() on init
                container._vibeFoucPopulated = insertedCount;
                container.style.display = insertedCount > 0 ? '' : 'none';

            } catch (e) {}
        })();

        if (!window.__vibeNavFloatingTooltipInit) {
            window.__vibeNavFloatingTooltipInit = true;

            function getFloatingTooltip() {
                let el = document.getElementById('vibe-nav-floating-tooltip');
                if (!el || !document.body.contains(el)) {
                    if (el) el.remove();
                    el = document.createElement('div');
                    el.id = 'vibe-nav-floating-tooltip';
                    el.className = 'vibe-nav-tooltip fixed pointer-events-none z-[99999] px-2.5 py-1.5 rounded-lg bg-popover text-popover-foreground border border-border text-xs font-medium shadow-xl whitespace-nowrap flex items-center gap-1.5 transition-opacity duration-150 opacity-0';
                    el.style.display = 'none';
                    el.style.top = '0px';
                    el.style.left = '0px';
                    document.body.appendChild(el);
                }
                return el;
            }

            function getFloatingFlyout() {
                let el = document.getElementById('vibe-nav-floating-flyout');
                if (!el || !document.body.contains(el)) {
                    if (el) el.remove();
                    el = document.createElement('div');
                    el.id = 'vibe-nav-floating-flyout';
                    el.className = 'vibe-nav-flyout fixed z-[99999] min-w-[120px] w-max max-w-[180px] p-1 rounded-lg bg-popover text-popover-foreground border border-border shadow-xl transition-all duration-150 opacity-0 pointer-events-auto flex flex-col [&_a]:w-full! [&_a]:h-auto! [&_a]:px-2.5! [&_a]:py-1.5! [&_a]:text-xs! [&_a]:font-medium! [&_a]:rounded-md! [&_a]:justify-start! [&_a]:mx-0! [&_a>div]:max-w-[100vw]! [&_a>div]:opacity-100! [&_a>div]:ml-0! [&_a>div]:flex! [&_a>div]:block!';
                    el.style.display = 'none';
                    el.style.top = '0px';
                    el.style.left = '0px';
                    document.body.appendChild(el);

                    el.addEventListener('mouseenter', function() {
                        clearTimeout(flyoutHideTimeout);
                    });

                    el.addEventListener('mouseleave', function() {
                        hideFlyout();
                    });
                }
                return el;
            }

            let currentHovered = null;
            let currentFlyoutTarget = null;
            let flyoutHideTimeout = null;

            function hideTooltip() {
                currentHovered = null;
                let tooltip = getFloatingTooltip();
                tooltip.style.opacity = '0';
                tooltip.style.display = 'none';
            }

            function hideFlyout() {
                clearTimeout(flyoutHideTimeout);
                flyoutHideTimeout = setTimeout(() => {
                    currentFlyoutTarget = null;
                    let flyout = getFloatingFlyout();
                    flyout.style.opacity = '0';
                    setTimeout(() => {
                        if (!currentFlyoutTarget) flyout.style.display = 'none';
                    }, 150);
                }, 150);
            }

            document.addEventListener('mouseover', function(e) {
                let flyoutPanel = e.target.closest('#vibe-nav-floating-flyout');
                if (flyoutPanel) {
                    clearTimeout(flyoutHideTimeout);
                    hideTooltip();
                    return;
                }

                let sheet = e.target.closest('.is-minified');
                if (!sheet) {
                    hideTooltip();
                    hideFlyout();
                    return;
                }

                // 1. Check if hovering a group trigger in minified mode
                let groupWrapper = e.target.closest('.group\\/group-wrapper, .vibe-nav-type-group, [vibe\\:nav\\:pin-type="group"]');
                let groupTrigger = e.target.closest('.vibe-nav-group-trigger, [vibe\\:nav\\:group-trigger]');

                if (groupWrapper && (groupTrigger || groupWrapper.contains(e.target))) {
                    let groupContent = groupWrapper.querySelector('.vibe-nav-group-flyout-content, [vibe\\:nav\\:group-flyout-content]');
                    if (groupContent) {
                        hideTooltip();
                        clearTimeout(flyoutHideTimeout);

                        let targetBtn = groupTrigger || groupWrapper.querySelector('button') || groupWrapper;
                        if (currentFlyoutTarget !== targetBtn) {
                            currentFlyoutTarget = targetBtn;
                            let flyout = getFloatingFlyout();
                            flyout.replaceChildren(
                    ...Array.from(groupContent.childNodes, (node) => node.cloneNode(true))
                );

                            let rect = targetBtn.getBoundingClientRect();
                            flyout.style.display = 'flex';
                            let topPos = Math.max(8, Math.min(rect.top, window.innerHeight - 300));
                            flyout.style.top = topPos + 'px';
                            flyout.style.left = (rect.right + 10) + 'px';

                            requestAnimationFrame(() => {
                                if (currentFlyoutTarget === targetBtn) {
                                    flyout.style.opacity = '1';
                                }
                            });
                        }
                        return;
                    }
                }

                // 2. Normal Item Tooltip
                let target = e.target.closest('[vibe\\:nav\\:pin-title], [vibe\\:nav\\:tooltip]');
                if (!target || target.closest('.vibe-nav-group-trigger, [vibe\\:nav\\:group-trigger]') || target.closest('.vibe-nav-type-group, [vibe\\:nav\\:pin-type="group"]')) {
                    return;
                }

                if (target.closest('.vibe-nav-pin-btn, [vibe\\:nav\\:pin-btn]')) {
                    hideTooltip();
                    return;
                }

                let title = target.getAttribute('vibe:nav:tooltip') || target.getAttribute('vibe:nav:pin-title');
                if (!title || !title.trim()) return;

                hideFlyout();
                currentHovered = target;
                let tooltip = getFloatingTooltip();
                tooltip.textContent = title.trim();
                let rect = target.getBoundingClientRect();
                tooltip.style.display = 'flex';
                tooltip.style.top = (rect.top + rect.height / 2) + 'px';
                tooltip.style.left = (rect.right + 10) + 'px';
                tooltip.style.transform = 'translateY(-50%)';

                requestAnimationFrame(() => {
                    if (currentHovered === target) {
                        tooltip.style.opacity = '1';
                    }
                });
            });

            document.addEventListener('mouseout', function(e) {
                let target = e.target.closest('[vibe\\:nav\\:pin-title], [vibe\\:nav\\:tooltip]');
                if (target && target === currentHovered) {
                    hideTooltip();
                }

                let groupTrigger = e.target.closest('.vibe-nav-group-trigger, [vibe\\:nav\\:group-trigger], .group\\/group-wrapper');
                if (groupTrigger && groupTrigger.contains(currentFlyoutTarget)) {
                    hideFlyout();
                }
            });

            window.addEventListener('scroll', function() {
                if (!currentHovered && !currentFlyoutTarget) return;
                hideTooltip();
                hideFlyout();
            }, true);

            document.addEventListener('livewire:navigated', function() {
                hideTooltip();
                hideFlyout();
            });
        }
    </script>
</nav>
