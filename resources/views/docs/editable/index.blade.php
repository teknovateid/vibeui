<x-docs.ui.page
    :title="__('docs/editable.title')"
    :description="__('docs/editable.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/editable.title'), 'url' => route('docs.editable.index')],
    ]"
    currentRoute="docs.editable.index"
>
    <x-docs.ui.hero
        :badge="__('docs/editable.badge')"
        :group="__('docs/editable.group')"
        :title="__('docs/editable.title')"
        :description="__('docs/editable.description')"
    >
        <div class="flex flex-wrap items-center gap-1.5">
            @foreach (['vibe:form', 'url shorthand', 'livewire', 'controller', 'Enter / Esc', 'flush'] as $tag)
                <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">{{ $tag }}</vibe:badge>
            @endforeach
            <span class="text-muted-foreground/40 text-xs">|</span>
            @foreach (['xs', 'sm', 'md', 'lg', 'xl'] as $s)
                <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">{{ $s }}</vibe:badge>
            @endforeach
            <span class="text-muted-foreground/40 text-xs">|</span>
            @foreach (['vibe:select', 'vibe:date-time', 'vibe:datatable'] as $w)
                <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">{{ $w }}</vibe:badge>
            @endforeach
        </div>
    </x-docs.ui.hero>

    {{-- 1. Basic Usage --}}
    <section id="basic-usage" class="space-y-4">
        <div class="space-y-1">
            <h2 class="text-xl font-bold text-foreground">{{ __('docs/editable.basic.title') }}</h2>
            <p class="text-sm text-muted-foreground">{!! __('docs/editable.basic.desc') !!}</p>
        </div>

        <vibe:preview vibe:toc:ignore :title="__('docs/editable.basic.preview')">
            <vibe:preview.code>
{{-- Default: clean buttonless inline edit (Enter / blur saves, Esc cancels) --}}
<\vibe:editable name="title" value="Vibe UI Design System" saved-toast="true" />

{{-- Optional: explicit Check & X action buttons (stacked below for narrow cells via action-layout="below") --}}
<\vibe:editable name="with_actions" :actions="true" action-layout="inline" value="With Check & X buttons" saved-toast="true" />

{{-- Empty placeholder & custom empty-text --}}
<\vibe:editable name="subtitle" placeholder="Click to add subtitle..." empty-text="No subtitle yet" />
            </vibe:preview.code>
            <div class="grid gap-4 sm:grid-cols-2 w-full">
                <div class="space-y-1.5">
                    <span class="block text-xs font-semibold text-muted-foreground">{{ __('docs/editable.basic.without_buttons') }}</span>
                    <vibe:editable id="demo-basic-title" name="title" value="Vibe UI Design System" saved-toast="true" />
                </div>
                <div class="space-y-1.5">
                    <span class="block text-xs font-semibold text-muted-foreground">{{ __('docs/editable.basic.with_buttons') }}</span>
                    <vibe:editable id="demo-basic-buttons" name="with_actions" :actions="true" value="Editable with Check & X buttons" saved-toast="true" />
                </div>
                <div class="sm:col-span-2 pt-1">
                    <vibe:editable id="demo-basic-empty" name="subtitle" placeholder="Click to add subtitle..." empty-text="No subtitle yet — click to edit" />
                </div>
            </div>
        </vibe:preview>
    </section>

    {{-- 2. Variants, Sizes & Triggers --}}
    <section id="variants-sizes" class="space-y-4">
        <div class="space-y-1">
            <h2 class="text-xl font-bold text-foreground">{{ __('docs/editable.variants.title') }}</h2>
            <p class="text-sm text-muted-foreground">{!! __('docs/editable.variants.desc') !!}</p>
        </div>

        <vibe:preview vibe:toc:ignore :title="__('docs/editable.variants.preview')">
            <vibe:preview.code>
<\vibe:editable variant="ghost" value="Ghost variant (default)" />
<\vibe:editable variant="outline" value="Outline variant" />
<\vibe:editable variant="underline" value="Underline variant" />
<\vibe:editable variant="flush" size="sm" value="Flush compact (table cell)" />

<\vibe:editable trigger="dblclick" value="Double-click to edit" />
<\vibe:editable trigger="button" value="Dedicated Edit button trigger" />

{{-- Optional: developer-provided icon slot --}}
<\vibe:editable value="With custom icon slot">
    <\x-slot:icon>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M12 20h9" />
            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z" />
        </svg>
    </\x-slot:icon>
</\vibe:editable>

<\vibe:editable trigger="button" value="Custom icon button">
    <\x-slot:icon>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M12 20h9" />
            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z" />
        </svg>
    </\x-slot:icon>
</\vibe:editable>

<\vibe:editable show-edit-icon="hover" value="Custom icon visible on hover">
    <\x-slot:icon>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M12 20h9" />
            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z" />
        </svg>
    </\x-slot:icon>
</\vibe:editable>

<\vibe:editable block variant="outline" value="Full-width block editable" />
            </vibe:preview.code>
            <div class="grid gap-4 sm:grid-cols-2 w-full">
                <div class="space-y-2.5">
                    <p class="text-xs font-semibold text-muted-foreground uppercase tracking-wider">Variants</p>
                    <div class="flex flex-col items-start gap-2 w-full">
                        <vibe:editable variant="ghost" value="Ghost variant (default)" />
                        <vibe:editable variant="outline" value="Outline variant" />
                        <vibe:editable variant="underline" value="Underline variant" />
                        <vibe:editable variant="flush" size="sm" value="Flush compact (table cell)" />
                        <vibe:editable block variant="outline" value="Full-width block editable" />
                    </div>
                </div>
                <div class="space-y-2.5">
                    <p class="text-xs font-semibold text-muted-foreground uppercase tracking-wider">Sizes, Triggers &amp; Icons</p>
                    <div class="flex flex-col items-start gap-2">
                        <vibe:editable size="xs" variant="outline" value="Extra Small (xs)" />
                        <vibe:editable size="sm" variant="outline" value="Small (sm)" />
                        <vibe:editable size="lg" variant="outline" value="Large (lg)" />
                        <vibe:editable trigger="dblclick" value="Double-click to edit" />
                        <vibe:editable trigger="button" value="Dedicated Edit button trigger" />
                        <vibe:editable value="With custom icon slot">
                            <x-slot:icon>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                    <path d="m15 5 4 4" />
                                </svg>
                            </x-slot:icon>
                        </vibe:editable>
                        <vibe:editable show-edit-icon="hover" value="Custom icon on hover">
                            <x-slot:icon>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                    <path d="m15 5 4 4" />
                                </svg>
                            </x-slot:icon>
                        </vibe:editable>
                    </div>
                </div>
            </div>
        </vibe:preview>
    </section>

    {{-- 3. Labels, Prefix/Suffix, Custom Display Slot & Locked States --}}
    <section id="labels-slots" class="space-y-4">
        <div class="space-y-1">
            <h2 class="text-xl font-bold text-foreground">{{ __('docs/editable.labels_slots.title') }}</h2>
            <p class="text-sm text-muted-foreground">{!! __('docs/editable.labels_slots.desc') !!}</p>
        </div>

        <vibe:preview vibe:toc:ignore :title="__('docs/editable.labels_slots.preview')">
            <vibe:preview.code>
{{-- Label, description, required, prefix & suffix --}}
<\vibe:editable
    label="Workspace Slug"
    description="Used in public project links."
    name="slug"
    value="vibe-design-system"
    variant="outline"
    required
    block
>
    <\x-slot:prefix>
        <span class="text-xs text-muted-foreground">vibeui.id/</span>
    </\x-slot:prefix>
    <\x-slot:suffix>
        <\vibe:badge variant="secondary" size="xs">Live</\vibe:badge>
    </\x-slot:suffix>
</\vibe:editable>

{{-- Custom display badge + lazy select editor --}}
<\vibe:editable
    label="Visibility"
    type="select"
    name="visibility"
    value="public"
    :options="['public' => 'Public', 'team' => 'Team Only', 'private' => 'Private']"
>
    <\x-slot:display>
        <\vibe:badge variant="success" size="sm" dot>Public</\vibe:badge>
    </\x-slot:display>
</\vibe:editable>

{{-- Readonly & Disabled --}}
<\vibe:editable label="Account Role" value="Owner" readonly />
<\vibe:editable label="System Key" value="vk_live_98a7" disabled />
            </vibe:preview.code>
            <div class="grid gap-4 md:grid-cols-2 w-full">
                <vibe:editable
                    id="demo-label-prefix"
                    label="Workspace Slug"
                    description="Shown with prefix/suffix and accessible field description."
                    name="slug"
                    value="vibe-design-system"
                    variant="outline"
                    required
                    block
                >
                    <x-slot:prefix>
                        <span class="text-xs text-muted-foreground">vibeui.id/</span>
                    </x-slot:prefix>
                    <x-slot:suffix>
                        <vibe:badge variant="secondary" size="xs">Live</vibe:badge>
                    </x-slot:suffix>
                </vibe:editable>

                <vibe:editable
                    id="demo-custom-display"
                    label="Custom Display Slot"
                    type="select"
                    name="visibility"
                    value="public"
                    :options="['public' => 'Public', 'team' => 'Team Only', 'private' => 'Private']"
                    variant="outline"
                    block
                >
                    <x-slot:display>
                        <vibe:badge variant="success" size="sm" dot>Public</vibe:badge>
                    </x-slot:display>
                </vibe:editable>

                <vibe:editable label="Readonly Field" value="Owner (Read-Only)" variant="outline" readonly block />
                <vibe:editable label="Disabled Field" value="vk_live_locked" variant="outline" disabled block />
            </div>
        </vibe:preview>
    </section>

    {{-- 4. Built-in Types --}}
    <section id="field-types" class="space-y-4">
        <div class="space-y-1">
            <h2 class="text-xl font-bold text-foreground">{{ __('docs/editable.types.title') }}</h2>
            <p class="text-sm text-muted-foreground">{!! __('docs/editable.types.desc') !!}</p>
        </div>

        <vibe:preview vibe:toc:ignore :title="__('docs/editable.types.preview')">
            <vibe:preview.code>
<\vibe:editable
    type="select"
    :options="['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived']"
    value="draft"
    :searchable="true"
    :clearable="true"
/>

<\vibe:editable
    type="textarea"
    :rows="2"
    :auto-resize="true"
    value="Multiline note: Enter submits, Shift+Enter adds a new line, Esc cancels."
    block
/>

<\vibe:editable type="date" value="2026-12-03" />
<\vibe:editable type="datetime" value="2026-12-03 14:30" />

{{-- Force native browser HTML control instead of Vibe widget --}}
<\vibe:editable type="select" :native="true" :options="['id' => 'Indonesia', 'en' => 'English']" value="id" />
            </vibe:preview.code>
            <div class="grid gap-4 md:grid-cols-2 w-full">
                <vibe:editable
                    label="Status (vibe:select)"
                    type="select"
                    variant="outline"
                    :options="['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived']"
                    value="draft"
                    :searchable="true"
                    :clearable="true"
                    block
                />
                <vibe:editable
                    label="Release Date (vibe:date-time)"
                    type="date"
                    variant="outline"
                    value="2026-12-03"
                    block
                />
                <vibe:editable
                    label="Native Browser Select (:native='true')"
                    type="select"
                    :native="true"
                    variant="outline"
                    :options="['id' => 'Indonesia', 'en' => 'English']"
                    value="id"
                    block
                />
                <vibe:editable
                    label="Numeric / Email Input"
                    type="email"
                    variant="outline"
                    value="team@vibeui.id"
                    block
                />
                <div class="md:col-span-2">
                    <vibe:editable
                        label="Notes (vibe:textarea)"
                        type="textarea"
                        variant="outline"
                        :rows="2"
                        value="Multiline note: Enter submits, Shift+Enter inserts a new line, and Esc exits edit mode."
                        block
                    />
                </div>
            </div>
        </vibe:preview>
    </section>

    {{-- 5. Keyboard Shortcuts, Blur Rules & Validation Errors --}}
    <section id="keyboard-errors" class="space-y-4">
        <div class="space-y-1">
            <h2 class="text-xl font-bold text-foreground">{{ __('docs/editable.keyboard_errors.title') }}</h2>
            <p class="text-sm text-muted-foreground">{!! __('docs/editable.keyboard_errors.desc') !!}</p>
        </div>

        <vibe:table>
            <vibe:table.header>
                <vibe:table.column class="whitespace-nowrap">{{ __('docs/editable.keyboard_errors.shortcuts_title') }}</vibe:table.column>
                <vibe:table.column>{{ __('docs/common.table.description') }}</vibe:table.column>
            </vibe:table.header>
            <vibe:table.rows>
                @foreach (__('docs/editable.keyboard_errors.shortcuts') as [$keyLabel, $keyDesc])
                    <vibe:table.row>
                        <vibe:table.cell class="font-mono font-semibold text-foreground whitespace-nowrap">{{ $keyLabel }}</vibe:table.cell>
                        <vibe:table.cell class="text-muted-foreground">{{ $keyDesc }}</vibe:table.cell>
                    </vibe:table.row>
                @endforeach
            </vibe:table.rows>
        </vibe:table>
    </section>

    {{-- 6. Livewire 3 Integration --}}
    <section id="livewire-mode" class="space-y-4">
        <div class="space-y-1">
            <h2 class="text-xl font-bold text-foreground">{{ __('docs/editable.livewire.title') }}</h2>
            <p class="text-sm text-muted-foreground">{!! __('docs/editable.livewire.desc') !!}</p>
        </div>

        <vibe:preview vibe:toc:ignore :title="__('docs/editable.livewire.preview')">
            <vibe:preview.code>
{{-- Card using direct wire:model --}}
<\vibe:editable wire:model="projectTitle" :value="$projectTitle" variant="flush" block />

{{-- Dense table row using wire-save + :wire-params --}}
<\vibe:table.cell>
    <\vibe:editable
        name="name"
        :value="$member['name']"
        wire-save="updateMember"
        :wire-params="[$member['id'], 'name']"
        variant="flush"
        size="sm"
        block
    />
</\vibe:table.cell>
            </vibe:preview.code>
            <livewire:demo-editable />
        </vibe:preview>
    </section>

    {{-- 7. REST API Integration --}}
    <section id="api-mode" class="space-y-4">
        <div class="space-y-1">
            <h2 class="text-xl font-bold text-foreground">{{ __('docs/editable.api.title') }}</h2>
            <p class="text-sm text-muted-foreground">{!! __('docs/editable.api.desc') !!}</p>
        </div>

        <vibe:preview vibe:toc:ignore :title="__('docs/editable.api.preview')">
            <vibe:preview.code>
{{-- 1. <vibe:form> wrapper (best for multi-field forms, headers, hooks, or batch submit) --}}
<\vibe:form
    :action="route('docs.editable.demo.profile')"
    method="PATCH"
    :headers="['X-Client-Context' => 'inline-editor']"
    on-success="$vibe.toast.success(data.message)"
    class="grid gap-4 sm:grid-cols-2 w-full"
    novalidate
>
    @@csrf
    <\vibe:editable label="Display Name (min 3 chars)" name="display_name" value="Fahril Teknovate" variant="outline" block />
    <\vibe:editable label="Contact Email (422 validation demo)" type="email" name="email" value="hello@vibeui.id" variant="outline" block />
</\vibe:form>

{{-- 2. Standalone url shorthand (compact 1-liner ideal inside <vibe:table> cells) --}}
<\vibe:editable :url="route('docs.editable.demo.item', 301)" name="title" value="Quick PATCH cell" saved-toast />
            </vibe:preview.code>
            <vibe:form
                :action="route('docs.editable.demo.profile')"
                method="PATCH"
                on-success="$vibe.toast.success(data.message)"
                class="grid gap-4 sm:grid-cols-2 w-full"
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
    </section>

    {{-- 8. Backend Guide: Controller, Routes, Livewire & DataTable --}}
    <section id="backend-controller" class="space-y-5">
        <div class="space-y-1">
            <h2 class="text-xl font-bold text-foreground">{{ __('docs/editable.backend_controller.title') }}</h2>
            <p class="text-sm text-muted-foreground">{!! __('docs/editable.backend_controller.desc') !!}</p>
        </div>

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
                        <p class="text-xs text-muted-foreground">{!! __('docs/editable.backend_controller.controller_desc') !!}</p>
                        <vibe:highlight language="php" :title="__('docs/editable.backend_controller.controller_title')" :lineNumbers="true" :code="$editableControllerCode" />
                    </div>
                </vibe:tabs.panel>

                <vibe:tabs.panel name="routes">
                    <div class="space-y-3 pt-1">
                        <p class="text-xs text-muted-foreground">{!! __('docs/editable.backend_controller.routes_desc') !!}</p>
                        <vibe:highlight language="php" :title="__('docs/editable.backend_controller.routes_title')" :lineNumbers="true" :code="$editableRoutesCode" />
                    </div>
                </vibe:tabs.panel>

                <vibe:tabs.panel name="livewire">
                    <div class="space-y-3 pt-1">
                        <p class="text-xs text-muted-foreground">{!! __('docs/editable.backend_controller.livewire_desc') !!}</p>
                        <vibe:highlight language="php" :title="__('docs/editable.backend_controller.livewire_title')" :lineNumbers="true" :code="$livewireClassCode" />
                    </div>
                </vibe:tabs.panel>

                <vibe:tabs.panel name="datatable">
                    <div class="space-y-3 pt-1">
                        <p class="text-xs text-muted-foreground">{!! __('docs/editable.backend_controller.datatable_desc') !!}</p>
                        <vibe:highlight language="php" :title="__('docs/editable.backend_controller.datatable_title')" :lineNumbers="true" :code="$datatableClassCode" />
                    </div>
                </vibe:tabs.panel>
            </vibe:tabs.panels>
        </vibe:tabs>

        <div class="space-y-2 pt-2">
            <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/editable.backend_controller.contract_title') }}</h3>
            <p class="text-xs text-muted-foreground">{!! __('docs/editable.backend_controller.contract_desc') !!}</p>
            <x-docs.ui.props-table
                mode="events"
                :headers="__('docs/editable.backend_controller.contract_headers')"
                :items="__('docs/editable.backend_controller.contract_rows')"
            />
        </div>
    </section>

    {{-- 9. Slotted Vibe Components --}}
    <section id="vibe-components" class="space-y-4">
        <div class="space-y-1">
            <h2 class="text-xl font-bold text-foreground">{{ __('docs/editable.widgets.title') }}</h2>
            <p class="text-sm text-muted-foreground">{!! __('docs/editable.widgets.desc') !!}</p>
        </div>

        <vibe:preview vibe:toc:ignore :title="__('docs/editable.widgets.preview')">
            <vibe:preview.code>
<\vibe:form :action="route('docs.editable.demo.item', 101)" method="PATCH" on-success="$vibe.toast.success(data.message)" class="grid gap-4 md:grid-cols-2 w-full">
    @@csrf
    <\vibe:editable name="status" value="active" display-value="Active" variant="underline" block>
        <\x-slot:display>
            <\vibe:badge variant="success" size="sm">Active</\vibe:badge>
        </\x-slot:display>
        <\x-slot:editor>
            <\vibe:select name="status" size="sm" searchable :options="['draft' => 'Draft', 'active' => 'Active', 'paused' => 'Paused']" value="active" />
        </\x-slot:editor>
    </\vibe:editable>

    <\vibe:editable name="due_date" value="2026-12-20" variant="underline" block>
        <\x-slot:editor>
            <\vibe:date-time name="due_date" value="2026-12-20" size="sm" />
        </\x-slot:editor>
    </\vibe:editable>

    <\vibe:editable name="price" value="250000" display-value="Rp 250.000" variant="underline" block>
        <\x-slot:editor>
            <\vibe:input.currency name="price" value="250000" currency="IDR" size="sm" />
        </\x-slot:editor>
    </\vibe:editable>
</\vibe:form>
            </vibe:preview.code>
            <vibe:form
                :action="route('docs.editable.demo.item', 101)"
                method="PATCH"
                on-success="$vibe.toast.success(data.message)"
                class="grid gap-4 md:grid-cols-2 w-full"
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
                            size="sm"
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
                        <vibe:date-time name="due_date" value="2026-12-20" size="sm" />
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
                        <vibe:input.currency name="price" value="250000" currency="IDR" size="sm" />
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
                        <vibe:textarea name="summary" rows="2" auto-resize size="sm" />
                    </x-slot:editor>
                </vibe:editable>
            </vibe:form>
        </vibe:preview>
    </section>

    {{-- 10. Card Demo (REST API) --}}
    <section id="card-demo" class="space-y-4">
        <div class="space-y-1">
            <h2 class="text-xl font-bold text-foreground">{{ __('docs/editable.card_demo.title') }}</h2>
            <p class="text-sm text-muted-foreground">{!! __('docs/editable.card_demo.desc') !!}</p>
        </div>

        <vibe:preview vibe:toc:ignore :title="__('docs/editable.card_demo.preview')">
            <vibe:preview.code>
<\vibe:form :action="route('docs.editable.demo.item', 201)" method="PATCH" on-success="$vibe.toast.success(data.message)" class="w-full max-w-lg">
    @@csrf
    <\vibe:card>
        <\vibe:card.header>
            <\vibe:card.title>
                <\vibe:editable name="title" value="Q4 Product Launch" variant="flush" block />
            </\vibe:card.title>
        </\vibe:card.header>
        <\vibe:card.content class="space-y-3">
            <\vibe:editable type="select" name="status" value="active" :options="['draft' => 'Draft', 'active' => 'Active', 'paused' => 'Paused']" variant="flush" size="sm" />
            <\vibe:editable type="textarea" name="summary" :rows="2" value="Cross-channel campaign assets" variant="flush" size="sm" block />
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
                                size="md"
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
                                size="sm"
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
                                size="sm"
                            >
                                <x-slot:editor>
                                    <vibe:input.currency name="price" value="12500000" size="sm" />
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
                                size="sm"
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
                                size="sm"
                                block
                            />
                        </div>
                    </vibe:card.content>
                </vibe:card>
            </vibe:form>
        </vibe:preview>
    </section>

    {{-- 11. Table Demo (REST API via <vibe:form> per cell) --}}
    <section id="table-demo" class="space-y-4">
        <div class="space-y-1">
            <h2 class="text-xl font-bold text-foreground">{{ __('docs/editable.table_demo.title') }}</h2>
            <p class="text-sm text-muted-foreground">{!! __('docs/editable.table_demo.desc') !!}</p>
        </div>

        <vibe:preview vibe:toc:ignore :title="__('docs/editable.table_demo.preview')">
            <vibe:preview.code>
<\vibe:table>
    <\vibe:table.rows>
        <\vibe:table.row>
            <\vibe:table.cell>
                <\vibe:editable :url="route('docs.editable.demo.item', 301)" name="title" value="Landing Page Hero" variant="flush" size="sm" saved-toast block />
            </\vibe:table.cell>
            <\vibe:table.cell>
                <\vibe:editable :url="route('docs.editable.demo.item', 301)" name="summary" :actions="true" value="Explicit Check & X buttons" variant="flush" size="sm" saved-toast block />
            </\vibe:table.cell>
            <\vibe:table.cell>
                <\vibe:editable :url="route('docs.editable.demo.item', 301)" type="select" name="status" :options="['draft' => 'Draft', 'active' => 'Active', 'paused' => 'Paused']" value="active" variant="flush" size="sm" saved-toast />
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
                                        size="sm"
                                        :saved-toast="true"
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
                                        size="sm"
                                        :saved-toast="true"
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
                                        size="sm"
                                        :saved-toast="true"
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
                                        size="sm"
                                        :saved-toast="true"
                                    />
                                </vibe:table.cell>
                            </vibe:table.row>
                        @endforeach
                    </vibe:table.rows>
                </vibe:table>
            </div>
        </vibe:preview>
    </section>

    {{-- 12. Live Interactive DataTable --}}
    <section id="datatable-demo" class="space-y-4">
        <div class="space-y-1">
            <h2 class="text-xl font-bold text-foreground">{{ __('docs/editable.datatable_guide.title') }}</h2>
            <p class="text-sm text-muted-foreground">{!! __('docs/editable.datatable_guide.desc') !!}</p>
        </div>

        @php
            $datatableSnippet = <<<'BLADE'
            {{-- 1. Render via <vibe:datatable> tag helper --}}
            <vibe:datatable :component="\App\Livewire\DemoEditableTable::class" />

            {{-- Or using Livewire component tag --}}
            <livewire:demo-editable-table />
            BLADE;
        @endphp

        <vibe:preview vibe:toc:ignore :title="__('docs/editable.datatable_guide.preview')">
            <vibe:preview.code language="blade" title="resources/views/users/index.blade.php" :code="$datatableSnippet"></vibe:preview.code>
            <vibe:preview.code language="php" title="app/Livewire/DemoEditableTable.php" :code="$datatableClassCode"></vibe:preview.code>
            <div class="w-full">
                <vibe:datatable :component="\App\Livewire\DemoEditableTable::class" />
            </div>
        </vibe:preview>
    </section>

    {{-- 13. Local Form Mode --}}
    <section id="local-form" class="space-y-4">
        <div class="space-y-1">
            <h2 class="text-xl font-bold text-foreground">{{ __('docs/editable.local_form.title') }}</h2>
            <p class="text-sm text-muted-foreground">{!! __('docs/editable.local_form.desc') !!}</p>
        </div>

        <vibe:preview vibe:toc:ignore :title="__('docs/editable.local_form.preview')">
            <vibe:preview.code>
<\vibe:form :action="route('docs.editable.demo.profile')" method="PATCH" on-success="$vibe.toast.success(data.message)" class="flex flex-wrap items-center gap-3">
    @@csrf
    <\vibe:editable name="display_name" value="Editable Inside Batch Form" variant="outline" />
    <\vibe:button type="submit" size="sm">Submit Form</\vibe:button>
</\vibe:form>
            </vibe:preview.code>
            <vibe:form
                :action="route('docs.editable.demo.profile')"
                method="PATCH"
                on-success="$vibe.toast.success(data.message)"
                class="flex flex-wrap items-center gap-3 w-full"
                novalidate
            >
                @csrf
                <vibe:editable id="local-form-demo" name="display_name" value="Edit locally, submit with button" variant="outline" />
                <vibe:button type="submit" size="sm">Save Batch Form</vibe:button>
            </vibe:form>
        </vibe:preview>
    </section>

    {{-- 14. DOM Events & Programmatic JS API --}}
    <section id="events-api" class="space-y-4">
        <div class="space-y-1">
            <h2 class="text-xl font-bold text-foreground">{{ __('docs/editable.events_api.title') }}</h2>
            <p class="text-sm text-muted-foreground">{!! __('docs/editable.events_api.desc') !!}</p>
        </div>

        <vibe:preview vibe:toc:ignore :title="__('docs/editable.events_api.preview')">
            <vibe:preview.code>
<div
    x-data="{ lastEvent: null }"
    @vibe:editable:edit="lastEvent = { event: 'edit', ...$event.detail }"
    @vibe:editable:saved="lastEvent = { event: 'saved', ...$event.detail }"
    @vibe:editable:cancel="lastEvent = { event: 'cancel', ...$event.detail }"
>
    <\vibe:editable id="programmatic-editable" name="note" value="Driven via VibeEditable API" variant="outline" />

    <div class="flex gap-2 mt-3">
        <\vibe:button size="xs" variant="secondary" @click="window.VibeEditable?.open(document.getElementById('programmatic-editable'))">open()</\vibe:button>
        <\vibe:button size="xs" variant="primary" @mousedown.prevent @click="window.VibeEditable?.save()">save()</\vibe:button>
        <\vibe:button size="xs" variant="ghost" @mousedown.prevent @click="window.VibeEditable?.cancel()">cancel()</\vibe:button>
    </div>
</div>
            </vibe:preview.code>
            <div
                x-data="{ lastEvent: null }"
                @vibe:editable:edit="lastEvent = { event: 'vibe:editable:edit', id: $event.detail?.id, value: $event.detail?.value }"
                @vibe:editable:saved="lastEvent = { event: 'vibe:editable:saved', id: $event.detail?.id, value: $event.detail?.value }"
                @vibe:editable:cancel="lastEvent = { event: 'vibe:editable:cancel', id: $event.detail?.id, value: $event.detail?.value }"
                @vibe:editable:error="lastEvent = { event: 'vibe:editable:error', id: $event.detail?.id, message: $event.detail?.message }"
                class="w-full space-y-3"
            >
                <div class="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-border bg-muted/40 px-3 py-2 text-xs font-mono text-muted-foreground">
                    <span>{{ __('docs/editable.events_api.last_event') }}:</span>
                    <span class="truncate" x-text="lastEvent ? JSON.stringify(lastEvent) : '{{ __('docs/editable.events_api.waiting') }}'">{{ __('docs/editable.events_api.waiting') }}</span>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <vibe:editable id="programmatic-editable-demo" name="programmatic_note" value="Driven via window.VibeEditable" variant="outline" />

                    <div class="flex flex-wrap items-center gap-1.5">
                        <vibe:button type="button" size="xs" variant="secondary" class="rounded-full" @click="window.VibeEditable?.open(document.getElementById('programmatic-editable-demo'))">
                            {{ __('docs/editable.events_api.btn_open') }}
                        </vibe:button>
                        <vibe:button type="button" size="xs" variant="primary" class="rounded-full" @mousedown.prevent @click="window.VibeEditable?.save()">
                            {{ __('docs/editable.events_api.btn_save') }}
                        </vibe:button>
                        <vibe:button type="button" size="xs" variant="ghost" class="rounded-full" @mousedown.prevent @click="window.VibeEditable?.cancel()">
                            {{ __('docs/editable.events_api.btn_cancel') }}
                        </vibe:button>
                    </div>
                </div>
            </div>
        </vibe:preview>
    </section>

    {{-- 15. Complete API Reference --}}
    <section id="props-reference" class="space-y-6">
        <div class="space-y-1">
            <h2 class="text-xl font-bold text-foreground">{{ __('docs/editable.props.title') }}</h2>
            <p class="text-sm text-muted-foreground">{!! __('docs/editable.props.desc') !!}</p>
        </div>

        <h3 class="text-sm font-semibold text-foreground">{{ __('docs/editable.props.core_title') }}</h3>
        <x-docs.ui.props-table :items="[
            ['id', 'string|null', 'auto', __('docs/editable.props_items.id')],
            ['name', 'string', '\'value\'', __('docs/editable.props_items.name')],
            ['value', 'string|int|array|null', 'null', __('docs/editable.props_items.value')],
            ['displayValue', 'string|null', 'null', __('docs/editable.props_items.displayValue')],
            ['type', 'string', '\'text\'', __('docs/editable.props_items.type')],
            ['options', 'array', '[]', __('docs/editable.props_items.options')],
            ['searchable', 'bool', 'false', __('docs/editable.props_items.searchable')],
            ['clearable', 'bool', 'false', __('docs/editable.props_items.clearable')],
            ['native', 'bool', 'false', __('docs/editable.props_items.native')],
            ['label', 'string|null', 'null', __('docs/editable.props_items.label')],
            ['description', 'string|null', 'null', __('docs/editable.props_items.description')],
            ['placeholder', 'string|null', 'null', __('docs/editable.props_items.placeholder')],
            ['emptyText', 'string|null', 'localized', __('docs/editable.props_items.emptyText')],
            ['variant', '\'ghost\'|\'outline\'|\'underline\'|\'flush\'', '\'ghost\'', __('docs/editable.props_items.variant')],
            ['size', '\'xs\'|\'sm\'|\'md\'|\'lg\'|\'xl\'', '\'md\'', __('docs/editable.props_items.size')],
            ['trigger', '\'click\'|\'dblclick\'|\'button\'', '\'click\'', __('docs/editable.props_items.trigger')],
            ['icon', 'slot|Htmlable|null', 'null', __('docs/editable.props_items.icon')],
            ['showEditIcon', 'bool|\'hover\'', 'true', __('docs/editable.props_items.showEditIcon')],
            ['block', 'bool', 'false', __('docs/editable.props_items.block')],
            ['wrapperClass', 'string|null', 'null', __('docs/editable.props_items.wrapperClass')],
        ]" />

        <h3 class="text-sm font-semibold text-foreground pt-2">{{ __('docs/editable.props.behavior_title') }}</h3>
        <x-docs.ui.props-table :items="[
            ['actions', 'bool', 'false', __('docs/editable.props_items.actions')],
            ['actionLayout', '\'auto\'|\'inline\'|\'below\'', '\'auto\'', __('docs/editable.props_items.actionLayout')],
            ['editLabel / saveLabel / cancelLabel', 'string|null', 'localized', __('docs/editable.props_items.editLabel') . ' / ' . __('docs/editable.props_items.saveLabel') . ' / ' . __('docs/editable.props_items.cancelLabel')],
            ['saveOnBlur', 'bool|\'auto\'', '\'auto\'', __('docs/editable.props_items.saveOnBlur')],
            ['saveOnChange', 'bool|\'auto\'', '\'auto\'', __('docs/editable.props_items.saveOnChange')],
            ['submitOnEnter', 'bool', 'true', __('docs/editable.props_items.submitOnEnter')],
            ['autoResize', 'bool', 'true', __('docs/editable.props_items.autoResize')],
            ['rows', 'int', '3', __('docs/editable.props_items.rows')],
            ['disabled / readonly / required', 'bool', 'false', __('docs/editable.props_items.disabled_group')],
            ['error / errorName', 'string|bool|null', 'null', __('docs/editable.props_items.error_group')],
            ['savedToast', 'bool|string', 'false', __('docs/editable.props_items.savedToast')],
        ]" />

        <h3 class="text-sm font-semibold text-foreground pt-2">{{ __('docs/editable.props.backend_title') }}</h3>
        <x-docs.ui.props-table :items="[
            ['url', 'string|null', 'null', __('docs/editable.props_items.url')],
            ['method', 'string', '\'PATCH\'', __('docs/editable.props_items.method')],
            ['wireSave', 'string|null', 'null', __('docs/editable.props_items.wireSave')],
            ['wireParams', 'array', '[]', __('docs/editable.props_items.wireParams')],
        ]" />

        <h3 class="text-sm font-semibold text-foreground pt-2">{{ __('docs/editable.props.slots_title') }}</h3>
        <x-docs.ui.props-table mode="slots" :items="[
            ['display', __('docs/editable.slots_items.display')],
            ['editor', __('docs/editable.slots_items.editor')],
            ['icon', __('docs/editable.slots_items.icon')],
            ['prefix', __('docs/editable.slots_items.prefix')],
            ['suffix', __('docs/editable.slots_items.suffix')],
        ]" />

        <h3 class="text-sm font-semibold text-foreground pt-2">{{ __('docs/editable.props.events_title') }}</h3>
        <x-docs.ui.props-table mode="events" :items="[
            ['vibe:editable:edit', '{ id, name, value }', __('docs/editable.events_items.edit')],
            ['vibe:editable:save', '{ id, name, value, previousValue }', __('docs/editable.events_items.save')],
            ['vibe:editable:saved / editable-saved', '{ id, name, value, display, data, response }', __('docs/editable.events_items.saved')],
            ['vibe:editable:cancel', '{ id, value }', __('docs/editable.events_items.cancel')],
            ['vibe:editable:error / editable-error', '{ id, name, message, error, response }', __('docs/editable.events_items.error')],
        ]" />

        <h3 class="text-sm font-semibold text-foreground pt-2">{{ __('docs/editable.props.methods_title') }}</h3>
        <x-docs.ui.props-table mode="events" :headers="__('docs/editable.props.method_headers')" :items="[
            ['VibeEditable.open(host)', '(HTMLElement) => session|null', __('docs/editable.methods_items.open')],
            ['VibeEditable.save(session?, opts?)', '(Session?, { fromBlur? }) => Promise<void>', __('docs/editable.methods_items.save')],
            ['VibeEditable.cancel(session?, opts?)', '(Session?, { restoreFocus? }) => void', __('docs/editable.methods_items.cancel')],
            ['VibeEditable.getActiveSession()', '() => Session|null', __('docs/editable.methods_items.getActiveSession')],
            ['VibeEditable.syncWireModels()', '() => void', __('docs/editable.methods_items.syncWireModels')],
            ['VibeEditable.destroy()', '() => void', __('docs/editable.methods_items.destroy')],
        ]" />
    </section>
</x-docs.ui.page>
