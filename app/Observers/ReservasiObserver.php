<?php

namespace App\Observers;

use App\Models\Reservasi;
use App\Models\User;
use Filament\Notifications\Notification;
use App\Filament\Resources\Reservasis\ReservasiResource;
use Filament\Actions\Action;

class ReservasiObserver
{
    /**
     * Handle the Reservasi "created" event.
     */
    public function created(Reservasi $reservasi): void
    {
        // Cari user dengan role Mitra atau Admin untuk dikirimin notifikasi
        $recipients = User::whereIn('role', ['mitra', 'admin'])->get();

        Notification::make()
            ->title('Reservasi Baru Masuk 🏠')
            ->body("User **{$reservasi->user->name}** baru saja memesan **{$reservasi->properti->name}**.\nSegera cek ketersediaan!")
            ->success()
            ->actions([
                Action::make('view')
                    ->label('Lihat Detail')
                    ->url(ReservasiResource::getUrl('edit', ['record' => $reservasi]))
                    ->button(),
            ])
            ->sendToDatabase($recipients);
    }
}
