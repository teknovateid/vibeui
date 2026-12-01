<?php

namespace Teknovate\VibeUi\Support;

use Illuminate\Support\Facades\File;
use PhpToken;

/**
 * Merges default package PHP array files (config and lang) into existing local files
 * without overwriting user-customized values, expressions, comments, or order.
 */
class ConfigMerger
{
    /**
     * Copy $sourcePath to $targetPath when missing, or merge only missing keys when present.
     */
    public static function mergeFile(string $targetPath, string $sourcePath): bool
    {
        if (! File::exists($sourcePath)) {
            return false;
        }

        File::ensureDirectoryExists(dirname($targetPath));

        if (! File::exists($targetPath)) {
            return File::copy($sourcePath, $targetPath);
        }

        $existing = File::get($targetPath);
        $default = File::get($sourcePath);
        $merged = self::merge($existing, $default);

        if ($merged === $existing) {
            return true;
        }

        return File::put($targetPath, $merged) !== false;
    }

    /**
     * Merge missing keys from $defaultContent into $existingContent.
     */
    public static function merge(string $existingContent, string $defaultContent): string
    {
        $targetTokens = PhpToken::tokenize($existingContent);
        $sourceTokens = PhpToken::tokenize($defaultContent);

        $targetArray = self::parseReturnedArray($targetTokens, $existingContent);
        $sourceArray = self::parseReturnedArray($sourceTokens, $defaultContent);

        if ($targetArray === null || $sourceArray === null) {
            return $existingContent;
        }

        $eol = str_contains($existingContent, "\r\n") ? "\r\n" : "\n";
        $edits = [];

        self::collectEdits($targetArray, $sourceArray, $existingContent, $defaultContent, $eol, $edits);

        if ($edits === []) {
            return $existingContent;
        }

        usort($edits, static fn (array $a, array $b): int => $b['offset'] <=> $a['offset']);

        $result = $existingContent;
        foreach ($edits as $edit) {
            $result = substr_replace($result, $edit['replacement'], $edit['offset'], $edit['length']);
        }

        return $result;
    }

    /**
     * Parse the top-level `return [ ... ]` or `return array( ... )` node.
     *
     * @param  array<int, PhpToken>  $tokens
     */
    private static function parseReturnedArray(array $tokens, string $content): ?array
    {
        $count = count($tokens);
        $paren = 0;
        $bracket = 0;
        $brace = 0;

        for ($i = 0; $i < $count; $i++) {
            $token = $tokens[$i];

            if ($paren === 0 && $bracket === 0 && $brace === 0 && $token->id === T_RETURN) {
                $nextIdx = self::nextNonTriviaIndex($tokens, $i + 1, $count);
                if ($nextIdx === null) {
                    return null;
                }

                return self::parseArrayValueAt($tokens, $nextIdx, $count - 1, $content);
            }

            self::advanceDepth($token, $paren, $bracket, $brace);
        }

        return null;
    }

    /**
     * Parse an array literal starting at $startIdx within $maxIdx bounds.
     *
     * @param  array<int, PhpToken>  $tokens
     */
    private static function parseArrayValueAt(array $tokens, int $startIdx, int $maxIdx, string $content): ?array
    {
        $first = $tokens[$startIdx];

        if ($first->text === '[') {
            $closeIdx = self::findMatchingDelimiter($tokens, $startIdx, $maxIdx, '[', ']');
            if ($closeIdx === null) {
                return null;
            }

            return self::parseArrayNode($tokens, $startIdx, $closeIdx, $content);
        }

        if ($first->id === T_ARRAY) {
            $openIdx = self::nextNonTriviaIndex($tokens, $startIdx + 1, $maxIdx + 1);
            if ($openIdx === null || $tokens[$openIdx]->text !== '(') {
                return null;
            }

            $closeIdx = self::findMatchingDelimiter($tokens, $openIdx, $maxIdx, '(', ')');
            if ($closeIdx === null) {
                return null;
            }

            return self::parseArrayNode($tokens, $openIdx, $closeIdx, $content);
        }

        return null;
    }

    /**
     * Parse entries inside `[ ... ]` or `( ... )`.
     *
     * @param  array<int, PhpToken>  $tokens
     */
    private static function parseArrayNode(array $tokens, int $openIdx, int $closeIdx, string $content): array
    {
        $entries = [];
        $paren = 0;
        $bracket = 0;
        $brace = 0;
        $chunkStart = $openIdx + 1;
        $lastTokenEnd = null;
        $hasTrailingComma = false;
        $hasListItems = false;

        for ($i = $openIdx + 1; $i < $closeIdx; $i++) {
            $token = $tokens[$i];

            if ($paren === 0 && $bracket === 0 && $brace === 0 && $token->text === ',') {
                $parsed = self::parseArrayEntry($tokens, $chunkStart, $i - 1, $token->pos, $content);
                if ($parsed !== null) {
                    $entries[] = $parsed['entry'];
                    $hasListItems = $hasListItems || ! $parsed['entry']['hasDoubleArrow'];
                    $lastTokenEnd = $token->pos + strlen($token->text);
                    $hasTrailingComma = true;
                }
                $chunkStart = $i + 1;
                continue;
            }

            self::advanceDepth($token, $paren, $bracket, $brace);
        }

        if ($chunkStart < $closeIdx) {
            $parsed = self::parseArrayEntry($tokens, $chunkStart, $closeIdx - 1, null, $content);
            if ($parsed !== null) {
                $entries[] = $parsed['entry'];
                $hasListItems = $hasListItems || ! $parsed['entry']['hasDoubleArrow'];
                $lastTokenEnd = $parsed['entry']['valueEndPos'];
                $hasTrailingComma = false;
            }
        }

        $entriesByKey = [];
        foreach ($entries as $entry) {
            if ($entry['key'] !== null) {
                $entriesByKey[$entry['key']] = $entry;
            }
        }

        return [
            'openPos' => $tokens[$openIdx]->pos,
            'closePos' => $tokens[$closeIdx]->pos,
            'lastTokenEnd' => $lastTokenEnd,
            'hasTrailingComma' => $hasTrailingComma,
            'isEmpty' => $entries === [],
            'isAssoc' => $entries !== [] && ! $hasListItems,
            'entries' => $entries,
            'entriesByKey' => $entriesByKey,
        ];
    }

    /**
     * Parse one comma-delimited element of a PHP array.
     *
     * @param  array<int, PhpToken>  $tokens
     */
    private static function parseArrayEntry(
        array $tokens,
        int $startIdx,
        int $endIdx,
        ?int $commaPos,
        string $content
    ): ?array {
        $firstNonTrivia = self::nextNonTriviaIndex($tokens, $startIdx, $endIdx + 1);
        if ($firstNonTrivia === null) {
            return null;
        }

        $lastNonTrivia = self::prevNonTriviaIndex($tokens, $endIdx, $firstNonTrivia);
        if ($lastNonTrivia === null) {
            return null;
        }

        $arrowIdx = self::findTopLevelDoubleArrow($tokens, $firstNonTrivia, $lastNonTrivia);
        $key = null;
        $valueArray = null;

        if ($arrowIdx !== null) {
            $key = self::decodeArrayKey($tokens, $firstNonTrivia, $arrowIdx - 1);
            $valFirst = self::nextNonTriviaIndex($tokens, $arrowIdx + 1, $lastNonTrivia + 1);
            if ($valFirst !== null) {
                $candidateArray = self::parseArrayValueAt($tokens, $valFirst, $lastNonTrivia, $content);
                if ($candidateArray !== null) {
                    $valLast = self::prevNonTriviaIndex($tokens, $lastNonTrivia, $valFirst);
                    if ($valLast !== null && $tokens[$valLast]->pos === $candidateArray['closePos']) {
                        $valueArray = $candidateArray;
                    }
                }
            }
        }

        $lastTok = $tokens[$lastNonTrivia];

        return [
            'entry' => [
                'key' => $key,
                'hasDoubleArrow' => $arrowIdx !== null,
                'keyStartPos' => $tokens[$firstNonTrivia]->pos,
                'valueEndPos' => $lastTok->pos + strlen($lastTok->text),
                'commaPos' => $commaPos,
                'valueArray' => $valueArray,
            ],
        ];
    }

    /**
     * Recursively collect insertion edits for missing config keys.
     */
    private static function collectEdits(
        array $targetArray,
        array $sourceArray,
        string $targetContent,
        string $sourceContent,
        string $eol,
        array &$edits
    ): void {
        if (! $sourceArray['isAssoc']) {
            return;
        }

        $missingEntries = [];

        foreach ($sourceArray['entries'] as $index => $sourceEntry) {
            $key = $sourceEntry['key'];
            if ($key === null) {
                continue;
            }

            if (isset($targetArray['entriesByKey'][$key])) {
                $targetEntry = $targetArray['entriesByKey'][$key];
                $sourceChild = $sourceEntry['valueArray'];
                $targetChild = $targetEntry['valueArray'];

                if (
                    $sourceChild !== null
                    && $sourceChild['isAssoc']
                    && $targetChild !== null
                    && ($targetChild['isAssoc'] || $targetChild['isEmpty'])
                ) {
                    self::collectEdits($targetChild, $sourceChild, $targetContent, $sourceContent, $eol, $edits);
                }

                continue;
            }

            $prevEntry = $index > 0 ? $sourceArray['entries'][$index - 1] : null;
            $missingEntries[] = [$sourceEntry, $prevEntry];
        }

        if ($missingEntries === []) {
            return;
        }

        $targetIndent = self::resolveTargetEntryIndent($targetArray, $targetContent);
        $closingIndent = self::lineIndentAt($targetContent, $targetArray['openPos']);

        $formattedChunks = [];
        foreach ($missingEntries as [$sourceEntry, $prevEntry]) {
            $formattedChunks[] = self::formatMissingEntry(
                $sourceEntry,
                $prevEntry,
                $sourceArray['openPos'],
                $sourceContent,
                $targetIndent,
                $eol
            );
        }

        $joinedBlock = '';
        foreach ($formattedChunks as $idx => $chunk) {
            if ($idx > 0) {
                $joinedBlock .= $chunk['hasComment'] ? $eol.$eol : $eol;
            }
            $joinedBlock .= $chunk['text'];
        }

        $firstHasComment = $formattedChunks[0]['hasComment'];

        self::appendArrayInsertEdits(
            $targetArray,
            $targetContent,
            $joinedBlock,
            $firstHasComment,
            $closingIndent,
            $eol,
            $edits
        );
    }

    /**
     * Build splice edit(s) inserting $joinedBlock at the end of $targetArray.
     */
    private static function appendArrayInsertEdits(
        array $targetArray,
        string $targetContent,
        string $joinedBlock,
        bool $firstHasComment,
        string $closingIndent,
        string $eol,
        array &$edits
    ): void {
        $openPos = $targetArray['openPos'];
        $closePos = $targetArray['closePos'];

        if ($targetArray['isEmpty']) {
            $inner = substr($targetContent, $openPos + 1, $closePos - ($openPos + 1));
            if (str_contains($inner, "\n")) {
                $closeLineStart = self::lineStartAt($targetContent, $closePos);
                $prefix = '';
                $beforeCloseLine = substr($targetContent, $openPos + 1, $closeLineStart - ($openPos + 1));
                if (! str_ends_with($beforeCloseLine, "\n") && ! str_ends_with($beforeCloseLine, "\r")) {
                    $prefix = $eol;
                }
                $edits[] = [
                    'offset' => $closeLineStart,
                    'length' => 0,
                    'replacement' => $prefix.$joinedBlock.$eol,
                ];

                return;
            }

            $edits[] = [
                'offset' => $openPos + 1,
                'length' => $closePos - ($openPos + 1),
                'replacement' => $eol.$joinedBlock.$eol.$closingIndent,
            ];

            return;
        }

        $lastTokenEnd = $targetArray['lastTokenEnd'];
        $tail = substr($targetContent, $lastTokenEnd, $closePos - $lastTokenEnd);

        if (str_contains($tail, "\n")) {
            if (! $targetArray['hasTrailingComma']) {
                $edits[] = [
                    'offset' => $lastTokenEnd,
                    'length' => 0,
                    'replacement' => ',',
                ];
            }

            $closeLineStart = self::lineStartAt($targetContent, $closePos);
            $preceding = substr($targetContent, $openPos, $closeLineStart - $openPos);
            $needsBlankLine = $firstHasComment && ! preg_match("/(?:\r?\n)[ \t]*(?:\r?\n)$/", $preceding);

            $edits[] = [
                'offset' => $closeLineStart,
                'length' => 0,
                'replacement' => ($needsBlankLine ? $eol : '').$joinedBlock.$eol,
            ];

            return;
        }

        $commaPrefix = $targetArray['hasTrailingComma'] ? '' : ',';

        if ($lastTokenEnd === $closePos) {
            $edits[] = [
                'offset' => $closePos,
                'length' => 0,
                'replacement' => $commaPrefix.$eol.$joinedBlock.$eol.$closingIndent,
            ];

            return;
        }

        if (preg_match('/^[ \t]*$/', $tail) === 1) {
            $edits[] = [
                'offset' => $lastTokenEnd,
                'length' => $closePos - $lastTokenEnd,
                'replacement' => $commaPrefix.$eol.$joinedBlock.$eol.$closingIndent,
            ];

            return;
        }

        if (! $targetArray['hasTrailingComma']) {
            $edits[] = [
                'offset' => $lastTokenEnd,
                'length' => 0,
                'replacement' => ',',
            ];
        }

        $edits[] = [
            'offset' => $closePos,
            'length' => 0,
            'replacement' => $eol.$joinedBlock.$eol.$closingIndent,
        ];
    }

    /**
     * Extract a missing entry from $sourceContent along with any attached leading comment block.
     *
     * @return array{text: string, hasComment: bool}
     */
    private static function formatMissingEntry(
        array $entry,
        ?array $prevEntry,
        int $arrayOpenPos,
        string $sourceContent,
        string $targetIndent,
        string $eol
    ): array {
        $searchStart = $prevEntry === null
            ? $arrayOpenPos + 1
            : ($prevEntry['commaPos'] !== null ? $prevEntry['commaPos'] + 1 : $prevEntry['valueEndPos']);

        $rawGap = substr($sourceContent, $searchStart, $entry['keyStartPos'] - $searchStart);

        if ($prevEntry !== null) {
            $rawGap = str_contains($rawGap, "\n")
                ? (string) preg_replace('/^[^\r\n]*\r?\n/', '', $rawGap, 1)
                : '';
        }

        $rawGap = str_replace(["\r\n", "\r"], "\n", $rawGap);
        $rawGap = (string) preg_replace('/^(?:[ \t]*\n)+/', '', $rawGap);

        // Single-line opening gap (`['a' => 1]`) has leading spaces but no comment or newline.
        if (! str_contains($rawGap, "\n") && ltrim($rawGap, " \t") === '') {
            $rawGap = '';
        }

        $hasComment = ltrim($rawGap, " \t\n") !== '';
        $valueSlice = str_replace(["\r\n", "\r"], "\n", substr($sourceContent, $entry['keyStartPos'], $entry['valueEndPos'] - $entry['keyStartPos']));
        $rawBlock = $rawGap.$valueSlice.',';

        $sourceIndent = self::lineIndentAt($sourceContent, $entry['keyStartPos']);
        $reindented = self::reindentBlock($rawBlock, $sourceIndent, $targetIndent, $rawGap === '', $eol);

        return [
            'text' => $reindented,
            'hasComment' => $hasComment,
        ];
    }

    private static function reindentBlock(
        string $block,
        string $sourceIndent,
        string $targetIndent,
        bool $firstLineUnindented,
        string $eol
    ): string {
        $lines = explode("\n", $block);

        foreach ($lines as $i => $line) {
            if ($i === 0 && $firstLineUnindented) {
                $lines[$i] = $targetIndent.$line;
                continue;
            }

            if ($line === '') {
                continue;
            }

            if ($sourceIndent === $targetIndent) {
                continue;
            }

            if ($sourceIndent !== '' && str_starts_with($line, $sourceIndent)) {
                $lines[$i] = $targetIndent.substr($line, strlen($sourceIndent));
            } elseif ($sourceIndent === '') {
                $lines[$i] = $targetIndent.$line;
            }
        }

        return implode($eol, $lines);
    }

    private static function resolveTargetEntryIndent(array $targetArray, string $targetContent): string
    {
        if ($targetArray['entries'] !== []) {
            $firstKeyPos = $targetArray['entries'][0]['keyStartPos'];
            $lineStart = self::lineStartAt($targetContent, $firstKeyPos);
            $beforeKey = substr($targetContent, $lineStart, $firstKeyPos - $lineStart);
            if (preg_match('/^[ \t]*$/', $beforeKey) === 1) {
                return $beforeKey;
            }
        }

        return self::lineIndentAt($targetContent, $targetArray['openPos']).'    ';
    }

    private static function lineStartAt(string $content, int $pos): int
    {
        if ($pos <= 0) {
            return 0;
        }

        $nl = strrpos(substr($content, 0, $pos), "\n");

        return $nl === false ? 0 : $nl + 1;
    }

    private static function lineIndentAt(string $content, int $pos): string
    {
        $lineStart = self::lineStartAt($content, $pos);
        $slice = substr($content, $lineStart, max(0, $pos - $lineStart));

        return preg_match('/^[ \t]*/', $slice, $m) === 1 ? $m[0] : '';
    }

    /**
     * @param  array<int, PhpToken>  $tokens
     */
    private static function findMatchingDelimiter(
        array $tokens,
        int $openIndex,
        int $maxIndex,
        string $openChar,
        string $closeChar
    ): ?int {
        $paren = 0;
        $bracket = 0;
        $brace = 0;

        for ($i = $openIndex + 1; $i <= $maxIndex; $i++) {
            $token = $tokens[$i];

            if ($paren === 0 && $bracket === 0 && $brace === 0 && $token->text === $closeChar) {
                return $i;
            }

            self::advanceDepth($token, $paren, $bracket, $brace);

            if ($paren < 0 || $bracket < 0 || $brace < 0) {
                return null;
            }
        }

        return null;
    }

    private static function advanceDepth(PhpToken $token, int &$paren, int &$bracket, int &$brace): void
    {
        $text = $token->text;

        if ($text === '(') {
            $paren++;
        } elseif ($text === ')') {
            $paren--;
        } elseif ($text === '[' || $token->id === T_ATTRIBUTE) {
            $bracket++;
        } elseif ($text === ']') {
            $bracket--;
        } elseif ($text === '{' || $token->id === T_CURLY_OPEN || $token->id === T_DOLLAR_OPEN_CURLY_BRACES) {
            $brace++;
        } elseif ($text === '}') {
            $brace--;
        }
    }

    /**
     * @param  array<int, PhpToken>  $tokens
     */
    private static function findTopLevelDoubleArrow(array $tokens, int $startIdx, int $endIdx): ?int
    {
        $paren = 0;
        $bracket = 0;
        $brace = 0;

        for ($i = $startIdx; $i <= $endIdx; $i++) {
            $token = $tokens[$i];

            if ($paren === 0 && $bracket === 0 && $brace === 0 && $token->id === T_DOUBLE_ARROW) {
                return $i;
            }

            self::advanceDepth($token, $paren, $bracket, $brace);
        }

        return null;
    }

    /**
     * @param  array<int, PhpToken>  $tokens
     */
    private static function decodeArrayKey(array $tokens, int $startIdx, int $endIdx): ?string
    {
        $keyToken = null;

        for ($i = $startIdx; $i <= $endIdx; $i++) {
            if (self::isTrivia($tokens[$i])) {
                continue;
            }
            if ($keyToken !== null) {
                return null;
            }
            $keyToken = $tokens[$i];
        }

        if ($keyToken === null) {
            return null;
        }

        if ($keyToken->id === T_CONSTANT_ENCAPSED_STRING) {
            $raw = $keyToken->text;
            $quote = $raw[0];
            $inner = substr($raw, 1, -1);

            if ($quote === "'") {
                return 's:'.strtr($inner, ["\\'" => "'", '\\\\' => '\\']);
            }

            if ($quote === '"') {
                return 's:'.stripcslashes($inner);
            }
        }

        if ($keyToken->id === T_LNUMBER) {
            return 'i:'.$keyToken->text;
        }

        return null;
    }

    /**
     * @param  array<int, PhpToken>  $tokens
     */
    private static function nextNonTriviaIndex(array $tokens, int $from, int $limitExclusive): ?int
    {
        for ($i = $from; $i < $limitExclusive; $i++) {
            if (! self::isTrivia($tokens[$i])) {
                return $i;
            }
        }

        return null;
    }

    /**
     * @param  array<int, PhpToken>  $tokens
     */
    private static function prevNonTriviaIndex(array $tokens, int $from, int $limitInclusive): ?int
    {
        for ($i = $from; $i >= $limitInclusive; $i--) {
            if (! self::isTrivia($tokens[$i])) {
                return $i;
            }
        }

        return null;
    }

    private static function isTrivia(PhpToken $token): bool
    {
        return $token->id === T_WHITESPACE || $token->id === T_COMMENT || $token->id === T_DOC_COMMENT;
    }
}
