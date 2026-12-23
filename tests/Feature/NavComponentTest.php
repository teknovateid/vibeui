<?php

use Illuminate\Support\Facades\Blade;

test('nav renders with variant, density, and indicator classes', function () {
    $html = Blade::render(
        '<vibe:nav id="test-nav" variant="primary" density="compact" indicator>Nav Content</vibe:nav>'
    );

    expect($html)
        ->toContain('id="test-nav"')
        ->toContain('nav-variant-primary')
        ->toContain('nav-density-compact')
        ->toContain('nav-indicator');
});

test('nav item renders with default active tokens and icon currentColor', function () {
    $html = Blade::render(
        <<<'BLADE'
        <vibe:nav.item href="/dashboard" active>
            <x-slot:icon>
                <svg><path d="M0 0h24v24H0z"/></svg>
            </x-slot:icon>
            Dashboard
        </vibe:nav.item>
        BLADE
    );

    expect($html)
        ->toContain('nav-item-active')
        ->toContain('bg-[var(--nav-active-bg)]')
        ->toContain('text-[var(--nav-active-fg)]')
        ->toContain('text-current');
});

test('nav item renders primary and subtle variants when active', function () {
    $primaryHtml = Blade::render(
        '<vibe:nav.item href="/dashboard" variant="primary" active>Dashboard</vibe:nav.item>'
    );
    expect($primaryHtml)
        ->toContain('bg-primary')
        ->toContain('text-primary-foreground')
        ->toContain('nav-variant-primary');

    $subtleHtml = Blade::render(
        '<vibe:nav.item href="/dashboard" variant="subtle" active>Dashboard</vibe:nav.item>'
    );
    expect($subtleHtml)
        ->toContain('bg-muted')
        ->toContain('text-foreground')
        ->toContain('nav-variant-subtle');
});

test('nav item renders line variant with indicator pseudo element', function () {
    $html = Blade::render(
        '<vibe:nav.item href="/dashboard" variant="line" active>Dashboard</vibe:nav.item>'
    );

    expect($html)
        ->toContain('bg-transparent')
        ->toContain('before:bg-[var(--nav-indicator)]')
        ->toContain('nav-indicator');
});

test('nav item supports density options', function () {
    $compactHtml = Blade::render(
        '<vibe:nav.item href="/dashboard" density="compact">Dashboard</vibe:nav.item>'
    );
    expect($compactHtml)
        ->toContain('min-h-8')
        ->toContain('nav-density-compact');

    $relaxedHtml = Blade::render(
        '<vibe:nav.item href="/dashboard" density="relaxed">Dashboard</vibe:nav.item>'
    );
    expect($relaxedHtml)
        ->toContain('min-h-10')
        ->toContain('nav-density-relaxed');
});

test('nav group supports variant and density props', function () {
    $html = Blade::render(
        <<<'BLADE'
        <vibe:nav.group title="Settings" variant="primary" density="compact" active>
            <vibe:nav.item href="/settings/general">General</vibe:nav.item>
        </vibe:nav.group>
        BLADE
    );

    expect($html)
        ->toContain('nav-variant-primary')
        ->toContain('nav-density-compact')
        ->toContain('bg-primary')
        ->toContain('text-primary-foreground');
});

test('nav renders complete x-data attribute without premature quote termination', function () {
    $html = Blade::render(
        <<<'BLADE'
        <vibe:nav id="sidebar-footer-nav">
            <vibe:nav.item href="/docs">Docs</vibe:nav.item>
        </vibe:nav>
        BLADE
    );

    preg_match('/<nav\b[^>]*\bx-data="([^"]*)"/s', $html, $matches);
    expect($matches)->toHaveCount(2);
    expect($matches[1])
        ->toContain('[vibe\\\\:nav\\\\:pin-type=group]')
        ->toEndWith('})()');
});

test('nav history reserves fixed dimensions across hover states without display-toggle jitter', function () {
    $html = Blade::render('<vibe:nav><vibe:nav.history /></vibe:nav>');

    expect($html)
        ->toContain('inline-grid items-center justify-items-end')
        ->toContain('col-start-1 row-start-1 inline-flex items-center justify-center size-6')
        ->not->toContain('group-hover/nav-label:inline-flex')
        ->not->toContain('group-hover/nav-label:hidden')
        ->not->toContain('group-hover/nav-item:inline-flex');

    expect(file_get_contents(resource_path('views/vibe/nav/history.blade.php')))
        ->toContain('vibe-nav-history-delete inline-flex items-center justify-center size-6');
});

test('collapsible nav sections share smooth grid transitions with inert collapsed state and reduced motion guard', function () {
    $css = file_get_contents(resource_path('css/vibe/vibe.css'));
    expect($css)
        ->toContain('.vibe-nav-collapsible.is-open')
        ->toContain('.vibe-nav-collapsible.is-ready')
        ->toContain('.vibe-nav-chevron.is-ready')
        ->toContain('@media (prefers-reduced-motion: no-preference)');

    $groupClosed = Blade::render('<vibe:nav.group title="Account"><vibe:nav.item href="/profile">Profile</vibe:nav.item></vibe:nav.group>');
    expect($groupClosed)
        ->toContain('vibe-nav-collapsible')
        ->toContain('vibe-nav-collapsible-inner')
        ->toContain('vibe-nav-collapsible-content')
        ->toContain('vibe-nav-chevron')
        ->toContain('aria-hidden="true"')
        ->toContain('inert')
        ->not->toContain('vibe-nav-collapsible is-open');

    $groupOpen = Blade::render('<vibe:nav.group title="Account" :open="true"><vibe:nav.item href="/profile">Profile</vibe:nav.item></vibe:nav.group>');
    expect($groupOpen)
        ->toContain('vibe-nav-collapsible is-open')
        ->toContain('aria-hidden="false"');

    $labelHtml = Blade::render('<vibe:nav.label title="Main" :open="false"><vibe:nav.item href="/home">Home</vibe:nav.item></vibe:nav.label>');
    expect($labelHtml)
        ->toContain('vibe-nav-collapsible')
        ->toContain('vibe-nav-chevron')
        ->not->toContain('vibe-nav-collapsible is-open');

    $pinnedHtml = Blade::render('<vibe:nav.pinned :open="false" />');
    $historyHtml = Blade::render('<vibe:nav.history :open="false" />');
    expect($pinnedHtml)->toContain('vibe-nav-collapsible')->not->toContain('vibe-nav-collapsible is-open');
    expect($historyHtml)->toContain('vibe-nav-collapsible')->not->toContain('vibe-nav-collapsible is-open');
});

test('nav group renders each child link once and reuses pin svg symbols without duplicating slot markup', function () {
    $html = Blade::render(
        <<<'BLADE'
        <vibe:nav id="slim-nav" pinnable>
            <vibe:nav.group title="Components" persist>
                <vibe:nav.item href="/docs/blade/button">Button</vibe:nav.item>
                <vibe:nav.item href="/docs/blade/badge">Badge</vibe:nav.item>
            </vibe:nav.group>
        </vibe:nav>
        BLADE
    );

    expect(substr_count($html, ' href="/docs/blade/button"'))->toBe(1)
        ->and(substr_count($html, ' href="/docs/blade/badge"'))->toBe(1)
        ->and($html)->not->toContain('class="vibe-nav-group-flyout-content')
        ->and($html)->toContain('id="vibe-nav-icon-pin-solid"')
        ->and($html)->toContain('id="vibe-nav-icon-pin-outline"')
        ->and($html)->toContain('<use href="#vibe-nav-icon-pin-solid" />')
        ->and($html)->toContain('<use href="#vibe-nav-icon-pin-outline" />')
        ->and($html)->toContain('data-nav-persist="group"');
});

test('nav pin button blocks livewire pointer/mouse/click/key events in capture phase without double toggling', function () {
    $indexSource = file_get_contents(resource_path('views/vibe/nav/index.blade.php'));
    $itemHtml = Blade::render('<vibe:nav.item href="/docs/blade/button" pinnable>Button</vibe:nav.item>');
    $groupHtml = Blade::render('<vibe:nav.group title="Components" pinnable><vibe:nav.item href="/docs/blade/button">Button</vibe:nav.item></vibe:nav.group>');

    expect($indexSource)
        ->toContain('__vibeNavPinGuardInitialized')
        ->toContain("['pointerdown', 'mousedown', 'pointerup', 'mouseup'].forEach")
        ->toContain("document.addEventListener('click', function(e)")
        ->toContain("document.addEventListener('keydown', function(e)")
        ->toContain('e.stopImmediatePropagation()')
        ->toContain('data.togglePin(pinId)');

    expect($itemHtml)
        ->toContain('@click.stop.prevent')
        ->toContain('@keydown.enter.stop.prevent')
        ->toContain('@keydown.space.stop.prevent')
        ->not->toContain('@click.stop.prevent="if(typeof togglePin');

    expect($groupHtml)
        ->toContain('@click.stop.prevent')
        ->toContain('@keydown.enter.stop.prevent')
        ->toContain('@keydown.space.stop.prevent')
        ->not->toContain('@click.stop.prevent="if(typeof togglePin');
});

test('nav animates hover, pin/unpin icon morphs, and pinned shortcut entry/exit with reduced-motion support', function () {
    $vibeCss = file_get_contents(resource_path('css/vibe/vibe.css'));
    $indexSource = file_get_contents(resource_path('views/vibe/nav/index.blade.php'));
    $itemHtml = Blade::render('<vibe:nav.item href="/docs/blade/button" pinnable>Button</vibe:nav.item>');
    $groupHtml = Blade::render('<vibe:nav.group title="Components" pinnable><vibe:nav.item href="/docs/blade/button">Button</vibe:nav.item></vibe:nav.group>');
    $pinnedHtml = Blade::render('<vibe:nav.pinned />');

    expect($vibeCss)
        ->toContain('.vibe-nav :is(.vibe-nav-type-item, .vibe-nav-group-trigger)')
        ->toContain('.vibe-nav-pin-btn :is(.vibe-nav-pin-icon-pinned, .vibe-nav-pin-icon-unpinned)')
        ->toContain('.vibe-nav-pinned-items.is-ready > :is(.vibe-nav-type-item, .vibe-nav-type-group, .vibe-nav-pinned-shortcut)[data-closing]')
        ->toContain('@starting-style')
        ->toContain('@media (prefers-reduced-motion: reduce)');

    expect($indexSource)
        ->toContain('this._movePinnedItems(true);')
        ->toContain('_waitNodeAnimations(')
        ->toContain("setAttribute('data-closing', '')");

    expect($itemHtml)
        ->toContain('transition-colors duration-200')
        ->toContain('transition-[opacity,color,background-color,transform] duration-200 active:scale-90');

    expect($groupHtml)
        ->toContain('transition-colors duration-200')
        ->toContain('transition-[opacity,color,background-color,transform] duration-200 active:scale-90');

    expect($pinnedHtml)
        ->toContain(":class=\"{ 'is-ready': ready }\"");
});
