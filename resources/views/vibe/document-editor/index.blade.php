@blaze

@props([
    'id' => null,
    'name' => null,
    'value' => null,
    'filename' => 'document',
    'placeholder' => 'Start writing your document...',
    'pageFormat' => 'A4',
    'orientation' => 'portrait',
    'margins' => ['top' => 2.54, 'right' => 2.54, 'bottom' => 2.54, 'left' => 2.54],
    'headerLeft' => '',
    'headerRight' => '',
    'footerLeft' => '',
    'footerCenter' => '',
    'footerRight' => '',
    'uploadUrl' => null,
    'imageMode' => null,
    'maxImageSize' => 5,
    'uploadField' => 'image',
    'height' => '760px',
    'allowImportDocx' => true,
    'allowExportDocx' => true,
    'allowExportPdf' => true,
    'disabled' => false,
    'readonly' => false,
])

@php
    use Teknovate\VibeUi\Support\DocumentEditor;

    $editorId = $id ?? uniqid('doc-editor-');
    $wireModel = $attributes->whereStartsWith('wire:model')->first();
    $inputName = $name ?? $wireModel;
    $resolvedFormat = array_key_exists($pageFormat, DocumentEditor::PAGE_FORMATS) ? $pageFormat : 'A4';
    $resolvedOrientation = $orientation === 'landscape' ? 'landscape' : 'portrait';
    $resolvedImageMode = $imageMode ?? (filled($uploadUrl) ? 'both' : 'url');
    $initialHtml = trim((string) $slot) !== '' ? (string) $slot : (string) ($value ?? '');
    $resolvedMargins = [
        'top' => (float) ($margins['top'] ?? 2.54),
        'right' => (float) ($margins['right'] ?? 2.54),
        'bottom' => (float) ($margins['bottom'] ?? 2.54),
        'left' => (float) ($margins['left'] ?? 2.54),
    ];

    $config = [
        'id' => $editorId,
        'name' => $inputName,
        'filename' => (string) $filename,
        'placeholder' => (string) $placeholder,
        'pageFormat' => $resolvedFormat,
        'orientation' => $resolvedOrientation,
        'margins' => $resolvedMargins,
        'headerLeft' => (string) $headerLeft,
        'headerRight' => (string) $headerRight,
        'footerLeft' => (string) $footerLeft,
        'footerCenter' => (string) $footerCenter,
        'footerRight' => (string) $footerRight,
        'uploadUrl' => $uploadUrl,
        'imageMode' => $resolvedImageMode,
        'maxImageSize' => (int) $maxImageSize,
        'uploadField' => (string) $uploadField,
        'allowImportDocx' => (bool) $allowImportDocx,
        'allowExportDocx' => (bool) $allowExportDocx,
        'allowExportPdf' => (bool) $allowExportPdf,
        'disabled' => (bool) $disabled,
        'readonly' => (bool) $readonly,
    ];
@endphp

@pushOnce('head', 'vibe-document-editor-assets')
    @vite(['resources/css/vibe/document-editor.css', 'resources/js/vibe/document-editor.js'])
@endPushOnce

<div
    id="{{ $editorId }}"
    x-data="vibeDocumentEditor(@js($config))"
    :class="{ 'is-fullscreen': fullscreen }"
    style="height: {{ $height }};"
    class="vibe-doc-editor"
    vibe:document-editor
>
    {{-- Hidden synced textarea for form submission and Livewire wire:model --}}
    <textarea
        id="{{ $editorId }}-input"
        x-ref="hiddenInput"
        class="sr-only"
        tabindex="-1"
        aria-hidden="true"
        @if ($inputName) name="{{ $inputName }}" @endif
        @if ($disabled) disabled @endif
        {{ $attributes->whereStartsWith('wire:') }}
    >{{ $initialHtml }}</textarea>

    @if (! $readonly)
        <div class="vibe-doc-toolbar" role="toolbar" aria-label="Document formatting toolbar">
            {{-- History --}}
            <div class="vibe-doc-toolbar-group">
                <button type="button" class="vibe-doc-tool-btn" :disabled="disabled" @click="editor?.chain().focus().undo().run()" vibe:tooltip="Undo" aria-label="Undo">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 14 4 9l5-5"/><path d="M4 9h10.5a5.5 5.5 0 0 1 0 11H11"/></svg>
                </button>
                <button type="button" class="vibe-doc-tool-btn" :disabled="disabled" @click="editor?.chain().focus().redo().run()" vibe:tooltip="Redo" aria-label="Redo">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 14 5-5-5-5"/><path d="M20 9H9.5a5.5 5.5 0 0 0 0 11H13"/></svg>
                </button>
            </div>

            {{-- Typography --}}
            <div class="vibe-doc-toolbar-group">
                <select class="vibe-doc-tool-select" aria-label="Text style" :value="activeHeading" :disabled="disabled" @change="setHeading($event.target.value)">
                    <option value="p">Normal</option>
                    <option value="1">Heading 1</option>
                    <option value="2">Heading 2</option>
                    <option value="3">Heading 3</option>
                </select>
                <select class="vibe-doc-tool-select max-w-32" aria-label="Font family" :value="activeFont" :disabled="disabled" @change="setFontFamily($event.target.value)">
                    <option value="">Font</option>
                    @foreach (DocumentEditor::FONT_GROUPS as $group => $fonts)
                        <optgroup label="{{ $group }}">
                            @foreach ($fonts as $font)
                                <option value="{{ $font }}">{{ $font }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
                <select class="vibe-doc-tool-select w-16" aria-label="Font size" :value="activeSize" :disabled="disabled" @change="setFontSize($event.target.value)">
                    <option value="">Size</option>
                    @foreach (DocumentEditor::FONT_SIZES as $sz)
                        <option value="{{ $sz }}">{{ $sz }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Inline Marks --}}
            <div class="vibe-doc-toolbar-group">
                <button type="button" class="vibe-doc-tool-btn font-bold" :disabled="disabled" :class="{ 'is-active': editor?.isActive('bold') }" @click="editor?.chain().focus().toggleBold().run()" vibe:tooltip="Bold" aria-label="Bold">B</button>
                <button type="button" class="vibe-doc-tool-btn italic" :disabled="disabled" :class="{ 'is-active': editor?.isActive('italic') }" @click="editor?.chain().focus().toggleItalic().run()" vibe:tooltip="Italic" aria-label="Italic">I</button>
                <button type="button" class="vibe-doc-tool-btn underline" :disabled="disabled" :class="{ 'is-active': editor?.isActive('underline') }" @click="editor?.chain().focus().toggleUnderline().run()" vibe:tooltip="Underline" aria-label="Underline">U</button>
                <button type="button" class="vibe-doc-tool-btn line-through" :disabled="disabled" :class="{ 'is-active': editor?.isActive('strike') }" @click="editor?.chain().focus().toggleStrike().run()" vibe:tooltip="Strikethrough" aria-label="Strikethrough">S</button>
                <button type="button" class="vibe-doc-tool-btn" :disabled="disabled" :class="{ 'is-active': editor?.isActive('highlight') }" @click="editor?.chain().focus().toggleHighlight({ color: '#fef08a' }).run()" vibe:tooltip="Highlight" aria-label="Highlight">H</button>
                <input type="color" class="size-6 rounded border border-border cursor-pointer bg-transparent p-0" :disabled="disabled" aria-label="Text color" vibe:tooltip="Text color" @input="setColor($event.target.value)" />
            </div>

            {{-- Alignment & Blocks --}}
            <div class="vibe-doc-toolbar-group">
                <button type="button" class="vibe-doc-tool-btn" :disabled="disabled" :class="{ 'is-active': editor?.isActive({ textAlign: 'left' }) }" @click="editor?.chain().focus().setTextAlign('left').run()" vibe:tooltip="Align left" aria-label="Align left">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M3 12h12M3 18h18"/></svg>
                </button>
                <button type="button" class="vibe-doc-tool-btn" :disabled="disabled" :class="{ 'is-active': editor?.isActive({ textAlign: 'center' }) }" @click="editor?.chain().focus().setTextAlign('center').run()" vibe:tooltip="Align center" aria-label="Align center">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M6 12h12M3 18h18"/></svg>
                </button>
                <button type="button" class="vibe-doc-tool-btn" :disabled="disabled" :class="{ 'is-active': editor?.isActive({ textAlign: 'right' }) }" @click="editor?.chain().focus().setTextAlign('right').run()" vibe:tooltip="Align right" aria-label="Align right">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M9 12h12M3 18h18"/></svg>
                </button>
                <button type="button" class="vibe-doc-tool-btn" :disabled="disabled" :class="{ 'is-active': editor?.isActive('bulletList') }" @click="editor?.chain().focus().toggleBulletList().run()" vibe:tooltip="Bullet list" aria-label="Bullet list">•</button>
                <button type="button" class="vibe-doc-tool-btn" :disabled="disabled" :class="{ 'is-active': editor?.isActive('orderedList') }" @click="editor?.chain().focus().toggleOrderedList().run()" vibe:tooltip="Numbered list" aria-label="Numbered list">1.</button>
                <button type="button" class="vibe-doc-tool-btn" :disabled="disabled" :class="{ 'is-active': editor?.isActive('taskList') }" @click="editor?.chain().focus().toggleTaskList().run()" vibe:tooltip="Task list" aria-label="Task list">☑</button>
                <button type="button" class="vibe-doc-tool-btn" :disabled="disabled" :class="{ 'is-active': editor?.isActive('blockquote') }" @click="editor?.chain().focus().toggleBlockquote().run()" vibe:tooltip="Blockquote" aria-label="Blockquote">“</button>
            </div>

            {{-- Insert --}}
            <div class="vibe-doc-toolbar-group">
                <button type="button" class="vibe-doc-tool-btn" :disabled="disabled" @click="promptLink()" vibe:tooltip="Insert link" aria-label="Insert link">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                </button>
                <button type="button" class="vibe-doc-tool-btn" :disabled="disabled" @click="imageModalOpen = !imageModalOpen" vibe:tooltip="Insert image" aria-label="Insert image">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                </button>
                <button type="button" class="vibe-doc-tool-btn" :disabled="disabled" @click="insertTable()" vibe:tooltip="Insert table" aria-label="Insert table">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18M3 15h18M12 3v18"/></svg>
                </button>
                <button type="button" class="vibe-doc-tool-btn" :disabled="disabled" @click="insertPageBreak()" vibe:tooltip="Page break" aria-label="Page break">PB</button>
            </div>

            {{-- View & IO --}}
            <div class="vibe-doc-toolbar-group ml-auto">
                @if ($allowImportDocx)
                    <label class="vibe-doc-tool-btn cursor-pointer" vibe:tooltip="Import DOCX">
                        <span>Import</span>
                        <input type="file" accept=".docx,application/vnd.openxmlformats-officedocument.wordprocessingml.document" class="sr-only" :disabled="disabled" @change="handleDocxImport($event)" />
                    </label>
                @endif
                @if ($allowExportDocx)
                    <button type="button" class="vibe-doc-tool-btn" @click="exportDocx()" vibe:tooltip="Export DOCX">DOCX</button>
                @endif
                @if ($allowExportPdf)
                    <button type="button" class="vibe-doc-tool-btn" @click="printPdf()" vibe:tooltip="Export PDF / Print">PDF</button>
                @endif
                <button type="button" class="vibe-doc-tool-btn" :class="{ 'is-active': splitPreview }" @click="toggleSplitPreview()" vibe:tooltip="Split preview">Split</button>
                <button type="button" class="vibe-doc-tool-btn" :class="{ 'is-active': settingsOpen }" @click="settingsOpen = !settingsOpen" vibe:tooltip="Document settings" aria-label="Document settings">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M12 2v2m0 16v2m10-10h-2M4 12H2"/></svg>
                </button>
                <button type="button" class="vibe-doc-tool-btn" :class="{ 'is-active': fullscreen }" @click="fullscreen = !fullscreen" vibe:tooltip="Fullscreen" aria-label="Toggle fullscreen">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3M3 16v3a2 2 0 0 0 2 2h3m8 0h3a2 2 0 0 0 2-2v-3"/></svg>
                </button>
            </div>
        </div>

        {{-- Inline Image Insert Panel --}}
        <div x-show="imageModalOpen" x-cloak class="flex flex-wrap items-center gap-2 px-3 py-2 border-b border-border bg-muted/30 text-xs">
            @if (in_array($resolvedImageMode, ['url', 'both'], true))
                <input type="url" x-model="imageUrlInput" placeholder="https://example.com/image.png" class="flex-1 min-w-48 h-8 rounded-md border border-border bg-background px-2.5 text-foreground" @keydown.enter.prevent="insertImageFromUrl()" />
                <button type="button" class="h-8 px-3 rounded-md bg-secondary text-secondary-foreground font-medium cursor-pointer" @click="insertImageFromUrl()">Insert URL</button>
            @endif
            @if ($uploadUrl && in_array($resolvedImageMode, ['upload', 'both'], true))
                <label class="h-8 px-3 inline-flex items-center rounded-md bg-primary text-primary-foreground font-medium cursor-pointer">
                    <span>Upload File</span>
                    <input type="file" accept="image/*" class="sr-only" @change="handleImageUpload($event)" />
                </label>
            @endif
            <button type="button" class="h-8 px-2 text-muted-foreground hover:text-foreground cursor-pointer" @click="imageModalOpen = false">Cancel</button>
        </div>
    @endif

    {{-- Workspace --}}
    <div class="vibe-doc-workspace">
        <div class="vibe-doc-canvas-scroll scrollbar">
            <div class="vibe-doc-zoom-wrap" :style="`transform: scale(${zoom / 100});`">
                <div class="vibe-doc-paper" :style="paperSizeStyle">
                    <div class="vibe-doc-header" x-show="headerLeft || headerRight">
                        <span x-text="headerLeft"></span>
                        <span x-text="headerRight"></span>
                    </div>

                    <div x-ref="editorHost" class="vibe-doc-content-host" wire:ignore></div>

                    <div class="vibe-doc-footer" x-show="footerLeft || footerCenter || footerRight">
                        <span x-text="footerLeft"></span>
                        <span x-text="footerCenter"></span>
                        <span x-text="footerRight"></span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Split Preview --}}
        <div x-show="splitPreview" x-cloak class="vibe-doc-split-pane scrollbar">
            <p class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground mb-3">Preview</p>
            <div class="bg-white text-[#111827] rounded border border-border shadow-sm p-6">
                <div x-ref="previewBody" class="vibe-doc-preview-body"></div>
            </div>
        </div>

        {{-- Document Settings Drawer --}}
        @if (! $readonly)
            <aside x-show="settingsOpen" x-cloak class="vibe-doc-drawer" aria-label="Document settings">
                <div class="flex items-center justify-between px-4 py-3 border-b border-border">
                    <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">Document Settings</h3>
                    <button type="button" class="vibe-doc-tool-btn" @click="settingsOpen = false" aria-label="Close settings">×</button>
                </div>
                <div class="flex-1 overflow-y-auto scrollbar p-4 space-y-4 text-xs">
                    <label class="block space-y-1">
                        <span class="font-medium text-foreground">Page Format</span>
                        <select x-model="pageFormat" class="vibe-doc-tool-select w-full h-9">
                            @foreach (DocumentEditor::PAGE_FORMATS as $code => $meta)
                                <option value="{{ $code }}">{{ $meta['label'] }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block space-y-1">
                        <span class="font-medium text-foreground">Orientation</span>
                        <select x-model="orientation" class="vibe-doc-tool-select w-full h-9">
                            <option value="portrait">Portrait</option>
                            <option value="landscape">Landscape</option>
                        </select>
                    </label>
                    <div class="space-y-2">
                        <span class="font-medium text-foreground block">Margins (cm)</span>
                        <div class="grid grid-cols-2 gap-2">
                            <label class="space-y-1"><span class="text-muted-foreground">Top</span><input type="number" step="0.1" min="0" x-model.number="margins.top" class="vibe-doc-tool-select w-full" /></label>
                            <label class="space-y-1"><span class="text-muted-foreground">Bottom</span><input type="number" step="0.1" min="0" x-model.number="margins.bottom" class="vibe-doc-tool-select w-full" /></label>
                            <label class="space-y-1"><span class="text-muted-foreground">Left</span><input type="number" step="0.1" min="0" x-model.number="margins.left" class="vibe-doc-tool-select w-full" /></label>
                            <label class="space-y-1"><span class="text-muted-foreground">Right</span><input type="number" step="0.1" min="0" x-model.number="margins.right" class="vibe-doc-tool-select w-full" /></label>
                        </div>
                    </div>
                    <div class="space-y-2 pt-2 border-t border-border/70">
                        <span class="font-medium text-foreground block">Header</span>
                        <input type="text" x-model="headerLeft" placeholder="Left header" class="vibe-doc-tool-select w-full h-8" />
                        <input type="text" x-model="headerRight" placeholder="Right header" class="vibe-doc-tool-select w-full h-8" />
                    </div>
                    <div class="space-y-2 pt-2 border-t border-border/70">
                        <span class="font-medium text-foreground block">Footer</span>
                        <input type="text" x-model="footerLeft" placeholder="Left footer" class="vibe-doc-tool-select w-full h-8" />
                        <input type="text" x-model="footerCenter" placeholder="Center footer" class="vibe-doc-tool-select w-full h-8" />
                        <input type="text" x-model="footerRight" placeholder="Right footer" class="vibe-doc-tool-select w-full h-8" />
                    </div>
                </div>
            </aside>
        @endif
    </div>

    {{-- Status Bar --}}
    <div class="vibe-doc-statusbar">
        <div class="flex items-center gap-3 min-w-0">
            <span x-text="`${pageFormat} · ${orientation}`" class="font-mono uppercase"></span>
            <span x-text="`${wordCount} words · ${charCount} chars`"></span>
            <span x-show="busyAction || statusMessage" x-text="busyAction || statusMessage" class="truncate text-foreground font-medium"></span>
        </div>
        <div class="flex items-center gap-1.5 shrink-0">
            <button type="button" class="vibe-doc-tool-btn h-6 min-w-6" @click="setZoom('-10')" aria-label="Zoom out">−</button>
            <button type="button" class="font-mono px-1.5 hover:text-foreground cursor-pointer" @click="setZoom('reset')" x-text="`${zoom}%`"></button>
            <button type="button" class="vibe-doc-tool-btn h-6 min-w-6" @click="setZoom('+10')" aria-label="Zoom in">+</button>
        </div>
    </div>
</div>
