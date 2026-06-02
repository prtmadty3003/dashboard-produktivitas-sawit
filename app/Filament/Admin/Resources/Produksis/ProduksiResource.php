<?php

namespace App\Filament\Admin\Resources\Produksis;

use App\Filament\Admin\Resources\Produksis\Pages\CreateProduksi;
use App\Filament\Admin\Resources\Produksis\Pages\EditProduksi;
use App\Filament\Admin\Resources\Produksis\Pages\ListProduksis;
use App\Filament\Admin\Resources\Produksis\Schemas\ProduksiForm;
use App\Filament\Admin\Resources\Produksis\Tables\ProduksisTable;
use App\Models\Produksi;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class ProduksiResource extends Resource
{
    protected static ?string $model = Produksi::class;

    // Integrasi Icon (Menggunakan ikon grafik agar lebih profesional untuk dashboard)
    // Yang benar:
protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-rectangle-stack';

    // Integrasi Nama di Sidebar
    protected static ?string $navigationLabel = 'Data Produksi Sawit';

    // Nama label jamak untuk judul halaman dan breadcrumbs
    protected static ?string $pluralLabel = 'Data Produksi Sawit';

    protected static ?string $recordTitleAttribute = 'nama_blok';

    public static function form(Schema $schema): Schema
    {
        return ProduksiForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProduksisTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProduksis::route('/'),
            'create' => CreateProduksi::route('/create'),
            'edit' => EditProduksi::route('/{record}/edit'),
        ];
    }
}