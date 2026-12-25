/**
 * Vibe UI - Document Editor Runtime (TipTap v3)
 * Word / Google Docs-style document workspace with A4/Letter/Legal/A5 paper canvas,
 * margins, headers/footers, zoom, split preview, fullscreen, image uploads,
 * lazy-loaded Mammoth DOCX import, lazy-loaded docx export, and PDF print view.
 */
import { Editor, Node as TipTapNode, mergeAttributes } from '@tiptap/core';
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
const rawEditors = new Map();
let uidSeq = 0;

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

const PageBreak = TipTapNode.create({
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
    const defaultFont = (opts.fontFamily || '').replace(/['"]/g, '').split(',')[0].trim() || 'Arial';
    const noBorder = { style: BorderStyle.NONE, size: 0, color: 'FFFFFF' };
    const dividerBorder = { style: BorderStyle.SINGLE, size: 4, color: 'E5E7EB', space: 4 };

    const buildHfTable = (items, borderSide) => new DocxTable({
        width: { size: 100, type: WidthType.PERCENTAGE },
        borders: {
            top: borderSide === 'top' ? dividerBorder : noBorder,
            bottom: borderSide === 'bottom' ? dividerBorder : noBorder,
            left: noBorder,
            right: noBorder,
            insideHorizontal: noBorder,
            insideVertical: noBorder,
        },
        rows: [new DocxRow({
            children: items.map(({ text, align }) => new DocxCell({
                width: { size: Math.round(100 / items.length), type: WidthType.PERCENTAGE },
                borders: { top: noBorder, bottom: noBorder, left: noBorder, right: noBorder },
                margins: {
                    top: borderSide === 'top' ? 120 : 0,
                    bottom: borderSide === 'bottom' ? 120 : 0,
                    left: 0,
                    right: 0,
                },
                children: [new Paragraph({
                    alignment: align,
                    spacing: { before: 0, after: 0 },
                    children: [new TextRun({ text: text || '', size: 16, color: '6B7280', font: defaultFont })],
                })],
            })),
        })],
    });

    const hasHeader = Boolean(opts.headerLeft || opts.headerRight);
    const hasFooter = Boolean(opts.footerLeft || opts.footerCenter || opts.footerRight);

    const doc = new Document({
        styles: {
            default: {
                document: {
                    run: { font: defaultFont, size: 22 },
                    paragraph: { spacing: { line: 340, after: 120 } },
                },
                heading1: {
                    run: { font: defaultFont, size: 42, bold: true, color: 'auto' },
                    paragraph: { spacing: { before: 240, after: 120 } },
                },
                heading2: {
                    run: { font: defaultFont, size: 32, bold: true, color: 'auto' },
                    paragraph: { spacing: { before: 220, after: 100 } },
                },
                heading3: {
                    run: { font: defaultFont, size: 26, bold: true, color: 'auto' },
                    paragraph: { spacing: { before: 180, after: 80 } },
                },
                heading4: {
                    run: { font: defaultFont, size: 22, bold: true, color: 'auto' },
                    paragraph: { spacing: { before: 160, after: 60 } },
                },
            },
        },
        sections: [{
            properties: {
                page: {
                    // docx swaps width/height internally when orientation is LANDSCAPE
                    size: {
                        width: Math.round(fmt.w * 56.6929),
                        height: Math.round(fmt.h * 56.6929),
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
            headers: hasHeader ? {
                default: new Header({
                    children: [buildHfTable([
                        { text: opts.headerLeft, align: AlignmentType.LEFT },
                        { text: opts.headerRight, align: AlignmentType.RIGHT },
                    ], 'bottom')],
                }),
            } : undefined,
            footers: hasFooter ? {
                default: new Footer({
                    children: [buildHfTable([
                        { text: opts.footerLeft, align: AlignmentType.LEFT },
                        { text: opts.footerCenter, align: AlignmentType.CENTER },
                        { text: opts.footerRight, align: AlignmentType.RIGHT },
                    ], 'top')],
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
        get editor() { return rawEditors.get(inst._uid) || null; },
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
        activeMarks: {},
        _uid: 0,
        _listeners: new Map(),
        _navHandler: null,
        _escHandler: null,
        ...config,

        _ed() {
            return rawEditors.get(this._uid) || null;
        },

        cmd(method, arg) {
            const ed = this._ed();
            if (!ed || this.disabled || this.readonly) return;
            const chain = ed.chain().focus();
            if (typeof chain[method] === 'function') {
                if (arg !== undefined) chain[method](arg).run();
                else chain[method]().run();
            }
            this.syncToolbarState();
        },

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

            if (this._uid) {
                this.destroy();
            }
            this._uid = ++uidSeq;
            const inputEl = this.$refs.hiddenInput;
            const initialHtml = inputEl?.value || '';

            const ed = new Editor({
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
                onTransaction: () => this.syncToolbarState(),
                onCreate: ({ editor }) => {
                    rawEditors.set(this._uid, editor);
                    this.syncCounts();
                    this.syncPreview();
                    this.syncToolbarState();
                },
            });

            // Keep raw TipTap/ProseMirror Editor outside Alpine reactive Proxy
            rawEditors.set(this._uid, ed);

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
            if (this.fullscreen) {
                this.setFullscreen(false);
            }
            if (this._navHandler) {
                document.removeEventListener('livewire:navigating', this._navHandler);
                this._navHandler = null;
            }
            const ed = rawEditors.get(this._uid);
            if (ed && !ed.isDestroyed) {
                ed.destroy();
            }
            rawEditors.delete(this._uid);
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
            const ed = this._ed();
            if (!ed || ed.isEmpty) return '';
            return stripUploadPlaceholders(ed.getHTML());
        },

        getText() {
            const ed = this._ed();
            return ed ? ed.getText() : '';
        },

        setContent(html) {
            const ed = this._ed();
            if (!ed) return;
            ed.commands.setContent(html || '', { emitUpdate: true });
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
            const ed = this._ed();
            if (!ed || ed.isDestroyed) return;
            if (ed.isActive('heading', { level: 1 })) this.activeHeading = '1';
            else if (ed.isActive('heading', { level: 2 })) this.activeHeading = '2';
            else if (ed.isActive('heading', { level: 3 })) this.activeHeading = '3';
            else this.activeHeading = 'p';
            const style = ed.getAttributes('textStyle') || {};
            this.activeFont = style.fontFamily || '';
            this.activeSize = style.fontSize || '';
            this.activeMarks = {
                bold: ed.isActive('bold'),
                italic: ed.isActive('italic'),
                underline: ed.isActive('underline'),
                strike: ed.isActive('strike'),
                highlight: ed.isActive('highlight'),
                alignLeft: ed.isActive({ textAlign: 'left' }),
                alignCenter: ed.isActive({ textAlign: 'center' }),
                alignRight: ed.isActive({ textAlign: 'right' }),
                bulletList: ed.isActive('bulletList'),
                orderedList: ed.isActive('orderedList'),
                taskList: ed.isActive('taskList'),
                blockquote: ed.isActive('blockquote'),
            };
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
            const ed = this._ed();
            if (!ed) return;
            if (value === 'p') ed.chain().focus().setParagraph().run();
            else ed.chain().focus().toggleHeading({ level: Number(value) }).run();
            this.syncToolbarState();
        },

        setFontFamily(font) {
            const ed = this._ed();
            if (!ed) return;
            if (!font) ed.chain().focus().unsetFontFamily().run();
            else ed.chain().focus().setFontFamily(font).run();
        },

        setFontSize(size) {
            const ed = this._ed();
            if (!ed) return;
            if (!size) ed.chain().focus().unsetFontSize().run();
            else ed.chain().focus().setFontSize(size).run();
        },

        setColor(color) {
            const ed = this._ed();
            if (!ed) return;
            if (!color) ed.chain().focus().unsetColor().run();
            else ed.chain().focus().setColor(color).run();
        },

        promptLink() {
            const ed = this._ed();
            if (!ed) return;
            const prev = ed.getAttributes('link')?.href || '';
            const url = window.prompt('Enter URL (leave empty to remove link):', prev);
            if (url === null) return;
            if (url.trim() === '') {
                ed.chain().focus().extendMarkRange('link').unsetLink().run();
                return;
            }
            if (!isSafeUrl(url, false)) {
                this.statusMessage = 'Unsafe URL rejected.';
                return;
            }
            ed.chain().focus().extendMarkRange('link').setLink({ href: url.trim(), target: '_blank' }).run();
        },

        insertImageFromUrl() {
            const url = (this.imageUrlInput || '').trim();
            if (!url || !isSafeUrl(url, true)) {
                this.statusMessage = 'Please provide a valid http(s) or image URL.';
                return;
            }
            this._ed()?.chain().focus().setImage({ src: url }).run();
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
                this._ed()?.chain().focus().setImage({ src: json.url, alt: file.name }).run();
                this.imageModalOpen = false;
                this.statusMessage = 'Image inserted.';
            } catch (err) {
                this.statusMessage = err?.message || 'Image upload failed.';
            } finally {
                this.busyAction = '';
            }
        },

        insertTable() {
            this._ed()?.chain().focus().insertTable({ rows: 3, cols: 3, withHeaderRow: true }).run();
        },

        insertPageBreak() {
            this._ed()?.chain().focus().setPageBreak().run();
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

        toggleFullscreen() {
            this.setFullscreen(!this.fullscreen);
        },

        setFullscreen(next) {
            const enable = Boolean(next);
            const el = this.$root || (this.id ? document.getElementById(this.id) : null);
            this.fullscreen = enable;
            if (!el) return;

            const supportsPopover = Object.hasOwn(HTMLElement.prototype, 'popover') && typeof el.showPopover === 'function';

            if (enable) {
                // Promote into top layer in-place so ancestor @container / sticky z-index cannot overlap
                if (supportsPopover) {
                    el.setAttribute('popover', 'manual');
                    try {
                        if (!el.matches(':popover-open')) el.showPopover();
                    } catch {
                        el.removeAttribute('popover');
                    }
                }
                if (!this._escHandler) {
                    this._escHandler = (e) => {
                        if (e.key === 'Escape' && this.fullscreen && !this.imageModalOpen) {
                            e.preventDefault();
                            this.setFullscreen(false);
                        }
                    };
                    document.addEventListener('keydown', this._escHandler);
                }
            } else {
                if (this._escHandler) {
                    document.removeEventListener('keydown', this._escHandler);
                    this._escHandler = null;
                }
                if (supportsPopover) {
                    try {
                        if (el.matches(':popover-open')) el.hidePopover();
                    } catch {}
                    el.removeAttribute('popover');
                }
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
                    fontFamily: getComputedStyle(this.$refs.editorHost || document.body).fontFamily,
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
            const wMm = this.orientation === 'landscape' ? fmt.h : fmt.w;
            const hMm = this.orientation === 'landscape' ? fmt.w : fmt.h;
            const sizeCss = `${this.pageFormat} ${this.orientation}`;
            const editorFontFamily = getComputedStyle(this.$refs.editorHost || document.body).fontFamily || 'Inter, Arial, sans-serif';
            const headerHtml = (this.headerLeft || this.headerRight)
                ? `<div class="print-hf print-header"><span></span><span></span></div>`
                : '';
            const footerHtml = (this.footerLeft || this.footerCenter || this.footerRight)
                ? `<div class="print-hf print-footer"><span></span><span></span><span></span></div>`
                : '';

            const iframe = document.createElement('iframe');
            // Match actual paper dimensions offscreen so Chromium print preview matches canvas layout
            iframe.style.cssText = `position:fixed;left:-10000px;top:0;width:${wMm}mm;height:${hMm}mm;border:0;visibility:hidden;`;
            document.body.appendChild(iframe);

            const doc = iframe.contentDocument || iframe.contentWindow?.document;
            if (!doc) {
                iframe.remove();
                return;
            }

            doc.open();
            doc.write(`<!DOCTYPE html><html><head><meta charset="utf-8"><title></title><style>
                @page { size: ${sizeCss}; margin: 0; }
                *, *::before, *::after { box-sizing: border-box; }
                html, body { margin: 0; padding: 0; background: #ffffff; color: #111827; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                .print-page {
                    display: flex;
                    flex-direction: column;
                    width: 100%;
                    min-height: calc(${hMm}mm - 0.5mm);
                    padding: ${this.margins.top}cm ${this.margins.right}cm ${this.margins.bottom}cm ${this.margins.left}cm;
                    background: #ffffff;
                }
                .print-hf {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: 0.75rem;
                    min-height: 1.5rem;
                    font-size: 0.72rem;
                    line-height: 1.3;
                    color: #6b7280;
                }
                .print-header { padding-bottom: 0.5rem; border-bottom: 1px solid #f3f4f6; margin-bottom: 0.75rem; }
                .print-footer { padding-top: 0.5rem; border-top: 1px solid #f3f4f6; margin-top: auto; }
                .print-prose { flex: 1 1 auto; font-size: 11pt; line-height: 1.6; color: #111827; word-break: break-word; }
                .print-prose h1 { font-size: 1.75rem; font-weight: 700; line-height: 1.25; margin: 0.9em 0 0.45em; letter-spacing: -0.02em; }
                .print-prose h2 { font-size: 1.35rem; font-weight: 600; line-height: 1.3; margin: 0.85em 0 0.4em; }
                .print-prose h3 { font-size: 1.1rem; font-weight: 600; line-height: 1.35; margin: 0.75em 0 0.35em; }
                .print-prose p { margin: 0.55em 0; }
                .print-prose ul { list-style: disc; padding-left: 1.4rem; margin: 0.5em 0; }
                .print-prose ol { list-style: decimal; padding-left: 1.4rem; margin: 0.5em 0; }
                .print-prose ul[data-type="taskList"] { list-style: none; padding-left: 0; }
                .print-prose ul[data-type="taskList"] li { display: flex; align-items: flex-start; gap: 0.5rem; margin: 0.3rem 0; }
                .print-prose blockquote { border-left: 3px solid #d1d5db; padding: 0.35rem 0 0.35rem 0.9rem; margin: 0.85em 0; color: #4b5563; font-style: italic; }
                .print-prose table { width: 100%; border-collapse: collapse; margin: 0.9em 0; table-layout: fixed; font-size: 0.92em; }
                .print-prose th, .print-prose td { border: 1px solid #d1d5db; padding: 0.5rem 0.65rem; vertical-align: top; text-align: left; }
                .print-prose th { background-color: #f3f4f6; font-weight: 600; }
                .print-prose a { color: #2563eb; text-decoration: underline; }
                .print-prose code { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 0.88em; background-color: #f3f4f6; padding: 0.1em 0.35em; border-radius: 4px; }
                .print-prose hr[data-page-break="true"] { border: 0; break-after: page; page-break-after: always; margin: 0; }
                .print-prose img { max-width: 100%; height: auto; border-radius: 4px; margin: 0.6rem 0; }
            </style></head><body><div class="print-page">${headerHtml}<main id="doc-main" class="print-prose"></main>${footerHtml}</div></body></html>`);
            doc.close();

            // Forward loaded webfont stylesheets so printed typography matches the editor
            document.querySelectorAll('link[rel="stylesheet"]').forEach((link) => {
                const href = link.getAttribute('href') || '';
                if (/fonts\.(googleapis|bunny)\.com/i.test(href)) {
                    const clone = doc.createElement('link');
                    clone.rel = 'stylesheet';
                    clone.href = href;
                    doc.head.appendChild(clone);
                }
            });

            doc.title = this.filename || 'document';
            doc.body.style.fontFamily = editorFontFamily;
            const main = doc.getElementById('doc-main');
            main?.replaceChildren(doc.importNode(sanitizeDocumentFragment(this.getHTML()), true));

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

            const win = iframe.contentWindow;
            let cleaned = false;
            const cleanup = () => {
                if (cleaned) return;
                cleaned = true;
                clearTimeout(fallbackTimer);
                iframe.remove();
            };
            const fallbackTimer = setTimeout(cleanup, 60000);
            win?.addEventListener('afterprint', cleanup, { once: true });

            const imgs = Array.from(doc.images || []).filter((img) => !img.complete);
            const waitImages = imgs.length > 0
                ? Promise.all(imgs.map((img) => new Promise((resolve) => {
                    img.addEventListener('load', resolve, { once: true });
                    img.addEventListener('error', resolve, { once: true });
                })))
                : Promise.resolve();
            const waitFonts = doc.fonts?.ready || Promise.resolve();

            Promise.all([waitImages, waitFonts]).then(() => {
                setTimeout(() => {
                    win?.focus();
                    win?.print();
                }, 50);
            });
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
