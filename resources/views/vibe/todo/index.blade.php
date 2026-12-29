@blaze

@props([
    'id' => null,
    'mode' => 'local', // 'livewire', 'api', 'form', 'local'
    'name' => 'todos', // for form mode: name="todos[i][id]"
    'reorderable' => true,
    'persist' => false,
    'storageKey' => null,
    'endpoint' => null,
    'reorderUrl' => null,
    'toggleUrl' => null,
    'deleteUrl' => null,
    'addUrl' => null,
    'updateUrl' => null,
    'headers' => [],
    'params' => [],
    'credentials' => null,
    'beforeRequest' => null,
    'request' => [],
    'wireReorder' => null,
    'wireToggle' => null,
    'wireDelete' => null,
    'wireAdd' => null,
    'wireUpdate' => null,
    'layout' => 'list', // 'list' | 'board'
    'gap' => '3',
    'checkbox' => null,
    'checkable' => null,
    'navButtons' => false, // show/hide ← → column navigation buttons on items (default hidden)
    'expireHours' => 24 * 30,
    'lock' => false,
    'locked' => false,
    'lockable' => false,
    'wireLock' => null,
    'editable' => false,
    'quickAdd' => false,
    'searchable' => false,
    'searchPlaceholder' => null,
    'keyboardNavigation' => true,
])

@php
    $todoId = $id ?? 'vibe-todo-' . Str::random(8);

    $gapClass = match ($gap) {
        '1', 'gap-1' => 'gap-1',
        '2', 'gap-2' => 'gap-2',
        '4', 'gap-4' => 'gap-4',
        '6', 'gap-6' => 'gap-6',
        default => 'gap-3',
    };

    $layoutClass = match ($layout) {
        'board', 'kanban' => 'flex flex-col md:flex-row items-stretch overflow-x-auto pb-2 gap-4 w-full h-full min-h-0',
        default => "flex flex-col w-full {$gapClass}",
    };

    $todoConfig = [
        'id' => $todoId,
        'mode' => $mode,
        'name' => $name,
        'reorderable' => (bool) $reorderable,
        'locked' => (bool) ($lock || $locked),
        'lockable' => (bool) $lockable,
        'persist' => (bool) $persist,
        'storageKey' => $storageKey ?: '',
        'expireHours' => $expireHours,
        'endpoint' => $endpoint ?: '',
        'reorderUrl' => $reorderUrl ?: '',
        'toggleUrl' => $toggleUrl ?: '',
        'deleteUrl' => $deleteUrl ?: '',
        'addUrl' => $addUrl ?: '',
        'updateUrl' => $updateUrl ?: '',
        'headers' => $headers instanceof \Illuminate\Contracts\Support\Arrayable ? $headers->toArray() : $headers,
        'params' => $params instanceof \Illuminate\Contracts\Support\Arrayable ? $params->toArray() : $params,
        'credentials' => $credentials,
        'beforeRequest' => $beforeRequest,
        'request' => $request instanceof \Illuminate\Contracts\Support\Arrayable ? $request->toArray() : $request,
        'wireReorder' => $wireReorder ?: '',
        'wireToggle' => $wireToggle ?: '',
        'wireDelete' => $wireDelete ?: '',
        'wireAdd' => $wireAdd ?: '',
        'wireUpdate' => $wireUpdate ?: '',
        'wireLock' => $wireLock ?: '',
        'editable' => (bool) $editable,
        'searchable' => (bool) $searchable,
        'keyboardNavigation' => (bool) $keyboardNavigation,
    ];
@endphp

@pushOnce('head', 'vibe-todo-scripts')
    @vite('resources/js/vibe/todo.js')

    <script data-navigate-once="true">
        (function () {
            'use strict';
            if (window.__vibeTodoBootstrapBound) return;
            window.__vibeTodoBootstrapBound = true;

            function resolveViteTodoUrl() {
                var links = document.querySelectorAll('link[rel="modulepreload"]');
                for (var i = 0; i < links.length; i++) {
                    if (links[i].href && links[i].href.indexOf('todo') !== -1) {
                        return links[i].href;
                    }
                }
                var scripts = document.querySelectorAll('script[type="module"]');
                for (var j = 0; j < scripts.length; j++) {
                    if (scripts[j].src && scripts[j].src.indexOf('todo') !== -1) {
                        return scripts[j].src;
                    }
                }
                return null;
            }

            var todoModulePromise = null;

            function loadTodoModule() {
                if (todoModulePromise) return todoModulePromise;
                var url = resolveViteTodoUrl();
                if (!url) {
                    todoModulePromise = Promise.reject(new Error('[Vibe Todo] Could not resolve todo.js URL'));
                } else {
                    todoModulePromise = import(url).then(function (mod) {
                        var todoFn = (mod && mod.vibeTodo) ? mod.vibeTodo : (mod && mod.default ? mod.default : window.vibeTodo);
                        if (todoFn && typeof window !== 'undefined') {
                            window.vibeTodo = todoFn;
                            if (window.Alpine && typeof window.Alpine.data === 'function') {
                                window.Alpine.data('vibeTodo', todoFn);
                            }
                            window.dispatchEvent(new CustomEvent('vibe-todo-ready'));
                        }
                        return mod;
                    });
                }
                return todoModulePromise;
            }

            function upgradeTodoElements() {
                if (typeof window.vibeTodo !== 'function') return;
                var roots = document.querySelectorAll('.vibe-todo, [vibe\\:todo]');
                roots.forEach(function (el) {
                    var stack = el._x_dataStack;
                    var data = stack && stack[0];
                    var isProperlyInit = data && typeof data.discoverItemsFromDom === 'function';

                    if (!isProperlyInit && data) {
                        try {
                            if (typeof data._vibeUpgrade === 'function') {
                                data._vibeUpgrade();
                            } else if (window.VibeCore && typeof window.VibeCore.upgradeAlpineComponent === 'function') {
                                window.VibeCore.upgradeAlpineComponent(data, window.vibeTodo(data._vibeTodoConfig || { id: data.id, mode: data.mode }));
                            }
                        } catch (e) {
                            console.warn('[Vibe Todo] Upgrade error:', e);
                        }
                    }
                    if (el.hasAttribute('x-cloak')) el.removeAttribute('x-cloak');
                });
            }

            document.addEventListener('alpine:init', function () {
                loadTodoModule()
                    .then(upgradeTodoElements)
                    .catch(function (e) {
                        console.warn('[Vibe Todo] Module load error during alpine:init:', e);
                    });
            });

            document.addEventListener('livewire:init', function () {
                loadTodoModule()
                    .then(upgradeTodoElements)
                    .catch(function () {});
            });

            document.addEventListener('livewire:navigated', function () {
                loadTodoModule()
                    .then(upgradeTodoElements)
                    .catch(function () {});
            });

            var observer = new MutationObserver(function (mutations) {
                var hasNewTodo = false;
                for (var i = 0; i < mutations.length; i++) {
                    var added = mutations[i].addedNodes;
                    for (var j = 0; j < added.length; j++) {
                        var node = added[j];
                        if (node.nodeType === 1) {
                            if (
                                (node.classList && node.classList.contains('vibe-todo')) ||
                                (node.hasAttribute && node.hasAttribute('vibe:todo')) ||
                                (node.querySelector && node.querySelector('.vibe-todo, [vibe\\:todo]'))
                            ) {
                                hasNewTodo = true;
                                break;
                            }
                        }
                    }
                    if (hasNewTodo) break;
                }

                if (hasNewTodo) {
                    loadTodoModule()
                        .then(upgradeTodoElements)
                        .catch(function () {});
                }
            });

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', function () {
                    observer.observe(document.body, { childList: true, subtree: true });
                    loadTodoModule().then(upgradeTodoElements).catch(function () {});
                });
            } else {
                observer.observe(document.body, { childList: true, subtree: true });
                loadTodoModule().then(upgradeTodoElements).catch(function () {});
            }
        })();
    </script>
@endPushOnce

<div
    id="{{ $todoId }}"
    vibe:todo
    vibe:todo:mode="{{ $mode }}"
    @if ($lock || $locked) vibe:todo:locked="true" @endif
    @vibe:todo-item-update="typeof updateItem === 'function' ? updateItem($event.detail.id || $event.detail.itemId, $event.detail) : null"
    {{ $attributes->twMerge(['class' => "vibe-todo " . (($lock || $locked) ? 'is-locked ' : '') . "relative w-full {$layoutClass} transition-colors select-none"]) }}
    x-data="typeof window.vibeTodo === 'function' ? window.vibeTodo(@js($todoConfig)) : {
        id: @js($todoId),
        mode: @js($mode),
        _vibeTodoConfig: @js($todoConfig),
        _vibeTodoBound: false,
        items: [],
        searchQuery: '',
        filterItems() {},
        isDragging: false,
        wasDragging: false,
        draggingId: null,
        draggingGroup: null,
        dragOverId: null,
        dragOverPosition: null,
        dragOverGroup: null,
        newTitle: '',
        _vibeUpgrade() {
            if (this._vibeTodoBound || typeof window.vibeTodo !== 'function') return;
            this._vibeTodoBound = true;
            if (window.VibeCore && typeof window.VibeCore.upgradeAlpineComponent === 'function') {
                window.VibeCore.upgradeAlpineComponent(this, window.vibeTodo(this._vibeTodoConfig));
            }
        },
        init() {
            var self = this;
            var bindTodo = function() {
                if (self._vibeTodoBound) return;
                if (typeof window.vibeTodo === 'function') {
                    clearInterval(timer);
                    self._vibeUpgrade();
                }
            };

            window.addEventListener('vibe-todo-ready', bindTodo, { once: true });
            var timer = setInterval(function() {
                if (typeof window.vibeTodo === 'function') {
                    bindTodo();
                }
            }, 25);
            setTimeout(function() { clearInterval(timer); }, 3000);
        },
        onDragStart() {},
        onDragOver() {},
        onDragLeave() {},
        onDrop() {},
        onDragEnd() {},
        onDragOverGroup() {},
        onDragLeaveGroup() {},
        onDropGroup() {},
        getGroupCount() { return 0; },
        getGroups() { return []; },
        canMovePrev() { return false; },
        canMoveNext() { return false; },
        moveToNextGroup() {},
        moveToPrevGroup() {},
        toggle() {},
        remove() {},
        updateItem() {},
        add() {},
        clearStorage() {},
        resetStorage() {}
    }"
    @vibe:todo-add="typeof add === 'function' ? add($event.detail.title, $event.detail.group) : null"
    :class="{ 'is-dragging': isDragging }"
>
    @if ($searchable)
        <div class="vibe-todo-search relative w-full mb-3">
            <div class="relative flex items-center">
                <svg aria-hidden="true" class="size-4 absolute left-3.5 text-muted-foreground/70 pointer-events-none select-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input
                    type="search"
                    x-model="searchQuery"
                    @input="typeof filterItems === 'function' ? filterItems(searchQuery) : null"
                    placeholder="{{ $searchPlaceholder ?? __('vibe/todo.search_placeholder') }}"
                    aria-label="{{ $searchPlaceholder ?? __('vibe/todo.search_placeholder') }}"
                    class="w-full pl-10 pr-9 py-2 text-xs rounded-xl border border-input bg-background/80 text-foreground focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition-all placeholder:text-muted-foreground/60 shadow-2xs"
                />
                <button
                    type="button"
                    x-show="searchQuery"
                    aria-label="Clear search"
                    @click="searchQuery = ''; if (typeof filterItems === 'function') filterItems('');"
                    class="absolute right-2.5 p-1 rounded-md text-muted-foreground hover:text-foreground cursor-pointer text-xs focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                >
                    ✕
                </button>
            </div>
        </div>
    @endif

    <div vibe:todo:live-region role="status" aria-live="polite" aria-atomic="true" class="sr-only"></div>

    {{ $slot }}
</div>
