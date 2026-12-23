<x-docs.ui.page
    :title="__('docs/context.title')"
    :description="__('docs/context.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/context.title'), 'url' => route('docs.context.index')],
    ]"
    currentRoute="docs.context.index"
>
    <x-docs.ui.hero
        :badge="__('docs/context.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:context"
        :group="__('docs/context.group')"
        :title="__('docs/context.title')"
        :description="__('docs/context.description')"
        currentRoute="docs.context.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/context.hero_preview.title')" minHeight="220px">
        <vibe:preview.code>
<\vibe:context menu="hero-context-menu">
    <\vibe:card variant="container" class="w-full max-w-md cursor-context-menu select-none p-6 text-center">
        <p class="text-sm font-medium text-foreground">{{ __('docs/context.hero_preview.prompt_title') }}</p>
        <p class="text-xs text-muted-foreground mt-1">{{ __('docs/context.hero_preview.prompt_desc') }}</p>
    </\vibe:card>
</\vibe:context>

<\vibe:context.menu id="hero-context-menu" width="48">
    <\vibe:context.item>{{ __('docs/context.hero_preview.edit') }}</\vibe:context.item>
    <\vibe:context.item>{{ __('docs/context.hero_preview.duplicate') }}</\vibe:context.item>
    <\vibe:context.divider />
    <\vibe:context.item destructive>{{ __('docs/context.hero_preview.delete') }}</\vibe:context.item>
</\vibe:context.menu>
        </vibe:preview.code>

        <div class="w-full flex justify-center">
            <vibe:context menu="hero-context-menu-live">
                <vibe:card variant="container" class="w-full max-w-md cursor-context-menu select-none p-6 text-center border-dashed">
                    <p class="text-sm font-medium text-foreground">{{ __('docs/context.hero_preview.prompt_title') }}</p>
                    <p class="text-xs text-muted-foreground mt-1">{!! \App\Support\DocsText::inline(__('docs/context.hero_preview.prompt_desc')) !!}</p>
                </vibe:card>
            </vibe:context>

            <vibe:context.menu id="hero-context-menu-live" width="48">
                <vibe:context.item @click="$vibe.toast.info(@js(__('docs/context.hero_preview.toast_edit')))">
                    {{ __('docs/context.hero_preview.edit') }}
                </vibe:context.item>
                <vibe:context.item @click="$vibe.toast.success(@js(__('docs/context.hero_preview.toast_duplicate')))">
                    {{ __('docs/context.hero_preview.duplicate') }}
                </vibe:context.item>
                <vibe:context.divider />
                <vibe:context.item destructive @click="$vibe.toast.error(@js(__('docs/context.hero_preview.toast_delete')))">
                    {{ __('docs/context.hero_preview.delete') }}
                </vibe:context.item>
            </vibe:context.menu>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/context.installation.title')"
        :description="__('docs/context.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/context.installation.cli_title')"
            code="php artisan vibe:component context"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/context.usage.title')"
        :description="__('docs/context.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/context.usage.blade_title')">
<\vibe:context menu="my-menu">
    <div class="p-6 border rounded-xl">{{ __('docs/context.usage.area_text') }}</div>
</\vibe:context>

<\vibe:context.menu id="my-menu">
    <\vibe:context.item>{{ __('docs/context.usage.edit') }}</\vibe:context.item>
    <\vibe:context.divider />
    <\vibe:context.item destructive>{{ __('docs/context.usage.delete') }}</\vibe:context.item>
</\vibe:context.menu>
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 1. Card Target --}}
    <x-docs.ui.section
        id="basic-usage"
        :title="__('docs/context.basic_usage.title')"
        :description="__('docs/context.basic_usage.desc')"
        divider
    >
        <vibe:preview :title="__('docs/context.basic_usage.preview_title')" minHeight="220px">
            <vibe:preview.code>
<\vibe:context menu="basic-card-menu">
    <\vibe:card class="cursor-context-menu select-none p-6 text-center">
        <p class="font-medium text-sm">{{ __('docs/context.basic_usage.prompt_title') }}</p>
        <p class="text-xs text-muted-foreground mt-1">{{ __('docs/context.basic_usage.prompt_desc') }}</p>
    </\vibe:card>
</\vibe:context>

<\vibe:context.menu id="basic-card-menu" width="52">
    <\vibe:context.label>{{ __('docs/context.basic_usage.group_label') }}</\vibe:context.label>
    <\vibe:context.item>{{ __('docs/context.basic_usage.view') }}</\vibe:context.item>
    <\vibe:context.item>{{ __('docs/context.basic_usage.edit') }}</\vibe:context.item>
    <\vibe:context.item>{{ __('docs/context.basic_usage.copy_link') }}</\vibe:context.item>
    <\vibe:context.divider />
    <\vibe:context.item destructive>{{ __('docs/context.basic_usage.delete') }}</\vibe:context.item>
</\vibe:context.menu>
            </vibe:preview.code>

            <div class="w-full flex justify-center">
                <vibe:context menu="basic-card-menu-live">
                    <vibe:card class="w-full max-w-md cursor-context-menu select-none p-6 text-center">
                        <p class="font-medium text-sm text-foreground">{{ __('docs/context.basic_usage.prompt_title') }}</p>
                        <p class="text-xs text-muted-foreground mt-1">{{ __('docs/context.basic_usage.prompt_desc') }}</p>
                    </vibe:card>
                </vibe:context>

                <vibe:context.menu id="basic-card-menu-live" width="52">
                    <vibe:context.label>{{ __('docs/context.basic_usage.group_label') }}</vibe:context.label>
                    <vibe:context.item @click="$vibe.toast.info(@js(__('docs/context.basic_usage.toast_view')))">{{ __('docs/context.basic_usage.view') }}</vibe:context.item>
                    <vibe:context.item @click="$vibe.toast.info(@js(__('docs/context.basic_usage.toast_edit')))">{{ __('docs/context.basic_usage.edit') }}</vibe:context.item>
                    <vibe:context.item @click="$vibe.toast.success(@js(__('docs/context.basic_usage.toast_copy')))">{{ __('docs/context.basic_usage.copy_link') }}</vibe:context.item>
                    <vibe:context.divider />
                    <vibe:context.item destructive @click="$vibe.toast.error(@js(__('docs/context.basic_usage.toast_delete')))">{{ __('docs/context.basic_usage.delete') }}</vibe:context.item>
                </vibe:context.menu>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Blade Table Integration --}}
    @php
        $contextUsers = [
            ['id' => '#101', 'name' => 'Ahmad Fauzan', 'email' => 'ahmad@teknovate.co.id', 'role' => 'Admin', 'status' => 'active'],
            ['id' => '#102', 'name' => 'Siti Nurhaliza', 'email' => 'siti@teknovate.co.id', 'role' => 'Editor', 'status' => 'active'],
            ['id' => '#103', 'name' => 'Raka Pradana', 'email' => 'raka@teknovate.co.id', 'role' => 'Viewer', 'status' => 'inactive'],
        ];
    @endphp
    <x-docs.ui.section
        id="blade-table"
        :title="__('docs/context.blade_table.title')"
        :description="__('docs/context.blade_table.desc')"
        divider
    >
        <vibe:preview :title="__('docs/context.blade_table.preview_title')">
            <vibe:preview.code>
<\vibe:table>
    <\vibe:table.header>
        <\vibe:table.column>ID</\vibe:table.column>
        <\vibe:table.column>Name</\vibe:table.column>
        <\vibe:table.column>Email</\vibe:table.column>
        <\vibe:table.column>Role</\vibe:table.column>
        <\vibe:table.column>Status</\vibe:table.column>
    </\vibe:table.header>
    <\vibe:table.rows>
        @@foreach ($contextUsers as $user)
            <\vibe:table.row
                class="cursor-context-menu select-none hover:bg-muted/50"
                @contextmenu.prevent="$dispatch('open-context', { menu: 'table-menu', x: $event.clientX, y: $event.clientY, data: @{{ json_encode($user) }} })"
            >
                <\vibe:table.cell class="font-mono text-xs">@{{ $user['id'] }}</\vibe:table.cell>
                <\vibe:table.cell class="font-medium text-foreground">@{{ $user['name'] }}</\vibe:table.cell>
                <\vibe:table.cell class="text-muted-foreground">@{{ $user['email'] }}</\vibe:table.cell>
                <\vibe:table.cell><\vibe:badge variant="outline">@{{ $user['role'] }}</\vibe:badge></\vibe:table.cell>
                <\vibe:table.cell>
                    <\vibe:badge :variant="$user['status'] === 'active' ? 'success' : 'secondary'" class="rounded-full">
                        @{{ $user['status'] === 'active' ? 'Active' : 'Inactive' }}
                    </\vibe:badge>
                </\vibe:table.cell>
            </\vibe:table.row>
        @@endforeach
    </\vibe:table.rows>
</\vibe:table>

<\vibe:context.menu id="table-menu" width="52">
    <\vibe:context.label><span x-text="$context.data?.name ?? 'User'"></span></\vibe:context.label>
    <\vibe:context.divider />
    <\vibe:context.item @click="$vibe.toast.info('Edit ' + ($context.data?.name || ''))">Edit</\vibe:context.item>
    <\vibe:context.item @click="$vibe.toast.info('Profile ' + ($context.data?.email || ''))">View Profile</\vibe:context.item>
    <\vibe:context.divider />
    <\vibe:context.item.delete x-on:click.stop="vibeConfirmDelete($el, () => { $vibe.toast.error('Deleted ' + ($context.data?.name || '')) })" />
</\vibe:context.menu>
            </vibe:preview.code>

            <div class="w-full space-y-3">
                <p class="text-xs text-muted-foreground">{{ __('docs/context.blade_table.hint') }}</p>
                <vibe:table>
                    <vibe:table.header>
                        <vibe:table.column>{{ __('docs/context.blade_table.col_id') }}</vibe:table.column>
                        <vibe:table.column>{{ __('docs/context.blade_table.col_name') }}</vibe:table.column>
                        <vibe:table.column>{{ __('docs/context.blade_table.col_email') }}</vibe:table.column>
                        <vibe:table.column>{{ __('docs/context.blade_table.col_role') }}</vibe:table.column>
                        <vibe:table.column>{{ __('docs/context.blade_table.col_status') }}</vibe:table.column>
                    </vibe:table.header>
                    <vibe:table.rows>
                        @foreach ($contextUsers as $user)
                            <vibe:table.row
                                class="cursor-context-menu select-none hover:bg-muted/50"
                                @contextmenu.prevent="$dispatch('open-context', { menu: 'blade-table-context-menu-live', x: $event.clientX, y: $event.clientY, data: {{ json_encode($user) }} })"
                            >
                                <vibe:table.cell class="font-mono text-xs">{{ $user['id'] }}</vibe:table.cell>
                                <vibe:table.cell class="font-medium text-foreground">{{ $user['name'] }}</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ $user['email'] }}</vibe:table.cell>
                                <vibe:table.cell><vibe:badge variant="outline">{{ $user['role'] }}</vibe:badge></vibe:table.cell>
                                <vibe:table.cell>
                                    <vibe:badge :variant="$user['status'] === 'active' ? 'success' : 'secondary'" class="rounded-full">
                                        {{ $user['status'] === 'active' ? __('docs/context.blade_table.active') : __('docs/context.blade_table.inactive') }}
                                    </vibe:badge>
                                </vibe:table.cell>
                            </vibe:table.row>
                        @endforeach
                    </vibe:table.rows>
                </vibe:table>

                <vibe:context.menu id="blade-table-context-menu-live" width="52">
                    <vibe:context.label>
                        <span x-text="$context.data?.name ?? 'User'"></span>
                    </vibe:context.label>
                    <vibe:context.divider />
                    <vibe:context.item @click="$vibe.toast.info(@js(__('docs/context.blade_table.toast_edit')) + ($context.data?.name || ''))">
                        {{ __('docs/context.blade_table.edit') }}
                    </vibe:context.item>
                    <vibe:context.item @click="$vibe.toast.info(@js(__('docs/context.blade_table.toast_profile')) + ($context.data?.email || ''))">
                        {{ __('docs/context.blade_table.view_profile') }}
                    </vibe:context.item>
                    <vibe:context.divider />
                    <vibe:context.item.delete x-on:click.stop="vibeConfirmDelete($el, () => { $vibe.toast.error({{ \Illuminate\Support\Js::from(__('docs/context.blade_table.toast_delete')) }} + ($context.data?.name || '')) })" />
                </vibe:context.menu>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Livewire DataTable Integration --}}
    <x-docs.ui.section
        id="datatable-integration"
        :title="__('docs/context.datatable.title')"
        :description="__('docs/context.datatable.desc')"
        divider
    >
        @php
            $editActionLabel = __('docs/context.datatable.edit_action');
            $step1 = __('docs/context.datatable.step_1');
            $step2 = __('docs/context.datatable.step_2');
            $step3 = __('docs/context.datatable.step_3');
            $step4 = __('docs/context.datatable.step_4');
            $contextDataTablePhp = <<<PHP
use Teknovate\\VibeUi\\DataTable\\VibeDataTableComponent;

class UserTable extends VibeDataTableComponent
{
    public function configure(): void
    {
        parent::configure();
        \$this->setPrimaryKey('id');

        // {$step1}
        \$this->contextMenu = true;

        // {$step2}
        \$this->contextMenuWidth = '52';
    }

    // {$step3}
    public function contextData(\$row): array
    {
        return ['id' => \$row->id, 'name' => \$row->name];
    }

    // {$step4}
    public function contextMenu(): string
    {
        return <<<'HTML'
            <vibe:context.label><span x-text="\$context.data.name"></span></vibe:context.label>
            <vibe:context.divider />
            <vibe:context.item @click="\$wire.edit(\$context.data.id)">{$editActionLabel}</vibe:context.item>
        HTML;
    }
}
PHP;
        @endphp
        <vibe:highlight language="php" :title="__('docs/context.datatable.php_title')" :code="$contextDataTablePhp" />
    </x-docs.ui.section>

    {{-- 4. Nested Submenu --}}
    <x-docs.ui.section
        id="submenu"
        :title="__('docs/context.submenu.title')"
        :description="__('docs/context.submenu.desc')"
        divider
    >
        <vibe:preview :title="__('docs/context.submenu.preview_title')" minHeight="220px">
            <vibe:preview.code>
<\vibe:context menu="nested-context-menu">
    <div class="w-full max-w-md border border-dashed border-border rounded-xl p-8 text-center cursor-context-menu select-none bg-muted/10">
        <p class="text-sm text-muted-foreground">Right-click here for nested submenu actions.</p>
    </div>
</\vibe:context>

<\vibe:context.menu id="nested-context-menu" width="52">
    <\vibe:context.item>Open</\vibe:context.item>
    <\vibe:context.sub label="Export">
        <\vibe:context.item>Export PDF</\vibe:context.item>
        <\vibe:context.item>Export Excel</\vibe:context.item>
        <\vibe:context.item>Export CSV</\vibe:context.item>
    </\vibe:context.sub>
    <\vibe:context.sub label="Share">
        <\vibe:context.item>Copy Link</\vibe:context.item>
        <\vibe:context.item>Send Email</\vibe:context.item>
    </\vibe:context.sub>
    <\vibe:context.divider />
    <\vibe:context.item>Archive</\vibe:context.item>
</\vibe:context.menu>
            </vibe:preview.code>

            <div class="w-full flex justify-center">
                <vibe:context menu="submenu-demo-live">
                    <div class="w-full max-w-md border border-dashed border-border rounded-xl p-8 text-center cursor-context-menu select-none bg-muted/10">
                        <p class="text-sm text-muted-foreground">{{ __('docs/context.submenu.prompt') }}</p>
                    </div>
                </vibe:context>

                <vibe:context.menu id="submenu-demo-live" width="52">
                    <vibe:context.item>{{ __('docs/context.submenu.open') }}</vibe:context.item>
                    <vibe:context.sub :label="__('docs/context.submenu.export')">
                        <vibe:context.item @click="$vibe.toast.info(@js(__('docs/context.submenu.toast_pdf')))">{{ __('docs/context.submenu.export_pdf') }}</vibe:context.item>
                        <vibe:context.item @click="$vibe.toast.info(@js(__('docs/context.submenu.toast_excel')))">{{ __('docs/context.submenu.export_excel') }}</vibe:context.item>
                        <vibe:context.item @click="$vibe.toast.info(@js(__('docs/context.submenu.toast_csv')))">{{ __('docs/context.submenu.export_csv') }}</vibe:context.item>
                    </vibe:context.sub>
                    <vibe:context.sub :label="__('docs/context.submenu.share')">
                        <vibe:context.item @click="$vibe.toast.success(@js(__('docs/context.submenu.toast_copy_link')))">{{ __('docs/context.submenu.copy_link') }}</vibe:context.item>
                        <vibe:context.item @click="$vibe.toast.info(@js(__('docs/context.submenu.toast_email')))">{{ __('docs/context.submenu.send_email') }}</vibe:context.item>
                    </vibe:context.sub>
                    <vibe:context.divider />
                    <vibe:context.item @click="$vibe.toast.warning(@js(__('docs/context.submenu.toast_archive')))">{{ __('docs/context.submenu.archive') }}</vibe:context.item>
                </vibe:context.menu>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Confirmed Delete Item --}}
    <x-docs.ui.section
        id="destructive"
        :title="__('docs/context.destructive.title')"
        :description="__('docs/context.destructive.desc')"
        divider
    >
        <vibe:preview :title="__('docs/context.destructive.preview_title')" minHeight="200px">
            <vibe:preview.code>
<\vibe:context menu="delete-menu">
    <div class="w-full max-w-md border border-dashed border-destructive/40 rounded-xl p-8 text-center cursor-context-menu select-none bg-destructive/5">
        <p class="text-sm text-destructive">Right-click here to test confirmed delete.</p>
    </div>
</\vibe:context>

<\vibe:context.menu id="delete-menu" width="48">
    <\vibe:context.item>Edit</\vibe:context.item>
    <\vibe:context.divider />
    <\vibe:context.item.delete x-on:click.stop="vibeConfirmDelete($el, () => { $vibe.toast.error('Deleted!') })" />
</\vibe:context.menu>
            </vibe:preview.code>

            <div class="w-full flex justify-center">
                <vibe:context menu="destructive-demo-live">
                    <div class="w-full max-w-md border border-dashed border-destructive/40 rounded-xl p-8 text-center cursor-context-menu select-none bg-destructive/5">
                        <p class="text-sm text-destructive">{{ __('docs/context.destructive.prompt') }}</p>
                    </div>
                </vibe:context>

                <vibe:context.menu id="destructive-demo-live" width="48">
                    <vibe:context.item @click="$vibe.toast.info(@js(__('docs/context.destructive.toast_edit')))">
                        {{ __('docs/context.destructive.edit') }}
                    </vibe:context.item>
                    <vibe:context.divider />
                    <vibe:context.item.delete x-on:click.stop="vibeConfirmDelete($el, () => { $vibe.toast.error({{ \Illuminate\Support\Js::from(__('docs/context.destructive.toast_delete')) }}) })" />
                </vibe:context.menu>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. Programmatic Control --}}
    <x-docs.ui.section
        id="programmatic"
        :title="__('docs/context.programmatic.title')"
        :description="__('docs/context.programmatic.desc')"
        divider
    >
        <vibe:preview :title="__('docs/context.programmatic.preview_title')" minHeight="220px">
            <vibe:preview.code>
<\vibe:button
    variant="primary"
    @click="$vibe.context('prog-menu').show($event.clientX, $event.clientY, { id: 42, name: 'Workspace Invoice' })"
>
    Open Context Menu
</\vibe:button>
<\vibe:button variant="secondary" @click="$vibe.contexts.close()">
    Close All
</\vibe:button>

<\vibe:context.menu id="prog-menu" width="52">
    <\vibe:context.label><span x-text="$context.data?.name ?? 'Record'"></span></\vibe:context.label>
    <\vibe:context.divider />
    <\vibe:context.item @click="$vibe.toast.info('Edit #' + ($context.data?.id ?? ''))">Edit</\vibe:context.item>
    <\vibe:context.item @click="$vibe.toast.info('Duplicate #' + ($context.data?.id ?? ''))">Duplicate</\vibe:context.item>
    <\vibe:context.divider />
    <\vibe:context.item.delete x-on:click.stop="vibeConfirmDelete($el, () => { $vibe.toast.error('Deleted #' + ($context.data?.id ?? '')) })" />
</\vibe:context.menu>
            </vibe:preview.code>

            <div class="flex flex-wrap items-center justify-center gap-3">
                <vibe:button
                    variant="primary"
                    @click="$vibe.context('prog-menu-live').show($event.clientX, $event.clientY, { id: 42, name: @js(__('docs/context.programmatic.sample_item_name')) })"
                >
                    {{ __('docs/context.programmatic.btn_open') }}
                </vibe:button>
                <vibe:button variant="secondary" @click="$vibe.contexts.close()">
                    {{ __('docs/context.programmatic.btn_close_all') }}
                </vibe:button>

                <vibe:context.menu id="prog-menu-live" width="52">
                    <vibe:context.label>
                        <span x-text="$context.data?.name ?? 'Record'"></span>
                    </vibe:context.label>
                    <vibe:context.divider />
                    <vibe:context.item @click="$vibe.toast.info(@js(__('docs/context.programmatic.toast_edit')) + ($context.data?.id ?? ''))">
                        {{ __('docs/context.programmatic.edit') }}
                    </vibe:context.item>
                    <vibe:context.item @click="$vibe.toast.info(@js(__('docs/context.programmatic.toast_duplicate')) + ($context.data?.id ?? ''))">
                        {{ __('docs/context.programmatic.duplicate') }}
                    </vibe:context.item>
                    <vibe:context.divider />
                    <vibe:context.item.delete x-on:click.stop="vibeConfirmDelete($el, () => { $vibe.toast.error({{ \Illuminate\Support\Js::from(__('docs/context.programmatic.toast_delete')) }} + ($context.data?.id ?? '')) })" />
                </vibe:context.menu>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/context.api.title')"
        :description="__('docs/context.api.desc')"
    >
        <div class="space-y-8">
            <div class="space-y-3">
                <h3 id="api-context-props" class="text-base font-semibold text-foreground">{{ __('docs/context.api.context_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/context.api.context_props')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-context-menu-props" class="text-base font-semibold text-foreground">{{ __('docs/context.api.menu_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/context.api.menu_props')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-context-item-props" class="text-base font-semibold text-foreground">{{ __('docs/context.api.item_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/context.api.item_props')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-context-delete-props" class="text-base font-semibold text-foreground">{{ __('docs/context.api.delete_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/context.api.delete_props')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-context-sub-props" class="text-base font-semibold text-foreground">{{ __('docs/context.api.sub_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/context.api.sub_props')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-context-slots" class="text-base font-semibold text-foreground">{{ __('docs/context.api.slots_title') }}</h3>
                <x-docs.ui.props-table mode="slots" :items="__('docs/context.api.slots')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-context-events" class="text-base font-semibold text-foreground">{{ __('docs/context.api.events_title') }}</h3>
                <x-docs.ui.props-table mode="events" :headers="__('docs/context.api.events_headers')" :items="__('docs/context.api.events')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
