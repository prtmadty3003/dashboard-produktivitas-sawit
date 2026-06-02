<?php

namespace App\Filament\Admin\Resources\Produksis\Pages;

use App\Filament\Admin\Resources\Produksis\ProduksiResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProduksis extends ListRecords
{
    protected static string $resource = ProduksiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
