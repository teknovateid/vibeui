#!/usr/bin/env node
import fs from 'node:fs';
import path from 'node:path';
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

function parseArgs(argv) {
    const positional = [];
    let dir = 'resources/js/components/vibe';
    let stylesDir = 'resources/css/vibe';
    let publicDir = 'public';
    let force = false;

    for (let i = 0; i < argv.length; i++) {
        const arg = argv[i];
        if (arg === '--dir' && argv[i + 1]) {
            dir = argv[++i];
        } else if (arg === '--styles-dir' && argv[i + 1]) {
            stylesDir = argv[++i];
        } else if (arg === '--public-dir' && argv[i + 1]) {
            publicDir = argv[++i];
        } else if (arg === '--force' || arg === '-f') {
            force = true;
        } else if (!arg.startsWith('-')) {
            positional.push(arg);
        }
    }

    return { command: positional[0] ?? 'help', targets: positional.slice(1), dir, stylesDir, publicDir, force };
}

function copySoundsIfAvailable(publicDir, force) {
    if (!fs.existsSync(soundsRoot)) return;
    const destSounds = path.join(publicDir, 'vibe', 'sounds');
    for (const fileName of fs.readdirSync(soundsRoot)) {
        copyIfNeeded(path.join(soundsRoot, fileName), path.join(destSounds, fileName), force);
    }
}

function copyIfNeeded(from, to, force) {
    if (!fs.existsSync(from)) {
        return false;
    }
    if (fs.existsSync(to) && !force) {
        console.log(`skip   ${path.relative(process.cwd(), to)} (exists; pass --force to overwrite)`);
        return false;
    }
    fs.mkdirSync(path.dirname(to), { recursive: true });
    fs.copyFileSync(from, to);
    console.log(`write  ${path.relative(process.cwd(), to)}`);
    return true;
}

function runInit(stylesDir, destDir, publicDir, force) {
    copyIfNeeded(path.join(srcRoot, 'lib', 'cn.ts'), path.join(destDir, 'lib', 'cn.ts'), force);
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
            copyIfNeeded(from, to, force);
            continue;
        }
        if (fs.existsSync(to) && !force) {
            console.log(`skip   ${path.relative(process.cwd(), to)} (exists; pass --force to overwrite)`);
            continue;
        }
        const raw = fs.readFileSync(from, 'utf8');
        const rewritten = raw.replace('@source "../src/**/*.tsx";', `@source "${relativeComponentsSource}/**/*.tsx";`);
        fs.mkdirSync(path.dirname(to), { recursive: true });
        fs.writeFileSync(to, rewritten);
        console.log(`write  ${path.relative(process.cwd(), to)}`);
    }
    copySoundsIfAvailable(publicDir, force);
    console.log('\nNext: import Vibe tokens in resources/css/app.css:\n  @import "./vibe/index.css";');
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

function runAdd(targets, destDir, publicDir, force) {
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
        copyIfNeeded(path.join(srcRoot, rel), path.join(destDir, rel), force);
    }
    if (files.has('lib/sound.ts')) {
        copySoundsIfAvailable(publicDir, force);
    }
}

const opts = parseArgs(process.argv.slice(2));
const cwd = process.cwd();
const destDir = path.resolve(cwd, opts.dir);
const stylesDir = path.resolve(cwd, opts.stylesDir);
const publicDir = path.resolve(cwd, opts.publicDir);

if (opts.command === 'init') {
    runInit(stylesDir, destDir, publicDir, opts.force);
} else if (opts.command === 'add') {
    runAdd(opts.targets, destDir, publicDir, opts.force);
} else if (opts.command === 'list') {
    console.log(Object.keys(COMPONENT_MAP).join('\n'));
} else {
    console.log(`vibeui CLI (React 19 + TypeScript)\n\nCommands:\n  init [--dir resources/js/components/vibe] [--styles-dir resources/css/vibe] [--force]\n  add <component...|all> [--dir resources/js/components/vibe] [--force]\n  list\n\nComponents:\n  ${Object.keys(COMPONENT_MAP).join(', ')}`);
}
