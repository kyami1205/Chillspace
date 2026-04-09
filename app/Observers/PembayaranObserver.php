<?php

namespace App\Observers;

use App\Models\Pembayaran;
use App\Models\User;
use Filament\Notifications\Notification;
use App\Filament\Resources\Pembayarans\PembayaranResource;
use Filament\Actions\Action;

class PembayaranObserver
{
    /**
     * Handle the Pembayaran "updated" event.
     */
    public function updated(Pembayaran $pembayaran): void
    {
        // Cek apakah status berubah menjadi 'pending' (artinya user baru upload bukti dan menunggu verifikasi)
        if ($pembayaran->isDirty('status') && $pembayaran->status === 'pending') {
            
            $recipients = User::whereIn('role', ['mitra', 'admin'])->get();

            Notification::make()
                ->title('Bukti Pembayaran Baru 💸')
                ->body("User **{$pembayaran->user->name}** telah mengupload bukti transfer sebesar **Rp " . number_format($pembayaran->jumlah_bayar, 0, ',', '.') . "**.")
                ->warning()
                ->actions([
                    Action::make('verify')
                        ->label('Verifikasi Sekarang')
                        ->url(PembayaranResource::getUrl('edit', ['record' => $pembayaran]))
                        ->button(),
                ])
                ->sendToDatabase($recipients);
        }
    }
}
