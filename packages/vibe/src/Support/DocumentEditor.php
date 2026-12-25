<?php

declare(strict_types=1);

namespace Teknovate\VibeUi\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Shared presets, paper geometry, and safe HTML sanitization for <vibe:document-editor>.
 */
class DocumentEditor
{
    /**
     * Paper dimensions in millimeters (width x height, portrait).
     *
     * @var array<string, array{label: string, width_mm: float, height_mm: float, width_twip: int, height_twip: int}>
     */
    public const PAGE_FORMATS = [
        'A4' => [
            'label' => 'A4 (210 × 297 mm)',
            'width_mm' => 210.0,
            'height_mm' => 297.0,
            'width_twip' => 11906,
            'height_twip' => 16838,
        ],
        'Letter' => [
            'label' => 'Letter (216 × 279 mm)',
            'width_mm' => 215.9,
            'height_mm' => 279.4,
            'width_twip' => 12240,
            'height_twip' => 15840,
        ],
        'Legal' => [
            'label' => 'Legal (216 × 356 mm)',
            'width_mm' => 215.9,
            'height_mm' => 355.6,
            'width_twip' => 12240,
            'height_twip' => 20160,
        ],
        'A5' => [
            'label' => 'A5 (148 × 210 mm)',
            'width_mm' => 148.0,
            'height_mm' => 210.0,
            'width_twip' => 8391,
            'height_twip' => 11906,
        ],
    ];

    /**
     * @var array<string, array<int, string>>
     */
    public const FONT_GROUPS = [
        'Sans Serif' => ['Inter', 'Arial', 'Helvetica', 'Verdana', 'Plus Jakarta Sans'],
        'Serif' => ['Georgia', 'Times New Roman', 'Garamond', 'Merriweather'],
        'Monospace' => ['JetBrains Mono', 'Courier New', 'Consolas'],
    ];

    /**
     * @var array<int, string>
     */
    public const FONT_SIZES = ['8pt', '9pt', '10pt', '11pt', '12pt', '14pt', '16pt', '18pt', '20pt', '24pt', '28pt', '36pt', '48pt'];

    /**
     * @var array<int, string>
     */
    public const TEXT_COLORS = [
        '#111827', '#374151', '#6b7280', '#9ca3af',
        '#dc2626', '#ea580c', '#d97706', '#16a34a',
        '#0284c7', '#2563eb', '#7c3aed', '#db2777',
    ];

    /**
     * @var array<int, string>
     */
    private const ALLOWED_TAGS = [
        'p', 'br', 'hr', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'strong', 'b', 'em', 'i', 'u', 's', 'del', 'sub', 'sup', 'mark', 'code', 'pre',
        'blockquote', 'span', 'div',
        'ul', 'ol', 'li', 'label', 'input',
        'a', 'img',
        'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td', 'colgroup', 'col',
    ];

    /**
     * @var array<int, string>
     */
    private const DROP_CONTENT_TAGS = [
        'script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'template', 'noscript', 'form', 'meta', 'link',
    ];

    /**
     * @var array<string, array<int, string>>
     */
    private const ALLOWED_ATTRS = [
        '*' => ['style', 'class', 'dir'],
        'hr' => ['data-page-break'],
        'a' => ['href', 'target', 'rel', 'title'],
        'img' => ['src', 'alt', 'title', 'width', 'height'],
        'ul' => ['data-type'],
        'li' => ['data-type', 'data-checked'],
        'input' => ['type', 'checked', 'disabled'],
        'th' => ['colspan', 'rowspan', 'colwidth'],
        'td' => ['colspan', 'rowspan', 'colwidth'],
        'col' => ['span', 'width'],
        'mark' => ['data-color'],
    ];

    /**
     * @var array<int, string>
     */
    private const ALLOWED_STYLE_PROPS = [
        'font-family',
        'font-size',
        'font-weight',
        'font-style',
        'text-decoration',
        'color',
        'background-color',
        'text-align',
        'line-height',
        'width',
    ];

    /**
     * Sanitize document HTML preserving safe rich-text typography, tables, lists,
     * images, links, and page breaks while stripping scripts and unsafe attributes.
     */
    public static function sanitize(?string $html): string
    {
        $raw = trim((string) ($html ?? ''));
        if ($raw === '') {
            return '';
        }

        $prev = libxml_use_internal_errors(true);
        $dom = new DOMDocument('1.0', 'UTF-8');
        $wrapped = '<!DOCTYPE html><html><body><div id="__vibe_doc_root">' . $raw . '</div></body></html>';
        $dom->loadHTML('<?xml encoding="utf-8" ?>' . $wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        $root = $dom->getElementById('__vibe_doc_root');
        if (! $root) {
            return '';
        }

        self::sanitizeChildren($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return trim($output);
    }

    private static function sanitizeChildren(DOMNode $parent): void
    {
        $children = [];
        foreach ($parent->childNodes as $node) {
            $children[] = $node;
        }

        foreach ($children as $node) {
            if ($node->nodeType === XML_COMMENT_NODE) {
                $parent->removeChild($node);
                continue;
            }

            if ($node->nodeType !== XML_ELEMENT_NODE || ! $node instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($node->tagName);

            if (in_array($tag, self::DROP_CONTENT_TAGS, true)) {
                $parent->removeChild($node);
                continue;
            }

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                // Unwrap unknown containers while keeping safe text/children
                self::sanitizeChildren($node);
                while ($node->firstChild) {
                    $parent->insertBefore($node->firstChild, $node);
                }
                $parent->removeChild($node);
                continue;
            }

            // Restrict <input> strictly to disabled task-list checkboxes
            if ($tag === 'input' && strtolower((string) $node->getAttribute('type')) !== 'checkbox') {
                $parent->removeChild($node);
                continue;
            }

            self::sanitizeAttributes($node, $tag);
            self::sanitizeChildren($node);
        }
    }

    private static function sanitizeAttributes(DOMElement $el, string $tag): void
    {
        $allowed = array_merge(self::ALLOWED_ATTRS['*'], self::ALLOWED_ATTRS[$tag] ?? []);
        $names = [];
        foreach ($el->attributes as $attr) {
            $names[] = $attr->name;
        }

        foreach ($names as $name) {
            $lower = strtolower($name);
            if (str_starts_with($lower, 'on') || ! in_array($lower, $allowed, true)) {
                $el->removeAttribute($name);
                continue;
            }

            $val = $el->getAttribute($name);

            if ($lower === 'href') {
                if (! self::isSafeUrl($val, allowDataImage: false)) {
                    $el->removeAttribute($name);
                }
                continue;
            }

            if ($lower === 'src') {
                if (! self::isSafeUrl($val, allowDataImage: true)) {
                    $el->removeAttribute($name);
                }
                continue;
            }

            if ($lower === 'style') {
                $cleanStyle = self::sanitizeStyle($val);
                if ($cleanStyle === '') {
                    $el->removeAttribute($name);
                } else {
                    $el->setAttribute('style', $cleanStyle);
                }
                continue;
            }

            if ($lower === 'target' && ! in_array($val, ['_blank', '_self'], true)) {
                $el->removeAttribute($name);
            }
        }

        if ($tag === 'a' && $el->getAttribute('target') === '_blank') {
            $el->setAttribute('rel', 'noopener noreferrer');
        }
    }

    private static function isSafeUrl(string $url, bool $allowDataImage): bool
    {
        $trimmed = trim($url);
        if ($trimmed === '') {
            return false;
        }

        $compact = preg_replace('/[\x00-\x20]+/', '', strtolower($trimmed)) ?? '';
        if (str_starts_with($compact, '#') || (str_starts_with($compact, '/') && ! str_starts_with($compact, '//'))) {
            return true;
        }

        if ($allowDataImage && preg_match('/^data:image\/(png|jpeg|jpg|webp|gif|avif);base64,/i', $compact)) {
            return true;
        }

        $scheme = parse_url($trimmed, PHP_URL_SCHEME);

        return in_array(strtolower((string) $scheme), ['http', 'https', 'mailto', 'tel'], true);
    }

    private static function sanitizeStyle(string $rawStyle): string
    {
        $safe = [];
        foreach (explode(';', $rawStyle) as $declaration) {
            if (! str_contains($declaration, ':')) {
                continue;
            }
            [$prop, $val] = array_map('trim', explode(':', $declaration, 2));
            $prop = strtolower($prop);
            if (! in_array($prop, self::ALLOWED_STYLE_PROPS, true) || $val === '') {
                continue;
            }
            $lowerVal = strtolower($val);
            if (
                str_contains($lowerVal, 'expression')
                || str_contains($lowerVal, 'javascript')
                || str_contains($lowerVal, 'vbscript')
                || str_contains($lowerVal, 'url(')
                || str_contains($lowerVal, '@import')
            ) {
                continue;
            }
            $safe[] = "{$prop}: {$val}";
        }

        return implode('; ', $safe);
    }
}
