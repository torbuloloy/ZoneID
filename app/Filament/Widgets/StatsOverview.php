<?php

namespace App\Filament\Widgets;

use DB;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        // Assuming 'id' 1 is Zone 1, 'id' 2 is Zone 2, etc.
        $zones = DB::table('zones')->pluck('zone_name', 'id');

        $delegateCounts = DB::table('delegates')
            ->select('zone_id', DB::raw('COUNT(*) as total'))
            ->groupBy('zone_id')
            ->pluck('total', 'zone_id');

        $stats = [];

        foreach ($zones as $zoneId => $zoneName) {
            $count = $delegateCounts[$zoneId] ?? 0;

            // Logic to determine color based on Zone ID
            $color = match ($zoneId) {
                1 => 'info',
                2 => 'success',
                3 => 'warning',
                4 => 'danger',
                default => 'gray',
            };

            $icon = $count > 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-minus';

            // Dummy chart data
            $chartData = $count > 0
                ? [rand(1, 10), rand(5, 15), $count]
                : [];

            $stats[] = Stat::make($zoneName, number_format($count))
                ->description($count > 0 ? 'Active delegates' : 'No delegates')
                ->descriptionIcon($icon)
                ->chart($chartData)
                ->color($color); // Applies the color determined above
        }

        return $stats;
    }
}
