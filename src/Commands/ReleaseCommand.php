<?php

namespace Teknovate\VibeUi\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Teknovate\VibeUi\Vibe;

use function Laravel\Prompts\confirm;
use function Laravel\Prompts\select;
use function Laravel\Prompts\text;

class ReleaseCommand extends Command
{
    private const SEMVER_PATTERN = '/^\d+\.\d+\.\d+(-[a-zA-Z0-9.]+)?$/';

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'vibe:release
        {--target= : Release target: react (npm), blade (composer), or both}
        {--npm : Shortcut to release the React package (vibeui) to npm}
        {--blade : Shortcut to release the Blade/Laravel package (teknovate/vibeui)}
        {--target-version= : Explicit version number (e.g. 0.17.0; applies to React if --npm only)}
        {--npm-version= : Explicit version for the React npm package (e.g. 0.2.0)}
        {--npm-tag=latest : npm dist-tag to publish under (e.g. latest, next, beta)}
        {--otp= : npm one-time password (2FA) for publishing}
        {--publish-npm : Publish packages/vibeui to npm without extra prompt}
        {--yes : Skip interactive release confirmation}
        {--dry-run : Simulate release without modifying files, git tags, or publishing to npm}
        {--skip-tests : Skip TypeScript and React test verification}
        {--skip-sync : Skip auto-syncing resources into packages/vibe and packages/vibeui}
        {--force : Force release even with dirty working directory}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Interactive version bumper, changelog generator, git tagger, and npm publisher for Vibe UI (Blade & React)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if (! is_dir(base_path('packages'))) {
            $this->components->error('This command is only available in package development environments ("packages" directory not found).');

            return self::FAILURE;
        }

        $targets = $this->resolveReleaseTargets();
        if ($targets === null) {
            return self::FAILURE;
        }
        [$releaseBlade, $releaseReact, $targetKey] = $targets;

        $reactPkgJsonPath = base_path('packages/vibeui/package.json');
        if ($releaseReact && ! File::exists($reactPkgJsonPath)) {
            $this->components->error('React package manifest not found at packages/vibeui/package.json.');

            return self::FAILURE;
        }

        $this->newLine();
        $this->line(' <fg=cyan;options=bold>🚀 Vibe UI Release Assistant</>');
        $this->line(' <fg=gray>Target: '.$this->describeTarget($targetKey).' · SemVer bumping, changelog, tagging & npm publishing</>');
        $this->newLine();

        $dryRun = (bool) $this->option('dry-run');
        if ($dryRun) {
            $this->components->warn('DRY RUN MODE: No files, git commits/tags, or live npm publications will be executed.');
        }

        // 1. Verify Git Repository & Branch
        $branchResult = Process::run(['git', 'rev-parse', '--abbrev-ref', 'HEAD']);
        if ($branchResult->failed()) {
            $this->components->error('Not a valid git repository.');

            return self::FAILURE;
        }
        $currentBranch = trim($branchResult->output());
        $this->components->info("Current Branch: <fg=yellow>{$currentBranch}</>");

        // 2. Check for Dirty Working Directory
        $statusResult = Process::run(['git', 'status', '--porcelain']);
        $isDirty = trim($statusResult->output()) !== '';

        if ($isDirty && ! $this->option('force')) {
            $this->components->error('Working directory has uncommitted changes:');
            $this->line($statusResult->output());
            $this->line('Please commit or stash your changes before releasing, or use <fg=yellow>--force</>.');

            return self::FAILURE;
        }

        // 3. Pre-Release Asset Sync
        if (! $this->option('skip-sync')) {
            if (! $this->syncPackages($releaseBlade, $releaseReact)) {
                return self::FAILURE;
            }
        }

        // 4. Pre-Release Verification (React TypeScript + Vitest)
        if ($releaseReact && ! $this->option('skip-tests')) {
            if (! $this->verifyReactPackage()) {
                return self::FAILURE;
            }
        }

        // 5. Resolve Versions & Changelogs per Target
        $bladePlan = null;
        if ($releaseBlade) {
            $bladeExplicit = $this->normalizeVersionOption($this->option('target-version'));
            if ($bladeExplicit === false) {
                return self::FAILURE;
            }
            $bladePlan = $this->prepareTargetRelease(
                label: 'Blade / Composer (teknovate/vibeui)',
                currentVersion: Vibe::version(),
                tagPattern: 'v[0-9]*',
                tagPrefix: 'v',
                commitPrefix: 'chore(release): v',
                explicitVersion: $bladeExplicit,
                defaultFirstVersion: '0.1.0',
            );
        }

        $reactPlan = null;
        if ($releaseReact) {
            $reactExplicitOption = $this->option('npm-version') ?: (! $releaseBlade ? $this->option('target-version') : null);
            $reactExplicit = $this->normalizeVersionOption($reactExplicitOption);
            if ($reactExplicit === false) {
                return self::FAILURE;
            }
            $reactCurrent = $this->readPackageJsonVersion($reactPkgJsonPath) ?? '0.1.0';
            $reactPlan = $this->prepareTargetRelease(
                label: 'React / npm (vibeui)',
                currentVersion: $reactCurrent,
                tagPattern: 'vibeui-v[0-9]*',
                tagPrefix: 'vibeui-v',
                commitPrefix: 'chore(release): vibeui@',
                explicitVersion: $reactExplicit,
                defaultFirstVersion: $reactCurrent,
            );
        }

        $npmTag = trim((string) ($this->option('npm-tag') ?: 'latest'));
        if (! $this->confirmReleaseSummary($bladePlan, $reactPlan, $npmTag)) {
            $this->components->warn('Release cancelled by user.');

            return self::SUCCESS;
        }

        if ($dryRun) {
            if ($reactPlan) {
                $this->components->task("Running npm publish --dry-run (--tag {$npmTag}) in packages/vibeui", function () use ($npmTag) {
                    $res = Process::path(base_path('packages/vibeui'))
                        ->run(['npm', 'publish', '--dry-run', '--tag', $npmTag]);

                    if ($res->failed()) {
                        $this->line($res->errorOutput());

                        return false;
                    }

                    return true;
                });
            }

            $this->components->success('DRY RUN completed. Version calculation and package dry-run checks finished without modifying files.');

            return self::SUCCESS;
        }

        // 6. Apply File Updates
        $filesToStage = [];

        if ($bladePlan) {
            $this->prependChangelog(
                base_path('CHANGELOG.md'),
                $bladePlan['changelog'],
                'Vibe UI',
                'teknovate/vibeui',
            );
            $this->prependChangelog(
                base_path('packages/vibe/CHANGELOG.md'),
                $bladePlan['changelog'],
                'Vibe UI',
                'teknovate/vibeui',
            );
            $this->updateVibeVersionClass($bladePlan['targetVersion']);
            $filesToStage = array_merge($filesToStage, ['CHANGELOG.md', 'packages/vibe/CHANGELOG.md', 'packages/vibe/src/Vibe.php', 'packages/vibe']);
            $this->components->task("Updated Blade version to v{$bladePlan['targetVersion']} & changelogs", fn () => true);
        }

        if ($reactPlan) {
            $this->updatePackageJsonVersion($reactPkgJsonPath, $reactPlan['targetVersion']);
            $this->prependChangelog(
                base_path('packages/vibeui/CHANGELOG.md'),
                $reactPlan['changelog'],
                'Vibe UI React',
                'vibeui',
            );
            if (! $bladePlan) {
                $rootEntry = preg_replace('/^## \[/', '## [vibeui@', $reactPlan['changelog'], 1) ?? $reactPlan['changelog'];
                $this->prependChangelog(base_path('CHANGELOG.md'), $rootEntry, 'Vibe UI', 'teknovate/vibeui');
                $filesToStage[] = 'CHANGELOG.md';
            }
            $filesToStage[] = 'packages/vibeui';
            $this->components->task("Updated packages/vibeui/package.json to {$reactPlan['targetVersion']} & changelog", fn () => true);
        }

        // 7. Git Commit
        $commitMsg = match (true) {
            $bladePlan && $reactPlan => "chore(release): v{$bladePlan['targetVersion']} & vibeui@{$reactPlan['targetVersion']}",
            (bool) $bladePlan => "chore(release): v{$bladePlan['targetVersion']}",
            default => "chore(release): vibeui@{$reactPlan['targetVersion']}",
        };

        $addResult = Process::run(array_merge(['git', 'add'], array_values(array_unique($filesToStage))));
        if ($addResult->failed()) {
            $this->components->error('Failed to stage release files: '.$addResult->errorOutput());

            return self::FAILURE;
        }

        $commitResult = Process::run(['git', 'commit', '-m', $commitMsg]);
        if ($commitResult->failed()) {
            $this->components->error('Failed to create git commit: '.$commitResult->errorOutput());

            return self::FAILURE;
        }
        $this->components->task("Created git commit [{$commitMsg}]", fn () => true);

        // 8. Git Tagging
        $createdTags = [];

        if ($bladePlan) {
            $bladeTag = "v{$bladePlan['targetVersion']}";
            $splitCommit = null;
            $this->components->task('Extracting packages/vibe subtree for release distribution', function () use (&$splitCommit) {
                $splitResult = Process::run(['git', 'subtree', 'split', '--prefix=packages/vibe', 'HEAD']);
                if ($splitResult->failed()) {
                    return false;
                }
                $splitCommit = trim($splitResult->output());

                return $splitCommit !== '';
            });

            if (empty($splitCommit)) {
                $this->components->error('Failed to extract packages/vibe subtree.');

                return self::FAILURE;
            }

            $tagResult = Process::run(['git', 'tag', '-f', '-a', $bladeTag, $splitCommit, '-m', "Release {$bladeTag}"]);
            if ($tagResult->failed()) {
                $this->components->error('Failed to create git tag: '.$tagResult->errorOutput());

                return self::FAILURE;
            }
            $createdTags[] = $bladeTag;
            $this->components->task("Created git tag [{$bladeTag}] (isolated packages/vibe subtree)", fn () => true);
        }

        if ($reactPlan) {
            $reactTag = "vibeui-v{$reactPlan['targetVersion']}";
            $reactTagResult = Process::run(['git', 'tag', '-f', '-a', $reactTag, 'HEAD', '-m', "Release vibeui@{$reactPlan['targetVersion']}"]);
            if ($reactTagResult->failed()) {
                $this->components->error('Failed to create React git tag: '.$reactTagResult->errorOutput());

                return self::FAILURE;
            }
            $createdTags[] = $reactTag;
            $this->components->task("Created git tag [{$reactTag}]", fn () => true);
        }

        if ($currentBranch === 'development' && $bladePlan) {
            Process::run(['git', 'branch', '-f', 'production', 'development']);
        }

        // 9. Publish React Package to npm
        $npmPublished = false;
        if ($reactPlan) {
            $shouldPublishNpm = (bool) $this->option('publish-npm')
                || (! $this->option('yes') && confirm("Publish vibeui@{$reactPlan['targetVersion']} to npm (--tag {$npmTag}) now?", true));

            if ($shouldPublishNpm) {
                $otp = $this->option('otp') ?: null;
                if (! $this->publishNpmPackage($reactPlan['targetVersion'], $npmTag, $otp)) {
                    $this->components->warn("Git release commit & tag were created. You can finish publishing manually via: cd packages/vibeui && npm publish --access public --tag {$npmTag}");
                } else {
                    $npmPublished = true;
                }
            }
        }

        $this->newLine();
        $this->components->success('🎉 Release preparation complete!');
        $this->newLine();

        // 10. Next Steps / Push Tag Prompt
        if ($reactPlan && ! $npmPublished) {
            $this->line('To publish the React package to npm:');
            $this->line("  <fg=yellow>cd packages/vibeui && npm publish --access public --tag {$npmTag}</>");
            $this->newLine();
        }

        $this->line('To push this release to GitHub:');
        $this->line("  <fg=yellow>git push origin {$currentBranch}</>");
        if ($currentBranch === 'development' && $bladePlan) {
            $this->line('  <fg=yellow>git push origin production</>');
        }
        foreach ($createdTags as $tag) {
            $this->line("  <fg=yellow>git push origin -f {$tag}</>");
        }
        $this->newLine();

        if (! $this->option('yes') && confirm('Would you like to push the branch and tag(s) to origin now?', false)) {
            foreach ($createdTags as $tag) {
                $this->components->task("Pushing tag {$tag} to origin", function () use ($tag) {
                    return Process::run(['git', 'push', 'origin', '-f', $tag])->successful();
                });
            }

            $this->components->task("Pushing branch {$currentBranch} to origin", function () use ($currentBranch) {
                return Process::run(['git', 'push', 'origin', $currentBranch])->successful();
            });

            if ($currentBranch === 'development' && $bladePlan) {
                $this->components->task('Pushing branch production to origin', function () {
                    return Process::run(['git', 'push', 'origin', 'production'])->successful();
                });
            }

            $this->components->success('Branch and tag(s) pushed to origin!');
        }

        return self::SUCCESS;
    }

    /**
     * Resolve whether we are releasing Blade (Composer), React (npm), or both.
     *
     * @return array{0: bool, 1: bool, 2: string}|null
     */
    protected function resolveReleaseTargets(): ?array
    {
        $npmFlag = (bool) $this->option('npm');
        $bladeFlag = (bool) $this->option('blade');
        $rawTarget = $this->option('target');

        if ($rawTarget !== null && $rawTarget !== '') {
            $normalized = strtolower(trim((string) $rawTarget));

            return match ($normalized) {
                'react', 'npm' => [false, true, 'react'],
                'blade', 'composer' => [true, false, 'blade'],
                'both', 'all' => [true, true, 'both'],
                default => $this->invalidTarget($normalized),
            };
        }

        if ($npmFlag && $bladeFlag) {
            return [true, true, 'both'];
        }
        if ($npmFlag) {
            return [false, true, 'react'];
        }
        if ($bladeFlag) {
            return [true, false, 'blade'];
        }

        $hasNpmVer = (bool) $this->option('npm-version');
        $hasBladeVer = (bool) $this->option('target-version');
        if ($hasNpmVer && $hasBladeVer) {
            return [true, true, 'both'];
        }
        if ($hasNpmVer) {
            return [false, true, 'react'];
        }
        if ($hasBladeVer) {
            return [true, false, 'blade'];
        }

        $choice = select(
            label: 'Which package do you want to release?',
            options: [
                'react' => 'React / npm (vibeui)',
                'blade' => 'Blade / Composer (teknovate/vibeui)',
                'both' => 'Both (Composer + npm)',
            ],
            default: 'react',
        );

        return match ($choice) {
            'react' => [false, true, 'react'],
            'blade' => [true, false, 'blade'],
            default => [true, true, 'both'],
        };
    }

    protected function invalidTarget(string $target): null
    {
        $this->components->error("Invalid --target value [{$target}]. Expected one of: react, npm, blade, composer, both.");

        return null;
    }

    protected function describeTarget(string $targetKey): string
    {
        return match ($targetKey) {
            'react' => 'React (npm vibeui)',
            'blade' => 'Blade (Packagist teknovate/vibeui)',
            default => 'Blade + React (Packagist + npm)',
        };
    }

    protected function normalizeVersionOption(mixed $raw): string|false|null
    {
        if ($raw === null || $raw === '') {
            return null;
        }
        $ver = ltrim(trim((string) $raw), 'v');
        if (! preg_match(self::SEMVER_PATTERN, $ver)) {
            $this->components->error("Invalid SemVer format [{$raw}] (expected X.Y.Z or X.Y.Z-tag).");

            return false;
        }

        return $ver;
    }

    protected function syncPackages(bool $releaseBlade, bool $releaseReact): bool
    {
        if ($releaseBlade) {
            $this->components->task('Synchronizing resources to packages/vibe', function () {
                $this->callSilent('vibe:sync');

                return true;
            });
        }

        if ($releaseReact) {
            $syncOk = false;
            $this->components->task('Synchronizing React src, styles & sounds to packages/vibeui', function () use (&$syncOk) {
                $res = Process::path(base_path('packages/vibeui'))->run(['npm', 'run', 'sync']);
                if ($res->failed()) {
                    $this->line($res->errorOutput());

                    return false;
                }

                $syncOk = true;

                return true;
            });

            if (! $syncOk) {
                $this->components->error('Failed to synchronize React assets into packages/vibeui.');

                return false;
            }
        }

        return true;
    }

    protected function verifyReactPackage(): bool
    {
        $tsOk = false;
        $this->components->task('Checking TypeScript types (npx tsc --noEmit)', function () use (&$tsOk) {
            $res = Process::run(['npx', 'tsc', '--noEmit']);
            if ($res->failed()) {
                $this->line($res->output());
                $this->line($res->errorOutput());

                return false;
            }

            $tsOk = true;

            return true;
        });

        if (! $tsOk) {
            $this->components->error('TypeScript check failed. Aborting React release (or pass --skip-tests to bypass).');

            return false;
        }

        $vitestOk = false;
        $this->components->task('Running React Vitest suite (npm run test:react)', function () use (&$vitestOk) {
            $res = Process::run(['npm', 'run', 'test:react']);
            if ($res->failed()) {
                $this->line($res->output());
                $this->line($res->errorOutput());

                return false;
            }

            $vitestOk = true;

            return true;
        });

        if (! $vitestOk) {
            $this->components->error('React unit tests failed. Aborting React release (or pass --skip-tests to bypass).');

            return false;
        }

        return true;
    }

    /**
     * Prepare SemVer bump and changelog entry for a release target.
     *
     * @return array{targetVersion: string, changelog: string, currentVersion: string}
     */
    protected function prepareTargetRelease(
        string $label,
        string $currentVersion,
        string $tagPattern,
        string $tagPrefix,
        string $commitPrefix,
        ?string $explicitVersion,
        string $defaultFirstVersion,
    ): array {
        $this->components->info("Preparing <fg=cyan;options=bold>{$label}</>");

        $tagsResult = Process::run(['git', 'tag', '-l', $tagPattern, '--sort=-v:refname']);
        $tags = array_values(array_filter(explode("\n", trim($tagsResult->output()))));
        $latestTag = $tags[0] ?? null;

        if ($latestTag) {
            $tagVer = str_starts_with($latestTag, $tagPrefix)
                ? substr($latestTag, strlen($tagPrefix))
                : ltrim($latestTag, 'v');
            $this->components->info("Latest Git Tag ({$label}): <fg=green>{$latestTag}</> (v{$tagVer})");
            if (version_compare($tagVer, $currentVersion, '>')) {
                $currentVersion = $tagVer;
            }
        } else {
            $this->components->warn("No matching git tags ({$tagPattern}) found. Baseline version: <fg=green>{$currentVersion}</>");
        }

        $lastReleaseCommitResult = Process::run(['git', 'log', '--grep', "^{$commitPrefix}", '-n', '1', '--format=%H']);
        $lastReleaseCommit = trim($lastReleaseCommitResult->output());

        if ($lastReleaseCommit !== '') {
            $logArgs = ['git', 'log', "{$lastReleaseCommit}..HEAD", '--oneline', '--no-merges'];
        } elseif ($latestTag) {
            $logArgs = ['git', 'log', "{$latestTag}..HEAD", '--oneline', '--no-merges'];
        } else {
            $logArgs = ['git', 'log', '--oneline', '--no-merges', '-n', '50'];
        }

        $commits = $this->analyzeCommits($logArgs);
        $this->components->info("Analyzed <fg=cyan>{$commits['total']}</> commits for {$label}.");
        $this->line(' - 🚀 Features: '.count($commits['features']));
        $this->line(' - 🐛 Fixes: '.count($commits['fixes']));
        $this->line(' - ⚡ Refactors/Perf: '.count($commits['improvements']));
        $this->line(' - 🧰 Chores/Docs: '.count($commits['chores']));
        if (count($commits['breaking']) > 0) {
            $this->line(' - 💥 Breaking Changes: <fg=red>'.count($commits['breaking']).'</>');
        }
        $this->newLine();

        $coreVersion = explode('-', $currentVersion)[0];
        $parts = explode('.', $coreVersion);
        $major = (int) ($parts[0] ?? 0);
        $minor = (int) ($parts[1] ?? 0);
        $patch = (int) ($parts[2] ?? 0);

        $nextPatch = "{$major}.{$minor}.".($patch + 1);
        $nextMinor = "{$major}.".($minor + 1).'.0';
        $nextMajor = ($major + 1).'.0.0';

        if (count($commits['breaking']) > 0) {
            $recommended = $major === 0 ? $nextMinor : $nextMajor;
        } elseif (count($commits['features']) > 0) {
            $recommended = $nextMinor;
        } else {
            $recommended = $nextPatch;
        }

        if (! $latestTag && version_compare($currentVersion, $defaultFirstVersion, '==') && $commits['total'] === 0) {
            $recommended = $defaultFirstVersion;
        }

        $targetVersion = $explicitVersion;
        if (! $targetVersion) {
            $choice = select(
                label: "Select the new release version for {$label}:",
                options: [
                    'recommended' => "Recommended ({$recommended})",
                    'patch' => "Patch ({$nextPatch})",
                    'minor' => "Minor ({$nextMinor})",
                    'major' => "Major ({$nextMajor})",
                    'custom' => 'Custom version...',
                ],
                default: 'recommended',
            );

            $targetVersion = match ($choice) {
                'recommended' => $recommended,
                'patch' => $nextPatch,
                'minor' => $nextMinor,
                'major' => $nextMajor,
                default => text(
                    label: "Enter custom SemVer for {$label} (e.g. 0.2.0):",
                    required: true,
                    validate: fn (string $val) => preg_match(self::SEMVER_PATTERN, $val) ? null : 'Invalid SemVer format (must be X.Y.Z)',
                ),
            };
        }

        $changelog = $this->buildChangelogEntry(
            $targetVersion,
            $commits['features'],
            $commits['fixes'],
            $commits['improvements'],
            $commits['chores'],
            $commits['breaking'],
        );

        return [
            'currentVersion' => $currentVersion,
            'targetVersion' => $targetVersion,
            'changelog' => $changelog,
        ];
    }

    /**
     * Scan and categorize git commits.
     *
     * @param  array<int, string>  $logArgs
     * @return array{total: int, features: array<int, array{hash: string, msg: string}>, fixes: array<int, array{hash: string, msg: string}>, improvements: array<int, array{hash: string, msg: string}>, chores: array<int, array{hash: string, msg: string}>, breaking: array<int, array{hash: string, msg: string}>}
     */
    protected function analyzeCommits(array $logArgs): array
    {
        $logResult = Process::run($logArgs);
        $rawCommits = array_values(array_filter(explode("\n", trim($logResult->output()))));

        $features = [];
        $fixes = [];
        $improvements = [];
        $chores = [];
        $breaking = [];

        foreach ($rawCommits as $line) {
            if (trim($line) === '') {
                continue;
            }
            $parts = explode(' ', $line, 2);
            $hash = $parts[0];
            $msg = $parts[1] ?? '';

            if (preg_match('/^(BREAKING CHANGE|.*!):/i', $msg)) {
                $breaking[] = ['hash' => $hash, 'msg' => $msg];
            } elseif (preg_match('/^feat(\([^)]+\))?:/i', $msg)) {
                $features[] = ['hash' => $hash, 'msg' => $msg];
            } elseif (preg_match('/^fix(\([^)]+\))?:/i', $msg)) {
                $fixes[] = ['hash' => $hash, 'msg' => $msg];
            } elseif (preg_match('/^(perf|refactor)(\([^)]+\))?:/i', $msg)) {
                $improvements[] = ['hash' => $hash, 'msg' => $msg];
            } else {
                $chores[] = ['hash' => $hash, 'msg' => $msg];
            }
        }

        return [
            'total' => count($rawCommits),
            'features' => $features,
            'fixes' => $fixes,
            'improvements' => $improvements,
            'chores' => $chores,
            'breaking' => $breaking,
        ];
    }

    protected function confirmReleaseSummary(?array $bladePlan, ?array $reactPlan, string $npmTag): bool
    {
        if ($bladePlan) {
            $this->components->info("Blade Target Release Version: <fg=green;options=bold>v{$bladePlan['targetVersion']}</>");
            $this->line('<fg=gray>Blade Changelog Preview:</>');
            $this->line(str_repeat('-', 50));
            $this->line($bladePlan['changelog']);
            $this->line(str_repeat('-', 50));
            $this->newLine();
        }

        if ($reactPlan) {
            $this->components->info("React (npm) Target Release Version: <fg=green;options=bold>vibeui@{$reactPlan['targetVersion']}</> (dist-tag: {$npmTag})");
            $this->line('<fg=gray>React Changelog Preview:</>');
            $this->line(str_repeat('-', 50));
            $this->line($reactPlan['changelog']);
            $this->line(str_repeat('-', 50));
            $this->newLine();
        }

        if ($this->option('yes')) {
            return true;
        }

        $summaryParts = array_filter([
            $bladePlan ? "Composer v{$bladePlan['targetVersion']}" : null,
            $reactPlan ? "npm vibeui@{$reactPlan['targetVersion']}" : null,
        ]);

        return confirm('Proceed with release ('.implode(' + ', $summaryParts).')?', true);
    }

    protected function publishNpmPackage(string $version, string $npmTag, ?string $otp): bool
    {
        $pkgDir = base_path('packages/vibeui');

        $whoami = Process::path($pkgDir)->run(['npm', 'whoami']);
        if ($whoami->failed()) {
            $this->components->error('Not authenticated with npm registry. Please run "npm login" or export NPM_TOKEN.');
            if (trim($whoami->errorOutput()) !== '') {
                $this->line($whoami->errorOutput());
            }

            return false;
        }

        $npmUser = trim($whoami->output());
        $this->components->info("Authenticated on npm as: <fg=cyan>{$npmUser}</>");

        $publishArgs = ['npm', 'publish', '--access', 'public', '--tag', $npmTag];
        if ($otp) {
            $publishArgs[] = "--otp={$otp}";
        }

        $published = false;
        $this->components->task("Publishing vibeui@{$version} to npm (--tag {$npmTag})", function () use ($pkgDir, $publishArgs, &$published) {
            $res = Process::path($pkgDir)->run($publishArgs);
            if ($res->failed()) {
                $this->line($res->output());
                $this->line($res->errorOutput());

                return false;
            }

            $published = true;

            return true;
        });

        if ($published) {
            $this->components->success("Published vibeui@{$version} to npm (--tag {$npmTag})!");
        }

        return $published;
    }

    protected function readPackageJsonVersion(string $filePath): ?string
    {
        if (! File::exists($filePath)) {
            return null;
        }
        $decoded = json_decode(File::get($filePath), true);

        return is_array($decoded) && isset($decoded['version']) ? (string) $decoded['version'] : null;
    }

    protected function updatePackageJsonVersion(string $filePath, string $version): void
    {
        $decoded = json_decode(File::get($filePath), true);
        if (! is_array($decoded)) {
            return;
        }
        $decoded['version'] = $version;
        File::put($filePath, json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)."\n");
    }

    /**
     * Build Markdown formatted changelog entry.
     */
    protected function buildChangelogEntry(string $version, array $features, array $fixes, array $improvements, array $chores, array $breaking): string
    {
        $date = date('Y-m-d');
        $lines = ["## [{$version}] - {$date}", ''];

        if (! empty($breaking)) {
            $lines[] = '### 💥 Breaking Changes';
            foreach ($breaking as $item) {
                $lines[] = "- {$item['msg']} ({$item['hash']})";
            }
            $lines[] = '';
        }

        if (! empty($features)) {
            $lines[] = '### 🚀 Features';
            foreach ($features as $item) {
                $lines[] = "- {$item['msg']} ({$item['hash']})";
            }
            $lines[] = '';
        }

        if (! empty($fixes)) {
            $lines[] = '### 🐛 Bug Fixes';
            foreach ($fixes as $item) {
                $lines[] = "- {$item['msg']} ({$item['hash']})";
            }
            $lines[] = '';
        }

        if (! empty($improvements)) {
            $lines[] = '### ⚡ Performance & Refactoring';
            foreach ($improvements as $item) {
                $lines[] = "- {$item['msg']} ({$item['hash']})";
            }
            $lines[] = '';
        }

        if (! empty($chores)) {
            $lines[] = '### 🧰 Maintenance & Documentation';
            foreach ($chores as $item) {
                $lines[] = "- {$item['msg']} ({$item['hash']})";
            }
            $lines[] = '';
        }

        return implode("\n", $lines);
    }

    /**
     * Prepend changelog entry to the top of a CHANGELOG.md file.
     */
    protected function prependChangelog(string $filePath, string $entry, string $packageTitle = 'Vibe UI', string $packageName = 'teknovate/vibeui'): void
    {
        $header = "# Changelog\n\nAll notable changes to **{$packageTitle}** (`{$packageName}`) will be documented in this file.\n\n";

        if (File::exists($filePath)) {
            $existing = File::get($filePath);
            if (str_starts_with($existing, "# Changelog\n\n")) {
                $pos = strpos($existing, "\n## ");
                $existing = $pos !== false ? substr($existing, $pos + 1) : '';
            }
            $content = $header.$entry."\n\n".ltrim($existing);
        } else {
            $content = $header.$entry."\n";
        }

        File::put($filePath, $content);
    }

    /**
     * Update VERSION constant in Vibe.php.
     */
    protected function updateVibeVersionClass(string $version): void
    {
        $vibeClassPath = base_path('packages/vibe/src/Vibe.php');
        if (File::exists($vibeClassPath)) {
            $content = File::get($vibeClassPath);
            $updated = preg_replace("/const VERSION = '[^']+';/", "const VERSION = '{$version}';", $content);
            File::put($vibeClassPath, $updated);
        }
    }
}
