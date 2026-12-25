#!/usr/bin/env node
import fs from 'node:fs';
import path from 'node:path';
import { emitKeypressEvents } from 'node:readline';
import readline from 'node:readline/promises';
import { fileURLToPath } from 'node:url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);
const pkgRoot = path.resolve(__dirname, '..');
const srcRoot = path.join(pkgRoot, 'src');
const stylesRoot = path.join(pkgRoot, 'styles');
const soundsRoot = path.join(pkgRoot, 'sounds');

const COMPONENT_MAP = {
    accordion: ['components/Accordion.tsx', 'components/Badge.tsx'],
    alert: ['components/Alert.tsx', 'components/Button.tsx', 'components/Card.tsx', 'hooks/useDialogController.ts', 'lib/sound.ts'],
    avatar: ['components/Avatar.tsx'],
    badge: ['components/Badge.tsx'],
    breadcrumb: ['components/Breadcrumb.tsx'],
    button: ['components/Button.tsx'],
    calendar: [
        'components/Calendar.tsx',
        'components/Button.tsx',
        'components/Empty.tsx',
        'components/Input.tsx',
        'components/Modal.tsx',
        'hooks/useDialogController.ts',
        'lib/calendar-engine.ts',
    ],
    card: ['components/Card.tsx', 'components/Empty.tsx'],
    chat: [
        'components/Chat.tsx',
        'components/Avatar.tsx',
        'components/Badge.tsx',
        'components/Empty.tsx',
        'components/Image.tsx',
        'hooks/useDialogController.ts',
    ],
    'chat-bubble': [
        'components/Chat.tsx',
        'components/Avatar.tsx',
        'components/Badge.tsx',
        'components/Empty.tsx',
        'components/Image.tsx',
        'hooks/useDialogController.ts',
    ],
    'chat-confirm': ['components/ChatConfirm.tsx', 'components/Button.tsx', 'components/Empty.tsx'],
    chart: ['components/Chart.tsx', 'components/Empty.tsx', 'lib/chart-theme.ts'],
    checkbox: ['components/Checkbox.tsx', 'components/ChoiceGroup.tsx', 'components/Field.tsx', 'components/Form.tsx'],
    'choice-group': ['components/ChoiceGroup.tsx', 'components/Checkbox.tsx', 'components/Field.tsx', 'components/Form.tsx'],
    clipboard: ['components/Clipboard.tsx', 'components/Button.tsx', 'components/Field.tsx', 'components/Toast.tsx', 'lib/sound.ts'],
    context: ['components/ContextMenu.tsx', 'components/Dropdown.tsx', 'hooks/useFloatingPosition.ts'],
    datatable: [
        'components/DataTable.tsx',
        'components/datatable/types.ts',
        'components/datatable/query-engine.ts',
        'components/datatable/useShiftDragRowSelection.ts',
        'components/datatable/DataTableToolbar.tsx',
        'components/datatable/DataTableBulkDock.tsx',
        'components/datatable/DataTableCellEditor.tsx',
        'components/datatable/DataTablePagination.tsx',
        'components/datatable/DataTableSkeleton.tsx',
        'components/Alert.tsx',
        'components/Button.tsx',
        'components/Card.tsx',
        'components/Checkbox.tsx',
        'components/ChoiceGroup.tsx',
        'components/DateTime.tsx',
        'components/Dropdown.tsx',
        'components/Editable.tsx',
        'components/Empty.tsx',
        'components/Field.tsx',
        'components/Form.tsx',
        'components/Input.tsx',
        'components/Modal.tsx',
        'components/Select.tsx',
        'components/Toast.tsx',
        'hooks/useDialogController.ts',
        'hooks/useFloatingPosition.ts',
        'hooks/useVibeShortcut.ts',
        'lib/cn.ts',
        'lib/sound.ts',
    ],
    'date-time': ['components/DateTime.tsx', 'components/Field.tsx', 'components/Form.tsx', 'components/Input.tsx', 'hooks/useFloatingPosition.ts'],
    dropdown: ['components/Dropdown.tsx', 'hooks/useFloatingPosition.ts'],
    popover: ['components/Popover.tsx'],
    tooltip: ['components/Tooltip.tsx'],
    list: ['components/List.tsx'],
    'dynamic-form': ['components/DynamicForm.tsx', 'components/Button.tsx', 'components/Empty.tsx', 'components/Field.tsx', 'components/Form.tsx', 'components/Input.tsx'],
    editable: [
        'components/Editable.tsx',
        'components/Button.tsx',
        'components/DateTime.tsx',
        'components/Select.tsx',
        'components/Toast.tsx',
        'components/Field.tsx',
        'components/Form.tsx',
        'components/Input.tsx',
        'hooks/useFloatingPosition.ts',
        'lib/sound.ts',
    ],
    editor: ['components/Editor.tsx', 'components/Field.tsx', 'components/Form.tsx'],
    'document-editor': ['components/DocumentEditor.tsx'],
    empty: ['components/Empty.tsx'],
    field: ['components/Field.tsx'],
    filepond: ['components/Filepond.tsx', 'components/Field.tsx', 'components/Form.tsx'],
    form: ['components/Form.tsx'],
    'vibe-form': ['components/Form.tsx'],
    grid: ['components/Grid.tsx', 'components/Button.tsx', 'components/Empty.tsx'],
    'grid-list': ['components/GridList.tsx', 'components/Badge.tsx', 'components/Button.tsx', 'components/Card.tsx', 'components/Empty.tsx'],
    header: ['components/Header.tsx'],
    highlight: ['components/Highlight.tsx'],
    image: ['components/Image.tsx', 'hooks/useDialogController.ts'],
    input: ['components/Input.tsx', 'components/Field.tsx', 'components/Form.tsx'],
    'input-currency': ['components/InputCurrency.tsx', 'components/Input.tsx', 'components/Field.tsx', 'components/Form.tsx', 'lib/number-format.ts'],
    'input-file': ['components/InputFile.tsx', 'components/Field.tsx', 'components/Form.tsx', 'components/Input.tsx'],
    'input-generate': ['components/InputGenerate.tsx', 'components/Field.tsx', 'components/Form.tsx', 'components/Input.tsx'],
    'input-multiple': ['components/InputMultiple.tsx', 'components/Field.tsx', 'components/Form.tsx', 'components/Input.tsx'],
    'input-tags': ['components/InputMultiple.tsx', 'components/Field.tsx', 'components/Form.tsx', 'components/Input.tsx'],
    'input-number': ['components/InputNumber.tsx', 'components/Input.tsx', 'components/Field.tsx', 'components/Form.tsx', 'lib/number-format.ts'],
    'input-otp': ['components/InputOtp.tsx', 'components/Field.tsx', 'components/Form.tsx', 'components/Input.tsx'],
    'input-phone': ['components/InputPhone.tsx', 'components/Field.tsx', 'components/Form.tsx', 'components/Input.tsx'],
    'input-quantity': ['components/InputQuantity.tsx', 'components/Field.tsx', 'components/Form.tsx', 'components/Input.tsx'],
    layouts: [
        'layouts/SidebarLayout.tsx',
        'layouts/SidebarClassicLayout.tsx',
        'layouts/TopbarLayout.tsx',
        'components/Button.tsx',
        'components/Nav.tsx',
        'components/Sheet.tsx',
        'hooks/useDialogController.ts',
        'hooks/useResizableSize.ts',
        'hooks/useVibeTheme.ts',
    ],
    modal: ['components/Modal.tsx', 'components/Button.tsx', 'hooks/useDialogController.ts', 'lib/motion.ts'],
    motion: ['lib/motion.ts', 'hooks/useVibeMotion.ts'],
    nav: ['components/Nav.tsx'],
    pagination: ['components/Pagination.tsx', 'components/Button.tsx'],
    preview: ['components/Preview.tsx', 'components/Button.tsx', 'components/Highlight.tsx'],
    qrcode: ['components/QrCode.tsx', 'components/Button.tsx', 'lib/qrcode-engine.ts'],
    radio: ['components/Radio.tsx', 'components/Checkbox.tsx', 'components/ChoiceGroup.tsx', 'components/Field.tsx', 'components/Form.tsx'],
    range: ['components/Range.tsx', 'components/Field.tsx', 'components/Form.tsx', 'components/Checkbox.tsx', 'components/ChoiceGroup.tsx'],
    select: ['components/Select.tsx', 'components/Field.tsx', 'components/Form.tsx', 'components/Input.tsx', 'hooks/useFloatingPosition.ts'],
    'select-remote': ['components/SelectRemote.tsx', 'components/Select.tsx', 'components/Field.tsx', 'components/Form.tsx', 'components/Input.tsx', 'hooks/useFloatingPosition.ts'],
    seo: ['components/Seo.tsx'],
    separator: ['components/Separator.tsx'],
    sheet: ['components/Sheet.tsx', 'components/Button.tsx', 'hooks/useDialogController.ts', 'hooks/useResizableSize.ts'],
    shortcut: ['components/ShortcutModal.tsx', 'components/Modal.tsx', 'components/Button.tsx', 'hooks/useDialogController.ts', 'hooks/useVibeShortcut.ts'],
    'shortcut-modal': ['components/ShortcutModal.tsx', 'components/Modal.tsx', 'components/Button.tsx', 'hooks/useDialogController.ts', 'hooks/useVibeShortcut.ts'],
    show: ['components/Show.tsx', 'components/Badge.tsx', 'components/Button.tsx', 'components/Modal.tsx', 'components/Sheet.tsx', 'components/Skeleton.tsx', 'hooks/useDialogController.ts', 'hooks/useResizableSize.ts'],
    skeleton: ['components/Skeleton.tsx'],
    slider: ['components/Slider.tsx'],
    stat: ['components/Stat.tsx'],
    stepper: ['components/Stepper.tsx', 'components/Button.tsx'],
    swipe: ['components/Swipe.tsx'],
    'button-swipe': ['components/Swipe.tsx'],
    switch: ['components/Switch.tsx', 'components/Checkbox.tsx', 'components/ChoiceGroup.tsx', 'components/Field.tsx', 'components/Form.tsx'],
    table: ['components/Table.tsx', 'components/Alert.tsx', 'components/Button.tsx', 'components/Card.tsx', 'components/Empty.tsx', 'components/Modal.tsx', 'components/datatable/useShiftDragRowSelection.ts', 'hooks/useDialogController.ts', 'lib/sound.ts'],
    tabs: ['components/Tabs.tsx', 'components/Badge.tsx'],
    textarea: ['components/Textarea.tsx', 'components/Field.tsx', 'components/Form.tsx', 'components/Input.tsx'],
    'textarea-prompt': ['components/TextareaPrompt.tsx', 'components/Field.tsx', 'components/Form.tsx', 'components/Input.tsx'],
    theming: ['hooks/useVibeTheme.ts'],
    toast: ['components/Toast.tsx', 'lib/sound.ts'],
    toc: ['components/Toc.tsx'],
    todo: ['components/Todo.tsx', 'components/Button.tsx', 'components/Empty.tsx'],
};

const LAYOUT_STYLES = ['sidebar', 'sidebar-classic', 'topbar'];
const ROUTER_ADAPTERS = ['inertia', 'react-router', 'nextjs', 'none'];
const PAGE_TYPES = ['standard', 'list', 'form', 'blank'];

const USE_COLOR = Boolean(process.stdout.isTTY && !process.env.NO_COLOR);
const ANSI = {
    reset: USE_COLOR ? '\x1b[0m' : '',
    bold: USE_COLOR ? '\x1b[1m' : '',
    dim: USE_COLOR ? '\x1b[2m' : '',
    cyan: USE_COLOR ? '\x1b[36m' : '',
    gray: USE_COLOR ? '\x1b[90m' : '',
    white: USE_COLOR ? '\x1b[97m' : '',
    green: USE_COLOR ? '\x1b[32m' : '',
    yellow: USE_COLOR ? '\x1b[33m' : '',
    hideCursor: USE_COLOR ? '\x1b[?25l' : '',
    showCursor: USE_COLOR ? '\x1b[?25h' : '',
};

function paint(code, text) {
    return code ? `${code}${text}${ANSI.reset}` : text;
}

const CLI_ACTIONS = [
    {
        key: 'install',
        label: 'Install & configure Vibe UI styles and audio assets',
        desc: 'Auto-configure @teknovate/vibeui/styles.css in CSS entry & copy audio assets',
    },
    {
        key: 'layout',
        label: 'Generate a layout shell (Sidebar / Classic / Topbar)',
        desc: 'Generate a reusable layout shell (Sidebar / Classic / Topbar) + Index page',
    },
    {
        key: 'page',
        label: 'Generate a new page inside a layout',
        desc: 'Generate a React page (standard, list, form, blank) & append nav link',
    },
    {
        key: 'add',
        label: 'Copy editable TSX component source files (add)',
        desc: 'Copy editable TSX component source files locally (npx vibe add button modal)',
    },
    {
        key: 'init',
        label: 'Copy local Vibe CSS stylesheets & cn.ts helper (init)',
        desc: 'Copy local Vibe CSS stylesheets & cn.ts helper into your workspace',
    },
    {
        key: 'list',
        label: 'List all available component & layout slugs',
        desc: 'List all available component & layout slugs',
    },
    {
        key: 'exit',
        label: 'Exit console',
        desc: 'Exit',
    },
];

function parseArgs(argv) {
    const positional = [];
    let dir = 'resources/js/components/vibe';
    let dirProvided = false;
    let stylesDir = 'resources/css/vibe';
    let stylesDirProvided = false;
    let publicDir = 'public';
    let css = null;
    let style = null;
    let router = null;
    let type = null;
    let force = false;
    let help = false;

    for (let i = 0; i < argv.length; i++) {
        const arg = argv[i];
        if (arg === '--dir' && argv[i + 1]) {
            dir = argv[++i];
            dirProvided = true;
        } else if (arg === '--styles-dir' && argv[i + 1]) {
            stylesDir = argv[++i];
            stylesDirProvided = true;
        } else if (arg === '--public-dir' && argv[i + 1]) {
            publicDir = argv[++i];
        } else if (arg === '--css' && argv[i + 1]) {
            css = argv[++i];
        } else if (arg === '--style' && argv[i + 1]) {
            style = argv[++i];
        } else if (arg === '--router' && argv[i + 1]) {
            router = argv[++i];
        } else if (arg === '--type' && argv[i + 1]) {
            type = argv[++i];
        } else if (arg === '--force' || arg === '-f') {
            force = true;
        } else if (arg === '--help' || arg === '-h') {
            help = true;
        } else if (!arg.startsWith('-')) {
            positional.push(arg);
        }
    }

    return {
        command: positional[0] ?? '',
        targets: positional.slice(1),
        dir,
        dirProvided,
        stylesDir,
        stylesDirProvided,
        publicDir,
        css,
        style,
        router,
        type,
        force,
        help,
    };
}

function toSlug(raw) {
    return String(raw || '')
        .trim()
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');
}

function toPascal(slug) {
    return toSlug(slug)
        .split('-')
        .filter(Boolean)
        .map((part) => part.charAt(0).toUpperCase() + part.slice(1))
        .join('');
}

function toTitle(slug) {
    return toSlug(slug)
        .split('-')
        .filter(Boolean)
        .map((part) => part.charAt(0).toUpperCase() + part.slice(1))
        .join(' ');
}

function detectBaseSrcDir(cwd, opts) {
    if (opts.dirProvided) {
        return path.resolve(cwd, opts.dir);
    }
    if (fs.existsSync(path.join(cwd, 'resources/js'))) {
        return path.join(cwd, 'resources/js');
    }
    if (fs.existsSync(path.join(cwd, 'src'))) {
        return path.join(cwd, 'src');
    }
    if (fs.existsSync(path.join(cwd, 'app'))) {
        return path.join(cwd, 'app');
    }
    return path.join(cwd, 'src');
}

function detectDefaultComponentsDir(cwd, opts) {
    if (opts.dirProvided) {
        return path.resolve(cwd, opts.dir);
    }
    if (fs.existsSync(path.join(cwd, 'resources/js'))) {
        return path.join(cwd, 'resources/js/components/vibe');
    }
    if (fs.existsSync(path.join(cwd, 'src'))) {
        return path.join(cwd, 'src/components/vibe');
    }
    if (fs.existsSync(path.join(cwd, 'app'))) {
        return path.join(cwd, 'components/vibe');
    }
    return path.join(cwd, 'src/components/vibe');
}

function detectDefaultStylesDir(cwd, opts) {
    if (opts.stylesDirProvided) {
        return path.resolve(cwd, opts.stylesDir);
    }
    if (fs.existsSync(path.join(cwd, 'resources/css'))) {
        return path.join(cwd, 'resources/css/vibe');
    }
    if (fs.existsSync(path.join(cwd, 'src/app'))) {
        return path.join(cwd, 'src/app/vibe');
    }
    if (fs.existsSync(path.join(cwd, 'src'))) {
        return path.join(cwd, 'src/styles/vibe');
    }
    if (fs.existsSync(path.join(cwd, 'app'))) {
        return path.join(cwd, 'app/vibe');
    }
    return path.join(cwd, 'src/styles/vibe');
}

function detectNextAppDir(cwd, opts) {
    if (opts.dirProvided) {
        return path.resolve(cwd, opts.dir);
    }
    if (fs.existsSync(path.join(cwd, 'src/app'))) {
        return path.join(cwd, 'src/app');
    }
    return path.join(cwd, 'app');
}

function detectRouterDefault(cwd) {
    try {
        const pkgPath = path.join(cwd, 'package.json');
        if (fs.existsSync(pkgPath)) {
            const pkg = JSON.parse(fs.readFileSync(pkgPath, 'utf8'));
            const deps = { ...(pkg.dependencies || {}), ...(pkg.devDependencies || {}) };
            if (deps['@inertiajs/react']) return 'inertia';
            if (deps.next) return 'nextjs';
            if (deps['react-router-dom'] || deps['react-router']) return 'react-router';
        }
    } catch {
        // Fallback safely
    }
    return 'none';
}

function writeTargetFile(cwd, targetPath, content, force) {
    if (fs.existsSync(targetPath) && !force) {
        console.log(`skip   ${path.relative(cwd, targetPath)} (exists; pass --force to overwrite)`);
        return false;
    }
    fs.mkdirSync(path.dirname(targetPath), { recursive: true });
    fs.writeFileSync(targetPath, content);
    console.log(`write  ${path.relative(cwd, targetPath)}`);
    return true;
}

function copySoundsIfAvailable(publicDir, force, cwd) {
    if (!fs.existsSync(soundsRoot)) return;
    const destSounds = path.join(publicDir, 'vibe', 'sounds');
    for (const fileName of fs.readdirSync(soundsRoot)) {
        copyIfNeeded(path.join(soundsRoot, fileName), path.join(destSounds, fileName), force, cwd);
    }
}

function copyIfNeeded(from, to, force, cwd = process.cwd()) {
    if (!fs.existsSync(from)) {
        return false;
    }
    if (fs.existsSync(to) && !force) {
        console.log(`skip   ${path.relative(cwd, to)} (exists; pass --force to overwrite)`);
        return false;
    }
    fs.mkdirSync(path.dirname(to), { recursive: true });
    fs.copyFileSync(from, to);
    console.log(`write  ${path.relative(cwd, to)}`);
    return true;
}

function runInit(stylesDir, destDir, publicDir, force, cwd) {
    copyIfNeeded(path.join(srcRoot, 'lib', 'cn.ts'), path.join(destDir, 'lib', 'cn.ts'), force, cwd);
    const relativeComponentsSource = (path.relative(stylesDir, destDir) || '.')
        .split(path.sep)
        .join('/')
        .replace(/\/+$/, '');
    for (const cssFile of fs.readdirSync(stylesRoot)) {
        if (!cssFile.endsWith('.css')) {
            continue;
        }
        const from = path.join(stylesRoot, cssFile);
        const to = path.join(stylesDir, cssFile);
        if (cssFile !== 'index.css') {
            copyIfNeeded(from, to, force, cwd);
            continue;
        }
        if (fs.existsSync(to) && !force) {
            console.log(`skip   ${path.relative(cwd, to)} (exists; pass --force to overwrite)`);
            continue;
        }
        const raw = fs.readFileSync(from, 'utf8');
        const rewritten = raw.replace('@source "../src/**/*.tsx";', `@source "${relativeComponentsSource}/**/*.tsx";`);
        fs.mkdirSync(path.dirname(to), { recursive: true });
        fs.writeFileSync(to, rewritten);
        console.log(`write  ${path.relative(cwd, to)}`);
    }
    const stylesLayoutsDir = path.join(stylesRoot, 'layouts');
    if (fs.existsSync(stylesLayoutsDir)) {
        for (const layoutCss of fs.readdirSync(stylesLayoutsDir)) {
            if (!layoutCss.endsWith('.css')) continue;
            copyIfNeeded(
                path.join(stylesLayoutsDir, layoutCss),
                path.join(stylesDir, 'layouts', layoutCss),
                force,
                cwd,
            );
        }
    }
    copySoundsIfAvailable(publicDir, force, cwd);
    console.log('\nNext: import Vibe tokens in resources/css/app.css (or src/index.css):\n  @import "./vibe/index.css";');
}

function resolveRelativeImport(fromRelFile, specifier) {
    const normalized = path.posix.normalize(path.posix.join(path.posix.dirname(fromRelFile), specifier));
    const candidates = [normalized, `${normalized}.ts`, `${normalized}.tsx`, `${normalized}/index.ts`, `${normalized}/index.tsx`];
    return candidates.find((candidate) => fs.existsSync(path.join(srcRoot, candidate)) && fs.statSync(path.join(srcRoot, candidate)).isFile()) ?? null;
}

function collectTransitiveFiles(initialFiles) {
    const resolved = new Set(initialFiles);
    const queue = [...resolved];
    const importRe = /(?:from|import)\s+['"](\.[^'"]+)['"]|import\(\s*['"](\.[^'"]+)['"]\s*\)/g;

    const addFileWithSiblingTypes = (relFile) => {
        if (!relFile) return;
        if (!resolved.has(relFile)) {
            resolved.add(relFile);
            queue.push(relFile);
        }
        if (relFile.endsWith('.js')) {
            const dtsRel = relFile.replace(/\.js$/, '.d.ts');
            if (fs.existsSync(path.join(srcRoot, dtsRel)) && !resolved.has(dtsRel)) {
                resolved.add(dtsRel);
            }
        }
    };

    for (const initial of [...resolved]) {
        if (initial.endsWith('.js')) {
            addFileWithSiblingTypes(initial);
        }
    }

    while (queue.length > 0) {
        const rel = queue.shift();
        const abs = path.join(srcRoot, rel);
        if (!fs.existsSync(abs) || fs.statSync(abs).isDirectory()) continue;

        const source = fs.readFileSync(abs, 'utf8');
        for (const match of source.matchAll(importRe)) {
            const specifier = match[1] ?? match[2];
            const target = specifier ? resolveRelativeImport(rel, specifier) : null;
            if (target) {
                addFileWithSiblingTypes(target);
            }
        }
    }

    return resolved;
}

function runAdd(targets, destDir, publicDir, force, cwd) {
    if (targets.length === 0) {
        console.error('Specify at least one component or "all". Available:', Object.keys(COMPONENT_MAP).join(', '));
        process.exit(1);
    }

    const keys = targets.includes('all') ? Object.keys(COMPONENT_MAP) : targets;
    const requested = new Set(['lib/cn.ts']);

    for (const key of keys) {
        const mapped = COMPONENT_MAP[key.toLowerCase()];
        if (!mapped) {
            console.error(`Unknown component "${key}". Available: ${Object.keys(COMPONENT_MAP).join(', ')}`);
            process.exit(1);
        }
        mapped.forEach((f) => requested.add(f));
    }

    const files = collectTransitiveFiles(requested);

    if (targets.includes('all')) {
        files.add('index.ts');
    }

    for (const rel of files) {
        copyIfNeeded(path.join(srcRoot, rel), path.join(destDir, rel), force, cwd);
    }
    if (files.has('lib/sound.ts')) {
        copySoundsIfAvailable(publicDir, force, cwd);
    }
}

function runInstall(cwd, opts) {
    const cssCandidates = opts.css
        ? [opts.css]
        : ['resources/css/app.css', 'src/index.css', 'src/app.css', 'app/globals.css', 'src/app/globals.css'];

    const targetCssRel = cssCandidates.find((rel) => fs.existsSync(path.join(cwd, rel)));
    if (targetCssRel) {
        const cssAbs = path.join(cwd, targetCssRel);
        const rawCss = fs.readFileSync(cssAbs, 'utf8');
        if (rawCss.includes('@teknovate/vibeui/styles.css') || rawCss.includes('./vibe/index.css')) {
            console.log(`skip   ${targetCssRel} (Vibe UI styles already imported)`);
        } else {
            const importLine = '@import "@teknovate/vibeui/styles.css";';
            const updatedCss = /@import\s+["']tailwindcss["'];?/.test(rawCss)
                ? rawCss.replace(/(@import\s+["']tailwindcss["'];?)/, `$1\n${importLine}`)
                : `${importLine}\n${rawCss}`;
            fs.writeFileSync(cssAbs, updatedCss);
            console.log(`update ${targetCssRel} (added @teknovate/vibeui/styles.css)`);
        }
    } else {
        console.log('warn   No entry CSS found (tried resources/css/app.css, src/index.css, app/globals.css). Pass --css <path> or add:\n       @import "@teknovate/vibeui/styles.css";');
    }

    const publicAbs = path.resolve(cwd, opts.publicDir);
    if (fs.existsSync(publicAbs) || opts.force) {
        copySoundsIfAvailable(publicAbs, opts.force, cwd);
    }

    const entryCandidates = ['resources/js/app.tsx', 'src/main.tsx', 'src/App.tsx', 'app/layout.tsx', 'src/app/layout.tsx'];
    const foundEntry = entryCandidates.find((rel) => fs.existsSync(path.join(cwd, rel)));
    const hasProviders = foundEntry ? fs.readFileSync(path.join(cwd, foundEntry), 'utf8').includes('ToastProvider') : false;

    console.log('\nVibe UI React setup check complete.');
    if (!hasProviders) {
        console.log(`\nNext step 1 · Wrap your app root (${foundEntry || 'src/main.tsx'}) with providers:\n  import { AlertProvider, ToastProvider } from '@teknovate/vibeui';\n  <ToastProvider position="bottom-right"><AlertProvider>{app}</AlertProvider></ToastProvider>`);
    }
    console.log('\nNext step 2 · Scaffold a layout shell & first page:\n  npx vibe layout admin --style=sidebar');
}

function buildLayoutTemplate(layoutName, style, router) {
    const slug = toSlug(layoutName);
    const pascal = toPascal(slug);
    const title = toTitle(slug);
    const initial = title.charAt(0).toUpperCase() || 'V';
    const layoutCompName = `${pascal}Layout`;

    const componentName =
        style === 'topbar'
            ? 'TopbarLayout'
            : style === 'sidebar-classic'
              ? 'SidebarClassicLayout'
              : 'SidebarLayout';

    const brandMiniMarkup = `<span className="flex size-7 shrink-0 items-center justify-center rounded-lg bg-primary text-primary-foreground text-xs font-bold">${initial}</span>`;
    const brandMarkup = `<div className="flex items-center gap-2.5 min-w-0">\n        <span className="flex size-7 shrink-0 items-center justify-center rounded-lg bg-primary text-primary-foreground text-xs font-bold">${initial}</span>\n        <span className="font-bold text-base tracking-tight text-foreground truncate">${title}</span>\n      </div>`;
    const overviewIcon = `<svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true"><path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5.5v-6h-5v6H4a1 1 0 0 1-1-1z" /></svg>`;

    if (router === 'nextjs') {
        const nextLayoutProps =
            style === 'topbar'
                ? `sticky\n      brand={${brandMarkup}}\n      groups={groups}`
                : `${style === 'sidebar-classic' ? 'shell="flush"\n      navVariant="line"' : 'shell="inset"'}\n      collapsible\n      behavior="minify"\n      persist\n      sidebarId="${slug}-sidebar"\n      brand={${brandMarkup}}\n      brandMini={${brandMiniMarkup}}\n      groups={groups}\n      headerStart={<span className="text-sm font-semibold text-foreground truncate">${title}</span>}\n      sidebarFooter={<div className="px-4 minified:hidden text-xs text-muted-foreground">${title} Workspace</div>}`;

        return `'use client';

import * as React from 'react';
import Link from 'next/link';
import { usePathname } from 'next/navigation';
import { ${componentName}, type VibeNavGroup } from '@teknovate/vibeui';

export default function ${layoutCompName}({ children }: { children: React.ReactNode }) {
  const currentPath = usePathname() || '/${slug}';
  const groups: VibeNavGroup[] = [
    {
      label: '${title}',
      items: [
        { label: 'Overview', href: '/${slug}', active: currentPath === '/${slug}', icon: ${overviewIcon} },
        // vibe:nav-items
      ],
    },
  ];

  return (
    <${componentName}
      ${nextLayoutProps}
      renderLink={(item, className, content) => (
        <Link href={item.href} aria-current={item.active ? 'page' : undefined} className={className}>
          {content ?? item.label}
        </Link>
      )}
    >
      {children}
    </${componentName}>
  );
}
`;
    }

    const routerImport =
        router === 'inertia'
            ? "import { Link } from '@inertiajs/react';\n"
            : router === 'react-router'
              ? "import { Link } from 'react-router-dom';\n"
              : '';

    const renderLinkProp =
        router === 'inertia'
            ? `\n      renderLink={(item, className, content) => (\n        <Link href={item.href} aria-current={item.active ? 'page' : undefined} className={className}>\n          {content ?? item.label}\n        </Link>\n      )}`
            : router === 'react-router'
              ? `\n      renderLink={(item, className, content) => (\n        <Link to={item.href} aria-current={item.active ? 'page' : undefined} className={className}>\n          {content ?? item.label}\n        </Link>\n      )}`
              : '';

    const layoutProps =
        style === 'topbar'
            ? `sticky\n      brand={${brandMarkup}}\n      groups={groups}\n      headerStart={headerStart}\n      actions={headerActions}`
            : `${style === 'sidebar-classic' ? 'shell="flush"\n      navVariant="line"' : 'shell="inset"'}\n      collapsible\n      behavior="minify"\n      persist\n      sidebarId="${slug}-sidebar"\n      brand={${brandMarkup}}\n      brandMini={${brandMiniMarkup}}\n      groups={groups}\n      headerStart={headerStart ?? <span className="text-sm font-semibold text-foreground truncate">${title}</span>}\n      headerActions={headerActions}\n      sidebarFooter={<div className="px-4 minified:hidden text-xs text-muted-foreground">${title} Workspace</div>}`;

    return `import * as React from 'react';
import { ${componentName}, type VibeNavGroup } from '@teknovate/vibeui';
${routerImport}
export interface ${layoutCompName}Props {
  currentPath?: string;
  title?: string;
  headerStart?: React.ReactNode;
  headerActions?: React.ReactNode;
  children: React.ReactNode;
}

export function ${layoutCompName}({
  currentPath = '/${slug}',
  title = '${title}',
  headerStart,
  headerActions,
  children,
}: ${layoutCompName}Props) {
  const groups: VibeNavGroup[] = [
    {
      label: '${title}',
      items: [
        { label: 'Overview', href: '/${slug}', active: currentPath === '/${slug}', icon: ${overviewIcon} },
        // vibe:nav-items
      ],
    },
  ];

  return (
    <${componentName}
      ${layoutProps}${renderLinkProp}
    >
      {children}
    </${componentName}>
  );
}
`;
}

function buildPageTemplate(layoutSlug, pageSlug, type, isNextJs) {
    const layoutPascal = toPascal(layoutSlug);
    const layoutCompName = `${layoutPascal}Layout`;
    const isIndex = pageSlug === 'index';
    const pageTitle = isIndex ? `${toTitle(layoutSlug)} Overview` : toTitle(pageSlug);
    const pageCompName = isIndex ? `${layoutPascal}IndexPage` : `${toPascal(pageSlug)}Page`;
    const routePath = isIndex ? `/${layoutSlug}` : `/${layoutSlug}/${pageSlug}`;
    const useClient = isNextJs ? "'use client';\n\n" : '';
    const layoutImport = isNextJs ? '' : `\nimport { ${layoutCompName} } from '../../layouts/${layoutCompName}';`;
    const wrapPage = (inner, headerActionsExpr = null) => {
        if (isNextJs) {
            return inner;
        }
        const actionsAttr = headerActionsExpr
            ? `\n      headerActions={\n        ${headerActionsExpr}\n      }\n    `
            : ' ';
        const openTag = headerActionsExpr
            ? `<${layoutCompName}\n      currentPath="${routePath}"\n      title="${pageTitle}"${actionsAttr}>`
            : `<${layoutCompName} currentPath="${routePath}" title="${pageTitle}">`;
        const indented = inner
            .split('\n')
            .map((line) => (line ? `  ${line}` : line))
            .join('\n');
        return `${openTag}\n${indented}\n    </${layoutCompName}>`;
    };

    if (type === 'list') {
        const headerBtn = `<Button variant="primary" onClick={() => setOpenCreate(true)}>\n          New ${toTitle(pageSlug)}\n        </Button>`;
        const nextHeaderBar = isNextJs
            ? `\n        <div className="flex items-center justify-between gap-3">\n          <h1 className="text-xl font-semibold tracking-tight">${pageTitle}</h1>\n          <Button variant="primary" onClick={() => setOpenCreate(true)}>\n            New ${toTitle(pageSlug)}\n          </Button>\n        </div>\n`
            : '';
        const listBody = `    <div className="space-y-5">${nextHeaderBar}
      <Table>
        <TableHeader>
          <TableRow>
            <TableHead>ID</TableHead>
            <TableHead>Name</TableHead>
            <TableHead>Status</TableHead>
          </TableRow>
        </TableHeader>
        <TableBody>
          <TableRow>
            <TableCell variant="strong">#001</TableCell>
            <TableCell>Sample ${pageTitle}</TableCell>
            <TableCell><Badge variant="success">Active</Badge></TableCell>
          </TableRow>
        </TableBody>
      </Table>

      <TablePagination page={page} totalPages={1} onPageChange={setPage} totalItems={1} />

      <Modal
        open={openCreate}
        onOpenChange={setOpenCreate}
        title="New ${pageTitle}"
        description="Create a new entry."
      >
        <form onSubmit={handleCreate} className="space-y-4">
          <Input
            label="Name"
            value={itemName}
            onChange={(e) => setItemName(e.currentTarget.value)}
            required
          />
          <div className="flex justify-end gap-2">
            <Button type="button" variant="secondary" onClick={() => setOpenCreate(false)}>
              Cancel
            </Button>
            <Button type="submit" variant="primary">Save</Button>
          </div>
        </form>
      </Modal>
    </div>`;

        return `${useClient}import * as React from 'react';
import {
  Badge,
  Button,
  Input,
  Modal,
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TablePagination,
  TableRow,
  useVibeToast,
} from '@teknovate/vibeui';${layoutImport}

export default function ${pageCompName}() {
  const toast = useVibeToast();
  const [page, setPage] = React.useState(1);
  const [openCreate, setOpenCreate] = React.useState(false);
  const [itemName, setItemName] = React.useState('');

  const handleCreate = (e: React.FormEvent) => {
    e.preventDefault();
    toast.success(\`Created \${itemName || '${pageTitle}'}\`);
    setItemName('');
    setOpenCreate(false);
  };

  return (
    ${wrapPage(listBody, headerBtn).trimStart()}
  );
}
`;
    }

    if (type === 'form') {
        const formBody = `    <VibeForm errors={errors} processing={processing} onSubmit={handleSubmit} className="space-y-6">
      <FormSection title="${pageTitle}" description="Update configuration fields below.">
        <Input
          name="name"
          label="Title"
          value={name}
          onChange={(e) => setName(e.currentTarget.value)}
          error={normalizeInertiaError(errors, 'name')}
          required
        />
        <Select
          label="Status"
          value={status}
          onValueChange={(v) => setStatus(String(v))}
          options={[
            { value: 'active', label: 'Active' },
            { value: 'draft', label: 'Draft' },
          ]}
        />
      </FormSection>

      <FormActions>
        <Button type="button" variant="secondary" onClick={() => setName('')}>
          Reset
        </Button>
        <Button type="submit" variant="primary" loading={processing}>
          Save Changes
        </Button>
      </FormActions>
    </VibeForm>`;

        return `${useClient}import * as React from 'react';
import {
  Button,
  FormActions,
  FormSection,
  Input,
  Select,
  VibeForm,
  normalizeInertiaError,
  useVibeToast,
} from '@teknovate/vibeui';${layoutImport}

export default function ${pageCompName}() {
  const toast = useVibeToast();
  const [name, setName] = React.useState('');
  const [status, setStatus] = React.useState('active');
  const [errors, setErrors] = React.useState<Record<string, string | string[]>>({});
  const [processing, setProcessing] = React.useState(false);

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (!name.trim()) {
      setErrors({ name: 'Name is required.' });
      return;
    }
    setErrors({});
    setProcessing(true);
    setTimeout(() => {
      setProcessing(false);
      toast.success('${pageTitle} saved.');
    }, 250);
  };

  return (
    ${wrapPage(formBody).trimStart()}
  );
}
`;
    }

    if (type === 'blank') {
        const blankBody = `    <Card>
      <CardHeader>
        <CardTitle>${pageTitle}</CardTitle>
        <CardDescription>Blank starter view inside ${layoutCompName}.</CardDescription>
      </CardHeader>
      <CardContent className="text-sm text-muted-foreground">
        Start composing your page content here.
      </CardContent>
    </Card>`;

        return `${useClient}import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@teknovate/vibeui';${layoutImport}

export default function ${pageCompName}() {
  return (
    ${wrapPage(blankBody).trimStart()}
  );
}
`;
    }

    const standardBtn = `<Button variant="primary" href="${routePath}">\n          Refresh\n        </Button>`;
    const standardBody = `    <div className="space-y-6">
      <Breadcrumb
        items={[
          { label: '${toTitle(layoutSlug)}', href: '/${layoutSlug}' },
          { label: '${pageTitle}', current: true },
        ]}
        title="${pageTitle}"
      />

      <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <Stat label="Monthly Revenue" value="$24,800" change="+12.4%" trend="up" />
        <Stat label="Active Items" value="1,284" change="+38" trend="up" />
        <Stat label="Pending Tasks" value="9" change="-2" trend="down" />
      </div>

      <Card>
        <CardHeader>
          <CardTitle>${pageTitle}</CardTitle>
          <CardDescription>Ready inside ${layoutCompName}.</CardDescription>
        </CardHeader>
        <CardContent className="text-sm text-muted-foreground">
          Run <code>npx vibe page ${layoutSlug} &lt;name&gt;</code> anytime to scaffold additional routes and nav items.
        </CardContent>
      </Card>
    </div>`;

    return `${useClient}import {
  Breadcrumb,${isNextJs ? '' : '\n  Button,'}
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
  Stat,
} from '@teknovate/vibeui';${layoutImport}

export default function ${pageCompName}() {
  return (
    ${wrapPage(standardBody, standardBtn).trimStart()}
  );
}
`;
}

async function promptBoxText(title, defaultValue = '') {
    console.log('');
    const hint = defaultValue ? ` ${paint(ANSI.dim, `[${defaultValue}]`)}` : '';
    console.log(` ${paint(ANSI.dim, '┌')} ${paint(ANSI.cyan, title)}${hint}`);
    const rl = readline.createInterface({ input: process.stdin, output: process.stdout });
    try {
        const answer = (await rl.question(` ${paint(ANSI.dim, '│')} `)).trim();
        console.log(` ${paint(ANSI.dim, '└')}`);
        return answer || defaultValue;
    } finally {
        rl.close();
    }
}

async function promptBoxSelect(title, options, { defaultValue, maxVisible = 5 } = {}) {
    if (options.length === 0) return null;

    const initialIdx = defaultValue !== undefined ? options.findIndex((o) => o.value === defaultValue) : 0;
    let activeIdx = Math.max(0, initialIdx);
    const visibleCount = Math.min(maxVisible, options.length);
    let scrollOffset = Math.max(0, Math.min(activeIdx, options.length - visibleCount));
    let renderedLines = 0;

    const maxLabel = Math.max(...options.map((o) => o.label.length), 0);
    const termCols = Math.max(40, (process.stdout.columns || 80) - 4);
    const boxWidth = Math.min(Math.max(maxLabel + 10, title.length + 8, 60), termCols);
    const labelWidth = Math.max(12, boxWidth - 8);
    const displayTitle = title.length > boxWidth - 5 ? `${title.slice(0, boxWidth - 6)}…` : title;
    const topDashes = Math.max(1, boxWidth - 4 - displayTitle.length);

    function syncScroll() {
        if (activeIdx < scrollOffset) {
            scrollOffset = activeIdx;
        } else if (activeIdx >= scrollOffset + visibleCount) {
            scrollOffset = activeIdx - visibleCount + 1;
        }
    }

    function render() {
        const lines = [];
        lines.push(` ${paint(ANSI.dim, '┌')} ${paint(ANSI.cyan, displayTitle)} ${paint(ANSI.dim, `${'─'.repeat(topDashes)}┐`)}`);

        const thumbRow = options.length > visibleCount
            ? Math.round((activeIdx / Math.max(1, options.length - 1)) * (visibleCount - 1))
            : -1;

        for (let i = 0; i < visibleCount; i++) {
            const optIdx = scrollOffset + i;
            const opt = options[optIdx];
            const rawLabel = opt.label.length > labelWidth
                ? `${opt.label.slice(0, labelWidth - 1)}…`
                : opt.label.padEnd(labelWidth, ' ');
            const rightChar = thumbRow === i ? paint(ANSI.cyan, '┃') : paint(ANSI.dim, '│');

            if (optIdx === activeIdx) {
                lines.push(` ${paint(ANSI.dim, '│')} ${paint(ANSI.cyan, '› ●')} ${paint(ANSI.bold + ANSI.white, rawLabel)} ${rightChar}`);
            } else {
                lines.push(` ${paint(ANSI.dim, '│')}   ${paint(ANSI.dim, '○')} ${paint(ANSI.dim, rawLabel)} ${rightChar}`);
            }
        }

        lines.push(` ${paint(ANSI.dim, `└${'─'.repeat(boxWidth - 2)}┘`)}`);

        if (renderedLines > 0) {
            process.stdout.write(`\x1b[${renderedLines}A\r\x1b[J`);
        }
        process.stdout.write(`${lines.join('\n')}\n`);
        renderedLines = lines.length;
    }

    console.log('');

    return new Promise((resolve) => {
        const emitSource = process.stdin;
        emitKeypressEvents(emitSource);
        const wasRaw = Boolean(emitSource.isRaw);
        if (typeof emitSource.setRawMode === 'function') {
            emitSource.setRawMode(true);
        }
        emitSource.resume();
        process.stdout.write(ANSI.hideCursor);

        const cleanup = () => {
            emitSource.off('keypress', onKeypress);
            if (typeof emitSource.setRawMode === 'function') {
                emitSource.setRawMode(wasRaw);
            }
            emitSource.pause();
            process.stdout.write(ANSI.showCursor);
        };

        const finish = (value, statusLabel, statusColor) => {
            cleanup();
            if (renderedLines > 0) {
                process.stdout.write(`\x1b[${renderedLines}A\r\x1b[J`);
            }
            process.stdout.write(
                [
                    ` ${paint(ANSI.dim, '┌')} ${paint(ANSI.cyan, displayTitle)}`,
                    ` ${paint(ANSI.dim, '│')} ${paint(statusColor, statusLabel)}`,
                    ` ${paint(ANSI.dim, '└')}`,
                ].join('\n') + '\n',
            );
            resolve(value);
        };

        const onKeypress = (str, key = {}) => {
            if ((key.ctrl && key.name === 'c') || key.name === 'escape') {
                finish(null, 'Cancelled', ANSI.yellow);
                return;
            }
            if (key.name === 'return' || key.name === 'enter') {
                const chosen = options[activeIdx];
                finish(chosen.value, chosen.label, ANSI.green);
                return;
            }
            if (key.name === 'up' || key.name === 'k') {
                activeIdx = (activeIdx - 1 + options.length) % options.length;
                syncScroll();
                render();
                return;
            }
            if (key.name === 'down' || key.name === 'j' || key.name === 'tab') {
                activeIdx = (activeIdx + 1) % options.length;
                syncScroll();
                render();
                return;
            }
            if (str && /^[1-9]$/.test(str)) {
                const targetIdx = Number.parseInt(str, 10) - 1;
                if (targetIdx < options.length) {
                    activeIdx = targetIdx;
                    syncScroll();
                    render();
                }
            }
        };

        emitSource.on('keypress', onKeypress);
        render();
    });
}

async function runLayout(cwd, opts, isInteractive = false) {
    const baseDir = detectBaseSrcDir(cwd, opts);
    let rawName = opts.targets[0] ?? '';
    let style = opts.style;
    let router = opts.router ?? detectRouterDefault(cwd);

    if (!rawName && isInteractive) {
        rawName = await promptBoxText('Layout panel name', 'admin');
    }
    const slug = toSlug(rawName);
    if (!slug) {
        console.error('Layout name is required. Example: npx vibe layout admin --style=sidebar');
        process.exit(1);
    }

    if (!style) {
        if (isInteractive) {
            style = await promptBoxSelect(
                'Select layout shell style',
                [
                    { value: 'sidebar', label: 'SidebarLayout (inset collapsible sidebar)' },
                    { value: 'sidebar-classic', label: 'SidebarClassicLayout (flush classic sidebar)' },
                    { value: 'topbar', label: 'TopbarLayout (sticky horizontal navigation)' },
                ],
                { defaultValue: 'sidebar' },
            );
            if (!style) return;
        } else {
            style = 'sidebar';
        }
    }
    if (!LAYOUT_STYLES.includes(style)) {
        console.error(`Invalid --style "${style}". Available: ${LAYOUT_STYLES.join(', ')}`);
        process.exit(1);
    }

    if (isInteractive && !opts.router) {
        const selectedRouter = await promptBoxSelect(
            'Select router adapter',
            [
                { value: 'inertia', label: 'Laravel + Inertia React (@inertiajs/react)' },
                { value: 'react-router', label: 'React Router (react-router-dom)' },
                { value: 'nextjs', label: 'Next.js App Router (next/link + use client)' },
                { value: 'none', label: 'Plain React / Standard anchors' },
            ],
            { defaultValue: router },
        );
        if (!selectedRouter) return;
        router = selectedRouter;
    }
    if (!ROUTER_ADAPTERS.includes(router)) {
        console.error(`Invalid --router "${router}". Available: ${ROUTER_ADAPTERS.join(', ')}`);
        process.exit(1);
    }

    const pascal = toPascal(slug);
    if (router === 'nextjs') {
        const appDir = detectNextAppDir(cwd, opts);
        const layoutFile = path.join(appDir, slug, 'layout.tsx');
        const indexPageFile = path.join(appDir, slug, 'page.tsx');

        writeTargetFile(cwd, layoutFile, buildLayoutTemplate(slug, style, router), opts.force);
        writeTargetFile(cwd, indexPageFile, buildPageTemplate(slug, 'index', 'standard', true), opts.force);
    } else {
        const layoutFile = path.join(baseDir, 'layouts', `${pascal}Layout.tsx`);
        const indexPageFile = path.join(baseDir, 'pages', slug, 'Index.tsx');

        writeTargetFile(cwd, layoutFile, buildLayoutTemplate(slug, style, router), opts.force);
        writeTargetFile(cwd, indexPageFile, buildPageTemplate(slug, 'index', 'standard', false), opts.force);
    }

    console.log(`\nNext: scaffold pages inside this layout:\n  npx vibe page ${slug} invoices --type=list`);
}

function appendNavItemToLayout(cwd, layoutFile, layoutSlug, pageSlug) {
    if (!fs.existsSync(layoutFile)) return false;
    const content = fs.readFileSync(layoutFile, 'utf8');
    const href = `/${layoutSlug}/${pageSlug}`;
    if (content.includes(`'${href}'`) || content.includes(`"${href}"`)) {
        return false;
    }
    const marker = '// vibe:nav-items';
    if (!content.includes(marker)) {
        return false;
    }
    const entry = `{ label: '${toTitle(pageSlug)}', href: '${href}', active: currentPath.startsWith('${href}') },\n        ${marker}`;
    fs.writeFileSync(layoutFile, content.replace(marker, entry));
    console.log(`update ${path.relative(cwd, layoutFile)} (added nav item ${href})`);
    return true;
}

function discoverLayouts(cwd, opts) {
    const baseDir = detectBaseSrcDir(cwd, opts);
    const nextAppDir = detectNextAppDir(cwd, opts);
    const found = new Set();

    if (fs.existsSync(nextAppDir)) {
        for (const entry of fs.readdirSync(nextAppDir, { withFileTypes: true })) {
            if (!entry.isDirectory()) continue;
            const candidate = path.join(nextAppDir, entry.name, 'layout.tsx');
            if (!fs.existsSync(candidate)) continue;
            const content = fs.readFileSync(candidate, 'utf8');
            if (content.includes('// vibe:nav-items') || content.includes('@teknovate/vibeui')) {
                found.add(toSlug(entry.name));
            }
        }
    }

    const layoutsDir = path.join(baseDir, 'layouts');
    if (fs.existsSync(layoutsDir)) {
        for (const file of fs.readdirSync(layoutsDir)) {
            if (file.endsWith('Layout.tsx')) {
                found.add(toSlug(file.replace(/Layout\.tsx$/, '')));
            }
        }
    }

    return [...found].filter(Boolean);
}

async function runPage(cwd, opts, isInteractive = false) {
    const baseDir = detectBaseSrcDir(cwd, opts);
    const nextAppDir = detectNextAppDir(cwd, opts);
    let rawLayout = opts.targets[0] ?? '';
    let rawName = opts.targets[1] ?? '';
    let type = opts.type;

    if (!rawLayout && isInteractive) {
        const discovered = discoverLayouts(cwd, opts);
        if (discovered.length > 0) {
            const picked = await promptBoxSelect(
                'Select target layout',
                [
                    ...discovered.map((l) => ({ value: l, label: `${toPascal(l)}Layout (${l})` })),
                    { value: '__custom__', label: 'Enter another layout name...' },
                ],
                { defaultValue: discovered[0] },
            );
            if (!picked) return;
            rawLayout = picked === '__custom__'
                ? await promptBoxText('Target layout name', 'admin')
                : picked;
        } else {
            rawLayout = await promptBoxText('Target layout name', 'admin');
        }
    }
    if (!rawName && isInteractive) {
        rawName = await promptBoxText('Page name', 'invoices');
    }

    const layoutSlug = toSlug(rawLayout);
    const pageSlug = toSlug(rawName);
    if (!layoutSlug || !pageSlug) {
        console.error('Layout and page name are required. Example: npx vibe page admin invoices --type=list');
        process.exit(1);
    }

    const nextLayoutFile = path.join(nextAppDir, layoutSlug, 'layout.tsx');
    const spaLayoutFile = path.join(baseDir, 'layouts', `${toPascal(layoutSlug)}Layout.tsx`);
    const isNextJs = fs.existsSync(nextLayoutFile);
    const layoutFile = isNextJs ? nextLayoutFile : spaLayoutFile;

    if (!fs.existsSync(layoutFile)) {
        console.error(`Layout "${toPascal(layoutSlug)}Layout" not found (checked ${path.relative(cwd, nextLayoutFile)} and ${path.relative(cwd, spaLayoutFile)}). Create one first with:\n  npx vibe layout ${layoutSlug}`);
        process.exit(1);
    }

    if (!type) {
        if (isInteractive) {
            type = await promptBoxSelect(
                'Select page template',
                [
                    { value: 'standard', label: 'Standard (Breadcrumb + KPI stats + Card)' },
                    { value: 'list', label: 'List (Searchable DataTable + Add modal)' },
                    { value: 'form', label: 'Form (VibeForm + FormSection + validation)' },
                    { value: 'blank', label: 'Blank (Minimal Card starter)' },
                ],
                { defaultValue: 'standard' },
            );
            if (!type) return;
        } else {
            type = 'standard';
        }
    }
    if (!PAGE_TYPES.includes(type)) {
        console.error(`Invalid --type "${type}". Available: ${PAGE_TYPES.join(', ')}`);
        process.exit(1);
    }

    const pageFile = isNextJs
        ? path.join(nextAppDir, layoutSlug, pageSlug, 'page.tsx')
        : path.join(baseDir, 'pages', layoutSlug, `${toPascal(pageSlug)}Page.tsx`);
    writeTargetFile(cwd, pageFile, buildPageTemplate(layoutSlug, pageSlug, type, isNextJs), opts.force);
    appendNavItemToLayout(cwd, layoutFile, layoutSlug, pageSlug);
}

function printBanner() {
    const art = [
        '  __      __  _  _            _    _  _____ ',
        '  \\ \\    / / (_)| |          | |  | ||_   _|',
        '   \\ \\  / /   _ | |__    ___ | |  | |  | |  ',
        '    \\ \\/ /   | || \'_ \\  / _ \\| |  | |  | |  ',
        '     \\  /    | || |_) ||  __/| |__| | _| |_ ',
        '      \\/     |_||_.__/  \\___| \\____/ |_____|',
    ];
    console.log('');
    for (const line of art) {
        console.log(paint(ANSI.cyan, line));
    }
    console.log('');
    console.log(paint(ANSI.gray, '  Teknovate Vibe UI Interactive Console'));
}

function printBannerAndMenu() {
    printBanner();
    console.log('\nAvailable commands:');
    CLI_ACTIONS.forEach((item, idx) => {
        console.log(`  [${idx + 1}] ${item.key.padEnd(10)} ${item.desc}`);
    });
    console.log('\nUsage:');
    console.log('  npx vibe install [--css <path>] [--force]');
    console.log('  npx vibe layout <name> [--style sidebar|sidebar-classic|topbar] [--router inertia|react-router|nextjs|none] [--dir <base>]');
    console.log('  npx vibe page <layout> <name> [--type standard|list|form|blank] [--dir <base>]');
    console.log('  npx vibe add <component...|all> [--dir <target>] [--force]');
    console.log('  npx vibe init [--styles-dir <path>] [--dir <path>] [--force]');
    console.log('  npx vibe list');
}

async function main() {
    const opts = parseArgs(process.argv.slice(2));
    const cwd = process.cwd();
    const destDir = detectDefaultComponentsDir(cwd, opts);
    const stylesDir = detectDefaultStylesDir(cwd, opts);
    const publicDir = path.resolve(cwd, opts.publicDir);
    const isInteractiveTty = Boolean(process.stdin.isTTY && process.stdout.isTTY);

    if (opts.help || opts.command === 'help') {
        printBannerAndMenu();
        return;
    }

    if (opts.command === '') {
        if (!isInteractiveTty) {
            printBannerAndMenu();
            return;
        }
        printBanner();
        const selected = await promptBoxSelect(
            'What would you like to do?',
            CLI_ACTIONS.map((a) => ({ value: a.key, label: a.label })),
            { maxVisible: 5 },
        );

        if (!selected || selected === 'exit') {
            console.log(paint(ANSI.gray, '\n  Goodbye!\n'));
            return;
        }
        if (selected === 'install') {
            runInstall(cwd, opts);
        } else if (selected === 'layout') {
            await runLayout(cwd, opts, true);
        } else if (selected === 'page') {
            await runPage(cwd, opts, true);
        } else if (selected === 'add') {
            const rawTargets = await promptBoxText('Components to add (e.g. button modal or all)', 'button input modal');
            runAdd(rawTargets.split(/\s+/).filter(Boolean), destDir, publicDir, opts.force, cwd);
        } else if (selected === 'init') {
            runInit(stylesDir, destDir, publicDir, opts.force, cwd);
        } else if (selected === 'list') {
            console.log(Object.keys(COMPONENT_MAP).join('\n'));
        }
        return;
    }

    if (opts.command === 'install') {
        runInstall(cwd, opts);
        return;
    }
    if (opts.command === 'layout') {
        await runLayout(cwd, opts, !opts.targets[0] && isInteractiveTty);
        return;
    }
    if (opts.command === 'page') {
        await runPage(cwd, opts, (!opts.targets[0] || !opts.targets[1]) && isInteractiveTty);
        return;
    }
    if (opts.command === 'init') {
        runInit(stylesDir, destDir, publicDir, opts.force, cwd);
        return;
    }
    if (opts.command === 'add') {
        runAdd(opts.targets, destDir, publicDir, opts.force, cwd);
        return;
    }
    if (opts.command === 'list') {
        console.log(Object.keys(COMPONENT_MAP).join('\n'));
        return;
    }

    console.error(`Unknown command "${opts.command}".`);
    printBannerAndMenu();
    process.exit(1);
}

main().catch((err) => {
    console.error(err?.message || err);
    process.exit(1);
});
