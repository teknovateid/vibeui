{{-- 10. Card Demo (REST API) --}}
<x-docs.ui.section
    id="card-demo"
    :title="__('docs/editable.card_demo.title')"
    :description="__('docs/editable.card_demo.desc')"
    divider
>
    <vibe:preview :title="__('docs/editable.card_demo.preview')">
        <vibe:preview.code>
<\vibe:form :action="route('docs.editable.demo.item', 201)" method="PATCH" on-success="$vibe.toast.success(data.message)" class="w-full max-w-lg">
    @@csrf
    <\vibe:card>
        <\vibe:card.header>
            <\vibe:card.title>
                <\vibe:editable name="title" value="Q4 Product Launch" variant="flush" block />
            </\vibe:card.title>
            <\vibe:card.description>Click any field below to edit inline.</\vibe:card.description>
        </\vibe:card.header>
        <\vibe:card.content class="space-y-3">
            <\vibe:editable type="select" name="status" value="active" :options="['draft' => 'Draft', 'active' => 'Active', 'paused' => 'Paused']" variant="flush" />
            <\vibe:editable name="price" value="12500000" display-value="Rp 12.500.000" variant="flush">
                <\x-slot:editor>
                    <\vibe:input.currency name="price" value="12500000" />
                </\x-slot:editor>
            </\vibe:editable>
            <\vibe:editable type="date" name="due_date" value="2026-12-28" variant="flush" />
            <\vibe:editable type="textarea" name="summary" :rows="2" value="Cross-channel campaign assets" variant="flush" block />
        </\vibe:card.content>
    </\vibe:card>
</\vibe:form>
        </vibe:preview.code>
        <vibe:form
            :action="route('docs.editable.demo.item', 201)"
            method="PATCH"
            on-success="$vibe.toast.success(data.message)"
            class="w-full max-w-lg"
        >
            @csrf
            <vibe:card>
                <vibe:card.header>
                    <vibe:card.title>
                        <vibe:editable
                            id="card-demo-title"
                            name="title"
                            value="Q4 Product Launch"
                            variant="flush"
                            block
                        />
                    </vibe:card.title>
                    <vibe:card.description>{{ __('docs/editable.card_demo.card_heading') }}</vibe:card.description>
                </vibe:card.header>
                <vibe:card.content class="space-y-3">
                    <div class="flex items-center justify-between gap-4 text-sm">
                        <span class="text-muted-foreground shrink-0">Status:</span>
                        <vibe:editable
                            id="card-demo-status"
                            type="select"
                            name="status"
                            value="active"
                            :options="['draft' => 'Draft', 'active' => 'Active', 'paused' => 'Paused']"
                            variant="flush"
                        />
                    </div>
                    <div class="flex items-center justify-between gap-4 text-sm">
                        <span class="text-muted-foreground shrink-0">Budget:</span>
                        <vibe:editable
                            id="card-demo-budget"
                            name="price"
                            value="12500000"
                            display-value="Rp 12.500.000"
                            variant="flush"
                        >
                            <x-slot:editor>
                                <vibe:input.currency name="price" value="12500000" />
                            </x-slot:editor>
                        </vibe:editable>
                    </div>
                    <div class="flex items-center justify-between gap-4 text-sm">
                        <span class="text-muted-foreground shrink-0">Deadline:</span>
                        <vibe:editable
                            id="card-demo-deadline"
                            type="date"
                            name="due_date"
                            value="2026-12-28"
                            variant="flush"
                        />
                    </div>
                    <div class="pt-2 border-t border-border/60">
                        <vibe:editable
                            id="card-demo-summary"
                            type="textarea"
                            name="summary"
                            :rows="2"
                            value="Cross-channel campaign assets (buttonless: Enter saves, Shift+Enter adds newline)"
                            variant="flush"
                            block
                        />
                    </div>
                </vibe:card.content>
            </vibe:card>
        </vibe:form>
    </vibe:preview>
</x-docs.ui.section>

{{-- 11. Table Demo (REST API via url shorthand per cell) --}}
<x-docs.ui.section
    id="table-demo"
    :title="__('docs/editable.table_demo.title')"
    :description="__('docs/editable.table_demo.desc')"
    divider
>
    <vibe:preview :title="__('docs/editable.table_demo.preview')">
        <vibe:preview.code>
<\vibe:table>
    <\vibe:table.header>
        <\vibe:table.column>Task (Default: Enter/Esc)</\vibe:table.column>
        <\vibe:table.column>Note (:actions="true")</\vibe:table.column>
        <\vibe:table.column>Status (vibe:select)</\vibe:table.column>
        <\vibe:table.column>Schedule (vibe:date-time)</\vibe:table.column>
    </\vibe:table.header>
    <\vibe:table.rows>
        <\vibe:table.row>
            <\vibe:table.cell>
                <\vibe:editable :url="route('docs.editable.demo.item', 301)" name="title" value="Landing Page Hero" variant="flush" saved-toast block />
            </\vibe:table.cell>
            <\vibe:table.cell>
                <\vibe:editable :url="route('docs.editable.demo.item', 301)" name="summary" :actions="true" value="Explicit Check & X buttons" variant="flush" saved-toast block />
            </\vibe:table.cell>
            <\vibe:table.cell>
                <\vibe:editable :url="route('docs.editable.demo.item', 301)" type="select" name="status" :options="['draft' => 'Draft', 'active' => 'Active', 'paused' => 'Paused']" value="active" variant="flush" saved-toast />
            </\vibe:table.cell>
            <\vibe:table.cell>
                <\vibe:editable :url="route('docs.editable.demo.item', 301)" type="date" name="due_date" value="2026-12-10" variant="flush" saved-toast />
            </\vibe:table.cell>
        </\vibe:table.row>
    </\vibe:table.rows>
</\vibe:table>
        </vibe:preview.code>
        <div class="w-full">
            <vibe:table>
                <vibe:table.header>
                    <vibe:table.column>Task (Default: Enter/Esc)</vibe:table.column>
                    <vibe:table.column>Note (:actions="true")</vibe:table.column>
                    <vibe:table.column>Status (vibe:select)</vibe:table.column>
                    <vibe:table.column>Schedule (vibe:date-time)</vibe:table.column>
                </vibe:table.header>
                <vibe:table.rows>
                    @foreach ([
                        ['id' => 301, 'title' => 'Landing Page Hero', 'note' => 'Explicit Check & X buttons', 'status' => 'active', 'date' => '2026-12-10'],
                        ['id' => 302, 'title' => 'Checkout API Sync', 'note' => 'Press Esc to cancel edits', 'status' => 'draft', 'date' => '2026-12-14'],
                        ['id' => 303, 'title' => 'Mobile QA Review', 'note' => 'Zero idle DOM overhead', 'status' => 'paused', 'date' => '2026-12-20'],
                    ] as $row)
                        <vibe:table.row>
                            <vibe:table.cell>
                                <vibe:editable
                                    id="table-demo-title-{{ $row['id'] }}"
                                    :url="route('docs.editable.demo.item', $row['id'])"
                                    name="title"
                                    :value="$row['title']"
                                    variant="flush"
                                    saved-toast
                                    block
                                />
                            </vibe:table.cell>
                            <vibe:table.cell>
                                <vibe:editable
                                    id="table-demo-note-{{ $row['id'] }}"
                                    :url="route('docs.editable.demo.item', $row['id'])"
                                    name="summary"
                                    :actions="true"
                                    :value="$row['note']"
                                    variant="flush"
                                    saved-toast
                                    block
                                />
                            </vibe:table.cell>
                            <vibe:table.cell>
                                <vibe:editable
                                    id="table-demo-status-{{ $row['id'] }}"
                                    :url="route('docs.editable.demo.item', $row['id'])"
                                    type="select"
                                    name="status"
                                    :options="['draft' => 'Draft', 'active' => 'Active', 'paused' => 'Paused']"
                                    :value="$row['status']"
                                    variant="flush"
                                    saved-toast
                                />
                            </vibe:table.cell>
                            <vibe:table.cell>
                                <vibe:editable
                                    id="table-demo-date-{{ $row['id'] }}"
                                    :url="route('docs.editable.demo.item', $row['id'])"
                                    type="date"
                                    name="due_date"
                                    :value="$row['date']"
                                    variant="flush"
                                    saved-toast
                                />
                            </vibe:table.cell>
                        </vibe:table.row>
                    @endforeach
                </vibe:table.rows>
            </vibe:table>
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- 12. Live Interactive DataTable --}}
<x-docs.ui.section
    id="datatable-demo"
    :title="__('docs/editable.datatable_guide.title')"
    :description="__('docs/editable.datatable_guide.desc')"
    divider
>
    @php
        $datatableSnippet = <<<'BLADE'
{{-- 1. Render via <vibe:datatable> tag helper --}}
<vibe:datatable :component="\App\Livewire\DemoEditableTable::class" />

{{-- Or using Livewire component tag --}}
<livewire:demo-editable-table />
BLADE;

        $datatableLivewireCode = <<<'PHP'
<?php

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
        $this->overrides[(string) $id][$field] = $value;
    }
}
PHP;
    @endphp

    <vibe:preview :title="__('docs/editable.datatable_guide.preview')">
        <vibe:preview.code language="blade" title="resources/views/users/index.blade.php" :code="$datatableSnippet" />
        <vibe:preview.code language="php" title="app/Livewire/DemoEditableTable.php" :code="$datatableLivewireCode" />
        <div class="w-full">
            <vibe:datatable :component="\App\Livewire\DemoEditableTable::class" />
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- 13. Local Form Mode --}}
<x-docs.ui.section
    id="local-form"
    :title="__('docs/editable.local_form.title')"
    :description="__('docs/editable.local_form.desc')"
    divider
>
    <vibe:preview :title="__('docs/editable.local_form.preview')">
        <vibe:preview.code>
<\vibe:form :action="route('docs.editable.demo.profile')" method="PATCH" on-success="$vibe.toast.success(data.message)" class="flex flex-wrap items-center justify-center gap-3 w-full max-w-xl mx-auto">
    @@csrf
    <\vibe:editable name="display_name" value="Editable Inside Batch Form" variant="outline" />
    <\vibe:button type="submit">Submit Form</\vibe:button>
</\vibe:form>
        </vibe:preview.code>
        <vibe:form
            :action="route('docs.editable.demo.profile')"
            method="PATCH"
            on-success="$vibe.toast.success(data.message)"
            class="flex flex-wrap items-center justify-center gap-3 w-full max-w-xl mx-auto"
            novalidate
        >
            @csrf
            <vibe:editable
                id="local-form-demo"
                name="display_name"
                :value="__('docs/editable.local_form.default_value')"
                variant="outline"
            />
            <vibe:button type="submit">{{ __('docs/editable.local_form.submit_btn') }}</vibe:button>
        </vibe:form>
    </vibe:preview>
</x-docs.ui.section>

{{-- 14. DOM Events & Programmatic JS API --}}
<x-docs.ui.section
    id="events-api"
    :title="__('docs/editable.events_api.title')"
    :description="__('docs/editable.events_api.desc')"
    divider
>
    <vibe:preview :title="__('docs/editable.events_api.preview')">
        <vibe:preview.code>
<div
    x-data="{ lastEvent: null }"
    @vibe:editable:edit="lastEvent = { event: 'edit', ...$event.detail }"
    @vibe:editable:saved="lastEvent = { event: 'saved', ...$event.detail }"
    @vibe:editable:cancel="lastEvent = { event: 'cancel', ...$event.detail }"
    class="w-full max-w-xl space-y-4"
>
    <\vibe:editable id="programmatic-editable" name="note" value="Driven via VibeEditable API" variant="outline" block />

    <div class="flex flex-wrap items-center justify-center gap-2">
        <\vibe:button variant="secondary" @click="window.VibeEditable?.open(document.getElementById('programmatic-editable'))">open()</\vibe:button>
        <\vibe:button variant="primary" @mousedown.prevent @click="window.VibeEditable?.save()">save()</\vibe:button>
        <\vibe:button variant="secondary" @mousedown.prevent @click="window.VibeEditable?.cancel()">cancel()</\vibe:button>
    </div>
</div>
        </vibe:preview.code>
        <div
            x-data="{ lastEvent: null }"
            @vibe:editable:edit="lastEvent = { event: 'vibe:editable:edit', id: $event.detail?.id, value: $event.detail?.value }"
            @vibe:editable:saved="lastEvent = { event: 'vibe:editable:saved', id: $event.detail?.id, value: $event.detail?.value }"
            @vibe:editable:cancel="lastEvent = { event: 'vibe:editable:cancel', id: $event.detail?.id, value: $event.detail?.value }"
            @vibe:editable:error="lastEvent = { event: 'vibe:editable:error', id: $event.detail?.id, message: $event.detail?.message }"
            class="w-full max-w-xl space-y-4"
        >
            <div class="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-border bg-muted/40 px-3.5 py-2.5 text-xs font-mono text-muted-foreground">
                <span class="shrink-0 font-medium text-foreground/80">{{ __('docs/editable.events_api.last_event') }}:</span>
                <span class="truncate" x-text="lastEvent ? JSON.stringify(lastEvent) : '{{ __('docs/editable.events_api.waiting') }}'">{{ __('docs/editable.events_api.waiting') }}</span>
            </div>

            <div class="rounded-xl border border-border bg-card/60 p-4 space-y-3">
                <vibe:editable id="programmatic-editable-demo" name="programmatic_note" value="Driven via window.VibeEditable" variant="outline" block />

                <div class="flex flex-wrap items-center justify-center gap-2 pt-1">
                    <vibe:button type="button" variant="secondary" @click="window.VibeEditable?.open(document.getElementById('programmatic-editable-demo'))">
                        {{ __('docs/editable.events_api.btn_open') }}
                    </vibe:button>
                    <vibe:button type="button" variant="primary" @mousedown.prevent @click="window.VibeEditable?.save()">
                        {{ __('docs/editable.events_api.btn_save') }}
                    </vibe:button>
                    <vibe:button type="button" variant="secondary" @mousedown.prevent @click="window.VibeEditable?.cancel()">
                        {{ __('docs/editable.events_api.btn_cancel') }}
                    </vibe:button>
                </div>
            </div>
        </div>
    </vibe:preview>
</x-docs.ui.section>
