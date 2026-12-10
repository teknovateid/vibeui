<x-docs.ui.page
    :title="__('docs/todo.title')"
    :description="__('docs/todo.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/todo.title'), 'url' => route('docs.todo.index')],
    ]"
    currentRoute="docs.todo.index"
>
    <x-docs.ui.hero
        :badge="__('docs/todo.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:todo"
        :group="__('docs/todo.group')"
        :title="__('docs/todo.title')"
        :description="__('docs/todo.description')"
        currentRoute="docs.todo.index"
    />

    {{-- Hero Preview --}}
    @php
        $heroTodoSnippet = <<<'BLADE'
<vibe:todo layout="board" mode="local">
    <vibe:todo.group name="todo" title="To Do" color="blue" :count="1">
        <vibe:todo.item id="hero-1" group="todo" title="Finalize component API docs" description="Verify every prop against component source files." badge="Docs" badge-variant="primary" />
    </vibe:todo.group>
    <vibe:todo.group name="progress" title="In Progress" color="amber" :count="1">
        <vibe:todo.item id="hero-2" group="progress" title="Audit dark mode contrast" description="Check card borders, badges, and buttons across surfaces." badge="UI" badge-variant="warning" />
    </vibe:todo.group>
</vibe:todo>
BLADE;
        $usageTodoSnippet = <<<'BLADE'
<vibe:todo layout="list" mode="local">
    <vibe:todo.item id="task-1" title="Review pull request" />
    <vibe:todo.item id="task-2" title="Deploy release notes" />
</vibe:todo>
BLADE;
    @endphp
    <vibe:preview :title="__('docs/todo.hero_preview.title')" :code="$heroTodoSnippet" :center="false">
        <div class="w-full">
            <vibe:todo id="hero-demo-todo" layout="board" mode="local">
                <vibe:todo.group name="todo" :title="__('docs/todo.hero_preview.col_todo')" color="blue" :count="1">
                    <vibe:todo.item id="hero-task-1" group="todo" :title="__('docs/todo.hero_preview.task1_title')" :description="__('docs/todo.hero_preview.task1_desc')" badge="Docs" badge-variant="primary" />
                </vibe:todo.group>
                <vibe:todo.group name="progress" :title="__('docs/todo.hero_preview.col_progress')" color="amber" :count="1">
                    <vibe:todo.item id="hero-task-2" group="progress" :title="__('docs/todo.hero_preview.task2_title')" :description="__('docs/todo.hero_preview.task2_desc')" badge="UI" badge-variant="warning" />
                </vibe:todo.group>
            </vibe:todo>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/todo.installation.title')"
        :description="__('docs/todo.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/todo.installation.cli_title')"
            code="php artisan vibe:component todo"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/todo.usage.title')"
        :description="__('docs/todo.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/todo.usage.blade_title')" :code="$usageTodoSnippet" />
    </x-docs.ui.section>

    {{-- 1. Realtime Livewire 3 Kanban Board --}}
    <x-docs.ui.section
        id="livewire-realtime"
        :title="__('docs/todo.livewire.title')"
        :description="__('docs/todo.livewire.desc')"
        divider
    >
        <x-docs.ui.callout variant="info">
            {!! \App\Support\DocsText::inline(__('docs/todo.livewire.tip')) !!}
        </x-docs.ui.callout>

                @php
                    $snippetLivewire = <<<'BLADE'
<div class="space-y-4 w-full">
    {{-- Quick Add Input --}}
    <vibe:todo.input 
        placeholder="Tulis tugas baru lalu tekan Enter..." 
        button-text="Tambah Tugas" 
    />

    {{-- Realtime Livewire Kanban Board --}}
    <vibe:todo 
        mode="livewire"
        layout="board"
        wire-reorder="updateTaskOrder"
        wire-toggle="toggleTask"
        wire-delete="deleteTask"
        wire-add="addTask"
    >
        {{-- Column 1: To Do --}}
        <vibe:todo.group name="todo" title="To Do" :count="$todoCount" color="blue">
            @foreach ($tasks->where('group', 'todo') as $task)
                <vibe:todo.item
                    :id="$task['id']"
                    :title="$task['title']"
                    :description="$task['description']"
                    :completed="$task['completed']"
                    :badge="$task['badge']"
                    :badge-variant="$task['badgeVariant']"
                    :due-date="$task['dueDate']"
                    :order="$task['order']"
                    group="todo"
                    wire:key="todo-item-{{ $task['id'] }}"
                />
            @endforeach
        </vibe:todo.group>

        {{-- Column 2: In Progress --}}
        <vibe:todo.group name="progress" title="In Progress" :count="$progressCount" color="amber">
            @foreach ($tasks->where('group', 'progress') as $task)
                <vibe:todo.item
                    :id="$task['id']"
                    :title="$task['title']"
                    group="progress"
                    wire:key="todo-item-{{ $task['id'] }}"
                />
            @endforeach
        </vibe:todo.group>

        {{-- Column 3: Done --}}
        <vibe:todo.group name="done" title="Done" :count="$doneCount" color="emerald">
            @foreach ($tasks->where('group', 'done') as $task)
                <vibe:todo.item
                    :id="$task['id']"
                    :title="$task['title']"
                    group="done"
                    wire:key="todo-item-{{ $task['id'] }}"
                />
            @endforeach
        </vibe:todo.group>
    </vibe:todo>
</div>
BLADE;
                @endphp

                <vibe:preview :title="__('docs/todo.livewire.preview_title')" :code="$snippetLivewire" :center="false">
                    <livewire:demo-todo />
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. REST API Mode Kanban Board --}}
    <x-docs.ui.section
        id="mode-rest-api"
        :title="__('docs/todo.api.title')"
        :description="__('docs/todo.api.desc')"
        divider
    >

                @php
                    $snippetApi = <<<'BLADE'
<vibe:todo 
    mode="api"
    layout="board"
    reorder-url="/api/todos/reorder"
    toggle-url="/api/todos/{id}/toggle"
    delete-url="/api/todos/{id}"
>
    <vibe:todo.group name="review" title="Review & Pending" color="purple">
        <vibe:todo.item
            id="task-1"
            group="review"
            title="Konfigurasi API Endpoint & CSRF Token"
            badge="API"
            badge-variant="primary"
        />
    </vibe:todo.group>

    <vibe:todo.group name="deployed" title="Deployed to Production" color="emerald">
        <vibe:todo.item
            id="task-2"
            group="deployed"
            title="Asynchronous Delete Request"
            :completed="true"
        />
    </vibe:todo.group>
</vibe:todo>
BLADE;
                @endphp

                <vibe:preview :title="__('docs/todo.api.preview_title')" :code="$snippetApi" :center="false">
                    <div class="space-y-3 w-full">
                        <vibe:todo 
                            id="demo-api-todo"
                            mode="api"
                            layout="board"
                            reorder-url="/docs/blade/todo-demo/reorder"
                            toggle-url="/docs/blade/todo-demo/{id}/toggle"
                            delete-url="/docs/blade/todo-demo/{id}"
                        >
                            {{-- Column 1: Backlog / Review --}}
                            <vibe:todo.group name="review" title="Review & Pending" count="2" color="purple">
                                <vibe:todo.item
                                    id="api-task-1"
                                    group="review"
                                    title="Konfigurasi API Endpoint & CSRF Token"
                                    description="Secara otomatis menyertakan header X-CSRF-TOKEN Laravel."
                                    :completed="false"
                                    badge="API"
                                    badge-variant="primary"
                                />
                                <vibe:todo.item
                                    id="api-task-2"
                                    group="review"
                                    title="Optimistic Reordering Handling"
                                    description="UI diperbarui seketika, jika API gagal otomatis rollback ke urutan awal."
                                    :completed="false"
                                    badge="Network"
                                    badge-variant="warning"
                                />
                            </vibe:todo.group>

                            {{-- Column 2: Deployed --}}
                            <vibe:todo.group name="deployed" title="Deployed to Production" count="1" color="emerald">
                                <vibe:todo.item
                                    id="api-task-3"
                                    group="deployed"
                                    title="Asynchronous Delete Request"
                                    description="Animasi fade-out lembut saat item dihapus dari server."
                                    :completed="true"
                                    badge="UX"
                                    badge-variant="outline"
                                />
                            </vibe:todo.group>
                        </vibe:todo>
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Multi-Column Kanban Board with Navigation Buttons --}}
    <x-docs.ui.section
        id="kanban-board"
        :title="__('docs/todo.kanban.title')"
        :description="__('docs/todo.kanban.desc')"
        divider
    >

                @php
                    $snippetKanban = <<<'BLADE'
<vibe:todo 
    id="project-kanban" 
    layout="board" 
    mode="local" 
    :persist="true"
    :nav-buttons="true"
>
    <vibe:todo.group name="backlog" title="To Do" color="blue">
        <vibe:todo.item id="t-1" group="backlog" title="Audit Performa Blade Component" />
    </vibe:todo.group>

    <vibe:todo.group name="progress" title="In Progress" color="amber">
        <vibe:todo.item id="t-2" group="progress" title="Desain Tema Dark Mode" />
    </vibe:todo.group>

    <vibe:todo.group name="done" title="Done" color="emerald">
        <vibe:todo.item id="t-3" group="done" title="Implementasi Anti-FOUC" :completed="true" />
    </vibe:todo.group>
</vibe:todo>
BLADE;
                @endphp

                <vibe:preview :title="__('docs/todo.kanban.preview_title')" :code="$snippetKanban" :center="false">
                    <div class="w-full space-y-3">
                        <div class="flex items-center justify-between pb-1">
                            <span class="text-xs text-muted-foreground flex items-center gap-1.5">
                                <svg class="size-3.5 text-primary shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M12 16v-4" />
                                    <path d="M12 8h.01" />
                                </svg>
                                {{ __('docs/todo.kanban.hint') }}
                            </span>
                            <button 
                                type="button" 
                                @click="(window.VibeTodo ? window.VibeTodo.clear('demo-kanban-board') : null); localStorage.removeItem('vibe-todo-demo-kanban-board'); window.location.reload();" 
                                class="text-xs text-muted-foreground hover:text-foreground font-medium underline cursor-pointer"
                                title="{{ __('docs/todo.kanban.reset_btn') }}"
                            >
                                {{ __('docs/todo.kanban.reset_btn') }}
                            </button>
                        </div>

                        {{-- Kanban Board with :nav-buttons="true" explicitly enabled --}}
                        <vibe:todo id="demo-kanban-board" layout="board" mode="local" :persist="true" :nav-buttons="true" :editable="true">
                            {{-- Column 1: Backlog / To Do --}}
                            <vibe:todo.group name="backlog" title="To Do" count="2" color="blue">
                                <vibe:todo.item
                                    id="kb-1"
                                    group="backlog"
                                    title="Audit Performa Blade Component"
                                    badge="Core"
                                    badge-variant="primary"
                                    due-date="Hari Ini"
                                />
                                <vibe:todo.item
                                    id="kb-2"
                                    group="backlog"
                                    title="Optimasi Touch Event untuk Layar Sentuh"
                                    badge="Mobile"
                                    badge-variant="warning"
                                    due-date="Besok"
                                />
                            </vibe:todo.group>

                            {{-- Column 2: In Progress --}}
                            <vibe:todo.group name="progress" title="In Progress" count="2" color="amber">
                                <vibe:todo.item
                                    id="kb-3"
                                    group="progress"
                                    title="Pengujian Integrasi REST API & Mock"
                                    badge="QA"
                                    badge-variant="outline"
                                    due-date="29 Okt"
                                />
                                <vibe:todo.item
                                    id="kb-4"
                                    group="progress"
                                    title="Desain Tema Dark Mode Kontras Tinggi"
                                    badge="UI"
                                    badge-variant="primary"
                                    due-date="30 Okt"
                                />
                            </vibe:todo.group>

                            {{-- Column 3: Completed / Done --}}
                            <vibe:todo.group name="done" title="Done" count="1" color="emerald">
                                <vibe:todo.item
                                    id="kb-5"
                                    group="done"
                                    title="Implementasi Anti-FOUC Blueprint"
                                    :completed="true"
                                    badge="Done"
                                    badge-variant="default"
                                    due-date="Selesai"
                                />
                            </vibe:todo.group>
                        </vibe:todo>
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Form Submit Mode (THE ONLY NON-KANBAN DEMO) --}}
    <x-docs.ui.section
        id="form-submit"
        :title="__('docs/todo.form.title')"
        :description="__('docs/todo.form.desc')"
        divider
    >

                @php
                    $snippetForm = <<<'BLADE'
<form method="POST" action="{{ route('tasks.batch') }}">
    @csrf
    <vibe:todo mode="form" layout="list" name="batch_tasks">
        @foreach ($items as $item)
            <vibe:todo.item 
                :id="$item->id" 
                :title="$item->title" 
                :order="$loop->index" 
            />
        @endforeach
    </vibe:todo>

    <vibe:button type="submit" class="mt-4 rounded-xl">
        Simpan Perubahan
    </vibe:button>
</form>
BLADE;
                @endphp

                <vibe:preview :title="__('docs/todo.form.preview_title')" :code="$snippetForm" :center="false">
                    <form 
                        method="POST" 
                        action="#" 
                        @submit.prevent="alert('{{ __('docs/todo.form.alert_submitted') }}')" 
                        class="space-y-4 w-full"
                    >
                        {{-- Linear vertical list layout --}}
                        <vibe:todo mode="form" layout="list" name="batch_tasks">
                            <vibe:todo.item
                                id="form-task-1"
                                title="Tahap 1: Verifikasi Identitas Pengguna"
                                :order="0"
                                badge="Wajib"
                                badge-variant="destructive"
                            />
                            <vibe:todo.item
                                id="form-task-2"
                                title="Tahap 2: Pengaturan Preferensi Notifikasi"
                                :order="1"
                                badge="Opsional"
                                badge-variant="outline"
                            />
                            <vibe:todo.item
                                id="form-task-3"
                                title="Tahap 3: Konfirmasi & Kirim Formulir"
                                :order="2"
                                badge="Final"
                                badge-variant="primary"
                            />
                        </vibe:todo>

                        <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <p class="text-xs text-muted-foreground">
                                {!! \App\Support\DocsText::inline(__('docs/todo.form.hint')) !!}
                            </p>
                            <vibe:button type="submit" class="rounded-xl">
                                {{ __('docs/todo.form.submit_btn') }}
                            </vibe:button>
                        </div>
                    </form>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Kanban Board with LocalStorage Persistence --}}
    <x-docs.ui.section
        id="local-persist"
        :title="__('docs/todo.persist.title')"
        :description="__('docs/todo.persist.desc')"
        divider
    >

                @php
                    $snippetPersist = <<<'BLADE'
<vibe:todo 
    id="sprint-board" 
    layout="board" 
    mode="local" 
    :persist="true" 
    storage-key="my-team-sprint-board"
>
    <vibe:todo.group name="sprint_active" title="Sprint Active" color="blue">
        <vibe:todo.item id="p-1" group="sprint_active" title="Penyusunan Roadmap Q4" />
    </vibe:todo.group>

    <vibe:todo.group name="sprint_completed" title="Sprint Completed" color="emerald">
        <vibe:todo.item id="p-2" group="sprint_completed" title="Pembaruan Dokumentasi" :completed="true" />
    </vibe:todo.group>
</vibe:todo>
BLADE;
                @endphp

                <vibe:preview :title="__('docs/todo.persist.preview_title')" :code="$snippetPersist" :center="false">
                    <div class="w-full space-y-3">
                        <div class="flex items-center justify-between pb-1">
                            <span class="text-xs text-muted-foreground flex items-center gap-1.5">
                                <svg class="size-3.5 text-primary shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                                    <polyline points="17 21 17 13 7 13 7 21"/>
                                    <polyline points="7 3 7 8 15 8"/>
                                </svg>
                                {{ __('docs/todo.persist.hint') }}
                            </span>
                            <button 
                                type="button" 
                                @click="(window.VibeTodo ? window.VibeTodo.clear('docs-persist-board') : null); localStorage.removeItem('docs-persist-board'); window.location.reload();" 
                                class="text-xs text-muted-foreground hover:text-foreground font-medium underline cursor-pointer"
                                title="{{ __('docs/todo.persist.reset_btn') }}"
                            >
                                {{ __('docs/todo.persist.reset_btn') }}
                            </button>
                        </div>

                        <vibe:todo id="demo-persist-board" layout="board" mode="local" :persist="true" storage-key="docs-persist-board">
                            <vibe:todo.group name="sprint_active" title="Sprint Active" count="2" color="blue">
                                <vibe:todo.item
                                    id="ps-1"
                                    group="sprint_active"
                                    title="Penyusunan Roadmap Q4"
                                    badge="Planning"
                                    badge-variant="primary"
                                />
                                <vibe:todo.item
                                    id="ps-2"
                                    group="sprint_active"
                                    title="Refactoring CSS Variables Theme"
                                    badge="Core"
                                    badge-variant="warning"
                                />
                            </vibe:todo.group>

                            <vibe:todo.group name="sprint_completed" title="Sprint Completed" count="1" color="emerald">
                                <vibe:todo.item
                                    id="ps-3"
                                    group="sprint_completed"
                                    title="Pembaruan Dokumentasi Multi-bahasa"
                                    :completed="true"
                                    badge="Docs"
                                    badge-variant="outline"
                                />
                            </vibe:todo.group>
                        </vibe:todo>
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. Column Navigation Buttons Control (nav-buttons) --}}
    <x-docs.ui.section
        id="nav-buttons"
        :title="__('docs/todo.nav_buttons.title')"
        :description="__('docs/todo.nav_buttons.desc')"
        divider
    >

                @php
                    $snippetNavButtons = <<<'BLADE'
{{-- Mengaktifkan tombol navigasi kolom secara global di seluruh kartu --}}
<vibe:todo layout="board" :nav-buttons="true">
    <vibe:todo.group name="todo" title="To Do">
        <vibe:todo.item id="t-1" title="Tugas dengan Tombol Navigasi" group="todo" />
    </vibe:todo.group>
    <vibe:todo.group name="done" title="Done">
        ...
    </vibe:todo.group>
</vibe:todo>

{{-- Atau aktifkan secara granular hanya pada item tertentu --}}
<vibe:todo layout="board">
    <vibe:todo.group name="todo" title="To Do">
        <vibe:todo.item id="t-2" title="Tugas Khusus" group="todo" :nav-buttons="true" />
    </vibe:todo.group>
</vibe:todo>
BLADE;
                @endphp

                <vibe:preview :title="__('docs/todo.nav_buttons.preview_title')" :code="$snippetNavButtons" :center="false">
                    <div class="w-full space-y-4">
                        <div class="grid grid-cols-1 gap-4">
                            <div class="space-y-2">
                                <div class="flex items-center gap-2">
                                    <vibe:badge variant="primary" class="font-mono text-[11px]">:nav-buttons="true"</vibe:badge>
                                    <span class="text-xs text-muted-foreground">{{ __('docs/todo.nav_buttons.enabled_hint') }}</span>
                                </div>
                                <vibe:todo id="demo-nav-enabled" layout="board" mode="local" :nav-buttons="true">
                                    <vibe:todo.group name="step_a" title="Tahap A" count="1" color="blue">
                                        <vibe:todo.item
                                            id="nav-demo-1"
                                            group="step_a"
                                            title="Tugas dengan Tombol Navigasi"
                                            description="Perhatikan tombol panah (→) di sebelah kanan."
                                            badge="Enabled"
                                            badge-variant="primary"
                                        />
                                    </vibe:todo.group>

                                    <vibe:todo.group name="step_b" title="Tahap B" count="0" color="amber">
                                    </vibe:todo.group>
                                </vibe:todo>
                            </div>

                            <div class="space-y-2 pt-2 border-t border-border/50">
                                <div class="flex items-center gap-2">
                                    <vibe:badge variant="outline" class="font-mono text-[11px]">:nav-buttons="false" (default)</vibe:badge>
                                    <span class="text-xs text-muted-foreground">{{ __('docs/todo.nav_buttons.disabled_hint') }}</span>
                                </div>
                                <vibe:todo id="demo-nav-disabled" layout="board" mode="local" :nav-buttons="false">
                                    <vibe:todo.group name="step_c" title="Tahap C" count="1" color="purple">
                                        <vibe:todo.item
                                            id="nav-demo-2"
                                            group="step_c"
                                            title="Tugas Standar (Hanya Drag-and-Drop)"
                                            description="Tombol navigasi panah tersembunyi secara default."
                                            badge="Default"
                                            badge-variant="outline"
                                        />
                                    </vibe:todo.group>

                                    <vibe:todo.group name="step_d" title="Tahap D" count="0" color="emerald">
                                    </vibe:todo.group>
                                </vibe:todo>
                            </div>
                        </div>
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 7. Locking Items & Disabling Drag (:lock & :lockable) --}}
    <x-docs.ui.section
        id="card-locking"
        :title="__('docs/todo.lock.title')"
        :description="__('docs/todo.lock.desc')"
        divider
    >
        <x-docs.ui.callout variant="info">
            {!! \App\Support\DocsText::inline(__('docs/todo.lock.mobile_hint')) !!}
        </x-docs.ui.callout>

                @php
                    $snippetLocking = <<<'BLADE'
{{-- 1. Kartu Standar Bebas Digeser (Direct Card Drag) --}}
<vibe:todo layout="list">
    <vibe:todo.item id="t-1" title="Kartu Bebas Digeser" description="Seluruh badan kartu dapat langsung di-drag." />
</vibe:todo>

{{-- 2. Menampilkan Tombol Lock Interaktif (:lockable="true") --}}
{{-- Pengguna dapat mengklik tombol gembok untuk mengunci / membuka kunci kapan saja --}}
<vibe:todo layout="list">
    <vibe:todo.item 
        id="t-2" 
        title="Kartu dengan Tombol Lock Interaktif" 
        description="Arahkan kursor atau sentuh untuk melihat tombol gembok di pojok kanan kartu."
        :lockable="true" 
    />
</vibe:todo>

{{-- 3. Menampilkan Tombol Lock di Subkomponen Header --}}
<vibe:todo layout="list">
    <vibe:todo.item id="t-3">
        <vibe:todo.header :lockable="true">
            <vibe:badge variant="primary">Urgent</vibe:badge>
        </vibe:todo.header>
        <vibe:todo.content>
            <vibe:todo.title>Tugas Penting dengan Header Lock</vibe:todo.title>
        </vibe:todo.content>
    </vibe:todo.item>
</vibe:todo>

{{-- 4. Kunci Seluruh Papan Secara Statis (Global Static Lock) --}}
<vibe:todo layout="list" :lock="true">
    <vibe:todo.item id="t-4" title="Semua Kartu Terkunci Permanen" />
</vibe:todo>

{{-- 5. Kunci Kartu Tertentu Secara Statis (:lock="true") --}}
<vibe:todo layout="list">
    <vibe:todo.item id="t-5" title="Kartu Bebas Bergerak" />
    <vibe:todo.item id="t-6" title="Kartu Terkunci Statis (Pinned)" :lock="true" />
</vibe:todo>
BLADE;
                @endphp

                <vibe:preview :title="__('docs/todo.lock.preview_title')" :code="$snippetLocking" :center="false">
                    <div class="w-full space-y-6">
                        {{-- 1. Unlocked (Default) --}}
                        <div class="space-y-2">
                            <div class="flex items-center gap-2">
                                <vibe:badge variant="primary" class="font-mono text-[11px]">{{ __('docs/todo.lock.unlocked_badge') }}</vibe:badge>
                                <span class="text-xs text-muted-foreground">{{ __('docs/todo.lock.unlocked_desc') }}</span>
                            </div>
                            <vibe:todo id="demo-drag-unlocked" layout="list" mode="local">
                                <vibe:todo.item
                                    id="dh-unlocked"
                                    title="Kartu Bebas Digeser (Direct Card Drag)"
                                    description="Arahkan kursor untuk melihat cursor-grab dan geser kartu secara langsung."
                                    badge="Movable"
                                    badge-variant="primary"
                                />
                            </vibe:todo>
                        </div>

                        {{-- 2. Interactive Lock Button (:lockable="true") --}}
                        <div class="space-y-2 pt-2 border-t border-border/50">
                            <div class="flex items-center gap-2">
                                <vibe:badge variant="warning" class="font-mono text-[11px]">{{ __('docs/todo.lock.lockable_badge') }}</vibe:badge>
                                <span class="text-xs text-muted-foreground">{{ __('docs/todo.lock.lockable_desc') }}</span>
                            </div>
                            <vibe:todo id="demo-drag-lockable" layout="list" mode="local">
                                <vibe:todo.item
                                    id="dh-interactive-lock"
                                    title="Klik Ikon Gembok untuk Mengunci / Membuka"
                                    description="Tombol gembok interaktif muncul di sebelah tombol hapus. Saat terkunci, kartu tidak dapat digeser."
                                    badge="Interactive"
                                    badge-variant="warning"
                                    :lockable="true"
                                />
                            </vibe:todo>
                        </div>

                        {{-- 3. Header Lock Button (<vibe:todo.header :lockable="true">) --}}
                        <div class="space-y-2 pt-2 border-t border-border/50">
                            <div class="flex items-center gap-2">
                                <vibe:badge variant="outline" class="font-mono text-[11px]">{{ __('docs/todo.lock.header_lockable_badge') }}</vibe:badge>
                                <span class="text-xs text-muted-foreground">{{ __('docs/todo.lock.header_lockable_desc') }}</span>
                            </div>
                            <vibe:todo id="demo-header-lockable" layout="list" mode="local">
                                <vibe:todo.item id="dh-header-lock">
                                    <vibe:todo.header :lockable="true">
                                        <div class="flex items-center gap-1.5">
                                            <vibe:badge variant="primary" class="rounded-full">Sprint 14</vibe:badge>
                                            <span class="text-[11px] text-muted-foreground font-mono">TASK-88</span>
                                        </div>
                                    </vibe:todo.header>
                                    <vibe:todo.content>
                                        <vibe:todo.title>Kunci Kartu Lewat Header</vibe:todo.title>
                                        <vibe:todo.description>Tombol gembok di baris header atas dapat diklik untuk mengunci atau membuka kunci kartu.</vibe:todo.description>
                                    </vibe:todo.content>
                                </vibe:todo.item>
                            </vibe:todo>
                        </div>

                        {{-- 4. Locked Permanently (:lock="true") --}}
                        <div class="space-y-2 pt-2 border-t border-border/50">
                            <div class="flex items-center gap-2">
                                <vibe:badge variant="destructive" class="font-mono text-[11px]">{{ __('docs/todo.lock.locked_badge') }}</vibe:badge>
                                <span class="text-xs text-muted-foreground">{{ __('docs/todo.lock.locked_desc') }}</span>
                            </div>
                            <vibe:todo id="demo-drag-locked" layout="list" mode="local">
                                <vibe:todo.item
                                    id="dh-locked"
                                    title="Kartu Terkunci Statis (Pinned / Immovable)"
                                    description="Menampilkan ikon gembok otomatis, draggable dinonaktifkan secara permanen, dan kartu tidak dapat dipindahkan."
                                    badge="Locked"
                                    badge-variant="destructive"
                                    :lock="true"
                                />
                            </vibe:todo>
                        </div>
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 8. Complete Backend Integration Guide --}}
    <x-docs.ui.section
        id="backend-guide"
        :title="__('docs/todo.backend.title')"
        :description="__('docs/todo.backend.desc')"
        divider
    >

                @php
                    $livewireCode = <<<'PHP'
<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Task;

class TaskBoard extends Component
{
    /**
     * Dipanggil otomatis oleh prop: wire-reorder="updateTaskOrder"
     * 
     * @param array $orderedIds Array ID tugas terurut: ['3', '1', '4', '2']
     * @param string|null $changedItemId ID tugas spesifik yang baru saja dipindahkan
     * @param string|null $fromGroup Nama kolom asal (misal: 'todo')
     * @param string|null $toGroup Nama kolom tujuan (misal: 'progress')
     */
    public function updateTaskOrder(array $orderedIds, ?string $changedItemId = null, ?string $fromGroup = null, ?string $toGroup = null): void
    {
        // 1. Perbarui nilai kolom 'order' secara massal di database
        foreach ($orderedIds as $index => $id) {
            Task::where('id', $id)->update(['order' => $index]);
        }

        // 2. Jika tugas berpindah antar kolom status / Kanban group
        if ($changedItemId && $toGroup && $fromGroup !== $toGroup) {
            Task::where('id', $changedItemId)->update([
                'status' => $toGroup,
                'completed' => ($toGroup === 'done'),
            ]);
        }
    }

    /**
     * Dipanggil otomatis oleh prop: wire-toggle="toggleTask"
     */
    public function toggleTask(string $id): void
    {
        $task = Task::findOrFail($id);
        $task->update([
            'completed' => ! $task->completed,
            'status' => ! $task->completed ? 'done' : 'todo',
        ]);
    }

    /**
     * Dipanggil otomatis oleh prop: wire-delete="deleteTask"
     */
    public function deleteTask(string $id): void
    {
        Task::where('id', $id)->delete();
    }

    /**
     * Dipanggil otomatis oleh prop: wire-add="addTask"
     */
    public function addTask(string $title, ?string $group = 'todo'): void
    {
        $clean = trim($title);
        if (empty($clean)) return;

        $targetGroup = $group ?: 'todo';
        $maxOrder = Task::where('status', $targetGroup)->max('order') ?? 0;

        Task::create([
            'title' => $clean,
            'status' => $targetGroup,
            'order' => $maxOrder + 1,
            'completed' => false,
        ]);
    }

    public function render()
    {
        return view('livewire.task-board', [
            'tasks' => Task::orderBy('order')->get(),
        ]);
    }
}
PHP;

                    $apiControllerCode = <<<'PHP'
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;

class TaskApiController extends Controller
{
    /**
     * Endpoint: POST /api/tasks/reorder (sesuai prop: reorder-url)
     */
    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'orderIds' => 'required|array',
            'orderIds.*' => 'required',
            'changedItemId' => 'nullable',
            'fromGroup' => 'nullable|string',
            'toGroup' => 'nullable|string',
        ]);

        // Simpan urutan baru
        foreach ($validated['orderIds'] as $index => $id) {
            Task::where('id', $id)->update(['order' => $index]);
        }

        // Simpan perpindahan kolom status
        if (!empty($validated['changedItemId']) && !empty($validated['toGroup'])) {
            Task::where('id', $validated['changedItemId'])->update([
                'status' => $validated['toGroup'],
                'completed' => ($validated['toGroup'] === 'done'),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Urutan tugas berhasil diperbarui!',
        ]);
    }

    /**
     * Endpoint: POST /api/tasks/{id}/toggle (sesuai prop: toggle-url)
     */
    public function toggle(string $id, Request $request)
    {
        $task = Task::findOrFail($id);
        $task->update([
            'completed' => (bool) $request->input('completed', !$task->completed),
        ]);

        return response()->json(['success' => true, 'task' => $task]);
    }

    /**
     * Endpoint: DELETE /api/tasks/{id} (sesuai prop: delete-url)
     */
    public function destroy(string $id)
    {
        Task::where('id', $id)->delete();
        return response()->json(['success' => true]);
    }

    /**
     * Endpoint: POST /api/tasks (sesuai prop: add-url)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'group' => 'nullable|string',
        ]);

        $task = Task::create([
            'title' => $validated['title'],
            'status' => $validated['group'] ?? 'todo',
            'order' => (Task::where('status', $validated['group'] ?? 'todo')->max('order') ?? 0) + 1,
            'completed' => false,
        ]);

        return response()->json(['success' => true, 'task' => $task], 201);
    }
}
PHP;

                    $formControllerCode = <<<'PHP'
<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;

class TaskBatchController extends Controller
{
    /**
     * Menangani formulir batch submit dari: <vibe:todo mode="form" name="batch_tasks">
     */
    public function updateBatch(Request $request)
    {
        $validated = $request->validate([
            'batch_tasks' => 'required|array',
            'batch_tasks.*.id' => 'required',
            'batch_tasks.*.order' => 'required|integer',
            'batch_tasks.*.completed' => 'required|boolean',
            'batch_tasks.*.group' => 'nullable|string',
        ]);

        // Simpan seluruh perubahan urutan dan status sekaligus dalam 1 transaksi
        \DB::transaction(function () use ($validated) {
            foreach ($validated['batch_tasks'] as $item) {
                Task::where('id', $item['id'])->update([
                    'order' => (int) $item['order'],
                    'completed' => (bool) $item['completed'],
                    'status' => $item['group'] ?? 'default',
                ]);
            }
        });

        return redirect()->back()->with('success', 'Semua perubahan tugas berhasil disimpan!');
    }
}
PHP;
                @endphp

                <vibe:tabs selected="livewire" default="livewire" layout="rows" variant="pill" class="space-y-4">
                    <vibe:tabs.list class="flex-wrap">
                        <vibe:tabs.tab name="livewire">
                            <x-slot:icon>
                                <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                            </x-slot:icon>
                            {{ __('docs/todo.backend.tab_livewire') }}
                        </vibe:tabs.tab>
                        <vibe:tabs.tab name="api">
                            <x-slot:icon>
                                <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                            </x-slot:icon>
                            {{ __('docs/todo.backend.tab_api') }}
                        </vibe:tabs.tab>
                        <vibe:tabs.tab name="form">
                            <x-slot:icon>
                                <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
                            </x-slot:icon>
                            {{ __('docs/todo.backend.tab_form') }}
                        </vibe:tabs.tab>
                    </vibe:tabs.list>

                    {{-- Tab 1: Livewire 3 --}}
                    <vibe:tabs.panel name="livewire">
                        <vibe:card class="p-5 space-y-3">
                            <div class="space-y-1">
                                <p class="text-sm font-semibold text-foreground">{{ __('docs/todo.backend.livewire_card_title') }}</p>
                                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/todo.backend.livewire_card_desc')) !!}</p>
                            </div>
                            <vibe:highlight language="php" title="app/Livewire/TaskBoard.php" :code="$livewireCode" :line-numbers="true" />
                        </vibe:card>
                    </vibe:tabs.panel>

                    {{-- Tab 2: REST API Controller --}}
                    <vibe:tabs.panel name="api">
                        <vibe:card class="p-5 space-y-3">
                            <div class="space-y-1">
                                <p class="text-sm font-semibold text-foreground">{{ __('docs/todo.backend.api_card_title') }}</p>
                                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/todo.backend.api_card_desc')) !!}</p>
                            </div>
                            <vibe:highlight language="php" title="app/Http/Controllers/Api/TaskApiController.php" :code="$apiControllerCode" :line-numbers="true" />
                        </vibe:card>
                    </vibe:tabs.panel>

                    {{-- Tab 3: Form Batch Controller --}}
                    <vibe:tabs.panel name="form">
                        <vibe:card class="p-5 space-y-3">
                            <div class="space-y-1">
                                <p class="text-sm font-semibold text-foreground">{{ __('docs/todo.backend.form_card_title') }}</p>
                                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/todo.backend.form_card_desc')) !!}</p>
                            </div>
                            <vibe:highlight language="php" title="app/Http/Controllers/TaskBatchController.php" :code="$formControllerCode" :line-numbers="true" />
                        </vibe:card>
                    </vibe:tabs.panel>
                </vibe:tabs>
    </x-docs.ui.section>

    {{-- 9. Anti-FOUC Architecture Detail --}}
    <x-docs.ui.section
        id="anti-fouc"
        :title="__('docs/todo.anti_fouc.title')"
        :description="__('docs/todo.anti_fouc.desc')"
        divider
    >
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <vibe:card class="p-4 space-y-2 border border-border/80">
                <div class="size-8 rounded-lg bg-success/10 text-success flex items-center justify-center font-bold text-sm">
                    1
                </div>
                <p class="font-semibold text-sm text-foreground">{{ __('docs/todo.anti_fouc.card1_title') }}</p>
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/todo.anti_fouc.card1_desc')) !!}
                </p>
            </vibe:card>

            <vibe:card class="p-4 space-y-2 border border-border/80">
                <div class="size-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center font-bold text-sm">
                    2
                </div>
                <p class="font-semibold text-sm text-foreground">{{ __('docs/todo.anti_fouc.card2_title') }}</p>
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/todo.anti_fouc.card2_desc')) !!}
                </p>
            </vibe:card>

            <vibe:card class="p-4 space-y-2 border border-border/80">
                <div class="size-8 rounded-lg bg-warning/10 text-warning flex items-center justify-center font-bold text-sm">
                    3
                </div>
                <p class="font-semibold text-sm text-foreground">{{ __('docs/todo.anti_fouc.card3_title') }}</p>
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/todo.anti_fouc.card3_desc')) !!}
                </p>
            </vibe:card>
        </div>
    </x-docs.ui.section>

    {{-- 10. Fitur Kartu Lanjutan (Inline Edit, Subtasks, Multi-Labels & Assignees) --}}
    <x-docs.ui.section
        id="fitur-kartu"
        :title="__('docs/todo.card_features.title')"
        :description="__('docs/todo.card_features.desc')"
        divider
    >

                @php
                    $snippetCardFeatures = <<<'BLADE'
<vibe:todo layout="list" :editable="true">
    {{-- 1. Kartu dengan Subtasks Checklist & Progress Bar --}}
    <vibe:todo.item 
        id="card-feat-1" 
        title="Redesain Halaman Dashboard Analitik" 
        description="Klik dua kali atau klik ikon pensil untuk mengedit teks secara inline."
        :labels="[['text' => 'Frontend', 'variant' => 'primary'], ['text' => 'High', 'variant' => 'destructive']]"
        due-date="Hari Ini"
        :assignees="[['name' => 'Sarah Connor'], ['name' => 'John Doe']]"
    >
        <vibe:todo.subtask id="sub-1" title="Buat wireframe figma resolusi tinggi" :completed="true" />
        <vibe:todo.subtask id="sub-2" title="Slicing komponen grafik chart.js" :completed="true" />
        <vibe:todo.subtask id="sub-3" title="Integrasi endpoint REST API realtime" :completed="false" />
    </vibe:todo.item>

    {{-- 2. Kartu Overdue Terlewat dengan Multi-Labels --}}
    <vibe:todo.item 
        id="card-feat-2" 
        title="Migrasi Database Skema v2" 
        description="Indikator tanggal otomatis bernuansa merah saat melewati batas waktu (overdue)."
        :completed="false"
        :labels="[['text' => 'Backend', 'variant' => 'warning'], ['text' => 'Critical', 'variant' => 'destructive']]"
        due-date="2020-01-01"
        :assignees="[['name' => 'Alex Miller']]"
    />
</vibe:todo>
BLADE;
                @endphp

                <vibe:preview :title="__('docs/todo.card_features.preview_title')" :code="$snippetCardFeatures" :center="false">
                    <div class="w-full space-y-3">
                        <vibe:todo id="demo-card-features" layout="list" :editable="true" mode="local">
                            <vibe:todo.item 
                                id="demo-cf-1" 
                                title="Redesain Halaman Dashboard Analitik" 
                                description="Klik dua kali atau klik ikon pensil untuk mengedit teks ini langsung di tempat."
                                :labels="[['text' => 'Frontend', 'variant' => 'primary'], ['text' => 'High', 'variant' => 'destructive']]"
                                due-date="Hari Ini"
                                :assignees="[['name' => 'Sarah Connor'], ['name' => 'John Doe']]"
                            >
                                <vibe:todo.subtask id="cf-sub-1" title="Buat wireframe figma resolusi tinggi" :completed="true" />
                                <vibe:todo.subtask id="cf-sub-2" title="Slicing komponen grafik chart.js" :completed="true" />
                                <vibe:todo.subtask id="cf-sub-3" title="Integrasi endpoint REST API realtime" :completed="false" />
                            </vibe:todo.item>

                            <vibe:todo.item 
                                id="demo-cf-2" 
                                title="Migrasi Skema Database Transaksi" 
                                description="Indikator tanggal otomatis berwarna merah ketika waktu telah terlewat (overdue)."
                                :completed="false"
                                :labels="[['text' => 'Backend', 'variant' => 'warning'], ['text' => 'Critical', 'variant' => 'destructive']]"
                                due-date="2020-01-01"
                                :assignees="[['name' => 'Alex Miller']]"
                            />
                        </vibe:todo>
                    </div>
                </vibe:preview>

                {{-- Custom Card Content & Action Buttons --}}
                <div class="space-y-2 pt-4 border-t border-border/40">
                    <h3 id="todo-custom-html" class="text-base font-semibold text-foreground">{{ __('docs/todo.card_features.custom_title') }}</h3>
                    <p class="text-xs text-muted-foreground">
                        {!! \App\Support\DocsText::inline(__('docs/todo.card_features.custom_desc')) !!}
                    </p>
                </div>

                @php
                    $snippetCustomHtml = <<<'BLADE'
<vibe:todo layout="board">
    <vibe:todo.group name="kitchen" title="Dapur Masak" color="amber">
        <vibe:todo.item 
            id="order-101" 
            badge="Meja 4" 
            due-date="5m lalu" 
            :deletable="false"
        >
            {{-- Title & Deskripsi diletakkan di dalam komponen --}}
            <vibe:todo.title>Antrian #05</vibe:todo.title>
            <vibe:todo.description>Pelanggan: Budi • ORD-8891</vibe:todo.description>

            {{-- Konten Kustom Tambahan --}}
            <div class="p-2 bg-muted rounded-lg text-xs mt-2">
                Catatan Pesanan: Sedikit gula, es dipisah
            </div>

            <div class="text-[11px] text-muted-foreground flex items-center gap-1 mt-1">
                <span>Rincian Menu: 2x Kopi Susu Aren, 1x Roti Bakar</span>
            </div>

            <div class="flex justify-between mt-2 items-center">
                <vibe:badge variant="secondary">Dine-In</vibe:badge>
                <vibe:badge variant="outline">Prioritas Normal</vibe:badge>
            </div>

            {{-- Slot Tombol Aksi --}}
            <x-slot:actions>
                <vibe:button variant="primary" class="w-full">
                    Selesai Masak
                </vibe:button>
            </x-slot:actions>
        </vibe:todo.item>
    </vibe:todo.group>
</vibe:todo>
BLADE;
                @endphp

                <vibe:preview :title="__('docs/todo.card_features.custom_preview_title')" :code="$snippetCustomHtml" :center="false">
                    <div class="w-full max-w-sm mx-auto">
                        <vibe:todo layout="board" mode="local">
                            <vibe:todo.group name="kitchen" title="Dapur Masak" color="amber" :count="1">
                                <vibe:todo.item 
                                    id="demo-order-101" 
                                    badge="Meja 4" 
                                    due-date="5m lalu" 
                                    :deletable="false"
                                >
                                    {{-- Title & Deskripsi diletakkan di dalam komponen --}}
                                    <vibe:todo.title>Antrian #05</vibe:todo.title>
                                    <vibe:todo.description>Pelanggan: Budi • ORD-8891</vibe:todo.description>

                                    {{-- Konten Kustom Tambahan --}}
                                    <div class="p-2 bg-muted rounded-lg text-xs mt-2">
                                        Catatan Pesanan: Sedikit gula, es dipisah
                                    </div>

                                    <div class="text-[11px] text-muted-foreground flex items-center gap-1 mt-1">
                                        <span>Rincian Menu: 2x Kopi Susu Aren, 1x Roti Bakar</span>
                                    </div>

                                    <div class="flex justify-between mt-2 items-center">
                                        <vibe:badge variant="secondary">Dine-In</vibe:badge>
                                        <vibe:badge variant="outline">Prioritas Normal</vibe:badge>
                                    </div>

                                    {{-- Slot Tombol Aksi --}}
                                    <x-slot:actions>
                                        <vibe:button variant="primary" class="w-full">
                                            Selesai Masak
                                        </vibe:button>
                                    </x-slot:actions>
                                </vibe:todo.item>
                            </vibe:todo.group>
                        </vibe:todo>
                    </div>
                </vibe:preview>

                {{-- Modern UI Card with Header, Content, Subitem & Footer --}}
                <div class="space-y-2 pt-4 border-t border-border/40">
                    <h3 id="todo-modern-card" class="text-base font-semibold text-foreground">{{ __('docs/todo.card_features.modern_title') }}</h3>
                    <p class="text-xs text-muted-foreground">
                        {!! \App\Support\DocsText::inline(__('docs/todo.card_features.modern_desc')) !!}
                    </p>
                </div>

                @php
                    $snippetModernCard = <<<'BLADE'
<vibe:todo layout="board" :editable="true">
    <vibe:todo.group name="in_progress" title="IN PROGRESS">
        <vibe:todo.item id="task-101" class="p-4 rounded-2xl bg-card border border-border/60 shadow-xs space-y-3">
            {{-- 1. Header Kartu: Priority Badge & Menu Titik 3 --}}
            <vibe:todo.header class="flex items-center justify-between pb-0 border-0">
                <vibe:badge variant="destructive" class="rounded-full px-2.5 py-0.5 bg-red-50 text-red-600 border-red-200 text-xs font-semibold">
                    High
                </vibe:badge>
                
                <button type="button" class="text-muted-foreground/60 hover:text-foreground p-1 rounded-md">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/>
                    </svg>
                </button>
            </vibe:todo.header>

            {{-- 2. Content: Title & Description (Bisa Inline Edit) --}}
            <vibe:todo.content class="py-0 space-y-1">
                <vibe:todo.title :editable="true" class="text-sm font-bold text-foreground tracking-tight">
                    Design System Implementation
                </vibe:todo.title>
                <vibe:todo.description :editable="true" class="text-xs text-muted-foreground leading-relaxed line-clamp-2">
                    Create and implement a comprehensive design system for the product to unify colors, typography, and reusable components.
                </vibe:todo.description>
            </vibe:todo.content>

            {{-- 3. Subitem: Wadah Bebas (Progress Bar, Due Date, Status Pill, & Tags) --}}
            <vibe:todo.subitem :total="8" :completed="6" color="indigo" title="Subtasks" class="pt-1 border-0">
                {{-- Baris Due Date & Status Pill --}}
                <div class="flex items-center justify-between text-xs pt-1">
                    <span class="text-muted-foreground flex items-center gap-1 font-medium">
                        <svg class="size-3.5 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        Due: <strong class="text-foreground">Sep 28</strong>
                    </span>
                    <vibe:badge variant="secondary" class="rounded-full bg-slate-900 text-white font-medium text-[11px]">
                        In progress
                    </vibe:badge>
                </div>

                {{-- Tags --}}
                <div class="flex items-center gap-1.5 flex-wrap">
                    <vibe:badge variant="outline" class="rounded-full text-[10px] text-info border-info/30 bg-info/10">Design</vibe:badge>
                    <vibe:badge variant="outline" class="rounded-full text-[10px] text-success border-success/30 bg-success/10">Frontend</vibe:badge>
                    <vibe:badge variant="outline" class="rounded-full text-[10px] text-primary border-primary/30 bg-primary/10">UI/UX</vibe:badge>
                </div>
            </vibe:todo.subitem>

            {{-- 4. Footer: Avatar Stack & Attachment / Comments --}}
            <vibe:todo.footer class="pt-2 border-t border-border/40 flex items-center justify-between text-xs text-muted-foreground">
                <vibe:avatar.group size="xs" :limit="3">
                    <vibe:avatar size="xs" name="Alex Chen" />
                    <vibe:avatar size="xs" name="Sara Connor" />
                    <vibe:avatar size="xs" name="Rizal Tri" />
                    <vibe:avatar size="xs" name="Maya Lee" />
                </vibe:avatar.group>

                <div class="flex items-center gap-3 text-muted-foreground/80">
                    <span class="flex items-center gap-1 hover:text-foreground cursor-pointer">
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                        3
                    </span>
                    <span class="flex items-center gap-1 hover:text-foreground cursor-pointer">
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
                        8
                    </span>
                </div>
            </vibe:todo.footer>
        </vibe:todo.item>
    </vibe:todo.group>
</vibe:todo>
BLADE;
                @endphp

                <vibe:preview :title="__('docs/todo.card_features.modern_preview_title')" :code="$snippetModernCard" :center="false">
                    <div class="w-full max-w-sm mx-auto">
                        <vibe:todo layout="board" mode="local" :editable="true">
                            <vibe:todo.group name="in_progress" title="IN PROGRESS" :count="1">
                                <vibe:todo.item id="demo-modern-card" class="p-4 rounded-2xl bg-card border border-border/60 shadow-xs space-y-3">
                                    {{-- 1. Header Kartu: Priority Badge & Menu Titik 3 --}}
                                    <vibe:todo.header class="flex items-center justify-between pb-0 border-0">
                                        <vibe:badge variant="destructive" class="rounded-full px-2.5 py-0.5 bg-red-50 text-red-600 border-red-200 text-xs font-semibold">
                                            High
                                        </vibe:badge>
                                        
                                        <button type="button" class="text-muted-foreground/60 hover:text-foreground p-1 rounded-md">
                                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/>
                                            </svg>
                                        </button>
                                    </vibe:todo.header>

                                    {{-- 2. Content: Title & Description (Bisa Inline Edit) --}}
                                    <vibe:todo.content class="py-0 space-y-1">
                                        <vibe:todo.title :editable="true" class="text-sm font-bold text-foreground tracking-tight">
                                            Design System Implementation
                                        </vibe:todo.title>
                                        <vibe:todo.description :editable="true" class="text-xs text-muted-foreground leading-relaxed line-clamp-2">
                                            Create and implement a comprehensive design system for the product to unify colors, typography, and reusable components.
                                        </vibe:todo.description>
                                    </vibe:todo.content>

                                    {{-- 3. Subitem: Wadah Bebas (Progress Bar, Due Date, Status Pill, & Tags) --}}
                                    <vibe:todo.subitem :total="8" :completed="6" color="indigo" title="Subtasks" class="pt-1 border-0">
                                        {{-- Baris Due Date & Status Pill --}}
                                        <div class="flex items-center justify-between text-xs pt-1">
                                            <span class="text-muted-foreground flex items-center gap-1 font-medium">
                                                <svg class="size-3.5 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                                Due: <strong class="text-foreground">Sep 28</strong>
                                            </span>
                                            <vibe:badge variant="secondary" class="rounded-full bg-slate-900 text-white font-medium text-[11px]">
                                                In progress
                                            </vibe:badge>
                                        </div>

                                        {{-- Tags --}}
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <vibe:badge variant="outline" class="rounded-full text-[10px] text-info border-info/30 bg-info/10">Design</vibe:badge>
                                            <vibe:badge variant="outline" class="rounded-full text-[10px] text-success border-success/30 bg-success/10">Frontend</vibe:badge>
                                            <vibe:badge variant="outline" class="rounded-full text-[10px] text-primary border-primary/30 bg-primary/10">UI/UX</vibe:badge>
                                        </div>
                                    </vibe:todo.subitem>

                                    {{-- 4. Footer: Avatar Stack & Attachment / Comments --}}
                                    <vibe:todo.footer class="pt-2 border-t border-border/40 flex items-center justify-between text-xs text-muted-foreground">
                                        <vibe:avatar.group size="xs" :limit="3">
                                            <vibe:avatar size="xs" name="Alex Chen" />
                                            <vibe:avatar size="xs" name="Sara Connor" />
                                            <vibe:avatar size="xs" name="Rizal Tri" />
                                            <vibe:avatar size="xs" name="Maya Lee" />
                                        </vibe:avatar.group>

                                        <div class="flex items-center gap-3 text-muted-foreground/80">
                                            <span class="flex items-center gap-1 hover:text-foreground cursor-pointer">
                                                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                                                3
                                            </span>
                                            <span class="flex items-center gap-1 hover:text-foreground cursor-pointer">
                                                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
                                                8
                                            </span>
                                        </div>
                                    </vibe:todo.footer>
                                </vibe:todo.item>
                            </vibe:todo.group>
                        </vibe:todo>
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 11. Superpower Kolom Kanban & Live Search --}}
    <x-docs.ui.section
        id="kolom-superpower"
        :title="__('docs/todo.kanban_superpower.title')"
        :description="__('docs/todo.kanban_superpower.desc')"
        divider
    >

                @php
                    $snippetKanbanSuperpower = <<<'BLADE'
<vibe:todo 
    layout="board" 
    :searchable="true" 
    search-placeholder="Ketik untuk memfilter tugas secara instan..."
    :quick-add="true"
>
    {{-- Kolom dengan Quick Add & WIP Limit 2 Tugas --}}
    <vibe:todo.group name="sp_progress" title="In Progress" color="amber" :count="2" :max="2">
        <vibe:todo.item id="kb-wip-1" title="Optimasi Query SQL N+1" />
        <vibe:todo.item id="kb-wip-2" title="Implementasi Caching Redis" />
    </vibe:todo.group>

    {{-- Kolom Collapsible yang Dapat Dilipat --}}
    <vibe:todo.group name="sp_done" title="Completed" color="emerald" :count="1" :collapsible="true">
        <vibe:todo.item id="kb-col-1" title="Setup Pipeline CI/CD GitHub Actions" :completed="true" />
    </vibe:todo.group>
</vibe:todo>
BLADE;
                @endphp

                <vibe:preview :title="__('docs/todo.kanban_superpower.preview_title')" :code="$snippetKanbanSuperpower" :center="false">
                    <div class="w-full space-y-3">
                        <vibe:todo 
                            id="demo-kanban-superpowers"
                            layout="board" 
                            :searchable="true" 
                            search-placeholder="Ketik untuk memfilter tugas secara instan..."
                            :quick-add="true"
                            mode="local"
                        >
                            {{-- Kolom 1: In Progress with WIP Limit 2 --}}
                            <vibe:todo.group name="sp_progress" title="In Progress" color="amber" :count="2" :max="2">
                                <vibe:todo.item id="sp-task-1" group="sp_progress" title="Optimasi Query SQL N+1" badge="Core" badge-variant="warning" />
                                <vibe:todo.item id="sp-task-2" group="sp_progress" title="Implementasi Caching Redis" badge="Backend" badge-variant="primary" />
                            </vibe:todo.group>

                            {{-- Kolom 2: Review --}}
                            <vibe:todo.group name="sp_review" title="Code Review" color="blue" :count="1" :max="3">
                                <vibe:todo.item id="sp-task-3" group="sp_review" title="Audit Keamanan Token JWT" badge="Security" badge-variant="destructive" />
                            </vibe:todo.group>

                            {{-- Kolom 3: Done with Collapsible --}}
                            <vibe:todo.group name="sp_done" title="Completed" color="emerald" :count="1" :collapsible="true">
                                <vibe:todo.item id="sp-task-4" group="sp_done" title="Setup Pipeline CI/CD GitHub Actions" :completed="true" />
                            </vibe:todo.group>
                        </vibe:todo>
                    </div>
                </vibe:preview>
    </x-docs.ui.section>

    {{-- 12. JavaScript Events API --}}
    @php
        $todoEventListenerSnippet = <<<'JS'
document.addEventListener('vibe:todo-reordered', (e) => {
    console.log('Moved item:', e.detail.changedItemId);
    console.log('From column:', e.detail.fromGroup, 'to:', e.detail.toGroup);
    console.log('Order IDs:', e.detail.orderIds);
});
JS;
    @endphp
    <x-docs.ui.section
        id="events"
        :title="__('docs/todo.events.title')"
        :description="__('docs/todo.events.desc')"
        divider
    >
        <x-docs.ui.props-table
            mode="events"
            :headers="[__('docs/todo.events.table_event'), __('docs/todo.events.table_detail'), __('docs/todo.events.table_desc')]"
            :items="[
                ['vibe:todo-reordered', '{ id, changedItemId, fromGroup, toGroup, orderIds, order }', __('docs/todo.events.reordered_desc')],
                ['vibe:todo-toggled', '{ id, itemId, completed }', __('docs/todo.events.toggled_desc')],
                ['vibe:todo-deleted', '{ id, itemId }', __('docs/todo.events.deleted_desc')],
                ['vibe:todo-added', '{ title, group }', __('docs/todo.events.added_desc')],
                ['vibe:todo-updated', '{ id, itemId, title, description, group }', __('docs/todo.events.updated_desc')],
                ['vibe:todo-lock-toggled', '{ id, itemId, locked }', __('docs/todo.events.lock_toggled_desc')],
                ['vibe:todo-subtask-updated', '{ todoId, itemId, subtaskId, completed }', __('docs/todo.events.subtask_updated_desc')],
            ]"
        />

        <vibe:highlight language="javascript" :title="__('docs/todo.events.listener_example')" :code="$todoEventListenerSnippet" />
    </x-docs.ui.section>

    {{-- 13. Complete Props Reference --}}
    @include('docs.todo.partials.api-reference')
</x-docs.ui.page>
