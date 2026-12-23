<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;

test('modal supports xs size, removes shadow-2xs override on default variant, hides close svg, and hardens modal.js', function () {
    $xsHtml = Blade::render('<vibe:modal id="m-xs" size="xs">XS Content</vibe:modal>');
    $defaultHtml = Blade::render('<vibe:modal id="m-default" :dismissible="true"><vibe:modal.header>Header</vibe:modal.header><vibe:modal.content id="m-desc">Body</vibe:modal.content></vibe:modal>');
    $lockedHtml = Blade::render('<vibe:modal id="m-locked" :dismissible="false">Locked</vibe:modal>');

    expect($xsHtml)->toContain('sm:max-w-xs');
    expect($defaultHtml)
        ->toContain('shadow-2xl')
        ->not->toContain('shadow-2xs')
        ->toContain('closedby="any"')
        ->toContain('aria-describedby')
        ->toContain('aria-hidden="true"');
    expect($lockedHtml)->toContain('closedby="none"');

    $modalJs = File::get(resource_path('js/vibe/modal.js'));
    expect($modalJs)
        ->toContain('function hasOpenAutoPopover()')
        ->toContain("dialog.returnValue = ''")
        ->toContain("dialog.querySelector('[autofocus]')");
});

test('sheet exposes accessible close button, toggle aria-expanded, separator keyboard resize, and focus restoration', function () {
    $html = Blade::render('<vibe:sheet id="s-resize" layout="relative" :resizable="true" :show-toggle="true" :dismissible-button="true"><vibe:sheet.content>Body</vibe:sheet.content></vibe:sheet>');

    expect($html)
        ->toContain('vibe-sheet-toggle')
        ->toContain('aria-expanded="state === \'expanded\' ? \'true\' : \'false\'"')
        ->toContain('aria-hidden="true"')
        ->toContain('vibe-sheet-resize-handle')
        ->toContain('role="separator"')
        ->toContain('tabindex="0"')
        ->toContain('aria-label="Resize panel"')
        ->toContain(':aria-orientation="isHorizontal ? \'vertical\' : \'horizontal\'"')
        ->toContain('@keydown="stepResize($event)"');

    $sheetJs = File::get(resource_path('js/vibe/sheet.js'));
    expect($sheetJs)
        ->toContain('stepResize(e)')
        ->toContain('_previousFocus')
        ->toContain("sheetEl?.querySelector('[autofocus]')");
});

test('dropdown enables keyboard nav by default, exposes trigger & sub ARIA, aligns, and renders hr dividers', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:dropdown id="dd-parity">
            <vibe:dropdown.trigger>Actions</vibe:dropdown.trigger>
            <vibe:dropdown.items align="top-end">
                <vibe:dropdown.item>Rename</vibe:dropdown.item>
                <vibe:dropdown.divider />
                <vibe:dropdown.sub label="Export" align="left" width="sm">
                    <vibe:dropdown.item>CSV</vibe:dropdown.item>
                </vibe:dropdown.sub>
            </vibe:dropdown.items>
        </vibe:dropdown>
    BLADE);

    expect($html)
        ->toContain('@keydown.down.window="focusNext($event)"')
        ->toContain('@keydown.home.window="focusFirst($event)"')
        ->toContain('@keydown.tab="if (open) close()"')
        ->toContain('aria-haspopup="menu"')
        ->toContain(':aria-controls="id + \'-menu\'"')
        ->toContain(':id="id + \'-menu\'"')
        ->toContain('bottom-full mb-2 right-0 origin-bottom-right')
        ->toContain('<hr aria-hidden="true"')
        ->toContain('vibe-dropdown-divider')
        ->toContain('vibe-dropdown-sub-trigger')
        ->toContain('aria-expanded="subOpen ? \'true\' : \'false\'"')
        ->toContain('tabindex="-1"')
        ->toContain('@keydown.escape.prevent.stop="if (subOpen) closeSub(true)"');

    // Trigger with button puts ARIA attributes on the <button>, not the wrapper <div>
    $buttonTriggerHtml = Blade::render('<vibe:dropdown><x-slot:trigger><button type="button">Menu</button></x-slot:trigger><vibe:dropdown.items /></vibe:dropdown>');
    expect($buttonTriggerHtml)
        ->toMatch('/<button[^>]*aria-haspopup="menu"/')
        ->not->toMatch('/<div[^>]*aria-haspopup="menu"[^>]*class="[^"]*vibe-dropdown-trigger/');

    // Trigger with plain <div> (like sidebar profile card) adds role="button" and tabindex="0"
    $divTriggerHtml = Blade::render('<vibe:dropdown><x-slot:trigger><div>Profile Card</div></x-slot:trigger><vibe:dropdown.items /></vibe:dropdown>');
    expect($divTriggerHtml)
        ->toMatch('/<div[^>]*role="button"[^>]*tabindex="0"[^>]*aria-haspopup="menu"/');
});

test('context menu supports keyboard nav, aria-label, z-50 stacking, hr divider, and accessible submenu', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:context.menu id="ctx-parity" label="Row actions">
            <vibe:context.item>Inspect</vibe:context.item>
            <vibe:context.divider />
            <vibe:context.sub label="Share" align="left">
                <vibe:context.item>Copy link</vibe:context.item>
            </vibe:context.sub>
            <vibe:context.item.delete action="noop()" />
        </vibe:context.menu>
    BLADE);

    expect($html)
        ->toContain('aria-label="Row actions"')
        ->toContain('z-index: 50')
        ->toContain('flex flex-col gap-0.5')
        ->toContain('@keydown.down.window="focusNext($event)"')
        ->toContain('@keydown.tab="if (open) close()"')
        ->toContain('<hr aria-hidden="true"')
        ->toContain('vibe-context-divider')
        ->toContain('aria-haspopup="menu"')
        ->toContain('aria-expanded="subOpen ? \'true\' : \'false\'"')
        ->toContain('@keydown.escape.prevent.stop="if (subOpen) closeSub(true)"')
        ->toContain('aria-hidden="true"');
});

test('vibe.css hides closed sheet dialogs and keeps single dialog scroll-chaining rules', function () {
    $vibeCss = File::get(resource_path('css/vibe/vibe.css'));

    expect($vibeCss)
        ->toContain('dialog.vibe-modal:not([open]),')
        ->toContain('dialog.vibe-sheet:not([open]) {')
        ->toContain('overscroll-behavior: contain;');

    expect(substr_count($vibeCss, "    dialog:modal {\n"))->toBe(1);
});
