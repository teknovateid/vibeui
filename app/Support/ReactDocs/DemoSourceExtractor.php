<?php

declare(strict_types=1);

namespace App\Support\ReactDocs;

use Illuminate\Support\Facades\File;

/**
 * Extracts standalone copy-pasteable TSX source directly from
 * resources/js/react/demos/*.tsx so React docs <> Code tabs stay
 * 100% synchronized with live previews.
 */
final class DemoSourceExtractor
{
    /** @var array<string, array{file: string, fn: string, props: ?string}>|null */
    private static ?array $registry = null;

    /** @var array<string, array<string, mixed>> */
    private static array $parsedFiles = [];

    /** @var array<string, string|null> */
    private static array $cache = [];

    private static ?string $fingerprint = null;

    public static function clearCache(): void
    {
        self::$registry = null;
        self::$parsedFiles = [];
        self::$cache = [];
        self::$fingerprint = null;
    }

    public static function forDemo(string $slug): ?string
    {
        self::ensureFresh();

        if (array_key_exists($slug, self::$cache)) {
            return self::$cache[$slug];
        }

        $registry = self::registry();
        $entry = $registry[$slug] ?? null;
        if ($entry === null) {
            return self::$cache[$slug] = null;
        }

        $code = self::extractEntry($entry['file'], $entry['fn'], $entry['props']);

        return self::$cache[$slug] = $code;
    }

    /**
     * Returns raw exported function metadata (used by automated parity tests).
     *
     * @return array{file: string, fn: string, props: ?string, rawBody: string}|null
     */
    public static function inspect(string $slug): ?array
    {
        self::ensureFresh();
        $entry = self::registry()[$slug] ?? null;
        if ($entry === null) {
            return null;
        }
        $parsed = self::parseFile($entry['file']);
        $decl = $parsed['decls'][$entry['fn']] ?? null;
        if ($decl === null) {
            return null;
        }

        return [
            'file' => $entry['file'],
            'fn' => $entry['fn'],
            'props' => $entry['props'],
            'rawBody' => $decl['code'],
        ];
    }

    private static function ensureFresh(): void
    {
        $dir = resource_path('js/react/demos');
        $parts = [];
        foreach (glob($dir . '/*.tsx') ?: [] as $file) {
            $parts[] = basename($file) . ':' . @filemtime($file) . ':' . @filesize($file);
        }
        sort($parts);
        $next = md5(implode('|', $parts));
        if (self::$fingerprint !== $next) {
            self::clearCache();
            self::$fingerprint = $next;
        }
    }

    /**
     * @return array<string, array{file: string, fn: string, props: ?string}>
     */
    private static function registry(): array
    {
        if (self::$registry !== null) {
            return self::$registry;
        }

        $indexPath = resource_path('js/react/demos/index.tsx');
        if (! File::exists($indexPath)) {
            return self::$registry = [];
        }

        $src = File::get($indexPath);
        $symbolToFile = [];

        if (preg_match_all('/import\s*\{([^}]+)\}\s*from\s*[\'"]\.\/([^\'"]+)[\'"]\s*;/s', $src, $impMatches, PREG_SET_ORDER)) {
            foreach ($impMatches as $imp) {
                $file = resource_path('js/react/demos/' . $imp[2] . '.tsx');
                foreach (explode(',', $imp[1]) as $part) {
                    $part = trim(preg_replace('/\btype\s+/', '', trim($part)) ?? '');
                    if ($part === '') {
                        continue;
                    }
                    if (preg_match('/^([A-Za-z0-9_]+)\s+as\s+([A-Za-z0-9_]+)$/', $part, $am)) {
                        $symbolToFile[$am[2]] = ['file' => $file, 'orig' => $am[1]];
                    } else {
                        $symbolToFile[$part] = ['file' => $file, 'orig' => $part];
                    }
                }
            }
        }

        $registry = [];
        $pos = strpos($src, 'export const REACT_DEMO_REGISTRY');
        if ($pos === false) {
            return self::$registry = [];
        }

        $eqPos = strpos($src, '= {', $pos);
        $openBrace = $eqPos !== false ? $eqPos + 2 : strpos($src, '{', $pos);
        if ($openBrace === false) {
            return self::$registry = [];
        }

        $closeBrace = self::findMatchingDelimiter($src, $openBrace, '{', '}');
        if ($closeBrace === null) {
            return self::$registry = [];
        }

        $objBody = substr($src, $openBrace + 1, $closeBrace - $openBrace - 1);
        $len = strlen($objBody);
        $i = 0;

        while ($i < $len) {
            $i = self::skipTrivia($objBody, $i);
            if ($i >= $len) {
                break;
            }
            if ($objBody[$i] === ',') {
                $i++;
                continue;
            }

            if ($objBody[$i] === "'" || $objBody[$i] === '"') {
                $quote = $objBody[$i];
                $endQ = self::findStringEnd($objBody, $i, $quote);
                $slug = substr($objBody, $i + 1, $endQ - $i - 1);
                $i = self::skipTrivia($objBody, $endQ + 1);
            } else {
                $startK = $i;
                while ($i < $len && preg_match('/[A-Za-z0-9_-]/', $objBody[$i])) {
                    $i++;
                }
                $slug = substr($objBody, $startK, $i - $startK);
                $i = self::skipTrivia($objBody, $i);
            }

            if ($i >= $len || $objBody[$i] !== ':') {
                $i++;
                continue;
            }
            $i = self::skipTrivia($objBody, $i + 1);

            if (substr($objBody, $i, 10) === 'withProps(') {
                $parenOpen = $i + 9;
                $parenClose = self::findMatchingDelimiter($objBody, $parenOpen, '(', ')');
                if ($parenClose === null) {
                    break;
                }
                $args = trim(substr($objBody, $parenOpen + 1, $parenClose - $parenOpen - 1));
                $commaPos = self::findTopLevelChar($args, ',');
                if ($commaPos !== null) {
                    $sym = trim(substr($args, 0, $commaPos));
                    $props = trim(substr($args, $commaPos + 1));
                    if (isset($symbolToFile[$sym])) {
                        $registry[$slug] = [
                            'file' => $symbolToFile[$sym]['file'],
                            'fn' => $symbolToFile[$sym]['orig'],
                            'props' => $props,
                        ];
                    }
                }
                $i = $parenClose + 1;
            } else {
                $startV = $i;
                while ($i < $len && preg_match('/[A-Za-z0-9_]/', $objBody[$i])) {
                    $i++;
                }
                $sym = substr($objBody, $startV, $i - $startV);
                if (isset($symbolToFile[$sym])) {
                    $registry[$slug] = [
                        'file' => $symbolToFile[$sym]['file'],
                        'fn' => $symbolToFile[$sym]['orig'],
                        'props' => null,
                    ];
                }
            }

            $nextComma = self::findTopLevelChar(substr($objBody, $i), ',');
            $i = $nextComma === null ? $len : $i + $nextComma + 1;
        }

        return self::$registry = $registry;
    }

    /**
     * @return array{imports: array<string, array{source: string, isType: bool, orig: string}>, decls: array<string, array{order: int, code: string}>, localFiles: array<string, string>}
     */
    private static function parseFile(string $filePath): array
    {
        if (isset(self::$parsedFiles[$filePath])) {
            return self::$parsedFiles[$filePath];
        }

        if (! File::exists($filePath)) {
            return self::$parsedFiles[$filePath] = ['imports' => [], 'decls' => [], 'localFiles' => []];
        }

        $src = File::get($filePath);
        $len = strlen($src);
        $imports = [];
        $localFiles = [];
        $decls = [];
        $order = 0;
        $i = 0;
        $dir = dirname($filePath);

        while ($i < $len) {
            $i = self::skipTrivia($src, $i);
            if ($i >= $len) {
                break;
            }

            // Skip top-level imports and record them
            if (str_starts_with(substr($src, $i, 7), 'import ') || str_starts_with(substr($src, $i, 12), 'import type ')) {
                $stmtEnd = self::findStatementEnd($src, $i);
                $stmt = substr($src, $i, $stmtEnd - $i + 1);
                self::recordImport($stmt, $dir, $imports, $localFiles);
                $i = $stmtEnd + 1;
                continue;
            }

            $chunk = substr($src, $i, 80);

            // Top-level function declaration
            if (preg_match('/^(export\s+)?(async\s+)?function\s+([A-Za-z0-9_]+)\s*(?:<|\()/', $chunk, $fm)) {
                $name = $fm[3];
                $braceStart = self::findFunctionBodyBrace($src, $i);
                if ($braceStart !== null) {
                    $braceEnd = self::findMatchingDelimiter($src, $braceStart, '{', '}');
                    if ($braceEnd !== null) {
                        $decls[$name] = [
                            'order' => $order++,
                            'code' => trim(substr($src, $i, $braceEnd - $i + 1)),
                        ];
                        $i = $braceEnd + 1;
                        continue;
                    }
                }
            }

            // Top-level const / let / var / type / interface declaration
            if (preg_match('/^(export\s+)?(const|let|var|type|interface)\s+([A-Za-z0-9_]+)\b/', $chunk, $dm)) {
                $name = $dm[3];
                $stmtEnd = self::findDeclarationEnd($src, $i, $dm[2]);
                $decls[$name] = [
                    'order' => $order++,
                    'code' => trim(substr($src, $i, $stmtEnd - $i + 1)),
                ];
                $i = $stmtEnd + 1;
                continue;
            }

            // Skip unrecognized top-level statement safely
            $stmtEnd = self::findStatementEnd($src, $i);
            $i = max($i + 1, $stmtEnd + 1);
        }

        return self::$parsedFiles[$filePath] = [
            'imports' => $imports,
            'decls' => $decls,
            'localFiles' => $localFiles,
        ];
    }

    /**
     * @param array<string, array{source: string, isType: bool, orig: string}> $imports
     * @param array<string, string> $localFiles
     */
    private static function recordImport(string $stmt, string $dir, array &$imports, array &$localFiles): void
    {
        if (! preg_match('/from\s*[\'"]([^\'"]+)[\'"]\s*;?$/s', trim($stmt), $srcMatch)) {
            return;
        }
        $rawSource = $srcMatch[1];
        $stmtIsTypeOnly = (bool) preg_match('/^import\s+type\s+/', trim($stmt));

        $mappedSource = $rawSource;
        $isLocalDemo = false;

        if ($rawSource === '..' || $rawSource === '../index' || str_starts_with($rawSource, '../components/') || str_starts_with($rawSource, '../hooks/') || str_starts_with($rawSource, '../lib/')) {
            $mappedSource = '@teknovate/vibeui';
        } elseif (str_starts_with($rawSource, './')) {
            $isLocalDemo = true;
            $candidate = $dir . '/' . substr($rawSource, 2) . '.tsx';
            if (File::exists($candidate)) {
                $localFiles[substr($rawSource, 2)] = $candidate;
            }
        } elseif (str_starts_with($rawSource, '../')) {
            // Docs-internal helper (e.g. FormServerPayloadModal) — stripped during extraction
            return;
        }

        if (preg_match('/import\s+(?:type\s+)?\{([^}]+)\}/s', $stmt, $bm)) {
            foreach (explode(',', $bm[1]) as $item) {
                $item = trim($item);
                if ($item === '') {
                    continue;
                }
                $itemIsType = $stmtIsTypeOnly;
                if (str_starts_with($item, 'type ')) {
                    $itemIsType = true;
                    $item = trim(substr($item, 5));
                }
                if (preg_match('/^([A-Za-z0-9_]+)\s+as\s+([A-Za-z0-9_]+)$/', $item, $am)) {
                    $orig = $am[1];
                    $local = $am[2];
                } else {
                    $orig = $item;
                    $local = $item;
                }

                if ($isLocalDemo) {
                    $candidate = $dir . '/' . substr($rawSource, 2) . '.tsx';
                    $localFiles[$local] = $candidate;
                } else {
                    $imports[$local] = [
                        'source' => $mappedSource,
                        'isType' => $itemIsType,
                        'orig' => $orig,
                    ];
                }
            }
        }
    }

    private static function extractEntry(string $filePath, string $fnName, ?string $withPropsRaw): ?string
    {
        $parsed = self::parseFile($filePath);
        if (! isset($parsed['decls'][$fnName])) {
            return null;
        }

        $included = [];
        $queue = [$fnName];
        $externalDecls = [];
        $mergedImports = $parsed['imports'];

        while (! empty($queue)) {
            $sym = array_shift($queue);
            if (isset($included[$sym]) || ! isset($parsed['decls'][$sym])) {
                continue;
            }
            $included[$sym] = $parsed['decls'][$sym];
            $bodyCode = $parsed['decls'][$sym]['code'];

            $idents = self::extractIdentifiers($bodyCode);
            foreach ($idents as $id) {
                if ($id === $sym) {
                    continue;
                }
                if (isset($parsed['decls'][$id]) && ! isset($included[$id])) {
                    $queue[] = $id;
                } elseif (isset($parsed['localFiles'][$id]) && ! isset($externalDecls[$id])) {
                    $extParsed = self::parseFile($parsed['localFiles'][$id]);
                    if (isset($extParsed['decls'][$id])) {
                        $externalDecls[$id] = $extParsed['decls'][$id]['code'];
                        foreach ($extParsed['imports'] as $impSym => $impMeta) {
                            if (! isset($mergedImports[$impSym])) {
                                $mergedImports[$impSym] = $impMeta;
                            }
                        }
                    }
                }
            }
        }

        uasort($included, static fn (array $a, array $b) => $a['order'] <=> $b['order']);

        $blocks = array_values($externalDecls);
        foreach ($included as $sym => $meta) {
            $code = $meta['code'];
            if ($withPropsRaw !== null && $sym === $fnName) {
                $code = preg_replace('/^export\s+/', '', $code) ?? $code;
            }
            $blocks[] = $code;
        }

        if ($withPropsRaw !== null) {
            $jsxAttrs = self::propsObjectToJsxAttributes($withPropsRaw);
            $attrStr = $jsxAttrs !== '' ? ' ' . $jsxAttrs : '';
            $blocks[] = "export function Example() {\n    return <{$fnName}{$attrStr} />;\n}";
        }

        $bodyOutput = implode("\n\n", $blocks);

        // Replace docs-only modal payload helper with clean console.log so snippets stay standalone
        if (str_contains($bodyOutput, 'emitFormServerPayload(')) {
            $bodyOutput = preg_replace('/emitFormServerPayload\(([^,]+),\s*[^)]+\)/', 'console.log($1)', $bodyOutput) ?? $bodyOutput;
        }

        $allIdents = array_flip(self::extractIdentifiers($bodyOutput));
        $importLines = [];

        if (str_contains($bodyOutput, 'React.')) {
            $importLines[] = "import * as React from 'react';";
        }

        $grouped = [];
        foreach ($mergedImports as $local => $meta) {
            if (! isset($allIdents[$local])) {
                continue;
            }
            $spec = ($meta['isType'] ? 'type ' : '') . ($meta['orig'] !== $local ? "{$meta['orig']} as {$local}" : $local);
            $grouped[$meta['source']][$spec] = $spec;
        }

        // Put '@teknovate/vibeui' first after React, then third-party packages sorted alphabetically
        uksort($grouped, static function (string $a, string $b): int {
            if ($a === '@teknovate/vibeui') {
                return -1;
            }
            if ($b === '@teknovate/vibeui') {
                return 1;
            }

            return strcmp($a, $b);
        });

        foreach ($grouped as $source => $specMap) {
            $specs = array_values($specMap);
            usort($specs, static function (string $a, string $b): int {
                $aType = str_starts_with($a, 'type ');
                $bType = str_starts_with($b, 'type ');
                if ($aType !== $bType) {
                    return $aType ? 1 : -1;
                }

                return strcmp(str_replace('type ', '', $a), str_replace('type ', '', $b));
            });

            $singleLine = "import { " . implode(', ', $specs) . " } from '{$source}';";
            if (count($specs) > 4 || strlen($singleLine) > 96) {
                $importLines[] = "import {\n    " . implode(",\n    ", $specs) . ",\n} from '{$source}';";
            } else {
                $importLines[] = $singleLine;
            }
        }

        return ($importLines !== [] ? implode("\n", $importLines) . "\n\n" : '') . $bodyOutput;
    }

    private static function propsObjectToJsxAttributes(string $raw): string
    {
        $trimmed = trim($raw);
        if (! str_starts_with($trimmed, '{') || ! str_ends_with($trimmed, '}')) {
            return '';
        }
        $inner = trim(substr($trimmed, 1, -1));
        if ($inner === '') {
            return '';
        }

        $pairs = self::splitTopLevel($inner, ',');
        $attrs = [];
        foreach ($pairs as $pair) {
            $pair = trim($pair);
            if ($pair === '') {
                continue;
            }
            $colonPos = self::findTopLevelChar($pair, ':');
            if ($colonPos === null) {
                continue;
            }
            $key = trim(substr($pair, 0, $colonPos));
            $val = trim(substr($pair, $colonPos + 1));

            if ($val === 'true') {
                $attrs[] = $key;
            } elseif (preg_match('/^\'([^\']*)\'$/', $val, $sm) || preg_match('/^"([^"]*)"$/', $val, $sm)) {
                $attrs[] = $key . '="' . $sm[1] . '"';
            } else {
                $attrs[] = $key . '={' . $val . '}';
            }
        }

        return implode(' ', $attrs);
    }

    /**
     * @return list<string>
     */
    private static function extractIdentifiers(string $code): array
    {
        // Strip comments and string literal bodies lightly to reduce spurious matches
        $cleaned = preg_replace('/\/\*[\s\S]*?\*\//', ' ', $code) ?? $code;
        $cleaned = preg_replace('/\/\/[^\n]*/', ' ', $cleaned) ?? $cleaned;
        preg_match_all('/\b([A-Za-z_][A-Za-z0-9_]*)\b/', $cleaned, $m);

        return array_values(array_unique($m[1]));
    }

    private static function skipTrivia(string $src, int $i): int
    {
        $len = strlen($src);
        while ($i < $len) {
            $ch = $src[$i];
            if ($ch === ' ' || $ch === "\t" || $ch === "\n" || $ch === "\r") {
                $i++;
                continue;
            }
            if ($ch === '/' && ($src[$i + 1] ?? '') === '/') {
                $nl = strpos($src, "\n", $i + 2);
                $i = $nl === false ? $len : $nl + 1;
                continue;
            }
            if ($ch === '/' && ($src[$i + 1] ?? '') === '*') {
                $end = strpos($src, '*/', $i + 2);
                $i = $end === false ? $len : $end + 2;
                continue;
            }
            break;
        }

        return $i;
    }

    private static function findStringEnd(string $src, int $start, string $quote): int
    {
        $len = strlen($src);
        $i = $start + 1;
        while ($i < $len) {
            $ch = $src[$i];
            if ($ch === '\\') {
                $i += 2;
                continue;
            }
            if ($quote === '`' && $ch === '$' && ($src[$i + 1] ?? '') === '{') {
                $close = self::findMatchingDelimiter($src, $i + 1, '{', '}');
                if ($close === null) {
                    return $len - 1;
                }
                $i = $close + 1;
                continue;
            }
            if ($ch === $quote) {
                return $i;
            }
            $i++;
        }

        return $len - 1;
    }

    private static function skipComment(string $src, int $i, int $len): ?int
    {
        $ch = $src[$i];
        $prev = $i > 0 ? $src[$i - 1] : '';
        if ($ch === '/' && ($src[$i + 1] ?? '') === '/' && $prev !== ':') {
            $nl = strpos($src, "\n", $i + 2);

            return $nl === false ? $len : $nl + 1;
        }
        if ($ch === '/' && ($src[$i + 1] ?? '') === '*' && ! preg_match('/[A-Za-z0-9_:]/', $prev)) {
            $end = strpos($src, '*/', $i + 2);
            if ($end !== false) {
                return $end + 2;
            }
        }

        return null;
    }

    private static function findMatchingDelimiter(string $src, int $openPos, string $open, string $close): ?int
    {
        $len = strlen($src);
        $depth = 0;
        $i = $openPos;

        while ($i < $len) {
            $skipped = self::skipComment($src, $i, $len);
            if ($skipped !== null) {
                $i = $skipped;
                continue;
            }
            $ch = $src[$i];
            if ($ch === "'" || $ch === '"' || $ch === '`') {
                $i = self::findStringEnd($src, $i, $ch) + 1;
                continue;
            }
            if ($ch === $open) {
                $depth++;
            } elseif ($ch === $close) {
                $depth--;
                if ($depth === 0) {
                    return $i;
                }
            }
            $i++;
        }

        return null;
    }

    private static function findFunctionBodyBrace(string $src, int $start): ?int
    {
        $len = strlen($src);
        $i = $start;
        $parenDepth = 0;
        $angleDepth = 0;
        $seenParams = false;

        while ($i < $len) {
            $skipped = self::skipComment($src, $i, $len);
            if ($skipped !== null) {
                $i = $skipped;
                continue;
            }
            $ch = $src[$i];
            if ($ch === "'" || $ch === '"' || $ch === '`') {
                $i = self::findStringEnd($src, $i, $ch) + 1;
                continue;
            }
            if ($ch === '(' && $angleDepth === 0) {
                $parenDepth++;
            } elseif ($ch === ')' && $parenDepth > 0) {
                $parenDepth--;
                if ($parenDepth === 0) {
                    $seenParams = true;
                }
            } elseif ($parenDepth === 0) {
                if ($ch === '<') {
                    $angleDepth++;
                } elseif ($ch === '>' && $angleDepth > 0) {
                    $angleDepth--;
                } elseif ($ch === '{' && $angleDepth === 0 && $seenParams) {
                    $close = self::findMatchingDelimiter($src, $i, '{', '}');
                    if ($close !== null) {
                        $after = self::skipTrivia($src, $close + 1);
                        $nextCh = $src[$after] ?? '';
                        if ($nextCh === '{' || $nextCh === '|' || $nextCh === '&' || $nextCh === '[') {
                            $i = $after;
                            continue;
                        }
                    }

                    return $i;
                }
            }
            $i++;
        }

        return null;
    }

    private static function findDeclarationEnd(string $src, int $start, string $keyword): int
    {
        if ($keyword === 'interface') {
            $brace = strpos($src, '{', $start);
            if ($brace !== false) {
                $close = self::findMatchingDelimiter($src, $brace, '{', '}');
                if ($close !== null) {
                    return $close;
                }
            }
        }

        return self::findStatementEnd($src, $start);
    }

    private static function findStatementEnd(string $src, int $start): int
    {
        $len = strlen($src);
        $brace = 0;
        $paren = 0;
        $bracket = 0;
        $i = $start;

        while ($i < $len) {
            $skipped = self::skipComment($src, $i, $len);
            if ($skipped !== null) {
                $i = $skipped;
                continue;
            }
            $ch = $src[$i];
            if ($ch === "'" || $ch === '"' || $ch === '`') {
                $i = self::findStringEnd($src, $i, $ch) + 1;
                continue;
            }
            if ($ch === '{') {
                $brace++;
            } elseif ($ch === '}') {
                if ($brace > 0) {
                    $brace--;
                }
            } elseif ($ch === '(') {
                $paren++;
            } elseif ($ch === ')') {
                if ($paren > 0) {
                    $paren--;
                }
            } elseif ($ch === '[') {
                $bracket++;
            } elseif ($ch === ']') {
                if ($bracket > 0) {
                    $bracket--;
                }
            } elseif ($ch === ';' && $brace === 0 && $paren === 0 && $bracket === 0) {
                return $i;
            }
            $i++;
        }

        return $len - 1;
    }

    private static function findTopLevelChar(string $str, string $target): ?int
    {
        $len = strlen($str);
        $brace = 0;
        $paren = 0;
        $bracket = 0;
        $i = 0;

        while ($i < $len) {
            $ch = $str[$i];
            if ($ch === "'" || $ch === '"' || $ch === '`') {
                $i = self::findStringEnd($str, $i, $ch) + 1;
                continue;
            }
            if ($ch === '{') {
                $brace++;
            } elseif ($ch === '}' && $brace > 0) {
                $brace--;
            } elseif ($ch === '(') {
                $paren++;
            } elseif ($ch === ')' && $paren > 0) {
                $paren--;
            } elseif ($ch === '[') {
                $bracket++;
            } elseif ($ch === ']' && $bracket > 0) {
                $bracket--;
            } elseif ($ch === $target && $brace === 0 && $paren === 0 && $bracket === 0) {
                return $i;
            }
            $i++;
        }

        return null;
    }

    /**
     * @return list<string>
     */
    private static function splitTopLevel(string $str, string $delimiter): array
    {
        $parts = [];
        $rest = $str;
        while (($pos = self::findTopLevelChar($rest, $delimiter)) !== null) {
            $parts[] = substr($rest, 0, $pos);
            $rest = substr($rest, $pos + 1);
        }
        $parts[] = $rest;

        return $parts;
    }
}
