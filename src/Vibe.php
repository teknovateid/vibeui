<?php

namespace Teknovate\VibeUi;

use Illuminate\Foundation\Vite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;
use Teknovate\VibeUi\Models\TwoFactorAuthenticator;
use Teknovate\VibeUi\Services\ThemeService;

class Vibe
{
    /**
     * The current version of Vibe UI.
     */
    const VERSION = '0.17.10';

    /**
     * The custom model class for Two Factor Authenticator.
     */
    protected static ?string $twoFactorModel = null;

    /**
     * The custom notification class for Two Factor Code.
     */
    protected static ?string $twoFactorNotification = null;

    /**
     * Get the current Vibe UI version.
     */
    public static function version(): string
    {
        return self::VERSION;
    }

    /**
     * Set the custom model class name to use for Two Factor Authenticator.
     */
    public static function useTwoFactorModel(string $model): void
    {
        static::$twoFactorModel = $model;
    }

    /**
     * Get the Two Factor Authenticator model class name.
     */
    public static function twoFactorModel(): string
    {
        return static::$twoFactorModel
            ?? config('vibe.models.two_factor', TwoFactorAuthenticator::class);
    }

    /**
     * Set the custom notification class name to use for 2FA verification code.
     */
    public static function useTwoFactorNotification(string $notification): void
    {
        static::$twoFactorNotification = $notification;
    }

    /**
     * Get the Two Factor Code notification class name.
     */
    public static function twoFactorNotification(): string
    {
        return static::$twoFactorNotification
            ?? config('vibe.notifications.two_factor_code', \Teknovate\VibeUi\Notifications\TwoFactorCodeNotification::class);
    }

    /**
     * Get the TwoFactorManager service instance.
     */
    public static function twoFactor(): \Teknovate\VibeUi\Services\TwoFactorManager
    {
        return app(\Teknovate\VibeUi\Services\TwoFactorManager::class);
    }

    /**
     * Get the QrLoginManager instance (supports swapping or extending drivers).
     */
    public static function qrLogin(): \Teknovate\VibeUi\Services\QrLogin\QrLoginManager
    {
        return app(\Teknovate\VibeUi\Services\QrLogin\QrLoginManager::class);
    }

    /**
     * Parse and interpolate dynamic variables in editor HTML template.
     * Replaces both <span class="editor-variable" vibe:editor:variable="..."> badges (and legacy data-variable) and raw {{ model.column }} tokens.
     *
     * @param  string  $content  HTML content containing variables
     * @param  array  $data  Data array or Eloquent models (e.g. ['user' => $user, 'order' => $order])
     * @param  bool  $escape  Whether to escape variable replacement values against XSS (default: true)
     * @param  bool  $stripMissing  Whether to strip unparsed variable badges/tokens from output (default: false)
     * @return string Parsed clean HTML ready for email, PDF, or display
     */
    public static function parseTemplate(string $content, array $data = [], bool $escape = true, bool $stripMissing = false): string
    {
        if (empty($content)) {
            return '';
        }

        // 1. Replace <span class="editor-variable" vibe:editor:variable="key">...</span> (including legacy .vibe-editor-variable + data-variable)
        $content = preg_replace_callback(
            '/<span\b(?=[^>]*\bclass=["\'][^"\']*\b(?:editor-variable|vibe-editor-variable)\b[^"\']*["\'])[^>]*\b(?:vibe:editor:variable|data-variable)=["\']([^"\']+)["\'][^>]*>.*?<\/span>/is',
            function ($matches) use ($data, $escape, $stripMissing) {
                $key = trim($matches[1]);
                $val = array_key_exists($key, $data) ? $data[$key] : data_get($data, $key);

                if ($val !== null) {
                    return $escape ? htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8') : (string) $val;
                }

                return $stripMissing ? '' : $matches[0];
            },
            $content
        );

        // 2. Replace raw {{ variable.key }} tokens
        $content = preg_replace_callback(
            '/\{\{\s*([a-zA-Z0-9_\-\.]+)\s*\}\}/',
            function ($matches) use ($data, $escape, $stripMissing) {
                $key = trim($matches[1]);
                $val = array_key_exists($key, $data) ? $data[$key] : data_get($data, $key);

                if ($val !== null) {
                    return $escape ? htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8') : (string) $val;
                }

                return $stripMissing ? '' : $matches[0];
            },
            $content
        );

        return $content;
    }

    /**
     * Render layout or view-level style/script tags from Vite paths or public/external URLs.
     *
     * @param  array<int, string>|string  $styles
     * @param  array<int, string>|string  $scripts
     */
    public static function renderAssetTags(array|string $styles = [], array|string $scripts = []): string
    {
        $normalizeList = static function (array|string $items): array {
            $list = is_string($items) ? [$items] : $items;
            $cleaned = [];
            foreach ($list as $item) {
                if (! is_string($item)) {
                    continue;
                }
                $trimmed = trim($item);
                if ($trimmed !== '') {
                    $cleaned[] = $trimmed;
                }
            }

            return array_values(array_unique($cleaned));
        };

        $styleList = $normalizeList($styles);
        $scriptList = $normalizeList($scripts);

        if ($styleList === [] && $scriptList === []) {
            return '';
        }

        $viteEntries = [];
        $externalTags = [];

        $isExternalOrPublic = static fn (string $path): bool => (bool) preg_match('/^(?:https?:)?\/\/|^\//i', $path);

        foreach ($styleList as $style) {
            if ($isExternalOrPublic($style)) {
                $externalTags[] = '<link rel="stylesheet" href="'.e($style).'" data-navigate-once="true" />';
            } else {
                $viteEntries[] = ltrim($style, './');
            }
        }

        foreach ($scriptList as $script) {
            if ($isExternalOrPublic($script)) {
                $externalTags[] = '<script type="module" src="'.e($script).'" data-navigate-once="true"></script>';
            } else {
                $viteEntries[] = ltrim($script, './');
            }
        }

        $viteOutput = '';
        $viteEntries = array_values(array_unique(array_filter(
            $viteEntries,
            static fn (string $entry): bool => file_exists(base_path($entry))
        )));

        if ($viteEntries !== [] && class_exists(Vite::class) && app()->bound(Vite::class)) {
            $vite = app(Vite::class);
            $manifestPath = public_path('build/manifest.json');
            if (! $vite->isRunningHot() && file_exists($manifestPath)) {
                static $manifestCache = [];
                if (! array_key_exists($manifestPath, $manifestCache)) {
                    $decoded = json_decode((string) file_get_contents($manifestPath), true);
                    $manifestCache[$manifestPath] = is_array($decoded) ? $decoded : null;
                }
                $manifest = $manifestCache[$manifestPath];
                if (is_array($manifest)) {
                    $viteEntries = array_values(array_filter(
                        $viteEntries,
                        static fn (string $entry): bool => isset($manifest[$entry])
                    ));
                }
            }

            if ($viteEntries !== []) {
                try {
                    $viteOutput = (string) $vite($viteEntries);
                } catch (\Throwable $e) {
                    $viteOutput = '';
                }
            }
        }

        return trim($viteOutput."\n".implode("\n", $externalTags));
    }

    /**
     * Build a safe inline CSS custom property declaration string (prefixed with --vibe-layout- unless prefixed with --).
     *
     * @param  array<string, scalar|null>  $vars
     */
    public static function cssVarsStyle(array $vars = []): string
    {
        if ($vars === []) {
            return '';
        }

        $declarations = [];

        foreach ($vars as $name => $value) {
            if (! is_string($name) || $value === null || is_array($value) || is_object($value)) {
                continue;
            }

            $rawKey = trim($name);
            if ($rawKey === '') {
                continue;
            }

            $sanitizedKey = preg_replace('/[^a-zA-Z0-9_-]/', '', ltrim($rawKey, '-')) ?? '';
            if ($sanitizedKey === '') {
                continue;
            }

            $themeTokenKeys = [
                'background', 'foreground',
                'card', 'card-foreground',
                'popover', 'popover-foreground',
                'primary', 'primary-foreground',
                'secondary', 'secondary-foreground',
                'muted', 'muted-foreground',
                'destructive', 'destructive-foreground',
                'success', 'success-foreground',
                'warning', 'warning-foreground',
                'info', 'info-foreground',
                'border', 'input', 'ring',
                'sidebar', 'sidebar-foreground', 'sidebar-border',
                'nav-active-bg', 'nav-active-fg', 'nav-hover-bg', 'nav-hover-fg', 'nav-indicator',
                'header', 'header-foreground', 'header-border',
                'container', 'container-foreground', 'container-border',
                'table-header', 'table-header-foreground', 'table-body', 'table-footer',
                'table-row-hover', 'table-row-selected', 'table-border',
                'chart-1', 'chart-2', 'chart-3', 'chart-4', 'chart-5',
                'font-sans',
                'radius-xs', 'radius-sm', 'radius-md', 'radius-lg',
                'radius-xl', 'radius-2xl', 'radius-3xl', 'radius-4xl', 'radius-5xl',
            ];

            if (str_starts_with($rawKey, '--') || str_starts_with($sanitizedKey, 'vibe-') || in_array($sanitizedKey, $themeTokenKeys, true)) {
                $propName = '--'.$sanitizedKey;
            } else {
                $propName = '--vibe-layout-'.$sanitizedKey;
            }

            $rawValue = trim((string) $value);
            if ($rawValue === '') {
                continue;
            }

            if (preg_match('/[;{}<>]|(?:expression\s*\(|javascript\s*:|vbscript\s*:|url\s*\()/i', $rawValue)) {
                continue;
            }

            $declarations[] = "{$propName}: {$rawValue}";
        }

        return implode('; ', $declarations);
    }

    /**
     * Resolve effective notification sound settings for alert or toast hosts.
     * Returns false when disabled, null, or omitted from config/vibe.php.
     */
    public static function resolveSound(string $channel, mixed $prop = null): bool|string|array
    {
        if ($prop !== null) {
            return self::normalizeSoundConfig($prop);
        }

        if (! function_exists('config')) {
            return false;
        }

        $sounds = config('vibe.sounds');
        if ($sounds === null || $sounds === false || $sounds === '') {
            return false;
        }

        if (is_array($sounds)) {
            if (! array_key_exists($channel, $sounds)) {
                return false;
            }

            return self::normalizeSoundConfig($sounds[$channel]);
        }

        return self::normalizeSoundValue($sounds);
    }

    /**
     * Normalize either a scalar sound config or a per-type map cleanly.
     */
    protected static function normalizeSoundConfig(mixed $value): bool|string|array
    {
        if (! is_array($value)) {
            return self::normalizeSoundValue($value);
        }

        $resolved = [];
        foreach ($value as $type => $entry) {
            $key = is_string($type) ? strtolower(trim($type)) : (string) $type;
            if ($key === '') {
                continue;
            }

            $resolved[$key] = self::normalizeSoundValue($entry);
        }

        return $resolved;
    }

    /**
     * Normalize a single sound setting (preset, asset path, URL, or disabled token).
     */
    protected static function normalizeSoundValue(mixed $value): bool|string
    {
        if ($value === null || $value === false || $value === 0) {
            return false;
        }

        if ($value === true || $value === 1) {
            return true;
        }

        if (! is_string($value)) {
            return false;
        }

        $trimmed = trim($value);
        $lower = strtolower($trimmed);

        if ($trimmed === '' || in_array($lower, ['false', '0', 'none', 'null', 'off'], true)) {
            return false;
        }

        if (in_array($lower, ['true', '1', 'on'], true)) {
            return true;
        }

        if (in_array($lower, ['auto', 'chime', 'pop', 'beep'], true)) {
            return $lower;
        }

        if (function_exists('asset') && function_exists('app') && app()->bound('url') && app()->bound('request')) {
            return asset($trimmed);
        }

        return $trimmed;
    }

    /**
     * Split Laravel Vite::fonts() HTML into standalone link tags and extracted CSS rules.
     *
     * @return array{linksHtml: string, css: string}
     */
    public static function parseViteFontsHtml(?string $fontsHtml): array
    {
        $raw = trim((string) $fontsHtml);
        if ($raw === '') {
            return ['linksHtml' => '', 'css' => ''];
        }

        $cssChunks = [];
        $withoutStyles = preg_replace_callback(
            '/<style\b[^>]*>([\s\S]*?)<\/style>/i',
            static function (array $matches) use (&$cssChunks): string {
                $chunk = trim((string) ($matches[1] ?? ''));
                if ($chunk !== '') {
                    $cssChunks[] = $chunk;
                }

                return '';
            },
            $raw
        ) ?? $raw;

        $linksHtml = trim($withoutStyles);
        if ($linksHtml !== '') {
            $linksHtml = preg_replace(
                '/<link(?![^>]*\bdata-navigate-once\b)/i',
                '<link data-navigate-once="true"',
                $linksHtml
            ) ?? $linksHtml;
        }

        return [
            'linksHtml' => $linksHtml,
            'css' => implode("\n\n", $cssChunks),
        ];
    }

    /**
     * Resolve the public init script path (published in app or bundled in package).
     */
    public static function resolveInitScriptFile(): ?string
    {
        $publicFile = public_path('vibe/init.js');
        if (is_file($publicFile)) {
            return $publicFile;
        }

        $packageFile = dirname(__DIR__).'/public/vibe/init.js';

        return is_file($packageFile) ? $packageFile : null;
    }

    /**
     * Render clean external stylesheets, config payload, and sync anti-FOUC init script for <head>.
     */
    public static function renderHeadAssets(): string
    {
        $parts = [];
        $fontsHtml = '';

        if (class_exists(Vite::class) && app()->bound(Vite::class)) {
            try {
                $fontsHtml = (string) app(Vite::class)->fonts();
            } catch (\Throwable) {
                $fontsHtml = '';
            }
        }

        if ($fontsHtml !== '') {
            $parsedFonts = self::parseViteFontsHtml($fontsHtml);
            if ($parsedFonts['linksHtml'] !== '') {
                $parts[] = $parsedFonts['linksHtml'];
            }
            if ($parsedFonts['css'] !== '') {
                $fontsHash = substr(sha1($parsedFonts['css']), 0, 12);
                if (Route::has('vibe.theme.fonts-css')) {
                    $fontsUrl = route('vibe.theme.fonts-css', ['v' => $fontsHash]);
                    $parts[] = '<link id="vibe-fonts-stylesheet" rel="stylesheet" href="'.e($fontsUrl).'" data-navigate-once="true" />';
                } else {
                    $parts[] = '<style id="vibe-fonts-stylesheet" data-navigate-once="true">'.$parsedFonts['css'].'</style>';
                }
            }
        }

        $rawPrefix = (string) Config::get('vibe.prefix', 'vibe');
        $prefix = preg_replace('/[^a-zA-Z0-9_-]/', '', $rawPrefix) ?: 'vibe';

        $rawConfirmUrl = Route::has('password.confirm') ? route('password.confirm', [], false) : '/confirm-password';
        $idleLockUrl = Route::has('password.idle-lock') ? route('password.idle-lock', [], false) : ($rawConfirmUrl.'/idle-lock');
        $keepAliveUrl = Route::has('auth.keep-alive') ? route('auth.keep-alive', [], false) : '/keep-alive';

        try {
            $themeService = app(ThemeService::class);
            $globalTheme = $themeService->getGlobalTheme();
            $storageMode = $themeService->getStorageMode();
            $canManageTheme = $themeService->canManage(Auth::user());
            $rawPreRenderedCss = ($storageMode !== 'local_only' && $globalTheme && ! empty($globalTheme['css']))
                ? (string) $globalTheme['css']
                : '';
            $preRenderedCss = $rawPreRenderedCss !== ''
                ? ($themeService->sanitizeCss($rawPreRenderedCss) ?? '')
                : '';
        } catch (\Throwable) {
            $globalTheme = null;
            $storageMode = 'hybrid';
            $canManageTheme = false;
            $preRenderedCss = '';
        }

        $activeGlobalFont = ($storageMode !== 'local_only' && is_array($globalTheme) && is_array($globalTheme['tokens'] ?? null))
            ? (string) ($globalTheme['tokens']['selectedFontName'] ?? $globalTheme['tokens']['fontName'] ?? '')
            : '';

        $bunnyFontSlugMap = [
            'figtree' => ['slug' => 'figtree', 'family' => 'Figtree'],
            'inter' => ['slug' => 'inter', 'family' => 'Inter'],
            'plus jakarta' => ['slug' => 'plus-jakarta-sans', 'family' => 'Plus Jakarta Sans'],
            'plus jakarta sans' => ['slug' => 'plus-jakarta-sans', 'family' => 'Plus Jakarta Sans'],
            'outfit' => ['slug' => 'outfit', 'family' => 'Outfit'],
        ];

        $normalizedGlobalFontKey = strtolower(trim($activeGlobalFont));
        if (isset($bunnyFontSlugMap[$normalizedGlobalFontKey])) {
            $fontMeta = $bunnyFontSlugMap[$normalizedGlobalFontKey];
            if (stripos($fontsHtml, $fontMeta['family']) === false) {
                $parts[] = '<link id="vibe-bunny-font-'.$fontMeta['slug'].'" rel="stylesheet" href="https://fonts.bunny.net/css?family='.$fontMeta['slug'].':400,500,600,700&display=swap" data-navigate-once="true" />';
            }
        }

        $parts[] = '<meta name="color-scheme" content="light dark">';

        $overrideCssUrl = null;
        if ($preRenderedCss !== '') {
            if (Route::has('vibe.theme.override-css')) {
                $overrideHash = substr(sha1($preRenderedCss), 0, 12);
                $overrideCssUrl = route('vibe.theme.override-css', ['v' => $overrideHash]);
                $parts[] = '<link id="'.$prefix.'-theme-override" rel="stylesheet" href="'.e($overrideCssUrl).'" data-navigate-once="true" data-vibe-global-override="true" />';
            } else {
                $parts[] = '<style id="'.$prefix.'-theme-override" data-navigate-once="true">'.$preRenderedCss.'</style>';
            }
        }

        $globalThemeForClient = is_array($globalTheme) ? $globalTheme : null;
        if (is_array($globalThemeForClient)) {
            unset($globalThemeForClient['css']);
        }

        $clientConfigJson = json_encode([
            'prefix' => $prefix,
            'globalTheme' => $globalThemeForClient,
            'globalOverrideCssUrl' => $overrideCssUrl,
            'storageMode' => $storageMode,
            'canManageTheme' => $canManageTheme,
            'historyConfig' => Config::get('vibe.history'),
            'confirmUrl' => $rawConfirmUrl,
            'idleLockUrl' => $idleLockUrl,
            'keepAliveUrl' => $keepAliveUrl,
        ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

        $parts[] = '<script id="vibe-config" type="application/json" data-navigate-once="true">'.$clientConfigJson.'</script>';

        $publicInit = public_path('vibe/init.js');
        $initHash = '';
        $initFile = self::resolveInitScriptFile();
        if ($initFile !== null) {
            $initHash = substr((string) @md5_file($initFile), 0, 12);
        }

        $initQuery = $initHash !== '' ? '?v='.$initHash : '';
        $publicAssetUrl = (function_exists('asset') && app()->bound('url'))
            ? asset('vibe/init.js')
            : '/vibe/init.js';

        if (is_file($publicInit)) {
            $initSrc = $publicAssetUrl.$initQuery;
        } elseif (Route::has('vibe.theme.init-js')) {
            $initSrc = route('vibe.theme.init-js', $initHash !== '' ? ['v' => $initHash] : []);
        } else {
            $initSrc = $publicAssetUrl.$initQuery;
        }

        $parts[] = '<script id="vibe-init-script" src="'.e($initSrc).'" data-navigate-once="true"></script>';

        return implode("\n    ", $parts);
    }
}
