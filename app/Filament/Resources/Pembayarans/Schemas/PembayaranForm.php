<?php

namespace App\Filament\Resources\Pembayarans\Schemas;

use Filament\Schemas\Schema;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\DateTimePicker;

class PembayaranForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pembayaran')
                    ->description('Detail pembayaran yang diajukan oleh user')
                    ->schema([
                        Select::make('user_id')
                            ->relationship('user', 'name')
                            ->label('Penyewa')
                            ->disabled()
                            ->required(),
                        Select::make('reservasi_id')
                            ->relationship('reservasi', 'id')
                            ->getOptionLabelFromRecordUsing(fn ($record) => "Reservasi #{$record->id} - " . $record->properti->name)
                            ->label('Untuk Reservasi')
                            ->disabled()
                            ->required(),
                        TextInput::make('jumlah_bayar')
                            ->numeric()
                            ->prefix('Rp')
                            ->disabled()
                            ->label('Total Transfer'),
                        DateTimePicker::make('tgl_bayar')
                            ->disabled()
                            ->label('Waktu Transfer'),

                        \Filament\Forms\Components\Placeholder::make('Detail Durasi')
                            ->content(function ($record) {
                                if (!$record || !$record->reservasi) return '-';
                                $res = $record->reservasi;
                                $start = \Carbon\Carbon::parse($res->start_datetime);
                                $end = \Carbon\Carbon::parse($res->end_datetime);
                                
                                if ($res->properti->type === 'event') {
                                    $minutes = $start->diffInMinutes($end);
                                    $hours = floor($minutes / 60);
                                    $mins = $minutes % 60;
                                    
                                    $durationStr = $hours . 'j';
                                    if ($mins > 0) {
                                        $durationStr .= ' ' . $mins . 'm';
                                    }
                                    
                                    return "{$durationStr} ({$start->format('H:i')} - {$end->format('H:i')})";
                                } else {
                                    // Hitung selisih hari dengan mengabaikan jam (Start of Day)
                                    $nights = $start->copy()->startOfDay()->diffInDays($end->copy()->startOfDay());
                                    $nights = $nights < 1 ? 1 : $nights; // Minimal 1 malam
                                    
                                    return "{$nights} Malam ({$start->format('d M')} - {$end->format('d M')})";
                                }
                            }),
                        Select::make('status')
                            ->options([
                                'unpaid' => 'Belum Dibayar',
                                'pending' => 'Menunggu Verifikasi',
                                'paid' => 'Lunas (Disetujui)',
                                'failed' => 'Gagal / Ditolak',
                            ])
                            ->required()
                            ->columnSpanFull()
                            ->native(false),
                    ])->columns(2),

                Section::make('Bukti Transfer')
                    ->schema([
                        FileUpload::make('file_bukti')
                            ->label('Foto Bukti')
                            ->image()
                            ->disk('public')
                            ->directory('bukti-bayar')
                            ->visibility('public')
                            ->downloadable()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
