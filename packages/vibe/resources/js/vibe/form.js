import { evalCallback, buildApiRequest, normalizeRequestMap, isSameOriginUrl } from './core';

export function vibeForm(config = {}) {
    let formId = null;
    let expireHours = 24;
    let storageType = 'session';
    let isAjax = true;
    let saveToStorage = false;
    let statusMode = false;   // false | true | 'toast' | 'alert'
    let delay = null;         // ms
    let redirectTo = null;    // URL string or null
    let onSuccess = null;     // JS expression string or null
    let onError = null;       // JS expression string or null
    let confirmPassword = true;
    let confirmPasswordUrl = '/confirm-password';
    let headers = {};
    let params = {};
    let credentials = null;
    let beforeRequest = null;
    let requestOptions = {};
    let i18n = {};
    let _self = null;         // Captured Alpine proxy (set in init) — ensures correct $el even when submit() is called from alert callbacks

    if (typeof config === 'string') {
        formId = config;
        expireHours = arguments[1] || 24;
        storageType = arguments[2] || 'session';
        isAjax = arguments[3] !== undefined ? Boolean(arguments[3]) : true;
        saveToStorage = true;
    } else if (typeof config === 'object' && config !== null) {
        formId = config.id || null;
        expireHours = config.expireHours || 24;
        storageType = config.storageType || 'session';
        isAjax = config.ajax !== undefined ? Boolean(config.ajax) : true;
        saveToStorage = Boolean(config.saveToStorage);
        statusMode = config.status !== undefined ? config.status : false;
        delay = config.delay !== undefined ? config.delay : null;
        redirectTo = config.redirectTo || null;
        onSuccess = config.onSuccess || null;
        onError = config.onError || null;
        confirmPassword = config.confirmPassword !== undefined ? Boolean(config.confirmPassword) : true;
        confirmPasswordUrl = config.confirmPasswordUrl || '/confirm-password';
        headers = config.headers || {};
        params = config.params || {};
        credentials = config.credentials || null;
        beforeRequest = config.beforeRequest || null;
        requestOptions = config.request || {};
        i18n = config.i18n || {};
    }

    // ==========================================
    // HELPER: Dispatch notification (toast or alert)
    // ==========================================
    function notify(type, title, message) {
        if (!statusMode) return;

        if (statusMode === 'alert') {
            // Use vibe:alert pop-up
            window.dispatchEvent(new CustomEvent('alert', {
                detail: {
                    type,
                    title: title || (type === 'error'
                        ? (i18n.error_title || window.VibeCommonI18n?.error_title || 'An Error Occurred')
                        : (i18n.notice_title || window.VibeCommonI18n?.notice_title || 'Notice')),
                    message
                }
            }));
        } else {
            // Default: Toast notification
            if (window.$vibe && window.$vibe.toast) {
                if (typeof window.$vibe.toast[type] === 'function') {
                    if (title && title !== message) {
                        window.$vibe.toast[type](message, title);
                    } else {
                        window.$vibe.toast[type](message);
                    }
                } else {
                    const opts = (title && title !== message) ? { title } : {};
                    window.$vibe.toast(message, type, opts);
                }
            } else {
                const detail = { type, message };
                if (title && title !== message) detail.title = title;
                window.dispatchEvent(new CustomEvent('toast', { detail }));
            }
        }
    }

    // ==========================================
    // HELPER: Parse HTTP error response into title + message (O(1) Dictionary Lookup)
    // ==========================================
    function parseErrorMessage(status, data) {
        const httpMap = i18n.http_errors || {};

        // 422 - Laravel Validation Error
        if (status === 422) {
            let message = '';
            if (data && data.message) {
                message = data.message;
            } else if (data && data.errors && typeof data.errors === 'object') {
                const errorLines = [];
                Object.values(data.errors).forEach(fieldErrors => {
                    if (Array.isArray(fieldErrors)) {
                        fieldErrors.forEach(e => errorLines.push(e));
                    } else if (typeof fieldErrors === 'string') {
                        errorLines.push(fieldErrors);
                    }
                });
                if (errorLines.length > 0) {
                    const first = errorLines[0];
                    const remaining = errorLines.length - 1;
                    const suffix = httpMap.and_more_errors || '(:count more errors)';
                    message = remaining > 0 ? `${first} ${suffix.replace(':count', remaining)}` : first;
                }
            }
            return {
                title: null,
                message: message || (httpMap['422'] && httpMap['422'].message) || 'Validation Failed'
            };
        }

        // Direct O(1) hash map lookup
        const entry = httpMap[status];
        if (entry) {
            return {
                title: entry.title,
                message: (data && data.message) || entry.message
            };
        }

        // Generic HTTP status
        if (status) {
            const generic = httpMap.generic || { title: 'Error :status', message: 'Request failed (:status)' };
            return {
                title: generic.title.replace(':status', status),
                message: (data && data.message) || generic.message.replace(':status', status)
            };
        }

        // Network error fallback
        return httpMap.network || { title: 'Network Error', message: 'Unable to connect to the server.' };
    }

    // ==========================================
    // HELPER: Execute onSuccess / onError callback string
    // ==========================================
    function executeCallback(code, data, response, form) {
        if (!code) return;
        try {
            if (typeof code === 'function') {
                evalCallback(code, [data, response, form]);
                return;
            }
            evalCallback(code, [window.$vibe, data, response, form], ['$vibe', 'data', 'response', '$el']);
        } catch (e) {
            console.error('[vibeForm] onSuccess/onError callback error:', e);
        }
    }

    return {
        id: formId,
        loading: false,
        submitted: false,
        error: null,
        response: null,
        storageKey: (window.VIBE_PREFIX || 'vibe') + '-form',

        getStorageEngine() {
            return storageType === 'session' ? window.sessionStorage : window.localStorage;
        },

        init() {
            // Capture Alpine proxy in closure so submit() always has the right $el,
            // regardless of how/where it's called (e.g., from an alert confirm callback).
            _self = this;

            if (saveToStorage && formId) {
                this.restoreFromStorage();

                // Re-restore data when a sheet or modal opens,
                // to override Livewire's $this->reset() if the form is inside them.
                // BUG-FIX: Store handlers as named references so they can be properly
                // removed on destroy — prevents memory leak on SPA/Livewire navigation.
                this._sheetHandler = () => setTimeout(() => this.restoreFromStorage(), 100);
                this._modalHandler = () => setTimeout(() => this.restoreFromStorage(), 100);
                window.addEventListener('open-sheet', this._sheetHandler);
                window.addEventListener('open-modal', this._modalHandler);

                if (typeof this.$cleanup === 'function') {
                    this.$cleanup(() => {
                        window.removeEventListener('open-sheet', this._sheetHandler);
                        window.removeEventListener('open-modal', this._modalHandler);
                    });
                }
            }
        },

        showConfirmPasswordModal: false,
        confirmPasswordInput: '',
        confirmPasswordLoading: false,
        confirmPasskeyLoading: false,
        confirmPasswordError: null,
        showConfirmPasswordText: false,

        closeConfirmPasswordModal() {
            this.showConfirmPasswordModal = false;
            this.confirmPasswordInput = '';
            this.confirmPasswordError = null;
            this.confirmPasskeyLoading = false;
            this.loading = false;
        },

        async confirmWithPasskey() {
            if (this.confirmPasskeyLoading) return;
            this.confirmPasskeyLoading = true;
            this.confirmPasswordError = null;

            try {
                const passkeysClient = window.Passkeys || (typeof Passkeys !== 'undefined' ? Passkeys : null);
                if (!passkeysClient) {
                    throw new Error(i18n.passkey_not_loaded || window.VibeCommonI18n?.passkey?.not_loaded || 'Passkey module is not loaded yet.');
                }

                await passkeysClient.verify({
                    routes: {
                        options: '/passkeys/confirm/options',
                        submit: '/passkeys/confirm',
                    },
                });

                // Passkey confirmation succeeded!
                this.showConfirmPasswordModal = false;
                this.confirmPasswordInput = '';
                this.confirmPasswordError = null;
                this.confirmPasskeyLoading = false;

                // Replay form submission automatically
                setTimeout(() => {
                    this.submit();
                }, 100);
            } catch (err) {
                console.warn('Passkey modal confirmation error:', err);
                const errMsg = (err?.message || '').toLowerCase();
                const isUnauthenticated = errMsg.includes('unauthenticated') 
                    || errMsg.includes('unauthorized') 
                    || err?.status === 401 
                    || err?.response?.status === 401;

                if (err?.name === 'NotAllowedError' || err?.name === 'UserCancelledError') {
                    this.confirmPasswordError = i18n.passkey_cancelled || window.VibeCommonI18n?.passkey?.auth_cancelled || 'Passkey authentication was cancelled or no Passkey is registered on this device.';
                } else if (isUnauthenticated) {
                    this.confirmPasswordError = i18n.passkey_unauthenticated || 'Your login session is inactive or has expired. Please sign in first to confirm using a Passkey.';
                } else {
                    this.confirmPasswordError = err.message || i18n.passkey_failed || window.VibeCommonI18n?.passkey?.confirm_failed || 'Failed to confirm with Passkey.';
                }
            } finally {
                this.confirmPasskeyLoading = false;
            }
        },

        async submitConfirmPassword() {
            if (!this.confirmPasswordInput) return;
            this.confirmPasswordLoading = true;
            this.confirmPasswordError = null;

            try {
                const form = (_self && _self.$el) ? _self.$el : this.$el;
                let csrfToken = null;
                const csrfInput = form ? form.querySelector('input[name="_token"]') : null;
                if (csrfInput && csrfInput.value) {
                    csrfToken = csrfInput.value;
                }
                if (!csrfToken) {
                    const metaCsrf = document.querySelector('meta[name="csrf-token"]');
                    if (metaCsrf) csrfToken = metaCsrf.getAttribute('content');
                }

                // Resolve form action URL as target_url for replay authorization
                let targetUrl = null;
                if (form) {
                    const rawAction = form.getAttribute('action') || (form.action ? form.action : null);
                    if (rawAction) {
                        try {
                            targetUrl = new URL(rawAction, window.location.origin).pathname;
                        } catch (e) {
                            targetUrl = rawAction;
                        }
                    }
                }
                if (!targetUrl) {
                    targetUrl = window.location.pathname;
                }

                const confirmReq = await buildApiRequest({
                    component: 'form.confirm-password',
                    el: form,
                    url: confirmPasswordUrl,
                    method: 'POST',
                    headers,
                    extraHeaders: csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {},
                    params,
                    credentials,
                    beforeRequest,
                    fetchOptions: normalizeRequestMap(requestOptions),
                    body: {
                        password: this.confirmPasswordInput,
                        target_url: targetUrl,
                    },
                });

                const res = await fetch(confirmReq.url, confirmReq.fetchOptions);

                if (res.ok || res.status === 204) {
                    this.showConfirmPasswordModal = false;
                    this.confirmPasswordInput = '';
                    this.confirmPasswordError = null;
                    this.confirmPasskeyLoading = false;

                    // Automatically replay the form submission!
                    setTimeout(() => {
                        this.submit();
                    }, 100);
                } else {
                    const data = await res.json().catch(() => ({}));
                    if (res.status === 401 || (data && (data.message === 'Unauthenticated.' || data.message === 'Unauthenticated'))) {
                        this.confirmPasswordError = i18n.session_expired || 'Your login session has expired. Please sign in again.';
                    } else {
                        this.confirmPasswordError = (data && data.errors && data.errors.password && data.errors.password[0])
                            || (data && data.message)
                            || (i18n.password_incorrect || 'Incorrect password.');
                    }
                }
            } catch (err) {
                this.confirmPasswordError = i18n.network_error || 'Failed to verify password.';
            } finally {
                this.confirmPasswordLoading = false;
            }
        },

        // ==========================================
        // PUBLIC: submit() — call as `submit()` (no `this`) from Alpine @click expressions
        // e.g. @click="$vibe.alert.confirm('Yakin?', () => submit())"
        // Uses _self (closure-captured proxy) to guarantee correct $el context.
        // ==========================================
        submit() {
            const ctx = _self || this;
            return ctx.handleSubmit(null);
        },

        handleKeydownEnter(event) {
            if (event.isComposing || event.keyCode === 229) return;
            const target = event.target;
            if (!target || event.defaultPrevented) return;

            // Do not submit if inside textarea or contenteditable element (Enter should make a newline)
            if (target.tagName === 'TEXTAREA' || target.isContentEditable) {
                return;
            }

            // Do not submit if focused on a button or link (normal activation)
            if (['BUTTON', 'A'].includes(target.tagName)) {
                return;
            }

            // Only trigger for input fields or select
            if (target.tagName === 'INPUT' || target.tagName === 'SELECT') {
                event.preventDefault();

                const form = (_self && _self.$el) ? _self.$el : this.$el;
                if (!form) return;

                // If form has an explicit submit button or button calling submit()/alert, click it to trigger click handler & validation
                let submitBtn = form.querySelector('button[type="submit"], input[type="submit"]')
                    || form.querySelector('button[vibe\\:submit], [vibe\\:form\\:submit]');

                if (!submitBtn) {
                    const buttons = Array.from(form.querySelectorAll('button:not([vibe\\:dismiss]):not([vibe\\:sheet\\:close]):not([vibe\\:modal\\:close]):not(.vibe-sheet-close):not(.vibe-modal-close)'));
                    submitBtn = buttons.find(btn => {
                        const clickAttr = btn.getAttribute('@click') || btn.getAttribute('x-on:click') || '';
                        return clickAttr.includes('submit()') || clickAttr.includes('submit(') || clickAttr.includes('$vibe.alert.confirm');
                    });
                }

                if (submitBtn) {
                    submitBtn.click();
                    return;
                }

                // If no explicit submit button exists, validate form constraint validation first
                if (typeof form.reportValidity === 'function' && !form.reportValidity()) {
                    return;
                }

                this.submit();
            }
        },

        async handleSubmit(event) {
            // Use _self.$el (closure-captured proxy) as primary source.
            // Falls back to this.$el if called normally via @submit.
            const form = (_self && _self.$el) ? _self.$el : this.$el;
            const formData = new FormData(form);
            const submitDetail = { form, id: formId, formData, event };

            // Trigger submit events
            window.dispatchEvent(new CustomEvent('vibe-form-submit', { detail: submitDetail }));
            form.dispatchEvent(new CustomEvent('vibe-submit', { detail: submitDetail }));

            if (!isAjax) {
                if (saveToStorage) {
                    this.clearStorage();
                }
                if (!event) {
                    form.submit();
                }
                return; // Let standard browser submit proceed
            }

            if (event) {
                event.preventDefault();
                event.stopPropagation();
            }

            if (this.loading) {
                return;
            }

            const action = form.getAttribute('action') || window.location.href;
            const method = (form.getAttribute('method') || 'POST').toUpperCase();

            // Extract CSRF token from input or meta tag
            let csrfToken = null;
            const csrfInput = form.querySelector('input[name="_token"]');
            if (csrfInput && csrfInput.value) {
                csrfToken = csrfInput.value;
            }
            if (!csrfToken) {
                const metaCsrf = document.querySelector('meta[name="csrf-token"]');
                if (metaCsrf) {
                    csrfToken = metaCsrf.getAttribute('content');
                }
            }

            const sameOriginAction = isSameOriginUrl(action);

            // Ensure CSRF token is restored in input and formData for same-origin Laravel forms
            if (csrfToken && sameOriginAction) {
                if (csrfInput && !csrfInput.value) {
                    csrfInput.value = csrfToken;
                }
                if (!formData.get('_token')) {
                    formData.set('_token', csrfToken);
                }
            }

            // Extract HTTP method override (supports @method('PUT'|'PATCH'|'DELETE') or form method attribute)
            const methodInput = form.querySelector('input[name="_method"]');
            let spoofedMethod = (methodInput && methodInput.value ? methodInput.value : formData.get('_method') || '').toUpperCase();
            if (sameOriginAction && ['PUT', 'PATCH', 'DELETE'].includes(method) && !spoofedMethod) {
                spoofedMethod = method;
            }

            this.loading = true;
            this.error = null;

            try {
                const defaultFormHeaders = {};
                if (csrfToken && sameOriginAction) {
                    defaultFormHeaders['X-CSRF-TOKEN'] = csrfToken;
                }
                if (spoofedMethod) {
                    formData.set('_method', spoofedMethod);
                    defaultFormHeaders['X-HTTP-Method-Override'] = spoofedMethod;
                }

                let targetUrl = action;
                let fetchMethod = method === 'GET' ? 'GET' : (sameOriginAction || spoofedMethod ? 'POST' : method);
                let fetchBody;

                if (fetchMethod === 'GET') {
                    const paramsStr = new URLSearchParams(formData).toString();
                    targetUrl = action + (action.includes('?') ? '&' : '?') + paramsStr;
                } else {
                    fetchBody = formData;
                }

                const req = await buildApiRequest({
                    component: 'form',
                    el: form,
                    url: targetUrl,
                    method: fetchMethod,
                    defaults: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        ...defaultFormHeaders,
                    },
                    csrf: sameOriginAction,
                    headers,
                    params,
                    body: fetchBody,
                    credentials,
                    beforeRequest,
                    fetchOptions: normalizeRequestMap(requestOptions),
                });

                const res = await fetch(req.url, req.fetchOptions);
                const contentType = res.headers.get('content-type') || '';
                let data = null;

                if (contentType.includes('application/json')) {
                    data = await res.json();
                } else {
                    const text = await res.text();
                    try {
                        data = JSON.parse(text);
                    } catch (e) {
                        data = { text: text };
                    }
                }

                if (!res.ok) {
                    throw { response: res, data };
                }

                this.loading = false;
                this.submitted = true;
                this.response = data;

                if (saveToStorage) {
                    this.clearStorage();
                }

                // Dispatch success events with payload
                const successDetail = { form, id: formId, data, response: res };
                window.dispatchEvent(new CustomEvent('vibe-form-success', { detail: successDetail }));
                window.dispatchEvent(new CustomEvent('vibe-form-submitted', { detail: successDetail }));
                form.dispatchEvent(new CustomEvent('vibe-success', { detail: successDetail }));

                // ------ POST-SUBMIT ACTIONS (onSuccess, redirectTo, delay) ------
                // NOTE: status only shows ERROR notifications. Success toast/close/redirect
                // is handled via onSuccess callback by the developer.
                const hasAction = onSuccess || redirectTo || (data && (data.redirect || data.redirect_to));
                const effectiveDelay = delay !== null ? parseInt(delay) : 0;

                if (hasAction || onSuccess) {
                    const doActions = () => {
                        // Execute onSuccess callback
                        if (onSuccess) {
                            executeCallback(onSuccess, data, res, form);
                        }

                        // Redirect: prop > server json
                        const finalRedirect = redirectTo || (data && (data.redirect || data.redirect_to)) || null;
                        if (finalRedirect) {
                            // Use Livewire.navigate if available for SPA-style nav
                            if (window.Livewire && typeof window.Livewire.navigate === 'function') {
                                window.Livewire.navigate(finalRedirect);
                            } else {
                                window.location.href = finalRedirect;
                            }
                        }
                    };

                    if (effectiveDelay > 0) {
                        setTimeout(doActions, effectiveDelay);
                    } else {
                        doActions();
                    }
                }

            } catch (err) {
                const httpStatus = err.response ? err.response.status : null;

                // Auto intercept HTTP 423 (Password confirmation required)
                if (httpStatus === 423 && confirmPassword && isAjax) {
                    this.loading = false;
                    this.confirmPasswordInput = '';
                    this.confirmPasswordError = null;
                    this.confirmPasskeyLoading = false;
                    this.showConfirmPasswordModal = true;
                    setTimeout(() => {
                        const input = this.$refs && this.$refs.confirmPasswordInputRef;
                        if (input) {
                            if (typeof input.focus === 'function') {
                                input.focus();
                            } else if (input.querySelector) {
                                const realInput = input.querySelector('input');
                                if (realInput) realInput.focus();
                            }
                        }
                    }, 100);
                    return;
                }

                console.error('vibeForm: error caught!', err);
                this.loading = false;
                this.error = err.data || err;

                const errorDetail = { form, id: formId, error: this.error, response: err.response };
                window.dispatchEvent(new CustomEvent('vibe-form-error', { detail: errorDetail }));
                form.dispatchEvent(new CustomEvent('vibe-error', { detail: errorDetail }));

                // ------ ERROR NOTIFICATION ------
                if (statusMode) {
                    const { title, message } = parseErrorMessage(httpStatus, err.data);
                    notify('error', title, message);
                }

                // Execute onError callback
                if (onError) {
                    executeCallback(onError, err.data, err.response, form);
                }
            }
        },

        getStorageData() {
            try {
                return JSON.parse(this.getStorageEngine().getItem(this.storageKey)) || [];
            } catch (e) {
                return [];
            }
        },

        setStorageData(data) {
            this.getStorageEngine().setItem(this.storageKey, JSON.stringify(data));
        },

        saveToStorage(formEl) {
            const targetForm = formEl || (_self && _self.$el) || this.$el || (formId ? document.getElementById(formId) : null);
            if (!targetForm) return;

            let formData = null;
            try {
                formData = new FormData(targetForm);
            } catch (e) {
                formData = null;
            }

            const dataObj = {};

            if (formData) {
                for (let [key, value] of formData.entries()) {
                    if (value instanceof File || key.startsWith('_') || key === 'components') continue;

                    if (key.endsWith('[]')) {
                        const cleanKey = key.slice(0, -2);
                        if (!Array.isArray(dataObj[cleanKey])) {
                            dataObj[cleanKey] = [];
                        }
                        dataObj[cleanKey].push(value);
                    } else {
                        dataObj[key] = value;
                    }
                }
            }

            // Sync single checkboxes & switches (HTML FormData omits unchecked checkboxes)
            const singleCheckboxes = targetForm.querySelectorAll('input[type="checkbox"]:not([name$="[]"])');
            singleCheckboxes.forEach(cb => {
                const name = cb.getAttribute('name');
                if (!name || name.startsWith('_')) return;
                dataObj[name] = cb.checked ? (cb.value || '1') : false;
            });

            // Sync array checkboxes (name ending with []) when none are checked
            const arrayCheckboxes = targetForm.querySelectorAll('input[type="checkbox"][name$="[]"]');
            const seenArrayNames = new Set();
            arrayCheckboxes.forEach(cb => {
                const rawName = cb.getAttribute('name');
                if (!rawName || rawName.startsWith('_')) return;
                seenArrayNames.add(rawName.slice(0, -2));
            });
            seenArrayNames.forEach(cleanName => {
                if (!dataObj[cleanName]) {
                    dataObj[cleanName] = [];
                }
            });

            // Sync radio groups when none are selected
            const allRadios = targetForm.querySelectorAll('input[type="radio"]');
            allRadios.forEach(r => {
                const name = r.getAttribute('name');
                if (!name || name.startsWith('_')) return;
                if (!dataObj.hasOwnProperty(name)) {
                    dataObj[name] = null;
                }
            });

            // Sync vibe:select components state directly
            const selectEls = targetForm.querySelectorAll('[vibe\\:select]');
            selectEls.forEach(sel => {
                const name = sel.getAttribute('vibe:select');
                if (!name) return;
                const comp = sel._x_dataStack ? sel._x_dataStack[0] : null;
                if (comp && comp.value !== undefined && comp.value !== null && comp.value !== '') {
                    dataObj[name] = comp.value;
                }
            });

            // Sync vibe:filepond components state directly
            const pondEls = targetForm.querySelectorAll('[vibe\\:filepond]');
            pondEls.forEach(fp => {
                let name = fp.getAttribute('vibe:filepond');
                const comp = fp._x_dataStack ? fp._x_dataStack[0] : null;
                if (!name && comp && comp.config && comp.config.name) {
                    name = comp.config.name;
                }
                if (!name) return;

                let keys = [];
                if (comp && Array.isArray(comp.uploadedKeys) && comp.uploadedKeys.length > 0) {
                    keys = comp.uploadedKeys;
                } else if (comp && comp.pond && typeof comp.pond.getFiles === 'function') {
                    const files = comp.pond.getFiles();
                    files.forEach(f => {
                        const k = f.serverId || (typeof f.source === 'string' ? f.source : null);
                        if (k) keys.push(k);
                    });
                }

                if (keys.length > 0) {
                    const isMultiple = (comp && comp.config && comp.config.multiple) || fp.getAttribute('vibe:filepond:multiple') === 'true';
                    dataObj[name] = isMultiple ? keys : keys[0];
                }
            });

            if (Object.keys(dataObj).length === 0) return;

            let storageArray = this.getStorageData();
            const existingIndex = storageArray.findIndex(item => item.id === formId);

            const expirationDate = new Date();
            expirationDate.setHours(expirationDate.getHours() + expireHours);

            const newItem = {
                id: formId,
                data: dataObj,
                expiredAt: expirationDate.getTime()
            };

            if (existingIndex > -1) {
                storageArray[existingIndex] = newItem;
            } else {
                storageArray.push(newItem);
            }

            this.setStorageData(storageArray);
        },

        restoreFromStorage() {
            let storageArray = this.getStorageData();
            const now = new Date().getTime();

            let cleanedArray = storageArray.filter(item => item.expiredAt && item.expiredAt > now);
            if (cleanedArray.length !== storageArray.length) {
                this.setStorageData(cleanedArray);
                storageArray = cleanedArray;
            }

            const myData = storageArray.find(item => item.id === formId);

            if (myData && myData.data) {
                const applyData = () => {
                    const targetForm = (_self && _self.$el) || this.$el || (formId ? document.getElementById(formId) : null);
                    if (!targetForm) return;

                    Object.entries(myData.data).forEach(([key, value]) => {
                        // 1. Check for vibe:select component
                        const selectEl = targetForm.querySelector(`[vibe\\:select="${key}"]`);
                        if (selectEl) {
                            const selectComp = selectEl._x_dataStack ? selectEl._x_dataStack[0] : null;
                            if (selectComp) {
                                selectComp.value = value;
                                if (typeof selectComp.updateSelectionFromValue === 'function') {
                                    selectComp.updateSelectionFromValue();
                                }
                                if (selectComp.$refs && selectComp.$refs.hiddenInput) {
                                    if (selectComp.multiple) {
                                        selectComp.$refs.hiddenInput.value = selectComp.separator 
                                            ? (Array.isArray(value) ? value.join(selectComp.separator) : value) 
                                            : JSON.stringify(value);
                                    } else {
                                        selectComp.$refs.hiddenInput.value = value;
                                    }
                                }
                            }
                            selectEl.dispatchEvent(new CustomEvent('vibe-select-restore', {
                                bubbles: true,
                                detail: { name: key, value: value }
                            }));
                            return;
                        }

                        // 2. Check for vibe:filepond component
                        const filepondEl = targetForm.querySelector(`[vibe\\:filepond="${key}"]`) 
                            || targetForm.querySelector(`[vibe\\:filepond][id*="${key}"]`);
                        if (filepondEl) {
                            const fpComp = filepondEl._x_dataStack ? filepondEl._x_dataStack[0] : null;
                            if (fpComp && typeof fpComp.loadExistingFiles === 'function') {
                                fpComp.loadExistingFiles(value);
                            }
                            filepondEl.dispatchEvent(new CustomEvent('vibe-filepond-restore', {
                                bubbles: true,
                                detail: { name: key, value: value, keys: Array.isArray(value) ? value : [value] }
                            }));
                            return;
                        }

                        // 3. Radio inputs (<vibe:radio>)
                        const radios = targetForm.querySelectorAll(`input[type="radio"][name="${key}"]`);
                        if (radios.length > 0) {
                            radios.forEach(r => {
                                const shouldCheck = value !== null && value !== undefined && String(r.value) === String(value);
                                if (r.checked !== shouldCheck) {
                                    r.checked = shouldCheck;
                                    r.dispatchEvent(new Event('input', { bubbles: true }));
                                    r.dispatchEvent(new Event('change', { bubbles: true }));
                                }
                            });
                            return;
                        }

                        // 4. Array Checkbox inputs (<vibe:checkbox name="roles[]">)
                        const arrayCheckboxes = targetForm.querySelectorAll(`input[type="checkbox"][name="${key}[]"]`);
                        if (arrayCheckboxes.length > 0) {
                            const selectedVals = Array.isArray(value) ? value.map(String) : (value ? [String(value)] : []);
                            arrayCheckboxes.forEach(cb => {
                                const shouldCheck = selectedVals.includes(String(cb.value));
                                if (cb.checked !== shouldCheck) {
                                    cb.checked = shouldCheck;
                                    cb.dispatchEvent(new Event('input', { bubbles: true }));
                                    cb.dispatchEvent(new Event('change', { bubbles: true }));
                                }
                            });
                            return;
                        }

                        // 5. Single Checkbox & Switch inputs (<vibe:checkbox> / <vibe:switch>)
                        const singleCheckbox = targetForm.querySelector(`input[type="checkbox"][name="${key}"]`);
                        if (singleCheckbox) {
                            const isChecked = Boolean(value) && value !== '0' && value !== false && value !== 'false';
                            if (singleCheckbox.checked !== isChecked) {
                                singleCheckbox.checked = isChecked;
                                singleCheckbox.dispatchEvent(new Event('input', { bubbles: true }));
                                singleCheckbox.dispatchEvent(new Event('change', { bubbles: true }));
                            }
                            return;
                        }

                        // 6. Standard inputs / textareas / native selects
                        const input = targetForm.querySelector(`[name="${key}"]`);
                        if (input && input.type !== 'file') {
                            if (input.value !== value) {
                                input.value = value;
                                input.dispatchEvent(new Event('input', { bubbles: true }));
                                input.dispatchEvent(new Event('change', { bubbles: true }));
                            }
                        }
                    });
                };

                setTimeout(applyData, 50);
                setTimeout(applyData, 250);
            }
        },

        clearStorage() {
            let storageArray = this.getStorageData();
            storageArray = storageArray.filter(item => item.id !== formId);
            this.setStorageData(storageArray);
        }
    };
}

// Auto-register in Alpine when available
function registerVibeForm() {
    if (typeof window !== 'undefined' && window.Alpine && typeof window.Alpine.data === 'function') {
        window.Alpine.data('vibeForm', vibeForm);
    }
}

if (typeof window !== 'undefined') {
    window.vibeForm = vibeForm;
    registerVibeForm();
    document.addEventListener('alpine:init', registerVibeForm);
    document.addEventListener('livewire:init', registerVibeForm);
    window.dispatchEvent(new CustomEvent('vibe-form-ready'));
}
