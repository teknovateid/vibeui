<?php

declare(strict_types=1);

use App\Support\ReactDocs\DemoSourceExtractor;
use App\Support\ReactDocs\FoundationsDocs;
use App\Support\ReactDocsRegistry;

/**
 * Recursively collects demo slugs from a React docs spec or foundation payload.
 *
 * @param  array<mixed>  $node
 * @param  list<string>  $slugs
 */
function collectReactDemoSlugs(array $node, array &$slugs): void
{
    foreach ($node as $key => $value) {
        if ($key === 'demo' && is_string($value) && $value !== '') {
            $slugs[] = $value;
        } elseif (is_array($value)) {
            collectReactDemoSlugs($value, $slugs);
        }
    }
}

test('every registered react docs demo extracts clean standalone tsx matching live jsx tags', function () {
    $slugs = [];

    foreach (ReactDocsRegistry::allComponents() as $spec) {
        collectReactDemoSlugs($spec, $slugs);
    }

    foreach (array_unique(array_values(FoundationsDocs::ROUTE_TO_KEY)) as $foundationKey) {
        collectReactDemoSlugs(FoundationsDocs::build($foundationKey), $slugs);
    }

    $slugs = array_values(array_unique($slugs));
    expect($slugs)->not->toBeEmpty();

    $failures = [];

    foreach ($slugs as $slug) {
        $code = DemoSourceExtractor::forDemo($slug);
        if ($code === null || trim($code) === '') {
            $failures[] = "{$slug}: extracted code is empty";

            continue;
        }

        if (preg_match('/from\s+[\'"]\.\.?\//', $code)) {
            $failures[] = "{$slug}: contains relative import";
        }

        if (preg_match('/>\s*\.\.\.\s*</', $code)) {
            $failures[] = "{$slug}: contains placeholder ellipsis >...</";
        }

        $meta = DemoSourceExtractor::inspect($slug);
        $rawBody = $meta['rawBody'] ?? '';
        // Only inspect actual JSX opening tags (preceded by whitespace, (, {, [, :, ?, =, or newline)
        preg_match_all('/(?:^|[\s({[:?=>,])<([A-Z][A-Za-z0-9_]*)\b/m', $rawBody, $matches);
        $rawTags = array_unique($matches[1]);

        foreach ($rawTags as $tag) {
            if (! preg_match('/<' . preg_quote($tag, '/') . '\b/', $code)) {
                $failures[] = "{$slug}: missing <{$tag}> from extracted code";
            }
        }
    }

    expect($failures)->toBe([], implode("\n", $failures));
});

test('react compound components use canonical subcomponents in usage and hero preview', function () {
    $sheet = ReactDocsRegistry::component('sheet');
    $sheetHero = DemoSourceExtractor::forDemo((string) ($sheet['heroPreview']['demo'] ?? '')) ?? '';
    $sheetUsage = (string) ($sheet['usage']['code'] ?? '');
    foreach (['SheetHeader', 'SheetContent', 'SheetFooter'] as $part) {
        expect($sheetUsage)->toContain($part);
        expect($sheetHero)->toContain($part);
    }

    $modal = ReactDocsRegistry::component('modal');
    $modalHero = DemoSourceExtractor::forDemo((string) ($modal['heroPreview']['demo'] ?? '')) ?? '';
    $modalUsage = (string) ($modal['usage']['code'] ?? '');
    foreach (['ModalHeader', 'ModalContent', 'ModalFooter'] as $part) {
        expect($modalUsage)->toContain($part);
        expect($modalHero)->toContain($part);
    }

    $card = ReactDocsRegistry::component('card');
    $cardHero = DemoSourceExtractor::forDemo((string) ($card['heroPreview']['demo'] ?? '')) ?? '';
    $cardUsage = (string) ($card['usage']['code'] ?? '');
    foreach (['CardHeader', 'CardContent'] as $part) {
        expect($cardUsage)->toContain($part);
        expect($cardHero)->toContain($part);
    }
    expect($cardHero)->toContain('CardFooter');

    $header = ReactDocsRegistry::component('header');
    $headerHero = DemoSourceExtractor::forDemo((string) ($header['heroPreview']['demo'] ?? '')) ?? '';
    $headerUsage = (string) ($header['usage']['code'] ?? '');
    expect($headerUsage)->toContain('HeaderHeading');
    expect($headerHero)->toContain('HeaderHeading');
});

test('all blade docs previews have zero ellipsis placeholders and exact vibe tag parity', function () {
    $docsBase = resource_path('views/docs');
    $livewireBase = resource_path('views/livewire');

    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($docsBase));
    $files = [];
    foreach ($iterator as $file) {
        if (! $file->isFile()) {
            continue;
        }
        $path = $file->getPathname();
        if (! str_ends_with($path, '.blade.php') || str_contains($path, DIRECTORY_SEPARATOR . 'react' . DIRECTORY_SEPARATOR)) {
            continue;
        }
        $files[] = $path;
    }
    sort($files);

    $totalPreviews = 0;
    $failures = [];

    foreach ($files as $path) {
        $content = file_get_contents($path);
        if ($content === false) {
            continue;
        }
        $rel = substr($path, strlen($docsBase) + 1);
        $offset = 0;
        $idx = 0;

        while (preg_match('/<vibe:preview\b([^>]*)>/s', $content, $m, PREG_OFFSET_CAPTURE, $offset)) {
            $start = $m[0][1];
            $tagEnd = $start + strlen($m[0][0]);
            if (str_ends_with(rtrim($m[1][0]), '/')) {
                $offset = $tagEnd;

                continue;
            }

            $depth = 1;
            $pos = $tagEnd;
            while ($depth > 0 && preg_match('/<(\/?)vibe:preview\b([^>]*)>/s', $content, $nm, PREG_OFFSET_CAPTURE, $pos)) {
                $pos = $nm[0][1] + strlen($nm[0][0]);
                if ($nm[1][0] === '/') {
                    $depth--;
                } elseif (! str_ends_with(rtrim($nm[2][0]), '/')) {
                    $depth++;
                }
            }

            $block = substr($content, $tagEnd, $pos - $tagEnd - strlen('</vibe:preview>'));
            $offset = $pos;

            if (! str_contains($block, '<vibe:preview.code')) {
                continue;
            }

            $idx++;
            $totalPreviews++;

            if (! preg_match('/<vibe:preview\.code\b[^>]*>(.*?)<\/vibe:preview\.code>/s', $block, $cm)) {
                continue;
            }

            $codeRaw = $cm[1];
            $live = str_replace($cm[0], '', $block);
            $liveClean = preg_replace('/\{\{--.*?--\}\}/s', '', $live) ?? $live;
            $liveClean = preg_replace('/<!--.*?-->/s', '', $liveClean) ?? $liveClean;

            if (preg_match_all('/<livewire:([a-z0-9._-]+)/i', $liveClean, $lwm)) {
                foreach (array_unique($lwm[1]) as $lwName) {
                    $lwPath = $livewireBase . DIRECTORY_SEPARATOR . str_replace('.', DIRECTORY_SEPARATOR, $lwName) . '.blade.php';
                    if (is_file($lwPath)) {
                        $lwContent = file_get_contents($lwPath) ?: '';
                        $lwContent = preg_replace('/\{\{--.*?--\}\}/s', '', $lwContent) ?? $lwContent;
                        $lwContent = preg_replace('/<!--.*?-->/s', '', $lwContent) ?? $lwContent;
                        $liveClean .= "\n" . $lwContent;
                    }
                }
            }

            $line = substr_count(substr($content, 0, $start), "\n") + 1;

            if (preg_match('/>\s*\.\.\.\s*</', $codeRaw) || preg_match('/<!--\s*\.\.\.\s*-->/', $codeRaw) || preg_match('/\{\{--\s*\.\.\.\s*--\}\}/', $codeRaw)) {
                $failures[] = "{$rel}:{$line} (#{$idx}): contains placeholder ellipsis";
            }

            preg_match_all('/<\\\\?vibe:([a-z0-9._-]+)/i', $codeRaw, $ct);
            preg_match_all('/<vibe:([a-z0-9._-]+)/i', $liveClean, $lt);
            $codeTags = array_values(array_unique(array_filter($ct[1], static fn (string $t): bool => ! str_starts_with($t, 'preview'))));
            $liveTags = array_values(array_unique(array_filter($lt[1], static fn (string $t): bool => ! str_starts_with($t, 'preview'))));
            sort($codeTags);
            sort($liveTags);

            $missingInCode = array_values(array_diff($liveTags, $codeTags));
            $extraInCode = array_values(array_diff($codeTags, $liveTags));

            if ($missingInCode !== [] || $extraInCode !== []) {
                $failures[] = sprintf(
                    '%s:%d (#%d): missing=[%s] extra=[%s]',
                    $rel,
                    $line,
                    $idx,
                    implode(',', $missingInCode),
                    implode(',', $extraInCode)
                );
            }
        }
    }

    expect($totalPreviews)->toBeGreaterThan(400);
    expect($failures)->toBe([], implode("\n", $failures));
});
