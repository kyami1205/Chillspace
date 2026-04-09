<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            // Drop old columns
            $table->dropColumn(['start_datetime', 'end_datetime', 'total_price']);
            
            // Add new columns
            $table->date('checkin');
            $table->date('checkout');
            $table->integer('jumlah_tamu');
            $table->decimal('total_harga', 15, 2);
            $table->text('alasan_pembatalan')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            // Drop new columns
            $table->dropColumn(['checkin', 'checkout', 'jumlah_tamu', 'total_harga', 'alasan_pembatalan']);
            
            // Add back old columns
            $table->dateTime('start_datetime');
            $table->dateTime('end_datetime');
            $table->decimal('total_price', 10, 2);
        });
    }
};
