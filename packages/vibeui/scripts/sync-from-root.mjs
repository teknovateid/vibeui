import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);
const pkgRoot = path.resolve(__dirname, '..');
const repoRoot = path.resolve(pkgRoot, '..', '..');

const srcTarget = path.join(pkgRoot, 'src');
const stylesTarget = path.join(pkgRoot, 'styles');
const soundsTarget = path.join(pkgRoot, 'sounds');

const reactSubdirs = ['lib', 'hooks', 'components', 'layouts'];

fs.rmSync(srcTarget, { recursive: true, force: true });
fs.mkdirSync(srcTarget, { recursive: true });

for (const subdir of reactSubdirs) {
    fs.cpSync(
        path.join(repoRoot, 'resources', 'js', 'react', subdir),
        path.join(srcTarget, subdir),
        { recursive: true },
    );
}

fs.copyFileSync(
    path.join(repoRoot, 'resources', 'js', 'react', 'index.ts'),
    path.join(srcTarget, 'index.ts'),
);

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
        fs.copyFileSync(srcLayoutCss, path.join(stylesTarget, 'layouts', layoutCss));
    }
}

fs.writeFileSync(
    path.join(stylesTarget, 'index.css'),
    [
        '@source "../src/**/*.tsx";',
        '@import "./app.css";',
        '@import "./dialog-top-layer.css";',
        '@import "./chart.css";',
        '@import "./slider.css";',
        '@import "./highlightjs.css";',
        '@import "./layouts/sidebar.css";',
        '@import "./layouts/sidebar-classic.css";',
        '@import "./layouts/topbar.css";',
        '',
    ].join('\n'),
);

console.log('Synced vibeui (React) src/ and styles/ from resources/.');
