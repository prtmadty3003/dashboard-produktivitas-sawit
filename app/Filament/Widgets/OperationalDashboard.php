<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class OperationalDashboard extends Widget
{
    protected string $view = 'filament.widgets.operational-dashboard';

    // Membuat widget memenuhi lebar layar
    protected int | string | array $columnSpan = 'full';

    public function getStats(): array
    {
        return [
            [
                'label' => 'FFB Received vs Target',
                'value' => '1250',
                'unit' => 'ton',
                'target' => '1500 ton',
                'percentage' => 83.3,
                'trend' => '83.3%',
                'icon' => 'heroicon-o-truck',
                'color_hex' => '#10b981', // Hijau
                'is_up' => true,
            ],
            [
                'label' => 'Total CPO Production',
                'value' => '287.5',
                'unit' => 'ton',
                'target' => '330 ton',
                'percentage' => 87.1,
                'trend' => '87.1%',
                'icon' => 'heroicon-o-fire',
                'color_hex' => '#ef4444', // Merah
                'is_up' => true,
            ],
            [
                'label' => 'Total Kernel Production',
                'value' => '62.5',
                'unit' => 'ton',
                'target' => '75 ton',
                'percentage' => 83.3,
                'trend' => '83.3%',
                'icon' => 'heroicon-o-cube',
                'color_hex' => '#f59e0b', // Orange
                'is_up' => false,
            ],
            [
                'label' => 'Average OER %',
                'value' => '23',
                'unit' => '%',
                'target' => '22 %',
                'percentage' => 100,
                'trend' => '104.5%',
                'icon' => 'heroicon-o-chart-bar',
                'color_hex' => '#06b6d4', // Cyan
                'is_up' => true,
            ],
            [
                'label' => 'Average KER %',
                'value' => '5',
                'unit' => '%',
                'target' => '5 %',
                'percentage' => 100,
                'trend' => '100.0%',
                'icon' => 'heroicon-o-variable',
                'color_hex' => '#e91e63', // Pink Magenta
                'is_up' => true,
            ],
            [
                'label' => 'Average SER %',
                'value' => '28',
                'unit' => '%',
                'target' => '27 %',
                'percentage' => 100,
                'trend' => '103.7%',
                'icon' => 'heroicon-o-presentation-chart-line',
                'color_hex' => '#6366f1', // Indigo/Biru
                'is_up' => true,
            ],
        ];
    }
}