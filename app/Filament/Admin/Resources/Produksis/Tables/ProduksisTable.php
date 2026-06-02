<?php

namespace App\Filament\Admin\Resources\Produksis\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class ProduksisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tanggal_panen')
                    ->label('Tanggal')
                    ->date()
                    ->sortable(),

                TextColumn::make('nama_blok')
                    ->label('Blok')
                    ->searchable(),

                TextColumn::make('jenis_produk')
                    ->label('Jenis')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'TBS' => 'success',
                        'CPO' => 'warning',
                        'Kernel' => 'info',
                        default => 'gray',
                    }),

                TextColumn::make('berat_tonase')
                    ->label('Tonase')
                    ->suffix(' Ton')
                    ->sortable(),

                TextColumn::make('jumlah_janjang')
                    ->label('Janjang')
                    ->numeric(),
            ])
            ->filters([
                //
            ])
            ->actions([
                // Menggunakan Full Namespace agar tidak terjadi error "Not Found"
                // \Filament\Tables\Actions\EditAction::make(),
                // \Filament\Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                // \Filament\Tables\Actions\BulkActionGroup::make([
                //     \Filament\Tables\Actions\DeleteBulkAction::make(),
                // ]),
            ]);
    }
}