<?php

namespace App\Filament\Widgets;

use App\Models\Produksi;
use Filament\Widgets\Widget;

class ProductionProgress extends Widget
{
    protected string $view = 'filament.widgets.production-progress';
    protected int | string | array $columnSpan = 'full';

    public function getOerData(): float { return 19.86; } // Logic database Anda
    public function getKerData(): float { return 19.86; }
    public function getFfbProcessed(): float { return 85.5; } // Contoh progres 85%
}