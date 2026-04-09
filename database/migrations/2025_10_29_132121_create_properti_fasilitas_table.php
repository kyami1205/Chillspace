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
        Schema::create('properti_fasilitas', function (Blueprint $table) { // Nama tabel 'properti_fasilitas'
            $table->id();
            $table->foreignId('properti_id')->constrained('propertis')->onDelete('cascade'); // Relasi ke 'propertis'
            $table->foreignId('fasilitas_id')->constrained('fasilitas')->onDelete('cascade'); // Relasi ke 'fasilitas'
            // Tidak perlu timestamps
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properti_fasilitas');
    }
};
