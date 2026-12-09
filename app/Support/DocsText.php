<?php

namespace App\Support;

use Illuminate\Support\Facades\Blade;

final class DocsText
{
    private const INLINE_BADGE_CLASSES = 'min-h-5 h-auto py-0.5 font-mono border border-border/60 select-text whitespace-normal [overflow-wrap:anywhere] align-baseline leading-tight';

    /**
     * Compile the <vibe:badge> wrapper once per worker so inline code pills
     * reuse the real badge component without repeated view compilation.
     *
     * @return array{0: string, 1: string}
     */
    private static function inlineCodeBadgeParts(): array
    {
        static $parts = null;

        if ($parts !== null) {
            return $parts;
        }

        $placeholder = '__VIBE_DOCS_INLINE_CODE__';
        $rendered = trim(Blade::render(
            '<vibe:badge variant="secondary" size="sm" class="'.self::INLINE_BADGE_CLASSES.'"><code>'.$placeholder.'</code></vibe:badge>'
        ));

        $compact = preg_replace('/>\s+</', '><', $rendered) ?? $rendered;
        $segments = explode($placeholder, $compact, 2);

        return $parts = count($segments) === 2
            ? $segments
            : ['<code class="px-1.5 py-0.5 rounded bg-muted text-xs font-mono text-foreground">', '</code>'];
    }

    /**
     * Render a single escaped code token inside the canonical <vibe:badge> pill.
     */
    public static function codeBadge(string $code): string
    {
        [$badgePrefix, $badgeSuffix] = self::inlineCodeBadgeParts();

        return $badgePrefix
            .htmlspecialchars($code, ENT_QUOTES, 'UTF-8', false)
            .$badgeSuffix;
    }

    /**
     * Format inline documentation prose safely: preserve whitelisted HTML
     * formatting tags, convert Markdown backticks into inline <vibe:badge>
     * code pills, and escape raw tag mentions such as <canvas>, <dialog>, or <input>.
     */
    public static function inline(?string $text): string
    {
        if ($text === null || $text === '') {
            return '';
        }

        // Preserve lowercase formatting HTML and paired backtick spans; everything
        // else (including raw <canvas>, <dialog>, <input>, <Link>) is escaped below.
        $pattern = '/<code\b[^>]*>.*?<\/code>|<a\b[^>]*\bhref\s*=\s*(?:"[^"]*"|\'[^\']*\')[^>]*>.*?<\/a>|<\/?(?:kbd|strong|em|span|b|i|small|u|sup|sub|br)\b[^>]*\/?>|`([^`\r\n]+)`/s';

        if (! preg_match_all($pattern, $text, $matches, PREG_OFFSET_CAPTURE)) {
            return htmlspecialchars($text, ENT_QUOTES, 'UTF-8', false);
        }

        $out = '';
        $cursor = 0;

        foreach ($matches[0] as $idx => [$token, $offset]) {
            if ($offset > $cursor) {
                $out .= htmlspecialchars(substr($text, $cursor, $offset - $cursor), ENT_QUOTES, 'UTF-8', false);
            }

            $backtickInner = $matches[1][$idx][0] ?? null;
            $backtickMatched = ($matches[1][$idx][1] ?? -1) !== -1;

            if ($backtickMatched && $backtickInner !== null) {
                $out .= self::codeBadge($backtickInner);
            } else {
                $out .= $token;
            }

            $cursor = $offset + strlen($token);
        }

        if ($cursor < strlen($text)) {
            $out .= htmlspecialchars(substr($text, $cursor), ENT_QUOTES, 'UTF-8', false);
        }

        return $out;
    }
}
