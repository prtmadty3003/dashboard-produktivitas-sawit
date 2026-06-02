<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class ProduksiChart extends ChartWidget
{
    // Menggunakan fungsi getter (Paling Aman & Profesional)
    public function getHeading(): ?string
    {
        return 'Tren Pertumbuhan Produksi Kelapa Sawit (Ton)';
    }

    // Properti maxHeight TIDAK boleh static
    protected ?string $maxHeight = '300px'; 

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Produksi TBS',
                    'data' => [45, 52, 38, 65, 48, 70, 55],
                    'backgroundColor' => 'rgba(233, 30, 99, 0.2)', 
                    'borderColor' => '#E91E63', // Magenta Figma
                    'fill' => 'start',
                    'tension' => 0.4,
                ],
            ],
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}