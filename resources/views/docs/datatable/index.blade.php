<x-docs.ui.page
    :title="__('docs/datatable.title')"
    :description="__('docs/datatable.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/datatable.title'), 'url' => route('docs.datatable.index')],
    ]"
    currentRoute="docs.datatable.index"
>
    @php
        $c = fn(string $key) => __('docs/datatable.code.' . $key);
    @endphp

    <x-docs.ui.hero
        :badge="__('docs/datatable.badge')"
        :group="__('docs/datatable.group')"
        :title="__('docs/datatable.title')"
        :description="__('docs/datatable.description')"
    >
        <div class="flex flex-wrap items-center gap-1.5">
            @foreach (['Livewire 3', 'Rappasoft Engine', 'Inline Editable', 'Context Menu', 'Debounced Search', 'Column Search', 'Multi-Sort', 'Bulk Actions', 'Column Selector', 'Popover Filters', 'Footer Aggregates', 'Zebra / Striped', 'Full-Spec Demo'] as $badge)
                <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">{{ $badge }}</vibe:badge>
            @endforeach
        </div>
    </x-docs.ui.hero>

            {{-- Cara Memanggil DataTable --}}
            <section id="cara-memanggil-datatable" class="space-y-6">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/datatable.how_to_call.title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/datatable.how_to_call.desc') !!}
                    </p>
                </div>

                {{-- 1. Menggunakan Tag Helper <vibe:datatable> --}}
                <div id="memanggil-vibe-tag" class="space-y-3">
                    <h3 class="text-base font-semibold text-foreground">{{ __('docs/datatable.how_to_call.vibe_tag.title') }}</h3>
                    <p class="text-xs text-muted-foreground">
                        {!! __('docs/datatable.how_to_call.vibe_tag.desc') !!}
                    </p>

                    @php
                        $callVibeTagCode = <<<HTML
                        {{-- {$c('blade_call_1')} --}}
                        <vibe:datatable :component="\\App\\Livewire\\DemoBasicTable::class" />

                        {{-- {$c('blade_call_2')} --}}
                        <vibe:datatable component="demo-basic-table" />

                        {{-- Lazy Loading (Intersection Observer) --}}
                        <vibe:datatable :component="\\App\\Livewire\\DemoBasicTable::class" lazy />
                        HTML;
                    @endphp
                    <vibe:highlight language="blade" title="resources/views/example.blade.php" :lineNumbers="true" :code="$callVibeTagCode" />
                </div>

                {{-- 2. Menggunakan Tag Asli <livewire:...> --}}
                <div id="memanggil-livewire-tag" class="space-y-3">
                    <h3 class="text-base font-semibold text-foreground">{{ __('docs/datatable.how_to_call.livewire_tag.title') }}</h3>
                    <p class="text-xs text-muted-foreground">
                        {!! __('docs/datatable.how_to_call.livewire_tag.desc') !!}
                    </p>

                    @php
                        $callLivewireTagCode = <<<HTML
                        {{-- {$c('blade_call_3')} --}}
                        <livewire:demo-basic-table />
                        HTML;
                    @endphp
                    <vibe:highlight language="blade" title="resources/views/example.blade.php" :lineNumbers="true" :code="$callLivewireTagCode" />
                </div>

                {{-- 3. Menggunakan Direktif @livewire --}}
                <div id="memanggil-blade-directive" class="space-y-3">
                    <h3 class="text-base font-semibold text-foreground">{{ __('docs/datatable.how_to_call.blade_directive.title') }}</h3>
                    <p class="text-xs text-muted-foreground">
                        {!! __('docs/datatable.how_to_call.blade_directive.desc') !!}
                    </p>

                    @php
                        $callDirectiveCode = <<<HTML
                        {{-- {$c('blade_call_4')} --}}
                        @livewire(\\App\\Livewire\\DemoBasicTable::class)

                        {{-- Or using alias string --}}
                        @livewire('demo-basic-table')
                        HTML;
                    @endphp
                    <vibe:highlight language="blade" title="resources/views/example.blade.php" :lineNumbers="true" :code="$callDirectiveCode" />
                </div>

                {{-- 4. Forwarding Parameter --}}
                <div id="memanggil-prop-forwarding" class="space-y-3">
                    <h3 class="text-base font-semibold text-foreground">{{ __('docs/datatable.how_to_call.prop_forwarding.title') }}</h3>
                    <p class="text-xs text-muted-foreground">
                        {!! __('docs/datatable.how_to_call.prop_forwarding.desc') !!}
                    </p>

                    @php
                        $callPropForwardCode = <<<HTML
                        {{-- {$c('prop_forwarding_1')} --}}
                        <vibe:datatable
                            :component="\\App\\Livewire\\DemoBasicTable::class"
                            :user-id="123"
                            status="active"
                        />

                        {{-- {$c('prop_forwarding_2')} --}}
                        <vibe:datatable
                            :component="\\App\\Livewire\\DemoBasicTable::class"
                            class="p-4 border rounded-2xl bg-card"
                        />
                        HTML;
                    @endphp
                    <vibe:highlight language="blade" title="resources/views/example.blade.php" :lineNumbers="true" :code="$callPropForwardCode" />
                </div>
            </section>

            {{-- Basic Usage --}}
            <section id="penggunaan-dasar" class="space-y-6">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/datatable.basic_usage.title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/datatable.basic_usage.desc') !!}
                    </p>
                </div>

                {{-- Komponen Preview --}}
                <div id="basic-preview" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.preview_component') }}</h3>

                    @php
                        $basicComponent = \App\Livewire\DemoBasicTable::class;
                        $basicBladeCode = <<<HTML
                        {{-- {$c('blade_call_1')} --}}
                        <vibe:datatable :component="\\App\\Livewire\\DemoBasicTable::class" />

                        {{-- {$c('blade_call_3')} --}}
                        <livewire:demo-basic-table />
                        HTML;
                    @endphp
                    <vibe:preview :title="__('docs/datatable.basic_usage.preview_title')" :center="false" :code="$basicBladeCode">
                        <div class="w-full">
                            <vibe:datatable :component="$basicComponent" lazy />
                        </div>
                    </vibe:preview>
                </div>

                {{-- Komponen Livewire --}}
                <div id="basic-livewire" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.livewire_component') }}</h3>
                    <p class="text-xs text-muted-foreground">
                        {!! __('docs/datatable.basic_usage.livewire_desc') !!}
                    </p>

                    @php
                        $basicPhpCode = <<<'PHP'
                        namespace App\Livewire;

                        use App\Models\User;
                        use Illuminate\Database\Eloquent\Builder;
                        use Rappasoft\LaravelLivewireTables\Views\Column;
                        use Teknovate\VibeUi\DataTable\VibeDataTableComponent;

                        class DemoBasicTable extends VibeDataTableComponent
                        {
                            public string $tableName = 'basic_table';

                            public function configure(): void
                            {
                                parent::configure();

                                $this->setPrimaryKey('id');
                            }

                            public function builder(): Builder
                            {
                                return User::query();
                            }

                            public function columns(): array
                            {
                                return [
                                    Column::make('ID', 'id')
                                        ->sortable(),

                                    Column::make('Name', 'name')
                                        ->sortable()
                                        ->searchable(),

                                    Column::make('Email', 'email')
                                        ->sortable()
                                        ->searchable(),

                                    Column::make('Created At', 'created_at')
                                        ->sortable(),
                                ];
                            }
                        }
                        PHP;
                    @endphp
                    <vibe:highlight language="php" title="app/Livewire/DemoBasicTable.php" :lineNumbers="true" :code="$basicPhpCode" />
                </div>
            </section>

            {{-- Bordered Table --}}
            <section id="bordered-table" class="space-y-6">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/datatable.bordered.title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/datatable.bordered.desc') !!}
                    </p>
                </div>

                {{-- Komponen Preview --}}
                <div id="bordered-preview" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.preview_component') }}</h3>

                    @php
                        $borderedComponent = \App\Livewire\DemoBorderedTable::class;
                        $borderedBladeCode = <<<HTML
                        {{-- {$c('bordered_1')} --}}
                        <vibe:datatable :component="\\App\\Livewire\\DemoBasicTable::class" class="border" />

                        {{-- {$c('bordered_2')} --}}
                        <vibe:datatable :component="\\App\\Livewire\\DemoBasicTable::class" bordered />

                        {{-- {$c('bordered_3')} --}}
                        <vibe:datatable :component="\\App\\Livewire\\DemoBorderedTable::class" />
                        HTML;
                    @endphp
                    <vibe:preview :title="__('docs/datatable.bordered.preview_title')" :center="false" :code="$borderedBladeCode">
                        <div class="w-full">
                            <vibe:datatable :component="$borderedComponent" lazy />
                        </div>
                    </vibe:preview>
                </div>

                {{-- Komponen Livewire --}}
                <div id="bordered-livewire" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.livewire_component') }}</h3>
                    <p class="text-xs text-muted-foreground">
                        {!! __('docs/datatable.bordered.livewire_desc') !!}
                    </p>

                    @php
                        $borderedPhpCode = <<<PHP
                        namespace App\Livewire;

                        use App\Models\User;
                        use Illuminate\Database\Eloquent\Builder;
                        use Rappasoft\LaravelLivewireTables\Views\Column;
                        use Teknovate\VibeUi\DataTable\VibeDataTableComponent;

                        class DemoBorderedTable extends VibeDataTableComponent
                        {
                            public string \$tableName = 'bordered_table';

                            public function configure(): void
                            {
                                parent::configure();

                                \$this->setPrimaryKey('id')
                                    ->setBorderedEnabled(); // {$c('comment_bordered_enabled')}
                            }

                            public function builder(): Builder
                            {
                                return User::query();
                            }

                            public function columns(): array
                            {
                                return [
                                    Column::make('ID', 'id')
                                        ->sortable(),

                                    Column::make('Name', 'name')
                                        ->sortable()
                                        ->searchable(),

                                    Column::make('Email', 'email')
                                        ->sortable()
                                        ->searchable(),

                                    Column::make('Created At', 'created_at')
                                        ->sortable(),
                                ];
                            }
                        }
                        PHP;
                    @endphp
                    <vibe:highlight language="php" title="app/Livewire/DemoBorderedTable.php" :lineNumbers="true" :code="$borderedPhpCode" />
                </div>
            </section>

            {{-- Zebra / Striped Table --}}
            <section id="striped-table" class="space-y-6">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/datatable.striped.title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/datatable.striped.desc') !!}
                    </p>
                </div>

                {{-- Komponen Preview --}}
                <div id="striped-preview" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.preview_component') }}</h3>

                    @php
                        $stripedComponent = \App\Livewire\DemoStripedTable::class;
                        $stripedBladeCode = <<<HTML
                        {{-- {$c('striped_1')} --}}
                        <vibe:datatable :component="\\App\\Livewire\\DemoBasicTable::class" variant="zebra" />
                        <vibe:datatable :component="\\App\\Livewire\\DemoBasicTable::class" variant="striped" />

                        {{-- {$c('striped_2')} --}}
                        <vibe:datatable :component="\\App\\Livewire\\DemoBasicTable::class" striped />
                        <vibe:datatable :component="\\App\\Livewire\\DemoBasicTable::class" zebra />
                        <vibe:datatable :component="\\App\\Livewire\\DemoBasicTable::class" class="striped" />

                        {{-- {$c('striped_3')} --}}
                        <vibe:datatable :component="\\App\\Livewire\\DemoBasicTable::class" bordered striped />

                        {{-- {$c('striped_4')} --}}
                        <vibe:datatable :component="\\App\\Livewire\\DemoStripedTable::class" />
                        HTML;
                    @endphp
                    <vibe:preview :title="__('docs/datatable.striped.preview_title')" :center="false" :code="$stripedBladeCode">
                        <div class="w-full">
                            <vibe:datatable :component="$stripedComponent" lazy />
                        </div>
                    </vibe:preview>
                </div>

                {{-- Komponen Livewire --}}
                <div id="striped-livewire" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.livewire_component') }}</h3>
                    <p class="text-xs text-muted-foreground">
                        {!! __('docs/datatable.striped.livewire_desc') !!}
                    </p>

                    @php
                        $stripedPhpCode = <<<PHP
                        namespace App\Livewire;

                        use App\Models\User;
                        use Illuminate\Database\Eloquent\Builder;
                        use Rappasoft\LaravelLivewireTables\Views\Column;
                        use Teknovate\VibeUi\DataTable\VibeDataTableComponent;

                        class DemoStripedTable extends VibeDataTableComponent
                        {
                            public string \$tableName = 'striped_table';

                            public function configure(): void
                            {
                                parent::configure();

                                \$this->setPrimaryKey('id')
                                    ->setVariant('zebra'); // {$c('comment_striped_enabled')}
                            }

                            public function builder(): Builder
                            {
                                return User::query();
                            }

                            public function columns(): array
                            {
                                return [
                                    Column::make('ID', 'id')
                                        ->sortable(),

                                    Column::make('Name', 'name')
                                        ->sortable()
                                        ->searchable(),

                                    Column::make('Email', 'email')
                                        ->sortable()
                                        ->searchable(),

                                    Column::make('Created At', 'created_at')
                                        ->sortable(),
                                ];
                            }
                        }
                        PHP;
                    @endphp
                    <vibe:highlight language="php" title="app/Livewire/DemoStripedTable.php" :lineNumbers="true" :code="$stripedPhpCode" />
                </div>
            </section>

            {{-- Kustomisasi Kolom & Tombol Aksi --}}
            <section id="kustomisasi-kolom" class="space-y-6">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/datatable.columns.title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/datatable.columns.desc') !!}
                    </p>
                </div>

                {{-- Komponen Preview --}}
                <div id="columns-preview" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.preview_component') }}</h3>

                    @php
                        $columnsComponent = \App\Livewire\DemoActionsTable::class;
                        $columnsBladeCode = <<<HTML
                        {{-- {$c('blade_call_1')} --}}
                        <vibe:datatable :component="\\App\\Livewire\\DemoActionsTable::class" />
                        HTML;
                    @endphp
                    <vibe:preview :title="__('docs/datatable.columns.preview_title')" :center="false" :code="$columnsBladeCode">
                        <div class="w-full">
                            <vibe:datatable :component="$columnsComponent" lazy />
                        </div>
                    </vibe:preview>
                </div>

                {{-- Komponen Livewire --}}
                <div id="columns-livewire" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.livewire_component') }}</h3>
                    <p class="text-xs text-muted-foreground">
                        {!! __('docs/datatable.columns.livewire_desc') !!}
                    </p>

                    @php
                        $columnsPhpCode = <<<'PHP'
                        namespace App\Livewire;

                        use App\Models\User;
                        use Illuminate\Database\Eloquent\Builder;
                        use Illuminate\Support\Facades\Blade;
                        use Rappasoft\LaravelLivewireTables\Views\Column;
                        use Teknovate\VibeUi\DataTable\VibeDataTableComponent;

                        class DemoActionsTable extends VibeDataTableComponent
                        {
                            public string $tableName = 'actions_table';

                            public function configure(): void
                            {
                                parent::configure();

                                $this->setPrimaryKey('id');
                            }

                            public function builder(): Builder
                            {
                                return User::query();
                            }

                            public function columns(): array
                            {
                                return [
                                    Column::make('ID', 'id')
                                        ->sortable(),

                                    Column::make('Name', 'name')
                                        ->sortable()
                                        ->searchable(),

                                    Column::make('Email', 'email')
                                        ->sortable()
                                        ->searchable(),

                                    Column::make('Status')
                                        ->label(fn ($row) => $row->id % 2 === 0
                                            ? Blade::render('<vibe:badge variant="success" class="rounded-full">Active</vibe:badge>')
                                            : Blade::render('<vibe:badge variant="secondary" class="rounded-full">Inactive</vibe:badge>')
                                        )
                                        ->html(),

                                    Column::make('Actions')
                                        ->label(fn ($row) => Blade::render('
                                            <vibe:button.group variant="ghost">
                                                <vibe:button.edit size="icon-xs" variant="ghost" class="text-muted-foreground hover:text-foreground" wire:click="edit({{ $row->id }})" />
                                                <vibe:button.delete size="icon-xs" variant="ghost" wire:click="delete({{ $row->id }})" />
                                            </vibe:button.group>
                                        ', ['row' => $row]))
                                        ->html(),
                                ];
                            }

                            public function edit(string $id): void
                            {
                                $this->dispatch('alert', [
                                    'type' => 'info',
                                    'title' => 'Edit User',
                                    'message' => "Edit data user ID #{$id}.",
                                ]);
                            }
                        }
                        PHP;
                    @endphp
                    <vibe:highlight language="php" title="app/Livewire/DemoActionsTable.php" :lineNumbers="true" :code="$columnsPhpCode" />
                </div>
            </section>

            {{-- Kolom Editable Inline (EditableColumn) --}}
            <section id="kolom-editable" class="space-y-6">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/datatable.editable_columns.title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/datatable.editable_columns.desc', ['editable_url' => route('docs.editable.index') . '#datatable-demo']) !!}
                    </p>
                </div>

                {{-- Komponen Preview --}}
                <div id="editable-preview" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.preview_component') }}</h3>

                    @php
                        $editableComponent = \App\Livewire\DemoEditableTable::class;
                        $editableBladeCode = <<<HTML
                        {{-- {$c('blade_call_1')} --}}
                        <vibe:datatable :component="\\App\\Livewire\\DemoEditableTable::class" />
                        HTML;
                    @endphp
                    <vibe:preview :title="__('docs/datatable.editable_columns.preview_title')" :center="false" :code="$editableBladeCode">
                        <div class="w-full">
                            <vibe:datatable :component="$editableComponent" />
                        </div>
                    </vibe:preview>
                </div>

                {{-- Komponen Livewire --}}
                <div id="editable-livewire" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.livewire_component') }}</h3>
                    <p class="text-xs text-muted-foreground">
                        {!! __('docs/datatable.editable_columns.livewire_desc') !!}
                    </p>

                    @php
                        $editablePhpCode = <<<'PHP'
                        namespace App\Livewire;

                        use App\Models\User;
                        use Illuminate\Database\Eloquent\Builder;
                        use Illuminate\Support\Facades\Validator;
                        use Illuminate\Validation\ValidationException;
                        use Rappasoft\LaravelLivewireTables\Views\Column;
                        use Teknovate\VibeUi\DataTable\EditableColumn;
                        use Teknovate\VibeUi\DataTable\VibeDataTableComponent;

                        class DemoEditableTable extends VibeDataTableComponent
                        {
                            public string $tableName = 'editable_table';

                            public array $overrides = [];

                            public function configure(): void
                            {
                                parent::configure();

                                $this->setPrimaryKey('id')
                                    ->setPerPageAccepted([5, 10, 25])
                                    ->setDefaultPerPage(5);
                            }

                            public function builder(): Builder
                            {
                                return User::query()->select(['id', 'name', 'email', 'created_at']);
                            }

                            public function columns(): array
                            {
                                return [
                                    Column::make('ID', 'id')->sortable(),

                                    EditableColumn::make('Name', 'name')
                                        ->sortable()
                                        ->searchable()
                                        ->wireSave('updateCell')
                                        ->valueUsing(fn ($value, $row) => (string) ($this->overrides[(string) $row->id]['name'] ?? $value))
                                        ->block(),

                                    EditableColumn::make('Email', 'email')
                                        ->sortable()
                                        ->searchable()
                                        ->type('email')
                                        ->wireSave('updateCell')
                                        ->valueUsing(fn ($value, $row) => (string) ($this->overrides[(string) $row->id]['email'] ?? $value))
                                        ->block(),

                                    EditableColumn::make('Role')
                                        ->select(['admin' => 'Admin', 'editor' => 'Editor', 'viewer' => 'Viewer'])
                                        ->wireSave('updateCell')
                                        ->valueUsing(fn ($value, $row) => (string) ($this->overrides[(string) $row->id]['role'] ?? match ($row->id % 3) {
                                            1 => 'admin',
                                            2 => 'editor',
                                            default => 'viewer',
                                        })),
                                ];
                            }

                            public function updateCell(int $id, string $field, mixed $value): void
                            {
                                $rules = match ($field) {
                                    'name' => ['name' => ['required', 'string', 'min:3', 'max:80']],
                                    'email' => ['email' => ['required', 'email', 'max:120']],
                                    'role' => ['role' => ['required', 'in:admin,editor,viewer']],
                                    default => throw ValidationException::withMessages([$field => ['Invalid editable field.']]),
                                };

                                Validator::make([$field => $value], $rules)->validate();

                                // Persist in production:
                                // $user = User::findOrFail($id);
                                // $this->authorize('update', $user);
                                // $user->forceFill([$field => $value])->save();
                                $this->overrides[(string) $id][$field] = $value;

                                $this->dispatch('toast', [
                                    'type' => 'success',
                                    'message' => __('docs/editable.datatable_saved', [
                                        'id' => $id,
                                        'field' => $field,
                                        'value' => (string) $value,
                                    ]),
                                ]);
                            }
                        }
                        PHP;
                    @endphp
                    <vibe:highlight language="php" title="app/Livewire/DemoEditableTable.php" :lineNumbers="true" :code="$editablePhpCode" />
                </div>
            </section>

            {{-- Context Menu Baris (Klik Kanan) --}}
            <section id="context-menu" class="space-y-6">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/datatable.context_menu.title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/datatable.context_menu.desc', ['context_url' => route('docs.context.index')]) !!}
                    </p>
                </div>

                {{-- Komponen Preview --}}
                <div id="context-menu-preview" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.preview_component') }}</h3>

                    @php
                        $contextComponent = \App\Livewire\DemoContextMenuTable::class;
                        $contextBladeCode = <<<HTML
                        <vibe:datatable :component="\\App\\Livewire\\DemoContextMenuTable::class" />
                        HTML;
                        $contextPhpCode = trim((string) preg_replace('/^<\?php\s*/', '', (string) file_get_contents(app_path('Livewire/DemoContextMenuTable.php'))));
                    @endphp
                    <vibe:preview :title="__('docs/datatable.context_menu.preview_title')" :center="false" :code="$contextBladeCode">
                        <div class="w-full">
                            <vibe:datatable :component="$contextComponent" lazy />
                        </div>
                    </vibe:preview>
                </div>

                {{-- Komponen Livewire --}}
                <div id="context-menu-livewire" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.livewire_component') }}</h3>
                    <p class="text-xs text-muted-foreground">
                        {!! __('docs/datatable.context_menu.livewire_desc') !!}
                    </p>

                    <vibe:highlight language="php" title="app/Livewire/DemoContextMenuTable.php" :lineNumbers="true" :code="$contextPhpCode" />
                </div>
            </section>

            {{-- Aksi Massal (Bulk Actions) --}}
            <section id="aksi-massal" class="space-y-6">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/datatable.bulk_actions.title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/datatable.bulk_actions.desc') !!}
                    </p>
                </div>

                {{-- Komponen Preview --}}
                <div id="bulk-preview" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.preview_component') }}</h3>

                    @php
                        $bulkComponent = \App\Livewire\DemoBulkTable::class;
                        $bulkBladeCode = <<<HTML
                        {{-- {$c('blade_call_1')} --}}
                        <vibe:datatable :component="\\App\\Livewire\\DemoBulkTable::class" />
                        HTML;
                    @endphp
                    <vibe:preview :title="__('docs/datatable.bulk_actions.preview_title')" :center="false" :code="$bulkBladeCode">
                        <div class="w-full">
                            <vibe:datatable :component="$bulkComponent" lazy />
                        </div>
                    </vibe:preview>
                </div>

                {{-- Komponen Livewire --}}
                <div id="bulk-livewire" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.livewire_component') }}</h3>
                    <p class="text-xs text-muted-foreground">
                        {!! __('docs/datatable.bulk_actions.livewire_desc') !!}
                    </p>

                    @php
                        $bulkPhpCode = <<<PHP
                        namespace App\Livewire;

                        use App\Models\User;
                        use Illuminate\Database\Eloquent\Builder;
                        use Rappasoft\LaravelLivewireTables\Views\Column;
                        use Teknovate\VibeUi\DataTable\VibeDataTableComponent;

                        class DemoBulkTable extends VibeDataTableComponent
                        {
                            public string \$tableName = 'bulk_table';

                            public function configure(): void
                            {
                                parent::configure();

                                \$this->setPrimaryKey('id')
                                    ->setBulkActions([
                                        'exportSelected' => 'Ekspor Data (CSV)',
                                        'deleteSelected' => 'Hapus Terpilih',
                                    ]);
                            }

                            public function exportSelected(): void
                            {
                                \$selectedIds = \$this->getSelected();
                                // {$c('comment_export_csv')}
                                \$this->clearSelected(); // {$c('comment_clear_selected')}
                            }

                            public function deleteSelected(): void
                            {
                                \$selectedIds = \$this->getSelected();
                                // {$c('comment_delete_selected')}
                                \$this->clearSelected();
                            }

                            public function builder(): Builder
                            {
                                return User::query();
                            }

                            public function columns(): array
                            {
                                return [
                                    Column::make('ID', 'id')->sortable(),
                                    Column::make('Name', 'name')->sortable()->searchable(),
                                    Column::make('Email', 'email')->sortable()->searchable(),
                                    Column::make('Created At', 'created_at')->sortable(),
                                ];
                            }
                        }
                        PHP;
                    @endphp
                    <vibe:highlight language="php" title="app/Livewire/DemoBulkTable.php" :lineNumbers="true" :code="$bulkPhpCode" />
                </div>

                {{-- Kustomisasi Tampilan Aksi Massal (bulkActionsView) --}}
                <div id="bulk-custom-view" class="space-y-3">
                    <h3 class="text-base font-semibold text-foreground">{{ __('docs/datatable.bulk_actions.custom_title') }}</h3>
                    <p class="text-xs text-muted-foreground">
                        {!! __('docs/datatable.bulk_actions.custom_desc') !!}
                    </p>

                    @php
                        $customBulkPhpCode = <<<PHP
                        namespace App\Livewire;

                        use App\Models\User;
                        use Illuminate\Database\Eloquent\Builder;
                        use Rappasoft\LaravelLivewireTables\Views\Column;
                        use Teknovate\VibeUi\DataTable\VibeDataTableComponent;

                        class CustomBulkTable extends VibeDataTableComponent
                        {
                            public string \$tableName = 'custom_bulk_table';

                            public function configure(): void
                            {
                                parent::configure();

                                \$this->setPrimaryKey('id')
                                    ->setBulkActions([
                                        'exportSelected' => 'Ekspor Data (CSV)',
                                        'deleteSelected' => 'Hapus Terpilih',
                                    ]);
                            }

                            /**
                             * {$c('comment_custom_bulk_actions_view')}
                             */
                            public function bulkActionsView(): ?string
                            {
                                return <<<'HTML'
                                <div x-cloak x-show="selectedItems.length > 0" class="flex flex-wrap items-center justify-center gap-1.5 sm:gap-2">
                                    <vibe:button
                                        type="button"
                                        variant="secondary"
                                        size="sm"
                                        wire:click="exportSelected"
                                        wire:loading.attr="disabled"
                                        class="flex-1 sm:flex-none justify-center gap-1.5 font-medium px-3 shadow-2xs"
                                        title="Ekspor Data (CSV)"
                                        aria-label="Ekspor Data (CSV)"
                                    >
                                        <svg class="size-3.5 text-success shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M4 7c0-1.886 0-2.828.586-3.414C5.172 3 6.114 3 8 3h6.172a3 3 0 0 1 2.121.879l2.828 2.828A3 3 0 0 1 20 8.828V17c0 1.886 0 2.828-.586 3.414C18.828 21 17.886 21 16 21H8c-1.886 0-2.828 0-3.414-.586C4 19.828 4 18.886 4 17V7z" />
                                            <path d="M8 12h8M8 16h5" />
                                        </svg>
                                        <span class="text-xs">Ekspor Data (CSV)<span x-show="selectedItems.length > 0" x-text="' (' + selectedItems.length + ')'"></span></span>
                                    </vibe:button>

                                    <vibe:button.delete
                                        variant="secondary"
                                        size="sm"
                                        wire:click="deleteSelected"
                                        wire:loading.attr="disabled"
                                        class="flex-1 sm:flex-none justify-center gap-1.5 font-medium px-3 text-destructive hover:bg-destructive/10 hover:text-destructive shadow-2xs"
                                        title="Hapus Terpilih"
                                        aria-label="Hapus Terpilih"
                                    >
                                        <span class="text-xs">Hapus Terpilih<span x-show="selectedItems.length > 0" x-text="' (' + selectedItems.length + ')'"></span></span>
                                    </vibe:button.delete>
                                </div>
                                HTML;
                            }

                            public function exportSelected(): void
                            {
                                \$selectedIds = \$this->getSelected();
                                // {$c('comment_export_csv')}
                                \$this->clearSelected();
                            }

                            public function deleteSelected(): void
                            {
                                \$selectedIds = \$this->getSelected();
                                // {$c('comment_delete_selected')}
                                \$this->clearSelected();
                            }

                            public function builder(): Builder
                            {
                                return User::query();
                            }

                            public function columns(): array
                            {
                                return [
                                    Column::make('ID', 'id')->sortable(),
                                    Column::make('Name', 'name')->sortable()->searchable(),
                                    Column::make('Email', 'email')->sortable()->searchable(),
                                ];
                            }
                        }
                        PHP;
                    @endphp
                    <vibe:highlight language="php" title="app/Livewire/CustomBulkTable.php" :lineNumbers="true" :code="$customBulkPhpCode" />
                </div>
            </section>

            {{-- Pencarian di Setiap Kolom --}}
            <section id="pencarian-setiap-kolom" class="space-y-6">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/datatable.column_search.title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/datatable.column_search.desc') !!}
                    </p>
                </div>

                {{-- Komponen Preview --}}
                <div id="column-search-preview" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.preview_component') }}</h3>

                    @php
                        $colSearchComponent = \App\Livewire\DemoColumnSearchTable::class;
                        $colSearchBladeCode = <<<HTML
                        {{-- {$c('blade_call_1')} --}}
                        <vibe:datatable :component="\\App\\Livewire\\DemoColumnSearchTable::class" />
                        HTML;
                    @endphp
                    <vibe:preview :title="__('docs/datatable.column_search.preview_title')" :center="false" :code="$colSearchBladeCode">
                        <div class="w-full">
                            <vibe:datatable :component="$colSearchComponent" lazy />
                        </div>
                    </vibe:preview>
                </div>

                {{-- Komponen Livewire --}}
                <div id="column-search-livewire" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.livewire_component') }}</h3>
                    <p class="text-xs text-muted-foreground">
                        {!! __('docs/datatable.column_search.livewire_desc') !!}
                    </p>

                    @php
                        $colSearchPhpCode = <<<PHP
                        namespace App\Livewire;

                        use App\Models\User;
                        use Illuminate\Database\Eloquent\Builder;
                        use Illuminate\Support\Facades\Blade;
                        use Rappasoft\LaravelLivewireTables\Views\Column;
                        use Teknovate\VibeUi\DataTable\VibeDataTableComponent;

                        class DemoColumnSearchTable extends VibeDataTableComponent
                        {
                            public string \$searchId = '';
                            public string \$searchName = '';
                            public string \$searchEmail = '';

                            public string \$tableName = 'col_search_table';

                            public function configure(): void
                            {
                                parent::configure();

                                \$this->setPrimaryKey('id')
                                    ->setSecondaryHeaderStatus(true); // {$c('comment_secondary_header')}
                            }

                            public function builder(): Builder
                            {
                                return User::query()
                                    ->when(\$this->searchId, fn (Builder \$q, \$val) => \$q->whereRaw('CAST(id AS TEXT) LIKE ?', ['%' . trim(\$val) . '%']))
                                    ->when(\$this->searchName, fn (Builder \$q, \$val) => \$q->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower(trim(\$val)) . '%']))
                                    ->when(\$this->searchEmail, fn (Builder \$q, \$val) => \$q->whereRaw('LOWER(email) LIKE ?', ['%' . strtolower(trim(\$val)) . '%']));
                            }

                            public function columns(): array
                            {
                                return [
                                    Column::make('ID', 'id')
                                        ->sortable()
                                        ->secondaryHeader(fn () => Blade::render('<vibe:input size="sm" wire:model.live.debounce.300ms="searchId" placeholder="{$c('placeholder_id')}" class="w-20" />'))
                                        ->html(),

                                    Column::make('Name', 'name')
                                        ->sortable()
                                        ->secondaryHeader(fn () => Blade::render('<vibe:input size="sm" wire:model.live.debounce.300ms="searchName" placeholder="{$c('placeholder_name')}" />'))
                                        ->html(),

                                    Column::make('Email', 'email')
                                        ->sortable()
                                        ->secondaryHeader(fn () => Blade::render('<vibe:input size="sm" wire:model.live.debounce.300ms="searchEmail" placeholder="{$c('placeholder_email')}" />'))
                                        ->html(),

                                    Column::make('Created At', 'created_at')
                                        ->sortable()
                                        ->secondaryHeader(fn () => Blade::render('<span class="text-xs text-muted-foreground">-</span>'))
                                        ->html(),
                                ];
                            }
                        }
                        PHP;
                    @endphp
                    <vibe:highlight language="php" title="app/Livewire/DemoColumnSearchTable.php" :lineNumbers="true" :code="$colSearchPhpCode" />
                </div>
            </section>

            {{-- Pencarian di Setiap Kolom (Footer) --}}
            <section id="pencarian-kolom-footer" class="space-y-6">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/datatable.footer_column_search.title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/datatable.footer_column_search.desc') !!}
                    </p>
                </div>

                {{-- Komponen Preview --}}
                <div id="footer-search-preview" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.preview_component') }}</h3>

                    @php
                        $footerSearchComponent = \App\Livewire\DemoFooterColumnSearchTable::class;
                        $footerSearchBladeCode = <<<HTML
                        {{-- {$c('blade_call_1')} --}}
                        <vibe:datatable :component="\\App\\Livewire\\DemoFooterColumnSearchTable::class" />
                        HTML;
                    @endphp
                    <vibe:preview :title="__('docs/datatable.footer_column_search.preview_title')" :center="false" :code="$footerSearchBladeCode">
                        <div class="w-full">
                            <vibe:datatable :component="$footerSearchComponent" lazy />
                        </div>
                    </vibe:preview>
                </div>

                {{-- Komponen Livewire --}}
                <div id="footer-search-livewire" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.livewire_component') }}</h3>
                    <p class="text-xs text-muted-foreground">
                        {!! __('docs/datatable.footer_column_search.livewire_desc') !!}
                    </p>

                    @php
                        $footerSearchPhpCode = <<<PHP
                        namespace App\Livewire;

                        use App\Models\User;
                        use Illuminate\Database\Eloquent\Builder;
                        use Illuminate\Support\Facades\Blade;
                        use Rappasoft\LaravelLivewireTables\Views\Column;
                        use Teknovate\VibeUi\DataTable\VibeDataTableComponent;

                        class DemoFooterColumnSearchTable extends VibeDataTableComponent
                        {
                            public string \$searchId = '';
                            public string \$searchName = '';
                            public string \$searchEmail = '';

                            public string \$tableName = 'footer_col_search_table';

                            public function configure(): void
                            {
                                parent::configure();

                                \$this->setPrimaryKey('id')
                                    ->setFooterStatus(true); // {$c('comment_footer_status')}
                            }

                            public function builder(): Builder
                            {
                                return User::query()
                                    ->when(\$this->searchId, fn (Builder \$q, \$val) => \$q->whereRaw('CAST(id AS TEXT) LIKE ?', ['%' . trim(\$val) . '%']))
                                    ->when(\$this->searchName, fn (Builder \$q, \$val) => \$q->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower(trim(\$val)) . '%']))
                                    ->when(\$this->searchEmail, fn (Builder \$q, \$val) => \$q->whereRaw('LOWER(email) LIKE ?', ['%' . strtolower(trim(\$val)) . '%']));
                            }

                            public function columns(): array
                            {
                                return [
                                    Column::make('ID', 'id')
                                        ->sortable()
                                        ->footer(fn () => Blade::render('<vibe:input size="sm" wire:model.live.debounce.300ms="searchId" placeholder="{$c('placeholder_id')}" class="w-20" />'))
                                        ->html(),

                                    Column::make('Name', 'name')
                                        ->sortable()
                                        ->footer(fn () => Blade::render('<vibe:input size="sm" wire:model.live.debounce.300ms="searchName" placeholder="{$c('placeholder_name')}" />'))
                                        ->html(),

                                    Column::make('Email', 'email')
                                        ->sortable()
                                        ->footer(fn () => Blade::render('<vibe:input size="sm" wire:model.live.debounce.300ms="searchEmail" placeholder="{$c('placeholder_email')}" />'))
                                        ->html(),

                                    Column::make('Created At', 'created_at')
                                        ->sortable()
                                        ->footer(fn () => Blade::render('<span class="text-xs text-muted-foreground">-</span>'))
                                        ->html(),
                                ];
                            }
                        }
                        PHP;
                    @endphp
                    <vibe:highlight language="php" title="app/Livewire/DemoFooterColumnSearchTable.php" :lineNumbers="true" :code="$footerSearchPhpCode" />
                </div>
            </section>

            {{-- Filter Popover Kustom --}}
            <section id="filter-popover" class="space-y-6">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/datatable.filters.title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/datatable.filters.desc') !!}
                    </p>
                </div>

                {{-- Komponen Preview --}}
                <div id="filter-preview" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.preview_component') }}</h3>

                    @php
                        $filterComponent = \App\Livewire\DemoFilterTable::class;
                        $filterBladeCode = <<<HTML
                        {{-- {$c('blade_call_1')} --}}
                        <vibe:datatable :component="\\App\\Livewire\\DemoFilterTable::class" />
                        HTML;
                    @endphp
                    <vibe:preview :title="__('docs/datatable.filters.preview_title')" :center="false" :code="$filterBladeCode">
                        <div class="w-full">
                            <vibe:datatable :component="$filterComponent" lazy />
                        </div>
                    </vibe:preview>
                </div>

                {{-- Komponen Livewire --}}
                <div id="filter-livewire" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.livewire_component') }}</h3>
                    <p class="text-xs text-muted-foreground">
                        {!! __('docs/datatable.filters.livewire_desc') !!}
                    </p>

                    @php
                        $filterPhpCode = <<<PHP
                        namespace App\Livewire;

                        use App\Models\User;
                        use Illuminate\Database\Eloquent\Builder;
                        use Rappasoft\LaravelLivewireTables\Views\Column;
                        use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
                        use Teknovate\VibeUi\DataTable\VibeDataTableComponent;

                        class DemoFilterTable extends VibeDataTableComponent
                        {
                            public string \$tableName = 'filter_table';

                            public function configure(): void
                            {
                                parent::configure();

                                \$this->setPrimaryKey('id');
                            }

                            public function builder(): Builder
                            {
                                return User::query();
                            }

                            public function filters(): array
                            {
                                return [
                                    SelectFilter::make('Domain Email', 'domain_email')
                                        ->options([
                                            '' => '{$c('filter_all_domains')}',
                                            'example.com' => '@example.com',
                                            'example.org' => '@example.org',
                                            'example.net' => '@example.net',
                                        ])
                                        ->filter(function (Builder \$builder, string \$value) {
                                            if (\$value) {
                                                \$builder->where('email', 'like', '%' . \$value);
                                            }
                                        }),
                                ];
                            }

                            public function columns(): array
                            {
                                return [
                                    Column::make('ID', 'id')->sortable(),
                                    Column::make('Name', 'name')->sortable()->searchable(),
                                    Column::make('Email', 'email')->sortable()->searchable(),
                                    Column::make('Created At', 'created_at')->sortable(),
                                ];
                            }
                        }
                        PHP;
                    @endphp
                    <vibe:highlight language="php" title="app/Livewire/DemoFilterTable.php" :lineNumbers="true" :code="$filterPhpCode" />
                </div>
            </section>

            {{-- Footer Kolom & Kalkulasi Ringkasan --}}
            <section id="footer-kolom" class="space-y-6">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/datatable.footer_calc.title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/datatable.footer_calc.desc') !!}
                    </p>
                </div>

                {{-- Komponen Preview --}}
                <div id="footer-preview" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.preview_component') }}</h3>

                    @php
                        $footerComponent = \App\Livewire\DemoFooterTable::class;
                        $footerBladeCode = <<<HTML
                        {{-- {$c('blade_call_1')} --}}
                        <vibe:datatable :component="\\App\\Livewire\\DemoFooterTable::class" />
                        HTML;
                    @endphp
                    <vibe:preview :title="__('docs/datatable.footer_calc.preview_title')" :center="false" :code="$footerBladeCode">
                        <div class="w-full">
                            <vibe:datatable :component="$footerComponent" lazy />
                        </div>
                    </vibe:preview>
                </div>

                {{-- Komponen Livewire --}}
                <div id="footer-livewire" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.livewire_component') }}</h3>
                    <p class="text-xs text-muted-foreground">
                        {!! __('docs/datatable.footer_calc.livewire_desc') !!}
                    </p>

                    @php
                        $footerPhpCode = <<<PHP
                        namespace App\Livewire;

                        use App\Models\User;
                        use Illuminate\Database\Eloquent\Builder;
                        use Rappasoft\LaravelLivewireTables\Views\Column;
                        use Teknovate\VibeUi\DataTable\VibeDataTableComponent;

                        class DemoFooterTable extends VibeDataTableComponent
                        {
                            public string \$tableName = 'footer_table';

                            public function configure(): void
                            {
                                parent::configure();

                                \$this->setPrimaryKey('id')
                                    ->setFooterStatus(true); // {$c('comment_footer_status')}
                            }

                            public function builder(): Builder
                            {
                                return User::query();
                            }

                            public function columns(): array
                            {
                                return [
                                    Column::make('ID', 'id')
                                        ->sortable()
                                        ->footer(fn (\$rows) => 'Total: ' . \$rows->count()),

                                    Column::make('Name', 'name')
                                        ->sortable()
                                        ->searchable(),

                                    Column::make('Email', 'email')
                                        ->sortable()
                                        ->searchable(),

                                    Column::make('Created At', 'created_at')
                                        ->sortable()
                                        ->footer(fn () => '-'),
                                ];
                            }
                        }
                        PHP;
                    @endphp
                    <vibe:highlight language="php" title="app/Livewire/DemoFooterTable.php" :lineNumbers="true" :code="$footerPhpCode" />
                </div>
            </section>

            {{-- Header Sebagai Footer --}}
            <section id="header-sebagai-footer" class="space-y-6">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/datatable.header_as_footer.title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/datatable.header_as_footer.desc') !!}
                    </p>
                </div>

                {{-- Komponen Preview --}}
                <div id="header-as-footer-preview" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.preview_component') }}</h3>

                    @php
                        $headerFooterComponent = \App\Livewire\DemoHeaderFooterTable::class;
                        $headerFooterBladeCode = <<<HTML
                        {{-- {$c('blade_call_1')} --}}
                        <vibe:datatable :component="\\App\\Livewire\\DemoHeaderFooterTable::class" />
                        HTML;
                    @endphp
                    <vibe:preview :title="__('docs/datatable.header_as_footer.preview_title')" :center="false" :code="$headerFooterBladeCode">
                        <div class="w-full">
                            <vibe:datatable :component="$headerFooterComponent" lazy />
                        </div>
                    </vibe:preview>
                </div>

                {{-- Komponen Livewire --}}
                <div id="header-as-footer-livewire" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.livewire_component') }}</h3>
                    <p class="text-xs text-muted-foreground">
                        {!! __('docs/datatable.header_as_footer.livewire_desc') !!}
                    </p>

                    @php
                        $headerFooterPhpCode = <<<PHP
                        namespace App\Livewire;

                        use App\Models\User;
                        use Illuminate\Database\Eloquent\Builder;
                        use Rappasoft\LaravelLivewireTables\Views\Column;
                        use Teknovate\VibeUi\DataTable\VibeDataTableComponent;

                        class DemoHeaderFooterTable extends VibeDataTableComponent
                        {
                            public string \$tableName = 'header_footer_table';

                            public function configure(): void
                            {
                                parent::configure();

                                \$this->setPrimaryKey('id')
                                    ->setFooterStatus(true)
                                    ->setUseHeaderAsFooterStatus(true); // {$c('comment_header_as_footer')}
                            }

                            public function builder(): Builder
                            {
                                return User::query()->select(['id', 'name', 'email', 'created_at']);
                            }

                            public function columns(): array
                            {
                                return [
                                    Column::make('ID', 'id')
                                        ->sortable()
                                        ->footer(fn (\$rows) => 'Total: ' . \$rows->count() . ' User'),

                                    Column::make('Name', 'name')
                                        ->sortable()
                                        ->searchable()
                                        ->footer(fn () => 'Summary'),

                                    Column::make('Email', 'email')
                                        ->sortable()
                                        ->searchable(),

                                    Column::make('Created At', 'created_at')
                                        ->sortable(),
                                ];
                            }
                        }
                        PHP;
                    @endphp
                    <vibe:highlight language="php" title="app/Livewire/DemoHeaderFooterTable.php" :lineNumbers="true" :code="$headerFooterPhpCode" />
                </div>
            </section>

            {{-- Performa Dataset Besar --}}
            <section id="performa-dataset-besar" class="space-y-6">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/datatable.performance.title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/datatable.performance.desc') !!}
                    </p>
                </div>

                {{-- Komponen Preview --}}
                <div id="performance-preview" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.preview_component') }}</h3>

                    @php
                        $perfComponent = \App\Livewire\DemoPerformanceTable::class;
                        $perfBladeCode = <<<HTML
                        {{-- {$c('blade_call_1')} --}}
                        <vibe:datatable :component="\\App\\Livewire\\DemoPerformanceTable::class" />
                        HTML;
                    @endphp
                    <vibe:preview :title="__('docs/datatable.performance.preview_title')" :center="false" :code="$perfBladeCode">
                        <div class="w-full">
                            <vibe:datatable :component="$perfComponent" lazy />
                        </div>
                    </vibe:preview>
                </div>

                {{-- Komponen Livewire --}}
                <div id="performance-livewire" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.livewire_component') }}</h3>
                    <p class="text-xs text-muted-foreground">
                        {!! __('docs/datatable.performance.livewire_desc') !!}
                    </p>

                    @php
                        $perfPhpCode = <<<PHP
                        namespace App\Livewire;

                        use App\Models\User;
                        use Illuminate\Database\Eloquent\Builder;
                        use Rappasoft\LaravelLivewireTables\Views\Column;
                        use Teknovate\VibeUi\DataTable\VibeDataTableComponent;

                        class DemoPerformanceTable extends VibeDataTableComponent
                        {
                            public string \$tableName = 'perf_table';

                            public function configure(): void
                            {
                                parent::configure();

                                \$this->setPrimaryKey('id')
                                    ->setDefaultSort('id', 'asc')
                                    ->setPerPageAccepted([25, 50, 100, 250]) // {$c('comment_large_dataset')}
                                    ->setDefaultPerPage(50)
                                    ->setSearchDebounce(300)
                                    ->setFooterStatus(true);
                            }

                            public function builder(): Builder
                            {
                                return User::query()->select(['id', 'name', 'email', 'created_at']);
                            }

                            public function columns(): array
                            {
                                return [
                                    Column::make('ID', 'id')
                                        ->sortable()
                                        ->footer(fn (\$rows) => 'Halaman: ' . \$rows->count()),

                                    Column::make('Name', 'name')
                                        ->sortable()
                                        ->searchable()
                                        ->footer(fn () => 'Total: ' . number_format(User::count()) . ' Data'),

                                    Column::make('Email', 'email')
                                        ->sortable()
                                        ->searchable(),

                                    Column::make('Created At', 'created_at')
                                        ->sortable()
                                        ->format(fn (\$val) => \$val ? \$val->format('d M Y H:i') : '-'),
                                ];
                            }
                        }
                        PHP;
                    @endphp
                    <vibe:highlight language="php" title="app/Livewire/DemoPerformanceTable.php" :lineNumbers="true" :code="$perfPhpCode" />
                </div>
            </section>

            {{-- Lazy Loading (Optimasi Performa) --}}
            <section id="lazy-loading" class="space-y-6">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/datatable.lazy_loading.title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/datatable.lazy_loading.desc') !!}
                    </p>
                </div>

                {{-- Komponen Preview --}}
                <div id="lazy-preview" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.preview_component') }}</h3>

                    @php
                        $lazyComponent = \App\Livewire\DemoLazyTable::class;
                        $lazyBladeCode = <<<HTML
                        {{-- {$c('blade_call_lazy')} --}}
                        <vibe:datatable :component="\\App\\Livewire\\DemoLazyTable::class" lazy />

                        {{-- {$c('blade_call_native_lazy')} --}}
                        <livewire:demo-lazy-table lazy />
                        HTML;
                    @endphp
                    <vibe:preview :title="__('docs/datatable.lazy_loading.preview_title')" :center="false" :code="$lazyBladeCode">
                        <div class="w-full">
                            <vibe:datatable :component="$lazyComponent" lazy />
                        </div>
                    </vibe:preview>
                </div>

                {{-- Penggunaan Atribut lazy --}}
                <div id="penggunaan-lazy" class="space-y-3">
                    <h3 class="text-base font-semibold text-foreground">{{ __('docs/datatable.lazy_loading.syntax_title') }}</h3>
                    @php
                        $lazyUsageCode = <<<HTML
                        {{-- {$c('blade_call_lazy')} --}}
                        <vibe:datatable :component="\\App\\Livewire\\UserTable::class" lazy />

                        {{-- {$c('blade_call_binding')} --}}
                        <vibe:datatable :component="\\App\\Livewire\\UserTable::class" :lazy="\$isLazy" />

                        {{-- {$c('blade_call_native_lazy')} --}}
                        <livewire:user-table lazy />
                        HTML;
                    @endphp
                    <vibe:highlight language="blade" title="resources/views/users.blade.php" :lineNumbers="true" :code="$lazyUsageCode" />
                </div>

                {{-- Keuntungan Utama --}}
                <div id="keuntungan-lazy" class="space-y-3">
                    <h3 class="text-base font-semibold text-foreground">{{ __('docs/datatable.lazy_loading.benefits_title') }}</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <vibe:card class="space-y-1.5">
                            <div class="flex items-center gap-2 text-primary font-semibold text-sm">
                                <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                                <span>{{ __('docs/datatable.lazy_loading.card_1_title') }}</span>
                            </div>
                            <p class="text-xs text-muted-foreground leading-relaxed">
                                {!! __('docs/datatable.lazy_loading.benefit_1') !!}
                            </p>
                        </vibe:card>
                        <vibe:card class="space-y-1.5">
                            <div class="flex items-center gap-2 text-primary font-semibold text-sm">
                                <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>{{ __('docs/datatable.lazy_loading.card_2_title') }}</span>
                            </div>
                            <p class="text-xs text-muted-foreground leading-relaxed">
                                {!! __('docs/datatable.lazy_loading.benefit_2') !!}
                            </p>
                        </vibe:card>
                        <vibe:card class="space-y-1.5">
                            <div class="flex items-center gap-2 text-primary font-semibold text-sm">
                                <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                </svg>
                                <span>{{ __('docs/datatable.lazy_loading.card_3_title') }}</span>
                            </div>
                            <p class="text-xs text-muted-foreground leading-relaxed">
                                {!! __('docs/datatable.lazy_loading.benefit_3') !!}
                            </p>
                        </vibe:card>
                    </div>
                </div>

                {{-- Placeholder Skeleton Loading --}}
                <div id="placeholder-loading" class="space-y-3">
                    <h3 class="text-base font-semibold text-foreground">{{ __('docs/datatable.lazy_loading.placeholder_title') }}</h3>
                    <p class="text-xs text-muted-foreground">
                        {!! __('docs/datatable.lazy_loading.placeholder_desc') !!}
                    </p>
                    @php
                        $placeholderPhpCode = <<<PHP
                        namespace App\Livewire;

                        use Teknovate\VibeUi\DataTable\VibeDataTableComponent;

                        class UserTable extends VibeDataTableComponent
                        {
                            // ... configure() & columns() ...

                            /**
                             * {$c('comment_placeholder')}
                             */
                            public function placeholder(): string
                            {
                                return <<<'HTML'
                                <div class="w-full p-8 flex items-center justify-center space-x-3 rounded-xl border border-border bg-card animate-pulse text-muted-foreground">
                                    <svg class="size-5 animate-spin text-primary" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span class="text-sm font-medium">{$c('loading_text')}</span>
                                </div>
                                HTML;
                            }
                        }
                        PHP;
                    @endphp
                    <vibe:highlight language="php" title="app/Livewire/UserTable.php" :lineNumbers="true" :code="$placeholderPhpCode" />
                </div>
            </section>

            {{-- Full-Spec Enterprise DataTable (All-in-One) --}}
            <section id="full-spec-datatable" class="space-y-6">
                <div class="space-y-3">
                    <div class="space-y-1">
                        <h2 class="text-xl font-bold text-foreground">{{ __('docs/datatable.full_spec.title') }}</h2>
                        <p class="text-sm text-muted-foreground">
                            {!! __('docs/datatable.full_spec.desc') !!}
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-1.5">
                        @foreach (__('docs/datatable.full_spec.features') as $featureLabel)
                            <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">{{ $featureLabel }}</vibe:badge>
                        @endforeach
                    </div>
                </div>

                {{-- Komponen Preview --}}
                <div id="full-spec-preview" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.common.preview_component') }}</h3>

                    @php
                        $fullSpecComponent = \App\Livewire\DemoFullSpecTable::class;
                        $fullSpecBladeCode = <<<HTML
                        <vibe:datatable :component="\\App\\Livewire\\DemoFullSpecTable::class" lazy />
                        HTML;
                        $fullSpecPhpCode = trim((string) preg_replace('/^<\?php\s*/', '', (string) file_get_contents(app_path('Livewire/DemoFullSpecTable.php'))));
                        $fullSpecModalCode = trim((string) file_get_contents(resource_path('views/docs/datatable/partials/full-spec-modals.blade.php')));
                    @endphp
                    <vibe:preview :title="__('docs/datatable.full_spec.preview_title')" :center="false" :code="$fullSpecBladeCode">
                        <div class="w-full">
                            <vibe:datatable :component="$fullSpecComponent" lazy />
                        </div>
                    </vibe:preview>
                </div>

                {{-- Komponen Livewire --}}
                <div id="full-spec-livewire" class="space-y-3">
                    <h3 vibe:toc:ignore class="toc-ignore text-base font-semibold text-foreground">{{ __('docs/datatable.full_spec.livewire_title') }}</h3>
                    <p class="text-xs text-muted-foreground">
                        {!! __('docs/datatable.full_spec.livewire_desc') !!}
                    </p>

                    <vibe:highlight language="php" title="app/Livewire/DemoFullSpecTable.php" :lineNumbers="true" :code="$fullSpecPhpCode" />

                    <vibe:highlight language="blade" title="resources/views/docs/datatable/partials/full-spec-modals.blade.php" :lineNumbers="true" :code="$fullSpecModalCode" />
                </div>
            </section>

            {{-- Referensi Lengkap API & Konfigurasi --}}
            <section id="referensi-api" class="space-y-8">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/datatable.api_reference.title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {{ __('docs/datatable.api_reference.desc') }}
                    </p>
                </div>

                {{-- Metode configure() --}}
                <div id="metode-configure" class="space-y-3">
                    <h3 class="text-base font-semibold text-foreground">{{ __('docs/datatable.api_reference.configure_table.title') }}</h3>
                    <vibe:table>
                        <vibe:table.header>
                            <vibe:table.column class="whitespace-nowrap">{{ __('docs/datatable.api_reference.configure_table.method_col') }}</vibe:table.column>
                            <vibe:table.column>{{ __('docs/datatable.api_reference.configure_table.desc_col') }}</vibe:table.column>
                        </vibe:table.header>
                        <vibe:table.rows>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">parent::configure()</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.configure_table.methods.parent_configure') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">$this-&gt;setPrimaryKey('id')</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.configure_table.methods.set_primary_key') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">$this-&gt;setBorderedEnabled()</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.configure_table.methods.set_bordered_enabled') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">$this-&gt;setStripedEnabled()</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.configure_table.methods.set_striped_enabled') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">$this-&gt;setVariant('zebra')</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.configure_table.methods.set_variant') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">$this-&gt;setDefaultSort('col', 'desc')</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.configure_table.methods.set_default_sort') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">$this-&gt;setBulkActions([...])</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.configure_table.methods.set_bulk_actions') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">$this-&gt;setSelectAllEnabled()</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.configure_table.methods.set_select_all_enabled') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">$this-&gt;setDragSelectDisabled()</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.configure_table.methods.set_drag_select_disabled') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">bulkActionsView(): ?string</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.configure_table.methods.bulk_actions_view') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">$this-&gt;setContextMenuEnabled()</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.configure_table.methods.set_context_menu_enabled') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">$this-&gt;setContextMenuWidth('56')</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.configure_table.methods.set_context_menu_width') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">$this-&gt;setSecondaryHeaderStatus(true)</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.configure_table.methods.set_secondary_header_status') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">$this-&gt;setFooterStatus(true)</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.configure_table.methods.set_footer_status') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">$this-&gt;setUseHeaderAsFooterStatus(true)</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.configure_table.methods.set_use_header_as_footer_status') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">$this-&gt;setSearchDebounce(350)</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.configure_table.methods.set_search_debounce') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">$this-&gt;setPerPageAccepted([10, 25, 50, 100])</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.configure_table.methods.set_per_page_accepted') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">$this-&gt;setColumnSelectStatus(true)</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.configure_table.methods.set_column_select_status') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">$this-&gt;editableColumn('Name', 'name')</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.configure_table.methods.editable_column') }}</vibe:table.cell>
                            </vibe:table.row>
                        </vibe:table.rows>
                    </vibe:table>
                </div>

                {{-- Metode EditableColumn --}}
                <div id="api-editable-column" class="space-y-3">
                    <h3 class="text-base font-semibold text-foreground">{{ __('docs/datatable.api_reference.editable_table.title') }}</h3>
                    <vibe:table>
                        <vibe:table.header>
                            <vibe:table.column class="whitespace-nowrap">{{ __('docs/datatable.api_reference.editable_table.method_col') }}</vibe:table.column>
                            <vibe:table.column>{{ __('docs/datatable.api_reference.editable_table.desc_col') }}</vibe:table.column>
                        </vibe:table.header>
                        <vibe:table.rows>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">EditableColumn::make($title, $from)</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.editable_table.methods.make') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">-&gt;type(...) / -&gt;select([...])</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.editable_table.methods.type_select') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">-&gt;native(bool)</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.editable_table.methods.native') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">-&gt;wireSave('updateCell')</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.editable_table.methods.wire_save') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">-&gt;valueUsing(...) / -&gt;displayUsing(...)</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.editable_table.methods.value_display') }}</vibe:table.cell>
                            </vibe:table.row>
                        </vibe:table.rows>
                    </vibe:table>
                </div>

                {{-- Properti Tag <vibe:datatable> --}}
                <div id="properti-tag" class="space-y-3">
                    <h3 class="text-base font-semibold text-foreground">{{ __('docs/datatable.api_reference.props_table.title') }}</h3>
                    <vibe:table>
                        <vibe:table.header>
                            <vibe:table.column class="whitespace-nowrap">{{ __('docs/datatable.api_reference.props_table.prop_col') }}</vibe:table.column>
                            <vibe:table.column class="whitespace-nowrap">{{ __('docs/datatable.api_reference.props_table.type_col') }}</vibe:table.column>
                            <vibe:table.column class="whitespace-nowrap">{{ __('docs/datatable.api_reference.props_table.default_col') }}</vibe:table.column>
                            <vibe:table.column>{{ __('docs/datatable.api_reference.props_table.desc_col') }}</vibe:table.column>
                        </vibe:table.header>
                        <vibe:table.rows>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">:component</vibe:table.cell>
                                <vibe:table.cell class="font-mono text-muted-foreground whitespace-nowrap">string|null</vibe:table.cell>
                                <vibe:table.cell class="font-mono text-muted-foreground/70 whitespace-nowrap">null</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.props_table.props.component') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">variant</vibe:table.cell>
                                <vibe:table.cell class="font-mono text-muted-foreground whitespace-nowrap">string</vibe:table.cell>
                                <vibe:table.cell class="font-mono text-muted-foreground/70 whitespace-nowrap">'default'</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.props_table.props.variant') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">striped</vibe:table.cell>
                                <vibe:table.cell class="font-mono text-muted-foreground whitespace-nowrap">bool</vibe:table.cell>
                                <vibe:table.cell class="font-mono text-muted-foreground/70 whitespace-nowrap">false</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.props_table.props.striped') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">bordered</vibe:table.cell>
                                <vibe:table.cell class="font-mono text-muted-foreground whitespace-nowrap">bool</vibe:table.cell>
                                <vibe:table.cell class="font-mono text-muted-foreground/70 whitespace-nowrap">false</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.props_table.props.bordered') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">lazy</vibe:table.cell>
                                <vibe:table.cell class="font-mono text-muted-foreground whitespace-nowrap">bool</vibe:table.cell>
                                <vibe:table.cell class="font-mono text-muted-foreground/70 whitespace-nowrap">false</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.props_table.props.lazy') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">$attributes</vibe:table.cell>
                                <vibe:table.cell class="font-mono text-muted-foreground whitespace-nowrap">ComponentAttributeBag</vibe:table.cell>
                                <vibe:table.cell class="font-mono text-muted-foreground/70 whitespace-nowrap">[]</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.props_table.props.attributes') }}</vibe:table.cell>
                            </vibe:table.row>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">$slot</vibe:table.cell>
                                <vibe:table.cell class="font-mono text-muted-foreground whitespace-nowrap">HtmlString|null</vibe:table.cell>
                                <vibe:table.cell class="font-mono text-muted-foreground/70 whitespace-nowrap">null</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{{ __('docs/datatable.api_reference.props_table.props.slot') }}</vibe:table.cell>
                            </vibe:table.row>
                        </vibe:table.rows>
                    </vibe:table>
                </div>
            </section>
</x-docs.ui.page>
