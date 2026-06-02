<?php

namespace App\Filament\Admin\Resources\Produksis;

use App\Filament\Admin\Resources\Produksis\Pages\CreateProduksi;
use App\Filament\Admin\Resources\Produksis\Pages\EditProduksi;
use App\Filament\Admin\Resources\Produksis\Pages\ListProduksis;
use App\Filament\Admin\Resources\Produksis\Schemas\ProduksiForm;
use App\Models\Produksi;
use BackedEnum;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Auth;

class ProduksiResource extends Resource
{
    protected static ?string $model = Produksi::class;

    // Type hint string|BackedEnum|null untuk menghindari error P1077
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel = 'Data Produksi Sawit';

    protected static ?string $pluralLabel = 'Data Produksi Sawit';

    protected static ?string $recordTitleAttribute = 'nama_blok';

    public static function form(Schema $schema): Schema
    {
        return ProduksiForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tanggal_panen')
                    ->label('Tanggal Panen')
                    ->date()
                    ->sortable(),
                TextColumn::make('nama_blok')
                    ->label('Nama Blok')
                    ->searchable(),
                TextColumn::make('jenis_produk')
                    ->label('Jenis Produk')
                    ->badge(),
                TextColumn::make('berat_tonase')
                    ->label('Berat (Ton)')
                    ->numeric(),
                TextColumn::make('status_verifikasi')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Menunggu' => 'warning',
                        'Disetujui' => 'success',
                        'Ditolak' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->actions([
                // Verifikasi Manager
                Action::make('Verifikasi')
                    ->label('Setujui')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn () => Auth::user()?->email === 'prtmadty30@gmail.com') 
                    ->action(fn (Produksi $record) => $record->update(['status_verifikasi' => 'Disetujui'])),
                
                Action::make('Tolak')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->form([
                        TextInput::make('catatan_manager')
                            ->label('Alasan Penolakan')
                            ->required()
                    ])
                    ->visible(fn () => Auth::user()?->email === 'prtmadty30@gmail.com')
                    ->action(fn (Produksi $record, array $data) => $record->update([
                        'status_verifikasi' => 'Ditolak',
                        'catatan_manager' => $data['catatan_manager']
                    ])),

                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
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