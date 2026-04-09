<?php

namespace App\Filament\Resources\Pembayarans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class PembayaransTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('user.name')
                    ->label('Penyewa')
                    ->searchable(),
                \Filament\Tables\Columns\TextColumn::make('reservasi.properti.name')
                    ->label('Properti')
                    ->searchable(),
                \Filament\Tables\Columns\TextColumn::make('jumlah_bayar')
                    ->label('Total Bayar')
                    ->money('IDR')
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'unpaid' => 'gray',
                        'pending' => 'warning', // Waiting Verification
                        'verified' => 'success', // Should be 'verified' based on enum, or mapped correctly
                        'paid' => 'success',
                        'failed' => 'danger',
                        default => 'gray',
                    })
                    ->icon(fn (string $state): ?string => match ($state) {
                        'pending' => 'heroicon-m-arrow-path', // Loading/Waiting icon
                        'verified' => 'heroicon-m-check-badge',
                        'paid' => 'heroicon-m-check-badge',
                        'failed' => 'heroicon-m-x-circle',
                        default => null,
                    }),
                \Filament\Tables\Columns\ImageColumn::make('file_bukti')
                    ->label('Bukti Transfer')
                    ->disk('public')
                    ->visibility('public')
                    ->square(),
                \Filament\Tables\Columns\TextColumn::make('tgl_bayar')
                    ->label('Tgl Bayar')
                    ->dateTime()
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
