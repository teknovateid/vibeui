<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

test('modal uses native top-layer dialog with closedby and removes body scroll lock', function () {
    $dismissible = Blade::render('<vibe:modal id="m1">Hello</vibe:modal>');
    $locked = Blade::render('<vibe:modal id="m2" :dismissible="false">Locked</vibe:modal>');

    expect($dismissible)
        ->toContain('<dialog id="m1" closedby="any"')
        ->toContain('vibe-modal')
        ->toContain('@cancel.prevent=')
        ->not->toContain('role="dialog"')
        ->not->toContain("document.body.classList.add('overflow-hidden')")
        ->not->toContain('@keydown.escape.window');

    expect($locked)->toContain('<dialog id="m2" closedby="none"');
});

test('form confirm password modal and image lightbox use native dialog element', function () {
    $formHtml = Blade::render('<vibe:form action="/save" :confirm-password="true">Body</vibe:form>');
    $lightboxHtml = Blade::render('<vibe:image.lightbox />');

    expect($formHtml)
        ->toContain('<dialog x-ref="confirmPasswordDialog"')
        ->toContain('closedby="any"')
        ->not->toContain('role="dialog"');

    expect($lightboxHtml)
        ->toContain('<dialog')
        ->toContain('closedby="any"')
        ->not->toContain('role="dialog"');
});

test('vibeStyles emits color-scheme meta tag and syncs it via external init script', function () {
    $headHtml = Blade::render('@vibeStyles');
    $initJs = file_get_contents(public_path('vibe/init.js'));

    expect($headHtml)
        ->toContain('<meta name="color-scheme" content="light dark">')
        ->toContain('<script id="vibe-init-script" src="'.asset('vibe/init.js'));

    expect($initJs)
        ->toContain('meta[name="color-scheme"]');
});

test('switch renders native html switch attribute alongside accessibility metadata', function () {
    $html = Blade::render('<vibe:switch name="alerts" label="Alerts" description="Enable notices" error="Required" />');

    expect($html)
        ->toContain('<input')
        ->toContain('type="checkbox"')
        ->toContain('switch')
        ->toContain('role="switch"')
        ->toContain('aria-invalid="true"')
        ->toContain('aria-describedby="')
        ->toContain('role="alert"');
});

test('toast renders manual popover top-layer container, clears ua inset centering, and exposes polite live regions', function () {
    $html = Blade::render('<vibe:toast position="top-right" />');

    expect($html)
        ->toContain('popover="manual"')
        ->toContain('vibe-toast-popover')
        ->toContain('inset-auto')
        ->toContain("'top-right': 'top-0 left-0 right-0 bottom-auto sm:left-auto sm:right-0'")
        ->toContain('w-full sm:w-fit')
        ->toContain('py-0 px-3.5 sm:px-0')
        ->toContain('w-full sm:w-100')
        ->toContain('role="region"')
        ->toContain('role="status"')
        ->toContain('aria-live="polite"')
        ->toContain('@focusin="onFocusIn()"')
        ->toContain('@focusout="onFocusOut($event)"')
        ->toContain("success: 'bg-card/95 text-card-foreground border border-success/30'")
        ->toContain("info: 'bg-card/95 text-card-foreground border border-info/30'");

    expect(file_get_contents(resource_path('css/vibe/vibe.css')))
        ->toContain('[popover].vibe-toast-popover')
        ->toContain('inset: auto;')
        ->toContain('margin: 0;');
});

test('alert renders alertdialog semantics and escape dismissal handler', function () {
    $html = Blade::render('<vibe:alert />');

    expect($html)
        ->toContain('role="alertdialog"')
        ->toContain('aria-modal="true"')
        ->toContain(':aria-labelledby=')
        ->toContain(':aria-describedby=')
        ->toContain('@keydown.escape.window=');
});

test('table renders keyboard-accessible scroll region and sortable buttons without tabindex minus one', function () {
    $html = Blade::render('<vibe:table caption="Users"><vibe:table.header><vibe:table.column :sortable="true" :sorted="true" direction="asc">Name</vibe:table.column><vibe:table.column :sortable="true">Email</vibe:table.column></vibe:table.header><tbody><tr><td>Alice</td><td>a@example.com</td></tr></tbody></vibe:table>');

    expect($html)
        ->toContain('role="region"')
        ->toContain('tabindex="0"')
        ->toContain('aria-label="Users"')
        ->toContain('vibe:table:status')
        ->toContain('aria-sort="ascending"')
        ->not->toContain('aria-sort="none"')
        ->not->toContain('tabindex="-1"')
        ->not->toContain('pointer-events-none');
});

test('input components expose accessible error linking and remove password toggle negative tabindex', function () {
    $inputHtml = Blade::render('<vibe:input name="secret" type="password" viewable label="Secret" description="Min 8 chars" error="Too short" />');
    $textareaHtml = Blade::render('<vibe:textarea name="bio" label="Bio" :auto-resize="true" error="Required" />');

    expect($inputHtml)
        ->toContain('vibe:error="secret-error"')
        ->toContain('aria-invalid="true"')
        ->toContain('aria-describedby="secret-error secret-description"')
        ->toContain('id="secret-error"')
        ->not->toContain('tabindex="-1"');

    expect($textareaHtml)
        ->toContain('field-sizing: content;')
        ->toContain('aria-invalid="true"')
        ->toContain('vibe:error="bio-error"');
});

test('dropdown exposes aria-haspopup, expanded state, and unique ids across instances', function () {
    $html = Blade::render('<vibe:dropdown keyboard><x-slot:trigger><button type="button">Menu</button></x-slot:trigger><vibe:dropdown.content><vibe:dropdown.item>One</vibe:dropdown.item></vibe:dropdown.content></vibe:dropdown><vibe:dropdown><x-slot:trigger><button type="button">Two</button></x-slot:trigger><vibe:dropdown.content /></vibe:dropdown>');

    preg_match_all('/id="(dropdown-[^"]+)"/', $html, $matches);
    expect(count($matches[1] ?? []))->toBe(2);
    expect($matches[1][0])->not->toBe($matches[1][1]);

    expect($html)
        ->toContain('aria-haspopup="menu"')
        ->toContain(':aria-expanded=')
        ->toContain('@keydown.home.window=');
});

test('vibe component command excludes internal partials directory while partials still render', function () {
    $this->artisan('vibe:component', ['name' => 'partials'])
        ->expectsOutputToContain("Component 'partials' not found.")
        ->assertSuccessful();

    expect(Blade::render('<vibe:partials.field-label for="email" label="Email" :required="true" />'))
        ->toContain('for="email"')
        ->toContain('*');

    expect(file_get_contents(base_path('packages/vibe/src/Commands/CleanCommand.php')))
        ->toContain("'partials'");
});

test('switch thumb pairs background tokens with contrasting foreground text classes across light, dark, on, and off states', function () {
    $primaryHtml = Blade::render('<vibe:switch label="Theme" />');
    $secondaryHtml = Blade::render('<vibe:switch variant="secondary" label="Neutral" />');
    $warningHtml = Blade::render('<vibe:switch variant="warning" label="Caution" />');

    expect($primaryHtml)
        ->toContain('bg-white text-zinc-900 dark:bg-zinc-200 dark:text-zinc-900 dark:peer-checked:bg-primary-foreground dark:peer-checked:text-primary');

    expect($secondaryHtml)
        ->toContain('bg-white text-zinc-900 dark:bg-zinc-200 dark:text-zinc-900 dark:peer-checked:bg-secondary-foreground dark:peer-checked:text-zinc-900');

    expect($warningHtml)
        ->toContain('bg-white text-zinc-900 dark:bg-zinc-200 dark:text-zinc-900 dark:peer-checked:bg-warning-foreground dark:peer-checked:text-zinc-100');

    $reactSwitch = file_get_contents(resource_path('js/react/components/Switch.tsx'));
    expect($reactSwitch)
        ->toContain('dark:text-zinc-900 dark:peer-checked:bg-primary-foreground dark:peer-checked:text-primary')
        ->toContain('dark:text-zinc-900 dark:peer-checked:bg-warning-foreground dark:peer-checked:text-zinc-100');
});
