/**
 * Vibe UI - Dynamic Form (Repeater) Component Controller for Alpine.js
 * Supports dynamic row adding, deleting, cloning, reordering, collapsible cards,
 * and automatic Alpine.js reinitialization for nested controls (vibe:date-time, vibe:select, etc.).
 */

export function vibeDynamicForm(config = {}) {
    return {
        id: config.id || 'vibe-df-' + Math.random().toString(36).substring(2, 9),
        name: config.name || 'items',
        min: config.min !== undefined && config.min !== null ? parseInt(config.min, 10) : 1,
        max: config.max !== undefined && config.max !== null ? parseInt(config.max, 10) : null,
        variant: config.variant || 'card',
        locale: config.locale || 'id',
        i18n: config.i18n || {},
        allowReorder: config.allowReorder !== undefined ? Boolean(config.allowReorder) : true,
        allowDuplicate: config.allowDuplicate !== undefined ? Boolean(config.allowDuplicate) : true,
        collapsible: config.collapsible !== undefined ? Boolean(config.collapsible) : true,
        confirmDelete: Boolean(config.confirmDelete),
        confirmDeleteMessage: config.confirmDeleteMessage || (config.i18n?.delete_confirm || ((config.i18n?.delete_row || 'Hapus') + '?')),
        
        // Reactive state
        itemCount: 0,
        counter: 0,
        collapsedState: {},
        draggingEl: null,
        draggingIndex: null,
        dragOverIndex: null,
        _announceTimer: null,

        prefersReducedMotion() {
            return typeof window !== 'undefined' && typeof window.matchMedia === 'function' && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        },

        announce(message, delayMs = 20) {
            if (!message) return;
            const announcer = this.$refs?.announcer || this.getRoot()?.querySelector('[role="status"]');
            if (!announcer) return;
            if (this._announceTimer) {
                clearTimeout(this._announceTimer);
            }
            announcer.textContent = '';
            this._announceTimer = setTimeout(() => {
                announcer.textContent = String(message);
                this._announceTimer = null;
            }, delayMs);
        },

        moveNodeBefore(container, node, refNode) {
            if (!container || !node) return false;
            const supportsMoveBefore = typeof Element !== 'undefined' && Object.hasOwn(Element.prototype, 'moveBefore');
            if (supportsMoveBefore && typeof container.moveBefore === 'function') {
                container.moveBefore(node, refNode ?? null);
                return true;
            }
            container.insertBefore(node, refNode ?? null);
            return false;
        },

        get canAdd() {
            return this.max === null || this.itemCount < this.max;
        },

        get canRemove() {
            return this.itemCount > this.min;
        },

        get isEmpty() {
            return this.itemCount === 0;
        },

        init() {
            // Run initial reindex immediately so child components (like FilePond) see namespaced inputs upon mount
            const initialRows = this.getRows();
            this.itemCount = initialRows.length;
            this.counter = initialRows.length;
            this.reindex();

            this.$nextTick(() => {
                const rows = this.getRows();
                this.itemCount = rows.length;
                this.counter = rows.length;

                // Re-bind state after all child components are ready
                this.reindex();

                // Setup mobile & touch drag-and-drop support
                this.setupTouchDrag();

                // If default count is specified and current rows < default
                const defaultCount = config.default !== undefined ? parseInt(config.default, 10) : 0;
                if (rows.length === 0 && defaultCount > 0) {
                    for (let i = 0; i < defaultCount; i++) {
                        this.addItem(null, { silent: true });
                    }
                }

                // Dispatch ready event
                window.dispatchEvent(new CustomEvent('vibe-dynamic-form-ready', {
                    detail: { id: this.id, count: this.itemCount }
                }));
            });
        },

        getRoot() {
            if (this.id) {
                const el = document.getElementById(this.id);
                if (el) return el;
            }
            if (this.$root && this.$root.isConnected) return this.$root;
            if (this.$el && this.$el.isConnected) {
                return this.$el.closest(`[id="${this.id}"]`) || this.$el;
            }
            return null;
        },

        getContainer() {
            const root = this.getRoot();
            if (root) {
                const container = root.querySelector('.vibe-dynamic-form-container, [vibe\\:dynamic-form\\:container]');
                if (container) return container;
            }
            if (this.$refs && this.$refs.container && this.$refs.container.isConnected) {
                return this.$refs.container;
            }
            return document.querySelector(`[id="${this.id}"] .vibe-dynamic-form-container, [id="${this.id}"] [vibe\\:dynamic-form\\:container]`);
        },

        getTemplate() {
            const root = this.getRoot();
            if (root) {
                const template = root.querySelector('template.vibe-dynamic-form-template, [vibe\\:dynamic-form\\:template]');
                if (template) return template;
            }
            if (this.$refs && this.$refs.template && this.$refs.template.isConnected) {
                return this.$refs.template;
            }
            return document.querySelector(`[id="${this.id}"] template.vibe-dynamic-form-template, [id="${this.id}"] [vibe\\:dynamic-form\\:template]`);
        },

        getRows() {
            const container = this.getContainer();
            if (!container) return [];
            return Array.from(container.children).filter(el => el.classList.contains('vibe-dynamic-form-item') || el.hasAttribute('vibe:dynamic-form:item'));
        },

        generateUid() {
            return 'vibe-df-' + Math.random().toString(36).substring(2, 9);
        },

        addItem(values = null, opts = {}) {
            if (!this.canAdd) {
                return;
            }

            const template = this.getTemplate();
            const container = this.getContainer();
            if (!template || !container) {
                console.warn('[Vibe Dynamic Form] Template or container element not found.');
                return;
            }

            const newIndex = this.getRows().length;
            this.counter++;
            const uid = this.generateUid();

            // Read template content (support <template> tag or hidden div)
            let templateHtml = template.tagName.toLowerCase() === 'template' 
                ? template.innerHTML 
                : template.outerHTML;

            // 1. Replace placeholder tokens
            let html = templateHtml
                .replaceAll('__INDEX__', newIndex)
                .replaceAll('__UID__', uid);

            // 2. Generate unique component IDs for nested elements to prevent collisions
            const idMap = {};
            // Extract ONLY actual element IDs from id="..." or id='...' attributes (never CSS class names)
            const idAttrMatches = Array.from(html.matchAll(/\bid=["']([^"']+)["']/g)).map(m => m[1]);
            idAttrMatches.forEach(rawId => {
                // Strip sub-element suffixes (e.g. -trigger, -container, -description, -error, -info, -value)
                const base = rawId.replace(/-(container|trigger|description|error|info|value|dropdown|panel|options)$/, '');
                
                // Only process component IDs that contain hyphens and match component patterns
                if (!idMap[base] && base.includes('-') && /^(vibe-dt|dt|filepond|select|input|textarea|checkbox|radio|switch|range)-/.test(base)) {
                    // Guard: Never touch BEM class notations like filepond--fallback-dropzone
                    if (!base.startsWith('filepond--')) {
                        const prefix = base.startsWith('vibe-') ? base.split('-').slice(0, 2).join('-') : base.split('-')[0];
                        idMap[base] = prefix + '-' + Math.random().toString(36).substring(2, 9) + '-' + uid;
                    }
                }
            });
            Object.keys(idMap).forEach(oldBase => {
                html = html.replaceAll(oldBase, idMap[oldBase]);
            });

            // Create new DOM element
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = html.trim();
            const newRow = tempDiv.firstElementChild;

            if (!newRow) return;

            // Ensure proper attributes & class on the row
            newRow.classList.add('vibe-dynamic-form-item');
            newRow.setAttribute('vibe:dynamic-form:item', '');
            newRow.setAttribute('vibe:dynamic-form:index', newIndex);

            // Auto-namespace any input without bracket name (e.g. name="company" -> name="experiences[0][company]")
            this.autoNamespaceInputs(newRow, newIndex, uid);

            // Append to container
            container.appendChild(newRow);

            // 3. Initialize Alpine on the newly added row
            if (window.Alpine && typeof window.Alpine.initTree === 'function') {
                try {
                    window.Alpine.initTree(newRow);
                } catch (err) {
                    console.error('[Vibe Dynamic Form] Error initializing Alpine tree on new row:', err);
                }
            }

            // 4. Ensure nested components (like vibe:select) have clean initial state
            const componentRoots = newRow.querySelectorAll('[x-data]');
            componentRoots.forEach(root => {
                const alpineData = root._x_dataStack ? root._x_dataStack[0] : (window.Alpine?.$data ? window.Alpine.$data(root) : null);
                if (alpineData && 'hasVisibleOptions' in alpineData) {
                    alpineData.hasVisibleOptions = true;
                }
            });

            // Update state and reindex immediately (also updates input names via autoNamespaceInputs)
            this.reindex();

            // 5. Defer FilePond cleanup & value population to next frame so Alpine/FilePond finish mounting.
            // This fixes the race condition where FilePond initializes before autoNamespaceInputs runs.
            requestAnimationFrame(() => {
                // Re-sync FilePond input names after Alpine has fully initialized the components
                newRow.querySelectorAll('.vibe-filepond, [vibe\\:filepond]').forEach(fp => {
                    const fallback = fp.querySelector('.filepond--fallback-dropzone');
                    if (fallback && fp.querySelector('.filepond--root')) {
                        fallback.remove();
                    }
                    // Push updated name to already-mounted FilePond Alpine instance
                    const fpInput = fp.querySelector('input[type="file"]') || fp.querySelector('input');
                    const fpName = fpInput ? fpInput.getAttribute('name') : null;
                    if (fpName) {
                        const fpAlpine = fp._x_dataStack ? fp._x_dataStack[0] : (window.Alpine?.$data ? window.Alpine.$data(fp) : null);
                        if (fpAlpine && typeof fpAlpine.setName === 'function') {
                            try { fpAlpine.setName(fpName.replace(/\[\]$/, '')); } catch (e) {}
                        }
                    }
                });

                // Populate duplicate/initial values after all components are mounted
                if (values && typeof values === 'object') {
                    this.populateRowValues(newRow, values);
                }
            });

            // Smooth scroll into view if added (respecting reduced motion)
            if (newRow.scrollIntoView && newIndex > 0) {
                newRow.scrollIntoView({
                    behavior: this.prefersReducedMotion() ? 'auto' : 'smooth',
                    block: 'nearest',
                });
            }

            if (!opts?.silent) {
                this.announce(this.i18n?.item_added || `Added item ${newIndex + 1} of ${newIndex + 1}.`);
            }

            // Dispatch event
            const eventDetail = { formId: this.id, row: newRow, index: newIndex };
            this.$dispatch('vibe-dynamic-form:add', eventDetail);
            window.dispatchEvent(new CustomEvent('vibe-dynamic-form-add', { detail: eventDetail }));
        },

        removeItem(target) {
            if (!this.canRemove) {
                return;
            }

            if (this.confirmDelete && !window.confirm(this.confirmDeleteMessage)) {
                return;
            }

            const row = this.resolveRow(target);
            if (!row) return;

            const index = parseInt(row.getAttribute('vibe:dynamic-form:index') || '-1', 10);

            // Animate removal (respecting reduced motion)
            const root = this.getRoot();
            const finishRemove = () => {
                if (row.parentNode) {
                    row.remove();
                    this.reindex();

                    const remainingRows = this.getRows();
                    if (remainingRows.length > 0) {
                        const targetRow = remainingRows[Math.min(index, remainingRows.length - 1)];
                        const fallbackBtn = targetRow?.querySelector('.vibe-dynamic-form-delete, .vibe-dynamic-form-move-up, .vibe-dynamic-form-move-down, button');
                        if (fallbackBtn && typeof fallbackBtn.focus === 'function') {
                            try { fallbackBtn.focus({ preventScroll: true }); } catch { fallbackBtn.focus(); }
                        }
                    } else {
                        const emptyAddBtn = root?.querySelector('.vibe-dynamic-form-empty button, button');
                        if (emptyAddBtn && typeof emptyAddBtn.focus === 'function') {
                            try { emptyAddBtn.focus({ preventScroll: true }); } catch { emptyAddBtn.focus(); }
                        }
                    }
                    this.announce(this.i18n?.item_removed || `Removed item ${index + 1}. ${remainingRows.length} items remaining.`, 50);

                    const eventDetail = { formId: this.id, index };
                    if (root) {
                        root.dispatchEvent(new CustomEvent('vibe-dynamic-form:remove', { bubbles: true, detail: eventDetail }));
                    } else if (typeof this.$dispatch === 'function') {
                        try { this.$dispatch('vibe-dynamic-form:remove', eventDetail); } catch (e) {}
                    }
                    window.dispatchEvent(new CustomEvent('vibe-dynamic-form-remove', { detail: eventDetail }));
                }
            };

            if (this.prefersReducedMotion()) {
                finishRemove();
            } else {
                row.classList.add('opacity-0', 'scale-95', 'transition-all', 'duration-150');
                setTimeout(finishRemove, 150);
            }
        },

        duplicateItem(target) {
            if (!this.canAdd) return;

            const row = this.resolveRow(target);
            if (!row) return;

            const values = this.extractRowValues(row);
            // Clear ID value on duplicate so database treats it as a new row
            if (values.id !== undefined) {
                values.id = '';
            }

            this.addItem(values);
        },

        moveUp(target) {
            const row = this.resolveRow(target);
            if (!row) return;

            const prevRow = row.previousElementSibling;
            if (prevRow && (prevRow.classList.contains('vibe-dynamic-form-item') || prevRow.hasAttribute('vibe:dynamic-form:item'))) {
                const container = this.getContainer();
                const usedNativeMove = this.moveNodeBefore(container, row, prevRow);
                this.reindex();
                if (typeof row.scrollIntoView === 'function') {
                    row.scrollIntoView({ block: 'nearest', inline: 'nearest' });
                }
                const btnUp = row.querySelector('.vibe-dynamic-form-move-up, [vibe\\:dynamic-form\\:move-up]');
                const btnDown = row.querySelector('.vibe-dynamic-form-move-down, [vibe\\:dynamic-form\\:move-down]');
                const focusTarget = (btnUp && !btnUp.disabled) ? btnUp : btnDown;
                if (focusTarget && typeof focusTarget.focus === 'function') {
                    try { focusTarget.focus({ preventScroll: true }); } catch { focusTarget.focus(); }
                }
                const newPos = this.getRows().indexOf(row) + 1;
                const total = this.getRows().length;
                this.announce(`Moved item to position ${newPos} of ${total}.`, usedNativeMove ? 20 : 500);
                this.highlightRow(row);
                this.$dispatch('vibe-dynamic-form:reorder', { formId: this.id });
            }
        },

        moveDown(target) {
            const row = this.resolveRow(target);
            if (!row) return;

            const nextRow = row.nextElementSibling;
            if (nextRow && (nextRow.classList.contains('vibe-dynamic-form-item') || nextRow.hasAttribute('vibe:dynamic-form:item'))) {
                const container = this.getContainer();
                const usedNativeMove = this.moveNodeBefore(container, row, nextRow.nextSibling);
                this.reindex();
                if (typeof row.scrollIntoView === 'function') {
                    row.scrollIntoView({ block: 'nearest', inline: 'nearest' });
                }
                const btnUp = row.querySelector('.vibe-dynamic-form-move-up, [vibe\\:dynamic-form\\:move-up]');
                const btnDown = row.querySelector('.vibe-dynamic-form-move-down, [vibe\\:dynamic-form\\:move-down]');
                const focusTarget = (btnDown && !btnDown.disabled) ? btnDown : btnUp;
                if (focusTarget && typeof focusTarget.focus === 'function') {
                    try { focusTarget.focus({ preventScroll: true }); } catch { focusTarget.focus(); }
                }
                const newPos = this.getRows().indexOf(row) + 1;
                const total = this.getRows().length;
                this.announce(`Moved item to position ${newPos} of ${total}.`, usedNativeMove ? 20 : 500);
                this.highlightRow(row);
                this.$dispatch('vibe-dynamic-form:reorder', { formId: this.id });
            }
        },

        // --- Drag & Drop Reordering ---
        startDrag(target, e) {
            if (!this.allowReorder) return;
            const row = this.resolveRow(target);
            if (!row) return;

            const index = parseInt(row.getAttribute('vibe:dynamic-form:index') || '-1', 10);
            if (index === -1) return;

            this.draggingEl = row;
            this.draggingIndex = index;

            if (e.dataTransfer) {
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/plain', String(index));
                e.dataTransfer.setData('application/x-vibe-dynamic-form', this.id);

                if (e.dataTransfer.setDragImage) {
                    const rect = row.getBoundingClientRect();
                    const offsetX = Math.min(rect.width / 2, Math.max(10, (e.clientX || 0) - rect.left));
                    const offsetY = Math.min(rect.height / 2, Math.max(10, (e.clientY || 0) - rect.top));
                    e.dataTransfer.setDragImage(row, offsetX, offsetY);
                }
            }

            // Visual feedback on the dragged row
            setTimeout(() => {
                row.classList.add('opacity-40', 'scale-[0.99]');
            }, 0);
        },

        onDragOver(target, e) {
            if (!this.allowReorder || !this.draggingEl) return;
            const row = this.resolveRow(target);
            if (!row) return;

            const targetIndex = parseInt(row.getAttribute('vibe:dynamic-form:index') || '-1', 10);
            if (targetIndex === -1 || row === this.draggingEl) return;

            e.preventDefault();
            if (e.dataTransfer) {
                e.dataTransfer.dropEffect = 'move';
            }

            this.dragOverIndex = targetIndex;
            row.classList.add('ring-2', 'ring-primary', 'border-primary/60');
        },

        onDragLeave(target, e) {
            const row = this.resolveRow(target);
            if (!row) return;

            if (e.relatedTarget && row.contains(e.relatedTarget)) {
                return;
            }

            row.classList.remove('ring-2', 'ring-primary', 'border-primary/60');
        },

        onDrop(target, e) {
            if (!this.allowReorder) return;
            e.preventDefault();

            if (e.dataTransfer) {
                const sourceForm = e.dataTransfer.getData('application/x-vibe-dynamic-form');
                if (sourceForm && sourceForm !== this.id) {
                    this.endDrag(target, e);
                    return;
                }
            }

            const targetRow = this.resolveRow(target);
            if (!targetRow) {
                this.endDrag(target, e);
                return;
            }

            const rows = this.getRows();
            const sourceRow = this.draggingEl || (this.draggingIndex !== null ? rows[this.draggingIndex] : null);

            if (!sourceRow || sourceRow === targetRow) {
                this.endDrag(target, e);
                return;
            }

            const fromIndex = parseInt(sourceRow.getAttribute('vibe:dynamic-form:index') || '-1', 10);
            const toIndex = parseInt(targetRow.getAttribute('vibe:dynamic-form:index') || '-1', 10);

            if (fromIndex !== -1 && toIndex !== -1 && fromIndex !== toIndex) {
                const container = this.getContainer();

                if (fromIndex < toIndex) {
                    // Dragging DOWNWARDS: insert sourceRow AFTER targetRow
                    this.moveNodeBefore(container, sourceRow, targetRow.nextSibling);
                } else {
                    // Dragging UPWARDS: insert sourceRow BEFORE targetRow
                    this.moveNodeBefore(container, sourceRow, targetRow);
                }

                this.reindex();
                this.announce(`Moved item to position ${toIndex + 1} of ${rows.length}.`, 20);
                this.highlightRow(sourceRow);

                const eventDetail = { formId: this.id, fromIndex, toIndex };
                this.$dispatch('vibe-dynamic-form:reorder', eventDetail);
                window.dispatchEvent(new CustomEvent('vibe-dynamic-form-reorder', { detail: eventDetail }));
            }

            this.endDrag(target, e);
        },

        endDrag(target, e) {
            this.draggingEl = null;
            this.draggingIndex = null;
            this.dragOverIndex = null;

            const rows = this.getRows();
            rows.forEach(r => {
                r.classList.remove('opacity-40', 'scale-[0.99]', 'ring-2', 'ring-primary', 'border-primary/60');
            });
        },

        // --- Mobile & Touch Drag-and-Drop Support ---
        setupTouchDrag() {
            const root = this.getRoot();
            if (!root || root._vibeDfTouchBound) return;
            root._vibeDfTouchBound = true;

            let activeRow = null;
            let activeIndex = -1;
            let isTouchDragging = false;
            let startX = 0;
            let startY = 0;
            let offsetX = 0;
            let offsetY = 0;
            let holdTimer = null;
            let ghostEl = null;
            let currentTargetRow = null;

            const cleanupTouchDrag = () => {
                if (holdTimer) {
                    clearTimeout(holdTimer);
                    holdTimer = null;
                }
                if (ghostEl && ghostEl.parentNode) {
                    ghostEl.parentNode.removeChild(ghostEl);
                    ghostEl = null;
                }
                if (currentTargetRow) {
                    currentTargetRow.classList.remove('ring-2', 'ring-primary', 'border-primary/60');
                    currentTargetRow = null;
                }
                if (isTouchDragging) {
                    this.endDrag();
                    isTouchDragging = false;
                }
                activeRow = null;
                activeIndex = -1;
                document.removeEventListener('touchmove', onTouchMove, { capture: true });
                document.removeEventListener('touchend', onTouchEnd, { capture: true });
                document.removeEventListener('touchcancel', onTouchCancel, { capture: true });
            };

            const startDragAction = (clientX, clientY) => {
                if (!activeRow || isTouchDragging) return;
                isTouchDragging = true;

                const rect = activeRow.getBoundingClientRect();
                offsetX = clientX - rect.left;
                offsetY = clientY - rect.top;

                ghostEl = activeRow.cloneNode(true);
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
                ghostEl.style.borderRadius = window.getComputedStyle(activeRow).borderRadius || '12px';
                ghostEl.style.boxSizing = 'border-box';
                ghostEl.style.transition = 'none';

                document.body.appendChild(ghostEl);

                this.draggingEl = activeRow;
                this.draggingIndex = activeIndex;
                activeRow.classList.add('opacity-40', 'scale-[0.99]');

                if (typeof navigator !== 'undefined' && typeof navigator.vibrate === 'function') {
                    try { navigator.vibrate(30); } catch (_) {}
                }
            };

            const onTouchStart = (e) => {
                if (!this.allowReorder || e.touches.length !== 1) return;

                const touch = e.touches[0];
                const target = e.target;

                // Skip interactive controls unless touching a designated drag handle
                const interactive = target.closest('button, a, input, textarea, select');
                const handle = target.closest('.vibe-drag-handle, [vibe\\:drag-handle], .group\\/header');

                if (interactive && !handle) return;

                const row = target.closest('.vibe-dynamic-form-item, [vibe\\:dynamic-form\\:item]');
                const container = this.getContainer();
                if (!row || !container || !container.contains(row)) return;

                const rows = this.getRows();
                if (rows.length <= 1) return;

                activeRow = row;
                activeIndex = parseInt(row.getAttribute('vibe:dynamic-form:index') || '-1', 10);
                if (activeIndex === -1) return;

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
                if (!activeRow || e.touches.length !== 1) return;
                const touch = e.touches[0];
                const dist = Math.hypot(touch.clientX - startX, touch.clientY - startY);

                if (!isTouchDragging) {
                    const handle = e.target.closest('.vibe-drag-handle, [vibe\\:drag-handle], .group\\/header');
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

                // Vertical auto-scroll
                const margin = 50;
                const speed = 10;
                if (touch.clientY < margin) {
                    window.scrollBy(0, -speed);
                } else if (touch.clientY > window.innerHeight - margin) {
                    window.scrollBy(0, speed);
                }

                // Detect target row under finger
                const elements = document.elementsFromPoint(touch.clientX, touch.clientY);
                let targetRow = null;
                const container = this.getContainer();

                for (const el of elements) {
                    if (ghostEl && ghostEl.contains(el)) continue;
                    const r = el.closest('.vibe-dynamic-form-item, [vibe\\:dynamic-form\\:item]');
                    if (r && container && container.contains(r) && r !== activeRow) {
                        targetRow = r;
                        break;
                    }
                }

                if (currentTargetRow && currentTargetRow !== targetRow) {
                    currentTargetRow.classList.remove('ring-2', 'ring-primary', 'border-primary/60');
                }

                currentTargetRow = targetRow;

                if (currentTargetRow) {
                    currentTargetRow.classList.add('ring-2', 'ring-primary', 'border-primary/60');
                }
            };

            const onTouchEnd = () => {
                if (isTouchDragging && currentTargetRow && activeRow && currentTargetRow !== activeRow) {
                    const fromIndex = parseInt(activeRow.getAttribute('vibe:dynamic-form:index') || '-1', 10);
                    const toIndex = parseInt(currentTargetRow.getAttribute('vibe:dynamic-form:index') || '-1', 10);

                    if (fromIndex !== -1 && toIndex !== -1 && fromIndex !== toIndex) {
                        const container = this.getContainer();
                        if (fromIndex < toIndex) {
                            this.moveNodeBefore(container, activeRow, currentTargetRow.nextSibling);
                        } else {
                            this.moveNodeBefore(container, activeRow, currentTargetRow);
                        }
                        this.reindex();
                        this.announce(`Moved item to position ${toIndex + 1} of ${this.getRows().length}.`, 20);
                        this.highlightRow(activeRow);

                        const eventDetail = { formId: this.id, fromIndex, toIndex };
                        this.$dispatch('vibe-dynamic-form:reorder', eventDetail);
                        window.dispatchEvent(new CustomEvent('vibe-dynamic-form-reorder', { detail: eventDetail }));
                    }
                }
                cleanupTouchDrag();
            };

            const onTouchCancel = () => {
                cleanupTouchDrag();
            };

            root.addEventListener('touchstart', onTouchStart, { passive: true });
        },

        toggleCollapse(target) {
            const row = this.resolveRow(target);
            if (!row) return;

            const body = row.querySelector('.vibe-dynamic-form-body, [vibe\\:dynamic-form\\:body]');
            const chevron = row.querySelector('.vibe-dynamic-form-chevron, [vibe\\:dynamic-form\\:chevron]');
            const btn = row.querySelector('.vibe-dynamic-form-collapse, [vibe\\:dynamic-form\\:collapse]');
            if (!body) return;

            const isCollapsed = body.classList.contains('hidden');
            if (isCollapsed) {
                body.classList.remove('hidden');
                if (chevron) chevron.classList.remove('-rotate-90');
                if (btn) {
                    const label = this.i18n?.collapse || 'Tutup';
                    btn.setAttribute('aria-expanded', 'true');
                    btn.setAttribute('title', label);
                    btn.setAttribute('aria-label', label);
                }
            } else {
                body.classList.add('hidden');
                if (chevron) chevron.classList.add('-rotate-90');
                if (btn) {
                    const label = this.i18n?.expand || 'Buka';
                    btn.setAttribute('aria-expanded', 'false');
                    btn.setAttribute('title', label);
                    btn.setAttribute('aria-label', label);
                }
            }
        },

        resolveRow(target) {
            if (!target) return null;
            if (target.nodeType && (target.classList?.contains('vibe-dynamic-form-item') || target.hasAttribute('vibe:dynamic-form:item'))) {
                return target;
            }
            if (target.target) {
                target = target.target;
            }
            if (typeof target.closest === 'function') {
                return target.closest('.vibe-dynamic-form-item, [vibe\\:dynamic-form\\:item]');
            }
            return null;
        },

        highlightRow(row) {
            row.classList.add('ring-2', 'ring-primary/40', 'transition-shadow', 'duration-300');
            setTimeout(() => {
                row.classList.remove('ring-2', 'ring-primary/40');
            }, 600);
        },

        autoNamespaceInputs(row, index, uid) {
            const inputs = row.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                const oldName = input.getAttribute('name');
                if (oldName) {
                    // If already correctly formatted with base name, just replace index
                    if (oldName.startsWith(this.name + '[')) {
                        input.setAttribute('name', oldName.replace(new RegExp(`^${this.name}\\[[^\\]]+\\]`), `${this.name}[${index}]`));
                    } else if (!oldName.includes('[')) {
                        // Flat name: "company" -> "experiences[index][company]"
                        input.setAttribute('name', `${this.name}[${index}][${oldName}]`);
                    }
                }

                // If input has an ID that matches its flat name or isn't unique yet
                const oldId = input.getAttribute('id');
                if (oldId && uid && !oldId.includes('vibe-') && !oldId.includes('-' + uid) && !oldId.startsWith('filepond-') && !oldId.startsWith('select-') && !oldId.startsWith('dt-')) {
                    const newId = `${oldId}-${uid}`;
                    input.setAttribute('id', newId);

                    const label = row.querySelector(`label[for="${oldId}"]`);
                    if (label) label.setAttribute('for', newId);

                    const trigger = row.querySelector(`[id="${oldId}-trigger"]`);
                    if (trigger) trigger.setAttribute('id', `${newId}-trigger`);

                    const triggerLabel = row.querySelector(`label[for="${oldId}-trigger"]`);
                    if (triggerLabel) triggerLabel.setAttribute('for', `${newId}-trigger`);
                }
            });

            // Synchronize any nested FilePond component instances with the updated row index
            const fileponds = row.querySelectorAll('.vibe-filepond, [vibe\\:filepond]');
            fileponds.forEach(fp => {
                const fpInput = fp.querySelector('input[type="file"]') || fp.querySelector('input');
                const fpName = fpInput ? fpInput.getAttribute('name') : null;
                if (fpName) {
                    let newFpName = fpName;
                    if (fpName.startsWith(this.name + '[')) {
                        newFpName = fpName.replace(new RegExp(`^${this.name}\\[[^\\]]+\\]`), `${this.name}[${index}]`);
                    } else if (!fpName.includes('[')) {
                        newFpName = `${this.name}[${index}][${fpName}]`;
                    }

                    // Update all inputs inside FilePond container
                    fp.querySelectorAll('input').forEach(inp => {
                        const isMultiple = inp.getAttribute('name')?.endsWith('[]');
                        inp.setAttribute('name', isMultiple ? `${newFpName}[]` : newFpName);
                    });

                    // Update Alpine FilePond instance if already mounted
                    const alpineData = fp._x_dataStack ? fp._x_dataStack[0] : (window.Alpine?.$data ? window.Alpine.$data(fp) : null);
                    if (alpineData) {
                        if (typeof alpineData.setName === 'function') {
                            alpineData.setName(newFpName);
                        } else {
                            if (alpineData.config) alpineData.config.name = newFpName.replace(/\[\]$/, '');
                            if (alpineData.pond && typeof alpineData.pond.setOptions === 'function') {
                                alpineData.pond.setOptions({ name: newFpName.replace(/\[\]$/, '') });
                            }
                        }
                    }
                }
            });
        },

        extractRowValues(row) {
            const values = {};
            const inputs = row.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                const name = input.getAttribute('name');
                if (!name) return;

                // Extract field key name (e.g. experiences[0][company] -> company)
                const match = name.match(/\[([^\]]+)\]$/);
                const fieldKey = match ? match[1] : name;

                if (input.type === 'file') {
                    // Files cannot be extracted as plain string values
                    return;
                }

                if (input.type === 'checkbox') {
                    values[fieldKey] = input.checked;
                } else if (input.type === 'radio') {
                    if (input.checked) values[fieldKey] = input.value;
                } else {
                    let val = input.value;
                    // Check if parent Alpine component has an active value (e.g. vibe:select or date-time)
                    const alpineRoot = input.closest('[x-data]');
                    const alpineData = alpineRoot ? (alpineRoot._x_dataStack ? alpineRoot._x_dataStack[0] : (window.Alpine?.$data ? window.Alpine.$data(alpineRoot) : null)) : null;
                    if (alpineData) {
                        if (alpineData.value !== undefined && alpineData.value !== null && alpineData.value !== '') {
                            val = alpineData.value;
                        } else if (alpineData.formValue !== undefined && alpineData.formValue !== '') {
                            val = alpineData.formValue;
                        }
                    }
                    values[fieldKey] = val;
                }
            });
            return values;
        },

        populateRowValues(row, values) {
            const inputs = row.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                const name = input.getAttribute('name');
                if (!name) return;

                const match = name.match(/\[([^\]]+)\]$/);
                const fieldKey = match ? match[1] : name;

                if (input.type === 'file') {
                    // Reset file inputs on cloned/duplicated row
                    try { input.value = ''; } catch (e) {}
                    const fpRoot = input.closest('.vibe-filepond, [vibe\\:filepond]');
                    if (fpRoot) {
                        const fpAlpine = fpRoot._x_dataStack ? fpRoot._x_dataStack[0] : (window.Alpine?.$data ? window.Alpine.$data(fpRoot) : null);
                        if (fpAlpine && typeof fpAlpine.clear === 'function') {
                            fpAlpine.clear();
                        }
                    }
                    return;
                }

                if (values[fieldKey] !== undefined) {
                    const val = values[fieldKey];
                    if (input.type === 'checkbox') {
                        input.checked = Boolean(val);
                    } else if (input.type === 'radio') {
                        input.checked = input.value === String(val);
                    } else {
                        input.value = val !== null ? val : '';

                        // Check if this input is managed by an Alpine component (e.g. vibe:select or date-time)
                        const alpineRoot = input.closest('[x-data]');
                        if (alpineRoot) {
                            const alpineData = alpineRoot._x_dataStack ? alpineRoot._x_dataStack[0] : (window.Alpine?.$data ? window.Alpine.$data(alpineRoot) : null);
                            if (alpineData) {
                                // BUG-FIX: Use setValue() preferentially — it is safe for computed-property
                                // components like vibeDateTime where direct `formValue =` assignment
                                // triggers Alpine proxy trap errors:
                                // "set on proxy: trap returned falsish for property 'formValue'"
                                if (typeof alpineData.setValue === 'function') {
                                    try { alpineData.setValue(val); } catch (e) {}
                                } else if ('value' in alpineData) {
                                    try { alpineData.value = val; } catch (e) {}
                                }
                                if ('hasVisibleOptions' in alpineData) {
                                    alpineData.hasVisibleOptions = true;
                                }
                                if (typeof alpineData.updateSelectionFromValue === 'function') {
                                    alpineData.updateSelectionFromValue();
                                }
                            }
                        }

                        // Dispatch input and change event so reactive components notice
                        input.dispatchEvent(new Event('input', { bubbles: true }));
                        input.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                }
            });

            // Ensure all select components in row have hasVisibleOptions = true and updated labels
            const selects = row.querySelectorAll('[x-data]');
            selects.forEach(sel => {
                const alpineData = sel._x_dataStack ? sel._x_dataStack[0] : (window.Alpine?.$data ? window.Alpine.$data(sel) : null);
                if (alpineData) {
                    if ('hasVisibleOptions' in alpineData) {
                        alpineData.hasVisibleOptions = true;
                    }
                    if (typeof alpineData.updateSelectionFromValue === 'function') {
                        alpineData.updateSelectionFromValue();
                    }
                }
            });
        },

        reindex() {
            const rows = this.getRows();
            this.itemCount = rows.length;

            rows.forEach((row, i) => {
                row.setAttribute('vibe:dynamic-form:index', i);

                // Update badge (#1, #2, ...)
                const badge = row.querySelector('.vibe-dynamic-form-badge, [vibe\\:dynamic-form\\:badge]');
                if (badge) {
                    badge.textContent = `#${i + 1}`;
                }

                // Update row title fallback if needed
                const titleEl = row.querySelector('.vibe-dynamic-form-title, [vibe\\:dynamic-form\\:title]');
                const defaultTitle = titleEl?.getAttribute('vibe:dynamic-form:default-title');
                if (titleEl && defaultTitle) {
                    titleEl.textContent = defaultTitle.replace(':index', i + 1);
                } else if (titleEl) {
                    const templateTitle = this.i18n?.item_prefix || 'Item #:index';
                    titleEl.textContent = templateTitle.replace(':index', i + 1);
                }

                // Update input names
                this.autoNamespaceInputs(row, i);

                // Update move-up/down button states
                const btnUp = row.querySelector('.vibe-dynamic-form-move-up, [vibe\\:dynamic-form\\:move-up]');
                const btnDown = row.querySelector('.vibe-dynamic-form-move-down, [vibe\\:dynamic-form\\:move-down]');
                if (btnUp) {
                    if (i === 0) {
                        btnUp.setAttribute('disabled', 'disabled');
                        btnUp.classList.add('opacity-40', 'pointer-events-none');
                    } else {
                        btnUp.removeAttribute('disabled');
                        btnUp.classList.remove('opacity-40', 'pointer-events-none');
                    }
                }
                if (btnDown) {
                    if (i === rows.length - 1) {
                        btnDown.setAttribute('disabled', 'disabled');
                        btnDown.classList.add('opacity-40', 'pointer-events-none');
                    } else {
                        btnDown.removeAttribute('disabled');
                        btnDown.classList.remove('opacity-40', 'pointer-events-none');
                    }
                }
            });
        }
    };
}

// Register global window object
if (typeof window !== 'undefined') {
    window.vibeDynamicForm = vibeDynamicForm;
}
