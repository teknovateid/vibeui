/**
 * Vibe UI - Interactive Card Grid Component for Alpine.js
 * Supports 1-to-1 card swapping, fluid real-time corner drag-to-resize, and localStorage persistence.
 */

export function vibeGrid(config = {}) {
    return {
        id: config.id || 'vibe-grid',
        cols: parseInt(config.cols || 12, 10),
        persist: config.persist ?? true,
        resizable: config.resizable ?? true,
        reorderable: config.reorderable ?? true,
        storageKey: config.storageKey || '',
        order: [],
        spans: {},
        initialOrder: [],
        initialSpans: {},

        // Drag & Drop State
        draggingId: null,
        dragOverId: null,

        // Resize State
        resizing: null,
        previewId: null,
        previewCols: null,

        init() {
            if (!this.storageKey) {
                this.storageKey = (window.VIBE_PREFIX || 'vibe') + '-grid-' + this.id;
            }

            this.discoverItems();

            if (this.persist) {
                this.loadStoredLayout();
            }

            this.applyLayout();

            // Setup mobile & touch drag-and-drop card swap support
            this.setupTouchDrag();
        },

        getItemEl(id) {
            return this.$el.querySelector(':scope > [vibe\\:grid\\:item="' + id + '"]')
                || this.$el.querySelector('[vibe\\:grid\\:item="' + id + '"]');
        },

        isItemReorderable(id) {
            if (!this.reorderable) return false;
            let item = this.spans[id];
            if (item && item.reorderable === false) return false;
            let el = this.getItemEl(id);
            if (el && el.getAttribute('vibe:grid:reorderable') === 'false') return false;
            return true;
        },

        isItemResizable(id) {
            if (!this.resizable) return false;
            let item = this.spans[id];
            if (item && item.resizable === false) return false;
            let el = this.getItemEl(id);
            if (el && el.getAttribute('vibe:grid:resizable') === 'false') return false;
            return true;
        },

        discoverItems() {
            let itemEls = Array.from(this.$el.querySelectorAll('[vibe\\:grid\\:item]')).filter(
                (el) => el.closest('.vibe-grid, [vibe\\:grid]') === this.$el
            );
            let order = [];
            let spans = {};

            itemEls.forEach((el) => {
                let id = el.getAttribute('vibe:grid:item');
                if (!id) return;

                let colSpan = parseInt(el.getAttribute('vibe:grid:col-span') || 4, 10);
                let rowSpan = parseInt(el.getAttribute('vibe:grid:row-span') || 1, 10);
                let minCol = parseInt(el.getAttribute('vibe:grid:min-col-span') || 2, 10);
                let maxCol = parseInt(el.getAttribute('vibe:grid:max-col-span') || this.cols, 10);
                let reorderable = el.getAttribute('vibe:grid:reorderable') !== 'false';
                let resizable = el.getAttribute('vibe:grid:resizable') !== 'false';

                order.push(id);
                spans[id] = {
                    col: Math.max(minCol, Math.min(maxCol, colSpan)),
                    row: rowSpan,
                    minCol: minCol,
                    maxCol: maxCol,
                    initialCol: colSpan,
                    initialRow: rowSpan,
                    reorderable: reorderable,
                    resizable: resizable
                };
            });

            this.order = order;
            this.spans = spans;
            this.initialOrder = [...order];
            this.initialSpans = structuredClone(spans);
        },

        getStore() {
            try {
                return window.Alpine && window.Alpine.store('vibeGrids') ? window.Alpine.store('vibeGrids') : null;
            } catch (e) {
                return null;
            }
        },

        loadStoredLayout() {
            try {
                let store = this.getStore();
                let data = store ? store.get(this.id) : null;

                // Fallback: migrate dari legacy localStorage key jika store kosong
                if (!data) {
                    let raw = localStorage.getItem(this.storageKey);
                    if (raw) {
                        data = JSON.parse(raw);
                        // Migrate ke store baru lalu hapus legacy key
                        if (store && data) {
                            store.save(this.id, data);
                            localStorage.removeItem(this.storageKey);
                        }
                    }
                }

                if (!data) return;

                // Restore spans
                if (data.spans && typeof data.spans === 'object') {
                    for (let id in data.spans) {
                        if (this.spans[id]) {
                            let saved = data.spans[id];
                            let col = typeof saved === 'number' ? saved : (saved ? saved.col : null);
                            let row = (typeof saved === 'object' && saved && saved.row) ? saved.row : this.spans[id].row;

                            if (typeof col === 'number' && !isNaN(col)) {
                                this.spans[id].col = Math.max(this.spans[id].minCol, Math.min(this.spans[id].maxCol, col));
                            }
                            if (typeof row === 'number' && !isNaN(row)) {
                                this.spans[id].row = row;
                            }
                        }
                    }
                }

                // Restore order
                if (Array.isArray(data.order) && data.order.length > 0) {
                    let validIds = data.order.filter((id) => this.order.includes(id));
                    let missingIds = this.order.filter((id) => !validIds.includes(id));
                    this.order = [...validIds, ...missingIds];
                }
            } catch (e) {}
        },

        saveStoredLayout() {
            if (!this.persist) return;
            try {
                let savedSpans = {};
                for (let id in this.spans) {
                    savedSpans[id] = {
                        col: this.spans[id].col,
                        row: this.spans[id].row
                    };
                }
                let data = {
                    order: this.order,
                    spans: savedSpans
                };

                let store = this.getStore();
                if (store) {
                    store.save(this.id, data);
                } else {
                    // Fallback ke localStorage jika store belum siap
                    localStorage.setItem(this.storageKey, JSON.stringify(data));
                }

                window.dispatchEvent(new CustomEvent('vibe-grid-saved', { detail: { id: this.id, data } }));
            } catch (e) {}
        },

        applyLayout() {
            // Apply CSS order property to direct children without moving DOM nodes
            this.order.forEach((id, index) => {
                let el = this.getItemEl(id);
                if (el) {
                    el.style.order = index + 1;
                }
            });

            // Set gridColumn directly on each item with responsive CSS variable support
            for (let id in this.spans) {
                let el = this.getItemEl(id);
                if (el) {
                    el.style.setProperty('--vibe-col-span', this.spans[id].col);
                    el.style.setProperty('--vibe-row-span', this.spans[id].row);
                    el.style.gridColumn = 'span var(--vibe-col-span, ' + this.spans[id].col + ')';
                    el.style.gridRow = 'span var(--vibe-row-span, ' + this.spans[id].row + ')';
                }
            }
        },

        // --- Drag & Drop 1-to-1 Card Swap ---
        startDrag(id, e) {
            if (!this.isItemReorderable(id)) return;
            this.draggingId = id;
            if (e && e.dataTransfer) {
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/plain', id);
                e.dataTransfer.setData('application/x-vibe-grid', this.id);
                let cardEl = this.getItemEl(id);
                if (cardEl && e.dataTransfer.setDragImage) {
                    let rect = cardEl.getBoundingClientRect();
                    let offsetX = Math.min(rect.width / 2, Math.max(10, (e.clientX || 0) - rect.left));
                    let offsetY = Math.min(rect.height / 2, Math.max(10, (e.clientY || 0) - rect.top));
                    e.dataTransfer.setDragImage(cardEl, offsetX, offsetY);
                }
            }
        },

        swapCards(fromId, targetId) {
            if (!fromId || !targetId || fromId === targetId) return false;
            if (!this.isItemReorderable(fromId) || !this.isItemReorderable(targetId)) return false;

            let fromIndex = this.order.indexOf(fromId);
            let toIndex = this.order.indexOf(targetId);

            if (fromIndex !== -1 && toIndex !== -1 && fromIndex !== toIndex) {
                // Direct 1-to-1 SWAP: Tukar posisi langsung antar kedua kartu yang tidak terkunci
                let newOrder = [...this.order];
                newOrder[fromIndex] = targetId;
                newOrder[toIndex] = fromId;
                this.order = newOrder;

                this.applyLayout();
                this.saveStoredLayout();

                window.dispatchEvent(new CustomEvent('vibe-grid-swapped', {
                    detail: { id: this.id, fromId, targetId, order: this.order }
                }));
                return true;
            }
            return false;
        },

        onDragOver(targetId, e) {
            if (!this.draggingId || this.draggingId === targetId) return;
            // Target card MUST be reorderable (not locked) to be a valid swap target!
            if (!this.isItemReorderable(this.draggingId) || !this.isItemReorderable(targetId)) return;
            e.preventDefault();
            if (e.dataTransfer) e.dataTransfer.dropEffect = 'move';
            this.dragOverId = targetId;
        },

        onDragLeave(targetId, e) {
            let targetEl = this.getItemEl(targetId);
            if (targetEl && e.relatedTarget && targetEl.contains(e.relatedTarget)) {
                return;
            }
            if (this.dragOverId === targetId) {
                this.dragOverId = null;
            }
        },

        onDrop(targetId, e) {
            e.preventDefault();
            if (e.dataTransfer) {
                let gridSource = e.dataTransfer.getData('application/x-vibe-grid');
                if (gridSource && gridSource !== this.id) {
                    this.endDrag();
                    return;
                }
            }

            let fromId = this.draggingId || (e.dataTransfer && e.dataTransfer.getData('text/plain'));
            if (!fromId || fromId === targetId) {
                this.endDrag();
                return;
            }

            this.swapCards(fromId, targetId);
            this.endDrag();
        },

        endDrag() {
            this.draggingId = null;
            this.dragOverId = null;
        },

        // --- Mobile & Touch Drag-and-Drop Card Swap Support ---
        setupTouchDrag() {
            const root = this.$el;
            if (!root || root._vibeGridTouchBound) return;
            root._vibeGridTouchBound = true;

            let activeCard = null;
            let activeCardId = null;
            let isTouchDragging = false;
            let startX = 0;
            let startY = 0;
            let offsetX = 0;
            let offsetY = 0;
            let holdTimer = null;
            let ghostEl = null;

            const cleanupTouchDrag = () => {
                if (holdTimer) {
                    clearTimeout(holdTimer);
                    holdTimer = null;
                }
                if (ghostEl && ghostEl.parentNode) {
                    ghostEl.parentNode.removeChild(ghostEl);
                    ghostEl = null;
                }
                if (isTouchDragging) {
                    this.endDrag();
                    isTouchDragging = false;
                }
                activeCard = null;
                activeCardId = null;
                document.removeEventListener('touchmove', onTouchMove, { capture: true });
                document.removeEventListener('touchend', onTouchEnd, { capture: true });
                document.removeEventListener('touchcancel', onTouchCancel, { capture: true });
            };

            const startDragAction = (clientX, clientY) => {
                if (!activeCard || isTouchDragging) return;
                isTouchDragging = true;

                const rect = activeCard.getBoundingClientRect();
                offsetX = clientX - rect.left;
                offsetY = clientY - rect.top;

                ghostEl = activeCard.cloneNode(true);
                ghostEl.removeAttribute('id');
                Array.from(ghostEl.querySelectorAll('[id]')).forEach(el => el.removeAttribute('id'));

                ghostEl.style.width = `${Math.round(rect.width)}px`;
                ghostEl.style.height = `${Math.round(rect.height)}px`;
                ghostEl.style.position = 'fixed';
                ghostEl.style.left = '0px';
                ghostEl.style.top = '0px';
                ghostEl.style.transform = `translate3d(${clientX - offsetX}px, ${clientY - offsetY}px, 0) scale(1.02)`;
                ghostEl.style.zIndex = '99999';
                ghostEl.style.pointerEvents = 'none';
                ghostEl.style.opacity = '0.92';
                ghostEl.style.boxShadow = '0 20px 25px -5px rgba(0, 0, 0, 0.25), 0 8px 10px -6px rgba(0, 0, 0, 0.25)';
                ghostEl.style.borderRadius = window.getComputedStyle(activeCard).borderRadius || '16px';
                ghostEl.style.boxSizing = 'border-box';
                ghostEl.style.transition = 'none';

                document.body.appendChild(ghostEl);

                this.draggingId = activeCardId;

                if (typeof navigator !== 'undefined' && typeof navigator.vibrate === 'function') {
                    try { navigator.vibrate(30); } catch (_) {}
                }
            };

            const onTouchStart = (e) => {
                if (!this.reorderable || e.touches.length !== 1) return;

                const touch = e.touches[0];
                const target = e.target;

                // Skip interactive controls unless touching a designated drag handle/header
                const interactive = target.closest('button, a, input, select, textarea, .vibe-grid-resize-handle, [vibe\\:grid\\:resize-handle]');
                const handle = target.closest('.group\\/header, .vibe-drag-handle, [vibe\\:drag-handle]');

                if (interactive && !handle) return;

                const cardEl = target.closest('[vibe\\:grid\\:item]');
                if (!cardEl || !root.contains(cardEl)) return;

                const cardId = cardEl.getAttribute('vibe:grid:item');
                if (!cardId || !this.isItemReorderable(cardId)) return;

                activeCard = cardEl;
                activeCardId = cardId;
                startX = touch.clientX;
                startY = touch.clientY;

                document.addEventListener('touchmove', onTouchMove, { capture: true, passive: false });
                document.addEventListener('touchend', onTouchEnd, { capture: true });
                document.addEventListener('touchcancel', onTouchCancel, { capture: true });

                if (handle) {
                    // Direct handle / header touch initiates drag on slight movement
                } else {
                    // Body touch requires 250ms hold
                    holdTimer = setTimeout(() => {
                        startDragAction(startX, startY);
                    }, 250);
                }
            };

            const onTouchMove = (e) => {
                if (!activeCard || e.touches.length !== 1) return;
                const touch = e.touches[0];
                const dist = Math.hypot(touch.clientX - startX, touch.clientY - startY);

                if (!isTouchDragging) {
                    const handle = e.target.closest('.group\\/header, .vibe-drag-handle, [vibe\\:drag-handle]');
                    if (handle && dist >= 3) {
                        if (holdTimer) clearTimeout(holdTimer);
                        startDragAction(touch.clientX, touch.clientY);
                    } else if (dist >= 8) {
                        if (holdTimer) {
                            clearTimeout(holdTimer);
                            holdTimer = null;
                        }
                        return;
                    } else {
                        return;
                    }
                }

                if (e.cancelable) {
                    e.preventDefault();
                }

                if (ghostEl) {
                    ghostEl.style.transform = `translate3d(${touch.clientX - offsetX}px, ${touch.clientY - offsetY}px, 0) scale(1.02)`;
                }

                // Screen vertical auto-scroll
                const margin = 50;
                const speed = 10;
                if (touch.clientY < margin) {
                    window.scrollBy(0, -speed);
                } else if (touch.clientY > window.innerHeight - margin) {
                    window.scrollBy(0, speed);
                }

                // Detect card under finger
                const elements = document.elementsFromPoint(touch.clientX, touch.clientY);
                let targetCard = null;

                for (const el of elements) {
                    if (ghostEl && ghostEl.contains(el)) continue;
                    const c = el.closest('[vibe\\:grid\\:item]');
                    if (c && root.contains(c) && c !== activeCard) {
                        targetCard = c;
                        break;
                    }
                }

                if (targetCard) {
                    const targetId = targetCard.getAttribute('vibe:grid:item');
                    if (targetId && this.isItemReorderable(targetId)) {
                        this.dragOverId = targetId;
                    } else {
                        this.dragOverId = null;
                    }
                } else {
                    this.dragOverId = null;
                }
            };

            const onTouchEnd = () => {
                if (isTouchDragging && this.dragOverId && activeCardId && this.dragOverId !== activeCardId) {
                    this.swapCards(activeCardId, this.dragOverId);
                }
                cleanupTouchDrag();
            };

            const onTouchCancel = () => {
                cleanupTouchDrag();
            };

            root.addEventListener('touchstart', onTouchStart, { passive: true });
        },

        // --- Real-Time Drag-to-Resize ---
        startResize(id, e, cardEl) {
            if (typeof window !== 'undefined' && window.innerWidth < 1024) return;
            if (e.button !== undefined && e.button !== 0) return;
            if (!this.isItemResizable(id)) return;
            let item = this.spans[id];
            if (!item) {
                this.discoverItems();
                item = this.spans[id];
            }
            if (!item) return;

            if (e.cancelable) e.preventDefault();

            // Use the passed element reference, or fall back to querySelector
            let targetEl = cardEl || this.getItemEl(id);
            if (!targetEl) return;

            let gridRect = this.$el.getBoundingClientRect();
            let computedStyle = window.getComputedStyle(this.$el);
            let gapPx = parseFloat(computedStyle.columnGap || computedStyle.gap) || 16;
            let totalCols = this.cols || 12;
            let colWidth = (gridRect.width - (totalCols - 1) * gapPx) / totalCols;

            let startX = (e.clientX !== undefined)
                ? e.clientX
                : (e.touches && e.touches[0] ? e.touches[0].clientX : 0);
            let startY = (e.clientY !== undefined)
                ? e.clientY
                : (e.touches && e.touches[0] ? e.touches[0].clientY : 0);

            this.resizing = {
                id: id,
                el: targetEl,
                startX: startX,
                startY: startY,
                startCols: item.col,
                colWidth: colWidth,
                gapPx: gapPx,
                minCol: item.minCol || 2,
                maxCol: item.maxCol || totalCols
            };

            this.previewId = id;
            this.previewCols = item.col;

            // Global stylesheet locks cursor to se-resize across ALL elements and disables text selection
            let existingStyle = document.getElementById('vibe-grid-resizing-style');
            if (existingStyle) existingStyle.remove();

            let styleEl = document.createElement('style');
            styleEl.id = 'vibe-grid-resizing-style';
            styleEl.textContent = '* { cursor: se-resize !important; user-select: none !important; -webkit-user-select: none !important; }';
            document.head.appendChild(styleEl);

            const onMove = (moveEvt) => {
                if (!this.resizing) return;
                let clientX = (moveEvt.clientX !== undefined)
                    ? moveEvt.clientX
                    : (moveEvt.touches && moveEvt.touches[0] ? moveEvt.touches[0].clientX : null);
                if (clientX === null) return;
                if (moveEvt.cancelable) moveEvt.preventDefault();
                this.updateResizeCalculation(clientX);
            };

            const onEnd = () => {
                window.removeEventListener('mousemove', onMove);
                window.removeEventListener('mouseup', onEnd);
                window.removeEventListener('touchmove', onMove);
                window.removeEventListener('touchend', onEnd);
                window.removeEventListener('touchcancel', onEnd);

                let st = document.getElementById('vibe-grid-resizing-style');
                if (st) st.remove();

                this.finishResize();
            };

            window.addEventListener('mousemove', onMove, { passive: false });
            window.addEventListener('mouseup', onEnd);
            window.addEventListener('touchmove', onMove, { passive: false });
            window.addEventListener('touchend', onEnd);
            window.addEventListener('touchcancel', onEnd);
        },

        updateResizeCalculation(currentX) {
            if (!this.resizing) return;

            let deltaX = currentX - this.resizing.startX;

            // Dead zone: ignore micro-movements under 4px
            if (Math.abs(deltaX) < 4) {
                let el = this.resizing.el || this.getItemEl(this.resizing.id);
                if (el) {
                    el.style.setProperty('--vibe-col-span', this.resizing.startCols);
                    el.style.gridColumn = 'span var(--vibe-col-span, ' + this.resizing.startCols + ')';
                }
                if (this.spans[this.resizing.id]) this.spans[this.resizing.id].col = this.resizing.startCols;
                this.previewCols = this.resizing.startCols;
                return;
            }

            // Min 50px per column — responsive but not jumpy
            let stepPx = Math.max(50, this.resizing.colWidth + this.resizing.gapPx);

            // Math.round: change triggers at 50% of step (natural feel)
            let colsDelta = Math.round(deltaX / stepPx);

            let calculatedCols = this.resizing.startCols + colsDelta;
            calculatedCols = Math.max(this.resizing.minCol, Math.min(this.resizing.maxCol, calculatedCols));

            this.previewCols = calculatedCols;

            if (this.spans[this.resizing.id]) {
                this.spans[this.resizing.id].col = calculatedCols;
            }

            // Use the stored element reference for instant DOM update
            let el = this.resizing.el || this.getItemEl(this.resizing.id);
            if (el) {
                el.style.setProperty('--vibe-col-span', calculatedCols);
                el.style.gridColumn = 'span var(--vibe-col-span, ' + calculatedCols + ')';
            }
        },

        finishResize() {
            let st = document.getElementById('vibe-grid-resizing-style');
            if (st) st.remove();

            if (!this.resizing) return;
            let id = this.resizing.id;

            if (this.previewCols !== null && this.spans[id]) {
                this.spans[id].col = this.previewCols;
                this.saveStoredLayout();

                window.dispatchEvent(new CustomEvent('vibe-grid-resized', {
                    detail: { id: this.id, cardId: id, col: this.previewCols }
                }));
            }

            this.resizing = null;
            this.previewId = null;
            this.previewCols = null;
            this.applyLayout();
        },

        resetLayout() {
            try {
                let store = this.getStore();
                if (store) {
                    store.remove(this.id);
                } else {
                    localStorage.removeItem(this.storageKey);
                }
            } catch (e) {}

            this.order = [...this.initialOrder];
            const rawSpans = window.Alpine?.raw ? window.Alpine.raw(this.initialSpans) : this.initialSpans;
            this.spans = structuredClone(rawSpans);
            this.applyLayout();
            window.dispatchEvent(new CustomEvent('vibe-grid-reset', { detail: { id: this.id } }));
        }
    };
}

// Auto-register in Alpine when available
function registerVibeGrid() {
    if (typeof window !== 'undefined' && window.Alpine && typeof window.Alpine.data === 'function') {
        window.Alpine.data('vibeGrid', vibeGrid);
    }
}

if (typeof window !== 'undefined') {
    window.vibeGrid = vibeGrid;
    registerVibeGrid();
    document.addEventListener('alpine:init', registerVibeGrid);
    document.addEventListener('livewire:init', registerVibeGrid);
    window.dispatchEvent(new CustomEvent('vibe-grid-ready'));
}
