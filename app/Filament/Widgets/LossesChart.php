<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class LossesChart extends ChartWidget
{
    // Menggunakan getter agar tidak error "Cannot redeclare static"
    public function getHeading(): ?string
    {
        return 'Total Oil Losses (%)';
    }

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Losses Rate',
                    'data' => [0.27, 0.45, 0.32, 0.51, 0.38, 0.62, 0.44, 0.29, 0.55, 0.41, 0.37, 0.48], // Data Dummy
                    'backgroundColor' => '#6366f1', // Indigo Neon sesuai gambar
                    'borderRadius' => 4, // Membuat batang sedikit membulat di ujung
                    'barPercentage' => 0.6,
                ],
            ],
            'labels' => ['Q1', 'Q2', 'Q3', 'Q4', 'Q5', 'Q6', 'Q7', 'Q8', 'Q9', 'Q10', 'Q11', 'Q12'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    /**
     * Konfigurasi agar grafik terlihat "Enterprise" (Tanpa garis-garis kotak/grid)
     */
    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => false, // Menghilangkan legend agar lebih luas
                ],
            ],
            'scales' => [
                'y' => [
                    'display' => true,
                    'grid' => [
                        'display' => false, // Hilangkan garis horizontal
                    ],
                    'ticks' => [
                        'color' => '#9ca3af', // Warna teks abu-abu terang
                    ],
                ],
                'x' => [
                    'grid' => [
                        'display' => false, // Hilangkan garis vertikal
                    ],
                    'ticks' => [
                        'color' => '#9ca3af',
                    ],
                ],
            ],
        ];
    }
}