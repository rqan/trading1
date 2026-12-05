<?php

namespace App\Filament\Widgets;

use App\Models\Casting;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TopMoversWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $topUp = Casting::orderBy('cached_trend_7d', 'desc')->first();
        $topDown = Casting::orderBy('cached_trend_7d', 'asc')->first();

        return [
            Stat::make('Top Gainer (7H)', $topUp ? $topUp->name : '-')
                ->description($topUp ? '+'.$topUp->cached_trend_7d.'%' : '')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('Top Loser (7H)', $topDown ? $topDown->name : '-')
                ->description($topDown ? $topDown->cached_trend_7d.'%' : '')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('danger'),
        ];
    }
}
