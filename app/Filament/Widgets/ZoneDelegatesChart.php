<?php

namespace App\Filament\Widgets;

use DB;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\HtmlString;

class ZoneDelegatesChart extends ChartWidget
{
    protected static ?string $heading = 'Total Count';

    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 1;
    protected static ?string $maxHeight = '300px';

    public ?string $filter = null;

    protected function getFilters(): ?array
    {
        return [
            null => 'All Roles',
            'delegate' => 'Delegate',
            'pastor' => 'Pastor',
            'driver' => 'Driver',
            'guardian' => 'Guardian',
            'working committee' => 'Working Committee',
        ];
    }

    public function getDescription(): ?HtmlString
    {
        $query = DB::table('delegates');

        if ($this->filter) {
            $query->where('role', $this->filter);
        }

        $total = $query->count();

        return new HtmlString(sprintf(
            'Grand Total: <span class="text-xl font-bold text-primary-600">%s</span> registered %s',
            number_format($total),
            $this->filter ? strtolower($this->filter) . 's' : ''
        ));
    }

    protected function getData(): array
    {
        $query = DB::table('delegates')
            ->join('zones', 'delegates.zone_id', '=', 'zones.id')
            ->select('zones.zone_name', DB::raw('count(*) as total'))
            ->groupBy('zones.zone_name');

        if ($this->filter) {
            $query->where('delegates.role', $this->filter);
        }

        $data = $query->get();

        return [
            'datasets' => [
                [
                    'label' => 'Delegates',
                    'data' => $data->pluck('total')->toArray(),
                    'backgroundColor' => [
                        '#3b82f6',
                        '#10b981',
                        '#f59e0b',
                        '#ef4444',
                        '#8b5cf6',
                        '#ec4899',
                        '#06b6d4',
                    ],
                    'borderWidth' => 0,
                    'hoverOffset' => 4,
                ],
            ],
            'labels' => $data->pluck('zone_name')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
