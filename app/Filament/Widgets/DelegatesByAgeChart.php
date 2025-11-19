<?php

namespace App\Filament\Widgets;

use App\Models\Delegates;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class DelegatesByAgeChart extends ChartWidget
{
    protected static ?string $heading = 'Count by Age';
    protected static ?int $sort = 2;
    protected static ?string $maxHeight = '300px';
    protected int | string | array $columnSpan = '1';

    protected function getData(): array
    {

        $data = Delegates::query()
            ->select('age', DB::raw('count(*) as count'))
            ->groupBy('age')
            ->orderBy('age')
            ->pluck('count', 'age')
            ->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Number of Delegates',
                    'data' => array_values($data),
                    'borderColor' => '#f97316',
                    'backgroundColor' => 'rgba(249, 115, 22, 0.1)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],
            'labels' => array_keys($data),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
