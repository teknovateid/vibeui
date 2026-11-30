<?php

declare(strict_types=1);

namespace Teknovate\VibeUi\Mcp\Registry;

class BladeSnippetValidator
{
    /**
     * Standard HTML, Alpine.js, Livewire, and Laravel Blade attributes accepted on any component.
     */
    private const GLOBAL_ATTR_PREFIXES = [
        'wire:', 'x-', '@', 'vibe:', 'aria-', 'data-', 'class:', 'style:', 'on',
    ];

    private const GLOBAL_ATTR_NAMES = [
        'class', 'id', 'style', 'title', 'role', 'tabindex', 'name', 'value',
        'type', 'placeholder', 'href', 'target', 'rel', 'disabled', 'readonly',
        'required', 'autofocus', 'autocomplete', 'checked', 'selected', 'multiple',
        'min', 'max', 'step', 'rows', 'cols', 'alt', 'src', 'width', 'height',
        'action', 'method', 'enctype', 'for', 'form', 'hidden', 'slot',
    ];

    public function __construct(
        protected ComponentRegistry $components,
    ) {}

    /**
     * Run static Vibe UI compliance checks against a Blade/CSS snippet without executing code.
     *
     * @return array{valid: bool, errors: array<int, array<string, mixed>>, warnings: array<int, array<string, mixed>>}
     */
    public function validate(string $blade): array
    {
        $errors = [];
        $warnings = [];
        $catalog = $this->components->allRaw();

        // 1. Disallow <x-vibe::*> legacy syntax.
        if (preg_match_all('/<\/?x-vibe::([a-zA-Z0-9\-\.]+)/', $blade, $legacyMatches)) {
            foreach (array_unique($legacyMatches[1]) as $tag) {
                $errors[] = [
                    'rule' => 'use-vibe-tag-syntax',
                    'message' => "Use <vibe:{$tag}> instead of <x-vibe::{$tag}>.",
                ];
            }
        }

        // 2. Warn against styling with [data-*] or Tailwind data-[...] variants.
        if (preg_match('/data-\[[^\]]+\]|group-data-\[[^\]]+\]|\[data-[a-zA-Z0-9\-]+\]/', $blade)) {
            $warnings[] = [
                'rule' => 'class-only-styling',
                'message' => 'Avoid data-* attribute selectors for styling; Vibe UI uses unprefixed state classes (e.g., is-loading, is-minified, is-expanded) and vibe:* JS hooks.',
            ];
        }

        // 3. Parse opening <vibe:...> tags outside @verbatim blocks (quote-aware so `->` in Blade exprs works).
        $cleaned = preg_replace('/(?<!@)@verbatim.*?@endverbatim/s', '', $blade) ?? $blade;
        foreach ($this->extractVibeOpeningTags($cleaned) as $match) {
            $tagName = $match['tag'];
            $attrString = $match['attrs'];

            if (! isset($catalog[$tagName])) {
                $errors[] = [
                    'rule' => 'unknown-component',
                    'tag' => "vibe:{$tagName}",
                    'message' => "Unknown Vibe UI component <vibe:{$tagName}>.",
                ];

                continue;
            }

            $declaredProps = array_column($catalog[$tagName]['props'], 'name');
            $group = $catalog[$tagName]['group'];
            $usedAttrs = $this->extractAttributeNames($attrString);

            foreach ($usedAttrs as $attrName) {
                if ($attrName === 'pill' && in_array($group, ['button', 'input'], true)) {
                    $errors[] = [
                        'rule' => 'no-pill-prop',
                        'tag' => "vibe:{$tagName}",
                        'message' => "Prop `pill` is forbidden on <vibe:{$tagName}>; use class=\"rounded-full\" instead.",
                    ];

                    continue;
                }

                if ($this->isGlobalAttribute($attrName) || in_array($attrName, $declaredProps, true)) {
                    continue;
                }

                $warnings[] = [
                    'rule' => 'undeclared-prop',
                    'tag' => "vibe:{$tagName}",
                    'prop' => $attrName,
                    'message' => "Prop `{$attrName}` is not declared in @props of <vibe:{$tagName}> (will fall through to HTML attributes unless intentional).",
                ];
            }
        }

        return [
            'valid' => $errors === [],
            'errors' => $errors,
            'warnings' => $warnings,
        ];
    }

    /**
     * Extract `<vibe:... ...>` opening tags while respecting quoted attribute values containing `->` or `>`.
     *
     * @return array<int, array{tag: string, attrs: string}>
     */
    protected function extractVibeOpeningTags(string $blade): array
    {
        $tags = [];
        $offset = 0;
        $len = strlen($blade);

        while (preg_match('/<vibe:([a-zA-Z0-9\-\.]+)(?=[\s\/>])/', $blade, $match, PREG_OFFSET_CAPTURE, $offset)) {
            $tag = $match[1][0];
            $cursor = $match[0][1] + strlen($match[0][0]);
            $inSingle = false;
            $inDouble = false;

            while ($cursor < $len) {
                $ch = $blade[$cursor];
                $prev = $cursor > 0 ? $blade[$cursor - 1] : '';

                if ($ch === "'" && ! $inDouble && $prev !== '\\') {
                    $inSingle = ! $inSingle;
                } elseif ($ch === '"' && ! $inSingle && $prev !== '\\') {
                    $inDouble = ! $inDouble;
                } elseif ($ch === '>' && ! $inSingle && ! $inDouble && $prev !== '-' && $prev !== '=') {
                    $attrs = substr($blade, $match[0][1] + strlen($match[0][0]), $cursor - ($match[0][1] + strlen($match[0][0])));
                    $tags[] = ['tag' => $tag, 'attrs' => $attrs];
                    $cursor++;
                    break;
                }
                $cursor++;
            }

            $offset = $cursor;
        }

        return $tags;
    }

    /**
     * Extract attribute names (stripping Blade dynamic `:` / `wire:` prefixes carefully).
     *
     * @return array<int, string>
     */
    protected function extractAttributeNames(string $attrString): array
    {
        $stripped = preg_replace([
            '/=\s*"[^"]*"/s',
            "/=\s*'[^']*'/s",
            '/\/\s*$/',
        ], ['', '', ''], $attrString) ?? $attrString;

        $names = [];
        if (preg_match_all('/(?:^|\s)(:[a-zA-Z0-9_\-:.]+|[a-zA-Z_@][a-zA-Z0-9_\-:.]*)/', $stripped, $matches)) {
            foreach ($matches[1] as $raw) {
                if ($raw === '' || str_starts_with($raw, '::')) {
                    continue;
                }
                $attr = ltrim($raw, ':');
                if ($this->isGlobalAttribute($attr) || str_contains($attr, ':')) {
                    $names[] = $attr;

                    continue;
                }

                // Blade maps kebab-case attributes (e.g. `max-width`, `:error-name`) to camelCase props.
                $names[] = str_contains($attr, '-')
                    ? lcfirst(str_replace(' ', '', ucwords(str_replace('-', ' ', $attr))))
                    : $attr;
            }
        }

        return array_values(array_unique($names));
    }

    protected function isGlobalAttribute(string $name): bool
    {
        $lower = strtolower($name);
        if (in_array($lower, self::GLOBAL_ATTR_NAMES, true)) {
            return true;
        }

        foreach (self::GLOBAL_ATTR_PREFIXES as $prefix) {
            if (str_starts_with($lower, $prefix)) {
                return true;
            }
        }

        return false;
    }
}
