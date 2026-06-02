<?php

namespace App\Filament\Admin\Resources\Produksis\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProduksiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Produksi Sawit')
                    ->description('Masukkan detail hasil produksi lahan di sini untuk memantau produktivitas.')
                    ->schema([
                        // Input Nama Blok
                        TextInput::make('nama_blok')
                            ->label('Nama/Kode Blok')
                            ->required()
                            ->placeholder('Contoh: Blok A01'),

                        // Input Tanggal Panen
                        DatePicker::make('tanggal_panen')
                            ->label('Tanggal Panen')
                            ->required()
                            ->default(now())
                            ->displayFormat('d/m/Y'),

                        // Pilihan Jenis Produk sesuai Proposal
                        Select::make('jenis_produk')
                            ->label('Jenis Produk')
                            ->options([
                                'TBS' => 'TBS (Tandan Buah Segar)',
                                'CPO' => 'CPO (Crude Palm Oil)',
                                'Kernel' => 'Kernel',
                            ])
                            ->required()
                            ->native(false)
                            ->placeholder('Pilih Jenis Produk'),

                        // Input Berat dalam Ton
                        TextInput::make('berat_tonase')
                            ->label('Berat Tonase (Ton)')
                            ->numeric()
                            ->required()
                            ->prefix('Ton')
                            ->minValue(0),

                        // Input Jumlah Janjang
                        TextInput::make('jumlah_janjang')
                            ->label('Jumlah Janjang')
                            ->numeric()
                            ->required()
                            ->helperText('Hanya diisi jika jenis produk adalah TBS')
                            ->minValue(0),
                    ])
                    ->columns(2) // Mengatur tampilan menjadi 2 kolom
            ]);
    }
}