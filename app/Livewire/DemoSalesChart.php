<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\SalesMetric;
use Livewire\Component;

class DemoSalesChart extends Component
{
    public string $quarter = 'all';

    public string $orientation = 'vertical';

    public string $metric = 'revenue';

    public function updated(string $property): void
    {
        if (in_array($property, ['quarter', 'orientation', 'metric'], true)) {
            $this->dispatch('demo-sales-chart-updated', payload: $this->buildChartPayload());
        }
    }

    /**
     * Build a Chart.js configuration payload from SalesMetric records.
     *
     * @return array<string, mixed>
     */
    public function buildChartPayload(): array
    {
        $rows = SalesMetric::where('category', 'Semua Kategori')
            ->orderBy('id')
            ->get();

        $sliced = match ($this->quarter) {
            'h1' => $rows->slice(0, 6)->values(),
            'h2' => $rows->slice(6, 6)->values(),
            default => $rows->values(),
        };

        $isOrders = $this->metric === 'orders_count';
        $colorToken = match ($this->metric) {
            'profit' => 'chart-2',
            'orders_count' => 'chart-3',
            default => 'chart-1',
        };

        $labelText = match ($this->metric) {
            'profit' => __('docs/chart.livewire_demo.metrics.profit'),
            'orders_count' => __('docs/chart.livewire_demo.metrics.orders'),
            default => __('docs/chart.livewire_demo.metrics.revenue'),
        };

        $values = $sliced->pluck($this->metric)->map(
            fn ($v) => $isOrders ? (int) $v : round(((float) $v) / 1000000, 1)
        )->toArray();

        $isHorizontal = $this->orientation === 'horizontal';

        return [
            'type' => 'bar',
            'data' => [
                'labels' => $sliced->pluck('month')->toArray(),
                'datasets' => [
                    [
                        'label' => $labelText,
                        'data' => $values,
                        'borderColor' => $colorToken,
                        'backgroundColor' => $colorToken.'/75',
                        'borderWidth' => 1.5,
                        'borderRadius' => 6,
                    ],
                ],
            ],
            'options' => [
                'indexAxis' => $isHorizontal ? 'y' : 'x',
                'plugins' => [
                    'tooltip' => [
                        'prefix' => $isOrders ? '' : 'Rp ',
                        'suffix' => $isOrders ? (' '.__('docs/chart.livewire_demo.unit_orders')) : ' Jt',
                    ],
                ],
            ],
        ];
    }

    public function render()
    {
        return view('livewire.demo-sales-chart', [
            'initialConfig' => $this->buildChartPayload(),
        ]);
    }
}
