<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Reservasi;
use Carbon\Carbon;

class ExpireUnpaidReservations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:expire-unpaid-reservations';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Expire pending reservations that are older than 24 hours without payment proof';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $limitTime = Carbon::now()->subHours(24);

        $expiredReservations = Reservasi::where('status', 'pending')
            ->where('created_at', '<', $limitTime)
            ->whereDoesntHave('pembayaran', function ($query) {
                // Use strict Enum values verified from migration: 'pending', 'verified'.
                // 'pending' = Waiting Verification (Proof uploaded).
                // 'verified' = Payment Confirmed.
                $query->whereIn('status', ['pending', 'verified']);
            })
            ->get();

        $count = 0;
        foreach ($expiredReservations as $reservasi) {
            // Double check: if it has a payment that is pending (no proof yet), it still expires.
            // But verify logic: whereDoesntHave already filters out those having 'waiting_verification' or 'confirmed'.
            // So here we only have those with NO payment OR payment status 'pending'/'failed'/'cancelled'.
            
            // Should strict check: if payment status IS 'pending' (meaning created but no proof), it expires.
            
            $reservasi->update(['status' => 'canceled']);
            $count++;
        }

        $this->info("Expired {$count} unpaid reservations.");
    }
}
