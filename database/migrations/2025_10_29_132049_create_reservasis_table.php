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
        Schema::create('reservasis', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Siapa yg booking
        $table->foreignId('properti_id')->constrained('propertis')->onDelete('cascade'); // Relasi ke tabel 'propertis'
        $table->dateTime('start_datetime'); // Tgl Check-in / Jam Mulai Event
        $table->dateTime('end_datetime');   // Tgl Check-out / Jam Selesai Event
        $table->decimal('total_price', 10, 2);
        $table->enum('status', ['pending', 'confirmed', 'canceled', 'completed'])->default('pending');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservasis');
    }
};
