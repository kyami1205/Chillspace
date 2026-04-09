<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservasi;
use App\Models\Properti;
use App\Models\Pembayaran;

class ReservasiController extends Controller
{
    public function index()
    {
        // Untuk demo, kita akan menggunakan data dummy
        // Dalam aplikasi real, ini akan: $reservasis = auth()->user()->reservasis()->with('properti')->get();
        
        $reservasis = Reservasi::with(['properti', 'pembayaran'])
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('reservasi', compact('reservasis'));
    }

    public function show($id)
    {
        $reservasi = Reservasi::with(['properti', 'pembayaran'])
            ->where('user_id', auth()->id() ?? 1)
            ->findOrFail($id);

        return view('reservasi.show', compact('reservasi'));
    }

    public function create(Request $request)
    {
        $properti = Properti::findOrFail($request->properti_id);
        
        $start_datetime = null;
        $end_datetime = null;
        $total_harga = 0;

        if ($properti->type === 'event') {
            // Validasi khusus Event
            $request->validate([
                'tanggal' => 'required|date',
                'jam_mulai' => 'required',
                'jam_selesai' => 'required|after:jam_mulai',
                'jumlah_tamu' => 'required|integer|min:1'
            ]);

            // Gabungkan Tanggal + Jam
            $start_datetime = $request->tanggal . ' ' . $request->jam_mulai;
            $end_datetime = $request->tanggal . ' ' . $request->jam_selesai;

            // Hitung durasi jam dengan desimal (presisi menit)
            $start = \Carbon\Carbon::parse($start_datetime);
            $end = \Carbon\Carbon::parse($end_datetime);
            
            // Hitung total menit
            $minutes = $start->diffInMinutes($end);
            
            // Konversi ke jam (float)
            $hours = $minutes / 60;
            
            // Minimal 1 jam bayar
            $hours = $hours < 1 ? 1 : $hours;
            
            // Hitung harga (bisa pecahan)
            $total_harga = $properti->price_per_hour * $hours;

        } else {
            // Validasi khusus Penginapan (Stay)
            $request->validate([
                'checkin' => 'required|date',
                'checkout' => 'required|date|after:checkin',
                'jumlah_tamu' => 'required|integer|min:1'
            ]);

            $start_datetime = $request->checkin . ' 14:00:00'; // Default checkin time
            $end_datetime = $request->checkout . ' 12:00:00'; // Default checkout time

            // Hitung malam
            $jumlah_malam = \Carbon\Carbon::parse($request->checkin)
                ->diffInDays($request->checkout);
            
            $jumlah_malam = $jumlah_malam < 1 ? 1 : $jumlah_malam;

            $total_harga = $properti->price_per_night * $jumlah_malam;
        }

        // Buat reservasi
        $reservasi = Reservasi::create([
            'user_id' => auth()->id(),
            'properti_id' => $request->properti_id,
            'start_datetime' => $start_datetime,
            'end_datetime' => $end_datetime,
            'total_price' => $total_harga,
            'status' => 'pending'
        ]);

        // Buat pembayaran
        // Buat pembayaran
        $pembayaran = Pembayaran::create([
            'reservasi_id' => $reservasi->id,
            'user_id' => auth()->id(),
            'jumlah_bayar' => $total_harga,
            'status' => 'unpaid',
            // 'file_bukti' & 'tgl_bayar' nullable, biarkan null default
        ]);

        return redirect()->route('payment.show', $pembayaran->id);
    }

    public function cancel($id)
    {
        $reservasi = Reservasi::where('user_id', auth()->id())
            ->findOrFail($id);

        // Hanya bisa cancel reservasi yang masih pending atau confirmed
        if (!in_array($reservasi->status, ['pending', 'confirmed'])) {
            return redirect()->back()->with('error', 'Tidak dapat membatalkan reservasi ini.');
        }

        $reservasi->update([
            'status' => 'canceled',
            // 'alasan_pembatalan' => request('alasan', 'Dibatalkan oleh user')
        ]);

        return redirect()->back()->with('success', 'Reservasi berhasil dibatalkan.');
    }
}