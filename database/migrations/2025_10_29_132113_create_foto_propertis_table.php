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
        Schema::create('foto_propertis', function (Blueprint $table) { // Nama tabel 'foto_propertis'
            $table->id();
            $table->foreignId('properti_id')->constrained('propertis')->onDelete('cascade'); // Relasi ke 'propertis'
            $table->string('photo_url');
            $table->boolean('is_cover')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('foto_propertis');
    }
};
