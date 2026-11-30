<?php

declare(strict_types=1);

namespace Teknovate\VibeUi\Mcp\Parsers;

class BladePropParser
{
    /**
     * Reserved Blade/internal local variables that do not represent named slots.
     */
    private const IGNORED_VARIABLES = [
        'attributes', 'slot', 'errors', 'this', 'loop', 'app', '__env',
        'component', 'classAttr', 'baseClasses', 'variantClasses', 'sizeClasses',
    ];

    /**
     * Parse @props, @aware, @blaze, named slots, and referenced assets from a Blade template.
     *
     * @return array{
     *     props: array<int, array{name: string, default: mixed, raw_default: string, description: string, aware: bool}>,
     *     slots: array<int, string>,
     *     has_default_slot: bool,
     *     blaze: bool|string,
     *     assets: array<int, string>,
     * }
     */
    public function parse(string $content): array
    {
        $props = array_merge(
            $this->extractDirectiveProps($content, 'props', false),
            $this->extractDirectiveProps($content, 'aware', true),
        );

        // Deduplicate by prop name preserving @props precedence over @aware.
        $uniqueProps = [];
        foreach ($props as $prop) {
            if (! isset($uniqueProps[$prop['name']])) {
                $uniqueProps[$prop['name']] = $prop;
            }
        }

        return [
            'props' => array_values($uniqueProps),
            'slots' => $this->extractNamedSlots($content, array_keys($uniqueProps)),
            'has_default_slot' => str_contains($content, '$slot'),
            'blaze' => $this->extractBlazeMode($content),
            'assets' => $this->extractViteAssets($content),
        ];
    }

    /**
     * Extract prop definitions from @props([...]) or @aware([...]) safely via PHP tokenizer.
     *
     * @return array<int, array{name: string, default: mixed, raw_default: string, description: string, aware: bool}>
     */
    protected function extractDirectiveProps(string $content, string $directive, bool $isAware): array
    {
        $arrayLiteral = $this->findDirectiveArrayLiteral($content, $directive);
        if ($arrayLiteral === null) {
            return [];
        }

        $tokens = token_get_all("<?php {$arrayLiteral};");
        $count = count($tokens);
        $depth = 0;
        $inTopArray = false;
        $entries = [];
        $currentTokens = [];

        for ($i = 0; $i < $count; $i++) {
            $token = $tokens[$i];

            if (! $inTopArray) {
                if ($token === '[' || (is_array($token) && $token[0] === T_ARRAY)) {
                    if ($token === '[') {
                        $inTopArray = true;
                        $depth = 1;
                    }
                }

                continue;
            }

            if ($token === '[' || $token === '(') {
                $depth++;
                $currentTokens[] = $token;

                continue;
            }

            if ($token === ']' || $token === ')') {
                $depth--;
                if ($depth === 0) {
                    if ($this->hasMeaningfulTokens($currentTokens)) {
                        $entries[] = ['tokens' => $currentTokens, 'comment' => ''];
                    }
                    break;
                }
                $currentTokens[] = $token;

                continue;
            }

            if ($token === ',' && $depth === 1) {
                $trailingComment = $this->consumeSameLineComment($tokens, $i + 1);
                if ($this->hasMeaningfulTokens($currentTokens)) {
                    $entries[] = ['tokens' => $currentTokens, 'comment' => $trailingComment];
                }
                $currentTokens = [];

                continue;
            }

            $currentTokens[] = $token;
        }

        $parsed = [];
        foreach ($entries as $entry) {
            $item = $this->parsePropEntry($entry['tokens'], $entry['comment'], $isAware);
            if ($item !== null) {
                $parsed[] = $item;
            }
        }

        return $parsed;
    }

    /**
     * Locate the balanced `[...]` or `array(...)` block immediately following `@props` / `@aware`.
     */
    protected function findDirectiveArrayLiteral(string $content, string $directive): ?string
    {
        if (! preg_match('/@'.preg_quote($directive, '/').'\s*\(/', $content, $matches, PREG_OFFSET_CAPTURE)) {
            return null;
        }

        $startParen = $matches[0][1] + strlen($matches[0][0]) - 1;
        $length = strlen($content);
        $parenDepth = 0;
        $inSingle = false;
        $inDouble = false;

        for ($i = $startParen; $i < $length; $i++) {
            $char = $content[$i];
            $prev = $i > 0 ? $content[$i - 1] : '';

            if ($char === "'" && ! $inDouble && $prev !== '\\') {
                $inSingle = ! $inSingle;
            } elseif ($char === '"' && ! $inSingle && $prev !== '\\') {
                $inDouble = ! $inDouble;
            } elseif (! $inSingle && ! $inDouble) {
                if ($char === '(') {
                    $parenDepth++;
                } elseif ($char === ')') {
                    $parenDepth--;
                    if ($parenDepth === 0) {
                        $inner = trim(substr($content, $startParen + 1, $i - $startParen - 1));

                        return $inner !== '' ? $inner : null;
                    }
                }
            }
        }

        return null;
    }

    /**
     * Grab an inline `// ...` or `/* ... *\/` comment appearing on the same line after a comma.
     *
     * @param  array<int, mixed>  $tokens
     */
    protected function consumeSameLineComment(array $tokens, int $startIndex): string
    {
        $count = count($tokens);
        for ($i = $startIndex; $i < $count; $i++) {
            $token = $tokens[$i];
            if (! is_array($token)) {
                break;
            }
            if ($token[0] === T_WHITESPACE) {
                if (str_contains($token[1], "\n")) {
                    break;
                }

                continue;
            }
            if ($token[0] === T_COMMENT || $token[0] === T_DOC_COMMENT) {
                return trim(preg_replace('/^(\/\/+|\/\*+|\*+\/|#|\*)/m', '', $token[1]) ?? '');
            }
            break;
        }

        return '';
    }

    /**
     * Parse one tokenized prop entry (either `'key' => default` or positional `'key'`).
     *
     * @param  array<int, mixed>  $tokens
     * @return array{name: string, default: mixed, raw_default: string, description: string, aware: bool}|null
     */
    protected function parsePropEntry(array $tokens, string $trailingComment, bool $isAware): ?array
    {
        $leadingComments = [];
        $inlineComments = [];
        $arrowPos = null;
        $depth = 0;

        foreach ($tokens as $index => $token) {
            if ($token === '[' || $token === '(') {
                $depth++;
            } elseif ($token === ']' || $token === ')') {
                $depth--;
            } elseif (is_array($token) && $token[0] === T_DOUBLE_ARROW && $depth === 0 && $arrowPos === null) {
                $arrowPos = $index;
            }
        }

        if ($arrowPos === null) {
            $key = $this->extractFirstString($tokens, $leadingComments);
            if ($key === null) {
                return null;
            }

            return [
                'name' => $key,
                'default' => null,
                'raw_default' => 'null',
                'description' => $this->joinComments($leadingComments, $trailingComment),
                'aware' => $isAware,
            ];
        }

        $keyTokens = array_slice($tokens, 0, $arrowPos);
        $valueTokens = array_slice($tokens, $arrowPos + 1);

        $key = $this->extractFirstString($keyTokens, $leadingComments);
        if ($key === null) {
            return null;
        }

        $rawDefault = trim($this->tokensToCode($valueTokens, $inlineComments));
        $description = $this->joinComments(array_merge($leadingComments, $inlineComments), $trailingComment);

        return [
            'name' => $key,
            'default' => $this->evaluateStaticValue($rawDefault),
            'raw_default' => $rawDefault !== '' ? $rawDefault : 'null',
            'description' => $description,
            'aware' => $isAware,
        ];
    }

    /**
     * Extract string key name while collecting preceding comments.
     *
     * @param  array<int, mixed>  $tokens
     * @param  array<int, string>  $comments
     */
    protected function extractFirstString(array $tokens, array &$comments): ?string
    {
        foreach ($tokens as $token) {
            if (! is_array($token)) {
                continue;
            }
            if ($token[0] === T_COMMENT || $token[0] === T_DOC_COMMENT) {
                $cleaned = trim(preg_replace('/^(\/\/+|\/\*+|\*+\/|#|\*)/m', '', $token[1]) ?? '');
                if ($cleaned !== '') {
                    $comments[] = $cleaned;
                }
            } elseif ($token[0] === T_CONSTANT_ENCAPSED_STRING) {
                return stripslashes(substr($token[1], 1, -1));
            }
        }

        return null;
    }

    /**
     * Reconstruct code string for the default value without embedded comments.
     *
     * @param  array<int, mixed>  $tokens
     * @param  array<int, string>  $comments
     */
    protected function tokensToCode(array $tokens, array &$comments): string
    {
        $code = '';
        foreach ($tokens as $token) {
            if (is_array($token)) {
                if ($token[0] === T_COMMENT || $token[0] === T_DOC_COMMENT) {
                    $cleaned = trim(preg_replace('/^(\/\/+|\/\*+|\*+\/|#|\*)/m', '', $token[1]) ?? '');
                    if ($cleaned !== '') {
                        $comments[] = $cleaned;
                    }

                    continue;
                }
                $code .= $token[1];
            } else {
                $code .= $token;
            }
        }

        return trim(preg_replace('/\s+/', ' ', $code) ?? '');
    }

    /**
     * Convert a static PHP default literal expression into a PHP value safely without eval().
     */
    protected function evaluateStaticValue(string $raw): mixed
    {
        $trimmed = trim($raw);
        $lower = strtolower($trimmed);

        return match (true) {
            $trimmed === '', $lower === 'null' => null,
            $lower === 'true' => true,
            $lower === 'false' => false,
            is_numeric($trimmed) => str_contains($trimmed, '.') ? (float) $trimmed : (int) $trimmed,
            (str_starts_with($trimmed, "'") && str_ends_with($trimmed, "'"))
                || (str_starts_with($trimmed, '"') && str_ends_with($trimmed, '"')) => stripslashes(substr($trimmed, 1, -1)),
            $trimmed === '[]' => [],
            default => $trimmed,
        };
    }

    /**
     * Detect named slots (`@isset($foo)`, `isset($foo)`, `$foo->isNotEmpty()`, `<x-slot:foo>`) outside declared props.
     *
     * @param  array<int, string>  $propNames
     * @return array<int, string>
     */
    protected function extractNamedSlots(string $content, array $propNames): array
    {
        $slots = [];
        $patterns = [
            '/@isset\(\s*\$([a-zA-Z_][a-zA-Z0-9_]*)\s*\)/',
            '/\bisset\(\s*\$([a-zA-Z_][a-zA-Z0-9_]*)\s*\)/',
            '/\$([a-zA-Z_][a-zA-Z0-9_]*)->(?:isNotEmpty|isEmpty)\(\)/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match_all($pattern, $content, $matches)) {
                foreach ($matches[1] as $var) {
                    if (in_array($var, self::IGNORED_VARIABLES, true) || in_array($var, $propNames, true)) {
                        continue;
                    }
                    $slots[$var] = $var;
                }
            }
        }

        return array_values($slots);
    }

    protected function extractBlazeMode(string $content): bool|string
    {
        if (preg_match('/@blaze\(([^)]*)\)/', $content, $match)) {
            return trim($match[1]);
        }

        return (bool) preg_match('/@blaze\b/', $content);
    }

    /**
     * Extract `@vite([...])` asset entrypoints declared inside the Blade file.
     *
     * @return array<int, string>
     */
    protected function extractViteAssets(string $content): array
    {
        $assets = [];
        if (preg_match_all('/@vite\(\s*\[(.*?)\]\s*\)/s', $content, $blocks)) {
            foreach ($blocks[1] as $list) {
                if (preg_match_all('/[\'"]([^\'"]+)[\'"]/', $list, $paths)) {
                    foreach ($paths[1] as $path) {
                        $assets[$path] = $path;
                    }
                }
            }
        }

        return array_values($assets);
    }

    /**
     * @param  array<int, string>  $tokens
     */
    protected function hasMeaningfulTokens(array $tokens): bool
    {
        foreach ($tokens as $token) {
            if (! is_array($token)) {
                return true;
            }
            if (! in_array($token[0], [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT], true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  array<int, string>  $parts
     */
    protected function joinComments(array $parts, string $trailing): string
    {
        $all = array_values(array_filter(array_map('trim', array_merge($parts, [$trailing]))));

        return implode(' — ', array_unique($all));
    }
}
