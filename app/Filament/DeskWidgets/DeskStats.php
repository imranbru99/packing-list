<?php

namespace App\Filament\DeskWidgets;

use App\Models\PackItem;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Pack', (string) PackItem::query()->count())
                ->description('Packlist records')
                ->color('primary'),
        ];
    }
}
