<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Illuminate\Support\ServiceProvider;
use Teknovate\VibeUi\Commands\InstallCommand;
use Teknovate\VibeUi\Support\ConfigMerger;
use Teknovate\VibeUi\VibeServiceProvider;

test('vibe:install registers all assets including filepond and dynamic-form into vite.config', function () {
    $tempViteConfig = sys_get_temp_dir().'/vite.config.test.js';

    // Simulate a standard fresh Laravel vite.config.js
    File::put($tempViteConfig, <<<'JS'
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
JS);

    $command = new InstallCommand;
    $command->registerViteAssets($tempViteConfig);

    $content = File::get($tempViteConfig);
    $expectedAssets = $command->getVibeAssets();

    expect($expectedAssets)->not->toBeEmpty();
    expect($expectedAssets)->toContain('resources/js/vibe/passkeys.js');

    foreach ($expectedAssets as $asset) {
        expect($content)->toContain("'{$asset}'");
    }

    File::delete($tempViteConfig);
});

test('vibe:install transfers all dependencies from vibeui package.json to root package.json', function () {
    $tempPackageJson = sys_get_temp_dir().'/package.test.json';

    // Simulate a fresh Laravel package.json without Vibe UI dependencies
    File::put($tempPackageJson, json_encode([
        'private' => true,
        'type' => 'module',
        'scripts' => [
            'dev' => 'vite',
            'build' => 'vite build',
        ],
        'devDependencies' => [
            '@tailwindcss/vite' => '^4.0.0',
            'laravel-vite-plugin' => '^3.1',
            'tailwindcss' => '^4.0.0',
            'vite' => '^8.0.0',
        ],
    ], JSON_PRETTY_PRINT));

    $command = new InstallCommand;
    $vibePackagePath = base_path('packages/vibe/package.json');
    $hasChanges = $command->updateNpmDependencies($tempPackageJson, $vibePackagePath);

    expect($hasChanges)->toBeTrue();

    $result = json_decode(File::get($tempPackageJson), true);
    $vibePackage = json_decode(File::get($vibePackagePath), true);

    expect($result['dependencies'])->toBeArray();

    foreach (array_keys($vibePackage['dependencies'] ?? []) as $depKey) {
        expect($result['dependencies'])->toHaveKey($depKey);
    }

    File::delete($tempPackageJson);
});

test('vibe:install command executes successfully with --skip-npm', function () {
    $this->artisan('vibe:install', ['--skip-npm' => true])
        ->assertSuccessful();
});

test('InstallCommand::getRequiredDependencies dynamically reads from packages/vibe/package.json', function () {
    $dependencies = InstallCommand::getRequiredDependencies();
    $packageJsonPath = base_path('packages/vibe/package.json');
    $vibePackage = json_decode(File::get($packageJsonPath), true);

    expect($dependencies)->toBeArray();
    expect($dependencies)->toBe($vibePackage['dependencies']);
});

test('vibe:install registers locale switch route in routes/web.php', function () {
    $tempWebRoute = sys_get_temp_dir().'/web.test.php';

    File::put($tempWebRoute, <<<'PHP'
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
PHP);

    $command = new InstallCommand;
    $hasInjected = $command->registerLocaleRoute($tempWebRoute);

    expect($hasInjected)->toBeTrue();

    $content = File::get($tempWebRoute);
    expect($content)->toContain("Route::get('/locale/{locale}'");
    expect($content)->toContain("name('locale.switch')");
    expect($content)->toContain("session(['locale' => \$locale]);");

    // Idempotent: running again should not duplicate
    $hasInjectedAgain = $command->registerLocaleRoute($tempWebRoute);
    expect($hasInjectedAgain)->toBeFalse();

    File::delete($tempWebRoute);
});

test('vibe:install creates routes/web.php if it does not exist when registering locale route', function () {
    $tempWebRoute = sys_get_temp_dir().'/web_non_existent.test.php';
    if (File::exists($tempWebRoute)) {
        File::delete($tempWebRoute);
    }

    $command = new InstallCommand;
    $hasInjected = $command->registerLocaleRoute($tempWebRoute);

    expect($hasInjected)->toBeTrue();
    expect(File::exists($tempWebRoute))->toBeTrue();

    $content = File::get($tempWebRoute);
    expect($content)->toContain('use Illuminate\Support\Facades\Route;');
    expect($content)->toContain("Route::get('/locale/{locale}'");
    expect($content)->toContain("name('locale.switch')");

    File::delete($tempWebRoute);
});

test('vibe:install injects bunny fonts into vite.config when laravel-vite-plugin v3+ is used', function () {
    $tempViteConfig = sys_get_temp_dir().'/vite.fonts.fresh.test.js';
    $tempPackageJson = sys_get_temp_dir().'/package.fonts.v3.test.json';

    File::put($tempViteConfig, <<<'JS'
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
JS);

    File::put($tempPackageJson, json_encode([
        'devDependencies' => [
            'laravel-vite-plugin' => '^3.1',
        ],
    ]));

    $command = new InstallCommand;
    $changed = $command->registerViteFonts($tempViteConfig, $tempPackageJson);

    expect($changed)->toBeTrue();

    $content = File::get($tempViteConfig);
    expect($content)
        ->toContain("import { bunny } from 'laravel-vite-plugin/fonts';")
        ->toContain('fonts: [')
        ->toContain("bunny('Figtree'")
        ->toContain("bunny('Inter'")
        ->toContain("bunny('Plus Jakarta Sans'")
        ->toContain("bunny('Outfit'");

    // Idempotent second run
    expect($command->registerViteFonts($tempViteConfig, $tempPackageJson))->toBeFalse();

    File::delete([$tempViteConfig, $tempPackageJson]);
});

test('vibe:install preserves existing fonts array entries including nested weights brackets', function () {
    $tempViteConfig = sys_get_temp_dir().'/vite.fonts.existing.test.js';
    $tempPackageJson = sys_get_temp_dir().'/package.fonts.existing.test.json';

    File::put($tempViteConfig, <<<'JS'
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                    preload: false,
                }),
            ],
        }),
    ],
});
JS);

    File::put($tempPackageJson, json_encode([
        'devDependencies' => [
            'laravel-vite-plugin' => '^3.1',
        ],
    ]));

    $command = new InstallCommand;
    $changed = $command->registerViteFonts($tempViteConfig, $tempPackageJson);

    expect($changed)->toBeTrue();

    $content = File::get($tempViteConfig);
    expect($content)
        ->toContain("bunny('Instrument Sans'")
        ->toContain("bunny('Figtree'")
        ->toContain("bunny('Inter'")
        ->toContain("bunny('Plus Jakarta Sans'")
        ->toContain("bunny('Outfit'");
    expect(substr_count($content, 'fonts: ['))->toBe(1);

    File::delete([$tempViteConfig, $tempPackageJson]);
});

test('vibe:install skips vite font injection cleanly when laravel-vite-plugin is below v3', function () {
    $tempViteConfig = sys_get_temp_dir().'/vite.fonts.v2.test.js';
    $tempPackageJson = sys_get_temp_dir().'/package.fonts.v2.test.json';

    $original = <<<'JS'
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
JS;
    File::put($tempViteConfig, $original);
    File::put($tempPackageJson, json_encode([
        'devDependencies' => [
            'laravel-vite-plugin' => '^2.0',
        ],
    ]));

    $command = new InstallCommand;
    expect($command->registerViteFonts($tempViteConfig, $tempPackageJson))->toBeFalse();
    expect(File::get($tempViteConfig))->toBe($original);

    File::delete([$tempViteConfig, $tempPackageJson]);
});

test('vibe:install publishes the vibeui skill into .agents/skills without disturbing sibling skills', function () {
    $tempBase = sys_get_temp_dir().'/vibe-skill-install-'.uniqid();
    $skillsRoot = $tempBase.'/.agents/skills';
    $siblingSkillDir = $skillsRoot.'/modern-web-guidance';
    $targetSkillDir = $skillsRoot.'/vibeui';
    $sourceSkillDir = base_path('packages/vibe/.agents/skills/vibeui');

    File::ensureDirectoryExists($siblingSkillDir);
    File::put($siblingSkillDir.'/SKILL.md', "---\nname: modern-web-guidance\n---\n");

    File::ensureDirectoryExists($targetSkillDir);
    File::put($targetSkillDir.'/stale-file.md', 'old content');

    $command = new InstallCommand;
    $published = $command->publishSkills($targetSkillDir, $sourceSkillDir);

    expect($published)->toBeTrue();
    expect(File::exists($targetSkillDir.'/SKILL.md'))->toBeTrue();
    expect(File::exists($targetSkillDir.'/references/components.md'))->toBeTrue();
    expect(File::exists($targetSkillDir.'/references/cli-and-theming.md'))->toBeTrue();
    expect(File::exists($targetSkillDir.'/stale-file.md'))->toBeFalse();
    expect(File::exists($siblingSkillDir.'/SKILL.md'))->toBeTrue();

    File::deleteDirectory($tempBase);
});

test('VibeServiceProvider registers vibe-skills publish tag targeting .agents/skills/vibeui', function () {
    $paths = ServiceProvider::pathsToPublish(
        VibeServiceProvider::class,
        'vibe-skills'
    );

    expect($paths)->not->toBeEmpty();
    expect(array_values($paths))->toContain(base_path('.agents/skills/vibeui'));
});

test('vibe:install --skip-npm keeps vibeui skill available in project .agents/skills/vibeui', function () {
    $this->artisan('vibe:install', ['--skip-npm' => true])
        ->assertSuccessful();

    expect(File::exists(base_path('.agents/skills/vibeui/SKILL.md')))->toBeTrue();
    expect(File::exists(base_path('.agents/skills/vibeui/references/components.md')))->toBeTrue();
    expect(File::exists(base_path('.agents/skills/vibeui/references/cli-and-theming.md')))->toBeTrue();
});

test('InstallCommand::publishConfig copies default config when target file does not exist', function () {
    $tempDir = sys_get_temp_dir().'/vibe-config-fresh-'.uniqid();
    $targetPath = $tempDir.'/config/vibe.php';
    $sourcePath = base_path('packages/vibe/config/vibe.php');

    $published = (new InstallCommand)->publishConfig($targetPath, $sourcePath);

    expect($published)->toBeTrue();
    expect(File::exists($targetPath))->toBeTrue();
    expect(File::get($targetPath))->toBe(File::get($sourcePath));

    File::deleteDirectory($tempDir);
});

test('ConfigMerger preserves existing user config values like login_by and appends only missing keys', function () {
    $sourcePath = base_path('packages/vibe/config/vibe.php');
    $defaultContent = File::get($sourcePath);

    $existingContent = <<<'PHP'
<?php

return [
    'prefix' => 'custom_vibe',

    'history' => [
        'enabled' => false,
        // 'method' => 'update_timestamp',
    ],

    'auth' => [
        'login_by' => ['email', 'phone'],
        'qr_login' => [
            'ttl' => 60
        ]
    ],

    'custom_user_section' => [
        'flag' => true,
    ],
];
PHP;

    $merged = ConfigMerger::merge($existingContent, $defaultContent);

    $tempFile = sys_get_temp_dir().'/vibe-config-merged-'.uniqid().'.php';
    File::put($tempFile, $merged);

    // Ensure generated PHP syntax is 100% valid
    exec('php -l '.escapeshellarg($tempFile).' 2>&1', $lintOut, $lintExit);
    expect($lintExit)->toBe(0, implode("\n", $lintOut));

    $parsed = require $tempFile;

    // Preserved user values & custom keys
    expect($parsed['prefix'])->toBe('custom_vibe')
        ->and($parsed['history']['enabled'])->toBeFalse()
        ->and($parsed['auth']['login_by'])->toBe(['email', 'phone'])
        ->and($parsed['auth']['qr_login']['ttl'])->toBe(60)
        ->and($parsed['custom_user_section'])->toBe(['flag' => true]);

    // Added missing top-level & nested defaults while keeping commented lines intact
    expect($parsed)->toHaveKeys(['seo', 'models', 'notifications', 'theme', 'mcp'])
        ->and($parsed['seo']['favicon']['dir'])->toBe('/vibe/favicon')
        ->and($parsed['history'])->toHaveKeys(['auto_track', 'display_limit', 'method', 'ignore_paths'])
        ->and($parsed['auth'])->toHaveKeys(['default_layout', 'redirect_after_login', 'confirm_password_for_2fa'])
        ->and($parsed['auth']['qr_login'])->toHaveKeys(['enabled', 'driver', 'auto_refresh', 'max_auto_refresh', 'bypass_two_factor'])
        ->and($parsed['mcp']['enabled'])->toBeTrue();

    // Preserves commented out setting and raw PHP expressions (does not evaluate env() into literals)
    expect($merged)
        ->toContain("// 'method' => 'update_timestamp',")
        ->toContain("'login_by' => ['email', 'phone'],")
        ->toContain("env('VIBE_QR_LOGIN_ENABLED', true)")
        ->toContain('\Teknovate\VibeUi\Models\TwoFactorAuthenticator::class');

    // Re-running merge is idempotent
    expect(ConfigMerger::merge($merged, $defaultContent))->toBe($merged);

    // Scalar overrides on associative defaults and single-line arrays without trailing commas stay intact
    $edgeExisting = <<<'PHP'
<?php

return [
    'auth' => ['login_by' => ['email', 'phone'], 'qr_login' => false],
    'theme' => ['storage_mode' => 'global_only']
];
PHP;
    $edgeMerged = ConfigMerger::merge($edgeExisting, $defaultContent);
    File::put($tempFile, $edgeMerged);
    $edgeParsed = require $tempFile;

    expect($edgeParsed['auth']['login_by'])->toBe(['email', 'phone'])
        ->and($edgeParsed['auth']['qr_login'])->toBeFalse()
        ->and($edgeParsed['auth']['default_layout'])->toBe('card')
        ->and($edgeParsed['theme']['storage_mode'])->toBe('global_only')
        ->and($edgeParsed['theme']['cache_key'])->toBe('vibe:theme:global');

    File::delete($tempFile);
});

test('vibe:install --skip-npm preserves existing login_by and fills missing config keys in config/vibe.php', function () {
    $tempConfigDir = sys_get_temp_dir().'/vibe-install-config-'.uniqid();
    File::ensureDirectoryExists($tempConfigDir);
    $tempVibeConfig = $tempConfigDir.'/vibe.php';

    File::put($tempVibeConfig, <<<'PHP'
<?php

return [
    'prefix' => 'vibe',

    'auth' => [
        'login_by' => ['email', 'phone'],
    ],
];
PHP);

    $originalConfigPath = config_path();
    app()->useConfigPath($tempConfigDir);

    try {
        $this->artisan('vibe:install', ['--skip-npm' => true])
            ->assertSuccessful();

        $merged = File::get($tempVibeConfig);
        $parsed = require $tempVibeConfig;

        expect($parsed['auth']['login_by'])->toBe(['email', 'phone'])
            ->and($parsed['auth']['default_layout'])->toBe('card')
            ->and($parsed['auth']['qr_login']['driver'])->toBe('pusher')
            ->and($parsed['seo']['enabled'])->toBeTrue()
            ->and($parsed['mcp']['enabled'])->toBeTrue()
            ->and($merged)->toContain("'login_by' => ['email', 'phone'],");
    } finally {
        app()->useConfigPath($originalConfigPath);
        File::deleteDirectory($tempConfigDir);
    }
});

test('InstallCommand::publishLang copies missing lang files and merges only missing keys into existing translations', function () {
    $tempLangDir = sys_get_temp_dir().'/vibe-lang-merge-'.uniqid();
    $sourceLangDir = base_path('packages/vibe/lang');

    File::ensureDirectoryExists($tempLangDir.'/en/vibe');
    File::ensureDirectoryExists($tempLangDir.'/id/vibe');

    File::put($tempLangDir.'/en/vibe/common.php', <<<'PHP'
<?php

return [
    'confirm_title' => 'Custom Confirm Title',
    'passkey' => [
        'default_device' => 'My Custom Key',
    ],
];
PHP);

    File::put($tempLangDir.'/id/vibe/settings.php', <<<'PHP'
<?php

return [
    'tabs' => [
        'account' => [
            'label' => 'Akun Kustom',
        ],
    ],
];
PHP);

    File::put($tempLangDir.'/en/auth.php', <<<'PHP'
<?php

return [
    'failed' => 'Custom invalid login wording.',
];
PHP);

    $published = (new InstallCommand)->publishLang($tempLangDir, $sourceLangDir);

    expect($published)->toBeTrue();

    // Missing lang files are published cleanly
    expect(File::exists($tempLangDir.'/en/vibe/button.php'))->toBeTrue()
        ->and(File::exists($tempLangDir.'/id/vibe/datatable.php'))->toBeTrue()
        ->and(File::exists($tempLangDir.'/en/auth/actions.php'))->toBeTrue()
        ->and(File::exists($tempLangDir.'/id/auth/two_factor.php'))->toBeTrue();

    // Preserved custom translations + merged missing keys (both nested and top-level)
    $common = require $tempLangDir.'/en/vibe/common.php';
    expect($common['confirm_title'])->toBe('Custom Confirm Title')
        ->and($common['confirm_btn'])->toBe('Confirm')
        ->and($common['passkey']['default_device'])->toBe('My Custom Key')
        ->and($common['passkey']['verify_failed'])->toBe('Failed to verify passkey.');

    $settingsId = require $tempLangDir.'/id/vibe/settings.php';
    expect($settingsId['tabs']['account']['label'])->toBe('Akun Kustom')
        ->and($settingsId['tabs']['account']['desc'])->not->toBeEmpty()
        ->and($settingsId['tabs']['security']['label'])->not->toBeEmpty()
        ->and($settingsId['title'])->not->toBeEmpty();

    $authEn = require $tempLangDir.'/en/auth.php';
    expect($authEn['failed'])->toBe('Custom invalid login wording.')
        ->and($authEn['password'])->toBe('The provided password is incorrect.')
        ->and($authEn['titles']['login'])->toBe('Log in to your account');

    File::deleteDirectory($tempLangDir);
});

test('vibe:install --skip-npm preserves existing lang translations while appending missing keys', function () {
    $tempRoot = sys_get_temp_dir().'/vibe-install-lang-e2e-'.uniqid();
    $tempConfigDir = $tempRoot.'/config';
    $tempLangDir = $tempRoot.'/lang';
    File::ensureDirectoryExists($tempConfigDir);
    File::ensureDirectoryExists($tempLangDir.'/en/vibe');
    File::ensureDirectoryExists($tempLangDir.'/id/vibe');

    File::put($tempConfigDir.'/vibe.php', "<?php\n\nreturn [\n    'prefix' => 'vibe',\n];\n");
    File::put($tempLangDir.'/en/vibe/common.php', "<?php\n\nreturn [\n    'confirm_title' => 'Keep Custom Title',\n];\n");
    File::put($tempLangDir.'/en/auth.php', "<?php\n\nreturn [\n    'failed' => 'Keep Custom Auth Failed',\n];\n");

    $originalConfigPath = config_path();
    $originalLangPath = lang_path();
    app()->useConfigPath($tempConfigDir);
    app()->useLangPath($tempLangDir);

    try {
        $this->artisan('vibe:install', ['--skip-npm' => true])
            ->assertSuccessful();

        $common = require $tempLangDir.'/en/vibe/common.php';
        $auth = require $tempLangDir.'/en/auth.php';

        expect($common['confirm_title'])->toBe('Keep Custom Title')
            ->and($common['notice_title'])->toBe('Notice')
            ->and($auth['failed'])->toBe('Keep Custom Auth Failed')
            ->and($auth['titles']['login'])->toBe('Log in to your account')
            ->and(File::exists($tempLangDir.'/id/vibe/common.php'))->toBeTrue();
    } finally {
        app()->useConfigPath($originalConfigPath);
        app()->useLangPath($originalLangPath);
        File::deleteDirectory($tempRoot);
    }
});
