<?php

namespace App\Filament\Widgets;

use DB;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        // Get all zones from the database
        $zones = DB::table('zones')->pluck('zone_name', 'id');

        // Count delegates per zone
        $delegateCounts = DB::table('delegates')
            ->select('zone_id', DB::raw('COUNT(*) as total'))
            ->groupBy('zone_id')
            ->pluck('total', 'zone_id'); // [zone_id => count]

        $stats = [];

        foreach ($zones as $zoneId => $zoneName) {
            $count = $delegateCounts[$zoneId] ?? 0;

            // Add description dynamically
            $description = $count > 0 ? "{$count} delegates" : "No delegates yet";

            // Choose icon based on count
            $descriptionIcon = $count > 0
                ? 'heroicon-m-arrow-trending-up'
                : 'heroicon-m-minus';

            // Conditional color
            $color = $count > 0 ? 'success' : 'danger';

            $stats[] = Stat::make($zoneName, $count)
                ->description($description)
                ->descriptionIcon($descriptionIcon)
                ->color($color);
        }

        return $stats;
    }
}
