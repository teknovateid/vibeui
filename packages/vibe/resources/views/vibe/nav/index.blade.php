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
            this._movePinnedItems(true);
            this.saveToStorage();
        },
        isPinned(id) {
            return this.pinned.includes(id);
        },
        _waitNodeAnimations(node, timeoutMs = 320) {
            const anims = typeof node.getAnimations === 'function' ? node.getAnimations({ subtree: true }) : [];
            if (anims.length === 0) return Promise.resolve();
            return Promise.race([
                Promise.allSettled(anims.map(a => a.finished)),
                new Promise(resolve => setTimeout(resolve, timeoutMs)),
            ]);
        },
        _movePinnedItems(animate = false) {
            let container = this.$el.querySelector('.vibe-nav-pinned-container, [vibe\\:nav\\:pinned-container]');
            if (!container) return;

            let pinnedWrapper = container.querySelector('.vibe-nav-pinned-items, [vibe\\:nav\\:pinned-items]');
            if (!pinnedWrapper) return;

            // Update .is-pinned class on all source pinnable items immediately
            let allPinnable = Array.from(this.$el.querySelectorAll('[vibe\\:nav\\:pin-id]:not(.vibe-nav-pinned-shortcut):not([vibe\\:nav\\:pinned-shortcut-for]):not(.vibe-nav-group-flyout-content *):not([vibe\\:nav\\:group-flyout-content] *)'));
            allPinnable.forEach(el => {
                if (el.closest('.vibe-nav-type-group, [vibe\\:nav\\:pin-type=group]') && el.getAttribute('vibe:nav:pin-type') !== 'group') return;
                let btn = el.querySelector('.vibe-nav-pin-btn, [vibe\\:nav\\:pin-btn]');
                if (btn) {
                    let isPinned = this.pinned.includes(el.getAttribute('vibe:nav:pin-id'));
                    btn.classList.toggle('is-pinned', isPinned);
                }
            });

            let validItems = [];
            this.pinned.forEach(id => {
                let el = allPinnable.find(e => e.getAttribute('vibe:nav:pin-id') === id);
                if (el && window.VibeNavBuilder) {
                    validItems.push({ id, el });
                }
            });

            if (animate) {
                container.classList.add('is-ready');
                pinnedWrapper.classList.add('is-ready');
            }

            if (validItems.length === 0) {
                let existingShortcuts = Array.from(pinnedWrapper.querySelectorAll('.vibe-nav-pinned-shortcut, [vibe\\:nav\\:pinned-shortcut-for]'));
                if (!animate || container.style.display === 'none' || existingShortcuts.length === 0) {
                    existingShortcuts.forEach(el => el.remove());
                    container.removeAttribute('data-closing');
                    container.style.display = 'none';
                    return;
                }

                existingShortcuts.forEach(el => {
                    el.setAttribute('data-closing', '');
                    el.style.pointerEvents = 'none';
                });
                container.setAttribute('data-closing', '');

                this._waitNodeAnimations(container).then(() => {
                    if (!container.hasAttribute('data-closing')) return;
                    pinnedWrapper.querySelectorAll('.vibe-nav-pinned-shortcut, [vibe\\:nav\\:pinned-shortcut-for]').forEach(el => el.remove());
                    container.removeAttribute('data-closing');
                    container.style.display = 'none';
                });
                return;
            }

            // Show container before inserting new shortcuts so @starting-style runs cleanly
            container.removeAttribute('data-closing');
            container.style.display = '';

            let existingMap = new Map();
            Array.from(pinnedWrapper.querySelectorAll('.vibe-nav-pinned-shortcut, [vibe\\:nav\\:pinned-shortcut-for]')).forEach(el => {
                let keyId = el.getAttribute('vibe:nav:pinned-shortcut-for');
                if (!keyId || el.hasAttribute('data-closing')) {
                    el.remove();
                    return;
                }
                if (validItems.some(item => item.id === keyId) && !existingMap.has(keyId)) {
                    existingMap.set(keyId, el);
                } else if (animate) {
                    el.setAttribute('data-closing', '');
                    el.setAttribute('aria-hidden', 'true');
                    el.style.pointerEvents = 'none';
                    this._waitNodeAnimations(el).then(() => {
                        if (el.hasAttribute('data-closing')) el.remove();
                    });
                } else {
                    el.remove();
                }
            });

            validItems.forEach(({ id, el }) => {
                let shortcut = existingMap.get(id);
                if (!shortcut) {
                    shortcut = window.VibeNavBuilder.buildShortcut(el);
                    pinnedWrapper.appendChild(shortcut);
                } else if (!animate) {
                    pinnedWrapper.appendChild(shortcut);
                }
            });
        }
    };
})()" @if(!$attributes->has('aria-label') && !$attributes->has('aria-labelledby')) aria-label="Navigation" @endif {{ $attributes->twMerge(['class' => $navBaseClasses]) }}>

    <svg aria-hidden="true" class="hidden" width="0" height="0" style="position:absolute;width:0;height:0;overflow:hidden"><defs><symbol id="vibe-nav-icon-pin-solid" viewBox="0 0 24 24"><path d="M19.184 7.805l-2.965-2.967C14.192 2.809 13.18 1.795 12.09 2.035c-1.088.24-1.581 1.586-2.568 4.28L8.854 8.138c-.263.718-.395 1.077-.632 1.355a2.5 2.5 0 0 1-.36.331c-.296.213-.664.315-1.4.518-1.661.458-2.492.687-2.804 1.23-.136.235-.206.502-.204.773.004.627.613 1.236 1.83 2.455l1.415 1.416-4.476 4.48a.75.75 0 1 0 1.079 1.08l4.476-4.48 1.466 1.467c1.225 1.227 1.838 1.84 2.469 1.841.266 0 .527-.069.758-.201.548-.312.778-1.149 1.238-2.821.202-.735.304-1.103.516-1.399.093-.13.201-.248.322-.352.275-.239.632-.373 1.345-.641l1.844-.693c2.664-1.001 3.996-1.501 4.23-2.587.235-1.085-.77-2.092-2.783-4.106Z"/></symbol><symbol id="vibe-nav-icon-pin-outline" viewBox="0 0 24 24"><path d="M2 22l4.653-4.658M19.072 8.036L15.99 4.95C13.882 2.84 12.829 1.786 11.697 2.036c-1.131.25-1.644 1.65-2.67 4.45L8.332 8.382c-.273.746-.41 1.12-.656 1.408a2.5 2.5 0 0 1-.374.345c-.308.222-.69.327-1.457.538-1.726.476-2.589.714-2.914 1.279a1.5 1.5 0 0 0-.212.803c.004.652.637 1.286 1.903 2.553l4.117 4.12c1.274 1.276 1.911 1.914 2.567 1.915a1.5 1.5 0 0 0 .788-.208c.57-.325.809-1.195 1.288-2.934.21-.764.315-1.147.536-1.455.097-.134.209-.257.334-.366.286-.248.657-.387 1.399-.666l1.917-.72c2.77-1.04 4.154-1.56 4.398-2.69.244-1.128-.802-2.175-2.894-4.269Z"/></symbol></defs></svg>

    {{ $slot }}

    @pushOnce('head', 'vibe-nav-builder-script')
    <script data-navigate-once="true">
        if (!window.__vibeNavPinGuardInitialized) {
            window.__vibeNavPinGuardInitialized = true;
            // Register in <head> capture phase BEFORE Livewire's x-navigate mousedown/mouseup/keydown/click listeners
            var getPinBtnFromEvent = function(e) {
                var t = e && e.target;
                if (t && t.nodeType === 3) t = t.parentElement;
                return t && typeof t.closest === 'function' ? t.closest('.vibe-nav-pin-btn, [vibe\\:nav\\:pin-btn]') : null;
            };
            var triggerPinToggle = function(pinBtn) {
                var nav = pinBtn.closest('nav');
                var target = pinBtn.closest('[vibe\\:nav\\:pin-id]');
                var pinId = target?.getAttribute('vibe:nav:pin-id');
                if (nav && pinId) {
                    var data = (window.Alpine && typeof window.Alpine.$data === 'function')
                        ? window.Alpine.$data(nav)
                        : nav._x_dataStack?.[0];
                    if (data && typeof data.togglePin === 'function') {
                        data.togglePin(pinId);
                    }
                }
            };
            ['pointerdown', 'mousedown', 'pointerup', 'mouseup'].forEach(function(evtName) {
                document.addEventListener(evtName, function(e) {
                    if (!getPinBtnFromEvent(e)) return;
                    e.preventDefault();
                    e.stopPropagation();
                    e.stopImmediatePropagation();
                }, true);
            });
            document.addEventListener('click', function(e) {
                var pinBtn = getPinBtnFromEvent(e);
                if (!pinBtn) return;
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
                triggerPinToggle(pinBtn);
            }, true);
            document.addEventListener('keydown', function(e) {
                if (e.key !== 'Enter' && e.key !== ' ') return;
                var pinBtn = getPinBtnFromEvent(e);
                if (!pinBtn) return;
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
                triggerPinToggle(pinBtn);
            }, true);
        }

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

                let stored = localStorage.getItem(key);
                let navItem = null;
                let pinned = [];
                let navId = nav.getAttribute('vibe:nav:id') || nav.id || '{{ $navId }}';
                if (stored) {
                    let data = JSON.parse(stored);
                    if (Array.isArray(data)) {
                        navItem = data.find(i => i.id === navId) || null;
                        if (navItem) pinned = navItem.pinned || [];
                    }
                }

                // 0. Restore persisted group & label open/closed states in a single pass
                if (navItem) {
                    nav.querySelectorAll('[data-nav-persist="group"]').forEach(el => {
                        let groupId = el.getAttribute('data-nav-group-id');
                        if (!groupId || !navItem.groups || navItem.groups[groupId] === undefined) return;
                        let saved = navItem.groups[groupId];
                        let isActive = el.getAttribute('data-nav-active') === '1';
                        let grid = document.getElementById(el.getAttribute('data-nav-grid-id'));
                        let chevron = document.getElementById(el.getAttribute('data-nav-chevron-id'));
                        if (saved === false && !isActive) {
                            if (grid) {
                                grid.style.gridTemplateRows = '0fr';
                                grid.classList.remove('is-open');
                                grid.setAttribute('aria-hidden', 'true');
                                grid.setAttribute('inert', '');
                            }
                            if (chevron) chevron.style.transform = 'rotate(-90deg)';
                        } else if (saved === true) {
                            if (grid) {
                                grid.style.gridTemplateRows = '1fr';
                                grid.classList.add('is-open');
                                grid.setAttribute('aria-hidden', 'false');
                                grid.removeAttribute('inert');
                            }
                            if (chevron) chevron.style.transform = 'none';
                        }
                    });

                    nav.querySelectorAll('[data-nav-persist="label"]').forEach(el => {
                        let labelId = el.getAttribute('data-nav-label-id');
                        let isActive = el.getAttribute('data-nav-active') === '1';
                        let savedOpen = el.getAttribute('data-nav-default-open') === '1';
                        if (!isActive && labelId && navItem.labels && navItem.labels[labelId] !== undefined) {
                            savedOpen = Boolean(navItem.labels[labelId]);
                        }
                        let grid = document.getElementById(el.getAttribute('data-nav-grid-id'));
                        let chevron = document.getElementById(el.getAttribute('data-nav-chevron-id'));
                        if (grid) {
                            grid.style.gridTemplateRows = savedOpen ? '1fr' : '0fr';
                            grid.classList.toggle('is-open', Boolean(savedOpen));
                            grid.setAttribute('aria-hidden', savedOpen ? 'false' : 'true');
                            if (savedOpen) { grid.removeAttribute('inert'); } else { grid.setAttribute('inert', ''); }
                        }
                        if (chevron) chevron.style.transform = savedOpen ? 'none' : 'rotate(-90deg)';
                    });
                }

                let container = nav.querySelector('.vibe-nav-pinned-container, [vibe\\:nav\\:pinned-container]');
                let pinnableNav = {{ $pinnable ? 'true' : 'false' }};
                if (!container && !pinnableNav) return;
                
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
    </script>

    @pushOnce('head', 'vibe-nav-floating-script')
    <script data-navigate-once="true">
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
                    let explicitFlyout = groupWrapper.querySelector('.vibe-nav-group-flyout-content, [vibe\\:nav\\:group-flyout-content]');
                    let groupContent = explicitFlyout || groupWrapper.querySelector('.vibe-nav-group-content');
                    if (groupContent) {
                        hideTooltip();
                        clearTimeout(flyoutHideTimeout);

                        let targetBtn = groupTrigger || groupWrapper.querySelector('button') || groupWrapper;
                        if (currentFlyoutTarget !== targetBtn) {
                            currentFlyoutTarget = targetBtn;
                            let flyout = getFloatingFlyout();
                            if (explicitFlyout) {
                                flyout.replaceChildren(
                                    ...Array.from(explicitFlyout.childNodes, (node) => node.cloneNode(true))
                                );
                            } else {
                                let wrapper = document.createElement('div');
                                wrapper.className = 'flex flex-col gap-0.5';
                                Array.from(groupContent.childNodes).forEach((node) => {
                                    let clone = node.cloneNode(true);
                                    if (clone.nodeType === 1) {
                                        clone.removeAttribute('inert');
                                        clone.removeAttribute('aria-hidden');
                                        clone.querySelectorAll?.('[inert], [aria-hidden="true"]').forEach((child) => {
                                            child.removeAttribute('inert');
                                            if (!child.matches('svg, [aria-hidden="true"].vibe-nav-pin-icon')) {
                                                child.removeAttribute('aria-hidden');
                                            }
                                        });
                                    }
                                    wrapper.appendChild(clone);
                                });
                                flyout.replaceChildren(wrapper);
                            }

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
    @endPushOnce
</nav>
