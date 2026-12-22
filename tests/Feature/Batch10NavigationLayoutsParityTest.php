<?php

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Blade;

test('vibe:nav renders landmark label, active aria-current, aria-controls on collapsibles, and keyboardable pin controls', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:nav id="main-nav" pinnable>
            <vibe:nav.pinned title="Pinned Items" />
            <vibe:nav.label title="Core" :persist="false" />
            <vibe:nav.item href="/home" active>Home</vibe:nav.item>
            <vibe:nav.group title="Settings" :open="false">
                <vibe:nav.item href="/settings/team">Team</vibe:nav.item>
            </vibe:nav.group>
            <vibe:nav.history />
        </vibe:nav>
    BLADE);

    expect($html)
        ->toContain('aria-label="Navigation"')
        ->toContain('aria-current="page"')
        ->toContain('focus-visible:ring-2')
        ->toContain(':aria-expanded="open ? \'true\' : \'false\'"')
        ->toContain('aria-controls="nav-group-grid-')
        ->toContain('aria-controls="nav-label-grid-')
        ->toContain('aria-controls="nav-pinned-grid-')
        ->toContain('aria-controls="nav-history-grid-')
        ->toContain('role="button"')
        ->toContain('tabindex="0"')
        ->toContain(':aria-pressed=');
});

test('vibe:breadcrumb renders list-none, focus-visible ring with z-index lift, forced-colors underline, and sanitized titleTag', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:breadcrumb title="Projects" title-tag="h1!">
            <vibe:breadcrumb.item href="/projects">Projects</vibe:breadcrumb.item>
            <vibe:breadcrumb.item href="/projects/alpha" active>Alpha</vibe:breadcrumb.item>
        </vibe:breadcrumb>
    BLADE);

    expect($html)
        ->toContain('<h1')
        ->toContain('list-none p-0 m-0')
        ->toContain('focus-visible:ring-2')
        ->toContain('focus-visible:z-1')
        ->toContain('forced-colors:underline')
        ->toContain('aria-current="page"');
});

test('vibe:pagination emits root-only class, secondary buttons, aria-current on current page, and decorative SVGs', function () {
    $paginator = new LengthAwarePaginator(
        range(1, 30),
        100,
        10,
        2,
        ['path' => '/items']
    );

    $html = Blade::render('<vibe:pagination :paginator="$paginator" class="mt-4" />', ['paginator' => $paginator]);
    $linksHtml = $paginator->links('vibe.pagination.index', ['scrollTo' => false])->toHtml();

    expect(substr_count($html, 'class="vibe-pagination'))->toBe(1)
        ->and($html)
        ->toContain('mt-4')
        ->toContain('aria-current="page"')
        ->toContain('bg-secondary')
        ->toContain('aria-hidden="true"')
        ->not->toContain('variant="outline"')
        ->and($linksHtml)
        ->toContain('class="vibe-pagination"')
        ->toContain('aria-current="page"')
        ->toContain('role="navigation"');
});

test('vibe:toc and vibe:toc.item render accessible landmarks, aria-current, reduced-motion handling, and scroll-target-group CSS', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:toc id="page-toc" title="On this page" collapsible>
            <vibe:toc.item href="#intro" active>Introduction</vibe:toc.item>
            <vibe:toc.item href="#details" depth="2">Details</vibe:toc.item>
        </vibe:toc>
    BLADE);

    expect($html)
        ->toContain('aria-label="On this page"')
        ->toContain('aria-controls="page-toc-mobile-list"')
        ->toContain('id="page-toc-mobile-list"')
        ->toContain('aria-current="location"')
        ->toContain("tabindex', '-1'")
        ->toContain('prefers-reduced-motion: reduce')
        ->toContain('ps-5');

    $css = file_get_contents(resource_path('css/vibe/vibe.css'));
    expect($css)
        ->toContain('@supports (scroll-target-group: auto)')
        ->toContain('.vibe-toc-items');
});

test('layouts expose aria-controls on sidebar toggles and skip-to-content link in base shell', function () {
    $sidebarHtml = Blade::render('<x-docs.layouts.sidebar sidebarId="main-sidebar"><div>Content</div></x-docs.layouts.sidebar>');
    expect($sidebarHtml)
        ->toContain('aria-controls="main-sidebar"')
        ->toContain('href="#vibe-main-content"')
        ->toContain('Skip to content');

    $classicHtml = Blade::render('<x-docs.layouts.sidebar-classic sidebarId="classic-sidebar"><div>Content</div></x-docs.layouts.sidebar-classic>');
    expect($classicHtml)
        ->toContain('aria-controls="classic-sidebar"')
        ->toContain('href="#vibe-main-content"');
});
