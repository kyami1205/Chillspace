<?php

namespace App\Models;

// 1. PASTIKAN SEMUA 'use' STATEMENT INI ADA
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // <-- INI YANG PALING PENTING
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasMany;

// 2. PASTIKAN CLASS ANDA 'extends Authenticatable'
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone_number', 
        'role', 
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed', // (Gunakan 'hashed' jika Anda pakai Laravel 10+)
    ];

    // --- RELASI-RELASI YANG SUDAH KITA BUAT ---

    /**
     * Relasi: Properti yang dimiliki oleh User (sebagai Mitra).
     */
    public function propertis(): HasMany
    {
        return $this->hasMany(Properti::class, 'mitra_id');
    }

    /**
     * Relasi: Reservasi yang dibuat oleh User (sebagai Penyewa).
     */
    public function reservasis(): HasMany
    {
        return $this->hasMany(Reservasi::class, 'user_id');
    }

    /**
     * Relasi: User ini memiliki banyak Pembayaran.
     */
    public function pembayarans(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'user_id');
    }
}