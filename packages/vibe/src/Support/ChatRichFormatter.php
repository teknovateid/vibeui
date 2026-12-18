<?php

namespace Teknovate\VibeUi\Support;

/**
 * Lightweight, escape-first Markdown-lite formatter for <vibe:chat.bubble :rich="true">.
 *
 * Escapes all raw HTML first before applying strict formatting allowlists
 * (paragraphs, lists, bold, italic, inline code, and safe http(s) or root-relative links).
 */
class ChatRichFormatter
{
    public static function format(string $text): string
    {
        $normalized = trim(str_replace(["\r\n", "\r"], "\n", $text));
        if ($normalized === '') {
            return '';
        }

        $blocks = preg_split('/\n{2,}/', $normalized) ?: [];
        $htmlParts = [];

        foreach ($blocks as $block) {
            $lines = explode("\n", $block);
            $i = 0;
            $total = count($lines);

            while ($i < $total) {
                if (self::isUnorderedLine($lines[$i])) {
                    $items = [];
                    while ($i < $total && self::isUnorderedLine($lines[$i])) {
                        $content = preg_replace('/^\s*[-*•]\s+/u', '', $lines[$i]) ?? $lines[$i];
                        $items[] = '<li>'.self::formatInline($content).'</li>';
                        $i++;
                    }
                    $htmlParts[] = '<ul>'.implode('', $items).'</ul>';
                    continue;
                }

                if (self::isOrderedLine($lines[$i])) {
                    $items = [];
                    while ($i < $total && self::isOrderedLine($lines[$i])) {
                        $content = preg_replace('/^\s*\d+\.\s+/u', '', $lines[$i]) ?? $lines[$i];
                        $items[] = '<li>'.self::formatInline($content).'</li>';
                        $i++;
                    }
                    $htmlParts[] = '<ol>'.implode('', $items).'</ol>';
                    continue;
                }

                $paraLines = [];
                while ($i < $total && ! self::isUnorderedLine($lines[$i]) && ! self::isOrderedLine($lines[$i])) {
                    $paraLines[] = self::formatInline($lines[$i]);
                    $i++;
                }

                if ($paraLines !== []) {
                    $htmlParts[] = '<p>'.implode('<br>', $paraLines).'</p>';
                }
            }
        }

        return implode("\n", $htmlParts);
    }

    protected static function isUnorderedLine(string $line): bool
    {
        return (bool) preg_match('/^\s*[-*•]\s+.+/u', $line);
    }

    protected static function isOrderedLine(string $line): bool
    {
        return (bool) preg_match('/^\s*\d+\.\s+.+/u', $line);
    }

    protected static function formatInline(string $line): string
    {
        $escaped = e(trim($line));
        $codePlaceholders = [];

        $withCodeTokens = (string) preg_replace_callback('/`([^`\n]+)`/', function (array $m) use (&$codePlaceholders): string {
            $token = "\x00VIBECODE".count($codePlaceholders)."\x00";
            $codePlaceholders[$token] = '<code>'.$m[1].'</code>';

            return $token;
        }, $escaped);

        // Safe links: [label](url) — allow only http://, https://, or single leading /
        $withLinks = (string) preg_replace_callback('/\[([^\[\]]+)\]\(([^\s)]*(?:\([^\s)]*\)[^\s)]*)*)\)/', function (array $m): string {
            $label = $m[1];
            $rawUrl = html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');

            if (self::isSafeHref($rawUrl)) {
                return '<a href="'.e($rawUrl).'" target="_blank" rel="noopener noreferrer">'.$label.'</a>';
            }

            return $label;
        }, $withCodeTokens);

        // Bold **text** and italic *text*
        $withBold = (string) preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $withLinks);
        $withItalic = (string) preg_replace('/(?<!\*)\*(?!\*)(.+?)(?<!\*)\*(?!\*)/s', '<em>$1</em>', $withBold);

        if ($codePlaceholders !== []) {
            return strtr($withItalic, $codePlaceholders);
        }

        return $withItalic;
    }

    protected static function isSafeHref(string $url): bool
    {
        $trimmed = trim($url);
        if ($trimmed === '') {
            return false;
        }
        if (str_starts_with($trimmed, '/') && ! str_starts_with($trimmed, '//')) {
            return true;
        }

        $scheme = strtolower((string) parse_url($trimmed, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true);
    }
}
