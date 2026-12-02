<?php

namespace App\Filament\DeskWidgets;

use App\Models\MoneyReview;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Friday', (string) MoneyReview::query()->count())
                ->description('Moneyfriday records')
                ->color('primary'),
        ];
    }
}
