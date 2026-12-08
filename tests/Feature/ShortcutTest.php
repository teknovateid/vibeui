<?php

declare(strict_types=1);

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Teknovate\VibeUi\Mcp\Registry\VibeMetadataRegistry;

test('shortcut engine fixes search modal dispatch, sidebar double-toggle deduplication, built-in F1 modal, overlay guards, and Alt/form shortcuts', function () {
    $shortcutJs = File::get(resource_path('js/vibe/shortcut.js'));
    $layoutCoreJs = File::get(resource_path('js/vibe/layouts/core.js'));
    $docsSearchModal = File::get(resource_path('views/components/docs/partials/optional/search-modal.blade.php'));
    $panelSearchStub = File::get(base_path('packages/vibe/stubs/resources/views/components/panel/partials/optional/search-modal.blade.php'));
    $crudCmd = File::get(base_path('packages/vibe/src/Commands/CrudCommand.php'));

    // Layout core yields Ctrl/Cmd+B to VibeShortcut when present to prevent double-toggle cancellation
    expect($layoutCoreJs)
        ->toContain('if (window.VibeShortcut) return;');

    // Shortcut engine fixes
    expect($shortcutJs)
        ->toContain("const SHIFTED_SYMBOLS = new Set(['/'")
        ->toContain('function isInteractiveNavigationTarget(el)')
        ->toContain('function findSidebarId()')
        ->toContain('function findFormSubmitControl(form)')
        ->toContain('function normalizeEventCode(event)')
        ->toContain('function ensureBuiltInShortcutModal()')
        ->toContain("container.querySelectorAll('[role=\"alertdialog\"]')")
        ->toContain('dialog.vibe-modal[open], dialog.vibe-modal-container[open]')
        ->toContain("Boolean(window.Alpine?.store?.('vibeLightbox')?.isOpen)")
        ->toContain("new CustomEvent('open-modal', { detail: 'global-search-modal' })")
        ->toContain('add(keys, action, optionsOrTitle = {})')
        ->toContain('const parseCombo =')
        ->toContain('btn ? btn.click() : f.requestSubmit?.()')
        ->not->toContain("new CustomEvent('open-search-modal')");

    // Search modals avoid recursive @open-modal loops and open reliably via shortcut
    expect($docsSearchModal)
        ->toContain("@open-search-modal.window=\"const d = document.getElementById('global-search-modal');")
        ->toContain('requestAnimationFrame(() => {')
        ->toContain('bg-muted/70 border border-border/70')
        ->toContain('bg-secondary text-foreground shadow-2xs ring-1 ring-border')
        ->not->toContain('before:bg-primary')
        ->not->toContain('before:w-1')
        ->not->toContain('bg-accent')
        ->not->toContain('text-accent-foreground');

    expect($panelSearchStub)
        ->not->toContain('@keydown.window.prevent.cmd.k')
        ->not->toContain('@keydown.window.prevent.ctrl.k')
        ->toContain("@open-search-modal.window=\"const d = document.getElementById('global-search-modal');")
        ->toContain('bg-muted/70 border border-border/70')
        ->toContain('bg-secondary text-foreground shadow-2xs ring-1 ring-border')
        ->not->toContain('before:bg-primary')
        ->not->toContain('before:w-1')
        ->not->toContain('bg-accent')
        ->not->toContain('text-accent-foreground');

    // CRUD create buttons include Alt+N shortcut target (modal, sheet, resource)
    expect(substr_count($crudCmd, 'vibe:shortcut:add="true"') + substr_count($crudCmd, 'vibe:shortcut:add=\\"true\\"'))->toBe(3);
});

test('vibeui skill and mcp registry document direct shortcut.js editing to add or remove shortcuts', function () {
    $skillMd = File::get(base_path('.agents/skills/vibeui/SKILL.md'));
    $shortcutRefMd = File::get(base_path('.agents/skills/vibeui/references/shortcuts.md'));
    $cliRefMd = File::get(base_path('.agents/skills/vibeui/references/cli-and-theming.md'));

    expect($skillMd)
        ->toContain('resources/js/vibe/shortcut.js')
        ->toContain('SHORTCUT_DEFINITIONS')
        ->toContain('VibeShortcut?.add')
        ->toContain('./references/shortcuts.md');

    expect($shortcutRefMd)
        ->toContain('resources/js/vibe/shortcut.js')
        ->toContain('How to Add Shortcuts')
        ->toContain('How to Remove or Disable Shortcuts')
        ->toContain('SHORTCUT_DEFINITIONS')
        ->toContain('VibeShortcut.register');

    expect($cliRefMd)
        ->toContain('resources/js/vibe/shortcut.js');

    $guides = app(VibeMetadataRegistry::class)->guides->rulesAndGuides('shortcuts');
    expect($guides['topic'])->toBe('shortcuts')
        ->and($guides['shortcuts_markdown'])->toContain('SHORTCUT_DEFINITIONS')
        ->and($guides['js_and_overlays']['keyboard_shortcuts']['editable_source'])->toContain('shortcut.js');
});

test('shortcut docs page and translations render cleanly with en and id parity', function () {
    $idTranslations = require lang_path('id/docs/shortcut.php');
    $enTranslations = require lang_path('en/docs/shortcut.php');

    $idKeys = array_keys(Arr::dot($idTranslations));
    $enKeys = array_keys(Arr::dot($enTranslations));
    sort($idKeys);
    sort($enKeys);

    expect($idKeys)->toBe($enKeys);

    foreach (['id', 'en'] as $locale) {
        $html = $this->withSession(['locale' => $locale])
            ->get(route('docs.shortcut.index'))
            ->assertOk()
            ->getContent();

        expect($html)
            ->toContain('resources/js/vibe/shortcut.js')
            ->toContain('SHORTCUT_DEFINITIONS')
            ->toContain('VibeShortcut.add')
            ->toContain('VibeShortcut.register')
            ->toContain('vibe:shortcut:search')
            ->toContain('vibe:shortcut:add')
            ->toContain('vibe:shortcut:ignore')
            ->not->toContain('<\vibe:');

        $this->withSession(['locale' => $locale])
            ->get(route('docs.directories.index'))
            ->assertOk()
            ->assertSee('shortcut.js', false);
    }
});
