<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Properti;
use App\Models\Reservasi;
use App\Models\Pembayaran;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Properti', Properti::count())
                ->description('Properti terdaftar')
                ->color('info') // Blue
                ->icon('heroicon-o-building-office'),
            
            Stat::make('Total Reservasi', Reservasi::count())
                ->description('Reservasi aktif')
                ->color('primary') // Purple/Blue
                ->icon('heroicon-o-calendar'),
            
            Stat::make('Total Pembayaran', 'Rp' . number_format(Pembayaran::sum('jumlah_bayar') ?? 0, 0, ',', '.'))
                ->description('Total transaksi')
                ->color('success') // Green
                ->icon('heroicon-o-banknotes'),
            
            Stat::make('Pembayaran Menunggu', Pembayaran::where('status', 'pending')->count())
                ->description('Menunggu konfirmasi')
                ->color('gray')
                ->icon('heroicon-o-clock'),
        ];
    }
}
