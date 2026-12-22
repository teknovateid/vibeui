import * as React from 'react';
import type { ChartConfiguration, Plugin } from 'chart.js';
import {
    Badge,
    Button,
    ButtonGroup,
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
    ChartEmpty,
    Empty,
    Stat,
    VibeChart,
    getDefaultChartPalette,
    resolveVibeColor,
    type VibeChartHandle,
} from '../index';

const HERO_REVENUE_CONFIG: ChartConfiguration = {
    type: 'bar',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [
            {
                type: 'bar',
                label: 'Revenue ($k)',
                data: [42, 58, 64, 79, 91, 114],
                borderRadius: 6,
            },
            {
                type: 'line',
                label: 'Target ($k)',
                data: [40, 52, 60, 72, 84, 98],
                tension: 0.35,
            },
        ],
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
    },
};

const CHART_CONFIGS: Record<'bar' | 'line' | 'doughnut', ChartConfiguration> = {
    bar: {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [
                {
                    label: 'Revenue ($k)',
                    data: [38, 52, 61, 74, 88, 104],
                    borderRadius: 6,
                },
            ],
        },
        options: { responsive: true, maintainAspectRatio: false },
    },
    line: {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [
                {
                    label: 'Active Users',
                    data: [420, 560, 510, 690, 810, 740, 920],
                    tension: 0.35,
                    fill: true,
                    backgroundColor: 'chart-1/20',
                    borderColor: 'chart-1',
                },
            ],
        },
        options: { responsive: true, maintainAspectRatio: false },
    },
    doughnut: {
        type: 'doughnut',
        data: {
            labels: ['Direct', 'Referral', 'Organic', 'Social'],
            datasets: [
                {
                    label: 'Traffic Share',
                    data: [42, 18, 28, 12],
                    borderWidth: 2,
                },
            ],
        },
        options: { responsive: true, maintainAspectRatio: false },
    },
};

export function ChartOverviewDemo() {
    const [loading, setLoading] = React.useState(false);

    return (
        <Card className="w-full max-w-2xl">
            <CardHeader className="flex flex-row items-center justify-between gap-2 pb-2">
                <div>
                    <CardTitle className="text-sm font-semibold">Monthly Revenue &amp; Target</CardTitle>
                    <CardDescription className="text-xs">
                        Adaptive Chart.js v4 canvas synchronized with Vibe color tokens
                    </CardDescription>
                </div>
                <div className="flex items-center gap-2">
                    <Badge variant="success" size="xs">+18.4% YoY</Badge>
                    <Button size="xs" variant="secondary" onClick={() => setLoading((v) => !v)}>
                        {loading ? 'Show Live Chart' : 'Preview Skeleton'}
                    </Button>
                </div>
            </CardHeader>
            <CardContent>
                <VibeChart
                    config={HERO_REVENUE_CONFIG}
                    height={250}
                    loading={loading}
                    label="Monthly revenue versus target bar and line combo chart"
                />
            </CardContent>
        </Card>
    );
}

export function ChartVariantDemo({ kind }: { kind: 'bar' | 'line' | 'doughnut' }) {
    return (
        <div className="w-full max-w-xl">
            <VibeChart config={CHART_CONFIGS[kind]} height={250} label={`Vibe ${kind} chart`} />
        </div>
    );
}

type BarVariationKind = 'vertical' | 'horizontal' | 'stacked-v' | 'stacked-h' | 'floating' | 'diverging';

const BAR_VARIATIONS: Record<BarVariationKind, { label: string; config: ChartConfiguration }> = {
    vertical: {
        label: 'Vertical Bar',
        config: {
            type: 'bar',
            data: {
                labels: ['Q1', 'Q2', 'Q3', 'Q4'],
                datasets: [{ label: 'Gross Profit', data: [62, 84, 78, 112], borderRadius: 6 }],
            },
        },
    },
    horizontal: {
        label: 'Horizontal Bar',
        config: {
            type: 'bar',
            data: {
                labels: ['Jakarta', 'Bandung', 'Surabaya', 'Medan', 'Makassar'],
                datasets: [{ label: 'Shipments', data: [420, 310, 290, 210, 185], borderRadius: 4 }],
            },
            options: { indexAxis: 'y' },
        },
    },
    'stacked-v': {
        label: 'Stacked Vertical',
        config: {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr'],
                datasets: [
                    { label: 'Web', data: [30, 42, 38, 52], borderRadius: 4 },
                    { label: 'Mobile', data: [22, 28, 34, 41], borderRadius: 4 },
                ],
            },
            options: { scales: { x: { stacked: true }, y: { stacked: true } } },
        },
    },
    'stacked-h': {
        label: 'Stacked Horizontal',
        config: {
            type: 'bar',
            data: {
                labels: ['Team Core', 'Team Cloud', 'Team Growth'],
                datasets: [
                    { label: 'Completed', data: [18, 24, 15], backgroundColor: 'success' },
                    { label: 'In Progress', data: [6, 8, 9], backgroundColor: 'warning' },
                    { label: 'Blocked', data: [2, 1, 3], backgroundColor: 'destructive' },
                ],
            },
            options: { indexAxis: 'y', scales: { x: { stacked: true }, y: { stacked: true } } },
        },
    },
    floating: {
        label: 'Floating Range',
        config: {
            type: 'bar',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'],
                datasets: [
                    {
                        label: 'Latency Min/Max (ms)',
                        data: [
                            [18, 42],
                            [22, 56],
                            [16, 38],
                            [25, 64],
                            [14, 34],
                        ] as unknown as number[],
                        borderRadius: 6,
                    },
                ],
            },
        },
    },
    diverging: {
        label: 'Diverging Net Flow',
        config: {
            type: 'bar',
            data: {
                labels: ['W1', 'W2', 'W3', 'W4', 'W5'],
                datasets: [
                    { label: 'NewMRR', data: [28, 34, 22, 40, 46], backgroundColor: 'success', borderRadius: 4 },
                    { label: 'ChurnMRR', data: [-12, -9, -15, -8, -6], backgroundColor: 'destructive', borderRadius: 4 },
                ],
            },
            options: { scales: { x: { stacked: true }, y: { stacked: true } } },
        },
    },
};

export function ChartBarVariationsDemo() {
    const [mode, setMode] = React.useState<BarVariationKind>('vertical');

    return (
        <div className="w-full max-w-2xl space-y-4">
            <ButtonGroup className="flex-wrap">
                {(Object.keys(BAR_VARIATIONS) as BarVariationKind[]).map((key) => (
                    <Button
                        key={key}
                        size="xs"
                        variant={mode === key ? 'primary' : 'secondary'}
                        onClick={() => setMode(key)}
                    >
                        {BAR_VARIATIONS[key].label}
                    </Button>
                ))}
            </ButtonGroup>
            <VibeChart config={BAR_VARIATIONS[mode].config} height={250} label={`${BAR_VARIATIONS[mode].label} demo`} />
        </div>
    );
}

type LineVariationKind = 'area' | 'dashed' | 'stepped' | 'stacked' | 'boundary';

const LINE_VARIATIONS: Record<LineVariationKind, { label: string; config: ChartConfiguration<'line'> }> = {
    area: {
        label: 'Smooth Area',
        config: {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [
                    {
                        label: 'Signups',
                        data: [120, 195, 170, 260, 310, 390],
                        tension: 0.4,
                        fill: true,
                        borderColor: 'chart-1',
                        backgroundColor: 'chart-1/20',
                    },
                ],
            },
        },
    },
    dashed: {
        label: 'Multi Dashed',
        config: {
            type: 'line',
            data: {
                labels: ['W1', 'W2', 'W3', 'W4', 'W5', 'W6'],
                datasets: [
                    { label: 'Actual', data: [48, 56, 61, 74, 79, 92], tension: 0.3, borderColor: 'chart-1' },
                    {
                        label: 'Forecast Target',
                        data: [50, 58, 66, 72, 80, 88],
                        borderDash: [6, 4],
                        tension: 0.3,
                        borderColor: 'chart-3',
                    },
                ],
            },
        },
    },
    stepped: {
        label: 'Stepped Tiers',
        config: {
            type: 'line',
            data: {
                labels: ['00:00', '04:00', '08:00', '12:00', '16:00', '20:00'],
                datasets: [
                    {
                        label: 'Active Workers',
                        data: [2, 2, 6, 12, 8, 4],
                        stepped: true,
                        fill: true,
                        borderColor: 'chart-2',
                        backgroundColor: 'chart-2/20',
                    },
                ],
            },
        },
    },
    stacked: {
        label: 'Stacked Area',
        config: {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
                datasets: [
                    { label: 'Free Tier', data: [20, 24, 28, 32, 36], fill: true, tension: 0.35, backgroundColor: 'chart-1/25' },
                    { label: 'Pro Tier', data: [14, 19, 25, 31, 40], fill: true, tension: 0.35, backgroundColor: 'chart-4/25' },
                ],
            },
            options: { scales: { y: { stacked: true } } },
        },
    },
    boundary: {
        label: 'Above / Below Origin',
        config: {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [
                    {
                        label: 'Net Margin (%)',
                        data: [14, 22, -8, -12, 18, 28],
                        tension: 0.35,
                        borderColor: 'chart-1',
                        fill: {
                            target: 'origin',
                            above: 'rgba(16, 185, 129, 0.22)',
                            below: 'rgba(239, 68, 68, 0.22)',
                        },
                    },
                ],
            },
        },
    },
};

export function ChartLineVariationsDemo() {
    const [mode, setMode] = React.useState<LineVariationKind>('area');

    return (
        <div className="w-full max-w-2xl space-y-4">
            <ButtonGroup className="flex-wrap">
                {(Object.keys(LINE_VARIATIONS) as LineVariationKind[]).map((key) => (
                    <Button
                        key={key}
                        size="xs"
                        variant={mode === key ? 'primary' : 'secondary'}
                        onClick={() => setMode(key)}
                    >
                        {LINE_VARIATIONS[key].label}
                    </Button>
                ))}
            </ButtonGroup>
            <VibeChart config={LINE_VARIATIONS[mode].config} height={250} label={`${LINE_VARIATIONS[mode].label} demo`} />
        </div>
    );
}

type RadialRelationalKind = 'gauge' | 'pie' | 'radar' | 'polarArea' | 'scatter' | 'bubble';

const RADIAL_RELATIONAL: Record<RadialRelationalKind, { label: string; config: ChartConfiguration }> = {
    gauge: {
        label: 'Half-Gauge',
        config: {
            type: 'doughnut',
            data: {
                labels: ['Used Quota', 'Available'],
                datasets: [{ data: [76, 24], backgroundColor: ['chart-1', 'border'] }],
            },
            options: { rotation: -90, circumference: 180, cutout: '72%' },
        } satisfies ChartConfiguration<'doughnut'> as unknown as ChartConfiguration,
    },
    pie: {
        label: 'Pie Chart',
        config: {
            type: 'pie',
            data: {
                labels: ['Desktop', 'Mobile', 'Tablet'],
                datasets: [{ data: [58, 34, 8] }],
            },
        },
    },
    radar: {
        label: 'Radar',
        config: {
            type: 'radar',
            data: {
                labels: ['Speed', 'Reliability', 'Security', 'DX', 'A11y', 'Testing'],
                datasets: [
                    { label: 'v2.4', data: [88, 92, 95, 89, 96, 91], borderColor: 'chart-1', backgroundColor: 'chart-1/20' },
                    { label: 'v1.8', data: [72, 80, 82, 74, 78, 70], borderColor: 'chart-4', backgroundColor: 'chart-4/20' },
                ],
            },
        },
    },
    polarArea: {
        label: 'Polar Area',
        config: {
            type: 'polarArea',
            data: {
                labels: ['North', 'East', 'South', 'West', 'Central'],
                datasets: [{ data: [14, 19, 11, 16, 22] }],
            },
        },
    },
    scatter: {
        label: 'Scatter',
        config: {
            type: 'scatter',
            data: {
                datasets: [
                    {
                        label: 'Drinks (Price vs Sold)',
                        data: [{ x: 18, y: 140 }, { x: 24, y: 110 }, { x: 32, y: 86 }, { x: 28, y: 98 }],
                        backgroundColor: 'chart-1',
                    },
                    {
                        label: 'Bakery (Price vs Sold)',
                        data: [{ x: 15, y: 90 }, { x: 22, y: 104 }, { x: 35, y: 65 }, { x: 42, y: 52 }],
                        backgroundColor: 'chart-2',
                    },
                ],
            },
        },
    },
    bubble: {
        label: 'Bubble',
        config: {
            type: 'bubble',
            data: {
                datasets: [
                    {
                        label: 'Social Campaigns',
                        data: [
                            { x: 12, y: 3.4, r: 10 },
                            { x: 24, y: 4.1, r: 16 },
                            { x: 36, y: 2.8, r: 12 },
                        ],
                        backgroundColor: 'chart-1/60',
                    },
                    {
                        label: 'Loyalty Promos',
                        data: [
                            { x: 18, y: 4.8, r: 14 },
                            { x: 28, y: 5.2, r: 18 },
                        ],
                        backgroundColor: 'chart-2/60',
                    },
                ],
            },
        },
    },
};

export function ChartRadialRelationalDemo() {
    const [kind, setKind] = React.useState<RadialRelationalKind>('radar');

    return (
        <div className="w-full max-w-2xl space-y-4">
            <ButtonGroup className="flex-wrap">
                {(Object.keys(RADIAL_RELATIONAL) as RadialRelationalKind[]).map((key) => (
                    <Button
                        key={key}
                        size="xs"
                        variant={kind === key ? 'primary' : 'secondary'}
                        onClick={() => setKind(key)}
                    >
                        {RADIAL_RELATIONAL[key].label}
                    </Button>
                ))}
            </ButtonGroup>
            <VibeChart config={RADIAL_RELATIONAL[kind].config} height={260} label={`${RADIAL_RELATIONAL[kind].label} demo`} />
        </div>
    );
}

const SPARKLINE_REVENUE: ChartConfiguration<'line'> = {
    type: 'line',
    data: { labels: ['1', '2', '3', '4', '5', '6'], datasets: [{ data: [18, 22, 19, 28, 31, 39], tension: 0.4, borderColor: 'chart-1' }] },
};
const SPARKLINE_USERS: ChartConfiguration<'bar'> = {
    type: 'bar',
    data: { labels: ['1', '2', '3', '4', '5', '6'], datasets: [{ data: [140, 210, 185, 240, 290, 320], backgroundColor: 'success', borderRadius: 3 }] },
};
const SPARKLINE_BOUNCE: ChartConfiguration<'line'> = {
    type: 'line',
    data: { labels: ['1', '2', '3', '4', '5', '6'], datasets: [{ data: [34, 31, 29, 27, 24, 21], tension: 0.4, borderColor: 'destructive' }] },
};

export function ChartMixedSparklineDemo() {
    const mixedConfig = React.useMemo<ChartConfiguration>(
        () => ({
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
                datasets: [
                    { type: 'bar', label: 'Order Volume', data: [420, 510, 480, 620, 710, 690, 840], borderRadius: 6, yAxisID: 'y' },
                    { type: 'line', label: 'Conversion (%)', data: [2.4, 2.8, 2.7, 3.2, 3.6, 3.5, 4.1], tension: 0.35, yAxisID: 'y1' },
                ],
            },
            options: {
                scales: {
                    y: { position: 'left' },
                    y1: { position: 'right', grid: { drawOnChartArea: false } },
                },
            },
        }),
        [],
    );

    return (
        <div className="w-full max-w-2xl space-y-4">
            <VibeChart config={mixedConfig} height={220} label="Order volume and conversion rate mixed chart" />
            <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <Stat label="Total Revenue" value="$84,210" change="+14.2%" trend="up">
                    <div className="mt-2">
                        <VibeChart config={SPARKLINE_REVENUE} sparkline height={52} label="Revenue trend sparkline" />
                    </div>
                </Stat>
                <Stat label="Active Signups" value="1,482" change="+9.8%" trend="up">
                    <div className="mt-2">
                        <VibeChart config={SPARKLINE_USERS} sparkline height={52} label="Signups sparkline" />
                    </div>
                </Stat>
                <Stat label="Bounce Rate" value="21.4%" change="-3.1%" trend="down">
                    <div className="mt-2">
                        <VibeChart config={SPARKLINE_BOUNCE} sparkline height={52} label="Bounce rate sparkline" />
                    </div>
                </Stat>
            </div>
        </div>
    );
}

export function ChartDatasetDemo() {
    const [dataset, setDataset] = React.useState<'revenue' | 'latency'>('revenue');

    const chartData = React.useMemo(
        () =>
            dataset === 'revenue'
                ? {
                      labels: ['Q1', 'Q2', 'Q3', 'Q4'],
                      datasets: [{ label: 'ARR ($k)', data: [42, 68, 91, 128], borderRadius: 6 }],
                  }
                : {
                      labels: ['Mon', 'Tue', 'Wed', 'Thu'],
                      datasets: [{ label: 'p99 ms', data: [14.2, 11.8, 12.6, 9.4], tension: 0.35 }],
                  },
        [dataset],
    );

    return (
        <div className="w-full max-w-xl space-y-4">
            <ButtonGroup>
                <Button size="xs" variant={dataset === 'revenue' ? 'primary' : 'secondary'} onClick={() => setDataset('revenue')}>
                    Quarterly ARR (Bar)
                </Button>
                <Button size="xs" variant={dataset === 'latency' ? 'primary' : 'secondary'} onClick={() => setDataset('latency')}>
                    API Latency (Line)
                </Button>
            </ButtonGroup>
            <VibeChart
                type={dataset === 'revenue' ? 'bar' : 'line'}
                data={chartData}
                height={240}
                label="Shorthand type and data reactive switching chart"
            />
        </div>
    );
}

export function ChartColorsDemo() {
    const palette = React.useMemo(() => getDefaultChartPalette(), []);
    const tokenNames = ['chart-1', 'chart-2', 'chart-3', 'chart-4', 'chart-5'];

    return (
        <div className="w-full max-w-2xl space-y-4">
            <div className="flex flex-wrap items-center gap-2">
                {tokenNames.map((token, idx) => (
                    <span
                        key={token}
                        className="inline-flex items-center gap-1.5 rounded-md border border-border bg-card px-2.5 py-1 text-xs font-mono"
                    >
                        <span
                            className="size-2.5 rounded-full border border-black/10"
                            style={{ backgroundColor: palette[idx] || resolveVibeColor(token) }}
                        />
                        {token}
                    </span>
                ))}
            </div>
            <VibeChart
                height={220}
                type="line"
                data={{
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
                    datasets: [
                        { label: 'Success Rate', data: [84, 88, 91, 94, 97], borderColor: 'success', backgroundColor: 'success/20', fill: true, tension: 0.35 },
                        { label: 'Alert Load', data: [24, 18, 21, 14, 11], borderColor: 'destructive', backgroundColor: 'destructive/15', fill: true, tension: 0.35 },
                    ],
                }}
                label="Semantic color tokens with slash alpha opacity"
            />
        </div>
    );
}

export function ChartCustomScalesDemo() {
    const [selectedPoint, setSelectedPoint] = React.useState<string>('Click any bar or point to inspect details');
    const labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
    const revenues = [45, 58, 72, 69, 88, 104];
    const growths = [12, 28, 24, -4, 27, 18];

    const config = React.useMemo<ChartConfiguration>(
        () => ({
            type: 'bar',
            data: {
                labels,
                datasets: [
                    { type: 'bar', label: 'Gross Revenue ($k)', data: revenues, yAxisID: 'y', borderRadius: 6 },
                    { type: 'line', label: 'MoM Growth (%)', data: growths, yAxisID: 'y1', tension: 0.35 },
                ],
            },
            options: {
                onClick: (_event, elements) => {
                    if (!elements.length) return;
                    const first = elements[0];
                    const month = labels[first.index] ?? '';
                    const val = first.datasetIndex === 0 ? `$${revenues[first.index]}k` : `${growths[first.index]}%`;
                    setSelectedPoint(`Selected: ${month} — ${val}`);
                },
                scales: {
                    y: {
                        position: 'left',
                        ticks: {
                            callback: (value) => `$${value}k`,
                        },
                    },
                    y1: {
                        position: 'right',
                        grid: { drawOnChartArea: false },
                        ticks: {
                            callback: (value) => `${value}%`,
                        },
                    },
                },
            },
        }),
        [],
    );

    return (
        <div className="w-full max-w-2xl space-y-3">
            <VibeChart config={config} height={240} label="Formatted dual Y-axis chart with click drilldown" />
            <div className="flex items-center justify-between gap-2 rounded-lg border border-border bg-muted/40 px-3 py-2 text-xs">
                <span className="font-mono text-foreground">{selectedPoint}</span>
                <Badge variant="outline" size="xs">onClick</Badge>
            </div>
        </div>
    );
}

export function ChartZoomPanDemo() {
    const chartRef = React.useRef<VibeChartHandle>(null);
    const [status, setStatus] = React.useState('Drag or scroll wheel to zoom horizontally');

    const config = React.useMemo<ChartConfiguration<'line'>>(
        () => ({
            type: 'line',
            data: {
                labels: Array.from({ length: 24 }, (_, idx) => `Day ${idx + 1}`),
                datasets: [
                    {
                        label: 'Daily Traffic (k)',
                        data: [22, 26, 24, 31, 35, 29, 38, 44, 41, 48, 52, 49, 57, 61, 58, 64, 69, 63, 72, 76, 71, 80, 84, 89],
                        tension: 0.35,
                        fill: true,
                        borderColor: 'chart-1',
                        backgroundColor: 'chart-1/20',
                    },
                ],
            },
        }),
        [],
    );

    return (
        <div className="w-full max-w-2xl space-y-3">
            <div className="flex flex-wrap items-center justify-between gap-2">
                <ButtonGroup>
                    <Button size="xs" variant="secondary" onClick={() => chartRef.current?.zoom(1.25)} aria-label="Zoom In">
                        Zoom In +
                    </Button>
                    <Button size="xs" variant="secondary" onClick={() => chartRef.current?.zoom(0.8)} aria-label="Zoom Out">
                        Zoom Out −
                    </Button>
                    <Button size="xs" variant="secondary" onClick={() => chartRef.current?.pan({ x: -60 })}>
                        Pan ←
                    </Button>
                    <Button size="xs" variant="secondary" onClick={() => chartRef.current?.pan({ x: 60 })}>
                        Pan →
                    </Button>
                    <Button size="xs" variant="secondary" onClick={() => chartRef.current?.resetZoom()}>
                        Reset
                    </Button>
                </ButtonGroup>
                <Button
                    size="xs"
                    variant="secondary"
                    onClick={() => {
                        const ok = chartRef.current?.download('traffic-throughput.png');
                        setStatus(ok ? 'Downloaded traffic-throughput.png' : 'Export unavailable in current runtime');
                    }}
                >
                    Download PNG
                </Button>
            </div>
            <VibeChart ref={chartRef} config={config} zoom height={240} label="Zoomable and pannable traffic telemetry chart" />
            <p className="text-xs font-mono text-muted-foreground">{status}</p>
        </div>
    );
}

export function ChartStatesDemo() {
    const [viewState, setViewState] = React.useState<'loaded' | 'loading' | 'empty'>('loaded');

    return (
        <div className="w-full max-w-2xl space-y-4">
            <ButtonGroup>
                <Button size="xs" variant={viewState === 'loaded' ? 'primary' : 'secondary'} onClick={() => setViewState('loaded')}>
                    Live Data
                </Button>
                <Button size="xs" variant={viewState === 'loading' ? 'primary' : 'secondary'} onClick={() => setViewState('loading')}>
                    Loading Skeleton
                </Button>
                <Button size="xs" variant={viewState === 'empty' ? 'primary' : 'secondary'} onClick={() => setViewState('empty')}>
                    Empty Query
                </Button>
            </ButtonGroup>

            {viewState === 'empty' ? (
                <ChartEmpty
                    height="clamp(200px, 32vw, 280px)"
                    title="No Transaction Metrics Found"
                    description="No sales records match the selected period filter. Expand the date range or reset filters."
                    action={
                        <Button size="sm" variant="secondary" onClick={() => setViewState('loaded')}>
                            Restore Sample Data
                        </Button>
                    }
                />
            ) : (
                <VibeChart
                    loading={viewState === 'loading'}
                    height="clamp(200px, 32vw, 280px)"
                    config={CHART_CONFIGS.bar}
                    label="Chart states demonstration"
                />
            )}
        </div>
    );
}

export function ChartPluginsDemo() {
    const backdropPlugin = React.useMemo<Plugin<'bar'>>(
        () => ({
            id: 'vibeBackdropHighlight',
            beforeDraw(chart) {
                const { ctx, chartArea } = chart;
                if (!chartArea) return;
                ctx.save();
                ctx.fillStyle = resolveVibeColor('secondary', undefined, 0.35, chart.canvas);
                ctx.fillRect(chartArea.left, chartArea.top, chartArea.width, chartArea.height);
                ctx.restore();
            },
        }),
        [],
    );

    const config = React.useMemo<ChartConfiguration<'bar'>>(
        () => ({
            type: 'bar',
            data: {
                labels: ['10 Requests', '100 Requests', '1K Requests', '10K Requests', '100K Requests'],
                datasets: [{ label: 'Queued Jobs', data: [12, 85, 640, 4200, 38000], borderRadius: 6 }],
            },
            plugins: [backdropPlugin],
            options: {
                plugins: {
                    title: { display: true, text: 'Logarithmic Queue Throughput (Q1–Q4)' },
                    subtitle: { display: true, text: 'Rendered with native plugins.title, plugins.subtitle & beforeDraw' },
                    legend: { position: 'bottom' },
                },
                scales: {
                    y: { type: 'logarithmic', min: 10 },
                },
            },
        }),
        [backdropPlugin],
    );

    return (
        <div className="w-full max-w-2xl">
            <VibeChart config={config} height={260} label="Logarithmic throughput chart with inline beforeDraw plugin" />
        </div>
    );
}

export function ChartPerformanceDemo() {
    const [runKey, setRunKey] = React.useState(0);

    const decimationPoints = React.useMemo(
        () =>
            Array.from({ length: 600 }, (_, i) => ({
                x: i,
                y: Math.round(50 + Math.sin(i / 14) * 28 + Math.cos(i / 5) * 10),
            })),
        [],
    );

    const config = React.useMemo<ChartConfiguration<'line'>>(
        () => ({
            type: 'line',
            data: {
                datasets: [
                    {
                        label: `600 Telemetry Samples (LTTB #${runKey + 1})`,
                        data: decimationPoints as unknown as number[],
                        borderColor: 'chart-1',
                        borderWidth: 1.75,
                        pointRadius: 0,
                    },
                ],
            },
            options: {
                parsing: false,
                animation: { duration: 650 },
                plugins: {
                    decimation: { enabled: true, algorithm: 'lttb', samples: 60 },
                },
                scales: {
                    x: { type: 'linear', title: { display: true, text: 'Sample Index (0–600)' } },
                },
            },
        }),
        [decimationPoints, runKey],
    );

    return (
        <div className="w-full max-w-2xl space-y-3">
            <div className="flex items-center justify-between">
                <Badge variant="outline" size="xs" className="font-mono">600 pts → 60 LTTB samples</Badge>
                <Button size="xs" variant="secondary" onClick={() => setRunKey((k) => k + 1)}>
                    Replay Animation
                </Button>
            </div>
            <VibeChart key={runKey} config={config} height={230} label="LTTB decimated telemetry series" />
        </div>
    );
}

export function ChartA11yDemo() {
    const fallbackRows = [
        { priority: 'Critical', count: 8 },
        { priority: 'High', count: 19 },
        { priority: 'Medium', count: 34 },
        { priority: 'Low', count: 58 },
    ];

    return (
        <div className="w-full max-w-2xl space-y-3">
            <VibeChart
                type="bar"
                height={220}
                label="Bar chart showing support ticket counts by priority: Critical 8, High 19, Medium 34, Low 58"
                data={{
                    labels: fallbackRows.map((r) => r.priority),
                    datasets: [{ label: 'Tickets', data: fallbackRows.map((r) => r.count), borderRadius: 6 }],
                }}
                fallback={
                    <table>
                        <caption>Support ticket counts by priority</caption>
                        <thead>
                            <tr>
                                <th scope="col">Priority</th>
                                <th scope="col">Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            {fallbackRows.map((row) => (
                                <tr key={row.priority}>
                                    <td>{row.priority}</td>
                                    <td>{row.count}</td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                }
            />
            <p className="text-xs text-muted-foreground">
                Inspect the DOM: <code className="font-mono">label</code> forwards to <code className="font-mono">&lt;canvas role=&quot;img&quot; aria-label&gt;</code> with a semantic fallback <code className="font-mono">&lt;table&gt;</code> inside.
            </p>
        </div>
    );
}
