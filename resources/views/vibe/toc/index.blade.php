@blaze

@props([
    'title' => __('vibe/toc.title'),
    'selector' => '',       // e.g. '#docs-content' or 'main'
    'levels' => 'h2, h3',     // Headings to scan in auto-mode
    'offset' => 40,           // Scroll offset in pixels for header clearance
    'collapsible' => false,   // Show mobile quick-jump bar
    'bordered' => true,       // Left border rail
    'id' => null,
])

@php
    $tocId = $id ?? 'vibe-toc-' . bin2hex(random_bytes(4));
    $hasSlot = $slot->isNotEmpty();
@endphp

<div 
    id="{{ $tocId }}"
    vibe:toc="{{ $tocId }}"
    vibe:toc:selector="{{ $selector }}"
    vibe:toc:levels="{{ $levels }}"
    vibe:toc:offset="{{ $offset }}"
    x-data="(function() {
        let activeEl = document.querySelector('#{{ $tocId }} [vibe\\:toc\\:href].font-semibold');
        let initialId = activeEl ? activeEl.getAttribute('vibe:toc:href') : '';
        let isTicking = false;

        return {
            activeId: initialId,
            selector: '{{ $selector }}',
            levels: '{{ $levels }}',
            offset: {{ (int) $offset }},
            isOpenMobile: false,
            isClickScrolling: false,
            clickScrollTimeout: null,
            init() {
                let onScroll = () => {
                    if (this.isClickScrolling) return;
                    if (!isTicking) {
                        window.requestAnimationFrame(() => {
                            if (!this.isClickScrolling) {
                                this.updateActive();
                            }
                            isTicking = false;
                        });
                        isTicking = true;
                    }
                };

                let scrollContainer = this.getScrollContainer();
                if (scrollContainer && scrollContainer !== window) {
                    scrollContainer.addEventListener('scroll', onScroll, { passive: true });
                }
                window.addEventListener('scroll', onScroll, { passive: true });
                window.addEventListener('resize', onScroll, { passive: true });

                this.$nextTick(() => {
                    this.updateActive();
                });
            },
            getScrollContainer() {
                if (window.VibeCore) return window.VibeCore.getScrollContainer(this.$el);
                let scrollEl = document.querySelector('.scroll-main, #docs-main-scroll');
                if (scrollEl) {
                    let st = window.getComputedStyle(scrollEl);
                    if (st.overflowY === 'auto' || st.overflowY === 'scroll') return scrollEl;
                }

                let parent = this.$el.parentElement;
                while (parent && parent !== document.body) {
                    let style = window.getComputedStyle(parent);
                    if (style.overflowY === 'auto' || style.overflowY === 'scroll') {
                        return parent;
                    }
                    parent = parent.parentElement;
                }
                return window;
            },
            getEffectiveOffset() {
                if (this.offset !== 40) return this.offset;
                if (window.VibeCore) return window.VibeCore.getStickyHeaderOffset(this.getScrollContainer(), 40);
                let scrollContainer = this.getScrollContainer();
                let stickyHeader = (scrollContainer && scrollContainer !== window)
                    ? scrollContainer.querySelector('header.vibe-header-variant-sticky, header.sticky, .has-sticky-header > header')
                    : document.querySelector('header.vibe-header-variant-sticky, header.sticky, header.topbar-header');
                if (stickyHeader && (!scrollContainer || scrollContainer === window)) {
                    let pos = window.getComputedStyle(stickyHeader).position;
                    if (pos !== 'sticky' && pos !== 'fixed') stickyHeader = null;
                }
                if (stickyHeader) {
                    return (stickyHeader.offsetHeight || 56) + 24;
                }
                return 40;
            },
            updateActive() {
                if (this.isClickScrolling) return;

                let scrollContainer = this.getScrollContainer();
                let links = this.$el.querySelectorAll('[vibe\\:toc\\:href]');
                if (!links.length) return;

                // Collect tracked heading elements (use el.id directly, never section.id)
                let seen = new Set();
                let items = [];
                links.forEach(link => {
                    let id = link.getAttribute('vibe:toc:href');
                    if (id && !seen.has(id)) {
                        seen.add(id);
                        let el = document.getElementById(id);
                        if (el) {
                            items.push({ id, el });
                        }
                    }
                });

                if (!items.length) return;

                let scrollTop = (scrollContainer === window) ? window.scrollY : scrollContainer.scrollTop;
                let scrollHeight = (scrollContainer === window) ? document.documentElement.scrollHeight : scrollContainer.scrollHeight;
                let clientHeight = (scrollContainer === window) ? window.innerHeight : scrollContainer.clientHeight;

                // 1. Near the very top: highlight first item
                if (scrollTop < 50) {
                    this.setActive(items[0].id);
                    return;
                }

                // 2. Near the very bottom: highlight last item
                if (scrollTop + clientHeight >= scrollHeight - 30) {
                    this.setActive(items[items.length - 1].id);
                    return;
                }

                // 3. High-Precision Range & Boundary Evaluation
                let containerRect = (scrollContainer === window) 
                    ? { top: 0, bottom: window.innerHeight } 
                    : scrollContainer.getBoundingClientRect();
                
                let threshold = this.getEffectiveOffset() + 40;
                let activeId = null;

                for (let i = 0; i < items.length; i++) {
                    let item = items[i];
                    let rect = item.el.getBoundingClientRect();
                    let top = rect.top - containerRect.top;
                    
                    // The section boundary extends from its top to the top of the next section
                    let bottom;
                    if (i < items.length - 1) {
                        let nextRect = items[i + 1].el.getBoundingClientRect();
                        bottom = nextRect.top - containerRect.top;
                    } else {
                        bottom = rect.bottom - containerRect.top;
                    }

                    if (top <= threshold && bottom > threshold) {
                        activeId = item.id;
                        break;
                    }
                }

                // Fallback: if not caught by boundary, find last heading above threshold
                if (!activeId) {
                    for (let i = 0; i < items.length; i++) {
                        let rect = items[i].el.getBoundingClientRect();
                        if (rect.top - containerRect.top <= threshold) {
                            activeId = items[i].id;
                        } else {
                            break;
                        }
                    }
                }

                if (activeId) {
                    this.setActive(activeId);
                }
            },
            setActive(id) {
                if (!id) return;
                this.activeId = id;

                let links = this.$el.querySelectorAll('[vibe\\:toc\\:href]');
                links.forEach(link => {
                    let isCurrent = link.getAttribute('vibe:toc:href') === id;
                    if (isCurrent) {
                        link.classList.add('text-card-foreground', 'font-semibold', 'border-primary', 'bg-muted/60');
                        link.classList.remove('text-muted-foreground', 'border-transparent');
                        link.setAttribute('aria-current', 'location');
                    } else {
                        link.classList.remove('text-card-foreground', 'font-semibold', 'border-primary', 'bg-muted/60');
                        link.classList.add('text-muted-foreground', 'border-transparent');
                        link.removeAttribute('aria-current');
                    }
                });
            },
            scrollTo(id, e) {
                if (e) {
                    e.preventDefault();
                }
                let el = document.getElementById(id);
                if (!el) return;

                // Ensure section heading can receive focus after anchor navigation
                if (!el.hasAttribute('tabindex')) {
                    el.setAttribute('tabindex', '-1');
                }
                try { el.focus({ preventScroll: true }); } catch {}

                // Immediately lock active state to target id
                this.setActive(id);
                this.isOpenMobile = false;

                const prefersReduced = typeof window.matchMedia === 'function' && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                const scrollBehavior = prefersReduced ? 'auto' : 'smooth';

                // Lock scrollspy for 800ms during smooth scroll animation
                this.isClickScrolling = !prefersReduced;
                if (this.clickScrollTimeout) {
                    clearTimeout(this.clickScrollTimeout);
                }

                let scrollContainer = this.getScrollContainer();
                let effectiveOffset = this.getEffectiveOffset();

                if (scrollContainer === window || scrollContainer === document.documentElement || scrollContainer === document.body) {
                    let top = el.getBoundingClientRect().top + window.scrollY - effectiveOffset;
                    window.scrollTo({ top: top, behavior: scrollBehavior });
                } else {
                    let containerRect = scrollContainer.getBoundingClientRect();
                    let elRect = el.getBoundingClientRect();
                    let currentScrollTop = scrollContainer.scrollTop;
                    let targetScrollTop = currentScrollTop + (elRect.top - containerRect.top) - effectiveOffset;

                    scrollContainer.scrollTo({
                        top: targetScrollTop,
                        behavior: scrollBehavior
                    });
                }

                // Release lock after smooth scroll animation settles
                if (!prefersReduced) {
                    this.clickScrollTimeout = setTimeout(() => {
                        this.isClickScrolling = false;
                    }, 800);
                }
            }
        };
    })()"
    {{ $attributes->twMerge(['class' => 'vibe-toc w-full text-xs bg-card text-card-foreground border border-border p-4 shadow-2xs']) }}
>
    {{-- ─── Mobile Accordion / Quick Jump (Zero CLS on mobile) ─── --}}
    <div class="md:hidden">
        <button 
            type="button" 
            @click="isOpenMobile = !isOpenMobile"
            :aria-expanded="isOpenMobile ? 'true' : 'false'"
            aria-controls="{{ $tocId }}-mobile-list"
            class="flex w-full items-center justify-between font-medium text-card-foreground text-xs select-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-md cursor-pointer"
        >
            <div class="flex items-center gap-2">
                <svg class="size-4 text-muted-foreground" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 7H4M14 12H4M16 17H4" />
                </svg>
                <span>{{ $title }}</span>
            </div>
            <svg 
                class="size-4 text-muted-foreground transition-transform duration-200"
                :class="isOpenMobile ? 'rotate-180' : ''"
                aria-hidden="true"
                xmlns="http://www.w3.org/2000/svg" 
                viewBox="0 0 24 24" 
                fill="none" 
                stroke="currentColor" 
                stroke-width="1.5" 
                stroke-linecap="round" 
                stroke-linejoin="round"
            >
                <path d="M19 9l-7 6-7-6" />
            </svg>
        </button>

        <div 
            id="{{ $tocId }}-mobile-list"
            role="navigation"
            aria-label="{{ $title ?: __('vibe/toc.title') }}"
            x-show="isOpenMobile" 
            x-collapse 
            style="display: none;" 
            class="vibe-toc-mobile-items mt-3 pt-3 border-t border-border space-y-1"
            vibe:toc:mobile-items
        >
            @if ($hasSlot)
                <ul class="space-y-1">
                    {{ $slot }}
                </ul>
            @endif
        </div>
    </div>

    {{-- ─── Desktop Sticky TOC ─── --}}
    <nav aria-label="{{ $title ?: __('vibe/toc.title') }}" class="hidden md:flex flex-col gap-3">
        @if ($title)
            <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-card-foreground">
                <svg class="size-3.5 text-muted-foreground" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 7H4M14 12H4M16 17H4" />
                </svg>
                <span>{{ $title }}</span>
            </div>
        @endif

        <div class="relative {{ $bordered ? 'border-l border-border' : '' }}">
            @if ($hasSlot)
                <ul class="vibe-toc-items space-y-0.5" vibe:toc:items>
                    {{ $slot }}
                </ul>
            @else
                <ul class="vibe-toc-items space-y-0.5" vibe:toc:items>
                    <!-- Pre-rendered via synchronous anti-FOUC script below -->
                </ul>
            @endif
        </div>
    </nav>

    @if (!$hasSlot)
        <script>
            (function() {
                try {
                    let scriptEl = document.currentScript;
                    let root = scriptEl ? scriptEl.closest('.vibe-toc, [vibe\\:toc]') : document.getElementById('{{ $tocId }}');
                    if (!root) return;

                    let selector = root.getAttribute('vibe:toc:selector') || '{{ $selector }}';
                    let levels = root.getAttribute('vibe:toc:levels') || '{{ $levels }}';
                    let offset = parseInt(root.getAttribute('vibe:toc:offset') || '{{ $offset }}', 10);

                    let populate = function() {
                        let container = selector ? document.querySelector(selector) : document.querySelector('main');
                        if (!container) return;

                        let selectors = levels.split(',').map(s => s.trim()).filter(Boolean);
                        let headingElements = Array.from(container.querySelectorAll(selectors.join(', '))).filter(el => {
                            return !el.closest('.vibe-toc-ignore, [vibe\\:toc\\:ignore], [id$="-canvas"], [id$="-wrapper"], [wire\\:offline]');
                        });
                        if (!headingElements.length) return;

                        let ul = root.querySelector('.vibe-toc-items, [vibe\\:toc\\:items]');
                        if (ul) ul.replaceChildren();

                        let mobileContainer = root.querySelector('.vibe-toc-mobile-items, [vibe\\:toc\\:mobile-items]');
                        let mobileUl = null;
                        if (mobileContainer) {
                            mobileUl = mobileContainer.querySelector('ul');
                            if (!mobileUl) {
                                mobileUl = document.createElement('ul');
                                mobileUl.className = 'space-y-1';
                                mobileContainer.appendChild(mobileUl);
                            }
                            mobileUl.replaceChildren();
                        }

                        // Calculate which heading is truly in view RIGHT NOW strictly based on scroll position
                        let rawScrollEl = document.querySelector('.scroll-main, #docs-main-scroll');
                        let rawScrollStyle = rawScrollEl ? window.getComputedStyle(rawScrollEl) : null;
                        let scrollContainer = (rawScrollEl && rawScrollStyle && (rawScrollStyle.overflowY === 'auto' || rawScrollStyle.overflowY === 'scroll')) ? rawScrollEl : window;
                        let scrollTop = (scrollContainer === window) ? window.scrollY : (scrollContainer.scrollTop || 0);

                        let getScriptOffset = function(sc) {
                            if (offset !== 40) return offset;
                            let sHeader = (sc && sc !== window)
                                ? sc.querySelector('header.vibe-header-variant-sticky, header.sticky, .has-sticky-header > header')
                                : document.querySelector('header.vibe-header-variant-sticky, header.sticky, header.topbar-header');
                            if (sHeader && (!sc || sc === window)) {
                                let pos = window.getComputedStyle(sHeader).position;
                                if (pos !== 'sticky' && pos !== 'fixed') sHeader = null;
                            }
                            return sHeader ? ((sHeader.offsetHeight || 56) + 24) : 40;
                        };
                        let effectiveOffset = getScriptOffset(scrollContainer);

                        // === STEP 1: Assign unique IDs to all headings BEFORE calculating active ===
                        let headingIds = [];
                        headingElements.forEach((el, index) => {
                            let targetId = el.id;
                            if (!targetId) {
                                let slug = el.textContent.trim().toLowerCase()
                                    .replace(/[^\w\s-]/g, '')
                                    .replace(/[\s_-]+/g, '-')
                                    .replace(/^-+|-+$/g, '');
                                targetId = slug || ('toc-section-' + (index + 1));
                                // Deduplicate: append counter if slug already used by another element
                                let orig = targetId;
                                let count = 1;
                                while (document.getElementById(targetId) && document.getElementById(targetId) !== el) {
                                    targetId = orig + '-' + (count++);
                                }
                                el.id = targetId;
                            }
                            headingIds.push(targetId);
                        });

                        // === STEP 2: Calculate initial active ID using now-assigned heading IDs ===
                        let initialActiveId = '';
                        if (scrollTop < 50 && headingElements.length > 0) {
                            initialActiveId = headingIds[0];
                        } else {
                            let containerRect = (scrollContainer === window) ? { top: 0 } : scrollContainer.getBoundingClientRect();
                            let threshold = effectiveOffset + 40;

                            for (let i = 0; i < headingElements.length; i++) {
                                let rect = headingElements[i].getBoundingClientRect();
                                let top = rect.top - containerRect.top;

                                let bottom;
                                if (i < headingElements.length - 1) {
                                    bottom = headingElements[i + 1].getBoundingClientRect().top - containerRect.top;
                                } else {
                                    bottom = rect.bottom - containerRect.top;
                                }

                                if (top <= threshold && bottom > threshold) {
                                    initialActiveId = headingIds[i];
                                    break;
                                }
                            }
                        }

                        // === STEP 3: Render TOC items ===
                        headingElements.forEach((el, index) => {
                            // IDs already assigned in STEP 1 — just read from headingIds
                            let targetId = headingIds[index];

                            if (!initialActiveId && index === 0) {
                                initialActiveId = targetId;
                            }

                            let isCurrent = (targetId === initialActiveId);
                            let text = el.textContent.trim();
                            let isH3 = el.tagName.toLowerCase() === 'h3';
                            let isH4 = el.tagName.toLowerCase() === 'h4';
                            let depthPadding = isH3 ? 'padding-left: 1.25rem; font-size: 0.725rem;' : (isH4 ? 'padding-left: 2rem; font-size: 0.7rem;' : 'padding-left: 0.75rem;');

                            let activeClasses = 'text-card-foreground font-semibold border-primary bg-muted/60';
                            let inactiveClasses = 'text-muted-foreground hover:text-card-foreground hover:border-border border-transparent';

                            // 1. Desktop item
                            if (ul) {
                                let li = document.createElement('li');
                                li.className = 'relative';
                                
                                let a = document.createElement('a');
                                a.href = '#' + targetId;
                                a.setAttribute('vibe:toc:href', targetId);
                                if (isCurrent) a.setAttribute('aria-current', 'location');
                                a.className = 'vibe-toc-link group flex items-center py-1 text-xs transition-all duration-150 border-s-2 -ms-px cursor-pointer select-none rounded-e-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring ' + (isCurrent ? activeClasses : inactiveClasses);
                                a.style.cssText = depthPadding;
                                
                                let span = document.createElement('span');
                                span.className = 'truncate leading-relaxed';
                                span.textContent = text;
                                a.appendChild(span);

                                a.addEventListener('click', function(e) {
                                    e.preventDefault();
                                    if (root._x_dataStack && root._x_dataStack[0]) {
                                        root._x_dataStack[0].scrollTo(targetId, e);
                                    } else {
                                        let target = document.getElementById(targetId);
                                        if (target) {
                                            if (!target.hasAttribute('tabindex')) target.setAttribute('tabindex', '-1');
                                            try { target.focus({ preventScroll: true }); } catch {}
                                            let behavior = (typeof window.matchMedia === 'function' && window.matchMedia('(prefers-reduced-motion: reduce)').matches) ? 'auto' : 'smooth';
                                            let scrollEl = scrollContainer;
                                            let effOffset = getScriptOffset(scrollEl);
                                            if (scrollEl === window) {
                                                let top = target.getBoundingClientRect().top + window.scrollY - effOffset;
                                                window.scrollTo({ top: top, behavior: behavior });
                                            } else {
                                                let cRect = scrollEl.getBoundingClientRect();
                                                let tRect = target.getBoundingClientRect();
                                                scrollEl.scrollTo({ top: scrollEl.scrollTop + (tRect.top - cRect.top) - effOffset, behavior: behavior });
                                            }
                                        }
                                    }
                                });

                                li.appendChild(a);
                                ul.appendChild(li);
                            }

                            // 2. Mobile item (if applicable)
                            if (mobileUl) {
                                let mLi = document.createElement('li');
                                let mA = document.createElement('a');
                                mA.href = '#' + targetId;
                                mA.setAttribute('vibe:toc:href', targetId);
                                if (isCurrent) mA.setAttribute('aria-current', 'location');
                                mA.className = 'vibe-toc-link block py-1.5 px-2 rounded-md transition-colors text-xs cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring ' + (isCurrent ? 'bg-muted text-foreground font-semibold' : 'text-muted-foreground hover:text-card-foreground hover:bg-muted/60');
                                if (isH3) mA.style.paddingInlineStart = '1.5rem';
                                if (isH4) mA.style.paddingInlineStart = '2.25rem';
                                mA.textContent = text;

                                mA.addEventListener('click', function(e) {
                                    e.preventDefault();
                                    if (root._x_dataStack && root._x_dataStack[0]) {
                                        root._x_dataStack[0].scrollTo(targetId, e);
                                    }
                                });
                                mLi.appendChild(mA);
                                mobileUl.appendChild(mLi);
                            }
                        });
                    };

                    // Run synchronously immediately during document parsing
                    populate();

                    // Also support Livewire SPA navigation (self-cleaning to prevent listener leaks)
                    var onNavigated = function() {
                        if (!root.isConnected) {
                            document.removeEventListener('livewire:navigated', onNavigated);
                            return;
                        }
                        populate();
                    };
                    document.addEventListener('livewire:navigated', onNavigated);
                } catch (e) {}
            })();
        </script>
    @endif
</div>
