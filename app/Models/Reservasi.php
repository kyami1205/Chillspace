<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Reservasi extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = 'reservasis';

    protected $fillable = [
        'user_id',
        'properti_id',
        'start_datetime', // checkin
        'end_datetime',   // checkout
        'total_price',    // total_harga
        'status',         // pending, confirmed, cancelled
    ];

    /**
     * Relasi: Reservasi ini milik satu User (Penyewa).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi: Reservasi ini untuk satu Properti.
     */
    public function properti(): BelongsTo
    {
        return $this->belongsTo(Properti::class, 'properti_id');
    }

    /**
     * Relasi: Satu Reservasi idealnya memiliki satu Ulasan.
     */
    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'reservasi_id');
    }
}