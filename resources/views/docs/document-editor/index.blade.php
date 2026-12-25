<x-docs.ui.page
    :title="__('docs/document-editor.title')"
    :description="__('docs/document-editor.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/document-editor.title'), 'url' => route('docs.document-editor.index')],
    ]"
    currentRoute="docs.document-editor.index"
>
    <x-docs.ui.hero
        :badge="__('docs/document-editor.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:document-editor"
        :group="__('docs/document-editor.group')"
        :title="__('docs/document-editor.title')"
        :description="__('docs/document-editor.description')"
        currentRoute="docs.document-editor.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/document-editor.hero_preview.title')" minHeight="520px" class="w-full">
        <vibe:preview.code>
<\vibe:document-editor
    id="docs-nda-editor"
    name="document_html"
    filename="non-disclosure-agreement"
    pageFormat="A4"
    headerLeft="{{ __('docs/document-editor.hero_preview.header_left') }}"
    headerRight="{{ __('docs/document-editor.hero_preview.header_right') }}"
    footerLeft="{{ __('docs/document-editor.hero_preview.footer_left') }}"
    footerCenter="{{ __('docs/document-editor.hero_preview.footer_center') }}"
    footerRight="{{ __('docs/document-editor.hero_preview.footer_right') }}"
    uploadUrl="@{{ route('docs.document-editor.upload') }}"
>
    <h1>NON-DISCLOSURE AGREEMENT</h1>
    <p>This Non-Disclosure Agreement (<strong>"Agreement"</strong>) is entered into by and between <strong>[Disclosing Party]</strong> and <strong>[Receiving Party]</strong>.</p>
</\vibe:document-editor>
        </vibe:preview.code>

        <div class="w-full">
            <vibe:document-editor
                id="docs-nda-editor"
                name="document_html"
                filename="non-disclosure-agreement"
                pageFormat="A4"
                height="680px"
                :headerLeft="__('docs/document-editor.hero_preview.header_left')"
                :headerRight="__('docs/document-editor.hero_preview.header_right')"
                :footerLeft="__('docs/document-editor.hero_preview.footer_left')"
                :footerCenter="__('docs/document-editor.hero_preview.footer_center')"
                :footerRight="__('docs/document-editor.hero_preview.footer_right')"
                :uploadUrl="route('docs.document-editor.upload')"
            >
                <blockquote>
                    <p>Edit and export Word-style documents directly inside Laravel using TipTap v3. Import a <code>.docx</code> file, insert images via URL or upload, customize page margins, headers &amp; footers, toggle split preview, or export back to DOCX &amp; PDF.</p>
                </blockquote>
                <h1>NON-DISCLOSURE AGREEMENT</h1>
                <p>This Non-Disclosure Agreement (<strong>"Agreement"</strong>) is entered into as of <strong>[Effective Date]</strong> by and between <strong>[Disclosing Party Name]</strong>, organized under the laws of <strong>[Jurisdiction]</strong>, and <strong>[Receiving Party Name]</strong>.</p>
                <p>This handling matrix summarizes representative Confidential Information categories and the protections required by this Agreement:</p>
                <table>
                    <tr>
                        <th>Information category</th>
                        <th>Examples covered by Section 2</th>
                        <th>Required handling</th>
                    </tr>
                    <tr>
                        <td>Technical and product</td>
                        <td>Product designs, inventions, technical data, software, and algorithms</td>
                        <td>Limit access to Representatives who need the Information for the Purpose.</td>
                    </tr>
                    <tr>
                        <td>Commercial and financial</td>
                        <td>Financial information, pricing, business methods, and strategic plans</td>
                        <td>Use solely for the Purpose and do not disclose without prior written consent.</td>
                    </tr>
                    <tr>
                        <td>Customer and market</td>
                        <td>Customer lists, marketing materials, and third-party confidential information</td>
                        <td>Apply commercially reasonable care and honor third-party restrictions.</td>
                    </tr>
                </table>
            </vibe:document-editor>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/document-editor.installation.title')"
        :description="__('docs/document-editor.installation.desc')"
        divider
    >
        <div class="space-y-5">
            <vibe:highlight
                language="bash"
                :title="__('docs/document-editor.installation.cli_title')"
                code="php artisan vibe:component document-editor"
            />
            <vibe:highlight
                language="bash"
                :title="__('docs/document-editor.installation.npm_title')"
                code="npm install @tiptap/core @tiptap/pm @tiptap/starter-kit @tiptap/extension-highlight @tiptap/extension-image @tiptap/extension-placeholder @tiptap/extension-table @tiptap/extension-task-item @tiptap/extension-task-list @tiptap/extension-text-align @tiptap/extension-text-style mammoth docx"
            />
        </div>
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/document-editor.usage.title')"
        :description="__('docs/document-editor.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/document-editor.usage.blade_title')">
<\vibe:document-editor name="content" filename="project-brief" pageFormat="A4">
    <h1>Project Brief</h1>
    <p>Start outlining goals, timeline, and deliverables here.</p>
</\vibe:document-editor>
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- Page Setup, Margins & Headers/Footers --}}
    <x-docs.ui.section
        id="page-setup"
        :title="__('docs/document-editor.page_setup.title')"
        :description="__('docs/document-editor.page_setup.desc')"
        divider
    >
        <vibe:preview :title="__('docs/document-editor.page_setup.blade_title')" minHeight="420px" class="w-full">
            <vibe:preview.code>
<\vibe:document-editor
    name="report_html"
    filename="quarterly-report-q4"
    pageFormat="Letter"
    orientation="landscape"
    :margins="['top' => 1.5, 'right' => 2.0, 'bottom' => 1.5, 'left' => 2.0]"
    headerLeft="{{ __('docs/document-editor.page_setup.header_left') }}"
    headerRight="{{ __('docs/document-editor.page_setup.header_right') }}"
    footerLeft="{{ __('docs/document-editor.page_setup.footer_left') }}"
    footerCenter="{{ __('docs/document-editor.page_setup.footer_center') }}"
    footerRight="{{ __('docs/document-editor.page_setup.footer_right') }}"
/>
            </vibe:preview.code>

            <div class="w-full">
                <vibe:document-editor
                    id="docs-page-setup-editor"
                    name="report_html"
                    filename="quarterly-report-q4"
                    pageFormat="Letter"
                    orientation="landscape"
                    height="460px"
                    :margins="['top' => 1.5, 'right' => 2.0, 'bottom' => 1.5, 'left' => 2.0]"
                    :headerLeft="__('docs/document-editor.page_setup.header_left')"
                    :headerRight="__('docs/document-editor.page_setup.header_right')"
                    :footerLeft="__('docs/document-editor.page_setup.footer_left')"
                    :footerCenter="__('docs/document-editor.page_setup.footer_center')"
                    :footerRight="__('docs/document-editor.page_setup.footer_right')"
                >
                    <h2>{{ __('docs/document-editor.page_setup.header_left') }} — {{ __('docs/document-editor.page_setup.header_right') }}</h2>
                    <p>Configured with <strong>Letter</strong> paper, <strong>landscape</strong> orientation, and custom centimeter margins.</p>
                </vibe:document-editor>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Inline Image Upload & Modes --}}
    <x-docs.ui.section
        id="image-upload"
        :title="__('docs/document-editor.image_upload.title')"
        :description="__('docs/document-editor.image_upload.desc')"
        divider
    >
        <div class="space-y-5">
            <vibe:preview :title="__('docs/document-editor.image_upload.preview_title')" minHeight="400px" class="w-full">
                <vibe:preview.code>
<\vibe:document-editor
    name="document_html"
    :uploadUrl="route('documents.upload-image')"
    imageMode="both"
    :maxImageSize="5"
    uploadField="image"
/>
                </vibe:preview.code>

                <div class="w-full">
                    <vibe:document-editor
                        id="docs-upload-editor"
                        name="upload_demo_html"
                        filename="image-demo"
                        height="420px"
                        :uploadUrl="route('docs.document-editor.upload')"
                        imageMode="both"
                        :maxImageSize="5"
                        uploadField="image"
                    >
                        <h2>Image Upload Demo</h2>
                        <p>Click the image icon in the toolbar to insert an external URL or upload a local image file.</p>
                    </vibe:document-editor>
                </div>
            </vibe:preview>

            <div class="space-y-2">
                <p class="text-sm text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/document-editor.image_upload.upload_only_caption')) !!}</p>
                <vibe:highlight language="blade" :title="__('docs/document-editor.image_upload.upload_only_title')">
<\vibe:document-editor
    name="document_html"
    :uploadUrl="route('documents.upload-image')"
    imageMode="upload"
    :maxImageSize="3"
    uploadField="file"
/>
                </vibe:highlight>
            </div>

            <div class="space-y-2">
                <p class="text-sm text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/document-editor.image_upload.url_only_caption')) !!}</p>
                <vibe:highlight language="blade" :title="__('docs/document-editor.image_upload.url_only_title')">
<\vibe:document-editor
    name="document_html"
    imageMode="url"
/>
                </vibe:highlight>
            </div>
        </div>
    </x-docs.ui.section>

    {{-- Backend Integration (Laravel) --}}
    <x-docs.ui.section
        id="backend-integration"
        :title="__('docs/document-editor.backend.title')"
        :description="__('docs/document-editor.backend.desc')"
        divider
    >
        <div class="space-y-5">
            <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/document-editor.backend.modes_title') }}</h3>

            <div class="space-y-2">
                <p class="text-sm text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/document-editor.backend.route_caption')) !!}</p>
                <vibe:highlight language="php" :title="__('docs/document-editor.backend.route_title')">
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DocumentUploadController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::post('/documents/upload-image', DocumentUploadController::class)
        ->name('documents.upload-image');

    Route::post('/documents', [DocumentController::class, 'store'])
        ->name('documents.store');

    Route::put('/documents/{document}', [DocumentController::class, 'update'])
        ->name('documents.update');
});
                </vibe:highlight>
            </div>

            <div class="space-y-2">
                <p class="text-sm text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/document-editor.backend.upload_caption')) !!}</p>
                <vibe:highlight language="php" :title="__('docs/document-editor.backend.upload_title')">
&lt;?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentUploadController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
        ]);

        $path = $request->file('image')->store('documents', 'public');

        return response()->json([
            'url' => Storage::disk('public')->url($path),
        ]);
    }
}
                </vibe:highlight>
                <vibe:card.alert variant="info">
                    {!! \App\Support\DocsText::inline(__('docs/document-editor.backend.storage_note')) !!}
                </vibe:card.alert>
            </div>

            <div class="space-y-2">
                <p class="text-sm text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/document-editor.backend.response_caption')) !!}</p>
                <vibe:highlight language="json" :title="__('docs/document-editor.backend.response_title')">
// Success (200 OK)
{
    "url": "https://your-app.test/storage/documents/a1b2c3d4.png"
}

// Validation Error (422 Unprocessable Entity)
{
    "message": "The image field must not be greater than 5120 kilobytes."
}
                </vibe:highlight>
            </div>

            <div class="space-y-2">
                <p class="text-sm text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/document-editor.backend.store_caption')) !!}</p>
                <vibe:highlight language="php" :title="__('docs/document-editor.backend.store_title')">
&lt;?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Teknovate\VibeUi\Support\DocumentEditor;

class DocumentController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'document_html' => ['nullable', 'string'],
        ]);

        $document = Document::create([
            'title' => $validated['title'],
            'body_html' => DocumentEditor::sanitize($validated['document_html'] ?? ''),
        ]);

        return redirect()->route('documents.show', $document);
    }
}
                </vibe:highlight>
            </div>

            <div class="space-y-2">
                <p class="text-sm text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/document-editor.backend.readonly_caption')) !!}</p>
                <vibe:preview :title="__('docs/document-editor.backend.readonly_title')" minHeight="280px" class="w-full">
                    <vibe:preview.code>
<\vibe:document-editor
    readonly
    :value="$document->body_html"
    :filename="$document->slug"
    pageFormat="A4"
/>
                    </vibe:preview.code>

                    <div class="w-full">
                        <vibe:document-editor
                            id="docs-readonly-editor"
                            readonly
                            filename="approved-proposal"
                            pageFormat="A4"
                            height="320px"
                            :headerLeft="__('docs/document-editor.hero_preview.header_left')"
                            :headerRight="__('docs/document-editor.hero_preview.header_right')"
                        >
                            <h2>Approved Proposal</h2>
                            <p>Rendered in <strong>readonly</strong> mode without the formatting toolbar or Document Settings drawer.</p>
                        </vibe:document-editor>
                    </div>
                </vibe:preview>
            </div>
        </div>
    </x-docs.ui.section>

    {{-- Livewire Integration --}}
    <x-docs.ui.section
        id="livewire"
        :title="__('docs/document-editor.livewire.title')"
        :description="__('docs/document-editor.livewire.desc')"
        divider
    >
        <div class="space-y-5">
            <vibe:highlight language="php" :title="__('docs/document-editor.livewire.php_title')">
&lt;?php

namespace App\Livewire;

use App\Models\Document;
use Livewire\Component;
use Teknovate\VibeUi\Support\DocumentEditor;

class EditDocument extends Component
{
    public Document $document;
    public string $bodyHtml = '';

    public function mount(Document $document): void
    {
        $this->document = $document;
        $this->bodyHtml = $document->body_html;
    }

    public function save(): void
    {
        $this->document->update([
            'body_html' => DocumentEditor::sanitize($this->bodyHtml),
        ]);
    }
}
            </vibe:highlight>

            <vibe:highlight language="blade" :title="__('docs/document-editor.livewire.blade_title')">
<form wire:submit="save" class="space-y-4">
    <\vibe:document-editor
        id="lw-doc-editor"
        wire:model="bodyHtml"
        :uploadUrl="route('documents.upload-image')"
    />

    <div class="flex justify-end">
        <\vibe:button type="submit">Save Document</\vibe:button>
    </div>
</form>
            </vibe:highlight>
        </div>
    </x-docs.ui.section>

    {{-- DOCX Import/Export & PDF Print --}}
    <x-docs.ui.section
        id="docx-pdf"
        :title="__('docs/document-editor.docx_pdf.title')"
        :description="__('docs/document-editor.docx_pdf.desc')"
        divider
    >
        <vibe:preview :title="__('docs/document-editor.docx_pdf.blade_title')" minHeight="380px" class="w-full">
            <vibe:preview.code>
<\vibe:document-editor
    name="document_html"
    filename="proposal"
    :allowImportDocx="false"
    :allowExportDocx="true"
    :allowExportPdf="true"
/>
            </vibe:preview.code>

            <div class="w-full">
                <vibe:document-editor
                    id="docs-export-only-editor"
                    name="export_demo_html"
                    filename="proposal"
                    height="380px"
                    :allowImportDocx="false"
                    :allowExportDocx="true"
                    :allowExportPdf="true"
                >
                    <h2>Export-Only Workspace</h2>
                    <p>Notice the <strong>Import</strong> button is hidden while <strong>DOCX</strong> and <strong>PDF</strong> exports remain active.</p>
                </vibe:document-editor>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- JS API --}}
    <x-docs.ui.section
        id="js-api"
        :title="__('docs/document-editor.js_api.title')"
        :description="__('docs/document-editor.js_api.desc')"
        divider
    >
        <vibe:highlight language="js" :title="__('docs/document-editor.js_api.code_title')">
const doc = window.VibeDocumentEditor.get('docs-nda-editor');

if (doc) {
    doc.on('change', ({ html }) => console.log('Document changed:', html.length));

    console.log(doc.getHTML());
    doc.setContent('<h1>Updated Agreement</h1><p>Draft v2</p>');

    doc.exportDocx('nda-2026');
    doc.printPdf();
    doc.setZoom(90);

    doc.editor?.commands.focus('end');
}
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- Sanitization --}}
    <x-docs.ui.section
        id="sanitization"
        :title="__('docs/document-editor.sanitization.title')"
        :description="__('docs/document-editor.sanitization.desc')"
        divider
    >
        <vibe:highlight language="php" :title="__('docs/document-editor.sanitization.code_title')">
use Teknovate\VibeUi\Support\DocumentEditor;

$cleanHtml = DocumentEditor::sanitize($request->input('document_html'));
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/document-editor.api.title')"
        :description="__('docs/document-editor.api.desc')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="api-props" class="text-base font-semibold text-foreground">{{ __('docs/document-editor.api.main_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/document-editor.api.main_props')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-slots" class="text-base font-semibold text-foreground">{{ __('docs/document-editor.api.slots_title') }}</h3>
                <x-docs.ui.props-table mode="slots" :items="__('docs/document-editor.api.slots')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-events" class="text-base font-semibold text-foreground">{{ __('docs/document-editor.api.events_title') }}</h3>
                <x-docs.ui.props-table mode="events" :items="__('docs/document-editor.api.events')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-js" class="text-base font-semibold text-foreground">{{ __('docs/document-editor.api.js_title') }}</h3>
                <x-docs.ui.props-table :headers="__('docs/document-editor.api.js_headers')" :items="__('docs/document-editor.api.js_methods')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
