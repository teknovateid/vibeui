<?php

declare(strict_types=1);

use App\Livewire\DemoEditable;
use App\Livewire\DemoEditableTable;
use App\Models\User;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Livewire\Livewire;
use Teknovate\VibeUi\DataTable\EditableColumn;
use Teknovate\VibeUi\DataTable\VibeDataTableComponent;
use Teknovate\VibeUi\Mcp\Registry\VibeMetadataRegistry;
use Teknovate\VibeUi\Support\AssetPublisher;

test('vibe:editable emits ultra-light zero-idle-dom markup with prefixed classes and accessible trigger', function () {
    $html = Blade::render('<vibe:editable id="cell-title" name="title" value="Hello World" variant="flush" size="sm" />');

    expect($html)
        ->toContain('id="cell-title"')
        ->toContain('vibe:editable')
        ->toContain('vibe:editable:mode="form"')
        ->toContain('vibe-editable')
        ->toContain('vibe-editable-trigger')
        ->toContain('vibe-editable-text')
        ->toContain('type="button"')
        ->toContain('aria-expanded="false"')
        ->not->toContain('M21.174 6.812')
        ->not->toContain('vibe-editable-icon')
        ->not->toContain('<svg')
        ->toContain('Hello World')
        ->toContain('<input type="hidden" name="title" value="Hello World" class="vibe-editable-input-hidden"')
        ->not->toContain('x-data=')
        ->not->toContain('<input type="text"')
        ->not->toContain('<select')
        ->not->toContain('<textarea')
        ->not->toContain('<form');

    $defaultHtml = Blade::render('<vibe:editable id="no-btn" name="title" value="Clean Mode" />');
    expect($defaultHtml)
        ->not->toContain('vibe:editable:actions="false"')
        ->not->toContain('vibe:editable:actions="true"')
        ->toContain('vibe:editable:save-on-blur="true"')
        ->not->toContain('vibe:editable:submit-on-enter="false"');

    $explicitBtnsHtml = Blade::render('<vibe:editable id="with-btn" name="title" :actions="true" value="Buttons Mode" />');
    expect($explicitBtnsHtml)
        ->toContain('vibe:editable:actions="true"')
        ->not->toContain('vibe:editable:save-on-blur="true"');

    $textareaNoEnterHtml = Blade::render('<vibe:editable type="textarea" :submit-on-enter="false" value="Line 1" />');
    expect($textareaNoEnterHtml)
        ->toContain('vibe:editable:type="textarea"')
        ->toContain('vibe:editable:submit-on-enter="false"');
});

test('vibe:editable composes cleanly with vibe:form without duplicate HTTP attributes and keeps slotted Vibe widgets inert when idle', function () {
    $formComposedHtml = Blade::render(<<<'BLADE'
        <vibe:form action="/api/profile" method="PATCH">
            @csrf
            <vibe:editable name="email" value="user@vibe.test" />
        </vibe:form>
    BLADE);
    expect($formComposedHtml)
        ->toContain('action="/api/profile"')
        ->toContain('class="vibe-form')
        ->toContain('vibe:editable:mode="form"')
        ->toContain('vibe-editable-input-hidden')
        ->not->toContain('vibe:editable:url=');

    $hybridApiHtml = Blade::render('<vibe:editable name="title" url="/api/items/301" method="PUT" variant="flush" size="sm" saved-toast />');
    expect($hybridApiHtml)
        ->toContain('vibe:editable:mode="api"')
        ->toContain('vibe:editable:url="/api/items/301"')
        ->toContain('vibe:editable:method="PUT"')
        ->not->toContain('vibe-editable-input-hidden')
        ->not->toContain('vibe:editable:payload=')
        ->not->toContain('vibe:editable:headers=');

    $lwModelHtml = Blade::render('<vibe:editable wire:model="profile.name" :value="$name" />', ['name' => 'Raka']);
    expect($lwModelHtml)
        ->toContain('vibe:editable:mode="livewire"')
        ->toContain('vibe:editable:wire-model="profile.name"')
        ->not->toContain('wire:model=')
        ->not->toContain('vibe-editable-input-hidden');

    $lwSaveHtml = Blade::render('<vibe:editable :value="$row->title" wire-save="updateRow" :wire-params="[$row->id]" />', [
        'row' => (object) ['id' => 42, 'title' => 'Row Title'],
    ]);
    expect($lwSaveHtml)
        ->toContain('vibe:editable:mode="livewire"')
        ->toContain('vibe:editable:wire-save="updateRow"')
        ->toContain('vibe:editable:wire-params="[42]"');

    $slottedHtml = Blade::render(<<<'BLADE'
        <vibe:editable name="status" value="active" display-value="Active" :save-on-change="true">
            <x-slot:display><vibe:badge variant="success">Active</vibe:badge></x-slot:display>
            <x-slot:editor><vibe:select name="status" :options="['active' => 'Active', 'paused' => 'Paused']" value="active" /></x-slot:editor>
        </vibe:editable>
    BLADE);
    expect($slottedHtml)
        ->toContain('<template class="vibe-editable-editor-template">')
        ->toContain('vibe:editable:save-on-change="true"')
        ->toContain('vibe-badge');

    // Built-in type="select", type="date", and type="textarea" automatically mount Vibe widgets in inert <template>
    $autoSelectHtml = Blade::render('<vibe:editable type="select" name="role" :options="[\'admin\' => \'Admin\', \'viewer\' => \'Viewer\']" value="admin" :actions="false" />');
    expect($autoSelectHtml)
        ->toContain('<template class="vibe-editable-editor-template">')
        ->toContain('vibe-select')
        ->toContain('vibe:editable:save-on-change="true"')
        ->toContain('Admin');

    $autoDateHtml = Blade::render('<vibe:editable type="date" name="due_at" value="2026-12-03" />');
    expect($autoDateHtml)
        ->toContain('<template class="vibe-editable-editor-template">')
        ->toContain('vibe-date-time');

    $nativeSelectHtml = Blade::render('<vibe:editable type="select" :native="true" name="role" :options="[\'admin\' => \'Admin\']" value="admin" />');
    expect($nativeSelectHtml)
        ->not->toContain('<template class="vibe-editable-editor-template">');

    // Dedicated button trigger separates text/display from clickable edit button (text fallback unless <x-slot:icon> given)
    $btnTriggerHtml = Blade::render('<vibe:editable trigger="button" value="Selectable Title" />');
    expect($btnTriggerHtml)
        ->toContain('vibe-editable-display-wrap')
        ->toContain('<button')
        ->toContain('vibe-editable-trigger')
        ->toContain('>Edit<')
        ->not->toContain('<svg')
        ->not->toContain('vibe-editable-icon');

    // Developer-provided <x-slot:icon> renders custom icon in click or button trigger modes
    $customIconHtml = Blade::render(<<<'BLADE'
        <vibe:editable value="Active">
            <x-slot:icon><svg data-custom-edit-icon="true" viewBox="0 0 24 24"><path d="M5 12h14" /></svg></x-slot:icon>
        </vibe:editable>
    BLADE);
    expect($customIconHtml)
        ->toContain('vibe-editable-icon')
        ->toContain('data-custom-edit-icon="true"')
        ->not->toContain('opacity-0');

    $hoverCustomIconHtml = Blade::render(<<<'BLADE'
        <vibe:editable show-edit-icon="hover" value="Hover Icon">
            <x-slot:icon><svg data-hover-icon="true" viewBox="0 0 24 24"><path d="M5 12h14" /></svg></x-slot:icon>
        </vibe:editable>
    BLADE);
    expect($hoverCustomIconHtml)
        ->toContain('data-hover-icon="true"')
        ->toContain('opacity-0 group-hover/editable:opacity-75');

    $btnCustomIconHtml = Blade::render(<<<'BLADE'
        <vibe:editable trigger="button" value="Button Icon">
            <x-slot:icon><svg data-btn-custom-icon="true" viewBox="0 0 24 24"><path d="M5 12h14" /></svg></x-slot:icon>
        </vibe:editable>
    BLADE);
    expect($btnCustomIconHtml)
        ->toContain('vibe-editable-icon')
        ->toContain('data-btn-custom-icon="true"')
        ->not->toContain('>Edit<');
});

test('vibe:editable renders cleanly inside vibe:table, vibe:card, and dynamic datatable HTML', function () {
    $tableHtml = Blade::render(<<<'BLADE'
        <vibe:card>
            <vibe:card.title>
                <vibe:editable value="Quarterly Report" variant="flush" block />
            </vibe:card.title>
            <vibe:card.content>
                <vibe:table>
                    <vibe:table.rows>
                        <vibe:table.row>
                            <vibe:table.cell>
                                <vibe:editable value="Cell Item" wire-save="saveCell" :wire-params="[7]" variant="flush" size="sm" />
                            </vibe:table.cell>
                        </vibe:table.row>
                    </vibe:table.rows>
                </vibe:table>
            </vibe:card.content>
        </vibe:card>
    BLADE);

    expect($tableHtml)
        ->toContain('vibe-card')
        ->toContain('vibe-table-cell')
        ->toContain('vibe-editable')
        ->toContain('Cell Item');
});

test('DemoEditable Livewire component supports wire:model updates, row wireSave calls, and Laravel validation', function () {
    Livewire::test(DemoEditable::class)
        ->set('projectTitle', 'New Verified Title')
        ->assertHasNoErrors('projectTitle')
        ->assertSet('projectTitle', 'New Verified Title')
        ->set('projectTitle', 'No')
        ->assertHasErrors(['projectTitle' => 'min'])
        ->call('updateMember', 1, 'name', 'Siti Rahma')
        ->assertHasNoErrors('name')
        ->call('updateMember', 1, 'budget', '3500000')
        ->assertHasNoErrors('budget')
        ->call('updateMember', 1, 'name', 'X')
        ->assertHasErrors(['name' => 'min'])
        ->call('updateMember', 1, 'is_admin', true)
        ->assertHasErrors(['is_admin']);
});

test('DemoEditableTable DataTable renders buttonless editable cells and handles Livewire updates and validation', function () {
    $component = Livewire::test(DemoEditableTable::class)
        ->assertStatus(200)
        ->assertSee('vibe-datatable-root', false)
        ->assertSee('>Name<', false)
        ->assertSee('>Email<', false)
        ->assertSee('>Role<', false);

    $user = User::query()->select(['id'])->first();
    if ($user) {
        $component
            ->assertSee("dt-editable-name-{$user->id}", false)
            ->assertSee("dt-editable-email-{$user->id}", false)
            ->assertSee("dt-editable-role-{$user->id}", false)
            ->assertDontSee('vibe:editable:actions="true"', false)
            ->assertSee('vibe-select', false)
            ->call('updateCell', $user->id, 'name', 'DataTable Updated')
            ->assertHasNoErrors('name')
            ->assertSee('DataTable Updated', false)
            ->call('updateCell', $user->id, 'email', 'updated@vibeui.test')
            ->assertHasNoErrors('email')
            ->call('updateCell', $user->id, 'role', 'editor')
            ->assertHasNoErrors('role')
            ->call('updateCell', $user->id, 'name', 'No')
            ->assertHasErrors(['name' => 'min'])
            ->call('updateCell', $user->id, 'email', 'invalid-email')
            ->assertHasErrors(['email' => 'email'])
            ->call('updateCell', $user->id, 'is_admin', true)
            ->assertHasErrors(['is_admin']);
    }
});

test('EditableColumn renders Livewire and REST inline cells natively without format or label boilerplate', function () {
    $row = new User(['name' => 'Sari Dewi', 'email' => 'sari@vibeui.test']);
    $row->id = 42;
    $row->exists = true;

    $dbColumn = EditableColumn::make('Name', 'name')
        ->sortable()
        ->searchable()
        ->block();

    expect($dbColumn->isLabel())->toBeFalse()
        ->and($dbColumn->isSortable())->toBeTrue()
        ->and($dbColumn->isSearchable())->toBeTrue()
        ->and($dbColumn->isHtml())->toBeTrue();

    $dbHtml = (string) $dbColumn->renderContents($row);
    expect($dbHtml)
        ->toContain('id="dt-editable-name-42"')
        ->toContain('vibe:editable:mode="livewire"')
        ->toContain('vibe:editable:wire-save="updateCell"')
        ->toContain('vibe:editable:wire-params="[42,&quot;name&quot;]"')
        ->toContain('vibe:editable:value="Sari Dewi"')
        ->toContain('flex flex-col w-full');

    $virtualSelect = EditableColumn::make('Role')
        ->select(['admin' => 'Admin', 'editor' => 'Editor'], searchable: true)
        ->valueUsing(fn () => 'editor')
        ->savedToast();

    expect($virtualSelect->isLabel())->toBeTrue();

    $selectHtml = (string) $virtualSelect->renderContents($row);
    expect($selectHtml)
        ->toContain('id="dt-editable-role-42"')
        ->toContain('vibe:editable:mode="livewire"')
        ->toContain('vibe:editable:type="select"')
        ->toContain('x-ref="searchInput"')
        ->toContain('vibe:editable:saved-toast="true"')
        ->toContain('vibe-select')
        ->toContain('Editor');

    $restColumn = EditableColumn::make('Email', 'email')
        ->type('email')
        ->url(fn ($r) => "/api/users/{$r->id}", 'PUT')
        ->displayUsing(fn ($val) => "Mail: {$val}");

    $restHtml = (string) $restColumn->renderContents($row);
    expect($restHtml)
        ->toContain('id="dt-editable-email-42"')
        ->toContain('vibe:editable:mode="api"')
        ->toContain('vibe:editable:url="/api/users/42"')
        ->toContain('vibe:editable:method="PUT"')
        ->toContain('Mail: sari@vibeui.test')
        ->toContain('px-1.5 hover:bg-muted/60 rounded-md')
        ->not->toContain(' px-2 ')
        ->not->toContain('vibe:editable:wire-save=');

    expect(fn () => EditableColumn::make('Name', 'name')->url('/api/users', 'TRACE'))
        ->toThrow(InvalidArgumentException::class);

    expect(fn () => EditableColumn::make('Name', 'name')->url('javascript:alert(1)')->renderContents($row))
        ->toThrow(InvalidArgumentException::class);

    $helperMethod = new ReflectionMethod(VibeDataTableComponent::class, 'editableColumn');
    $table = new class extends VibeDataTableComponent
    {
        public function builder(): \Illuminate\Database\Eloquent\Builder
        {
            return User::query();
        }

        public function columns(): array
        {
            return [$this->editableColumn('Name', 'name')];
        }
    };
    expect($helperMethod->invoke($table, 'Name', 'name'))->toBeInstanceOf(EditableColumn::class);
});

test('docs editable REST API PATCH endpoints return 200 JSON updates and 422 validation errors', function () {
    $this->patchJson(route('docs.editable.demo.profile'), ['display_name' => 'Budi Cahyono'])
        ->assertOk()
        ->assertJson([
            'success' => true,
            'field' => 'display_name',
            'value' => 'Budi Cahyono',
        ]);

    $this->patchJson(route('docs.editable.demo.profile'), ['email' => 'not-an-email'])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['email']);

    $this->patchJson(route('docs.editable.demo.profile'), [])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['field']);

    $this->patchJson(route('docs.editable.demo.item', 101), ['evil_field' => 'x', 'value' => '<script>'])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['field']);

    $this->patchJson(route('docs.editable.demo.item', 101), ['price' => 450000])
        ->assertOk()
        ->assertJson([
            'success' => true,
            'field' => 'price',
            'value' => 450000,
            'display' => 'Rp 450.000',
            'displays' => ['price' => 'Rp 450.000'],
        ]);

    // Multi-field <vibe:form> card PATCH payload returns displays map cleanly
    $this->patchJson(route('docs.editable.demo.item', 201), [
        'title' => 'Updated Launch',
        'status' => 'paused',
        'price' => 500000,
    ])->assertOk()
        ->assertJson([
            'success' => true,
            'displays' => [
                'title' => 'Updated Launch',
                'status' => 'Paused',
                'price' => 'Rp 500.000',
            ],
        ]);

    $this->patchJson(route('docs.editable.demo.item', 101), ['price' => 100])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['price']);
});

test('vibe:editable asset publishing, MCP metadata discovery, and EN/ID docs pages work cleanly', function () {
    expect(AssetPublisher::COMPONENT_ASSET_MAP)->toHaveKey('editable')
        ->and(AssetPublisher::COMPONENT_ASSET_MAP['editable']['js'] ?? [])->toContain('editable.js');

    $registry = app(VibeMetadataRegistry::class);
    $entry = $registry->components->get('vibe:editable');
    expect($entry)->not->toBeNull()
        ->and($entry['tag'])->toBe('vibe:editable')
        ->and($entry['category'])->toBe('Forms & Inputs')
        ->and(array_column($entry['props'], 'name'))->toContain('value', 'displayValue', 'url', 'method', 'wireSave', 'saveOnChange', 'icon', 'actions')
        ->not->toContain('payload', 'headers', 'beforeRequest', 'responseKey');

    $vibeCss = file_get_contents(resource_path('css/vibe/vibe.css'));
    expect($vibeCss)
        ->toContain('.vibe-editable.is-editing > .vibe-editable-trigger')
        ->toContain('.vibe-editable.is-editing > .vibe-editable-display-wrap');

    $inlineTextHtml = Blade::render('<vibe:editable variant="flush" value="Active" />');
    expect($inlineTextHtml)
        ->toContain('whitespace-nowrap')
        ->not->toContain('-mx-1');

    foreach (['en', 'id'] as $locale) {
        $this->withSession(['locale' => $locale])
            ->get(route('docs.editable.index'))
            ->assertOk()
            ->assertDontSee('&amp;lt;vibe:', false)
            ->assertDontSee('&lt;input type=&quot;hidden&quot; name=&quot;_token&quot;', false)
            ->assertSee('@csrf', false)
            ->assertSee('vibe:editable:mode="api"', false)
            ->assertSee('vibe-editable', false)
            ->assertSee('id="labels-slots"', false)
            ->assertSee('id="keyboard-errors"', false)
            ->assertSee('id="backend-controller"', false)
            ->assertSee('id="card-demo"', false)
            ->assertSee('id="table-demo"', false)
            ->assertSee('id="datatable-demo"', false)
            ->assertSee('id="events-api"', false)
            ->assertSee('id="props-reference"', false)
            ->assertSee('EditableController', false)
            ->assertSee('updateProfile', false)
            ->assertSee('updateItem', false)
            ->assertSee('VibeEditable.open', false)
            ->assertSee('vibe:editable:saved', false)
            ->assertSee('vibe-datatable-root', false)
            ->assertSee('EditableColumn::make', false)
            ->assertSee('resources/views/users/index.blade.php', false)
            ->assertSee('app/Livewire/DemoEditableTable.php', false)
            ->assertSee('dt-editable-email-', false)
            ->assertSee('card-demo-title', false)
            ->assertSee('table-demo-title-301', false);
    }
});

test('editable.js and core.js pass Node syntax checks and handle IME guard, REST PATCH, error 422, and widget adapters', function () {
    $nvmNode = glob('/home/fahril/.nvm/versions/node/*/bin/node');
    $nodeBin = $nvmNode ? end($nvmNode) : trim((string) shell_exec('command -v node || echo ""'));
    expect($nodeBin)->not->toBe('');

    foreach (['core.js', 'form.js', 'editable.js'] as $file) {
        $checkCmd = escapeshellarg($nodeBin) . ' --check ' . escapeshellarg(resource_path("js/vibe/{$file}")) . ' 2>&1';
        exec($checkCmd, $checkOut, $checkCode);
        expect($checkCode)->toBe(0, "Node syntax check failed for {$file}: " . implode("\n", $checkOut));
    }

    $script = <<<'JS'
import assert from 'node:assert/strict';
import { pathToFileURL } from 'node:url';

function makeClassList(el) {
    const set = new Set();
    return {
        add: (...c) => c.forEach((x) => x.split(/\s+/).filter(Boolean).forEach((t) => set.add(t))),
        remove: (...c) => c.forEach((x) => x.split(/\s+/).filter(Boolean).forEach((t) => set.delete(t))),
        toggle: (c, force) => force === undefined ? (set.has(c) ? set.delete(c) : set.add(c)) : (force ? set.add(c) : set.delete(c)),
        contains: (c) => set.has(c),
        toArray: () => Array.from(set),
    };
}

function makeEl(tag, ns = null) {
    const attrs = new Map();
    const listeners = new Map();
    const el = {
        tagName: tag.toUpperCase(),
        nodeType: 1,
        namespaceURI: ns,
        attrs,
        children: [],
        parentNode: null,
        style: {},
        value: '',
        textContent: '',
        id: '',
        type: tag === 'input' ? 'text' : '',
        disabled: false,
        required: false,
        rows: 3,
        scrollHeight: 40,
        classList: null,
        set className(v) { this.classList = makeClassList(this); this.classList.add(v); },
        get className() { return this.classList ? this.classList.toArray().join(' ') : ''; },
        setAttribute(k, v) { attrs.set(k, String(v)); if (k === 'id') this.id = String(v); if (k === 'type') this.type = String(v); },
        getAttribute(k) { return attrs.has(k) ? attrs.get(k) : null; },
        hasAttribute(k) { return attrs.has(k); },
        removeAttribute(k) { attrs.delete(k); },
        appendChild(child) {
            if (child.tagName === '#fragment') {
                child.children.forEach((c) => el.appendChild(c));
                return child;
            }
            child.parentNode = el;
            el.children.push(child);
            return child;
        },
        prepend(child) { child.parentNode = el; el.children.unshift(child); },
        insertBefore(node, ref) {
            node.parentNode = el;
            const i = el.children.indexOf(ref);
            if (i === -1) el.children.push(node); else el.children.splice(i, 0, node);
        },
        remove() {
            if (el.parentNode) {
                el.parentNode.children = el.parentNode.children.filter((c) => c !== el);
                el.parentNode = null;
            }
        },
        addEventListener(evt, fn) {
            if (!listeners.has(evt)) listeners.set(evt, []);
            listeners.get(evt).push(fn);
        },
        removeEventListener(evt, fn) {
            if (!listeners.has(evt)) return;
            listeners.set(evt, listeners.get(evt).filter((x) => x !== fn));
        },
        dispatchEvent(evt) {
            evt.target ??= el;
            let current = el;
            while (current) {
                const fns = [...(current._listeners?.get(evt.type) || [])];
                for (const fn of fns) fn(evt);
                if (!evt.bubbles) break;
                current = current.parentNode;
            }
            if (evt.bubbles && globalThis.document) {
                const docFns = [...(globalThis.document._listeners?.get(evt.type) || [])];
                for (const fn of docFns) fn(evt);
            }
            return !evt.defaultPrevented;
        },
        closest(sel) {
            const tokens = sel.split(',').map((s) => s.trim());
            let cur = el;
            while (cur) {
                if (tokens.some((t) => matchesSimple(cur, t))) return cur;
                cur = cur.parentNode;
            }
            return null;
        },
        querySelector(sel) { return el.querySelectorAll(sel)[0] || null; },
        querySelectorAll(sel) {
            const parts = sel.split(',').map((s) => s.trim());
            const out = [];
            const walk = (node) => {
                for (const c of node.children || []) {
                    if (parts.some((p) => matchScoped(el, c, p))) out.push(c);
                    walk(c);
                }
            };
            walk(el);
            return out;
        },
        focus() {},
        select() {},
        checkValidity() { return true; },
        _listeners: listeners,
    };
    el.classList = makeClassList(el);
    return el;
}

function matchesSimple(el, sel) {
    if (!el || !sel) return false;
    if (sel === 'form.vibe-form') return el.tagName === 'FORM' && el.classList.contains('vibe-form');
    if (sel === 'button[type="submit"]' || sel === 'input[type="submit"]') {
        const t = sel.startsWith('button') ? 'BUTTON' : 'INPUT';
        return el.tagName === t && (el.type === 'submit' || el.getAttribute('type') === 'submit');
    }
    if (sel === 'button:not([type])') {
        return el.tagName === 'BUTTON' && !el.hasAttribute('type');
    }
    if (sel.startsWith('.')) return el.classList.contains(sel.slice(1));
    if (sel === '[vibe\\:editable]') return el.hasAttribute('vibe:editable');
    if (sel === '[vibe\\:select]') return el.hasAttribute('vibe:select');
    if (sel === '[vibe\\:date-time]') return el.hasAttribute('vibe:date-time');
    if (sel === '[vibe\\:form\\:submit]') return el.hasAttribute('vibe:form:submit');
    if (sel === '[wire\\:id]') return el.hasAttribute('wire:id');
    return el.tagName.toLowerCase() === sel.toLowerCase();
}

function matchScoped(root, el, sel) {
    const clean = sel.replace(/^:scope\s*>\s*/, '');
    const isDirect = sel.startsWith(':scope >');
    if (clean.includes(' ')) {
        const [parentSel, childSel] = clean.split(/\s+/);
        if (!matchScoped(root, el, childSel)) return false;
        const ancestor = el.closest(parentSel);
        if (!ancestor) return false;
        return isDirect ? ancestor.parentNode === root : true;
    }
    if (isDirect && el.parentNode !== root) return false;
    if (clean === 'input:not([type="hidden"])') return el.tagName === 'INPUT' && el.type !== 'hidden';
    if (clean === 'input[type="hidden"]:not(.vibe-editable-input-hidden)') return el.tagName === 'INPUT' && el.type === 'hidden' && !el.classList.contains('vibe-editable-input-hidden');
    if (clean.includes('.')) {
        const [tagPart, ...clsParts] = clean.split('.');
        if (tagPart && el.tagName.toLowerCase() !== tagPart.toLowerCase()) return false;
        return clsParts.every((c) => el.classList.contains(c));
    }
    return matchesSimple(el, clean);
}

class FakeEvent {
    constructor(type, opts = {}) { this.type = type; this.bubbles = Boolean(opts.bubbles); this.cancelable = Boolean(opts.cancelable); this.defaultPrevented = false; }
    preventDefault() { if (this.cancelable) this.defaultPrevented = true; }
    stopPropagation() {}
}
class FakeCustomEvent extends FakeEvent {
    constructor(type, opts = {}) { super(type, opts); this.detail = opts.detail; }
}

const body = makeEl('body');
globalThis.Event = FakeEvent;
globalThis.CustomEvent = FakeCustomEvent;
globalThis.requestAnimationFrame = (fn) => fn();
globalThis.CSS = { supports: () => false };
globalThis.window = {
    location: { origin: 'https://vibe.test', href: 'https://vibe.test/docs/editable' },
    VIBE_PREFIX: 'vibe',
    VibeEditableI18n: { empty: 'Click to edit', save: 'Save', cancel: 'Cancel', saving: 'Saving...', saved: 'Saved' },
    addEventListener: () => {},
    dispatchEvent: () => true,
};
const docListeners = new Map();
globalThis.document = {
    readyState: 'complete',
    body,
    elementsById: new Map(),
    _listeners: docListeners,
    getElementById(id) { return this.elementsById.get(id) || null; },
    createElement: (tag) => makeEl(tag),
    createElementNS: (ns, tag) => makeEl(tag, ns),
    querySelector: () => null,
    querySelectorAll: () => [],
    addEventListener(evt, fn) {
        if (!docListeners.has(evt)) docListeners.set(evt, []);
        docListeners.get(evt).push(fn);
    },
    removeEventListener(evt, fn) {
        if (!docListeners.has(evt)) return;
        docListeners.set(evt, docListeners.get(evt).filter((x) => x !== fn));
    },
};

const core = await import(pathToFileURL(process.argv[2]).href);
const parsedField = core.parseHttpError(422, { message: 'Summary error', errors: { email: ['Must be valid email'] } }, {}, 'email');
assert.equal(parsedField.message, 'Must be valid email');

const editableMod = await import(pathToFileURL(process.argv[3]).href);
const { VibeEditable, extractEditorState } = editableMod;

// 1. Test IME guard blocks premature Enter commit, normal Enter commits in local mode
const host = makeEl('span');
host.setAttribute('id', 'ed-1');
host.setAttribute('vibe:editable', '');
host.setAttribute('vibe:editable:mode', 'local');
host.setAttribute('vibe:editable:name', 'title');
host.setAttribute('vibe:editable:value', 'Original');
const trigger = makeEl('button');
trigger.className = 'vibe-editable-trigger';
const textSpan = makeEl('span');
textSpan.className = 'vibe-editable-text';
textSpan.textContent = 'Original';
trigger.appendChild(textSpan);
const hidden = makeEl('input');
hidden.type = 'hidden';
hidden.className = 'vibe-editable-input-hidden';
hidden.value = 'Original';
host.appendChild(trigger);
host.appendChild(hidden);
body.appendChild(host);
globalThis.document.elementsById.set('ed-1', host);

const session = VibeEditable.open(host);
assert.ok(session, 'openSession should activate editor');
assert.equal(session.saveBtn, null, 'Default actions=false must omit Save button');
assert.equal(session.cancelBtn, null, 'Default actions=false must omit Cancel button');
assert.equal(trigger.style.display, 'none', 'Trigger must be hidden via inline display:none while editing');
const input = session.groupEl.querySelector('input:not([type="hidden"])');
input.value = 'Updated Title';

// Composing Enter (keyCode 229) must NOT save
const imeEvt = Object.assign(new FakeEvent('keydown', { bubbles: true, cancelable: true }), { key: 'Enter', isComposing: true, keyCode: 229, target: input });
input.dispatchEvent(imeEvt);
assert.equal(VibeEditable.getActiveSession(), session, 'IME Enter must keep editor open');

// Non-IME Enter commits local update cleanly and tears down editor
const commitEvt = Object.assign(new FakeEvent('keydown', { bubbles: true, cancelable: true }), { key: 'Enter', isComposing: false, keyCode: 13, target: input });
input.dispatchEvent(commitEvt);
await new Promise((r) => setTimeout(r, 20));
assert.equal(VibeEditable.getActiveSession(), null, 'Normal Enter must save & teardown editor');
assert.equal(trigger.style.display, '', 'Trigger display must restore cleanly after save');
assert.equal(hidden.value, 'Updated Title');
assert.equal(textSpan.textContent, 'Updated Title');

// 1b. Test default buttonless mode auto-saves on outside focusout, and opt-in actions="true" mounts Check/X buttons
const btnlessSession = VibeEditable.open(host);
assert.equal(btnlessSession.saveBtn, null, 'Default must omit Save button');
const btnlessInput = btnlessSession.groupEl.querySelector('input:not([type="hidden"])');
btnlessInput.value = 'Buttonless Saved';
btnlessSession.groupEl.dispatchEvent(new FakeEvent('focusout', { bubbles: true }));
await new Promise((r) => setTimeout(r, 120));
assert.equal(VibeEditable.getActiveSession(), null, 'Default buttonless mode must auto-commit on blur');
assert.equal(textSpan.textContent, 'Buttonless Saved');

host.setAttribute('vibe:editable:actions', 'true');
const withBtnSession = VibeEditable.open(host);
assert.ok(withBtnSession.saveBtn && withBtnSession.cancelBtn, 'Explicit actions=true must render Check and X buttons');
VibeEditable.cancel(withBtnSession);
host.removeAttribute('vibe:editable:actions');

// 1c. Test Escape cancels edit mode without saving changes
const escSession = VibeEditable.open(host);
const escInput = escSession.groupEl.querySelector('input:not([type="hidden"])');
escInput.value = 'Should Discard On Esc';
const escEvt = Object.assign(new FakeEvent('keydown', { bubbles: true, cancelable: true }), { key: 'Escape', isComposing: false, keyCode: 27, target: escInput });
escInput.dispatchEvent(escEvt);
assert.equal(VibeEditable.getActiveSession(), null, 'Escape must exit edit mode');
assert.equal(textSpan.textContent, 'Buttonless Saved', 'Escape must discard unsaved draft');

// 1d. Test textarea Enter submits and Shift+Enter keeps editor open for newline
host.setAttribute('vibe:editable:type', 'textarea');
host.setAttribute('vibe:editable:native', 'true');
const taSession = VibeEditable.open(host);
const ta = taSession.groupEl.querySelector('textarea');
assert.ok(ta, 'Textarea editor should mount');
ta.value = 'Line 1\nLine 2';
const shiftEnterEvt = Object.assign(new FakeEvent('keydown', { bubbles: true, cancelable: true }), { key: 'Enter', shiftKey: true, isComposing: false, keyCode: 13, target: ta });
ta.dispatchEvent(shiftEnterEvt);
assert.equal(shiftEnterEvt.defaultPrevented, false, 'Shift+Enter must NOT preventDefault in textarea');
assert.equal(VibeEditable.getActiveSession(), taSession, 'Shift+Enter must keep textarea open for newline');

const taEnterEvt = Object.assign(new FakeEvent('keydown', { bubbles: true, cancelable: true }), { key: 'Enter', shiftKey: false, isComposing: false, keyCode: 13, target: ta });
ta.dispatchEvent(taEnterEvt);
assert.equal(taEnterEvt.defaultPrevented, true, 'Enter must submit textarea');
assert.equal(VibeEditable.getActiveSession(), null, 'Enter must save & close textarea');
assert.equal(textSpan.textContent, 'Line 1\nLine 2');
host.removeAttribute('vibe:editable:type');
host.removeAttribute('vibe:editable:native');

// 1e. Test Hybrid shorthand mode="api" (direct url + method without <vibe:form>)
{
    const apiHost = makeEl('span');
    apiHost.setAttribute('id', 'ed-api');
    apiHost.setAttribute('vibe:editable', '');
    apiHost.setAttribute('vibe:editable:mode', 'api');
    apiHost.setAttribute('vibe:editable:name', 'title');
    apiHost.setAttribute('vibe:editable:value', 'Original Row Title');
    apiHost.setAttribute('vibe:editable:url', 'https://vibe.test/api/items/301');
    apiHost.setAttribute('vibe:editable:method', 'PATCH');
    apiHost.setAttribute('vibe:editable:saved-toast', 'true');
    const apiTrigger = makeEl('button');
    apiTrigger.className = 'vibe-editable-trigger';
    const apiTextSpan = makeEl('span');
    apiTextSpan.className = 'vibe-editable-text';
    apiTextSpan.textContent = 'Original Row Title';
    apiTrigger.appendChild(apiTextSpan);
    apiHost.appendChild(apiTrigger);
    body.appendChild(apiHost);
    globalThis.document.elementsById.set('ed-api', apiHost);

    const prevFetch = globalThis.fetch;
    const prevDispatch = globalThis.window.dispatchEvent;
    const prevDollarVibe = globalThis.window.$vibe;
    const apiRequests = [];
    const apiToasts = [];
    const apiSavedEvents = [];
    apiHost.addEventListener('vibe:editable:saved', (evt) => apiSavedEvents.push(evt.detail));
    globalThis.window.$vibe = { toast: { success: (msg) => apiToasts.push(msg), error: (msg) => apiToasts.push(msg) } };
    globalThis.window.dispatchEvent = (evt) => {
        if (evt?.type === 'vibe-toast' && evt?.detail?.message) apiToasts.push(evt.detail.message);
        return true;
    };
    globalThis.fetch = async (url, init = {}) => {
        apiRequests.push({ url, method: init.method, body: JSON.parse(init.body || '{}') });
        if (init.body && JSON.parse(init.body).title === 'No') {
            return {
                ok: false,
                status: 422,
                headers: { get: () => 'application/json' },
                async json() { return { message: 'Validation failed', errors: { title: ['Title must be at least 3 chars.'] } }; },
            };
        }
        return {
            ok: true,
            status: 200,
            headers: { get: () => 'application/json' },
            async json() { return { value: 'Shipped Row Title', display: 'Shipped Row Title ✨', message: 'Updated via shorthand API' }; },
        };
    };

    const apiSession = VibeEditable.open(apiHost);
    const apiInput = apiSession.groupEl.querySelector('input:not([type="hidden"])');
    apiInput.value = 'No';
    await VibeEditable.save(apiSession);
    assert.ok(VibeEditable.getActiveSession(), 'Hybrid API 422 error must retain active editor');
    assert.equal(apiHost.querySelector('.vibe-editable-error span')?.textContent, 'Title must be at least 3 chars.');

    apiInput.value = 'Shipped Row Title';
    await VibeEditable.save(apiSession);
    assert.equal(VibeEditable.getActiveSession(), null, 'Hybrid API 200 response must save & close editor');
    assert.equal(apiHost.querySelector('.vibe-editable-error'), null, 'Hybrid API 200 must clear validation error');
    assert.equal(apiTextSpan.textContent, 'Shipped Row Title ✨', 'Hybrid API response.display must update idle label');
    assert.deepEqual(apiRequests, [
        { url: 'https://vibe.test/api/items/301', method: 'PATCH', body: { title: 'No' } },
        { url: 'https://vibe.test/api/items/301', method: 'PATCH', body: { title: 'Shipped Row Title' } },
    ]);
    assert.equal(apiSavedEvents.length, 1);
    assert.equal(apiToasts.includes('Updated via shorthand API'), true, 'saved-toast must toast backend rawData.message');

    globalThis.fetch = prevFetch;
    globalThis.window.dispatchEvent = prevDispatch;
    globalThis.window.$vibe = prevDollarVibe;
    apiHost.remove();
}

// 2. Test <vibe:form> composition:
//    (a) Submitless <vibe:form> auto-submits, keeps editor open on 422 field error, commits display on 200 OK
//    (b) Batch <vibe:form> with [type="submit"] syncs hidden input locally without auto-submitting, and maps batch 422/200 events
host.remove();
const vibeForm = makeEl('form');
vibeForm.className = 'vibe-form';
vibeForm.setAttribute('action', 'https://vibe.test/api/profile');
vibeForm.setAttribute('method', 'PATCH');
let formSubmitCalls = 0;
let formShouldFail = true;
vibeForm._x_dataStack = [{
    loading: false,
    showConfirmPasswordModal: false,
    async submit() {
        formSubmitCalls += 1;
        if (formShouldFail) {
            vibeForm.dispatchEvent(new FakeCustomEvent('vibe-error', {
                bubbles: true,
                detail: {
                    form: vibeForm,
                    response: { status: 422 },
                    error: { message: 'Invalid', errors: { email: ['Email format invalid.'] } },
                },
            }));
        } else {
            vibeForm.dispatchEvent(new FakeCustomEvent('vibe-success', {
                bubbles: true,
                detail: {
                    form: vibeForm,
                    response: { status: 200 },
                    data: { success: true, values: { email: 'new@vibe.test' }, displays: { email: 'New Display Email' } },
                },
            }));
        }
    },
}];

host.setAttribute('vibe:editable:mode', 'form');
host.setAttribute('vibe:editable:name', 'email');
host.setAttribute('vibe:editable:value', 'old@vibe.test');
hidden.value = 'old@vibe.test';
textSpan.textContent = 'old@vibe.test';
vibeForm.appendChild(host);
body.appendChild(vibeForm);

const apiSession = VibeEditable.open(host);
const apiInput = apiSession.groupEl.querySelector('input:not([type="hidden"])');
apiInput.value = 'bad';
await VibeEditable.save(apiSession);
assert.equal(formSubmitCalls, 1, 'Submitless <vibe:form> must auto-submit on editable save');
assert.ok(VibeEditable.getActiveSession(), '422 form error must keep editor open');
assert.equal(hidden.value, 'old@vibe.test', 'Failed submit must revert hidden input to previous committed value');
assert.equal(host.querySelector('.vibe-editable-error span')?.textContent, 'Email format invalid.');

formShouldFail = false;
apiInput.value = 'new@vibe.test';
await VibeEditable.save(apiSession);
assert.equal(formSubmitCalls, 2);
assert.equal(VibeEditable.getActiveSession(), null, '200 OK form response must close editor');
assert.equal(hidden.value, 'new@vibe.test');
assert.equal(textSpan.textContent, 'New Display Email');

// 2b. Batch <vibe:form> with submit button updates hidden locally and responds to batch vibe-error/vibe-success
const submitBtn = makeEl('button');
submitBtn.setAttribute('type', 'submit');
vibeForm.appendChild(submitBtn);

const batchSession = VibeEditable.open(host);
const batchInput = batchSession.groupEl.querySelector('input:not([type="hidden"])');
batchInput.value = 'draft@vibe.test';
await VibeEditable.save(batchSession);
assert.equal(formSubmitCalls, 2, 'Batch <vibe:form> with submit button must NOT auto-submit on editable save');
assert.equal(hidden.value, 'draft@vibe.test');
assert.equal(textSpan.textContent, 'draft@vibe.test');

vibeForm.dispatchEvent(new FakeCustomEvent('vibe-error', {
    bubbles: true,
    detail: { form: vibeForm, response: { status: 422 }, error: { errors: { email: ['Domain blocked.'] } } },
}));
assert.equal(host.querySelector('.vibe-editable-error span')?.textContent, 'Domain blocked.');

vibeForm.dispatchEvent(new FakeCustomEvent('vibe-success', {
    bubbles: true,
    detail: { form: vibeForm, response: { status: 200 }, data: { displays: { email: 'Formatted Draft' } } },
}));
assert.equal(host.querySelector('.vibe-editable-error'), null, 'Batch form success must clear field error');
assert.equal(textSpan.textContent, 'Formatted Draft', 'Batch form success displays map must refresh idle label');
submitBtn.remove();
vibeForm.remove();
host.setAttribute('vibe:editable:name', 'title');

// 3. Test Livewire mode wireSave + wireParams & server validation retention
const lwWrapper = makeEl('div');
lwWrapper.setAttribute('wire:id', 'lw-comp-99');
host.remove();
host.setAttribute('vibe:editable:mode', 'livewire');
host.setAttribute('vibe:editable:wire-save', 'updateMember');
host.setAttribute('vibe:editable:wire-params', '[7,"name"]');
host.setAttribute('vibe:editable:name', 'name');
host.setAttribute('vibe:editable:value', 'Old Member');
textSpan.textContent = 'Old Member';
lwWrapper.appendChild(host);
body.appendChild(lwWrapper);

const lwCalls = [];
const fakeWire = {
    __instance: { snapshot: { memo: { errors: {} } } },
    async call(method, ...args) {
        lwCalls.push([method, ...args]);
        if (args[2] === 'No') {
            this.__instance.snapshot.memo.errors = { name: ['Name must be at least 3 chars.'] };
        } else {
            this.__instance.snapshot.memo.errors = {};
        }
    },
};
globalThis.window.Livewire = { find: (id) => (id === 'lw-comp-99' ? fakeWire : null) };

const lwSession = VibeEditable.open(host);
const lwInput = lwSession.groupEl.querySelector('input:not([type="hidden"])');
lwInput.value = 'No';
await VibeEditable.save(lwSession);
assert.ok(VibeEditable.getActiveSession(), 'Livewire validation error must retain editor');
assert.equal(host.querySelector('.vibe-editable-error span')?.textContent, 'Name must be at least 3 chars.');

lwInput.value = 'Dewi Lestari';
await VibeEditable.save(lwSession);
assert.equal(VibeEditable.getActiveSession(), null, 'Valid Livewire call must save & close');
assert.deepEqual(lwCalls, [['updateMember', 7, 'name', 'No'], ['updateMember', 7, 'name', 'Dewi Lestari']]);
assert.equal(textSpan.textContent, 'Dewi Lestari');

// 3. Test Slotted Vibe Select & Currency Widget Extractor
const selectContainer = makeEl('div');
const selectRoot = makeEl('div');
selectRoot.setAttribute('vibe:select', '');
selectRoot.className = 'vibe-select';
selectRoot._x_dataStack = [{ value: 'published', selectedLabel: 'Published Status', multiple: false }];
selectContainer.appendChild(selectRoot);
assert.deepEqual(extractEditorState(selectContainer), { value: 'published', displayText: 'Published Status' });

const currencyContainer = makeEl('div');
const hiddenPrice = makeEl('input');
hiddenPrice.type = 'hidden';
hiddenPrice.value = '250000';
const visiblePrice = makeEl('input');
visiblePrice.type = 'text';
visiblePrice.value = 'Rp 250.000';
currencyContainer.appendChild(hiddenPrice);
currencyContainer.appendChild(visiblePrice);
assert.deepEqual(extractEditorState(currencyContainer), { value: '250000', displayText: 'Rp 250.000' });

// 4. Security & lifecycle regression checks:
//    (a) Core URL / origin checks & blocking unsafe javascript: URL in API mode
assert.equal(core.isSameOriginUrl('https://vibe.test/items/1'), true);
assert.equal(core.isSameOriginUrl('https://evil.test/items/1'), false);
assert.equal(core.isSameOriginUrl('null'), false);
assert.equal(core.isSameOriginUrl('data:text/html,test'), false);
assert.equal(core.isSafeUrl('javascript:alert(1)'), false);
assert.equal(core.isSafeUrl('/dashboard'), true);

{
    const unsafeHost = makeEl('span');
    unsafeHost.setAttribute('id', 'ed-unsafe');
    unsafeHost.setAttribute('vibe:editable', '');
    unsafeHost.setAttribute('vibe:editable:mode', 'api');
    unsafeHost.setAttribute('vibe:editable:name', 'title');
    unsafeHost.setAttribute('vibe:editable:value', 'Original');
    unsafeHost.setAttribute('vibe:editable:url', 'javascript:alert(1)');
    const t = makeEl('button');
    t.className = 'vibe-editable-trigger';
    const ts = makeEl('span');
    ts.className = 'vibe-editable-text';
    ts.textContent = 'Original';
    t.appendChild(ts);
    unsafeHost.appendChild(t);
    body.appendChild(unsafeHost);
    globalThis.document.elementsById.set('ed-unsafe', unsafeHost);

    let fetched = false;
    const prevFetch2 = globalThis.fetch;
    globalThis.fetch = async () => { fetched = true; return { ok: true, status: 200, headers: { get: () => 'application/json' }, async json() { return {}; } }; };
    const uSession = VibeEditable.open(unsafeHost);
    uSession.groupEl.querySelector('input:not([type="hidden"])').value = 'Changed';
    await VibeEditable.save(uSession);
    assert.equal(fetched, false, 'Unsafe javascript: endpoint URL must be blocked before fetch');
    assert.ok(VibeEditable.getActiveSession(), 'Unsafe endpoint must keep editor open and display error');
    VibeEditable.cancel(uSession);
    globalThis.fetch = prevFetch2;
    unsafeHost.remove();
}

//    (b) Untouched required field on blur cancels cleanly; unchanged save does not fire vibe:editable:save
{
    const reqHost = makeEl('span');
    reqHost.setAttribute('id', 'ed-req');
    reqHost.setAttribute('vibe:editable', '');
    reqHost.setAttribute('vibe:editable:mode', 'form');
    reqHost.setAttribute('vibe:editable:name', 'req_title');
    reqHost.setAttribute('vibe:editable:value', '');
    reqHost.setAttribute('vibe:editable:required', 'true');
    const t = makeEl('button');
    t.className = 'vibe-editable-trigger';
    const ts = makeEl('span');
    ts.className = 'vibe-editable-text';
    ts.textContent = 'Click to edit';
    t.appendChild(ts);
    reqHost.appendChild(t);
    body.appendChild(reqHost);
    globalThis.document.elementsById.set('ed-req', reqHost);

    let saveEventFired = 0;
    reqHost.addEventListener('vibe:editable:save', () => { saveEventFired += 1; });

    const rSession = VibeEditable.open(reqHost);
    const rInput = rSession.groupEl.querySelector('input:not([type="hidden"])');
    rInput.checkValidity = () => rInput.value.trim() !== '';
    rInput.validationMessage = 'Field required';
    await VibeEditable.save(rSession, { fromBlur: true });
    assert.equal(VibeEditable.getActiveSession(), null, 'Untouched required field must cancel cleanly on blur');
    assert.equal(reqHost.querySelector('.vibe-editable-error'), null);

    const r2 = VibeEditable.open(reqHost);
    await VibeEditable.save(r2, { fromBlur: false });
    assert.equal(saveEventFired, 0, 'Unchanged explicit save must NOT fire spurious vibe:editable:save event');
    assert.equal(VibeEditable.getActiveSession(), null);
    reqHost.remove();
}

//    (c) Livewire morph.updating hook preserves active editor DOM & bare <button> / ajax=false skips auto-submit & confirmPassword blocks Escape
{
    const morphHooks = [];
    globalThis.window.Livewire = {
        find: () => null,
        hook: (name, cb) => morphHooks.push({ name, cb }),
    };
    (globalThis.document._listeners.get('livewire:init') || []).forEach((fn) => fn());

    const activeHost = makeEl('span');
    activeHost.setAttribute('id', 'ed-morph');
    activeHost.setAttribute('vibe:editable', '');
    activeHost.setAttribute('vibe:editable:mode', 'form');
    activeHost.setAttribute('vibe:editable:name', 'morph_col');
    activeHost.setAttribute('vibe:editable:value', 'Draft');

    const bareForm = makeEl('form');
    bareForm.className = 'vibe-form';
    bareForm.setAttribute('action', 'https://vibe.test/api/profile');
    let bareSubmits = 0;
    bareForm._x_dataStack = [{ loading: false, showConfirmPasswordModal: true, async submit() { bareSubmits += 1; } }];
    const bareBtn = makeEl('button');
    bareForm.appendChild(bareBtn);
    bareForm.appendChild(activeHost);
    body.appendChild(bareForm);
    globalThis.document.elementsById.set('ed-morph', activeHost);

    const mSession = VibeEditable.open(activeHost);
    let skipped = false;
    morphHooks.filter((h) => h.name === 'morph.updating').forEach((h) => h.cb({ el: activeHost, skip: () => { skipped = true; } }));
    assert.equal(skipped, true, 'Livewire morph.updating must skip active editable host to keep validation editor intact');

    // Escape must NOT cancel editable while confirmPasswordModal is open
    const escEvt = Object.assign(new FakeEvent('keydown', { bubbles: true, cancelable: true }), { key: 'Escape' });
    (globalThis.document._listeners.get('keydown') || []).forEach((fn) => fn(escEvt));
    assert.ok(VibeEditable.getActiveSession(), 'Escape must not cancel activeSession when 423 confirmPasswordModal is open');

    mSession.groupEl.querySelector('input:not([type="hidden"])').value = 'Changed';
    await VibeEditable.save(mSession);
    assert.equal(bareSubmits, 0, 'Bare <button> without type attribute must be treated as submit button (no auto-submit)');

    bareForm.remove();
}

//    (d) Duplicate element IDs across two tables never leave edited cell blank after Livewire save + Enter
{
    const buildDupHost = (initialText) => {
        const host = makeEl('span');
        host.isConnected = true;
        host.setAttribute('id', 'dt-dup-row-1');
        host.setAttribute('vibe:editable', '');
        host.setAttribute('vibe:editable:mode', 'livewire');
        host.setAttribute('vibe:editable:name', 'name');
        host.setAttribute('vibe:editable:value', initialText);
        host.setAttribute('vibe:editable:wire-save', 'updateCell');
        host.setAttribute('vibe:editable:wire-params', '[1,"name"]');
        const trig = makeEl('button');
        trig.className = 'vibe-editable-trigger';
        const txt = makeEl('span');
        txt.className = 'vibe-editable-text';
        txt.textContent = initialText;
        trig.appendChild(txt);
        host.appendChild(trig);
        return { host, trig, txt };
    };

    const first = buildDupHost('First Table Row');
    const second = buildDupHost('Second Table Row');
    const wireRoot = makeEl('div');
    wireRoot.setAttribute('wire:id', 'dup-wire-1');
    globalThis.window.Livewire.find = (id) => id === 'dup-wire-1' ? {
        __instance: { snapshot: { memo: { errors: {} } } },
        async call() {},
    } : null;

    wireRoot.appendChild(first.host);
    wireRoot.appendChild(second.host);
    body.appendChild(wireRoot);
    globalThis.document.elementsById.set('dt-dup-row-1', first.host);

    const dupSession = VibeEditable.open(second.host);
    const dupInput = dupSession.groupEl.querySelector('input:not([type="hidden"])');
    dupInput.value = 'Edited Second Row';
    const enterEvt = Object.assign(new FakeEvent('keydown', { bubbles: true, cancelable: true }), { key: 'Enter' });
    dupInput.dispatchEvent(enterEvt);
    await new Promise((r) => setTimeout(r, 10));

    assert.equal(second.host.classList.contains('is-editing'), false, 'Second host must exit editing state');
    assert.equal(second.trig.classList.contains('hidden'), false, 'Second host trigger must not remain hidden');
    assert.equal(second.trig.style.display, '', 'Second host display:none must be cleared after save');
    assert.equal(second.txt.textContent, 'Edited Second Row', 'Second host text must update after Enter save');
    assert.equal(first.txt.textContent, 'First Table Row', 'First host with duplicate ID must stay untouched');

    // (e) Validation failure surfaced via vibe:datatable:errors (empty memo.errors) highlights ONLY edited row with destructive focus ring
    const dtRoot = makeEl('div');
    dtRoot.className = 'vibe-datatable vibe-datatable-root';
    first.host.setAttribute('vibe:editable:error-name', 'name.1');
    dtRoot.appendChild(first.host);
    wireRoot.appendChild(dtRoot);

    globalThis.window.Livewire.find = (id) => id === 'dup-wire-1' ? {
        __instance: { snapshot: { memo: { errors: {} } } },
        async call() {
            dtRoot.setAttribute('vibe:datatable:errors', JSON.stringify({ name: ['The name field must be at least 3 characters.'] }));
        },
    } : null;

    const errSession = VibeEditable.open(first.host);
    const errInput = errSession.groupEl.querySelector('input:not([type="hidden"])');
    errInput.value = 'a';
    const errEnter = Object.assign(new FakeEvent('keydown', { bubbles: true, cancelable: true }), { key: 'Enter' });
    errInput.dispatchEvent(errEnter);
    await new Promise((r) => setTimeout(r, 10));

    assert.equal(first.host.classList.contains('is-editing'), true, 'Row 1 must stay open in edit mode on validation failure');
    assert.equal(errInput.classList.contains('focus-visible:border-destructive'), true, 'Invalid input must replace focus-visible primary ring with destructive border');
    assert.equal(errInput.classList.contains('focus-visible:border-primary'), false, 'Invalid input must not retain primary focus ring');
    assert.equal(first.host.querySelector('.vibe-editable-error')?.querySelector('span')?.textContent, 'The name field must be at least 3 characters.');
    assert.equal(second.host.querySelector('.vibe-editable-error'), null, 'Sibling row must not receive row 1 validation error');

    wireRoot.remove();
}

console.log('editable.js tests passed');
JS;

    $tmpFile = tempnam(sys_get_temp_dir(), 'vibe_editable_js_');
    file_put_contents($tmpFile, $script);

    try {
        $cmd = escapeshellarg($nodeBin)
            . ' ' . escapeshellarg($tmpFile)
            . ' ' . escapeshellarg(resource_path('js/vibe/core.js'))
            . ' ' . escapeshellarg(resource_path('js/vibe/editable.js'))
            . ' 2>&1';
        exec($cmd, $output, $exitCode);
        expect($exitCode)->toBe(0, implode("\n", $output));
    } finally {
        @unlink($tmpFile);
    }

    $vibeCss = file_get_contents(resource_path('css/vibe/vibe.css'));
    expect($vibeCss)
        ->toContain(".vibe-editable-editor {\n    contain: none;\n}")
        ->not->toContain(".vibe-editable-editor {\n    contain: layout style;\n}");
});

it('renders shared per-column editor templates in datatable and supports native EditableColumn', function () {
    $tableHtml = \Livewire\Livewire::test(\App\Livewire\DemoEditableTable::class)->html();

    expect(substr_count($tableHtml, 'data-vibe-shared-template'))->toBe(1)
        ->and(substr_count($tableHtml, 'data-vibe-options='))->toBe(1)
        ->and(substr_count($tableHtml, 'vibe-select-dropdown'))->toBe(1)
        ->and(substr_count($tableHtml, 'vibe-select-indicator'))->toBe(3)
        ->and(substr_count($tableHtml, 'vibe-editable-editor-template'))->toBe(0)
        ->and($tableHtml)->not->toContain('vibe:editable:options=')
        ->and($tableHtml)->toContain('shared-editable-templates" wire:ignore')
        ->and($tableHtml)->toContain('vibe:editable:template="vibe-dt-tpl-')
        ->and($tableHtml)->toContain('py-2 px-3 align-middle text-sm text-foreground whitespace-nowrap');

    $user = \App\Models\User::firstOrFail();

    $nativeCol = \Teknovate\VibeUi\DataTable\EditableColumn::make('Role', 'role')
        ->type('select')
        ->options(['admin' => 'Admin', 'user' => 'User'])
        ->native();

    expect($nativeCol->supportsSharedTemplate())->toBeFalse()
        ->and($nativeCol->consumeSharedTemplate('demo-table'))->toBeNull();

    $nativeCellHtml = (string) $nativeCol->getContents($user);
    expect($nativeCellHtml)->not->toContain('vibe-editable-editor-template')
        ->and($nativeCellHtml)->not->toContain('vibe:editable:template')
        ->and($nativeCellHtml)->toContain('vibe:editable:options=')
        ->and($nativeCellHtml)->toContain('vibe:editable:type="select"');

    $dynamicCol = \Teknovate\VibeUi\DataTable\EditableColumn::make('Dynamic', 'role')
        ->type('select')
        ->options(fn () => ['admin' => 'Admin']);
    expect($dynamicCol->supportsSharedTemplate())->toBeFalse();
});

it('deduplicates select stubs and date-time i18n payloads via head stack', function () {
    $html = \Illuminate\Support\Facades\Blade::render(<<<'BLADE'
        <body>
            <vibe:select id="s1" name="s1" :options="['a' => 'A']" />
            <vibe:select id="s2" name="s2" :options="['b' => 'B']" />
            <vibe:date-time id="d1" name="d1" value="2026-11-14" locale="id-test-dedupe" />
            <vibe:date-time id="d2" name="d2" value="2026-11-15" locale="id-test-dedupe" />
        </body>
        <section id="head-stack">@stack('head')</section>
    BLADE);

    $body = substr($html, 0, strpos($html, '<section id="head-stack">'));
    $head = substr($html, strpos($html, '<section id="head-stack">'));

    expect(substr_count($head, 'window.__vibeSelectStub ='))->toBe(1)
        ->and(substr_count($head, 'window.__vibeDateTimeStub ='))->toBe(1)
        ->and(substr_count($head, "window.VibeDateTimeI18n['id-test-dedupe'] ="))->toBe(1)
        ->and($body)->toContain('window.vibeSelect(')
        ->and($body)->toContain('window.vibeDateTime(')
        ->and($body)->toContain('vibe-select-indicator')
        ->and($body)->not->toContain('secondMonthDays')
        ->and(html_entity_decode($body))->toContain('"value":"2026-11-14"')
        ->and($body)->not->toContain('monthsShort')
        ->and($body)->not->toContain('_vibeSelectBound');
});

it('handles shared template cloning, single-field card submit, date-time setValue, and popup overflow in editable.js', function () {
    $nodeBin = trim((string) shell_exec('which node'));
    if ($nodeBin === '') {
        $this->markTestSkipped('Node.js binary not found in environment.');
    }

    $script = <<<'JS'
import assert from 'node:assert/strict';
import fs from 'node:fs';
import { pathToFileURL } from 'node:url';

const makeEl = (tag) => {
    const attrs = new Map();
    const listeners = new Map();
    const classes = new Set();
    const el = {
        tagName: tag.toUpperCase(),
        nodeType: 1,
        children: [],
        parentNode: null,
        style: {},
        value: '',
        disabled: false,
        classList: {
            add: (...c) => c.forEach((x) => classes.add(x)),
            remove: (...c) => c.forEach((x) => classes.delete(x)),
            contains: (c) => classes.has(c),
            toggle: (c, force) => { const add = force === undefined ? !classes.has(c) : Boolean(force); if (add) classes.add(c); else classes.delete(c); return add; },
        },
        get className() { return Array.from(classes).join(' '); },
        set className(v) { classes.clear(); String(v).split(/\s+/).filter(Boolean).forEach((x) => classes.add(x)); },
        setAttribute(k, v) { attrs.set(k, String(v)); if (k === 'id') el.id = String(v); if (k === 'class') el.className = v; },
        getAttribute(k) { return attrs.has(k) ? attrs.get(k) : null; },
        hasAttribute(k) { return attrs.has(k); },
        removeAttribute(k) { attrs.delete(k); },
        appendChild(c) {
            if (c && c.nodeType === 11) {
                while (c.children.length) el.appendChild(c.children.shift());
                return c;
            }
            c.parentNode = el;
            el.children.push(c);
            return c;
        },
        insertBefore(c, ref) { const i = el.children.indexOf(ref); if (i >= 0) el.children.splice(i, 0, c); else el.children.push(c); c.parentNode = el; return c; },
        remove() { if (el.parentNode) { const i = el.parentNode.children.indexOf(el); if (i >= 0) el.parentNode.children.splice(i, 1); } el.parentNode = null; },
        addEventListener(t, fn) { if (!listeners.has(t)) listeners.set(t, []); listeners.get(t).push(fn); },
        removeEventListener(t, fn) { listeners.set(t, (listeners.get(t) || []).filter((f) => f !== fn)); },
        dispatchEvent(evt) { (listeners.get(evt.type) || []).forEach((f) => f.call(el, evt)); return true; },
        closest(sel) {
            let cur = el;
            const parts = sel.split(',').map((s) => s.trim());
            while (cur && cur.nodeType === 1) {
                for (const p of parts) {
                    if (p === 'form' && cur.tagName === 'FORM') return cur;
                    if (p === 'form.vibe-form' && cur.tagName === 'FORM' && cur.classList.contains('vibe-form')) return cur;
                    if (p.startsWith('.') && cur.classList.contains(p.slice(1))) return cur;
                    if (p === '[vibe\\:editable]' && cur.hasAttribute('vibe:editable')) return cur;
                    if (p === '[wire\\:id]' && cur.hasAttribute('wire:id')) return cur;
                }
                cur = cur.parentNode;
            }
            return null;
        },
        matches(sel) { return sel === '[vibe\\:editable][vibe\\:editable\\:wire-model]' ? (el.hasAttribute('vibe:editable') && el.hasAttribute('vibe:editable:wire-model')) : false; },
        querySelectorAll(sel) {
            const res = [];
            const visit = (n) => {
                for (const c of n.children || []) {
                    if (matchesSimple(c, sel)) res.push(c);
                    visit(c);
                }
            };
            visit(el);
            return res;
        },
        querySelector(sel) { return el.querySelectorAll(sel)[0] || null; },
        getBoundingClientRect: () => el._rect || ({ left: 0, top: 0, right: 100, bottom: 32, width: 100, height: 32 }),
        focus() {},
        setSelectionRange() {},
    };
    return el;
};

const matchesSimple = (el, sel) => sel.split(',').map((s) => s.trim()).some((part) => {
    if (part.startsWith(':scope > ')) part = part.slice(9).trim();
    if (part === '.vibe-editable-input-hidden' || part === 'input.vibe-editable-input-hidden') return el.tagName === 'INPUT' && el.classList.contains('vibe-editable-input-hidden');
    if (part === '.vibe-editable-editor-template' || part === 'template.vibe-editable-editor-template') return el.tagName === 'TEMPLATE' && el.classList.contains('vibe-editable-editor-template');
    if (part === '.vibe-date-time') return el.classList.contains('vibe-date-time');
    if (part === '.vibe-select') return el.classList.contains('vibe-select');
    if (part === '.vibe-select-dropdown') return el.classList.contains('vibe-select-dropdown');
    if (part === '.vibe-select-trigger') return el.classList.contains('vibe-select-trigger');
    if (part === '.vibe-date-time [x-ref="popover"]') return el.getAttribute('x-ref') === 'popover';
    if (part === '[x-data]') return el.hasAttribute('x-data');
    if (part === '[vibe\\:editable][vibe\\:editable\\:wire-model]') return el.hasAttribute('vibe:editable') && el.hasAttribute('vibe:editable:wire-model');
    if (part === 'input:not([type="hidden"])') return el.tagName === 'INPUT' && el.getAttribute('type') !== 'hidden';
    if (part === '.vibe-editable-trigger') return el.classList.contains('vibe-editable-trigger');
    if (part === '.vibe-editable-trigger .vibe-editable-text') return el.classList.contains('vibe-editable-text') && el.parentNode?.classList?.contains('vibe-editable-trigger');
    if (part === '.vibe-editable-display-wrap .vibe-editable-text') return el.classList.contains('vibe-editable-text') && el.parentNode?.classList?.contains('vibe-editable-display-wrap');
    if (part === '.vibe-editable-text') return el.classList.contains('vibe-editable-text');
    return el.tagName === part.toUpperCase();
});

const docListeners = new Map();
const winListeners = new Map();
const body = makeEl('body');
const docEl = { nodeType: 1, body, addEventListener: (t, f) => { if (!docListeners.has(t)) docListeners.set(t, []); docListeners.get(t).push(f); }, querySelectorAll: (s) => body.querySelectorAll(s), getElementById: (id) => elementsById.get(id) || null, createElement: (t) => makeEl(t), readyState: 'complete' };
const elementsById = new Map();

class FakeEvent { constructor(type, opts = {}) { this.type = type; this.bubbles = !!opts.bubbles; } }
globalThis.window = { addEventListener: (t, f) => { if (!winListeners.has(t)) winListeners.set(t, []); winListeners.get(t).push(f); }, removeEventListener: () => {}, innerHeight: 800, dispatchEvent: () => {}, Alpine: { $data: (el) => el?._x_dataStack?.[0] ?? null, initTree() {} } };
globalThis.document = docEl;
globalThis.CustomEvent = FakeEvent;
globalThis.Event = FakeEvent;
globalThis.requestAnimationFrame = (cb) => { cb(0); return 1; };
globalThis.cancelAnimationFrame = () => {};
globalThis.MutationObserver = class { observe() {} disconnect() {} };

const coreUrl = pathToFileURL(process.argv[2]).href;
const editableUrl = pathToFileURL(process.argv[3]).href;
const tempEditable = fs.mkdtempSync('/tmp/vibe_ed_opt_') + '/editable.mjs';
const editableSrc = fs.readFileSync(process.argv[3], 'utf8').replace("from './core.js'", `from '${coreUrl}'`);
fs.writeFileSync(tempEditable, editableSrc);

const { VibeEditable } = await import(pathToFileURL(tempEditable).href);

// 1) Shared template cloning + date-time setValue(val, true) + horizontal bounds popup auto-close
{
    const tpl = makeEl('template');
    tpl.setAttribute('id', 'vibe-dt-tpl-due');
    const dtWidget = makeEl('div');
    dtWidget.setAttribute('class', 'vibe-date-time relative');
    dtWidget.setAttribute('x-data', 'dt');
    let dtCloseCount = 0;
    let setValueArgs = null;
    dtWidget._x_dataStack = [{
        value: '',
        selectedDate: null,
        isOpen: true,
        setValue(val, silent) { setValueArgs = { val, silent }; this.value = val; },
    }];
    dtWidget._rect = { left: 250, top: 20, right: 380, bottom: 48, width: 130, height: 28 };
    const pop = makeEl('div');
    pop.setAttribute('x-ref', 'popover');
    pop.style.display = 'block';
    dtWidget.appendChild(pop);
    tpl.content = {
        cloneNode() {
            const frag = { nodeType: 11, children: [dtWidget] };
            return frag;
        }
    };
    elementsById.set('vibe-dt-tpl-due', tpl);
    body.appendChild(tpl);

    const wrap = makeEl('div');
    wrap.className = 'overflow-x-auto';
    wrap._rect = { left: 0, top: 0, right: 200, bottom: 400, width: 200, height: 400 };
    const dtHost = makeEl('span');
    dtHost.setAttribute('id', 'row-due-1');
    dtHost.setAttribute('vibe:editable', '');
    dtHost.setAttribute('vibe:editable:mode', 'api');
    dtHost.setAttribute('vibe:editable:type', 'date');
    dtHost.setAttribute('vibe:editable:name', 'due_date');
    dtHost.setAttribute('vibe:editable:value', '2026-12-20');
    dtHost.setAttribute('vibe:editable:template', 'vibe-dt-tpl-due');
    wrap.appendChild(dtHost);
    body.appendChild(wrap);
    elementsById.set('row-due-1', dtHost);

    VibeEditable.open(dtHost);
    assert.deepEqual(setValueArgs, { val: '2026-12-20', silent: true }, 'Shared date-time clone must call setValue(value, true)');
    // Wait for delayed autoOpen timer (20ms) then simulate horizontal scroll shifting cell off container right edge
    await new Promise((r) => setTimeout(r, 30));
    (winListeners.get('scroll') || []).forEach((fn) => fn());
    assert.equal(dtWidget._x_dataStack[0].isOpen, false, 'Horizontal scroll outside wrap bounds must auto-close DateTime popover');
    wrap.remove();
    tpl.remove();
}

// 1b) Editable Select fixed popup inside DataTable wrapper positions without double margin and vibe.css does not trap fixed descendants via contain: layout
{
    const tpl = makeEl('template');
    tpl.setAttribute('id', 'vibe-dt-tpl-role');
    const selectWrap = makeEl('div');
    selectWrap.className = 'vibe-select w-full';
    const rel = makeEl('div');
    rel.className = 'relative';
    rel._rect = { left: 420, top: 240, right: 540, bottom: 272, width: 120, height: 32 };
    const trig = makeEl('div');
    trig.className = 'vibe-select-trigger';
    const dd = makeEl('div');
    dd.className = 'vibe-select-dropdown mt-1.5';
    dd.style.display = 'block';
    dd.scrollHeight = 140;
    rel.appendChild(trig);
    rel.appendChild(dd);
    selectWrap.appendChild(rel);
    selectWrap._x_dataStack = [{
        open: false,
        value: 'admin',
        selectedLabel: 'Admin',
        toggle() { this.open = true; dd.style.display = 'block'; },
        updateSelectionFromValue() {},
    }];
    tpl.content = { cloneNode: () => ({ nodeType: 11, children: [selectWrap] }) };
    elementsById.set('vibe-dt-tpl-role', tpl);
    body.appendChild(tpl);

    const wrap = makeEl('div');
    wrap.className = 'overflow-x-auto';
    wrap._rect = { left: 0, top: 0, right: 900, bottom: 700, width: 900, height: 700 };
    const roleHost = makeEl('span');
    roleHost.setAttribute('id', 'dt-role-1');
    roleHost.setAttribute('vibe:editable', '');
    roleHost.setAttribute('vibe:editable:mode', 'livewire');
    roleHost.setAttribute('vibe:editable:type', 'select');
    roleHost.setAttribute('vibe:editable:name', 'role');
    roleHost.setAttribute('vibe:editable:value', 'admin');
    roleHost.setAttribute('vibe:editable:wire-save', 'updateCell');
    roleHost.setAttribute('vibe:editable:template', 'vibe-dt-tpl-role');
    wrap.appendChild(roleHost);
    body.appendChild(wrap);
    elementsById.set('dt-role-1', roleHost);

    VibeEditable.open(roleHost);
    await new Promise((r) => setTimeout(r, 30));

    assert.equal(dd.style.position, 'fixed', 'Select dropdown inside table must switch to fixed viewport positioning');
    assert.equal(dd.style.margin, '0', 'Select dropdown fixed positioning must clear Tailwind mt-1.5/mb-1.5 margin');
    assert.equal(dd.style.left, '420px');
    assert.equal(dd.style.top, '278px');
    assert.equal(dd.style.minWidth, '10rem');

    wrap.remove();
    tpl.remove();
}

// 2) Single-field Card auto-submit inside wrapping <vibe:form>
{
    const form = makeEl('form');
    form.className = 'vibe-form';
    form.setAttribute('action', 'https://vibe.test/profile');
    let observedDisabledDuringSubmit = null;

    const hostTitle = makeEl('span');
    hostTitle.setAttribute('id', 'card-title');
    hostTitle.setAttribute('vibe:editable', '');
    hostTitle.setAttribute('vibe:editable:mode', 'form');
    hostTitle.setAttribute('vibe:editable:name', 'title');
    hostTitle.setAttribute('vibe:editable:value', 'Old Title');
    const hTitle = makeEl('input');
    hTitle.setAttribute('type', 'hidden');
    hTitle.className = 'vibe-editable-input-hidden';
    hTitle.value = 'Old Title';
    hostTitle.appendChild(hTitle);

    const hostStatus = makeEl('span');
    hostStatus.setAttribute('id', 'card-status');
    hostStatus.setAttribute('vibe:editable', '');
    hostStatus.setAttribute('vibe:editable:mode', 'form');
    hostStatus.setAttribute('vibe:editable:name', 'status');
    hostStatus.setAttribute('vibe:editable:value', 'draft');
    const hStatus = makeEl('input');
    hStatus.setAttribute('type', 'hidden');
    hStatus.className = 'vibe-editable-input-hidden';
    hStatus.value = 'draft';
    hostStatus.appendChild(hStatus);

    form._x_dataStack = [{
        loading: false,
        async submit() {
            observedDisabledDuringSubmit = {
                titleDisabled: hTitle.disabled,
                statusDisabled: hStatus.disabled,
            };
            form.dispatchEvent(Object.assign(new FakeEvent('vibe-success'), { detail: { message: 'OK' } }));
        },
    }];

    form.appendChild(hostTitle);
    form.appendChild(hostStatus);
    body.appendChild(form);
    elementsById.set('card-title', hostTitle);
    elementsById.set('card-status', hostStatus);

    const s = VibeEditable.open(hostStatus);
    s.groupEl.querySelector('input:not([type="hidden"])').value = 'published';
    await VibeEditable.save(s);

    assert.deepEqual(observedDisabledDuringSubmit, { titleDisabled: true, statusDisabled: false }, 'Sibling editable hidden inputs must be disabled during single-field auto-submit');
    assert.equal(hTitle.disabled, false, 'Sibling hidden inputs must be re-enabled immediately after FormData collection');
    form.remove();
}

// 3) Scoped Livewire commit syncWireModels only touches hosts inside committed component.el
{
    const hookMap = [];
    globalThis.window.Livewire = {
        find: (id) => ({
            get: (path) => id === 'comp-a' ? 'Synced From A' : 'Should Not Sync',
        }),
        hook: (name, fn) => hookMap.push({ name, fn }),
    };
    (docListeners.get('livewire:init') || []).forEach((fn) => fn());

    const compA = makeEl('div');
    compA.setAttribute('wire:id', 'comp-a');
    const hostA = makeEl('span');
    hostA.setAttribute('vibe:editable', '');
    hostA.setAttribute('vibe:editable:wire-model', 'name');
    hostA.setAttribute('vibe:editable:value', 'Old A');
    compA.appendChild(hostA);

    const compB = makeEl('div');
    compB.setAttribute('wire:id', 'comp-b');
    const hostB = makeEl('span');
    hostB.setAttribute('vibe:editable', '');
    hostB.setAttribute('vibe:editable:wire-model', 'name');
    hostB.setAttribute('vibe:editable:has-value', '1');
    hostB.setAttribute('vibe:editable:value', 'Untouched B');
    compB.appendChild(hostB);

    body.appendChild(compA);
    body.appendChild(compB);

    // Note: livewire:init ran syncWireModels(), reset values cleanly for scoped commit check
    hostA.setAttribute('vibe:editable:value', 'Stale A');
    hostB.setAttribute('vibe:editable:value', 'Untouched B');
    hookMap.filter((h) => h.name === 'commit').forEach((h) => {
        h.fn({ component: { el: compA }, succeed: (cb) => cb() });
    });
    await new Promise((r) => setTimeout(r, 10));

    assert.equal(hostA.getAttribute('vibe:editable:value'), 'Synced From A');
    assert.equal(hostB.getAttribute('vibe:editable:value'), 'Untouched B', 'Scoped Livewire commit hook must not scan sibling components');
}

// 4) Resolve option label from shared template data-vibe-options when row host omits vibe:editable:options
{
    const roleTpl = makeEl('template');
    roleTpl.setAttribute('id', 'vibe-dt-tpl-role');
    roleTpl.setAttribute('data-vibe-options', JSON.stringify([
        { value: 'admin', label: 'Administrator' },
        { value: 'editor', label: 'Editor' },
    ]));
    elementsById.set('vibe-dt-tpl-role', roleTpl);
    body.appendChild(roleTpl);

    const roleComp = makeEl('div');
    roleComp.setAttribute('wire:id', 'comp-role');
    globalThis.window.Livewire.find = (id) => (id === 'comp-role' ? { get: () => 'admin' } : null);

    const roleHost = makeEl('span');
    roleHost.setAttribute('id', 'row-role-1');
    roleHost.setAttribute('vibe:editable', '');
    roleHost.setAttribute('vibe:editable:type', 'select');
    roleHost.setAttribute('vibe:editable:name', 'role');
    roleHost.setAttribute('vibe:editable:wire-model', 'role');
    roleHost.setAttribute('vibe:editable:template', 'vibe-dt-tpl-role');
    roleHost.setAttribute('vibe:editable:value', 'editor');
    const roleBtn = makeEl('button');
    roleBtn.className = 'vibe-editable-trigger';
    const roleTxt = makeEl('span');
    roleTxt.className = 'vibe-editable-text';
    roleTxt.textContent = 'Editor';
    roleBtn.appendChild(roleTxt);
    roleHost.appendChild(roleBtn);
    roleComp.appendChild(roleHost);
    body.appendChild(roleComp);

    VibeEditable.syncWireModels(roleComp);
    assert.equal(roleTxt.textContent, 'Administrator', 'Display label must resolve from shared template data-vibe-options');
}

console.log('editable.js optimization tests passed');
JS;

    $tmpFile = tempnam(sys_get_temp_dir(), 'vibe_ed_opt_');
    file_put_contents($tmpFile, $script);

    try {
        $cmd = escapeshellarg($nodeBin)
            . ' ' . escapeshellarg($tmpFile)
            . ' ' . escapeshellarg(resource_path('js/vibe/core.js'))
            . ' ' . escapeshellarg(resource_path('js/vibe/editable.js'))
            . ' 2>&1';
        exec($cmd, $output, $exitCode);
        expect($exitCode)->toBe(0, implode("\n", $output));
    } finally {
        @unlink($tmpFile);
    }

    $vibeCss = file_get_contents(resource_path('css/vibe/vibe.css'));
    expect($vibeCss)
        ->toContain(".vibe-editable-editor {\n    contain: none;\n}")
        ->not->toContain(".vibe-editable-editor {\n    contain: layout style;\n}");
});
