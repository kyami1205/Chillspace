<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Properti extends Model
{
    // 1. TAMBAHKAN TRAIT YANG BENAR
    use HasFactory; // <-- Pastikan ini diimpor dari Illuminate...

    // Nama tabel
    protected $table = 'propertis';

    protected $fillable = [
        'mitra_id',
        'name',
        'address',
        'description',
        'type',
        'price_per_night',
        'price_per_hour',
        'capacity',
    ];
    /**
     * Relasi: Properti ini dimiliki oleh satu User (Mitra).
     * 2. TAMBAHKAN RETURN TYPE HINT YANG BENAR
     */
    public function mitra(): BelongsTo // <-- Gunakan BelongsTo dari Illuminate...
    {
        return $this->belongsTo(User::class, 'mitra_id');
    }

    /**
     * Relasi: Properti ini memiliki banyak Reservasi.
     */
    public function reservasis(): HasMany // <-- Gunakan HasMany dari Illuminate...
    {
        return $this->hasMany(Reservasi::class, 'properti_id');
    }

    /**
     * Relasi: Properti ini memiliki banyak Ulasan.
     */
    /**
     * Relasi: Properti ini memiliki banyak Ulasan.
     */
    // public function ulasans(): HasMany
    // {
    //     return $this->hasMany(Ulasan::class, 'properti_id');
    // }

    /**
     * Relasi: Properti ini memiliki banyak FotoProperti.
     */
    public function fotoPropertis(): HasMany
    {
        return $this->hasMany(FotoProperti::class, 'properti_id');
    }

    /**
     * Relasi: Properti ini memiliki banyak Fasilitas (via tabel pivot).
     */
    public function fasilitas(): BelongsToMany // <-- Gunakan BelongsToMany dari Illuminate...
    {
        return $this->belongsToMany(Fasilitas::class, 'properti_fasilitas', 'properti_id', 'fasilitas_id');
    }
    
}