{{-- 6. Livewire 3 Integration --}}
<x-docs.ui.section
    id="livewire-mode"
    :title="__('docs/editable.livewire.title')"
    :description="__('docs/editable.livewire.desc')"
    divider
>
    <vibe:preview :title="__('docs/editable.livewire.preview')">
        <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <\vibe:card.title class="w-full">
            <\vibe:editable wire:model="projectTitle" :value="$projectTitle" label="Project Title" variant="flush" block saved-toast />
        </\vibe:card.title>
    </\vibe:card.header>
    <\vibe:card.content class="space-y-4">
        <\vibe:editable wire:model="projectSummary" :value="$projectSummary" type="textarea" :rows="2" label="Summary" variant="outline" block />
        <div class="grid gap-4 sm:grid-cols-2">
            <\vibe:editable wire:model="projectStatus" :value="$projectStatus" label="Status" variant="outline" :save-on-change="true" block>
                <\x-slot:editor>
                    <\vibe:select name="projectStatus" :options="['active' => 'Active', 'review' => 'In Review', 'archived' => 'Archived']" :value="$projectStatus" />
                </\x-slot:editor>
            </\vibe:editable>
            <\vibe:editable wire:model="dueDate" :value="$dueDate" label="Due Date" variant="outline" :save-on-change="true" block>
                <\x-slot:editor>
                    <\vibe:date-time name="dueDate" :value="$dueDate" />
                </\x-slot:editor>
            </\vibe:editable>
        </div>
    </\vibe:card.content>
    <\vibe:card.footer class="text-xs text-muted-foreground">Livewire Sync</\vibe:card.footer>
</\vibe:card>

<\vibe:table>
    <\vibe:table.header>
        <\vibe:table.column>Name</\vibe:table.column>
        <\vibe:table.column>Role</\vibe:table.column>
        <\vibe:table.column align="right">Budget</\vibe:table.column>
    </\vibe:table.header>
    <\vibe:table.rows>
        <\vibe:table.row>
            <\vibe:table.cell>
                <\vibe:editable name="name" value="Raka Pratama" wire-save="updateMember" :wire-params="[1, 'name']" variant="flush" size="sm" block />
            </\vibe:table.cell>
            <\vibe:table.cell>
                <\vibe:editable name="role" type="select" :options="['admin' => 'Admin', 'editor' => 'Editor', 'viewer' => 'Viewer']" value="admin" wire-save="updateMember" :wire-params="[1, 'role']" variant="flush" size="sm" :save-on-change="true" />
            </\vibe:table.cell>
            <\vibe:table.cell align="right">
                <\vibe:editable name="budget" value="2500000" display-value="Rp 2.500.000" wire-save="updateMember" :wire-params="[1, 'budget']" variant="flush" size="sm">
                    <\x-slot:editor>
                        <\vibe:input.currency name="budget" value="2500000" currency="IDR" size="sm" />
                    </\x-slot:editor>
                </\vibe:editable>
            </\vibe:table.cell>
        </\vibe:table.row>
    </\vibe:table.rows>
</\vibe:table>
        </vibe:preview.code>
        <livewire:demo-editable />
    </vibe:preview>
</x-docs.ui.section>

{{-- 7. REST API Integration --}}
<x-docs.ui.section
    id="api-mode"
    :title="__('docs/editable.api.title')"
    :description="__('docs/editable.api.desc')"
    divider
>
    <vibe:preview :title="__('docs/editable.api.preview')">
        <vibe:preview.code>
<\vibe:form
    :action="route('docs.editable.demo.profile')"
    method="PATCH"
    on-success="$vibe.toast.success(data.message)"
    class="grid gap-4 sm:grid-cols-2 w-full max-w-2xl"
    novalidate
>
    @@csrf
    <\vibe:editable label="Display Name (PATCH min:3)" name="display_name" value="Fahril Teknovate" variant="outline" block />
    <\vibe:editable label="Contact Email (PATCH 422 demo)" type="email" name="email" value="hello@vibeui.id" variant="outline" block />
</\vibe:form>
        </vibe:preview.code>
        <vibe:form
            :action="route('docs.editable.demo.profile')"
            method="PATCH"
            on-success="$vibe.toast.success(data.message)"
            class="grid gap-4 sm:grid-cols-2 w-full max-w-2xl"
            novalidate
        >
            @csrf
            <vibe:editable
                id="api-demo-name"
                label="Display Name (PATCH min:3)"
                name="display_name"
                value="Fahril Teknovate"
                variant="outline"
                block
            />
            <vibe:editable
                id="api-demo-email"
                label="Contact Email (PATCH 422 demo)"
                type="email"
                name="email"
                value="hello@vibeui.id"
                variant="outline"
                block
            />
        </vibe:form>
    </vibe:preview>
</x-docs.ui.section>

{{-- 8. Backend Guide: Controller, Routes, Livewire & DataTable --}}
<x-docs.ui.section
    id="backend-controller"
    :title="__('docs/editable.backend_controller.title')"
    :description="__('docs/editable.backend_controller.desc')"
    divider
>
    @php
        $editableControllerCode = <<<'PHP'
<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class EditableController extends Controller
{
    public function index(): View
    {
        return view('docs.editable.index');
    }

    public function updateProfile(Request $request): JsonResponse
    {
        // Handles both single-field and multi-field <vibe:form> PATCH requests
        $validated = $request->validate([
            'display_name' => ['sometimes', 'required', 'string', 'min:3', 'max:80'],
            'email' => ['sometimes', 'required', 'email', 'max:120'],
        ]);

        if ($validated === []) {
            throw ValidationException::withMessages(['field' => ['At least one allowed field is required.']]);
        }

        $field = array_key_first($validated);
        $value = $validated[$field];

        return response()->json([
            'success' => true,
            'field' => $field,
            'value' => $value,
            'values' => $validated,
            'message' => __('docs/editable.api_saved', ['value' => (string) $value]),
        ]);
    }

    public function updateItem(Request $request, int|string $id): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'min:3', 'max:120'],
            'summary' => ['sometimes', 'required', 'string', 'min:3', 'max:300'],
            'status' => ['sometimes', 'required', 'in:draft,active,paused'],
            'due_date' => ['sometimes', 'required', 'date'],
            'price' => ['sometimes', 'required', 'numeric', 'min:1000'],
        ]);

        if ($validated === []) {
            throw ValidationException::withMessages(['field' => ['At least one allowed field is required.']]);
        }

        $displays = [];
        foreach ($validated as $key => $val) {
            $displays[$key] = match ($key) {
                'price' => 'Rp ' . number_format((float) $val, 0, ',', '.'),
                'status' => ucfirst((string) $val),
                default => (string) $val,
            };
        }

        $firstKey = array_key_first($validated);
        $firstValue = $validated[$firstKey];
        $firstDisplay = $displays[$firstKey] ?? (string) $firstValue;

        return response()->json([
            'success' => true,
            'id' => $id,
            'field' => $firstKey,
            'value' => $firstValue,
            'display' => $firstDisplay,
            'values' => $validated,
            'displays' => $displays,
            'message' => count($validated) > 1
                ? __('docs/editable.api_campaign_saved', ['id' => $id])
                : __('docs/editable.api_item_saved', ['id' => $id, 'value' => $firstDisplay]),
        ]);
    }
}
PHP;

        $editableRoutesCode = <<<'PHP'
use App\Http\Controllers\EditableController;
use Illuminate\Support\Facades\Route;

Route::get('/editable', [EditableController::class, 'index'])->name('docs.editable.index');

Route::prefix('editable-demo')->name('docs.editable.demo.')->group(function () {
    Route::patch('/profile', [EditableController::class, 'updateProfile'])->name('profile');
    Route::patch('/items/{id}', [EditableController::class, 'updateItem'])->name('item');
});
PHP;

        $livewireClassCode = <<<'PHP'
<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class DemoEditable extends Component
{
    public string $projectTitle = 'Vibe UI Inline Workspace';
    public string $projectStatus = 'active';
    public array $teamMembers = [
        ['id' => 1, 'name' => 'Raka Pratama', 'role' => 'admin', 'budget' => 2500000],
    ];

    protected function rules(): array
    {
        return [
            'projectTitle' => ['required', 'string', 'min:3', 'max:80'],
            'projectStatus' => ['required', 'in:active,review,archived'],
        ];
    }

    public function updatedProjectTitle(): void
    {
        $this->validateOnly('projectTitle');
    }

    public function updateMember(int $id, string $field, mixed $value): void
    {
        $rules = match ($field) {
            'name' => ['name' => ['required', 'string', 'min:3', 'max:60']],
            'role' => ['role' => ['required', 'in:admin,editor,viewer']],
            'budget' => ['budget' => ['required', 'numeric', 'min:10000']],
            default => throw ValidationException::withMessages([$field => ['Invalid field.']]),
        };

        Validator::make([$field => $value], $rules)->validate();

        // Authorize & persist change to DB / state ...
    }
}
PHP;

        $datatableClassCode = <<<'PHP'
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

    /**
     * In-memory Livewire overrides so demo edits persist across search/sort/pagination
     * without mutating database records (omit overrides + valueUsing() in real CRUD tables).
     *
     * @var array<string, array<string, mixed>>
     */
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
            Column::make('ID', 'id')
                ->sortable(),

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

            // Virtual column (no DB $from): EditableColumn handles label() + HTML automatically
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

        // Authorize & persist to database in production:
        // $user = User::findOrFail($id);
        // $this->authorize('update', $user);
        // $user->forceFill([$field => $value])->save();
        $this->overrides[(string) $id][$field] = $value;

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => "Row #{$id} ({$field}) updated to {$value}",
        ]);
    }
}
PHP;
    @endphp

    <div class="space-y-6">
        <vibe:tabs default="controller" variant="pill">
            <vibe:tabs.list>
                <vibe:tabs.tab name="controller">{{ __('docs/editable.backend_controller.tab_controller') }}</vibe:tabs.tab>
                <vibe:tabs.tab name="routes">{{ __('docs/editable.backend_controller.tab_routes') }}</vibe:tabs.tab>
                <vibe:tabs.tab name="livewire">{{ __('docs/editable.backend_controller.tab_livewire') }}</vibe:tabs.tab>
                <vibe:tabs.tab name="datatable">{{ __('docs/editable.backend_controller.tab_datatable') }}</vibe:tabs.tab>
            </vibe:tabs.list>

            <vibe:tabs.panels>
                <vibe:tabs.panel name="controller">
                    <div class="space-y-3 pt-1">
                        <p class="text-xs text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/editable.backend_controller.controller_desc')) !!}</p>
                        <vibe:highlight language="php" :title="__('docs/editable.backend_controller.controller_title')" :lineNumbers="true" maxHeight="380px" :code="$editableControllerCode" />
                    </div>
                </vibe:tabs.panel>

                <vibe:tabs.panel name="routes">
                    <div class="space-y-3 pt-1">
                        <p class="text-xs text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/editable.backend_controller.routes_desc')) !!}</p>
                        <vibe:highlight language="php" :title="__('docs/editable.backend_controller.routes_title')" :lineNumbers="true" maxHeight="380px" :code="$editableRoutesCode" />
                    </div>
                </vibe:tabs.panel>

                <vibe:tabs.panel name="livewire">
                    <div class="space-y-3 pt-1">
                        <p class="text-xs text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/editable.backend_controller.livewire_desc')) !!}</p>
                        <vibe:highlight language="php" :title="__('docs/editable.backend_controller.livewire_title')" :lineNumbers="true" maxHeight="380px" :code="$livewireClassCode" />
                    </div>
                </vibe:tabs.panel>

                <vibe:tabs.panel name="datatable">
                    <div class="space-y-3 pt-1">
                        <p class="text-xs text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/editable.backend_controller.datatable_desc')) !!}</p>
                        <vibe:highlight language="php" :title="__('docs/editable.backend_controller.datatable_title')" :lineNumbers="true" maxHeight="380px" :code="$datatableClassCode" />
                    </div>
                </vibe:tabs.panel>
            </vibe:tabs.panels>
        </vibe:tabs>

        <div class="space-y-2.5">
            <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/editable.backend_controller.contract_title') }}</h3>
            <p class="text-xs text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/editable.backend_controller.contract_desc')) !!}</p>
            <x-docs.ui.props-table
                mode="events"
                :headers="__('docs/editable.backend_controller.contract_headers')"
                :items="__('docs/editable.backend_controller.contract_rows')"
            />
        </div>
    </div>
</x-docs.ui.section>

{{-- 9. Slotted Vibe Components --}}
<x-docs.ui.section
    id="vibe-components"
    :title="__('docs/editable.widgets.title')"
    :description="__('docs/editable.widgets.desc')"
    divider
>
    <vibe:preview :title="__('docs/editable.widgets.preview')">
        <vibe:preview.code>
<\vibe:form :action="route('docs.editable.demo.item', 101)" method="PATCH" on-success="$vibe.toast.success(data.message)" class="grid gap-4 md:grid-cols-2 w-full">
    @@csrf
    <\vibe:editable label="Status (vibe:select)" name="status" value="active" display-value="Active" variant="underline" block>
        <\x-slot:editor>
            <\vibe:select name="status" searchable :options="['draft' => 'Draft', 'active' => 'Active', 'paused' => 'Paused']" value="active" />
        </\x-slot:editor>
    </\vibe:editable>

    <\vibe:editable label="Schedule (vibe:date-time)" name="due_date" value="2026-12-20" variant="underline" block>
        <\x-slot:editor>
            <\vibe:date-time name="due_date" value="2026-12-20" />
        </\x-slot:editor>
    </\vibe:editable>

    <\vibe:editable label="Unit Price (vibe:input.currency)" name="price" value="250000" display-value="Rp 250.000" variant="underline" block>
        <\x-slot:editor>
            <\vibe:input.currency name="price" value="250000" currency="IDR" />
        </\x-slot:editor>
    </\vibe:editable>

    <\vibe:editable type="textarea" label="Notes (vibe:textarea)" name="summary" value="Click plain text label to edit with Vibe Textarea" variant="ghost" action-layout="below" block>
        <\x-slot:editor>
            <\vibe:textarea name="summary" rows="2" auto-resize />
        </\x-slot:editor>
    </\vibe:editable>
</\vibe:form>
        </vibe:preview.code>
        <vibe:form
            :action="route('docs.editable.demo.item', 101)"
            method="PATCH"
            on-success="$vibe.toast.success(data.message)"
            class="grid gap-4 md:grid-cols-2 w-full max-w-2xl"
        >
            @csrf
            <vibe:editable
                id="slot-select-demo"
                label="Status (vibe:select)"
                name="status"
                value="active"
                display-value="Active"
                variant="underline"
                block
            >
                <x-slot:editor>
                    <vibe:select
                        name="status"
                        searchable
                        :options="['draft' => 'Draft', 'active' => 'Active', 'paused' => 'Paused']"
                        value="active"
                    />
                </x-slot:editor>
            </vibe:editable>

            <vibe:editable
                id="slot-datetime-demo"
                label="Schedule (vibe:date-time)"
                name="due_date"
                value="2026-12-20"
                variant="underline"
                block
            >
                <x-slot:editor>
                    <vibe:date-time name="due_date" value="2026-12-20" />
                </x-slot:editor>
            </vibe:editable>

            <vibe:editable
                id="slot-currency-demo"
                label="Unit Price (vibe:input.currency)"
                name="price"
                value="250000"
                display-value="Rp 250.000"
                variant="underline"
                block
            >
                <x-slot:editor>
                    <vibe:input.currency name="price" value="250000" currency="IDR" />
                </x-slot:editor>
            </vibe:editable>

            <vibe:editable
                id="slot-textarea-demo"
                type="textarea"
                label="Notes (vibe:textarea)"
                name="summary"
                value="Click plain text label to edit with Vibe Textarea"
                variant="ghost"
                action-layout="below"
                block
            >
                <x-slot:editor>
                    <vibe:textarea name="summary" rows="2" auto-resize />
                </x-slot:editor>
            </vibe:editable>
        </vibe:form>
    </vibe:preview>
</x-docs.ui.section>
