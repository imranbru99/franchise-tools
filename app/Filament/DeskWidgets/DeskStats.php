<?php

namespace App\Filament\DeskWidgets;

use App\Models\FranchiseUnit;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Franchise', (string) FranchiseUnit::query()->count())
                ->description('Franchise records')
                ->color('primary'),
        ];
    }
}
