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
                    <p>Edit and export Word-style documents directly inside Laravel using TipTap v3. Import a <code>.docx</code> file, customize page margins, headers &amp; footers, toggle split preview, or export back to DOCX &amp; PDF.</p>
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
