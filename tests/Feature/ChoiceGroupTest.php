<?php

declare(strict_types=1);

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;

test('checkbox.group renders check-all trigger, custom string label, disabled fieldset, and nested checkbox.all', function () {
    app()->setLocale('id');
    $indonesianDefaultHtml = Blade::render(<<<'BLADE'
        <vibe:checkbox.group label="Hak Akses" check-all orientation="grid" :columns="1" :disabled="true">
            <vibe:checkbox name="perms[]" value="read" label="Read" checked />
            <vibe:checkbox name="perms[]" value="write" label="Write" />
        </vibe:checkbox.group>
    BLADE);

    expect($indonesianDefaultHtml)
        ->toContain('vibe-checkbox-group')
        ->toContain('vibe:choice-group="checkbox"')
        ->toContain('Pilih semua')
        ->toContain('data-vibe-group-all="true"')
        ->toContain('grid-cols-1')
        ->toContain('disabled');

    app()->setLocale('en');
    $stringShorthandHtml = Blade::render(<<<'BLADE'
        <vibe:checkbox.group label="Modules" check-all="Select all modules">
            <vibe:checkbox name="mods[]" value="a" label="Module A" />
        </vibe:checkbox.group>
    BLADE);

    expect($stringShorthandHtml)
        ->toContain('Select all modules')
        ->toContain('data-vibe-group-all="true"');

    $customAllHtml = Blade::render(<<<'BLADE'
        <vibe:checkbox.group label="Scopes">
            <vibe:checkbox.all variant="success" label="Grant all" />
            <vibe:checkbox name="scopes[]" value="read" label="Read" checked />
        </vibe:checkbox.group>
    BLADE);

    expect($customAllHtml)
        ->toContain('Grant all')
        ->toContain('data-vibe-group-all="true"')
        ->toContain('peer-checked:bg-success');
});

test('switch.group and switch.all render accessible switch toggles with group attributes', function () {
    app()->setLocale('en');
    $html = Blade::render(<<<'BLADE'
        <vibe:switch.group label="Notification Channels" check-all check-all-label="Enable all channels" orientation="grid" :columns="2">
            <vibe:switch name="email" label="Email" checked />
            <vibe:switch name="push" label="Push" />
        </vibe:switch.group>
    BLADE);

    expect($html)
        ->toContain('vibe-switch-group')
        ->toContain('vibe:choice-group="switch"')
        ->toContain('Enable all channels')
        ->toContain('data-vibe-group-all="true"')
        ->toContain('role="switch"')
        ->toContain('switch');

    $customSwitchAllHtml = Blade::render(<<<'BLADE'
        <vibe:switch.group>
            <vibe:switch.all labelPlacement="justify" variant="success" label="Toggle all alerts" />
            <vibe:switch name="s1" labelPlacement="justify" label="Login alerts" />
        </vibe:switch.group>
    BLADE);

    expect($customSwitchAllHtml)
        ->toContain('Toggle all alerts')
        ->toContain('justify-between')
        ->toContain('data-vibe-group-all="true"')
        ->toContain('peer-checked:bg-success');
});

test('checkbox and switch blade and react docs render group check-all examples with full en/id parity', function () {
    foreach (['vibe/common.php', 'docs/checkbox.php', 'docs/switch.php', 'docs/react/forms.php'] as $file) {
        $en = require lang_path("en/{$file}");
        $id = require lang_path("id/{$file}");
        expect(array_keys(Arr::dot($en)))->toBe(array_keys(Arr::dot($id)));
    }

    foreach (['en', 'id'] as $locale) {
        $this->withSession(['locale' => $locale])->get('/docs/blade/checkbox')
            ->assertStatus(200)
            ->assertSee('id="checkbox-group"', false)
            ->assertSee('vibe:choice-group="checkbox"', false)
            ->assertSee('data-vibe-group-all="true"', false)
            ->assertSee('api-checkbox-all-props', false);

        $this->withSession(['locale' => $locale])->get('/docs/blade/switch')
            ->assertStatus(200)
            ->assertSee('id="switch-group"', false)
            ->assertSee('vibe:choice-group="switch"', false)
            ->assertSee('data-vibe-group-all="true"', false)
            ->assertSee('api-switch-group-props', false)
            ->assertSee('api-switch-all-props', false);

        $checkboxHtml = $this->withSession(['locale' => $locale])->get('/docs/react/checkbox')
            ->assertStatus(200)
            ->getContent();
        preg_match('/<script\s+id="vibe-react-docs-payload"\s+type="application\/json">(.*?)<\/script>/s', $checkboxHtml, $cbMatch);
        $cbPayload = json_decode($cbMatch[1] ?? '{}', true, 512, JSON_THROW_ON_ERROR);
        expect(array_column($cbPayload['page']['sections'] ?? [], 'id'))->toContain('group');
        expect(json_encode($cbPayload['page'], JSON_THROW_ON_ERROR))
            ->toContain('CheckboxGroupAll')
            ->toContain('checkAll');

        $switchHtml = $this->withSession(['locale' => $locale])->get('/docs/react/switch')
            ->assertStatus(200)
            ->getContent();
        preg_match('/<script\s+id="vibe-react-docs-payload"\s+type="application\/json">(.*?)<\/script>/s', $switchHtml, $swMatch);
        $swPayload = json_decode($swMatch[1] ?? '{}', true, 512, JSON_THROW_ON_ERROR);
        expect(array_column($swPayload['page']['sections'] ?? [], 'id'))->toContain('group');
        expect(json_encode($swPayload['page'], JSON_THROW_ON_ERROR))
            ->toContain('SwitchGroup')
            ->toContain('SwitchGroupAll');
    }
});

test('core.js choice-group runtime and react exports expose group check-all support', function () {
    $coreJs = File::get(resource_path('js/vibe/core.js'));
    expect($coreJs)
        ->toContain('export function initChoiceGroups()')
        ->toContain('vibe:choice-group')
        ->toContain('data-vibe-group-all="true"')
        ->toContain('vibe:group-change')
        ->toContain("master.indeterminate = mode === 'checkbox' ? isMixed : false;");

    $reactIndex = File::get(resource_path('js/react/index.ts'));
    expect($reactIndex)
        ->toContain('CheckboxGroupAll')
        ->toContain('SwitchGroup')
        ->toContain('SwitchGroupAll');
});
