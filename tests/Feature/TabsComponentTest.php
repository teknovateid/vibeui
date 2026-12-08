<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

test('renders basic tabs with list, tab buttons, and panels', function () {
    $template = <<<'BLADE'
        <vibe:tabs selected="livewire" default="livewire" layout="rows" variant="pill">
            <vibe:tabs.list>
                <vibe:tabs.tab name="livewire">Livewire</vibe:tabs.tab>
                <vibe:tabs.tab name="api">API</vibe:tabs.tab>
                <vibe:tabs.tab name="form">Form</vibe:tabs.tab>
            </vibe:tabs.list>
            <vibe:tabs.panel name="livewire">Panel Livewire</vibe:tabs.panel>
            <vibe:tabs.panel name="api">Panel API</vibe:tabs.panel>
            <vibe:tabs.panel name="form">Panel Form</vibe:tabs.panel>
        </vibe:tabs>
    BLADE;

    $html = Blade::render($template);

    expect($html)
        ->toContain('vibe-tabs vibe-tabs-variant-pill vibe-tabs-layout-rows')
        ->toContain('getRootEl()')
        ->toContain("getAttribute('vibe:tabs:name')")
        ->toContain("activeTab: 'livewire'")
        ->toContain('vibe:tabs:name="livewire"')
        ->toContain('vibe:tabs:name="api"')
        ->toContain('vibe:tabs:name="form"')
        ->toContain("@click=\"activeTab = 'livewire'; selectTab('livewire'")
        ->toContain("@click=\"activeTab = 'api'; selectTab('api'")
        ->toContain("@click=\"activeTab = 'form'; selectTab('form'")
        ->toContain("x-show=\"activeTab === 'livewire'\"")
        ->toContain("x-show=\"activeTab === 'api'\"")
        ->toContain("x-show=\"activeTab === 'form'\"")
        ->toContain('Panel Livewire')
        ->toContain('Panel API')
        ->toContain('Panel Form');
});

test('docs todo page renders backend integration tabs section properly', function () {
    $response = $this->get('/docs/livewire/todo');

    $response->assertStatus(200);
    $response->assertSee('vibe-tabs vibe-tabs-variant-', false);
    $response->assertSee('vibe:tabs:name="livewire"', false);
    $response->assertSee('vibe:tabs:name="api"', false);
    $response->assertSee('vibe:tabs:name="form"', false);
    $response->assertSee('selectTab(\'livewire\'', false);
    $response->assertSee('selectTab(\'api\'', false);
    $response->assertSee('selectTab(\'form\'', false);
});

test('collapsible sidebar tabs stack trigger and open menu vertically on mobile viewports', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:tabs selected="security" variant="sidebar">
            <vibe:tabs.list>
                <vibe:tabs.tab name="account" href="/settings/account" variant="sidebar">Account</vibe:tabs.tab>
                <vibe:tabs.tab name="security" href="/settings/security" variant="sidebar" :active="true">Security</vibe:tabs.tab>
            </vibe:tabs.list>
            <div class="flex-1">Body</div>
        </vibe:tabs>
    BLADE);

    expect($html)
        ->toContain('max-md:flex-col max-md:overflow-visible')
        ->toContain('max-md:flex max-md:flex-col max-md:gap-0.5 max-md:w-full max-md:pt-1')
        ->toContain('max-md:w-full max-md:justify-start max-md:text-left');

    $settingsTabs = file_get_contents(resource_path('views/docs/settings/tabs.blade.php'));
    $settingsStubTabs = file_get_contents(base_path('packages/vibe/stubs/resources/views/panel/settings/tabs.blade.php'));
    $settingsIndex = file_get_contents(resource_path('views/docs/settings/index.blade.php'));

    foreach ([$settingsTabs, $settingsStubTabs, $settingsIndex] as $source) {
        expect($source)
            ->toContain('flex flex-col overflow-visible')
            ->not->toContain('flex-row md:flex-col');
    }
});
