<?php

namespace App\Filament\DeskWidgets;

use App\Models\GrowthMetric;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Growth', (string) GrowthMetric::query()->count())
                ->description('Growthline records')
                ->color('primary'),
        ];
    }
}
