<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Teknovate\VibeUi\Commands\InstallCommand;
use Teknovate\VibeUi\Mcp\Parsers\BladePropParser;
use Teknovate\VibeUi\Mcp\Registry\ComponentRegistry;
use Teknovate\VibeUi\Support\AssetPublisher;

test('calendar component renders schedule grid, toolbar, category pills, slots, and Top-Layer detail modal cleanly', function () {
    app()->setLocale('en');

    $events = [
        ['id' => 1, 'title' => 'Architecture Sync', 'start' => '2026-12-12T09:00', 'end' => '2026-12-12T10:00', 'category' => 'eng', 'location' => 'Room 101'],
        ['id' => 2, 'title' => 'Release Freeze', 'start' => '2026-12-12', 'end' => '2026-12-14', 'allDay' => true, 'color' => 'success'],
    ];
    $categories = [
        ['key' => 'eng', 'label' => 'Engineering', 'color' => 'primary'],
        ['key' => 'design', 'label' => 'Design', 'color' => 'violet'],
    ];

    $html = Illuminate\Support\Facades\Blade::render(<<<'BLADE'
<vibe:calendar
    id="sprint-cal"
    :events="$events"
    :categories="$categories"
    date="2026-12-12"
    :searchable="true"
>
    <x-slot:headerStart><span>Q4 Sprint</span></x-slot:headerStart>
    <x-slot:headerEnd><button type="button">Export</button></x-slot:headerEnd>
</vibe:calendar>
@stack('head')
BLADE, ['events' => $events, 'categories' => $categories]);

    expect($html)
        ->toContain('id="sprint-cal"')
        ->toContain('vibe:calendar="sprint-cal"')
        ->toContain('vibe-calendar')
        ->toContain('role="toolbar"')
        ->toContain('focusgroup="toolbar wrap"')
        ->toContain('role="grid"')
        ->toContain('role="gridcell"')
        ->toContain('Q4 Sprint')
        ->toContain('Export')
        ->toContain('closedby="any"')
        ->toContain('vibe-calendar-dialog')
        ->toContain('vibe-calendar-context-menu')
        ->toContain('focusgroup="menu nomemory"')
        ->toContain('window.VibeCalendarI18n')
        ->not->toContain('pill');
});

test('calendar supports variants, localized EN/ID strings, and clean Blade source conventions', function () {
    foreach (['en', 'id'] as $locale) {
        app()->setLocale($locale);
        $html = Illuminate\Support\Facades\Blade::render('<vibe:calendar variant="bordered" :detailModal="false" />');

        expect($html)
            ->toContain(__('vibe/calendar.today', [], $locale))
            ->toContain(__('vibe/calendar.views.month', [], $locale))
            ->toContain(__('vibe/calendar.views.agenda', [], $locale))
            ->not->toContain('vibe-calendar-dialog');
    }

    $noCtxHtml = Illuminate\Support\Facades\Blade::render('<vibe:calendar variant="minimal" :detailModal="false" :contextMenu="false" />');
    expect($noCtxHtml)
        ->toContain('vibe-calendar-minimal')
        ->not->toContain('vibe-calendar-context-menu')
        ->not->toContain('<dialog');

    $bladeSource = File::get(resource_path('views/vibe/calendar/index.blade.php'));
    $headerSource = File::get(resource_path('views/vibe/calendar/header.blade.php'));
    $monthSource = File::get(resource_path('views/vibe/calendar/month.blade.php'));
    $timegridSource = File::get(resource_path('views/vibe/calendar/timegrid.blade.php'));
    $agendaSource = File::get(resource_path('views/vibe/calendar/agenda.blade.php'));
    $modalSource = File::get(resource_path('views/vibe/calendar/modal.blade.php'));
    $contextMenuSource = File::get(resource_path('views/vibe/calendar/context-menu.blade.php'));
    $jsSource = File::get(resource_path('js/vibe/calendar.js'));

    expect($bladeSource.$headerSource.$monthSource.$timegridSource.$agendaSource.$modalSource.$contextMenuSource)
        ->toContain('resources/js/vibe/calendar.js')
        ->not->toContain('data-')
        ->not->toContain('pill')
        ->not->toContain('variant="outline"');

    expect($monthSource)
        ->toContain('monthCells')
        ->toContain('border-l-[3px]')
        ->toContain('line-clamp-2');

    expect($modalSource)
        ->toContain('<vibe:input')
        ->toContain('<vibe:checkbox')
        ->toContain('<vibe:date-time')
        ->toContain('<vibe:select')
        ->toContain('<vibe:textarea')
        ->toContain('<vibe:modal.content')
        ->toContain('<vibe:modal.footer');

    expect($contextMenuSource)
        ->toContain('<vibe:context.item');

    expect($jsSource)
        ->toContain('parsePlainDateTime')
        ->toContain('addDays')
        ->toContain('addMonths')
        ->toContain('getDayTimedBlocks')
        ->toContain('handleGridKeydown')
        ->toContain('openContextMenu')
        ->toContain('openCreateEventModal')
        ->toContain('openEditEventModal')
        ->toContain('deleteCalendarEvent')
        ->toContain('vibe:calendar-event-click')
        ->toContain('vibe:calendar-date-click')
        ->toContain('vibe:calendar-view-change')
        ->toContain('vibe:calendar-navigate')
        ->toContain('vibe:calendar-event-create')
        ->toContain('vibe:calendar-event-update')
        ->toContain('vibe:calendar-event-delete');
});

test('AssetPublisher, InstallCommand, ComponentRegistry, and artisan publish support calendar', function () {
    expect(AssetPublisher::COMPONENT_ASSET_MAP['calendar'] ?? null)
        ->toBe(['js' => ['calendar.js']]);

    $assets = (new InstallCommand)->getVibeAssets();
    expect($assets)->toContain('resources/js/vibe/calendar.js');

    $this->artisan('vibe:component', ['name' => 'calendar', '--silent' => true])
        ->assertSuccessful();

    $registry = new ComponentRegistry(
        new BladePropParser,
        base_path('packages/vibe'),
        base_path(),
    );
    $schema = $registry->get('calendar');

    expect($schema)->not->toBeNull()
        ->and($schema['category'] ?? null)->toBe('Data Display, Feedback & Utilities');
});

test('docs calendar page renders 200 across en and id locales', function () {
    foreach (['en', 'id'] as $locale) {
        $this->withSession(['locale' => $locale])
            ->get(route('docs.calendar.index'))
            ->assertStatus(200)
            ->assertSee('vibe-calendar', false)
            ->assertSee('referensi-props', false)
            ->assertSee('php artisan vibe:component calendar', false);
    }
});
