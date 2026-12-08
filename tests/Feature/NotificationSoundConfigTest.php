<?php

declare(strict_types=1);

use Illuminate\Config\Repository;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Js;
use Teknovate\VibeUi\Vibe;
use Teknovate\VibeUi\VibeServiceProvider;

test('built-in per-type mp3 sound assets exist in public and synced package paths', function () {
    $expected = [
        'alert-toast-success.mp3',
        'alert-toast-error.mp3',
        'alert-toast-warning.mp3',
        'alert-toast-info.mp3',
        'alert-confirm.mp3',
    ];

    foreach ($expected as $file) {
        expect(is_file(public_path("vibe/sounds/{$file}")))->toBeTrue("Missing public/vibe/sounds/{$file}")
            ->and(is_file(base_path("packages/vibe/public/vibe/sounds/{$file}")))->toBeTrue("Missing packages/vibe/public/vibe/sounds/{$file}");
    }
});

test('config/vibe.php and packages/vibe/config/vibe.php share identical sounds defaults', function () {
    $appConfig = require base_path('config/vibe.php');
    $pkgConfig = require base_path('packages/vibe/config/vibe.php');

    expect($appConfig['sounds'] ?? null)->toBe($pkgConfig['sounds'] ?? null)
        ->and($appConfig['sounds']['alert'] ?? null)->toHaveKeys(['success', 'error', 'warning', 'info', 'confirm'])
        ->and($appConfig['sounds']['toast'] ?? null)->toHaveKeys(['success', 'error', 'warning', 'info']);
});

test('alert and toast components resolve per-type asset URLs from config/vibe.php by default', function () {
    $alertHtml = Blade::render('<vibe:alert />');
    $toastHtml = Blade::render('<vibe:toast />');

    $resolvedAlert = Vibe::resolveSound('alert');
    $resolvedToast = Vibe::resolveSound('toast');

    expect($resolvedAlert)->toBe([
        'success' => asset('vibe/sounds/alert-toast-success.mp3'),
        'error' => asset('vibe/sounds/alert-toast-error.mp3'),
        'warning' => asset('vibe/sounds/alert-toast-warning.mp3'),
        'info' => asset('vibe/sounds/alert-toast-info.mp3'),
        'confirm' => asset('vibe/sounds/alert-confirm.mp3'),
    ])
        ->and($resolvedToast)->toBe([
            'success' => asset('vibe/sounds/alert-toast-success.mp3'),
            'error' => asset('vibe/sounds/alert-toast-error.mp3'),
            'warning' => asset('vibe/sounds/alert-toast-warning.mp3'),
            'info' => asset('vibe/sounds/alert-toast-info.mp3'),
        ])
        ->and($alertHtml)->toContain('globalSound: '.Js::from($resolvedAlert))
        ->and($toastHtml)->toContain('globalSound: '.Js::from($resolvedToast));
});

test('alert and toast have no sound when config value is null at root, channel, or type level', function () {
    config()->set('vibe.sounds', null);
    expect(Vibe::resolveSound('alert'))->toBeFalse()
        ->and(Vibe::resolveSound('toast'))->toBeFalse()
        ->and(Blade::render('<vibe:alert />'))->toContain('globalSound: false')
        ->and(Blade::render('<vibe:toast />'))->toContain('globalSound: false');

    config()->set('vibe.sounds', [
        'alert' => null,
        'toast' => [
            'success' => 'vibe/sounds/alert-toast-success.mp3',
            'error' => false,
            'warning' => null,
            'info' => '',
        ],
    ]);

    expect(Vibe::resolveSound('alert'))->toBeFalse()
        ->and(Vibe::resolveSound('toast'))->toBe([
            'success' => asset('vibe/sounds/alert-toast-success.mp3'),
            'error' => false,
            'warning' => false,
            'info' => false,
        ]);
});

test('alert and toast have no sound when sounds key or channel/type key is absent from config', function () {
    $vibe = config('vibe');
    config()->set('vibe', Arr::except($vibe, ['sounds']));

    expect(Vibe::resolveSound('alert'))->toBeFalse()
        ->and(Vibe::resolveSound('toast'))->toBeFalse()
        ->and(Blade::render('<vibe:alert />'))->toContain('globalSound: false')
        ->and(Blade::render('<vibe:toast />'))->toContain('globalSound: false');

    config()->set('vibe.sounds', [
        'alert' => [
            'success' => 'vibe/sounds/alert-toast-success.mp3',
        ],
    ]);

    expect(Vibe::resolveSound('toast'))->toBeFalse()
        ->and(Vibe::resolveSound('alert'))->toBe([
            'success' => asset('vibe/sounds/alert-toast-success.mp3'),
        ])
        ->and(Vibe::resolveSound('alert'))->not->toHaveKey('info');
});

test('VibeServiceProvider does not restore deleted sounds key when config/vibe.php exists without it', function () {
    $sandbox = sys_get_temp_dir().'/vibe-sound-config-'.uniqid();
    File::ensureDirectoryExists("{$sandbox}/config");

    try {
        File::put("{$sandbox}/config/vibe.php", "<?php\n\nreturn [\n    'prefix' => 'vibe',\n];\n");

        $app = new Application($sandbox);
        $app->instance('config', new Repository([
            'vibe' => require "{$sandbox}/config/vibe.php",
        ]));
        $app->instance('request', Request::create('http://localhost'));

        (new VibeServiceProvider($app))->register();

        $mergedVibe = $app->make('config')->get('vibe');
        expect(array_key_exists('sounds', $mergedVibe))->toBeFalse();

        // When no config/vibe.php has been published at all, package defaults still apply.
        File::delete("{$sandbox}/config/vibe.php");
        $freshApp = new Application($sandbox);
        $freshApp->instance('config', new Repository([]));
        $freshApp->instance('request', Request::create('http://localhost'));

        (new VibeServiceProvider($freshApp))->register();

        expect($freshApp->make('config')->get('vibe.sounds.alert.confirm'))->toBe('vibe/sounds/alert-confirm.mp3');
    } finally {
        File::deleteDirectory($sandbox);
    }
});

test('container props override config/vibe.php sounds cleanly and preserve external S3 URLs and presets', function () {
    $s3Url = 'https://my-bucket.s3.ap-southeast-1.amazonaws.com/sounds/notify.mp3';

    expect(Vibe::resolveSound('alert', false))->toBeFalse()
        ->and(Vibe::resolveSound('toast', 'false'))->toBeFalse()
        ->and(Vibe::resolveSound('alert', 'chime'))->toBe('chime')
        ->and(Vibe::resolveSound('toast', $s3Url))->toBe($s3Url)
        ->and(Blade::render('<vibe:alert sound="false" />'))->toContain('globalSound: false')
        ->and(Blade::render('<vibe:toast :sound="$url" />', ['url' => $s3Url]))->toContain('globalSound: '.Js::from($s3Url));
});

test('toast and alert docs pages render cleanly with updated sound configuration docs', function () {
    $this->get('/docs/livewire/alert')->assertStatus(200);
    $this->get('/docs/livewire/toast')->assertStatus(200);
});
