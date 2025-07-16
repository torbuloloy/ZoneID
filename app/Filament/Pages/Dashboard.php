<?php

namespace App\Filament\Pages;

use App\Filament\Admin\Widgets\DelegatesByZoneChart;

class Dashboard extends \Filament\Pages\Dashboard
{
    protected function getHeaderWidgets(): array
    {
        return [
            DelegatesByZoneChart::class,
        ];
    }
}
