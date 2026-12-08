import assert from 'node:assert/strict';
import module from 'node:module';
import test from 'node:test';

const chartInstances = new Map();

class FakeChart {
    static registry = {
        getScale: () => null,
    };

    static register() {}

    static getChart(canvas) {
        return chartInstances.get(canvas) || null;
    }

    constructor(canvas, config) {
        this.canvas = canvas;
        this.ctx = {};
        this.config = config;
        this.data = config.data || { labels: [], datasets: [] };
        this.options = config.options || {};
        this.destroyed = false;
        this.updatedModes = [];
        chartInstances.set(canvas, this);
    }

    update(mode = 'default') {
        this.updatedModes.push(mode);
    }

    destroy() {
        this.destroyed = true;
        if (chartInstances.get(this.canvas) === this) {
            chartInstances.delete(this.canvas);
        }
        this.canvas = null;
        this.ctx = null;
    }

    toBase64Image() {
        return 'data:image/png;base64,VIBE_CHART_PNG';
    }
}

module.registerHooks({
    resolve(specifier, context, nextResolve) {
        if (specifier === 'chart.js/auto') {
            return { shortCircuit: true, url: 'mock:chartjs-auto' };
        }
        if (specifier === 'chartjs-plugin-zoom') {
            return { shortCircuit: true, url: 'mock:chartjs-zoom' };
        }
        if (specifier.endsWith('/css/vibe/chart.css') || specifier.endsWith('chart.css')) {
            return { shortCircuit: true, url: 'mock:chart-css' };
        }
        if (specifier === './core') {
            return nextResolve('./core.js', context);
        }
        return nextResolve(specifier, context);
    },
    load(url, context, nextLoad) {
        if (url === 'mock:chartjs-auto') {
            return {
                shortCircuit: true,
                format: 'module',
                source: 'export default globalThis.__FAKE_CHART_CLASS__;',
            };
        }
        if (url === 'mock:chartjs-zoom' || url === 'mock:chart-css') {
            return {
                shortCircuit: true,
                format: 'module',
                source: 'export default {};',
            };
        }
        return nextLoad(url, context);
    },
});

globalThis.__FAKE_CHART_CLASS__ = FakeChart;

let darkMode = false;
const createdDownloads = [];
const elementsById = new Map();

function makeCanvas(id) {
    return {
        nodeType: 1,
        tagName: 'CANVAS',
        id,
        toDataURL: () => 'data:image/png;base64,FALLBACK',
    };
}

function makeWrapper(id, canvas) {
    const el = {
        nodeType: 1,
        tagName: 'DIV',
        id,
        querySelector: (sel) => (sel === 'canvas' ? canvas : null),
    };
    elementsById.set(`#${id}`, el);
    return el;
}

globalThis.window = {
    Chart: FakeChart,
    dispatchEvent() {},
    addEventListener() {},
    removeEventListener() {},
    getComputedStyle: () => ({
        getPropertyValue: (name) => {
            const light = {
                '--font-sans': 'Figtree, sans-serif',
                '--border': '#e5e6e5',
                '--muted-foreground': '#717372',
                '--card': '#ffffff',
                '--foreground': '#0a0b0a',
                '--primary': '#0a0b0a',
                '--secondary': '#f4f4f5',
                '--destructive': '#ef4444',
                '--chart-1': '#0ea5e9',
                '--chart-2': '#10b981',
                '--chart-3': '#f59e0b',
                '--chart-4': '#8b5cf6',
                '--chart-5': '#ef4444',
            };
            const dark = {
                '--font-sans': 'Figtree, sans-serif',
                '--border': '#262726',
                '--muted-foreground': '#b3b7b5',
                '--card': '#191a19',
                '--foreground': '#f9fafa',
                '--primary': '#f9fafa',
                '--secondary': '#27272a',
                '--destructive': '#f87171',
                '--chart-1': '#38bdf8',
                '--chart-2': '#34d399',
                '--chart-3': '#fbbf24',
                '--chart-4': '#a78bfa',
                '--chart-5': '#f87171',
            };
            return (darkMode ? dark : light)[name] || '';
        },
    }),
};

globalThis.MutationObserver = class {
    observe() {}
    disconnect() {}
};

globalThis.CustomEvent = class {
    constructor(type, init = {}) {
        this.type = type;
        this.detail = init.detail;
    }
};

globalThis.document = {
    readyState: 'complete',
    documentElement: {
        classList: {
            contains: (cls) => cls === 'dark' && darkMode,
        },
    },
    body: {
        contains: () => true,
        appendChild(node) {
            return node;
        },
    },
    getElementById: () => null,
    querySelectorAll: () => [],
    querySelector: (sel) => elementsById.get(sel) || null,
    createElement(tag) {
        return {
            tagName: tag.toUpperCase(),
            href: '',
            download: '',
            click() {
                createdDownloads.push({ href: this.href, download: this.download });
            },
            remove() {},
        };
    },
    addEventListener() {},
};

const { applyVibeTheme, VibeChart } = await import('../../resources/js/vibe/chart.js');

test('horizontal tooltip shorthand reads parsed.x while vertical reads parsed.y', () => {
    const horizontalCfg = applyVibeTheme({
        type: 'bar',
        data: { labels: ['A'], datasets: [{ label: 'Omzet', data: [385] }] },
        options: {
            indexAxis: 'y',
            plugins: { tooltip: { prefix: 'Rp ', suffix: ' Jt' } },
        },
    }, false);

    const verticalCfg = applyVibeTheme({
        type: 'bar',
        data: { labels: ['A'], datasets: [{ label: 'Omzet', data: [240] }] },
        options: {
            plugins: { tooltip: { prefix: 'Rp ', suffix: ' Jt' } },
        },
    }, false);

    const horizLabel = horizontalCfg.options.plugins.tooltip.callbacks.label({
        dataset: { label: 'Omzet' },
        parsed: { x: 385, y: 0 },
    });
    const vertLabel = verticalCfg.options.plugins.tooltip.callbacks.label({
        dataset: { label: 'Omzet' },
        parsed: { x: 0, y: 240 },
    });

    assert.equal(horizLabel, 'Omzet: Rp 385 Jt');
    assert.equal(vertLabel, 'Omzet: Rp 240 Jt');
});

test('applyVibeTheme parses scale tick and onClick callbacks and configures radial/polarArea dark tokens', () => {
    darkMode = true;
    const radarCfg = applyVibeTheme({
        type: 'radar',
        data: {
            labels: ['Speed', 'Design'],
            datasets: [{ label: 'Vibe UI', data: [95, 98] }],
        },
        options: {
            onClick: "function(e, els) { return els.length; }",
            scales: {
                r: {
                    ticks: {
                        callback: "function(v) { return v + '%'; }",
                    },
                },
            },
        },
    }, true);

    assert.equal(typeof radarCfg.options.onClick, 'function');
    assert.equal(radarCfg.options.onClick({}, [1, 2]), 2);
    assert.equal(typeof radarCfg.options.scales.r.ticks.callback, 'function');
    assert.equal(radarCfg.options.scales.r.ticks.callback(80), '80%');
    assert.equal(radarCfg.options.scales.r.grid.color, '#262726');
    assert.equal(radarCfg.options.scales.r.pointLabels.color, '#b3b7b5');

    const polarCfg = applyVibeTheme({
        type: 'polarArea',
        data: { labels: ['Web', 'POS'], datasets: [{ data: [60, 40] }] },
    }, true);
    assert.equal(Array.isArray(polarCfg.data.datasets[0].backgroundColor), true);
    assert.equal(polarCfg.data.datasets[0].backgroundColor[0], 'rgba(56, 189, 248, 0.72)');
});

test('VibeChart.update switches vertical/horizontal indexAxis cleanly and VibeChart.download saves PNG', () => {
    darkMode = false;
    const canvas = makeCanvas('demo-chart-canvas');
    makeWrapper('demo-chart-wrap', canvas);

    const initial = VibeChart.create('#demo-chart-wrap', {
        type: 'bar',
        data: { labels: ['Jan', 'Feb'], datasets: [{ label: 'Sales', data: [10, 20] }] },
        options: { indexAxis: 'x' },
    });
    assert.ok(initial);

    const updated = VibeChart.update('#demo-chart-wrap', {
        data: { labels: ['Jan', 'Feb'], datasets: [{ label: 'Profit', data: [30, 40] }] },
        options: { indexAxis: 'y' },
    });

    assert.equal(initial.destroyed, true);
    assert.equal(updated.options.indexAxis, 'y');
    assert.equal(updated.data.datasets[0].label, 'Profit');

    const ok = VibeChart.download('#demo-chart-wrap', 'sales-report.png');
    assert.equal(ok, true);
    assert.deepEqual(createdDownloads.at(-1), {
        href: 'data:image/png;base64,VIBE_CHART_PNG',
        download: 'sales-report.png',
    });
});

test('applyVibeTheme themes title/subtitle, scale titles, fill boundary tokens, segment callbacks, and plugin hooks', () => {
    darkMode = true;
    const cfg = applyVibeTheme({
        type: 'line',
        data: {
            labels: ['Jan', 'Feb'],
            datasets: [{
                label: 'Cashflow',
                data: [10, -5],
                fill: { target: 'origin', above: 'chart-2/25', below: 'destructive/25' },
                segment: {
                    borderColor: "function(ctx) { return ctx.p1.parsed.y < 0 ? '#ef4444' : '#10b981'; }",
                },
            }],
        },
        options: {
            plugins: {
                title: { display: true, text: 'Report' },
                subtitle: { display: true, text: 'Monthly' },
            },
            scales: {
                y: { title: { display: true, text: 'Value' } },
            },
        },
        plugins: [{
            id: 'customBg',
            beforeDraw: "function(chart) { return 'bg-ok'; }",
        }],
    }, true);

    assert.equal(cfg.options.plugins.title.color, '#f9fafa');
    assert.equal(cfg.options.plugins.subtitle.color, '#b3b7b5');
    assert.equal(cfg.options.scales.y.title.color, '#b3b7b5');
    assert.equal(cfg.data.datasets[0].fill.above, 'rgba(52, 211, 153, 0.25)');
    assert.equal(cfg.data.datasets[0].fill.below, 'rgba(248, 113, 113, 0.25)');
    assert.equal(typeof cfg.data.datasets[0].segment.borderColor, 'function');
    assert.equal(cfg.data.datasets[0].segment.borderColor({ p1: { parsed: { y: -3 } } }), '#ef4444');
    assert.equal(typeof cfg.plugins[0].beforeDraw, 'function');
    assert.equal(cfg.plugins[0].beforeDraw({}), 'bg-ok');
});
