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
        Schema::table('pembayarans', function (Blueprint $table) {
            // Change enum to string to support 'unpaid', 'pending', 'paid', 'failed'
            // We use string to be flexible and avoid "Data truncated" for enums
            $table->string('status')->default('unpaid')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            // Revert back for safety, though data might be incompatible
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending')->change();
        });
    }
};
