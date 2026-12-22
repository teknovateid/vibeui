<?php

declare(strict_types=1);

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;

function assertHasClassToken(string $html, string $token, string $label = ''): void
{
    expect($html)->toMatch(
        '/class="[^"]*(?<=["\s])'.preg_quote($token, '/').'(?=["\s])/',
        $label !== '' ? $label : "Expected class token '{$token}' to be present."
    );
}

function assertMissingClassToken(string $html, string $token, string $label = ''): void
{
    expect($html)->not->toMatch(
        '/class="[^"]*(?<=["\s])'.preg_quote($token, '/').'(?=["\s])/',
        $label !== '' ? $label : "Expected legacy class token '{$token}' NOT to be present."
    );
}

test('vibe components emit prefixed vibe-* classes and remove legacy unprefixed component classes', function () {
    $cardHtml = Blade::render(<<<'BLADE'
        <vibe:card>
            <vibe:card.header>
                <vibe:card.title>Title</vibe:card.title>
                <vibe:card.description>Desc</vibe:card.description>
            </vibe:card.header>
            <vibe:card.content>
                <vibe:card.alert title="Notice">Alert body</vibe:card.alert>
            </vibe:card.content>
            <vibe:card.footer>Footer</vibe:card.footer>
        </vibe:card>
    BLADE);
    foreach (['vibe-card', 'vibe-card-header', 'vibe-card-title', 'vibe-card-description', 'vibe-card-content', 'vibe-card-alert', 'vibe-card-footer'] as $cls) {
        assertHasClassToken($cardHtml, $cls);
    }
    foreach (['card', 'card-header', 'card-title', 'card-description', 'card-content', 'card-footer'] as $legacy) {
        assertMissingClassToken($cardHtml, $legacy);
    }

    $sheetHtml = Blade::render(<<<'BLADE'
        <vibe:sheet id="prefixed-sheet">
            <vibe:sheet.header>Header</vibe:sheet.header>
            <vibe:sheet.content>Body</vibe:sheet.content>
            <vibe:sheet.footer>Footer</vibe:sheet.footer>
        </vibe:sheet>
    BLADE);
    foreach (['vibe-sheet', 'vibe-sheet-header', 'vibe-sheet-content', 'vibe-sheet-footer'] as $cls) {
        assertHasClassToken($sheetHtml, $cls);
    }
    foreach (['sheet', 'sheet-header', 'sheet-content', 'sheet-footer'] as $legacy) {
        assertMissingClassToken($sheetHtml, $legacy);
    }

    $modalHtml = Blade::render(<<<'BLADE'
        <vibe:modal id="prefixed-modal">
            <vibe:modal.header>Confirm</vibe:modal.header>
            <vibe:modal.content><p>Content</p></vibe:modal.content>
            <vibe:modal.footer>Done</vibe:modal.footer>
        </vibe:modal>
    BLADE);
    foreach (['vibe-modal-root', 'vibe-modal', 'vibe-modal-header', 'vibe-modal-content', 'vibe-modal-footer'] as $cls) {
        assertHasClassToken($modalHtml, $cls);
    }
    foreach (['modal-root', 'modal-dialog', 'modal-header', 'modal-footer'] as $legacy) {
        assertMissingClassToken($modalHtml, $legacy);
    }

    $buttonsHtml = Blade::render(<<<'BLADE'
        <vibe:button.group>
            <vibe:button>Save</vibe:button>
            <vibe:button.edit url="/edit/1" />
            <vibe:button.show url="/api/items/1" />
            <vibe:button.delete action="/delete/1" />
        </vibe:button.group>
    BLADE);
    foreach (['vibe-button-group', 'vibe-button', 'vibe-button-edit', 'vibe-button-show', 'vibe-button-delete'] as $cls) {
        assertHasClassToken($buttonsHtml, $cls);
    }
    assertMissingClassToken($buttonsHtml, 'btn');

    foreach ([
        '<vibe:button.edit url="/edit/1" />',
        '<vibe:button.show url="/api/items/1" />',
        '<vibe:button.delete action="/delete/1" />',
    ] as $iconTriggerMarkup) {
        $iconHtml = Blade::render($iconTriggerMarkup);
        expect($iconHtml)
            ->toContain('size-9 p-0')
            ->not->toContain('mr-1.5');
    }

    $labeledDeleteHtml = Blade::render('<vibe:button.delete action="/delete/1">Delete</vibe:button.delete>');
    expect($labeledDeleteHtml)->toContain('h-9 px-3.5');

    $navAndDisplayHtml = Blade::render(<<<'BLADE'
        <div>
            <vibe:alert />
            <vibe:toast />
            <vibe:badge>New</vibe:badge>
            <vibe:separator />
            <vibe:avatar name="John Doe" />
            <vibe:accordion>
                <vibe:accordion.item value="a" title="Item A">Body</vibe:accordion.item>
            </vibe:accordion>
            <vibe:tabs default="one">
                <vibe:tabs.list><vibe:tabs.tab name="one">One</vibe:tabs.tab></vibe:tabs.list>
                <vibe:tabs.panel name="one">Panel One</vibe:tabs.panel>
            </vibe:tabs>
            <vibe:breadcrumb>
                <vibe:breadcrumb.item href="/">Home</vibe:breadcrumb.item>
            </vibe:breadcrumb>
            <vibe:nav>
                <vibe:nav.label>Menu</vibe:nav.label>
                <vibe:nav.item href="/docs">Docs</vibe:nav.item>
            </vibe:nav>
            <vibe:stepper current="1">
                <vibe:stepper.header>
                    <vibe:stepper.step step="1" title="Step 1" />
                </vibe:stepper.header>
                <vibe:stepper.panels>
                    <vibe:stepper.panel step="1">First</vibe:stepper.panel>
                </vibe:stepper.panels>
            </vibe:stepper>
            <vibe:toc />
        </div>
    BLADE);
    foreach ([
        'vibe-alert', 'vibe-toast-popover', 'vibe-badge', 'vibe-separator',
        'vibe-avatar', 'vibe-accordion', 'vibe-tabs', 'vibe-breadcrumb',
        'vibe-breadcrumb-item', 'vibe-nav', 'vibe-nav-label', 'vibe-nav-item',
        'vibe-stepper', 'vibe-toc',
    ] as $cls) {
        assertHasClassToken($navAndDisplayHtml, $cls);
    }
    foreach (['badge', 'separator', 'avatar', 'accordion', 'tabs', 'breadcrumb', 'breadcrumb-item', 'stepper', 'toc'] as $legacy) {
        assertMissingClassToken($navAndDisplayHtml, $legacy);
    }

    $formsHtml = Blade::render(<<<'BLADE'
        <vibe:form action="/save">
            <vibe:input name="title" />
            <vibe:input.quantity name="qty" :value="2" />
            <vibe:textarea name="notes" />
            <vibe:select name="role">
                <vibe:select.option value="admin">Admin</vibe:select.option>
            </vibe:select>
            <vibe:checkbox name="agree" label="Agree" />
            <vibe:radio name="tier" value="pro" label="Pro" />
            <vibe:switch name="enabled" label="Enabled" />
            <vibe:range name="volume" />
            <vibe:date-time name="scheduled_at" />
        </vibe:form>
    BLADE);
    foreach ([
        'vibe-form', 'vibe-input-control', 'vibe-input-quantity', 'vibe-textarea-control',
        'vibe-select', 'vibe-select-trigger', 'vibe-select-option',
        'vibe-checkbox', 'vibe-radio', 'vibe-switch', 'vibe-range', 'vibe-date-time',
    ] as $cls) {
        assertHasClassToken($formsHtml, $cls);
    }
    foreach (['input-control', 'quantity-root', 'textarea-control', 'select-trigger', 'select-option', 'date-time'] as $legacy) {
        assertMissingClassToken($formsHtml, $legacy);
    }

    $paginator = new LengthAwarePaginator(collect(['A']), 1, 10, 1);
    $paginationHtml = Blade::render('<vibe:pagination :paginator="$paginator" />', ['paginator' => $paginator]);
    assertHasClassToken($paginationHtml, 'vibe-pagination');

    $dataWidgetsHtml = Blade::render(<<<'BLADE'
        <div>
            <vibe:clipboard value="secret-token" />
            <vibe:highlight language="php" :code="'echo 1;'" />
            <vibe:display.qrcode value="https://example.com" />
            <vibe:preview title="Demo"><p>Preview</p></vibe:preview>
            <vibe:show key="user.name" />
            <vibe:grid><vibe:grid.card title="Item 1">Content</vibe:grid.card></vibe:grid>
            <vibe:table><vibe:table.header><vibe:table.column>Col</vibe:table.column></vibe:table.header></vibe:table>
            <vibe:todo><vibe:todo.item id="t1" title="Task" /></vibe:todo>
            <vibe:chart id="c1" />
            <vibe:editor id="e1" name="body" />
            <vibe:filepond name="files" />
            <vibe:dynamic-form name="items" :value="[['name' => 'A']]" />
            <vibe:swipe leftLabel="Done">Card</vibe:swipe>
            <vibe:image src="/favicon.ico" alt="Logo" />
            <vibe:dropdown><vibe:dropdown.trigger><button type="button">Menu</button></vibe:dropdown.trigger><vibe:dropdown.content><vibe:dropdown.item>One</vibe:dropdown.item></vibe:dropdown.content></vibe:dropdown>
            <vibe:context><vibe:context.menu><vibe:context.item>Copy</vibe:context.item></vibe:context.menu></vibe:context>
        </div>
    BLADE);
    foreach ([
        'vibe-clipboard', 'vibe-highlight', 'vibe-qrcode',
        'vibe-preview', 'vibe-show', 'vibe-grid', 'vibe-grid-card',
        'vibe-table', 'vibe-todo', 'vibe-todo-item', 'vibe-chart',
        'vibe-editor-wrapper', 'vibe-filepond', 'vibe-dynamic-form', 'vibe-swipe',
        'vibe-image', 'vibe-dropdown', 'vibe-context',
    ] as $cls) {
        assertHasClassToken($dataWidgetsHtml, $cls);
    }
});

test('all vibe css files avoid data/vibe attribute selectors and keep per-layout styles strictly isolated', function () {
    $cssFiles = array_merge(
        File::glob(resource_path('css/vibe/*.css')) ?: [],
        File::glob(resource_path('css/vibe/layouts/*.css')) ?: [],
    );

    expect($cssFiles)->not->toBeEmpty();

    foreach ($cssFiles as $file) {
        $content = File::get($file);
        $this->assertStringNotContainsString('[vibe:', $content, "Unexpected [vibe: selector in {$file}");
        $this->assertStringNotContainsString('[vibe\\:', $content, "Unexpected escaped [vibe\\: selector in {$file}");
        $this->assertStringNotContainsString('[data-vibe', $content, "Unexpected [data-vibe selector in {$file}");

        if (basename($file) !== 'filepond.css') {
            $this->assertStringNotContainsString('[data-', $content, "Unexpected [data- selector in {$file}");
        }
    }

    $layoutScopes = [
        'sidebar' => ['.layout-sidebar-classic', '.layout-topbar', '.layout-auth-card', '.layout-auth-simple', '.layout-auth-split'],
        'sidebar-classic' => ['.layout-sidebar', '.layout-topbar', '.layout-auth-card', '.layout-auth-simple', '.layout-auth-split'],
        'topbar' => ['.layout-sidebar', '.layout-sidebar-classic', '.layout-auth-card', '.layout-auth-simple', '.layout-auth-split'],
        'auth-card' => ['.layout-sidebar', '.layout-sidebar-classic', '.layout-topbar', '.layout-auth-simple', '.layout-auth-split'],
        'auth-simple' => ['.layout-sidebar', '.layout-sidebar-classic', '.layout-topbar', '.layout-auth-card', '.layout-auth-split'],
        'auth-split' => ['.layout-sidebar', '.layout-sidebar-classic', '.layout-topbar', '.layout-auth-card', '.layout-auth-simple'],
    ];

    foreach ($layoutScopes as $layout => $forbidden) {
        $cssPath = resource_path("css/vibe/layouts/{$layout}.css");
        $css = File::get($cssPath);

        expect($css)
            ->toContain(".layout-{$layout}")
            ->not->toMatch('/@import\s+[\'"]\.\//');

        foreach ($forbidden as $otherClass) {
            expect($css)->not->toMatch('/'.preg_quote($otherClass, '/').'(?![a-z0-9-])/', "Found {$otherClass} inside {$layout}.css");
        }
    }
});

test('each panel and auth layout view loads only its own scoped assets and syncs active stylesheets in core.js', function () {
    $layoutMap = [
        'components/docs/layouts/sidebar.blade.php' => ['own' => 'sidebar', 'others' => ['sidebar-classic', 'topbar', 'auth-card', 'auth-simple', 'auth-split']],
        'components/docs/layouts/sidebar-classic.blade.php' => ['own' => 'sidebar-classic', 'others' => ['sidebar', 'topbar', 'auth-card', 'auth-simple', 'auth-split']],
        'components/docs/layouts/topbar.blade.php' => ['own' => 'topbar', 'others' => ['sidebar', 'sidebar-classic', 'auth-card', 'auth-simple', 'auth-split']],
        'auth/layouts/card.blade.php' => ['own' => 'auth-card', 'others' => ['sidebar', 'sidebar-classic', 'topbar', 'auth-simple', 'auth-split']],
        'auth/layouts/simple.blade.php' => ['own' => 'auth-simple', 'others' => ['sidebar', 'sidebar-classic', 'topbar', 'auth-card', 'auth-split']],
        'auth/layouts/split.blade.php' => ['own' => 'auth-split', 'others' => ['sidebar', 'sidebar-classic', 'topbar', 'auth-card', 'auth-simple']],
    ];

    foreach ($layoutMap as $relView => $spec) {
        $viewSource = File::get(resource_path("views/{$relView}"));
        $own = $spec['own'];

        expect($viewSource)
            ->toContain("resources/css/vibe/layouts/{$own}.css")
            ->toContain("resources/js/vibe/layouts/{$own}.js");

        foreach ($spec['others'] as $other) {
            expect($viewSource)
                ->not->toContain("resources/css/vibe/layouts/{$other}.css")
                ->not->toContain("resources/js/vibe/layouts/{$other}.js");
        }
    }

    $this->withVite();
    View::flushState();
    $renderedSidebar = Blade::render('<x-docs.layouts.sidebar><p>Body</p></x-docs.layouts.sidebar>');
    expect($renderedSidebar)
        ->toContain('resources/css/vibe/layouts/sidebar.css')
        ->toContain('resources/js/vibe/layouts/sidebar.js')
        ->not->toContain('resources/css/vibe/layouts/topbar.css')
        ->not->toContain('resources/css/vibe/layouts/sidebar-classic.css');

    View::flushState();
    $renderedTopbar = Blade::render('<x-docs.layouts.topbar><p>Body</p></x-docs.layouts.topbar>');
    expect($renderedTopbar)
        ->toContain('resources/css/vibe/layouts/topbar.css')
        ->toContain('resources/js/vibe/layouts/topbar.js')
        ->not->toContain('resources/css/vibe/layouts/sidebar.css')
        ->not->toContain('resources/css/vibe/layouts/sidebar-classic.css');

    View::flushState();
    $renderedClassic = Blade::render('<x-docs.layouts.sidebar-classic><p>Body</p></x-docs.layouts.sidebar-classic>');
    expect($renderedClassic)
        ->toContain('resources/css/vibe/layouts/sidebar-classic.css')
        ->toContain('resources/js/vibe/layouts/sidebar-classic.js')
        ->not->toContain('resources/css/vibe/layouts/sidebar.css')
        ->not->toContain('resources/css/vibe/layouts/topbar.css');

    $layoutCoreJs = File::get(resource_path('js/vibe/layouts/core.js'));
    expect($layoutCoreJs)
        ->toContain('syncActiveLayoutStylesheets')
        ->toContain("document.addEventListener('livewire:navigated'");
});

test('sidebar inset and floating shells float vibe-sheet overlays on all four edges while sidebar-classic and topbar stay flush', function () {
    $sidebarCss = File::get(resource_path('css/vibe/layouts/sidebar.css'));
    $classicCss = File::get(resource_path('css/vibe/layouts/sidebar-classic.css'));
    $topbarCss = File::get(resource_path('css/vibe/layouts/topbar.css'));

    expect($sidebarCss)
        ->toContain('.vibe-sheet.vibe-sheet-fixed:not(.vibe-sheet-sidebar)')
        ->toContain('.vibe-sheet.vibe-sheet-absolute:not(.vibe-sheet-sidebar)')
        ->toContain('.vibe-sheet-left')
        ->toContain('.vibe-sheet-top')
        ->toContain('.vibe-sheet-bottom')
        ->toContain('.is-collapsed')
        ->toContain('inset-block: 0.75rem;')
        ->toContain('inset-inline-end: calc(0.75rem + var(--vibe-scrollbar-width, 0px));')
        ->toContain('border-radius: var(--radius-5xl);');

    expect($classicCss)
        ->not->toContain('.vibe-sheet-fixed:not(.vibe-sheet-sidebar)')
        ->not->toContain('inset-block: 0.75rem;');

    expect($topbarCss)
        ->not->toContain('.vibe-sheet-fixed:not(.vibe-sheet-sidebar)')
        ->not->toContain('inset-block: 0.75rem;');
});

test('calendar component uses vibe-calendar prefixed classes and radius token rules cleanly', function () {
    $vibeCss = File::get(resource_path('css/vibe/vibe.css'));
    expect($vibeCss)
        ->toContain('.vibe-calendar:not(.vibe-calendar-minimal)')
        ->toContain('.vibe-calendar-dialog');
});

test('chat component uses vibe-chat prefixed alignment and typing animation classes cleanly', function () {
    $vibeCss = File::get(resource_path('css/vibe/vibe.css'));
    expect($vibeCss)
        ->toContain('.vibe-chat-split .vibe-chat-row-start')
        ->toContain('.vibe-chat-left .vibe-chat-row')
        ->toContain('.vibe-chat-right .vibe-chat-row')
        ->toContain('.vibe-chat-typing-dot')
        ->not->toContain('.vibe-chat-bubble-tail')
        ->not->toContain('.vibe-chat-text {');
});
