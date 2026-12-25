import { execFileSync } from 'node:child_process';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { build as viteBuild } from 'vite';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);
const pkgRoot = path.resolve(__dirname, '..');
const repoRoot = path.resolve(pkgRoot, '..', '..');

const srcTarget = path.join(pkgRoot, 'src');
const distTarget = path.join(pkgRoot, 'dist');
const stylesTarget = path.join(pkgRoot, 'styles');
const soundsTarget = path.join(pkgRoot, 'sounds');

const reactSubdirs = ['lib', 'hooks', 'components', 'layouts'];

fs.rmSync(srcTarget, { recursive: true, force: true });
fs.mkdirSync(srcTarget, { recursive: true });

for (const subdir of reactSubdirs) {
    fs.cpSync(
        path.join(repoRoot, 'resources', 'js', 'react', subdir),
        path.join(srcTarget, subdir),
        {
            recursive: true,
            filter: (sourcePath) => path.basename(sourcePath) !== '__tests__',
        },
    );
}

fs.copyFileSync(
    path.join(repoRoot, 'resources', 'js', 'react', 'index.ts'),
    path.join(srcTarget, 'index.ts'),
);
fs.copyFileSync(
    path.join(repoRoot, 'resources', 'js', 'react', 'config.ts'),
    path.join(srcTarget, 'config.ts'),
);

// Keep @teknovate/vibeui self-contained by bundling the shared Vibe sound & motion engines
const sharedSoundJs = path.join(repoRoot, 'resources', 'js', 'vibe', 'sound.js');
const sharedSoundDts = path.join(repoRoot, 'resources', 'js', 'vibe', 'sound.d.ts');
if (fs.existsSync(sharedSoundJs)) {
    fs.copyFileSync(sharedSoundJs, path.join(srcTarget, 'lib', 'sound-engine.js'));
}
if (fs.existsSync(sharedSoundDts)) {
    fs.copyFileSync(sharedSoundDts, path.join(srcTarget, 'lib', 'sound-engine.d.ts'));
}
const syncedSoundTs = path.join(srcTarget, 'lib', 'sound.ts');
if (fs.existsSync(syncedSoundTs)) {
    const content = fs.readFileSync(syncedSoundTs, 'utf-8').replaceAll("'../../vibe/sound.js'", "'./sound-engine.js'");
    fs.writeFileSync(syncedSoundTs, content, 'utf-8');
}

const sharedMotionJs = path.join(repoRoot, 'resources', 'js', 'vibe', 'motion.js');
const sharedMotionDts = path.join(repoRoot, 'resources', 'js', 'vibe', 'motion.d.ts');
if (fs.existsSync(sharedMotionJs)) {
    fs.copyFileSync(sharedMotionJs, path.join(srcTarget, 'lib', 'motion-engine.js'));
}
if (fs.existsSync(sharedMotionDts)) {
    fs.copyFileSync(sharedMotionDts, path.join(srcTarget, 'lib', 'motion-engine.d.ts'));
}
const syncedMotionTs = path.join(srcTarget, 'lib', 'motion.ts');
if (fs.existsSync(syncedMotionTs)) {
    const content = fs.readFileSync(syncedMotionTs, 'utf-8').replaceAll("'../../vibe/motion.js'", "'./motion-engine.js'");
    fs.writeFileSync(syncedMotionTs, content, 'utf-8');
}

const rootSoundsDir = path.join(repoRoot, 'public', 'vibe', 'sounds');
if (fs.existsSync(rootSoundsDir)) {
    fs.rmSync(soundsTarget, { recursive: true, force: true });
    fs.mkdirSync(soundsTarget, { recursive: true });
    for (const fileName of fs.readdirSync(rootSoundsDir)) {
        if (/\.(mp3|wav|ogg|m4a)$/i.test(fileName)) {
            fs.copyFileSync(path.join(rootSoundsDir, fileName), path.join(soundsTarget, fileName));
        }
    }
}

fs.mkdirSync(stylesTarget, { recursive: true });
fs.mkdirSync(path.join(stylesTarget, 'layouts'), { recursive: true });

for (const cssFile of ['vibe.css', 'app.css', 'custom-variant.css', 'dialog-top-layer.css', 'animation.css', 'chart.css', 'slider.css', 'highlightjs.css']) {
    const srcCss = path.join(repoRoot, 'resources', 'css', 'vibe', cssFile);
    if (fs.existsSync(srcCss)) {
        fs.copyFileSync(srcCss, path.join(stylesTarget, cssFile));
    }
}

for (const layoutCss of ['sidebar.css', 'sidebar-classic.css', 'topbar.css']) {
    const srcLayoutCss = path.join(repoRoot, 'resources', 'css', 'vibe', 'layouts', layoutCss);
    if (fs.existsSync(srcLayoutCss)) {
        // Strip @reference and @apply so importing layouts/*.css inside styles/index.css never turns Tailwind's @layer theme reference-only
        const rewrittenLayoutCss = fs
            .readFileSync(srcLayoutCss, 'utf-8')
            .replace(/^@reference\s+[^;]+;\r?\n?/gm, '')
            .replace(/^\s+/, '')
            .replaceAll('@apply max-w-7xl;', 'max-width: var(--container-7xl, 80rem);');
        fs.writeFileSync(path.join(stylesTarget, 'layouts', layoutCss), rewrittenLayoutCss, 'utf-8');
    }
}

fs.writeFileSync(
    path.join(stylesTarget, 'index.css'),
    [
        '@source "../src/**/*.tsx";',
        '@import "./app.css";',
        '@import "./chart.css";',
        '@import "./slider.css";',
        '@import "./highlightjs.css";',
        '@import "./layouts/sidebar.css";',
        '@import "./layouts/sidebar-classic.css";',
        '@import "./layouts/topbar.css";',
        '',
    ].join('\n'),
);

fs.writeFileSync(
    path.join(pkgRoot, 'styles.css'),
    '@import "./styles/index.css";\n',
);

fs.rmSync(distTarget, { recursive: true, force: true });

await viteBuild({
    configFile: false,
    logLevel: 'warn',
    build: {
        outDir: distTarget,
        emptyOutDir: true,
        minify: false,
        sourcemap: false,
        lib: {
            entry: path.join(srcTarget, 'index.ts'),
            formats: ['es'],
        },
        rolldownOptions: {
            external: (id) => !id.startsWith('.') && !path.isAbsolute(id),
            output: {
                preserveModules: true,
                preserveModulesRoot: srcTarget,
                entryFileNames: '[name].js',
            },
        },
    },
});

function prependUseClientToFile(filePath) {
    if (!fs.existsSync(filePath)) return;
    const content = fs.readFileSync(filePath, 'utf-8');
    if (content.startsWith("'use client'") || content.startsWith('"use client"')) return;
    fs.writeFileSync(filePath, `'use client';\n${content}`, 'utf-8');
}

function prependUseClientInDir(dirPath) {
    if (!fs.existsSync(dirPath)) return;
    for (const entry of fs.readdirSync(dirPath, { withFileTypes: true })) {
        const fullPath = path.join(dirPath, entry.name);
        if (entry.isDirectory()) {
            prependUseClientInDir(fullPath);
        } else if (entry.isFile() && entry.name.endsWith('.js')) {
            prependUseClientToFile(fullPath);
        }
    }
}

prependUseClientToFile(path.join(distTarget, 'index.js'));
for (const clientDir of ['components', 'layouts', 'hooks']) {
    prependUseClientInDir(path.join(distTarget, clientDir));
}

const tscBin = path.join(repoRoot, 'node_modules', 'typescript', 'bin', 'tsc');
execFileSync(
    process.execPath,
    [
        tscBin,
        '--ignoreConfig',
        '--declaration',
        '--emitDeclarationOnly',
        '--strict',
        '--jsx',
        'react-jsx',
        '--moduleResolution',
        'bundler',
        '--target',
        'ESNext',
        '--module',
        'ESNext',
        '--skipLibCheck',
        '--allowJs',
        '--rootDir',
        srcTarget,
        '--outDir',
        distTarget,
        path.join(srcTarget, 'index.ts'),
    ],
    { cwd: repoRoot, stdio: 'inherit' },
);

for (const engineDts of ['motion-engine.d.ts', 'sound-engine.d.ts']) {
    const srcDts = path.join(srcTarget, 'lib', engineDts);
    if (fs.existsSync(srcDts)) {
        fs.copyFileSync(srcDts, path.join(distTarget, 'lib', engineDts));
    }
}

console.log('Synced vibeui (React) src/, styles/, and built dist/ from resources/.');
