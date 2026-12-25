<?php

declare(strict_types=1);

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Blade;
use Teknovate\VibeUi\Support\AssetPublisher;
use Teknovate\VibeUi\Support\DocumentEditor;

test('document editor sanitizer preserves safe rich formatting and strips XSS vectors', function () {
    $dirty = <<<'HTML'
        <h1>Agreement</h1>
        <p style="font-family: Georgia; font-size: 14pt; color: #111827; background-image: url(evil); text-align: center;">Hello <strong>world</strong></p>
        <script>alert("xss")</script>
        <iframe src="https://evil.test"></iframe>
        <a href="javascript:alert(1)" onclick="bad()">Bad link</a>
        <a href="https://example.com" target="_blank">Safe link</a>
        <img src="https://example.com/logo.png" onerror="alert(1)" alt="Logo" />
        <hr data-page-break="true" />
        <table><tr><th colspan="2">Category</th></tr><tr><td>A</td><td>B</td></tr></table>
    HTML;

    $clean = DocumentEditor::sanitize($dirty);

    expect($clean)
        ->toContain('<h1>Agreement</h1>')
        ->toContain('font-family: Georgia')
        ->toContain('font-size: 14pt')
        ->toContain('text-align: center')
        ->toContain('<strong>world</strong>')
        ->toContain('href="https://example.com"')
        ->toContain('rel="noopener noreferrer"')
        ->toContain('src="https://example.com/logo.png"')
        ->toContain('data-page-break="true"')
        ->toContain('colspan="2"')
        ->not->toContain('<script')
        ->not->toContain('<iframe')
        ->not->toContain('javascript:')
        ->not->toContain('onclick')
        ->not->toContain('onerror')
        ->not->toContain('background-image')
        ->not->toContain('url(evil)');
});

test('docs document editor page renders cleanly with full en/id parity and canonical section order', function () {
    $enLang = require lang_path('en/docs/document-editor.php');
    $idLang = require lang_path('id/docs/document-editor.php');

    expect(array_keys(Arr::dot($enLang)))
        ->toBe(array_keys(Arr::dot($idLang)));

    foreach (['en', 'id'] as $locale) {
        $response = $this->withSession(['locale' => $locale])->get('/docs/blade/document-editor');
        $html = $response->assertStatus(200)->getContent();

        $response->assertSee('php artisan vibe:component document-editor', false);
        $response->assertDontSee('php artisan vibe:install', false);
        $response->assertDontSee('docs/document-editor.', false);
        $response->assertSee('window.VibeDocumentEditor', false);
        $response->assertSee('vibe-doc-editor', false);

        $installPos = strpos($html, 'id="installation"');
        $usagePos = strpos($html, 'id="usage"');
        $pageSetupPos = strpos($html, 'id="page-setup"');
        $imageUploadPos = strpos($html, 'id="image-upload"');
        $backendPos = strpos($html, 'id="backend-integration"');
        $livewirePos = strpos($html, 'id="livewire"');
        $docxPdfPos = strpos($html, 'id="docx-pdf"');
        $jsApiPos = strpos($html, 'id="js-api"');
        $sanitizePos = strpos($html, 'id="sanitization"');
        $apiPos = strpos($html, 'id="api-reference"');

        expect($installPos)->not->toBeFalse()
            ->and($usagePos)->toBeGreaterThan($installPos)
            ->and($pageSetupPos)->toBeGreaterThan($usagePos)
            ->and($imageUploadPos)->toBeGreaterThan($pageSetupPos)
            ->and($backendPos)->toBeGreaterThan($imageUploadPos)
            ->and($livewirePos)->toBeGreaterThan($backendPos)
            ->and($docxPdfPos)->toBeGreaterThan($livewirePos)
            ->and($jsApiPos)->toBeGreaterThan($docxPdfPos)
            ->and($sanitizePos)->toBeGreaterThan($jsApiPos)
            ->and($apiPos)->toBeGreaterThan($sanitizePos);
    }
});

test('vibe document editor renders synced textarea, readonly mode, and maps assets', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:document-editor id="contract-doc" name="body_html" pageFormat="Letter" orientation="landscape" headerLeft="Draft">
            <p>Initial draft</p>
        </vibe:document-editor>
    BLADE);

    expect($html)
        ->toContain('id="contract-doc"')
        ->toContain('id="contract-doc-input"')
        ->toContain('name="body_html"')
        ->toContain('Initial draft')
        ->toContain('vibe-doc-toolbar')
        ->toContain('vibe-doc-drawer');

    $readonly = Blade::render('<vibe:document-editor id="ro-doc" readonly><p>Read only</p></vibe:document-editor>');
    expect($readonly)
        ->toContain('Read only')
        ->not->toContain('vibe-doc-toolbar')
        ->not->toContain('vibe-doc-drawer');

    expect(AssetPublisher::COMPONENT_ASSET_MAP['document-editor'] ?? null)
        ->toBe(['css' => ['document-editor.css'], 'js' => ['document-editor.js']]);
});
