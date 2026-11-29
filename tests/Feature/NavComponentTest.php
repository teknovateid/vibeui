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
        ->toContain('col-start-1 row-start-1 inline-flex items-center justify-center size-5')
        ->not->toContain('group-hover/nav-label:inline-flex')
        ->not->toContain('group-hover/nav-label:hidden')
        ->not->toContain('group-hover/nav-item:inline-flex');
});
