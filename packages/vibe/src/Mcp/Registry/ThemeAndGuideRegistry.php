<?php

declare(strict_types=1);

namespace Teknovate\VibeUi\Mcp\Registry;

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\File;
use Teknovate\VibeUi\Services\ThemeService;
use Teknovate\VibeUi\Vibe;

class ThemeAndGuideRegistry
{
    public function __construct(
        protected string $packageRoot,
        protected string $appBasePath,
    ) {}

    /**
     * Extract live CSS custom properties (Light & Dark), @theme inline mappings, and active ThemeService state.
     *
     * @return array<string, mixed>
     */
    public function themeTokens(string $mode = 'both'): array
    {
        $appCssPath = is_file($this->appBasePath.'/resources/css/vibe/app.css')
            ? $this->appBasePath.'/resources/css/vibe/app.css'
            : $this->packageRoot.'/resources/css/vibe/app.css';

        $css = is_file($appCssPath) ? File::get($appCssPath) : '';

        $lightTokens = $this->extractBlockCssVars($css, '/:where\(:root\)[^\{]*\{(.*?)\r?\n[ \t]*\}/s');
        $darkTokens = $this->extractBlockCssVars($css, '/\.canvas-theme-dark\s*\{(.*?)\r?\n[ \t]*\}/s');
        $themeInline = $this->extractBlockCssVars($css, '/@theme\s+inline\s*\{(.*?)\r?\n[ \t]*\}/s');

        $tokensPayload = match (strtolower($mode)) {
            'light' => ['light' => $lightTokens],
            'dark' => ['dark' => $darkTokens],
            default => ['light' => $lightTokens, 'dark' => $darkTokens],
        };

        $themeService = app()->bound(ThemeService::class) ? app(ThemeService::class) : null;

        return [
            'source_file' => ltrim(str_replace($this->appBasePath.'/', '', $appCssPath), '/'),
            'storage_mode' => $themeService ? $themeService->getStorageMode() : config('vibe.theme.storage_mode', 'hybrid'),
            'tailwind_theme_inline' => $themeInline,
            'tokens' => $tokensPayload,
        ];
    }

    /**
     * Read core rules, CLI commands, and theming guides bundled in `.agents/skills/vibeui/`.
     *
     * @return array<string, mixed>
     */
    public function rulesAndGuides(string $topic = 'all'): array
    {
        $topicKey = strtolower(trim($topic));
        $skill = $this->readSkillFile('SKILL.md');
        $cliAndTheming = $this->readSkillFile('references/cli-and-theming.md');
        $componentsSummary = $this->readSkillFile('references/components.md');
        $shortcutsGuide = $this->readSkillFile('references/shortcuts.md');

        $jsAndOverlays = [
            'directives' => [
                '@vibeStyles' => 'Must be placed in <head> before @vite and @livewireStyles for anti-FOUC theme restoration and window.VIBE_* globals.',
                '@vibeToast([...])' => 'Dispatches a toast event after load/Alpine initialization.',
                '@vibeAlert([...])' => 'Dispatches a modal alert event after load/Alpine initialization.',
                '@twMerge(...)' => 'Merges conflicting Tailwind utility classes cleanly.',
            ],
            'window_vibe_helpers' => [
                '$vibe.toast.success|error|warning|info(title, options?)',
                '$vibe.alert.confirm(options)',
                '$vibe.modal(id).open() / .close()',
                '$vibe.sheet(id).open() / .close() / .toggle()',
            ],
            'keyboard_shortcuts' => [
                'editable_source' => 'resources/js/vibe/shortcut.js (published by vibe:install or vibe:assets --core; safe to edit SHORTCUT_DEFINITIONS to add/remove shortcuts)',
                'runtime_api' => [
                    'VibeShortcut.add(keys, action, optionsOrTitle)',
                    'VibeShortcut.register(definitionOrList)',
                    'VibeShortcut.registerCategory(id, fallbackLabel)',
                    'VibeShortcut.openModal() / .closeModal() / .toggleModal()',
                    'VibeShortcut.run(id)',
                ],
                'blade_attributes' => [
                    'vibe:shortcut:search="true"',
                    'vibe:shortcut:add="true"',
                    'vibe:shortcut:print="true"',
                    'vibe:shortcut:prev-page="true"',
                    'vibe:shortcut:next-page="true"',
                    'vibe:shortcut:back="true"',
                    'vibe:shortcut:ignore',
                ],
            ],
            'alpine_events' => [
                "\$dispatch('open-modal', 'id') / \$dispatch('close-modal', 'id')",
                "\$dispatch('open-sheet', 'id') / \$dispatch('close-sheet', 'id') / \$dispatch('toggle-sheet', 'id')",
                "\$dispatch('toast', { type, title, message })",
            ],
        ];

        $cliCommands = $this->extractCliTable($cliAndTheming);

        if ($topicKey === 'rules') {
            return ['topic' => 'rules', 'skill_markdown' => $skill];
        }
        if ($topicKey === 'cli') {
            return ['topic' => 'cli', 'commands' => $cliCommands, 'reference_markdown' => $cliAndTheming];
        }
        if ($topicKey === 'shortcuts') {
            return ['topic' => 'shortcuts', 'js_and_overlays' => $jsAndOverlays, 'shortcuts_markdown' => $shortcutsGuide, 'skill_markdown' => $skill];
        }
        if (in_array($topicKey, ['js-api', 'overlays', 'forms', 'auth'], true)) {
            return ['topic' => $topicKey, 'js_and_overlays' => $jsAndOverlays, 'skill_markdown' => $skill];
        }

        return [
            'topic' => 'all',
            'cli_commands' => $cliCommands,
            'js_and_overlays' => $jsAndOverlays,
            'skill_markdown' => $skill,
            'cli_and_theming_markdown' => $cliAndTheming,
            'components_markdown' => $componentsSummary,
            'shortcuts_markdown' => $shortcutsGuide,
        ];
    }

    /**
     * Build non-sensitive snapshot of Vibe UI installation state inside the host Laravel app.
     *
     * @param  array<int, array<string, mixed>>  $components
     * @param  array<string, mixed>  $layouts
     * @return array<string, mixed>
     */
    public function projectSnapshot(array $components, array $layouts): array
    {
        $publishedCount = count(array_filter($components, static fn (array $c): bool => (bool) ($c['is_published'] ?? false)));
        $composerLock = $this->appBasePath.'/composer.json';
        $livewireConstraint = null;

        if (is_file($composerLock)) {
            $decoded = json_decode(File::get($composerLock), true);
            $livewireConstraint = $decoded['require']['livewire/livewire'] ?? null;
        }

        return [
            'vibe_version' => Vibe::version(),
            'laravel_version' => Application::VERSION,
            'php_version' => PHP_VERSION,
            'livewire_constraint' => $livewireConstraint,
            'components_total' => count($components),
            'components_published_locally' => $publishedCount,
            'project_panel_layouts' => array_map(
                static fn (array $l): string => ($l['panel'] ?? 'panel').'.'.$l['name'],
                $layouts['project_panel_layouts'] ?? []
            ),
            'published_paths' => [
                'config' => is_file($this->appBasePath.'/config/vibe.php'),
                'css' => is_file($this->appBasePath.'/resources/css/vibe/app.css'),
                'js' => is_file($this->appBasePath.'/resources/js/vibe/app.js'),
                'views_vibe' => is_dir($this->appBasePath.'/resources/views/vibe'),
                'skills' => is_dir($this->appBasePath.'/.agents/skills/vibeui'),
                'lang_en' => is_dir($this->appBasePath.'/lang/en/vibe'),
                'lang_id' => is_dir($this->appBasePath.'/lang/id/vibe'),
            ],
            'config_summary' => [
                'prefix' => config('vibe.prefix', 'vibe'),
                'theme_storage_mode' => config('vibe.theme.storage_mode', 'hybrid'),
                'auth_login_by' => config('vibe.auth.login_by', ['email']),
                'auth_default_layout' => config('vibe.auth.default_layout', 'card'),
                'qr_login_enabled' => (bool) config('vibe.auth.qr_login.enabled', true),
                'qr_login_driver' => config('vibe.auth.qr_login.driver', 'pusher'),
                'history_enabled' => (bool) config('vibe.history.enabled', true),
                'seo_enabled' => (bool) config('vibe.seo.enabled', true),
            ],
        ];
    }

    /**
     * Read markdown content from project skill directory or package bundled skill directory.
     */
    public function readSkillFile(string $relativePath): string
    {
        $sanitized = ltrim(str_replace('..', '', $relativePath), '/');
        $hostPath = $this->appBasePath.'/.agents/skills/vibeui/'.$sanitized;
        $pkgPath = $this->packageRoot.'/.agents/skills/vibeui/'.$sanitized;

        if (is_file($hostPath)) {
            return File::get($hostPath);
        }
        if (is_file($pkgPath)) {
            return File::get($pkgPath);
        }

        return '';
    }

    /**
     * @return array<string, string>
     */
    protected function extractBlockCssVars(string $css, string $blockPattern): array
    {
        if (! preg_match($blockPattern, $css, $blockMatch)) {
            return [];
        }

        $vars = [];
        if (preg_match_all('/(--[a-zA-Z0-9\-]+)\s*:\s*([^;]+);/', $blockMatch[1], $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $vars[$match[1]] = trim($match[2]);
            }
        }

        return $vars;
    }

    /**
     * @return array<int, array{command: string, purpose: string}>
     */
    protected function extractCliTable(string $markdown): array
    {
        $commands = [];
        foreach (preg_split('/\R/', $markdown) ?: [] as $line) {
            if (preg_match('/^\|\s*`(php artisan [^`]+)`\s*\|\s*([^|]+)\|/', $line, $row)) {
                $commands[] = [
                    'command' => trim($row[1]),
                    'purpose' => trim($row[2]),
                ];
            }
        }

        return $commands;
    }
}
