#!/usr/bin/env node
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);
const pkgRoot = path.resolve(__dirname, '..');
const srcRoot = path.join(pkgRoot, 'src');
const stylesRoot = path.join(pkgRoot, 'styles');

const COMPONENT_MAP = {
    alert: ['components/Alert.tsx', 'components/Button.tsx', 'hooks/useDialogController.ts'],
    badge: ['components/Badge.tsx'],
    button: ['components/Button.tsx'],
    card: ['components/Card.tsx'],
    chart: ['components/Chart.tsx', 'lib/chart-theme.ts'],
    checkbox: ['components/Checkbox.tsx', 'components/Field.tsx'],
    clipboard: ['components/Clipboard.tsx', 'components/Button.tsx', 'components/Field.tsx'],
    form: ['components/Form.tsx'],
    input: ['components/Input.tsx', 'components/Field.tsx'],
    layouts: [
        'layouts/SidebarLayout.tsx',
        'layouts/TopbarLayout.tsx',
        'components/Button.tsx',
        'components/Sheet.tsx',
        'hooks/useDialogController.ts',
        'hooks/useVibeTheme.ts',
    ],
    modal: ['components/Modal.tsx', 'hooks/useDialogController.ts'],
    radio: ['components/Radio.tsx', 'components/Checkbox.tsx', 'components/Field.tsx'],
    select: ['components/Select.tsx', 'components/Field.tsx', 'components/Input.tsx'],
    sheet: ['components/Sheet.tsx', 'hooks/useDialogController.ts'],
    shortcut: ['components/ShortcutModal.tsx', 'components/Modal.tsx', 'components/Button.tsx', 'hooks/useDialogController.ts', 'hooks/useVibeShortcut.ts'],
    switch: ['components/Switch.tsx', 'components/Checkbox.tsx', 'components/Field.tsx'],
    table: ['components/Table.tsx', 'components/Button.tsx'],
    tabs: ['components/Tabs.tsx'],
    textarea: ['components/Textarea.tsx', 'components/Field.tsx', 'components/Input.tsx'],
    theming: ['hooks/useVibeTheme.ts'],
    toast: ['components/Toast.tsx'],
};

function parseArgs(argv) {
    const positional = [];
    let dir = 'resources/js/components/vibe';
    let stylesDir = 'resources/css/vibe';
    let force = false;

    for (let i = 0; i < argv.length; i++) {
        const arg = argv[i];
        if (arg === '--dir' && argv[i + 1]) {
            dir = argv[++i];
        } else if (arg === '--styles-dir' && argv[i + 1]) {
            stylesDir = argv[++i];
        } else if (arg === '--force' || arg === '-f') {
            force = true;
        } else if (!arg.startsWith('-')) {
            positional.push(arg);
        }
    }

    return { command: positional[0] ?? 'help', targets: positional.slice(1), dir, stylesDir, force };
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

function runInit(stylesDir, destDir, force) {
    copyIfNeeded(path.join(srcRoot, 'lib', 'cn.ts'), path.join(destDir, 'lib', 'cn.ts'), force);
    for (const cssFile of fs.readdirSync(stylesRoot)) {
        if (cssFile.endsWith('.css')) {
            copyIfNeeded(path.join(stylesRoot, cssFile), path.join(stylesDir, cssFile), force);
        }
    }
    console.log('\nNext: import Vibe tokens in resources/css/app.css:\n  @import "./vibe/index.css";');
}

function runAdd(targets, destDir, force) {
    if (targets.length === 0) {
        console.error('Specify at least one component or "all". Available:', Object.keys(COMPONENT_MAP).join(', '));
        process.exit(1);
    }

    const keys = targets.includes('all') ? Object.keys(COMPONENT_MAP) : targets;
    const files = new Set(['lib/cn.ts']);

    for (const key of keys) {
        const mapped = COMPONENT_MAP[key.toLowerCase()];
        if (!mapped) {
            console.error(`Unknown component "${key}". Available: ${Object.keys(COMPONENT_MAP).join(', ')}`);
            process.exit(1);
        }
        mapped.forEach((f) => files.add(f));
    }

    if (targets.includes('all')) {
        files.add('index.ts');
    }

    for (const rel of files) {
        copyIfNeeded(path.join(srcRoot, rel), path.join(destDir, rel), force);
    }
}

const opts = parseArgs(process.argv.slice(2));
const cwd = process.cwd();
const destDir = path.resolve(cwd, opts.dir);
const stylesDir = path.resolve(cwd, opts.stylesDir);

if (opts.command === 'init') {
    runInit(stylesDir, destDir, opts.force);
} else if (opts.command === 'add') {
    runAdd(opts.targets, destDir, opts.force);
} else {
    console.log(`vibeui CLI (React 19 + TypeScript)\n\nCommands:\n  init [--dir resources/js/components/vibe] [--styles-dir resources/css/vibe] [--force]\n  add <component...|all> [--dir resources/js/components/vibe] [--force]\n\nComponents:\n  ${Object.keys(COMPONENT_MAP).join(', ')}`);
}
