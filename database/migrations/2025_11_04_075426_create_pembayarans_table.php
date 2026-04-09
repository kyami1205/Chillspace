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
        // Laravel akan membuat nama tabel jamak: 'pembayarans'
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            
            // Relasi 1-ke-1 dengan 'reservasis'
            // Kita juga menambahkan unique() agar 1 reservasi HANYA bisa punya 1 pembayaran
            $table->foreignId('reservasi_id')->constrained('reservasis')->onDelete('cascade')->unique();
            
            // Relasi ke 'users' (siapa yang bayar)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            $table->string('file_bukti'); // Path/link ke foto bukti transfer
            $table->decimal('jumlah_bayar', 10, 2); // Jumlah yang ditransfer
            $table->dateTime('tgl_bayar'); // Waktu saat pengguna upload bukti
            
            // Status verifikasi oleh Mitra
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};