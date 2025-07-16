<?php

namespace App\Filament\Resources\AdminResource\Widgets;

use DB;
use Filament\Widgets\ChartWidget as BaseChartWidget;
class ChartWidget extends BaseChartWidget
{
    protected static ?string $heading = 'Delegates by Zone';
    protected static ?int $sort = 1;
    protected int | string | array $columnSpan = 'half';
    public function getHeading(): ?string
    {
        // Calculate total delegates
        $totalDelegates = DB::table('delegates')->count();
        return static::$heading . " (Total: {$totalDelegates})";
    }
    protected function getData(): array
    {
        // Query to count delegates by zone
        $data = DB::table('delegates')
            ->join('zones', 'delegates.zone_id', '=', 'zones.id')
            ->groupBy('zones.id', 'zones.zone_name')
            ->select('zones.zone_name', DB::raw('COUNT(delegates.id) as total_delegates'))
            ->orderBy('total_delegates', 'desc')
            ->get();

        // Define a color palette for zones
        $colors = [
            ['background' => '#f59e0b', 'border' => '#d97706'], // Amber (Zone 1)
            ['background' => '#10b981', 'border' => '#059669'], // Emerald (Zone 2)
            ['background' => '#3b82f6', 'border' => '#2563eb'], // Blue (Zone 3)
            ['background' => '#ef4444', 'border' => '#dc2626'], // Red (Zone 4)
            ['background' => '#8b5cf6', 'border' => '#7c3aed'], // Purple (fallback)
            ['background' => '#ec4899', 'border' => '#db2777'], // Pink (fallback)
        ];

        // Map colors to zones (cycle through colors if more zones exist)
        $backgroundColors = $data->map(function ($item, $index) use ($colors) {
            return $colors[$index % count($colors)]['background'];
        })->toArray();

        $borderColors = $data->map(function ($item, $index) use ($colors) {
            return $colors[$index % count($colors)]['border'];
        })->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Total Delegates',
                    'data' => $data->pluck('total_delegates')->toArray(),
                    'backgroundColor' => $backgroundColors,
                    'borderColor' => $borderColors,
                ],
            ],
            'labels' => $data->pluck('zone_name')->toArray(),
        ];
    }


    protected function getType(): string
    {
        return 'bar';
    }
}
