/**
 * Vibe UI - Document Editor Runtime (TipTap v3)
 * Word / Google Docs-style document workspace with A4/Letter/Legal/A5 paper canvas,
 * margins, headers/footers, zoom, split preview, fullscreen, image uploads,
 * lazy-loaded Mammoth DOCX import, lazy-loaded docx export, and PDF print view.
 */
import { Editor, Node, mergeAttributes } from '@tiptap/core';
import StarterKit from '@tiptap/starter-kit';
import Highlight from '@tiptap/extension-highlight';
import Image from '@tiptap/extension-image';
import Placeholder from '@tiptap/extension-placeholder';
import { Table, TableRow, TableHeader, TableCell } from '@tiptap/extension-table';
import TaskList from '@tiptap/extension-task-list';
import TaskItem from '@tiptap/extension-task-item';
import TextAlign from '@tiptap/extension-text-align';
import { TextStyle, Color, FontFamily, FontSize } from '@tiptap/extension-text-style';

const PAGE_MM = {
    A4: { w: 210, h: 297 },
    Letter: { w: 215.9, h: 279.4 },
    Legal: { w: 215.9, h: 355.6 },
    A5: { w: 148, h: 210 },
};

const SAFE_TAGS = new Set([
    'p', 'br', 'hr', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
    'strong', 'b', 'em', 'i', 'u', 's', 'del', 'sub', 'sup', 'mark', 'code', 'pre',
    'blockquote', 'span', 'div', 'ul', 'ol', 'li', 'label', 'input', 'a', 'img',
    'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td', 'colgroup', 'col',
]);

const DROP_TAGS = new Set([
    'script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'template', 'noscript', 'form', 'meta', 'link',
]);

const SAFE_ATTRS = new Set([
    'style', 'class', 'dir', 'data-page-break', 'href', 'target', 'rel', 'title',
    'src', 'alt', 'width', 'height', 'data-type', 'data-checked', 'type', 'checked',
    'disabled', 'colspan', 'rowspan', 'colwidth', 'span', 'data-color',
]);

const SAFE_STYLE_PROPS = new Set([
    'font-family', 'font-size', 'font-weight', 'font-style', 'text-decoration',
    'color', 'background-color', 'text-align', 'line-height', 'width',
]);

const instances = new Map();

function isSafeUrl(url, allowDataImage = false) {
    const trimmed = String(url || '').trim();
    if (!trimmed) return false;
    const compact = trimmed.replace(/[\u0000-\u0020]+/g, '').toLowerCase();
    if (compact.startsWith('#') || (compact.startsWith('/') && !compact.startsWith('//'))) return true;
    if (allowDataImage && /^data:image\/(png|jpeg|jpg|webp|gif|avif);base64,/i.test(compact)) return true;
    try {
        const parsed = new URL(trimmed, window.location.origin);
        return ['http:', 'https:', 'mailto:', 'tel:'].includes(parsed.protocol);
    } catch {
        return false;
    }
}

function sanitizeStyle(rawStyle) {
    const safe = [];
    for (const part of String(rawStyle || '').split(';')) {
        const idx = part.indexOf(':');
        if (idx < 0) continue;
        const prop = part.slice(0, idx).trim().toLowerCase();
        const val = part.slice(idx + 1).trim();
        if (!SAFE_STYLE_PROPS.has(prop) || !val) continue;
        const lower = val.toLowerCase();
        if (lower.includes('expression') || lower.includes('javascript') || lower.includes('vbscript') || lower.includes('url(') || lower.includes('@import')) {
            continue;
        }
        safe.push(`${prop}: ${val}`);
    }
    return safe.join('; ');
}

function sanitizeDocumentFragment(html) {
    const doc = new DOMParser().parseFromString(String(html || ''), 'text/html');
    const frag = document.createDocumentFragment();

    const walk = (src, dest) => {
        for (const node of Array.from(src.childNodes)) {
            if (node.nodeType === Node.TEXT_NODE) {
                dest.appendChild(document.createTextNode(node.textContent || ''));
                continue;
            }
            if (node.nodeType !== Node.ELEMENT_NODE) continue;
            const tag = node.tagName.toLowerCase();
            if (DROP_TAGS.has(tag)) continue;
            if (!SAFE_TAGS.has(tag)) {
                walk(node, dest);
                continue;
            }
            if (tag === 'input' && String(node.getAttribute('type') || '').toLowerCase() !== 'checkbox') {
                continue;
            }
            const clean = document.createElement(tag);
            for (const attr of Array.from(node.attributes)) {
                const name = attr.name.toLowerCase();
                if (name.startsWith('on') || !SAFE_ATTRS.has(name)) continue;
                if (name === 'href' && !isSafeUrl(attr.value, false)) continue;
                if (name === 'src' && !isSafeUrl(attr.value, true)) continue;
                if (name === 'style') {
                    const cleaned = sanitizeStyle(attr.value);
                    if (cleaned) clean.setAttribute('style', cleaned);
                    continue;
                }
                clean.setAttribute(attr.name, attr.value);
            }
            if (tag === 'a' && clean.getAttribute('target') === '_blank') {
                clean.setAttribute('rel', 'noopener noreferrer');
            }
            walk(node, clean);
            dest.appendChild(clean);
        }
    };

    walk(doc.body, frag);
    return frag;
}

function stripUploadPlaceholders(html) {
    return String(html || '').replace(/<img[^>]*data-vibe-uploading="true"[^>]*>/gi, '');
}

const PageBreak = Node.create({
    name: 'pageBreak',
    group: 'block',
    selectable: true,
    parseHTML() {
        return [{ tag: 'hr[data-page-break="true"]' }];
    },
    renderHTML({ HTMLAttributes }) {
        return ['hr', mergeAttributes(HTMLAttributes, { 'data-page-break': 'true' })];
    },
    addCommands() {
        return {
            setPageBreak:
                () =>
                ({ commands }) => commands.insertContent({ type: this.name }),
        };
    },
});

function cmToTwip(cm) {
    return Math.round((Number(cm) || 0) * 566.929);
}

function parseHexColor(val) {
    if (!val) return undefined;
    const str = String(val).trim();
    if (/^#[0-9a-f]{6}$/i.test(str)) return str.slice(1).toUpperCase();
    if (/^#[0-9a-f]{3}$/i.test(str)) {
        return str.slice(1).split('').map((c) => c + c).join('').toUpperCase();
    }
    const rgb = str.match(/rgb\(\s*(\d+),\s*(\d+),\s*(\d+)\s*\)/i);
    if (rgb) {
        return [rgb[1], rgb[2], rgb[3]]
            .map((n) => Math.max(0, Math.min(255, Number(n))).toString(16).padStart(2, '0'))
            .join('')
            .toUpperCase();
    }
    return undefined;
}

function parseFontSizeHalfPoints(val) {
    if (!val) return undefined;
    const str = String(val).trim().toLowerCase();
    const num = parseFloat(str);
    if (!Number.isFinite(num) || num <= 0) return undefined;
    if (str.endsWith('pt')) return Math.round(num * 2);
    if (str.endsWith('px')) return Math.round(num * 0.75 * 2);
    return undefined;
}

function alignFromStyle(el, AlignmentType) {
    const align = (el?.style?.textAlign || '').toLowerCase();
    if (align === 'center') return AlignmentType.CENTER;
    if (align === 'right') return AlignmentType.RIGHT;
    if (align === 'justify') return AlignmentType.JUSTIFIED;
    return undefined;
}

async function buildAndDownloadDocx(html, opts) {
    const docx = await import('docx');
    const {
        Document, Packer, Paragraph, TextRun, HeadingLevel, AlignmentType,
        Table: DocxTable, TableRow: DocxRow, TableCell: DocxCell, WidthType,
        Header, Footer, PageBreak: DocxPageBreak, PageOrientation, BorderStyle,
    } = docx;

    const parsed = new DOMParser().parseFromString(stripUploadPlaceholders(html), 'text/html');

    const collectRuns = (node, state = {}) => {
        if (node.nodeType === Node.TEXT_NODE) {
            const text = node.textContent || '';
            if (!text) return [];
            return [new TextRun({
                text,
                bold: Boolean(state.bold),
                italics: Boolean(state.italic),
                underline: state.underline ? {} : undefined,
                strike: Boolean(state.strike),
                color: state.color,
                font: state.font,
                size: state.size,
                shading: state.highlight ? { fill: state.highlight } : undefined,
            })];
        }
        if (node.nodeType !== Node.ELEMENT_NODE) return [];
        const tag = node.tagName.toLowerCase();
        if (tag === 'br') return [new TextRun({ break: 1 })];

        const next = { ...state };
        if (tag === 'strong' || tag === 'b') next.bold = true;
        if (tag === 'em' || tag === 'i') next.italic = true;
        if (tag === 'u') next.underline = true;
        if (tag === 's' || tag === 'del') next.strike = true;
        if (tag === 'code') next.font = 'Courier New';
        if (tag === 'mark') next.highlight = 'FEF08A';
        if (node.style?.color) next.color = parseHexColor(node.style.color) || next.color;
        if (node.style?.backgroundColor) next.highlight = parseHexColor(node.style.backgroundColor) || next.highlight;
        if (node.style?.fontFamily) next.font = node.style.fontFamily.replace(/['"]/g, '').split(',')[0].trim();
        if (node.style?.fontSize) next.size = parseFontSizeHalfPoints(node.style.fontSize) || next.size;

        const out = [];
        for (const child of Array.from(node.childNodes)) {
            out.push(...collectRuns(child, next));
        }
        return out;
    };

    const children = [];
    for (const el of Array.from(parsed.body.children)) {
        const tag = el.tagName.toLowerCase();
        if (tag === 'hr' && el.getAttribute('data-page-break') === 'true') {
            children.push(new Paragraph({ children: [new DocxPageBreak()] }));
            continue;
        }
        if (tag === 'h1' || tag === 'h2' || tag === 'h3' || tag === 'h4') {
            const levelMap = {
                h1: HeadingLevel.HEADING_1,
                h2: HeadingLevel.HEADING_2,
                h3: HeadingLevel.HEADING_3,
                h4: HeadingLevel.HEADING_4,
            };
            children.push(new Paragraph({
                heading: levelMap[tag],
                alignment: alignFromStyle(el, AlignmentType),
                spacing: { before: 160, after: 80 },
                children: collectRuns(el, { bold: true }),
            }));
            continue;
        }
        if (tag === 'blockquote') {
            children.push(new Paragraph({
                indent: { left: 480 },
                border: { left: { style: BorderStyle.SINGLE, size: 12, color: 'CBD5E1', space: 10 } },
                spacing: { before: 100, after: 100 },
                children: collectRuns(el, { italic: true, color: '4B5563' }),
            }));
            continue;
        }
        if (tag === 'ul' || tag === 'ol') {
            const isOrdered = tag === 'ol';
            Array.from(el.children).forEach((li, idx) => {
                if (li.tagName.toLowerCase() !== 'li') return;
                const prefix = isOrdered ? `${idx + 1}. ` : '• ';
                children.push(new Paragraph({
                    indent: { left: 360 },
                    spacing: { after: 60 },
                    children: [new TextRun(prefix), ...collectRuns(li)],
                }));
            });
            continue;
        }
        if (tag === 'table') {
            const rows = Array.from(el.querySelectorAll('tr')).map((tr) => {
                const cells = Array.from(tr.children)
                    .filter((c) => ['td', 'th'].includes(c.tagName.toLowerCase()))
                    .map((cell) => new DocxCell({
                        shading: cell.tagName.toLowerCase() === 'th' ? { fill: 'F3F4F6' } : undefined,
                        children: [new Paragraph({ children: collectRuns(cell, { bold: cell.tagName.toLowerCase() === 'th' }) })],
                    }));
                return new DocxRow({ children: cells });
            }).filter((r) => r.root);
            if (rows.length > 0) {
                children.push(new DocxTable({
                    width: { size: 100, type: WidthType.PERCENTAGE },
                    rows,
                }));
            }
            continue;
        }
        children.push(new Paragraph({
            alignment: alignFromStyle(el, AlignmentType),
            spacing: { after: 100 },
            children: collectRuns(el),
        }));
    }

    const fmt = PAGE_MM[opts.pageFormat] || PAGE_MM.A4;
    const isLandscape = opts.orientation === 'landscape';
    const headerText = [opts.headerLeft, opts.headerRight].filter(Boolean).join('     ');
    const footerText = [opts.footerLeft, opts.footerCenter, opts.footerRight].filter(Boolean).join('     ');

    const doc = new Document({
        sections: [{
            properties: {
                page: {
                    size: {
                        width: Math.round((isLandscape ? fmt.h : fmt.w) * 56.6929),
                        height: Math.round((isLandscape ? fmt.w : fmt.h) * 56.6929),
                        orientation: isLandscape ? PageOrientation.LANDSCAPE : PageOrientation.PORTRAIT,
                    },
                    margin: {
                        top: cmToTwip(opts.margins.top),
                        right: cmToTwip(opts.margins.right),
                        bottom: cmToTwip(opts.margins.bottom),
                        left: cmToTwip(opts.margins.left),
                    },
                },
            },
            headers: headerText ? {
                default: new Header({
                    children: [new Paragraph({
                        children: [new TextRun({ text: headerText, size: 16, color: '6B7280' })],
                    })],
                }),
            } : undefined,
            footers: footerText ? {
                default: new Footer({
                    children: [new Paragraph({
                        alignment: AlignmentType.CENTER,
                        children: [new TextRun({ text: footerText, size: 16, color: '6B7280' })],
                    })],
                }),
            } : undefined,
            children: children.length ? children : [new Paragraph('')],
        }],
    });

    const blob = await Packer.toBlob(doc);
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `${(opts.filename || 'document').replace(/\.docx$/i, '')}.docx`;
    document.body.appendChild(a);
    a.click();
    a.remove();
    setTimeout(() => URL.revokeObjectURL(url), 1000);
}

function getHandle(inst) {
    return {
        get editor() { return inst.editor; },
        getHTML: () => inst.getHTML(),
        getText: () => inst.getText(),
        setContent: (html) => inst.setContent(html),
        exportDocx: (filename) => inst.exportDocx(filename),
        printPdf: () => inst.printPdf(),
        setZoom: (pct) => inst.setZoom(pct),
        on: (eventName, handler) => inst.on(eventName, handler),
    };
}

export function vibeDocumentEditor(config = {}) {
    return {
        id: null,
        name: null,
        filename: 'document',
        placeholder: 'Start writing your document...',
        pageFormat: 'A4',
        orientation: 'portrait',
        margins: { top: 2.54, right: 2.54, bottom: 2.54, left: 2.54 },
        headerLeft: '',
        headerRight: '',
        footerLeft: '',
        footerCenter: '',
        footerRight: '',
        uploadUrl: null,
        imageMode: 'url',
        maxImageSize: 5,
        uploadField: 'image',
        allowImportDocx: true,
        allowExportDocx: true,
        allowExportPdf: true,
        disabled: false,
        readonly: false,
        zoom: 100,
        unit: 'cm',
        settingsOpen: false,
        splitPreview: false,
        fullscreen: false,
        imageModalOpen: false,
        imageUrlInput: '',
        busyAction: '',
        statusMessage: '',
        wordCount: 0,
        charCount: 0,
        activeFont: '',
        activeSize: '',
        activeHeading: 'p',
        editor: null,
        _listeners: new Map(),
        _navHandler: null,
        ...config,

        get paperSizeStyle() {
            const fmt = PAGE_MM[this.pageFormat] || PAGE_MM.A4;
            const w = this.orientation === 'landscape' ? fmt.h : fmt.w;
            const h = this.orientation === 'landscape' ? fmt.w : fmt.h;
            return [
                `width: ${w}mm`,
                `min-height: ${h}mm`,
                `padding: ${this.margins.top}cm ${this.margins.right}cm ${this.margins.bottom}cm ${this.margins.left}cm`,
            ].join('; ');
        },

        init() {
            const host = this.$refs.editorHost;
            if (!host) return;

            const inputEl = this.$refs.hiddenInput;
            const initialHtml = inputEl?.value || '';

            this.editor = new Editor({
                element: host,
                editable: !this.disabled && !this.readonly,
                content: initialHtml,
                editorProps: {
                    attributes: {
                        class: 'vibe-doc-prose',
                    },
                },
                extensions: [
                    StarterKit.configure({
                        horizontalRule: false,
                        link: {
                            openOnClick: false,
                            HTMLAttributes: {
                                rel: 'noopener noreferrer',
                            },
                        },
                    }),
                    PageBreak,
                    TextStyle,
                    Color,
                    FontFamily,
                    FontSize,
                    Highlight.configure({ multicolor: true }),
                    TextAlign.configure({ types: ['heading', 'paragraph'] }),
                    TaskList,
                    TaskItem.configure({ nested: true }),
                    Table.configure({ resizable: true }),
                    TableRow,
                    TableHeader,
                    TableCell,
                    Image.configure({ inline: false, allowBase64: true }),
                    Placeholder.configure({ placeholder: this.placeholder }),
                ],
                onUpdate: () => this.syncOutput(),
                onSelectionUpdate: () => this.syncToolbarState(),
                onCreate: () => {
                    this.syncCounts();
                    this.syncPreview();
                    this.syncToolbarState();
                },
            });

            if (this.id) {
                instances.set(this.id, this);
            }

            this._navHandler = () => this.destroy();
            document.addEventListener('livewire:navigating', this._navHandler);

            if (typeof this.$cleanup === 'function') {
                this.$cleanup(() => this.destroy());
            }
        },

        destroy() {
            if (this._navHandler) {
                document.removeEventListener('livewire:navigating', this._navHandler);
                this._navHandler = null;
            }
            if (this.editor && !this.editor.isDestroyed) {
                this.editor.destroy();
                this.editor = null;
            }
            if (this.id && instances.get(this.id) === this) {
                instances.delete(this.id);
            }
        },

        on(eventName, handler) {
            if (typeof handler !== 'function') return () => {};
            if (!this._listeners.has(eventName)) {
                this._listeners.set(eventName, new Set());
            }
            this._listeners.get(eventName).add(handler);
            return () => this._listeners.get(eventName)?.delete(handler);
        },

        _emit(eventName, payload) {
            this._listeners.get(eventName)?.forEach((fn) => fn(payload));
        },

        getHTML() {
            if (!this.editor || this.editor.isEmpty) return '';
            return stripUploadPlaceholders(this.editor.getHTML());
        },

        getText() {
            return this.editor ? this.editor.getText() : '';
        },

        setContent(html) {
            if (!this.editor) return;
            this.editor.commands.setContent(html || '', { emitUpdate: true });
            this.syncOutput();
        },

        syncCounts() {
            const text = this.getText().trim();
            this.charCount = text.length;
            this.wordCount = text ? text.split(/\s+/).length : 0;
        },

        syncPreview() {
            const el = this.$refs.previewBody;
            if (!el) return;
            el.replaceChildren(sanitizeDocumentFragment(this.getHTML()));
        },

        syncToolbarState() {
            if (!this.editor) return;
            if (this.editor.isActive('heading', { level: 1 })) this.activeHeading = '1';
            else if (this.editor.isActive('heading', { level: 2 })) this.activeHeading = '2';
            else if (this.editor.isActive('heading', { level: 3 })) this.activeHeading = '3';
            else this.activeHeading = 'p';
            const style = this.editor.getAttributes('textStyle') || {};
            this.activeFont = style.fontFamily || '';
            this.activeSize = style.fontSize || '';
        },

        syncOutput() {
            const html = this.getHTML();
            const text = this.getText();
            const inputEl = this.$refs.hiddenInput;
            if (inputEl) {
                inputEl.value = html;
                inputEl.dispatchEvent(new Event('input', { bubbles: true }));
                inputEl.dispatchEvent(new Event('change', { bubbles: true }));
            }
            this.syncCounts();
            if (this.splitPreview) this.syncPreview();
            this._emit('change', { id: this.id, html, text });
        },

        setHeading(value) {
            if (!this.editor) return;
            if (value === 'p') this.editor.chain().focus().setParagraph().run();
            else this.editor.chain().focus().toggleHeading({ level: Number(value) }).run();
            this.syncToolbarState();
        },

        setFontFamily(font) {
            if (!this.editor) return;
            if (!font) this.editor.chain().focus().unsetFontFamily().run();
            else this.editor.chain().focus().setFontFamily(font).run();
        },

        setFontSize(size) {
            if (!this.editor) return;
            if (!size) this.editor.chain().focus().unsetFontSize().run();
            else this.editor.chain().focus().setFontSize(size).run();
        },

        setColor(color) {
            if (!this.editor) return;
            if (!color) this.editor.chain().focus().unsetColor().run();
            else this.editor.chain().focus().setColor(color).run();
        },

        promptLink() {
            if (!this.editor) return;
            const prev = this.editor.getAttributes('link')?.href || '';
            const url = window.prompt('Enter URL (leave empty to remove link):', prev);
            if (url === null) return;
            if (url.trim() === '') {
                this.editor.chain().focus().extendMarkRange('link').unsetLink().run();
                return;
            }
            if (!isSafeUrl(url, false)) {
                this.statusMessage = 'Unsafe URL rejected.';
                return;
            }
            this.editor.chain().focus().extendMarkRange('link').setLink({ href: url.trim(), target: '_blank' }).run();
        },

        insertImageFromUrl() {
            const url = (this.imageUrlInput || '').trim();
            if (!url || !isSafeUrl(url, true)) {
                this.statusMessage = 'Please provide a valid http(s) or image URL.';
                return;
            }
            this.editor?.chain().focus().setImage({ src: url }).run();
            this.imageUrlInput = '';
            this.imageModalOpen = false;
        },

        async handleImageUpload(event) {
            const file = event.target?.files?.[0];
            if (event.target) event.target.value = '';
            if (!file || !this.uploadUrl) return;
            if (file.size > this.maxImageSize * 1024 * 1024) {
                this.statusMessage = `Image exceeds ${this.maxImageSize} MB limit.`;
                return;
            }
            const formData = new FormData();
            formData.append(this.uploadField || 'image', file);
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            this.busyAction = 'Uploading image...';
            try {
                const res = await fetch(this.uploadUrl, {
                    method: 'POST',
                    headers: csrf ? { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' } : { Accept: 'application/json' },
                    body: formData,
                });
                const json = await res.json();
                if (!res.ok || !json?.url || !isSafeUrl(json.url, true)) {
                    throw new Error(json?.message || 'Upload failed.');
                }
                this.editor?.chain().focus().setImage({ src: json.url, alt: file.name }).run();
                this.imageModalOpen = false;
                this.statusMessage = 'Image inserted.';
            } catch (err) {
                this.statusMessage = err?.message || 'Image upload failed.';
            } finally {
                this.busyAction = '';
            }
        },

        insertTable() {
            this.editor?.chain().focus().insertTable({ rows: 3, cols: 3, withHeaderRow: true }).run();
        },

        insertPageBreak() {
            this.editor?.chain().focus().setPageBreak().run();
        },

        setZoom(pct) {
            if (pct === 'reset') this.zoom = 100;
            else if (pct === '+10') this.zoom = Math.min(150, this.zoom + 10);
            else if (pct === '-10') this.zoom = Math.max(50, this.zoom - 10);
            else {
                const num = Number(pct);
                if (Number.isFinite(num)) this.zoom = Math.max(50, Math.min(150, Math.round(num)));
            }
        },

        toggleSplitPreview() {
            this.splitPreview = !this.splitPreview;
            if (this.splitPreview) {
                this.$nextTick(() => this.syncPreview());
            }
        },

        async handleDocxImport(event) {
            const file = event.target?.files?.[0];
            if (event.target) event.target.value = '';
            if (!file) return;
            this.busyAction = 'Importing DOCX...';
            try {
                const mammoth = await import('mammoth');
                const arrayBuffer = await file.arrayBuffer();
                const converter = mammoth.convertToHtml || mammoth.default?.convertToHtml;
                const result = await converter({ arrayBuffer });
                const temp = document.createElement('div');
                temp.replaceChildren(sanitizeDocumentFragment(result.value || ''));
                this.setContent(temp.innerHTML);
                this.statusMessage = `Imported ${file.name}`;
            } catch (err) {
                this.statusMessage = err?.message || 'DOCX import failed.';
            } finally {
                this.busyAction = '';
            }
        },

        async exportDocx(filenameOverride) {
            this.busyAction = 'Exporting DOCX...';
            try {
                await buildAndDownloadDocx(this.getHTML(), {
                    filename: filenameOverride || this.filename,
                    pageFormat: this.pageFormat,
                    orientation: this.orientation,
                    margins: this.margins,
                    headerLeft: this.headerLeft,
                    headerRight: this.headerRight,
                    footerLeft: this.footerLeft,
                    footerCenter: this.footerCenter,
                    footerRight: this.footerRight,
                });
                this.statusMessage = 'DOCX exported.';
            } catch (err) {
                this.statusMessage = err?.message || 'DOCX export failed.';
            } finally {
                this.busyAction = '';
            }
        },

        printPdf() {
            const fmt = PAGE_MM[this.pageFormat] || PAGE_MM.A4;
            const sizeCss = `${this.pageFormat} ${this.orientation}`;
            const headerHtml = (this.headerLeft || this.headerRight)
                ? `<div class="print-hf print-header"><span></span><span></span></div>`
                : '';
            const footerHtml = (this.footerLeft || this.footerCenter || this.footerRight)
                ? `<div class="print-hf print-footer"><span></span><span></span><span></span></div>`
                : '';

            const iframe = document.createElement('iframe');
            iframe.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;';
            document.body.appendChild(iframe);

            const doc = iframe.contentDocument || iframe.contentWindow?.document;
            if (!doc) {
                iframe.remove();
                return;
            }

            doc.open();
            doc.write(`<!DOCTYPE html><html><head><meta charset="utf-8"><title></title><style>
                @page { size: ${sizeCss}; margin: ${this.margins.top}cm ${this.margins.right}cm ${this.margins.bottom}cm ${this.margins.left}cm; }
                body { font-family: Inter, Arial, sans-serif; color: #111827; font-size: 11pt; line-height: 1.6; margin: 0; }
                .print-hf { display: flex; justify-content: space-between; font-size: 9pt; color: #6b7280; }
                .print-header { border-bottom: 1px solid #e5e7eb; padding-bottom: 6px; margin-bottom: 14px; }
                .print-footer { border-top: 1px solid #e5e7eb; padding-top: 6px; margin-top: 14px; }
                table { width: 100%; border-collapse: collapse; margin: 12px 0; }
                th, td { border: 1px solid #d1d5db; padding: 6px 8px; text-align: left; }
                th { background: #f3f4f6; }
                blockquote { border-left: 3px solid #d1d5db; padding-left: 12px; color: #4b5563; font-style: italic; }
                hr[data-page-break="true"] { border: 0; break-after: page; page-break-after: always; }
                img { max-width: 100%; height: auto; }
            </style></head><body>${headerHtml}<main id="doc-main"></main>${footerHtml}</body></html>`);
            doc.close();

            doc.title = this.filename || 'document';
            const main = doc.getElementById('doc-main');
            main?.replaceChildren(sanitizeDocumentFragment(this.getHTML()));

            const hdr = doc.querySelectorAll('.print-header span');
            if (hdr.length === 2) {
                hdr[0].textContent = this.headerLeft || '';
                hdr[1].textContent = this.headerRight || '';
            }
            const ftr = doc.querySelectorAll('.print-footer span');
            if (ftr.length === 3) {
                ftr[0].textContent = this.footerLeft || '';
                ftr[1].textContent = this.footerCenter || '';
                ftr[2].textContent = this.footerRight || '';
            }

            iframe.contentWindow?.focus();
            setTimeout(() => {
                iframe.contentWindow?.print();
                setTimeout(() => iframe.remove(), 1000);
            }, 150);

            void fmt;
        },
    };
}

export const VibeDocumentEditor = {
    get: (idOrEl) => {
        const key = typeof idOrEl === 'string' ? idOrEl : idOrEl?.id;
        const inst = key ? instances.get(key) : null;
        return inst ? getHandle(inst) : null;
    },
};

if (typeof window !== 'undefined') {
    window.vibeDocumentEditor = vibeDocumentEditor;
    window.VibeDocumentEditor = VibeDocumentEditor;

    document.addEventListener('alpine:init', () => {
        if (window.Alpine && typeof window.Alpine.data === 'function') {
            window.Alpine.data('vibeDocumentEditor', vibeDocumentEditor);
        }
    });

    if (window.Alpine && typeof window.Alpine.data === 'function') {
        window.Alpine.data('vibeDocumentEditor', vibeDocumentEditor);
    }
}
