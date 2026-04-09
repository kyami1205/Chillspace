<?php

namespace App\Models;

// 1. TAMBAHKAN BARIS INI
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// 2. TAMBAHKAN JUGA INI JIKA ANDA MENGGUNAKAN RELASI
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Fasilitas extends Model
{
    // 3. BARIS INI SEKARANG AKAN BERFUNGSI
    use HasFactory;
    
    protected $fillable = ['name', 'icon', 'kategori'];

    protected $table = 'fasilitas';

    // (Ini adalah relasi yang kita buat sebelumnya, pastikan ada)
    public function propertis(): BelongsToMany
    {
        return $this->belongsToMany(Properti::class, 'properti_fasilitas', 'fasilitas_id', 'properti_id');
    }
}