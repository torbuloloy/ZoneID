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

        // Build stats array dynamically
        $stats = [];

        foreach ($zones as $zoneId => $zoneName) {
            $count = $delegateCounts[$zoneId] ?? 0; // default to 0 if no data
            $stats[] = Stat::make($zoneName, $count);
        }

        return $stats;
    }
}
