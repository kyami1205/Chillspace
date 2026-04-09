<?php

namespace App\Filament\Resources\Reservasis\Schemas;

use Filament\Schemas\Schema;

class ReservasiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make('Detail Reservasi')
                    ->schema([
                        \Filament\Forms\Components\Select::make('user_id')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->label('Penyewa / User')
                            ->required(),
                        \Filament\Forms\Components\Select::make('properti_id')
                            ->relationship('properti', 'name')
                            ->searchable()
                            ->preload()
                            ->label('Properti')
                            ->required(),
                        \Filament\Forms\Components\Select::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'confirmed' => 'Confirmed',
                                'canceled' => 'Canceled',
                                'completed' => 'Completed',
                            ])
                            ->default('pending')
                            ->required(),
                    ])->columns(3),

                \Filament\Schemas\Components\Section::make('Waktu & Harga')
                    ->schema([
                        \Filament\Forms\Components\DateTimePicker::make('start_datetime')
                            ->label('Waktu Mulai')
                            ->required(),
                        \Filament\Forms\Components\DateTimePicker::make('end_datetime')
                            ->label('Waktu Selesai')
                            ->required(),
                        \Filament\Forms\Components\TextInput::make('total_price')
                            ->label('Total Harga')
                            ->numeric()
                            ->prefix('Rp')
                            ->required(),
                    ])->columns(3),
            ]);
    }
}
