<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Produksi;

class HomeStats extends BaseWidget
{
    protected function getStats(): array
    {
        $totalTbs = Produksi::where('jenis_produk', 'TBS')->where('status_verifikasi', 'Disetujui')->sum('berat_tonase');
        
        return [
            Stat::make('FFB Received', number_format($totalTbs, 2))
                ->description('Total weight received')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->chart([7, 3, 4, 5, 6, 3, 5, 3])
                ->color('primary'),
            Stat::make('Target', '6,994.46')
                ->description('Monthly production target')
                ->color('gray'),
            Stat::make('Shortfall', '6,994.46')
                ->description('Gap to target')
                ->color('danger'),
        ];
    }
}