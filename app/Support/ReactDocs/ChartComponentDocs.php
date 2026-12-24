<?php

namespace App\Support\ReactDocs;

final class ChartComponentDocs
{
    /**
     * @return array<string, mixed>
     */
    public static function spec(): array
    {
        return [
            'route' => 'docs.react.chart.index',
            'groupKey' => 'data_nav',
            'secondaryBadge' => '<VibeChart>',
            'installSlug' => 'chart',
            'heroPreview' => [
                'demo' => 'chart-overview',
                'code' => <<<'TSX'
import { Card, CardContent, CardDescription, CardHeader, CardTitle, Badge, VibeChart } from '@teknovate/vibeui';

export function RevenueChart({ loading }: { loading?: boolean }) {
  return (
    <Card>
      <CardHeader className="flex flex-row items-center justify-between gap-2 pb-2">
        <div>
          <CardTitle className="text-sm">Monthly Revenue &amp; Target</CardTitle>
          <CardDescription className="text-xs">Synced automatically with Vibe color tokens</CardDescription>
        </div>
        <Badge variant="success" size="xs">+18.4% YoY</Badge>
      </CardHeader>
      <CardContent>
        <VibeChart
          height={250}
          loading={loading}
          label="Monthly revenue versus target chart"
          config={{
            type: 'bar',
            data: {
              labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
              datasets: [
                { type: 'bar', label: 'Revenue ($k)', data: [42, 58, 64, 79, 91, 114], borderRadius: 6 },
                { type: 'line', label: 'Target ($k)', data: [40, 52, 60, 72, 84, 98], tension: 0.35 },
              ],
            },
          }}
        />
      </CardContent>
    </Card>
  );
}
TSX,
            ],
            'usage' => [
                'descKey' => 'components.chart.usage.desc',
                'code' => <<<'TSX'
import { VibeChart } from '@teknovate/vibeui';

export function Example() {
  return (
    <VibeChart
      height={240}
      label="Monthly growth"
      config={{
        type: 'line',
        data: { labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'], datasets: [{ label: 'Growth', data: [12, 24, 32, 48, 56, 74] }] },
      }}
    />
  );
}
TSX,
            ],
            'sections' => [
                [
                    'id' => 'variants',
                    'titleKey' => 'components.chart.sections.variants.title',
                    'descKey' => 'components.chart.sections.variants.desc',
                    'previews' => [
                        ['title' => 'type="bar"', 'demo' => 'chart-variant-bar', 'code' => '<VibeChart config={{ type: "bar", data }} height={250} />'],
                        ['title' => 'type="line"', 'demo' => 'chart-variant-line', 'code' => '<VibeChart config={{ type: "line", data }} height={250} />'],
                        ['title' => 'type="doughnut"', 'demo' => 'chart-variant-doughnut', 'code' => '<VibeChart config={{ type: "doughnut", data }} height={250} />'],
                    ],
                ],
                [
                    'id' => 'bar-variations',
                    'titleKey' => 'components.chart.sections.bar_variations.title',
                    'descKey' => 'components.chart.sections.bar_variations.desc',
                    'demo' => 'chart-bar-variations',
                    'code' => <<<'TSX'
import { VibeChart } from '@teknovate/vibeui';

export function HorizontalStackedBars() {
  return (
    <VibeChart
      height={250}
      config={{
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
      }}
    />
  );
}
TSX,
                ],
                [
                    'id' => 'line-variations',
                    'titleKey' => 'components.chart.sections.line_variations.title',
                    'descKey' => 'components.chart.sections.line_variations.desc',
                    'demo' => 'chart-line-variations',
                    'code' => <<<'TSX'
import { VibeChart } from '@teknovate/vibeui';

export function AreaBoundaryLineChart() {
  return (
    <VibeChart
      height={250}
      config={{
        type: 'line',
        data: {
          labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
          datasets: [{
            label: 'Net Margin (%)',
            data: [14, 22, -8, -12, 18, 28],
            tension: 0.35,
            borderColor: 'chart-1',
            fill: { target: 'origin', above: 'rgba(16, 185, 129, 0.22)', below: 'rgba(239, 68, 68, 0.22)' },
          }],
        },
      }}
    />
  );
}
TSX,
                ],
                [
                    'id' => 'radial-relational',
                    'titleKey' => 'components.chart.sections.radial_relational.title',
                    'descKey' => 'components.chart.sections.radial_relational.desc',
                    'demo' => 'chart-radial-relational',
                    'code' => <<<'TSX'
import { VibeChart } from '@teknovate/vibeui';

export function CapabilityRadar() {
  return (
    <VibeChart
      height={260}
      config={{
        type: 'radar',
        data: {
          labels: ['Speed', 'Reliability', 'Security', 'DX', 'A11y', 'Testing'],
          datasets: [
            { label: 'v2.4', data: [88, 92, 95, 89, 96, 91], borderColor: 'chart-1', backgroundColor: 'chart-1/20' },
          ],
        },
      }}
    />
  );
}
TSX,
                ],
                [
                    'id' => 'mixed-sparkline',
                    'titleKey' => 'components.chart.sections.mixed_sparkline.title',
                    'descKey' => 'components.chart.sections.mixed_sparkline.desc',
                    'demo' => 'chart-mixed-sparkline',
                    'code' => <<<'TSX'
import { Stat, VibeChart } from '@teknovate/vibeui';

export function MetricsWithSparklines() {
  return (
    <div className="space-y-4">
      <VibeChart
        height={220}
        config={{
          type: 'bar',
          data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr'],
            datasets: [
              { type: 'bar', label: 'Orders', data: [420, 510, 480, 620], yAxisID: 'y' },
              { type: 'line', label: 'Conversion (%)', data: [2.4, 2.8, 2.7, 3.2], yAxisID: 'y1' },
            ],
          },
          options: { scales: { y: { position: 'left' }, y1: { position: 'right', grid: { drawOnChartArea: false } } } },
        }}
      />
      <Stat label="Total Revenue" value="$84,210" change="+14.2%" trend="up">
        <VibeChart type="line" data={{ labels: ['1', '2', '3', '4'], datasets: [{ data: [18, 22, 28, 39] }] }} sparkline height={52} />
      </Stat>
    </div>
  );
}
TSX,
                ],
                [
                    'id' => 'dataset-switching',
                    'titleKey' => 'components.chart.sections.dataset.title',
                    'descKey' => 'components.chart.sections.dataset.desc',
                    'demo' => 'chart-dataset',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { Button, VibeChart } from '@teknovate/vibeui';

export function ShorthandSwitchingChart() {
  const [kind, setKind] = useState<'bar' | 'line'>('bar');
  return (
    <div className="space-y-4">
      <Button variant="secondary" onClick={() => setKind((k) => (k === 'bar' ? 'line' : 'bar'))}>
        Switch Type ({kind})
      </Button>
      <VibeChart
        type={kind}
        height={240}
        data={{ labels: ['Q1', 'Q2', 'Q3', 'Q4'], datasets: [{ label: 'ARR', data: [42, 68, 91, 128] }] }}
      />
    </div>
  );
}
TSX,
                ],
                [
                    'id' => 'oklch-colors',
                    'titleKey' => 'components.chart.sections.colors.title',
                    'descKey' => 'components.chart.sections.colors.desc',
                    'demo' => 'chart-colors',
                    'code' => <<<'TSX'
import { VibeChart } from '@teknovate/vibeui';

export function TokenAwareChart() {
  return (
    <VibeChart
      height={220}
      type="line"
      data={{
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
        datasets: [
          { label: 'Success Rate', data: [84, 88, 91, 94, 97], borderColor: 'success', backgroundColor: 'success/20', fill: true },
          { label: 'Alert Load', data: [24, 18, 21, 14, 11], borderColor: 'destructive', backgroundColor: 'destructive/15', fill: true },
        ],
      }}
    />
  );
}
TSX,
                ],
                [
                    'id' => 'custom-scales',
                    'titleKey' => 'components.chart.sections.custom_scales.title',
                    'descKey' => 'components.chart.sections.custom_scales.desc',
                    'demo' => 'chart-custom-scales',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { VibeChart } from '@teknovate/vibeui';

export function InteractiveDrilldownChart() {
  const [selected, setSelected] = useState('Click any point');
  const labels = ['Jan', 'Feb', 'Mar', 'Apr'];
  const values = [45, 58, 72, 88];

  return (
    <VibeChart
      height={240}
      config={{
        type: 'bar',
        data: { labels, datasets: [{ label: 'Revenue ($k)', data: values, borderRadius: 6 }] },
        options: {
          onClick: (_e, elements) => {
            if (!elements.length) return;
            const i = elements[0].index;
            setSelected(`${labels[i]}: $${values[i]}k`);
          },
          scales: { y: { ticks: { callback: (v) => `$${v}k` } } },
        },
      }}
    />
  );
}
TSX,
                ],
                [
                    'id' => 'zoom-pan',
                    'titleKey' => 'components.chart.sections.zoom_pan.title',
                    'descKey' => 'components.chart.sections.zoom_pan.desc',
                    'demo' => 'chart-zoom-pan',
                    'callout' => [
                        'variant' => 'info',
                        'titleKey' => 'components.chart.sections.zoom_pan.callout_title',
                        'bodyKey' => 'components.chart.sections.zoom_pan.callout_body',
                    ],
                    'code' => <<<'TSX'
import { useRef } from 'react';
import { Button, ButtonGroup, VibeChart, type VibeChartHandle } from '@teknovate/vibeui';

export function ZoomableTelemetryChart({ config }) {
  const chartRef = useRef<VibeChartHandle>(null);

  return (
    <div className="space-y-3">
      <ButtonGroup>
        <Button variant="secondary" onClick={() => chartRef.current?.zoom(1.25)}>Zoom In</Button>
        <Button variant="secondary" onClick={() => chartRef.current?.zoom(0.8)}>Zoom Out</Button>
        <Button variant="secondary" onClick={() => chartRef.current?.resetZoom()}>Reset</Button>
        <Button variant="secondary" onClick={() => chartRef.current?.download('telemetry.png')}>Download PNG</Button>
      </ButtonGroup>
      <VibeChart ref={chartRef} zoom height={240} config={config} />
    </div>
  );
}
TSX,
                ],
                [
                    'id' => 'states-responsive',
                    'titleKey' => 'components.chart.sections.states.title',
                    'descKey' => 'components.chart.sections.states.desc',
                    'demo' => 'chart-states',
                    'code' => <<<'TSX'
import { ChartEmpty, VibeChart } from '@teknovate/vibeui';

export function ChartWithStates({ loading, rows }) {
  if (!loading && rows.length === 0) {
    return <ChartEmpty height="clamp(200px, 32vw, 280px)" title="No metrics found" description="Try widening your date filter." />;
  }

  return (
    <VibeChart
      loading={loading}
      height="clamp(200px, 32vw, 280px)"
      type="bar"
      data={{ labels: rows.map((r) => r.label), datasets: [{ label: 'Total', data: rows.map((r) => r.value) }] }}
    />
  );
}
TSX,
                ],
                [
                    'id' => 'scales-plugins',
                    'titleKey' => 'components.chart.sections.plugins.title',
                    'descKey' => 'components.chart.sections.plugins.desc',
                    'demo' => 'chart-plugins',
                    'code' => <<<'TSX'
import { useMemo } from 'react';
import type { Plugin } from 'chart.js';
import { VibeChart, resolveVibeColor } from '@teknovate/vibeui';

export function LogarithmicWithPlugin({ config }) {
  const backdropPlugin = useMemo<Plugin<'bar'>>(() => ({
    id: 'vibeBackdropHighlight',
    beforeDraw(chart) {
      const { ctx, chartArea } = chart;
      if (!chartArea) return;
      ctx.save();
      ctx.fillStyle = resolveVibeColor('secondary', undefined, 0.35, chart.canvas);
      ctx.fillRect(chartArea.left, chartArea.top, chartArea.width, chartArea.height);
      ctx.restore();
    },
  }), []);

  return <VibeChart height={260} config={{ ...config, plugins: [backdropPlugin] }} />;
}
TSX,
                ],
                [
                    'id' => 'performance-decimation',
                    'titleKey' => 'components.chart.sections.performance.title',
                    'descKey' => 'components.chart.sections.performance.desc',
                    'demo' => 'chart-performance',
                    'code' => <<<'TSX'
import { VibeChart } from '@teknovate/vibeui';

export function DecimatedTelemetryChart({ points }: { points: Array<{ x: number; y: number }> }) {
  return (
    <VibeChart
      height={230}
      config={{
        type: 'line',
        data: { datasets: [{ label: '600 Samples (LTTB)', data: points as never, pointRadius: 0 }] },
        options: {
          parsing: false,
          plugins: { decimation: { enabled: true, algorithm: 'lttb', samples: 60 } },
          scales: { x: { type: 'linear' } },
        },
      }}
    />
  );
}
TSX,
                ],
                [
                    'id' => 'accessibility',
                    'titleKey' => 'components.chart.sections.a11y.title',
                    'descKey' => 'components.chart.sections.a11y.desc',
                    'demo' => 'chart-a11y',
                    'code' => <<<'TSX'
import { VibeChart } from '@teknovate/vibeui';

export function AccessibleChart({ rows }: { rows: Array<{ priority: string; count: number }> }) {
  return (
    <VibeChart
      type="bar"
      height={220}
      label="Ticket counts by priority"
      data={{ labels: rows.map((r) => r.priority), datasets: [{ label: 'Tickets', data: rows.map((r) => r.count) }] }}
      fallback={
        <table>
          <thead><tr><th>Priority</th><th>Count</th></tr></thead>
          <tbody>{rows.map((r) => <tr key={r.priority}><td>{r.priority}</td><td>{r.count}</td></tr>)}</tbody>
        </table>
      }
    />
  );
}
TSX,
                ],
            ],
            'props' => [
                ['id', 'string', '—', 'components.chart.props.id'],
                ['config', 'ChartConfiguration<TType>', '—', 'components.chart.props.config'],
                ['type', "ChartType ('line' | 'bar' | 'doughnut' | 'pie' | 'radar' | 'polarArea' | 'scatter' | 'bubble')", "'line'", 'components.chart.props.type'],
                ['data', 'ChartData<TType>', '—', 'components.chart.props.data'],
                ['options', 'ChartOptions<TType>', '—', 'components.chart.props.options'],
                ['sparkline', 'boolean', 'false', 'components.chart.props.sparkline'],
                ['zoom', 'boolean | Record<string, unknown>', 'false', 'components.chart.props.zoom'],
                ['height', 'number | string', '300', 'components.chart.props.height'],
                ['loading', 'boolean', 'false', 'components.chart.props.loading'],
                ['label', 'string', '—', 'components.chart.props.label'],
                ['ariaLabel', 'string', "'Interactive chart'", 'components.chart.props.ariaLabel'],
                ['fallback', 'ReactNode', '—', 'components.chart.props.fallback'],
                ['className', 'string', '—', 'components.chart.props.className'],
            ],
            'propGroups' => [
                [
                    'id' => 'chart-ref-handle',
                    'titleKey' => 'components.chart.propGroups.handle.title',
                    'descKey' => 'components.chart.propGroups.handle.desc',
                    'headersKey' => 'components.chart.propGroups.handle.headers',
                    'items' => [
                        ['getChart', '() => Chart | null', 'components.chart.propGroups.handle.items.getChart'],
                        ['getCanvas', '() => HTMLCanvasElement | null', 'components.chart.propGroups.handle.items.getCanvas'],
                        ['zoom', '(factor?: number) => void', 'components.chart.propGroups.handle.items.zoom'],
                        ['resetZoom', '() => void', 'components.chart.propGroups.handle.items.resetZoom'],
                        ['pan', '(amount: number | { x?: number; y?: number }) => void', 'components.chart.propGroups.handle.items.pan'],
                        ['download', "(filename?: string) => boolean", 'components.chart.propGroups.handle.items.download'],
                        ['update', '(mode?: UpdateMode) => void', 'components.chart.propGroups.handle.items.update'],
                    ],
                ],
                [
                    'id' => 'chart-theme-helpers',
                    'titleKey' => 'components.chart.propGroups.theme.title',
                    'descKey' => 'components.chart.propGroups.theme.desc',
                    'headersKey' => 'components.chart.propGroups.theme.headers',
                    'items' => [
                        ['applyVibeChartTheme', '(userConfig, target?) => ChartConfiguration', 'components.chart.propGroups.theme.items.applyVibeChartTheme'],
                        ['getDefaultChartPalette', '(isDark?, target?) => string[]', 'components.chart.propGroups.theme.items.getDefaultChartPalette'],
                        ['resolveVibeColor', '(token, isDark?, alpha?, target?) => string', 'components.chart.propGroups.theme.items.resolveVibeColor'],
                        ['isVibeDarkActive', '(target?) => boolean', 'components.chart.propGroups.theme.items.isVibeDarkActive'],
                        ['cloneChartConfig', '<T>(value: T) => T', 'components.chart.propGroups.theme.items.cloneChartConfig'],
                    ],
                ],
            ],
        ];
    }
}
