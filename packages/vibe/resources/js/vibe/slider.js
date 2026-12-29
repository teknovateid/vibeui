/**
 * Vibe UI - Multi-Purpose Slider / Carousel Engine (<vibe:slider>)
 * Supports responsive multi-column grids, native scroll-snap, CSS order loop parking,
 * rAF scroll tracking, opt-in keyboard navigation, autoplay, pointer drag, and
 * unified <vibe:image.lightbox> fullscreen integration.
 */

const EDITABLE_SELECTOR = 'input, textarea, select, [contenteditable="true"], [role="textbox"], [role="slider"], [role="combobox"]';
const INTERACTIVE_SELECTOR = 'a[href], button, input, select, textarea, label, video[controls], audio[controls], [role="button"], [role="link"], [vibe\\:image]';
const STACKED_EFFECTS = new Set(['fade', 'zoom-fade', 'slide-up', 'ken-burns']);
const SCROLL_EFFECTS = new Set(['scale', 'coverflow', 'lift']);
const ALL_EFFECT_CLASSES = ['vibe-slider-effect-stacked', 'vibe-slider-effect-fade', 'vibe-slider-effect-zoom-fade', 'vibe-slider-effect-slide-up', 'vibe-slider-effect-ken-burns', 'vibe-slider-effect-scale', 'vibe-slider-effect-coverflow', 'vibe-slider-effect-lift'];

function getLightboxStore() {
    if (typeof window === 'undefined') return null;
    return (window.Alpine && typeof window.Alpine.store === 'function')
        ? (window.Alpine.store('vibeImageLightbox') || window.VibeImageLightbox)
        : window.VibeImageLightbox;
}

function prefersReducedMotion() {
    return typeof window !== 'undefined'
        && typeof window.matchMedia === 'function'
        && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

export function vibeSlider(config = {}) {
    return {
        id: config.id || 'vibe-slider',
        activeIndex: Math.max(0, parseInt(config.initial ?? 0, 10) || 0),
        settledIndex: Math.max(0, parseInt(config.initial ?? 0, 10) || 0),
        totalSlides: 0,
        visibleCols: 1,
        slides: [],
        orientation: config.orientation === 'vertical' ? 'vertical' : 'horizontal',
        align: ['start', 'center', 'end'].includes(config.align) ? config.align : 'start',
        step: config.step === 'page' ? 'page' : Math.max(1, parseInt(config.step ?? 1, 10) || 1),
        loop: Boolean(config.loop),
        effect: config.effect || 'slide',
        duration: config.duration ?? null,
        draggable: config.draggable ?? true,
        keyboard: Boolean(config.keyboard),
        fullscreen: Boolean(config.fullscreen),
        fullscreenSync: config.fullscreenSync ?? true,
        autoplayInterval: typeof config.autoplay === 'number'
            ? config.autoplay
            : (config.autoplay ? 4000 : 0),
        pauseOnHover: config.pauseOnHover ?? true,
        pauseOnFocus: config.pauseOnFocus ?? true,
        isPlaying: false,
        isPausedByHover: false,
        isPausedByFocus: false,
        isPausedByModal: false,
        isDragging: false,
        scrollProgress: 0,
        statusMessage: '',
        pendingTarget: null,
        pendingNavReplay: 0,
        _autoplayTimer: null,
        _scrollRaf: null,
        _settleTimer: null,
        _parkRestoreRaf1: null,
        _parkRestoreRaf2: null,
        _parkRestoreRaf3: null,
        _observer: null,
        _resizeObserver: null,
        _reducedMotionQuery: null,
        _onReducedMotionChange: null,
        _hasInitialized: false,
        _hasSettleEvent: false,
        _lastScrollPos: 0,
        _scriptedDeadline: 0,
        _isCompensating: false,
        _dragMoved: false,
        _touchStartX: 0,
        _touchStartY: 0,
        _i18n: config.i18n || {},

        get isVertical() {
            return this.orientation === 'vertical';
        },

        get isStacked() {
            return STACKED_EFFECTS.has(this.effect) && this.visibleCols <= 1 && !this.isVertical;
        },

        get isFade() {
            return this.isStacked;
        },

        get isSingleParkingLoop() {
            return this.loop && !this.isFade && this.visibleCols <= 1 && this.totalSlides >= 3;
        },

        get maxIndex() {
            if (this.totalSlides <= 0) return 0;
            if (this.isSingleParkingLoop || (this.align === 'center' && !this.isVertical && !this.isStacked)) {
                return this.totalSlides - 1;
            }
            const visible = Math.max(1, Math.floor(this.visibleCols));
            return Math.max(0, this.totalSlides - visible);
        },

        get pageSize() {
            return this.step === 'page'
                ? Math.max(1, Math.floor(this.visibleCols))
                : Math.max(1, this.step);
        },

        get navStops() {
            if (this.totalSlides <= 1) return [0];
            if (this.isSingleParkingLoop || this.pageSize === 1) {
                return Array.from({ length: this.maxIndex + 1 }, (_, i) => i);
            }
            const stops = [];
            for (let i = 0; i < this.maxIndex; i += this.pageSize) {
                stops.push(i);
            }
            if (stops[stops.length - 1] !== this.maxIndex) {
                stops.push(this.maxIndex);
            }
            return stops;
        },

        get activeStopIndex() {
            const stops = this.navStops;
            let best = 0;
            let bestDist = Infinity;
            stops.forEach((stop, idx) => {
                const dist = Math.abs(stop - this.activeIndex);
                if (dist < bestDist) {
                    bestDist = dist;
                    best = idx;
                }
            });
            return best;
        },

        get canPrev() {
            if (this.totalSlides <= 1) return false;
            if (this.loop) return true;
            return this.activeIndex > 0;
        },

        get canNext() {
            if (this.totalSlides <= 1) return false;
            if (this.loop) return true;
            return this.activeIndex < this.maxIndex;
        },

        init() {
            this.$nextTick(() => {
                this.discoverSlides();
                this.syncResponsiveCols();
                this.bindTrackObservers();
                this.syncChildCountVar();

                if (this.activeIndex > 0) {
                    this.goTo(this.activeIndex, { instant: true, announce: false });
                } else {
                    this.updateParkState(0, { instant: true });
                    this.updateActiveClasses(0);
                    this.updateProgress();
                }

                this.syncReducedMotionMedia();
                this.bindReducedMotionObserver();
                this.pauseInactiveMedia(this.activeIndex, { wakeLazy: false });
                this.updateScrollEffectsFallback();
                this._hasInitialized = true;

                if (this.autoplayInterval > 0 && !prefersReducedMotion()) {
                    this.startAutoplay();
                }
            });
        },

        destroy() {
            this.stopAutoplay();
            this.cancelParkRestore();
            if (this._observer) this._observer.disconnect();
            if (this._resizeObserver) this._resizeObserver.disconnect();
            if (this._resizeRaf) cancelAnimationFrame(this._resizeRaf);
            if (typeof document !== 'undefined' && this._onVisibilityChange) {
                document.removeEventListener('visibilitychange', this._onVisibilityChange);
            }
            if (this._reducedMotionQuery && this._onReducedMotionChange && typeof this._reducedMotionQuery.removeEventListener === 'function') {
                this._reducedMotionQuery.removeEventListener('change', this._onReducedMotionChange);
            }
            if (this._scrollRaf) cancelAnimationFrame(this._scrollRaf);
            if (this._settleTimer) clearTimeout(this._settleTimer);
        },

        cancelParkRestore() {
            if (this._parkRestoreRaf1) {
                cancelAnimationFrame(this._parkRestoreRaf1);
                this._parkRestoreRaf1 = null;
            }
            if (this._parkRestoreRaf2) {
                cancelAnimationFrame(this._parkRestoreRaf2);
                this._parkRestoreRaf2 = null;
            }
            if (this._parkRestoreRaf3) {
                cancelAnimationFrame(this._parkRestoreRaf3);
                this._parkRestoreRaf3 = null;
            }
            const track = this.getTrack();
            if (track) {
                track.classList.remove('is-snapping-disabled', 'is-overflow-locked', 'is-instant');
            }
            this._isCompensating = false;
        },

        getTrack() {
            return this.$refs.track
                || this.$el?.querySelector('[vibe\\:slider\\:track]')
                || null;
        },

        getSlideElements() {
            const track = this.getTrack();
            if (!track) return [];
            return Array.from(track.children).filter(
                (el) => el.nodeType === 1 && el.hasAttribute('vibe:slider:item')
            );
        },

        getVisualSlideElements() {
            const els = this.getSlideElements();
            return els.slice().sort((a, b) => {
                const oa = parseInt(getComputedStyle(a).order || '0', 10) || 0;
                const ob = parseInt(getComputedStyle(b).order || '0', 10) || 0;
                if (oa !== ob) return oa - ob;
                return els.indexOf(a) - els.indexOf(b);
            });
        },

        discoverSlides() {
            const els = this.getSlideElements();
            const total = els.length;
            const ofTemplate = this._i18n.slide_of || 'Slide :current of :total';
            const fallbackLabel = this._i18n.slide_label || 'Slide :number';

            this.slides = els.map((el, idx) => {
                el.setAttribute('vibe:slider:index', String(idx));
                el.setAttribute('aria-label', ofTemplate.replace(':current', String(idx + 1)).replace(':total', String(total)));

                const customLabel = el.getAttribute('vibe:slider:label') || '';
                const thumb = el.getAttribute('vibe:slider:thumb') || el.getAttribute('vibe:slider:src') || '';
                const alt = el.getAttribute('vibe:slider:alt') || customLabel || fallbackLabel.replace(':number', String(idx + 1));

                return {
                    index: idx,
                    label: customLabel || fallbackLabel.replace(':number', String(idx + 1)),
                    thumb,
                    alt,
                };
            });

            this.totalSlides = total;
            if (this.activeIndex >= total && total > 0) {
                this.activeIndex = total - 1;
            }
            this.updateActiveClasses(this.activeIndex);
        },

        syncResponsiveCols() {
            const track = this.getTrack();
            if (!track) return;
            const raw = getComputedStyle(track).getPropertyValue('--_cols')
                || getComputedStyle(track).getPropertyValue('--vibe-slider-cols');
            const parsed = parseFloat(raw);
            if (!Number.isNaN(parsed) && parsed > 0) {
                this.visibleCols = parsed;
            } else {
                const els = this.getSlideElements();
                if (els.length > 0 && track.clientWidth > 0 && !this.isVertical) {
                    const approx = track.clientWidth / Math.max(1, els[0].offsetWidth);
                    this.visibleCols = Math.max(1, Number(approx.toFixed(2)));
                } else {
                    this.visibleCols = 1;
                }
            }
            if (!this.isSingleParkingLoop && this.activeIndex > this.maxIndex) {
                this.activeIndex = this.maxIndex;
            }
            track.classList.toggle('is-loop-parked', this.isSingleParkingLoop);
            track.classList.toggle('vibe-slider-has-center-edges', this.align === 'center' && !this.isVertical && !this.isStacked && this.visibleCols > 1);
            if (!this.isSingleParkingLoop && track.style.getPropertyValue('--current') && track.style.getPropertyValue('--current') !== 'initial') {
                track.style.setProperty('--current', 'initial');
            }
        },

        syncChildCountVar() {
            const track = this.getTrack();
            if (!track) return;
            if (typeof CSS !== 'undefined' && typeof CSS.supports === 'function' && !CSS.supports('order: sibling-count()')) {
                track.style.setProperty('--children-count', String(this.totalSlides));
            }
        },

        bindTrackObservers() {
            const track = this.getTrack();
            if (!track) return;

            this._hasSettleEvent = typeof window !== 'undefined' && 'onscrollend' in window;

            track.addEventListener('scroll', () => this.onTrackScroll(), { passive: true });
            track.addEventListener('play', (event) => {
                if (event.target?.matches?.('video[controls], audio[controls]')) {
                    this.stopAutoplay();
                }
            }, true);

            if (this._hasSettleEvent) {
                track.addEventListener('scrollend', () => this.onTrackScrollEnd(), { passive: true });
            }

            if (typeof MutationObserver !== 'undefined') {
                this._observer = new MutationObserver(() => {
                    this.discoverSlides();
                    this.syncChildCountVar();
                    this.syncResponsiveCols();
                });
                this._observer.observe(track, { childList: true });
            }

            if (typeof ResizeObserver !== 'undefined') {
                this._resizeObserver = new ResizeObserver(() => {
                    if (this._resizeRaf) cancelAnimationFrame(this._resizeRaf);
                    this._resizeRaf = requestAnimationFrame(() => {
                        this.syncResponsiveCols();
                        this.updateProgress();
                    });
                });
                this._resizeObserver.observe(track);
            }

            if (typeof document !== 'undefined') {
                this._onVisibilityChange = () => {
                    if (document.hidden) {
                        this.stopAutoplay();
                    } else if (this.autoplayInterval > 0 && this.isPlaying && !this.isPausedByModal) {
                        this.scheduleAutoplay();
                    }
                };
                document.addEventListener('visibilitychange', this._onVisibilityChange);
            }
        },

        isRtl() {
            const track = this.getTrack() || this.$el;
            if (!track || typeof getComputedStyle !== 'function') return false;
            return getComputedStyle(track).direction === 'rtl';
        },

        getSlideOffset(track, slideEl) {
            const trackRect = track.getBoundingClientRect();
            const slideRect = slideEl.getBoundingClientRect();
            if (this.isVertical) {
                return slideRect.top - trackRect.top + track.scrollTop;
            }
            return slideRect.left - trackRect.left + track.scrollLeft;
        },

        getAlignedTargetScroll(track, slideEl) {
            const trackRect = track.getBoundingClientRect();
            const slideRect = slideEl.getBoundingClientRect();
            const align = (getComputedStyle(slideEl).getPropertyValue('--vibe-slider-align') || 'start').trim();

            if (this.isVertical) {
                const base = track.scrollTop + (slideRect.top - trackRect.top);
                if (align === 'center') return base - (track.clientHeight - slideRect.height) / 2;
                if (align === 'end') return base - (track.clientHeight - slideRect.height);
                return base;
            }

            const base = track.scrollLeft + (slideRect.left - trackRect.left);
            if (align === 'center') return base - (track.clientWidth - slideRect.width) / 2;
            if (align === 'end') return base - (track.clientWidth - slideRect.width);
            return base;
        },

        getClampedTargetScroll(track, slideEl) {
            const rawTarget = this.getAlignedTargetScroll(track, slideEl);
            if (!this.isVertical && this.isRtl()) {
                return rawTarget;
            }
            const maxScroll = Math.max(
                0,
                this.isVertical
                    ? track.scrollHeight - track.clientHeight
                    : track.scrollWidth - track.clientWidth,
            );
            return Math.max(0, Math.min(maxScroll, rawTarget));
        },

        computeNearestIndex() {
            const track = this.getTrack();
            const els = this.getSlideElements();
            if (!track || els.length === 0) return 0;

            const trackRect = track.getBoundingClientRect();
            const align = (getComputedStyle(els[0]).getPropertyValue('--vibe-slider-align') || 'start').trim();
            const rtl = this.isRtl();

            let bestIndex = 0;
            let bestDist = Infinity;

            els.forEach((el, idx) => {
                const rect = el.getBoundingClientRect();
                let dist;
                if (this.isVertical) {
                    if (align === 'center') {
                        dist = Math.abs((rect.top + rect.height / 2) - (trackRect.top + trackRect.height / 2));
                    } else if (align === 'end') {
                        dist = Math.abs(rect.bottom - trackRect.bottom);
                    } else {
                        dist = Math.abs(rect.top - trackRect.top);
                    }
                } else if (align === 'center') {
                    dist = Math.abs((rect.left + rect.width / 2) - (trackRect.left + trackRect.width / 2));
                } else if (align === 'end') {
                    dist = rtl
                        ? Math.abs(rect.left - trackRect.left)
                        : Math.abs(rect.right - trackRect.right);
                } else {
                    dist = rtl
                        ? Math.abs(rect.right - trackRect.right)
                        : Math.abs(rect.left - trackRect.left);
                }

                if (dist < bestDist) {
                    bestDist = dist;
                    bestIndex = idx;
                }
            });

            return bestIndex;
        },

        onTrackScroll() {
            if (this._isCompensating || this.isFade) return;

            if (!this._hasSettleEvent) {
                if (this._settleTimer) clearTimeout(this._settleTimer);
                this._settleTimer = setTimeout(() => this.onTrackScrollEnd(), 120);
            }

            if (this._scrollRaf) return;
            this._scrollRaf = requestAnimationFrame(() => {
                this._scrollRaf = null;
                this.updateProgress();
                // Skip live recalculation while a scripted smooth scroll has a pending target
                if (this.pendingTarget !== null) return;
                const nearest = this.computeNearestIndex();
                if (nearest !== this.activeIndex) {
                    this.activeIndex = nearest;
                    this.updateActiveClasses(nearest);
                }
            });
        },

        onTrackScrollEnd() {
            const track = this.getTrack();
            if (!track || this.isFade) return;

            if (this._isCompensating && this.pendingTarget === null) {
                if (!this._hasSettleEvent) {
                    if (this._settleTimer) clearTimeout(this._settleTimer);
                    this._settleTimer = setTimeout(() => this.onTrackScrollEnd(), 120);
                }
                return;
            }

            const currentScroll = this.isVertical ? track.scrollTop : track.scrollLeft;

            if (this.pendingTarget !== null && !this.isDragging) {
                const withinDeadline = Date.now() < this._scriptedDeadline;
                // Ignore stale scrollend fired at the exact pre-scroll coordinate before motion started
                if (Math.abs(currentScroll - this._lastScrollPos) < 1 && withinDeadline) {
                    if (!this._hasSettleEvent) {
                        if (this._settleTimer) clearTimeout(this._settleTimer);
                        this._settleTimer = setTimeout(() => this.onTrackScrollEnd(), 120);
                    }
                    return;
                }

                // Ignore intermediate aborted scrollend fired mid-flight toward a newer target
                const pendingEl = this.getSlideElements()[this.pendingTarget];
                if (pendingEl && withinDeadline) {
                    const targetScroll = this.getClampedTargetScroll(track, pendingEl);
                    const nearest = this.computeNearestIndex();
                    if (Math.abs(currentScroll - targetScroll) > 4 && nearest !== this.pendingTarget) {
                        if (!this._hasSettleEvent) {
                            if (this._settleTimer) clearTimeout(this._settleTimer);
                            this._settleTimer = setTimeout(() => this.onTrackScrollEnd(), 120);
                        }
                        return;
                    }
                }
            }

            const settled = this.computeNearestIndex();
            this.pendingTarget = null;
            this._scriptedDeadline = 0;
            this.activeIndex = settled;
            this.updateActiveClasses(settled);
            this.updateProgress();

            const prevDisabledState = {
                prevWasFocused: typeof document !== 'undefined' && document.activeElement === this.$refs.prevBtn,
                nextWasFocused: typeof document !== 'undefined' && document.activeElement === this.$refs.nextBtn,
            };

            if (this.isSingleParkingLoop) {
                this.updateParkState(settled, { skipLock: this.pendingNavReplay !== 0 });
            }

            if (prevDisabledState.prevWasFocused && !this.canPrev) {
                this.$nextTick(() => this.$refs.nextBtn?.focus());
            } else if (prevDisabledState.nextWasFocused && !this.canNext) {
                this.$nextTick(() => this.$refs.prevBtn?.focus());
            }

            this.pauseInactiveMedia(settled);

            if (settled !== this.settledIndex) {
                this.settledIndex = settled;
                if (this._hasInitialized) {
                    this.announceSlide(settled);
                }
                this.$dispatch('slider-change', {
                    id: this.id,
                    index: settled,
                    total: this.totalSlides,
                });
            }

            if (this.pendingNavReplay !== 0) {
                const dir = this.pendingNavReplay > 0 ? 1 : -1;
                this.pendingNavReplay -= dir;
                this.$nextTick(() => {
                    if (dir > 0) this.next();
                    else this.prev();
                });
            }
        },

        updateProgress() {
            const track = this.getTrack();
            if (!track) return;

            this.updateScrollEffectsFallback();

            if (this.isFade || this.totalSlides <= 1) {
                this.scrollProgress = this.totalSlides <= 1
                    ? 1
                    : (this.activeIndex + 1) / this.totalSlides;
                return;
            }

            const maxScroll = this.isVertical
                ? (track.scrollHeight - track.clientHeight)
                : (track.scrollWidth - track.clientWidth);

            if (maxScroll <= 1) {
                this.scrollProgress = 1;
                return;
            }

            const pos = this.isVertical ? track.scrollTop : Math.abs(track.scrollLeft);
            const ratio = Math.max(0, Math.min(1, pos / maxScroll));
            const base = 1 / Math.max(1, this.totalSlides);
            this.scrollProgress = Number((base + ratio * (1 - base)).toFixed(4));
        },

        pauseInactiveMedia(activeIndex, { wakeLazy = true } = {}) {
            const visibleCount = Math.max(1, Math.floor(this.visibleCols || 1));
            const activeStart = Math.max(0, activeIndex);
            const activeEnd = activeStart + visibleCount - 1;
            const reducedMotion = prefersReducedMotion();

            this.getSlideElements().forEach((el, idx) => {
                const isActiveSlide = idx >= activeStart && idx <= activeEnd;
                el.querySelectorAll('video, audio').forEach((media) => {
                    if (!isActiveSlide) {
                        if (typeof media.pause === 'function' && !media.paused) media.pause();
                        return;
                    }

                    if (reducedMotion || media.tagName !== 'VIDEO' || typeof media.hasAttribute !== 'function' || !media.hasAttribute('autoplay')) {
                        return;
                    }

                    const isLazyDeferred = media.hasAttribute('loading');
                    if (isLazyDeferred && !wakeLazy) return;
                    if (isLazyDeferred) media.removeAttribute('loading');
                    if (media.preload === 'none') media.preload = 'metadata';

                    if (typeof media.play === 'function' && media.paused) {
                        const playPromise = media.play();
                        if (playPromise && typeof playPromise.catch === 'function') {
                            playPromise.catch(() => {});
                        }
                    }
                });
            });
        },

        bindReducedMotionObserver() {
            if (typeof window === 'undefined' || typeof window.matchMedia !== 'function') return;
            const mq = window.matchMedia('(prefers-reduced-motion: reduce)');
            if (!mq || typeof mq.addEventListener !== 'function') return;
            this._reducedMotionQuery = mq;
            this._onReducedMotionChange = (event) => {
                if (event.matches) this.syncReducedMotionMedia();
            };
            mq.addEventListener('change', this._onReducedMotionChange);
        },

        syncReducedMotionMedia() {
            if (!prefersReducedMotion() || !this.$el) return;
            this.$el.querySelectorAll('video[autoplay]').forEach((video) => {
                video.removeAttribute('autoplay');
                if (typeof video.pause === 'function') video.pause();
            });
        },

        updateScrollEffectsFallback() {
            if (!SCROLL_EFFECTS.has(this.effect) || prefersReducedMotion()) return;
            if (typeof CSS === 'undefined' || typeof CSS.supports !== 'function' || CSS.supports('(animation-timeline: view()) and (animation-range: entry)')) return;
            const track = this.getTrack();
            const els = this.getSlideElements();
            if (!track || els.length === 0) return;
            const rect = track.getBoundingClientRect();
            const centerX = rect.left + rect.width / 2;
            els.forEach((el) => {
                const r = el.getBoundingClientRect();
                const norm = Math.max(-1, Math.min(1, ((r.left + r.width / 2) - centerX) / Math.max(1, rect.width)));
                const dist = Math.abs(norm);
                const t = this.effect === 'coverflow'
                    ? `perspective(900px) rotateY(${(-norm * 18).toFixed(2)}deg) scale(${(1 - dist * 0.12).toFixed(3)})`
                    : (this.effect === 'lift' ? `translate3d(0, ${(dist * 14).toFixed(1)}px, 0) scale(${(1 - dist * 0.05).toFixed(3)})` : `scale(${(1 - dist * 0.08).toFixed(3)})`);
                el.style.transform = t;
                el.style.opacity = String((1 - dist * 0.25).toFixed(2));
            });
        },

        setEffect(nextEffect) {
            this.effect = nextEffect || 'slide';
            if (this.$el?.classList) {
                this.$el.classList.remove(...ALL_EFFECT_CLASSES);
                if (STACKED_EFFECTS.has(this.effect)) {
                    this.$el.classList.add('vibe-slider-effect-stacked', `vibe-slider-effect-${this.effect}`);
                } else if (SCROLL_EFFECTS.has(this.effect)) {
                    this.$el.classList.add(`vibe-slider-effect-${this.effect}`);
                }
            }
            this.getSlideElements().forEach((el) => { el.style.transform = ''; el.style.opacity = ''; });
            this.updateActiveClasses(this.activeIndex);
            this.pauseInactiveMedia(this.activeIndex);
            if (!this.isStacked) {
                const track = this.getTrack();
                const slideEl = this.getSlideElements()[this.activeIndex];
                if (track && slideEl) this.scrollToSlideEl(track, slideEl, true);
            }
            this.updateProgress();
        },

        setDuration(value) {
            const track = this.getTrack();
            if (value === null || value === undefined || value === '') {
                this.duration = null;
                track?.style.removeProperty('--vibe-slider-duration');
                return;
            }
            const cssVal = typeof value === 'number' || /^\d+(?:\.\d+)?$/.test(String(value).trim())
                ? `${Math.max(0, Number(value) || 0)}ms`
                : String(value).trim();
            this.duration = cssVal;
            track?.style.setProperty('--vibe-slider-duration', cssVal);
        },

        updateActiveClasses(index) {
            const els = this.getSlideElements();
            els.forEach((el, idx) => {
                el.classList.toggle('is-active', idx === index);
            });
        },

        updateParkState(index, { instant = false, skipLock = false } = {}) {
            const track = this.getTrack();
            const els = this.getSlideElements();
            if (!track) return;
            if (!this.isSingleParkingLoop || els.length < 3) {
                track.classList.remove('is-loop-parked');
                return;
            }

            track.classList.add('is-loop-parked');
            const currentSlide = els[index];
            if (!currentSlide) return;

            const prevParked = track.style.getPropertyValue('--current');
            const nextVal = String(index);
            if (prevParked === nextVal && !instant) return;

            this.cancelParkRestore();
            const beforeOffset = this.getSlideOffset(track, currentSlide);

            this._isCompensating = true;
            track.classList.add('is-instant', 'is-snapping-disabled');
            if (!skipLock && !instant) {
                track.classList.add('is-overflow-locked');
            }

            track.style.setProperty('--current', nextVal);
            const afterOffset = this.getSlideOffset(track, currentSlide);
            const delta = afterOffset - beforeOffset;

            if (Math.abs(delta) > 0.5) {
                if (this.isVertical) {
                    track.scrollTop += delta;
                } else {
                    track.scrollLeft += delta;
                }
            }

            const restore = () => {
                this._parkRestoreRaf1 = null;
                this._parkRestoreRaf2 = null;
                track.classList.remove('is-snapping-disabled', 'is-overflow-locked');
                this._isCompensating = false;
                this._parkRestoreRaf3 = requestAnimationFrame(() => {
                    this._parkRestoreRaf3 = null;
                    track.classList.remove('is-instant');
                });
            };

            if (skipLock || instant) {
                restore();
            } else {
                this._parkRestoreRaf1 = requestAnimationFrame(() => {
                    this._parkRestoreRaf1 = null;
                    this._parkRestoreRaf2 = requestAnimationFrame(restore);
                });
            }
        },

        redirectDisabledControlFocus() {
            if (typeof document === 'undefined' || !this.$el) return;
            const active = document.activeElement;
            if (!active) return;
            const prevBtn = this.$refs?.prevBtn || this.$el.querySelector('[vibe\\:slider\\:control="prev"]');
            const nextBtn = this.$refs?.nextBtn || this.$el.querySelector('[vibe\\:slider\\:control="next"]');
            if (!this.canPrev && prevBtn && active === prevBtn && this.canNext && nextBtn) {
                nextBtn.focus();
            } else if (!this.canNext && nextBtn && active === nextBtn && this.canPrev && prevBtn) {
                prevBtn.focus();
            }
        },

        finalizeSettledSlide(index, { announce = true } = {}) {
            this.pendingTarget = null;
            this._scriptedDeadline = 0;
            this.activeIndex = index;
            this.settledIndex = index;
            this.updateActiveClasses(index);
            this.pauseInactiveMedia(index);
            if (this.isSingleParkingLoop) {
                this.updateParkState(index, { instant: true });
            }
            this.updateProgress();
            this.redirectDisabledControlFocus();
            if (announce) {
                this.announceSlide(index);
                this.$dispatch('slider-change', { id: this.id, index, total: this.totalSlides });
            }
        },

        scrollToSlideEl(track, slideEl, instant = false) {
            if (!track || !slideEl) return false;
            const target = this.getClampedTargetScroll(track, slideEl);
            const current = this.isVertical ? track.scrollTop : track.scrollLeft;
            this._lastScrollPos = current;

            if (this._settleTimer) {
                clearTimeout(this._settleTimer);
                this._settleTimer = null;
            }

            if (Math.abs(target - current) < 1) {
                this._scriptedDeadline = 0;
                return false;
            }

            if (instant || prefersReducedMotion()) {
                this._scriptedDeadline = 0;
                track.classList.add('is-instant');
                if (this.isVertical) track.scrollTop = target;
                else track.scrollLeft = target;
                requestAnimationFrame(() => track.classList.remove('is-instant'));
                return false;
            }

            const distance = Math.abs(target - current);
            this._scriptedDeadline = Date.now() + Math.max(1200, Math.min(2500, Math.round(distance * 1.1) + 500));
            track.scrollTo({
                top: this.isVertical ? target : track.scrollTop,
                left: this.isVertical ? track.scrollLeft : target,
                behavior: 'smooth',
            });
            return true;
        },

        goTo(index, { instant = false, announce = true, fromMarker = false } = {}) {
            if (this.totalSlides <= 0) return;

            const clamped = this.isSingleParkingLoop
                ? ((index % this.totalSlides) + this.totalSlides) % this.totalSlides
                : Math.max(0, Math.min(this.maxIndex, index));

            if (this.isFade) {
                const prevIndex = this.activeIndex;
                this.activeIndex = clamped;
                this.settledIndex = clamped;
                this.updateActiveClasses(clamped);
                this.pauseInactiveMedia(clamped);
                this.updateProgress();
                this.redirectDisabledControlFocus();
                if (announce && prevIndex !== clamped) {
                    this.announceSlide(clamped);
                    this.$dispatch('slider-change', { id: this.id, index: clamped, total: this.totalSlides });
                }
                return;
            }

            const track = this.getTrack();
            const els = this.getSlideElements();
            const targetEl = els[clamped];
            if (!track || !targetEl) return;

            this.cancelParkRestore();
            this.pendingNavReplay = 0;

            // On marker click during CSS-order looping, restore DOM order first so marker scrolls in sequence
            const needsDomRestore = fromMarker
                && this.isSingleParkingLoop
                && (clamped !== this.activeIndex || this.pendingTarget !== null || track.style.getPropertyValue('--current') === 'initial');
            if (needsDomRestore) {
                const anchorIdx = this.pendingTarget !== null ? this.computeNearestIndex() : this.activeIndex;
                const currentEl = els[anchorIdx];
                const before = currentEl ? this.getSlideOffset(track, currentEl) : 0;
                this._isCompensating = true;
                track.classList.add('is-instant', 'is-snapping-disabled');
                track.style.setProperty('--current', 'initial');
                if (currentEl) {
                    const delta = this.getSlideOffset(track, currentEl) - before;
                    if (Math.abs(delta) > 0.5) {
                        if (this.isVertical) track.scrollTop += delta;
                        else track.scrollLeft += delta;
                    }
                }
            }

            this.pendingTarget = clamped;
            this.activeIndex = clamped;
            this.updateActiveClasses(clamped);
            const didAnimate = this.scrollToSlideEl(track, targetEl, instant);

            if (this._isCompensating) {
                track.classList.remove('is-snapping-disabled');
                this._isCompensating = false;
                this._parkRestoreRaf3 = requestAnimationFrame(() => {
                    this._parkRestoreRaf3 = null;
                    track.classList.remove('is-instant');
                });
            }

            if (!didAnimate) {
                this.finalizeSettledSlide(clamped, { announce });
            }
        },

        stepVisual(direction) {
            if (this.totalSlides <= 1) return;

            const baseIndex = this.pendingTarget !== null ? this.pendingTarget : this.activeIndex;

            if (this.isFade) {
                const nextIdx = this.loop
                    ? (baseIndex + direction + this.totalSlides) % this.totalSlides
                    : Math.max(0, Math.min(this.maxIndex, baseIndex + direction));
                this.goTo(nextIdx);
                return;
            }

            const track = this.getTrack();
            const els = this.getSlideElements();

            if (this.isSingleParkingLoop && track) {
                this.cancelParkRestore();

                if (track.style.getPropertyValue('--current') === 'initial') {
                    const nextDomIdx = baseIndex + direction;
                    if (nextDomIdx >= 0 && nextDomIdx < this.totalSlides) {
                        const targetEl = els[nextDomIdx];
                        if (targetEl) {
                            this.pendingTarget = nextDomIdx;
                            this.activeIndex = nextDomIdx;
                            this.updateActiveClasses(nextDomIdx);
                            const didAnimate = this.scrollToSlideEl(track, targetEl, false);
                            if (!didAnimate) {
                                this.finalizeSettledSlide(nextDomIdx, { announce: true });
                            }
                            return;
                        }
                    }
                    this.pendingNavReplay += direction;
                    return;
                }

                let visual = this.getVisualSlideElements();
                let currentEl = els[baseIndex];
                let visualPos = visual.indexOf(currentEl);
                let nextVisualEl = visual[visualPos + direction];

                // Re-park mid-flight ONLY when rapid clicks step past the current parked visual boundary
                if (!nextVisualEl && this.pendingTarget !== null) {
                    this.updateParkState(baseIndex, { instant: true, skipLock: true });
                    visual = this.getVisualSlideElements();
                    currentEl = els[baseIndex];
                    visualPos = visual.indexOf(currentEl);
                    nextVisualEl = visual[visualPos + direction];
                }
                if (!nextVisualEl) return;

                const targetDomIdx = els.indexOf(nextVisualEl);
                this.pendingTarget = targetDomIdx;
                this.activeIndex = targetDomIdx;
                this.updateActiveClasses(targetDomIdx);
                const didAnimate = this.scrollToSlideEl(track, nextVisualEl, false);
                if (!didAnimate) {
                    this.finalizeSettledSlide(targetDomIdx, { announce: true });
                }
                return;
            }

            const stepDelta = direction * this.pageSize;
            let nextIdx = baseIndex + stepDelta;

            if (this.loop) {
                if (direction > 0 && baseIndex >= this.maxIndex) {
                    nextIdx = 0;
                } else if (direction < 0 && baseIndex <= 0) {
                    nextIdx = this.maxIndex;
                } else {
                    nextIdx = Math.max(0, Math.min(this.maxIndex, nextIdx));
                }
            } else {
                nextIdx = Math.max(0, Math.min(this.maxIndex, nextIdx));
            }

            if (nextIdx === baseIndex && !this.loop) return;
            this.goTo(nextIdx);
        },

        prev() {
            this.stepVisual(-1);
        },

        next() {
            this.stepVisual(1);
        },

        prevPage() {
            const stops = this.navStops;
            const curStop = this.activeStopIndex;
            const prevStop = curStop > 0 ? stops[curStop - 1] : (this.loop ? stops[stops.length - 1] : 0);
            this.goTo(prevStop);
        },

        nextPage() {
            const stops = this.navStops;
            const curStop = this.activeStopIndex;
            const nextStop = curStop < stops.length - 1 ? stops[curStop + 1] : (this.loop ? stops[0] : this.maxIndex);
            this.goTo(nextStop);
        },

        announceSlide(index) {
            const template = this._i18n.slide_of || 'Slide :current of :total';
            this.statusMessage = '';
            const msg = template.replace(':current', String(index + 1)).replace(':total', String(this.totalSlides));
            setTimeout(() => {
                this.statusMessage = msg;
            }, 25);
        },

        // Autoplay controls
        startAutoplay() {
            if (this.autoplayInterval <= 0) return;
            this.isPlaying = true;
            this.scheduleAutoplay();
        },

        scheduleAutoplay() {
            this.clearAutoplayTimer();
            if (!this.isPlaying || this.autoplayInterval <= 0 || this.isPausedByHover || this.isPausedByFocus || this.isPausedByModal) {
                return;
            }
            this._autoplayTimer = setTimeout(() => {
                if (!this.isPlaying) return;
                if (this.canNext) {
                    this.next();
                } else {
                    this.goTo(0);
                }
                this.scheduleAutoplay();
            }, this.autoplayInterval);
        },

        clearAutoplayTimer() {
            if (this._autoplayTimer) {
                clearTimeout(this._autoplayTimer);
                this._autoplayTimer = null;
            }
        },

        stopAutoplay() {
            this.isPlaying = false;
            this.clearAutoplayTimer();
        },

        toggleAutoplay() {
            if (this.isPlaying) {
                this.stopAutoplay();
            } else {
                this.startAutoplay();
            }
        },

        setAutoplay(ms) {
            const nextMs = ms === true ? 4000 : Math.max(0, parseInt(ms ?? 0, 10) || 0);
            this.autoplayInterval = nextMs;
            if (nextMs <= 0 || prefersReducedMotion()) {
                this.stopAutoplay();
                return;
            }
            this.startAutoplay();
        },

        onMouseEnter() {
            if (this.pauseOnHover && this.isPlaying) {
                this.isPausedByHover = true;
                this.clearAutoplayTimer();
            }
        },

        onMouseLeave() {
            if (this.isPausedByHover) {
                this.isPausedByHover = false;
                this.scheduleAutoplay();
            }
        },

        onFocusIn() {
            if (this.pauseOnFocus && this.isPlaying) {
                this.isPausedByFocus = true;
                this.clearAutoplayTimer();
            }
        },

        onFocusOut(event) {
            if (this.isPausedByFocus && (!event.relatedTarget || !this.$el?.contains(event.relatedTarget))) {
                this.isPausedByFocus = false;
                this.scheduleAutoplay();
            }
        },

        // Desktop pointer drag & fade touch swipe
        onPointerDown(event) {
            if (!this.draggable) return;
            if (event.pointerType !== 'mouse' || event.button !== 0) return;
            if (event.target?.closest(INTERACTIVE_SELECTOR)) return;

            const track = this.getTrack();
            if (!track) return;

            this.cancelParkRestore();
            this.pendingTarget = null;
            this._scriptedDeadline = 0;
            this.pendingNavReplay = 0;
            this.isDragging = true;
            this._dragMoved = false;
            const startClient = this.isVertical ? event.clientY : event.clientX;
            const startScroll = this.isVertical ? track.scrollTop : track.scrollLeft;

            const onMove = (moveEvent) => {
                if (!this.isDragging) return;
                const currentClient = this.isVertical ? moveEvent.clientY : moveEvent.clientX;
                const delta = currentClient - startClient;
                if (Math.abs(delta) > 4) {
                    this._dragMoved = true;
                }
                if (this.isVertical) {
                    track.scrollTop = startScroll - delta;
                } else {
                    track.scrollLeft = startScroll - delta;
                }
            };

            const onUp = () => {
                this.isDragging = false;
                window.removeEventListener('pointermove', onMove);
                window.removeEventListener('pointerup', onUp);
                window.removeEventListener('pointercancel', onUp);
                if (this._dragMoved && this.pendingTarget === null) {
                    const nearest = this.computeNearestIndex();
                    if (nearest !== this.activeIndex) {
                        this.activeIndex = nearest;
                        this.updateActiveClasses(nearest);
                    }
                }
            };

            window.addEventListener('pointermove', onMove);
            window.addEventListener('pointerup', onUp);
            window.addEventListener('pointercancel', onUp);
        },

        onTouchStart(event) {
            if (!event.touches?.length) return;
            this.cancelParkRestore();
            this.pendingTarget = null;
            this._scriptedDeadline = 0;
            this.pendingNavReplay = 0;
            if (!this.isFade) return;
            this._touchStartX = event.touches[0].clientX;
            this._touchStartY = event.touches[0].clientY;
        },

        onTouchEnd(event) {
            if (!this.isFade || !event.changedTouches?.length) return;
            const dx = event.changedTouches[0].clientX - this._touchStartX;
            const dy = event.changedTouches[0].clientY - this._touchStartY;
            if (Math.abs(dx) > 45 && Math.abs(dy) < 60) {
                const rtl = this.isRtl();
                if (dx < 0) rtl ? this.prev() : this.next();
                else rtl ? this.next() : this.prev();
            }
        },

        // Opt-in keyboard navigation
        handleKeydown(event) {
            if (!this.keyboard || event.defaultPrevented) return;
            if (event.isComposing || event.keyCode === 229) return;
            if (event.ctrlKey || event.metaKey || event.altKey) return;

            const target = event.target;
            if (!target || target.closest('.vibe-slider') !== this.$el) return;
            if (target.closest(EDITABLE_SELECTOR)) return;

            const track = this.getTrack();
            const isTrackFocused = target === track || target === this.$el;
            const isInteractiveTarget = Boolean(target.closest('a[href], button'));
            const rtl = this.isRtl();

            if (!this.isVertical) {
                if (event.key === 'ArrowRight') {
                    if (isInteractiveTarget && !target.closest('[vibe\\:slider\\:controls], .vibe-slider-indicators')) return;
                    event.preventDefault();
                    rtl ? this.prev() : this.next();
                    return;
                }
                if (event.key === 'ArrowLeft') {
                    if (isInteractiveTarget && !target.closest('[vibe\\:slider\\:controls], .vibe-slider-indicators')) return;
                    event.preventDefault();
                    rtl ? this.next() : this.prev();
                    return;
                }
            } else {
                if (event.key === 'ArrowDown') {
                    if (isInteractiveTarget && !target.closest('[vibe\\:slider\\:controls], .vibe-slider-indicators')) return;
                    event.preventDefault();
                    this.next();
                    return;
                }
                if (event.key === 'ArrowUp') {
                    if (isInteractiveTarget && !target.closest('[vibe\\:slider\\:controls], .vibe-slider-indicators')) return;
                    event.preventDefault();
                    this.prev();
                    return;
                }
            }

            if (event.key === 'Home') {
                event.preventDefault();
                this.goTo(0);
                return;
            }

            if (event.key === 'End') {
                event.preventDefault();
                this.goTo(this.maxIndex);
                return;
            }

            if (event.key === 'PageDown') {
                event.preventDefault();
                this.nextPage();
                return;
            }

            if (event.key === 'PageUp') {
                event.preventDefault();
                this.prevPage();
                return;
            }

            if ((event.key === 'f' || event.key === 'F') && this.fullscreen && !isInteractiveTarget) {
                event.preventDefault();
                this.openFullscreen();
                return;
            }

            if (event.key === ' ' && this.autoplayInterval > 0 && isTrackFocused) {
                event.preventDefault();
                this.toggleAutoplay();
            }
        },

        // Unified <vibe:image.lightbox> fullscreen integration
        buildLightboxItems() {
            const els = this.getSlideElements();
            return els.map((el, idx) => {
                const mode = el.getAttribute('vibe:slider:lightbox-type') || 'auto';
                const imgTrigger = el.querySelector('.vibe-image-zoom, [vibe\\:image]');
                const rawImg = el.querySelector('img:not(.vibe-image-fallback)');
                const src = el.getAttribute('vibe:slider:src')
                    || imgTrigger?.getAttribute('vibe:image:src')
                    || rawImg?.getAttribute('src')
                    || '';
                const alt = el.getAttribute('vibe:slider:alt')
                    || imgTrigger?.getAttribute('vibe:image:alt')
                    || rawImg?.getAttribute('alt')
                    || '';
                const title = el.getAttribute('vibe:slider:title') || '';
                const caption = el.getAttribute('vibe:slider:caption')
                    || imgTrigger?.getAttribute('vibe:image:caption')
                    || title
                    || alt;

                if (mode === 'image' && src) {
                    return { type: 'image', src, alt, caption, title, slideIndex: idx };
                }

                if (mode === 'auto' && src && !el.querySelector('.vibe-slider-caption, .vibe-card') && el.textContent.trim() === '') {
                    return { type: 'image', src, alt, caption, title, slideIndex: idx };
                }

                return {
                    type: 'slide',
                    sourceEl: el,
                    src,
                    alt,
                    title,
                    caption: el.getAttribute('vibe:slider:caption') || '',
                    slideIndex: idx,
                };
            });
        },

        openFullscreen(startIndex = null, triggerEl = null) {
            const targetBtnEl = triggerEl && typeof triggerEl.closest === 'function' ? triggerEl : null;
            const slideEl = targetBtnEl ? targetBtnEl.closest('[vibe\\:slider\\:item]') : null;
            const slideFullscreenEnabled = slideEl?.getAttribute('vibe:slider:fullscreen') === 'true';
            if (!this.fullscreen && !slideFullscreenEnabled) return;

            const store = getLightboxStore();
            if (!store || typeof store.openWithItems !== 'function') return;

            const items = this.buildLightboxItems();
            if (items.length === 0) return;

            let resolvedIndex = this.activeIndex;
            if (startIndex !== null && startIndex !== undefined) {
                resolvedIndex = parseInt(startIndex, 10) || 0;
            } else if (slideEl) {
                const slideIdx = this.getSlideElements().indexOf(slideEl);
                if (slideIdx !== -1) resolvedIndex = slideIdx;
            }

            const targetIndex = Math.max(0, Math.min(items.length - 1, resolvedIndex));

            if (this.isPlaying) {
                this.isPausedByModal = true;
                this.clearAutoplayTimer();
            }

            store.openWithItems(items, targetIndex, {
                onSlideChange: (idx) => {
                    if (this.fullscreenSync && idx >= 0 && idx < this.totalSlides) {
                        this.goTo(idx, { instant: true, announce: false });
                    }
                },
                onClose: (idx) => {
                    if (this.fullscreenSync && idx >= 0 && idx < this.totalSlides) {
                        this.goTo(idx, { instant: true, announce: false });
                    }
                    if (this.isPausedByModal) {
                        this.isPausedByModal = false;
                        this.scheduleAutoplay();
                    }
                },
            });
        },
    };
}

function registerVibeSlider() {
    if (typeof window !== 'undefined' && window.Alpine && typeof window.Alpine.data === 'function') {
        window.Alpine.data('vibeSlider', vibeSlider);
    }
}

if (typeof window !== 'undefined') {
    window.vibeSlider = vibeSlider;
    registerVibeSlider();
    document.addEventListener('alpine:init', registerVibeSlider);
    document.addEventListener('livewire:init', registerVibeSlider);
    window.dispatchEvent(new CustomEvent('vibe-slider-ready'));
}

export default vibeSlider;
