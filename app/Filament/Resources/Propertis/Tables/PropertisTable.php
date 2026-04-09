<?php

namespace App\Filament\Resources\Propertis\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PropertisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\ImageColumn::make('fotoPropertis.photo_url')
                    ->label('Foto')
                    ->disk('public') // Force public disk
                    ->circular()
                    ->stacked()
                    ->limit(3),

                TextColumn::make('name')
                    ->label('Nama Properti')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('type')
                    ->badge()
                    ->colors([
                        'primary' => 'stay',
                        'success' => 'event',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'stay' => 'Stay (Penginapan)',
                        'event' => 'Event Space',
                        default => $state,
                    }),
                TextColumn::make('price_per_night')
                    ->label('Harga/Malam')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('price_per_hour')
                    ->label('Harga/Jam')
                    ->money('IDR')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('capacity')
                    ->label('Kapasitas')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'stay' => 'Stay (Penginapan)',
                        'event' => 'Event Space',
                    ]),

            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
