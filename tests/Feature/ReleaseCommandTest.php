<?php

declare(strict_types=1);

use Illuminate\Process\PendingProcess;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;

function fakeReleaseProcess(array $overrides = []): void
{
    Process::preventStrayProcesses();
    Process::fake(function (PendingProcess $process) use ($overrides) {
        $cmd = is_array($process->command) ? implode(' ', $process->command) : (string) $process->command;

        foreach ($overrides as $needle => $result) {
            if (str_contains($cmd, $needle)) {
                return $result;
            }
        }

        if (str_starts_with($cmd, 'git rev-parse')) {
            return Process::result("development\n");
        }
        if (str_starts_with($cmd, 'git status')) {
            return Process::result('');
        }
        if (str_starts_with($cmd, 'git tag -l')) {
            return Process::result('');
        }
        if (str_starts_with($cmd, 'git log')) {
            return Process::result("abc1234 feat: add react editor and filepond\ndef5678 fix: align search modal\n");
        }
        if (str_starts_with($cmd, 'git ')) {
            return Process::result('');
        }
        if (str_starts_with($cmd, 'npm run sync')) {
            return Process::result("Synced vibeui (React) src/ and styles/ from resources/.\n");
        }
        if (str_starts_with($cmd, 'npm whoami')) {
            return Process::result("teknovate\n");
        }
        if (str_starts_with($cmd, 'npm publish')) {
            return Process::result("+ vibeui@0.2.0\n");
        }

        return Process::result('');
    });
}

test('vibe:release rejects invalid --target and invalid semver versions', function () {
    $this->artisan('vibe:release', [
        '--target' => 'invalid-target',
    ])->assertFailed();

    fakeReleaseProcess();

    $this->artisan('vibe:release', [
        '--npm' => true,
        '--npm-version' => 'not-a-semver',
        '--skip-sync' => true,
        '--skip-tests' => true,
    ])->assertFailed();
});

test('vibe:release --npm --dry-run runs react sync, checks versions, and runs npm publish dry-run without modifying files', function () {
    $pkgPath = base_path('packages/vibeui/package.json');
    $originalPkg = File::get($pkgPath);

    fakeReleaseProcess();

    $this->artisan('vibe:release', [
        '--npm' => true,
        '--npm-version' => '0.2.0',
        '--npm-tag' => 'next',
        '--dry-run' => true,
        '--yes' => true,
        '--skip-tests' => true,
    ])->assertSuccessful();

    expect(File::get($pkgPath))->toBe($originalPkg);

    Process::assertRan(fn (PendingProcess $p) => str_contains((string) $p->path, 'packages/vibeui')
        && $p->command === ['npm', 'run', 'sync']);

    Process::assertRan(fn (PendingProcess $p) => str_contains((string) $p->path, 'packages/vibeui')
        && $p->command === ['npm', 'publish', '--dry-run', '--tag', 'next']);
});

test('vibe:release --target=react bumps package.json, updates changelogs, tags vibeui-vX.Y.Z, and publishes to npm', function () {
    $pkgPath = base_path('packages/vibeui/package.json');
    $reactChangelog = base_path('packages/vibeui/CHANGELOG.md');
    $rootChangelog = base_path('CHANGELOG.md');

    $backupPkg = File::get($pkgPath);
    $hadReactChangelog = File::exists($reactChangelog);
    $backupReactChangelog = $hadReactChangelog ? File::get($reactChangelog) : null;
    $hadRootChangelog = File::exists($rootChangelog);
    $backupRootChangelog = $hadRootChangelog ? File::get($rootChangelog) : null;

    fakeReleaseProcess();

    try {
        $this->artisan('vibe:release', [
            '--target' => 'react',
            '--npm-version' => '0.2.0',
            '--npm-tag' => 'next',
            '--otp' => '123456',
            '--publish-npm' => true,
            '--yes' => true,
            '--skip-sync' => true,
            '--skip-tests' => true,
        ])->assertSuccessful();

        $updatedPkg = json_decode(File::get($pkgPath), true);
        expect($updatedPkg['version'])->toBe('0.2.0')
            ->and($updatedPkg['publishConfig']['access'] ?? null)->toBe('public')
            ->and($updatedPkg['files'] ?? [])->toContain('CHANGELOG.md');

        expect(File::exists($reactChangelog))->toBeTrue()
            ->and(File::get($reactChangelog))->toContain('## [0.2.0]')
            ->and(File::get($reactChangelog))->toContain('**Vibe UI React** (`vibeui`)');

        Process::assertRan(fn (PendingProcess $p) => $p->command === ['git', 'commit', '-m', 'chore(release): vibeui@0.2.0']);
        Process::assertRan(fn (PendingProcess $p) => $p->command === ['git', 'tag', '-f', '-a', 'vibeui-v0.2.0', 'HEAD', '-m', 'Release vibeui@0.2.0']);
        Process::assertRan(fn (PendingProcess $p) => str_contains((string) $p->path, 'packages/vibeui')
            && $p->command === ['npm', 'whoami']);
        Process::assertRan(fn (PendingProcess $p) => str_contains((string) $p->path, 'packages/vibeui')
            && $p->command === ['npm', 'publish', '--access', 'public', '--tag', 'next', '--otp=123456']);
    } finally {
        File::put($pkgPath, $backupPkg);

        if ($hadReactChangelog && $backupReactChangelog !== null) {
            File::put($reactChangelog, $backupReactChangelog);
        } else {
            File::delete($reactChangelog);
        }

        if ($hadRootChangelog && $backupRootChangelog !== null) {
            File::put($rootChangelog, $backupRootChangelog);
        } else {
            File::delete($rootChangelog);
        }
    }
});

test('vibe:release --target=both calculates separate blade and react versions cleanly in dry-run mode', function () {
    fakeReleaseProcess();

    $this->artisan('vibe:release', [
        '--target' => 'both',
        '--target-version' => '0.17.0',
        '--npm-version' => '0.2.0',
        '--dry-run' => true,
        '--yes' => true,
        '--skip-sync' => true,
        '--skip-tests' => true,
    ])
        ->expectsOutputToContain('v0.17.0')
        ->expectsOutputToContain('vibeui@0.2.0')
        ->assertSuccessful();
});
