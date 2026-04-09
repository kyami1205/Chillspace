<?php

namespace App\Filament\Resources\Propertis\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PropertiInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Grid::make(2)
                    ->columnSpanFull()
                    ->extraAttributes(['class' => '!w-full !max-w-none'])
                    ->schema([
                        \Filament\Schemas\Components\Group::make()
                            ->columnSpan(1)
                            ->schema([
                                \Filament\Schemas\Components\Section::make('Informasi Umum')
                                    ->schema([
                                        TextEntry::make('name')
                                            ->label('Nama Properti'),
                                        TextEntry::make('type')
                                            ->label('Tipe Properti')
                                            ->badge()
                                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                                'stay' => 'Stay (Penginapan)',
                                                'event' => 'Event Space',
                                                default => ucfirst($state),
                                            })
                                            ->color(fn (string $state): string => match ($state) {
                                                'stay' => 'info',
                                                'event' => 'success',
                                                default => 'gray',
                                            }),
                                        TextEntry::make('capacity')
                                            ->label('Kapasitas Orang'),
                                        TextEntry::make('description')
                                            ->label('Deskripsi')
                                            ->columnSpanFull(),
                                        TextEntry::make('address')
                                            ->label('Alamat Lengkap')
                                            ->columnSpanFull(),
                                    ])->columns(2),
                            ]),

                        \Filament\Schemas\Components\Group::make()
                            ->columnSpan(1)
                            ->schema([
                                \Filament\Schemas\Components\Section::make('Detail Harga')
                                    ->schema([
                                        TextEntry::make('price_per_night')
                                            ->label('Harga per Malam')
                                            ->money('IDR'),
                                        TextEntry::make('price_per_hour')
                                            ->label('Harga per Jam')
                                            ->money('IDR'),
                                    ])->columns(1),

                                \Filament\Schemas\Components\Section::make('Galeri Foto')
                                    ->schema([
                                        \Filament\Infolists\Components\RepeatableEntry::make('fotoPropertis')
                                            ->label('')
                                            ->hiddenLabel()
                                            ->contained(false)
                                            ->schema([
                                                \Filament\Infolists\Components\ImageEntry::make('photo_url')
                                                    ->hiddenLabel()
                                                    ->disk('public')
                                                    ->visibility('public')
                                                    ->square()
                                                    ->width(100)
                                                    ->height(100)
                                                    ->extraImgAttributes(['class' => 'rounded-lg']), 
                                            ])
                                            ->grid(2)
                                            ->columnSpanFull(),
                                    ]),
                            ]),
                    ]),

                \Filament\Schemas\Components\Section::make('Fasilitas')
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('fasilitas.name')
                            ->label('')
                            ->badge()
                            ->separator(',')
                            ->color('primary'),
                    ]),
            ]);
    }
}
