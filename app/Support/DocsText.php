<?php

namespace App\Support;

final class DocsText
{
    private const INLINE_CODE_CLASS = 'px-1.5 py-0.5 rounded bg-muted text-xs font-mono text-foreground';

    /**
     * Format inline documentation prose safely: preserve whitelisted HTML
     * formatting tags, convert Markdown backticks into inline <code> badges,
     * and escape raw tag mentions such as <canvas>, <dialog>, or <input>.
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
                $out .= '<code class="'.self::INLINE_CODE_CLASS.'">'
                    .htmlspecialchars($backtickInner, ENT_QUOTES, 'UTF-8', false)
                    .'</code>';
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
