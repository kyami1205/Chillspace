<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayarans';

    protected $fillable = [
        'reservasi_id','user_id','file_bukti','jumlah_bayar','tgl_bayar','status'
    ];

    protected $casts = [
        'tgl_bayar' => 'datetime',
        'jumlah_bayar' => 'integer',
    ];

    public function user()     { return $this->belongsTo(User::class); }
    public function reservasi(){ return $this->belongsTo(Reservasi::class); }
}
