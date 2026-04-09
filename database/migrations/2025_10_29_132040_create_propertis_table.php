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
        Schema::create('propertis', function (Blueprint $table) { // Nama tabel 'propertis'
        $table->id();
        // Relasi ke users (pemilik/mitra)
        $table->foreignId('mitra_id')->constrained('users')->onDelete('cascade');
        $table->string('name');
        $table->text('address');
        $table->text('description')->nullable();
        $table->enum('type', ['stay', 'event']); // Pembeda penting!
        $table->decimal('price_per_night', 10, 2)->nullable();
        $table->decimal('price_per_hour', 10, 2)->nullable();
        $table->integer('capacity')->default(1);
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('propertis');
    }
};
