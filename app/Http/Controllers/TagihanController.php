<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TagihanController extends Controller
{
    public function index(Request $request)
    {
        $pembayarans = Pembayaran::with(['reservasi.properti'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        // Grup sederhana buat tab
        $byStatus = [
            'all'     => $pembayarans,
            'unpaid'  => $pembayarans->where('status', 'unpaid'),
            'pending' => $pembayarans->where('status', 'pending'),
            'paid'    => $pembayarans->where('status', 'paid'),
            'failed'  => $pembayarans->where('status', 'failed'),
        ];

        return view('tagihan.index', [
            'pembayarans' => $pembayarans,
            'byStatus'    => $byStatus,
        ]);
    }

    public function uploadBukti(Request $request, Pembayaran $pembayaran)
    {
        $request->validate([
            'bukti' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $path = $request->file('bukti')->store('bukti-bayar', 'public');

        $pembayaran->update([
            'file_bukti' => $path,
            'status'     => 'pending',
            'tgl_bayar'  => now(),
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi.');
    }

    public function show(Pembayaran $pembayaran)
    {
        abort_unless($pembayaran->user_id === Auth::id(), 403);
        return view('tagihan.show', compact('pembayaran'));
    }

    public function invoice(Pembayaran $pembayaran)
    {
        abort_unless($pembayaran->user_id === Auth::id(), 403);
        
        // Pastikan status paid/verified
        if ($pembayaran->status !== 'paid') {
            return back()->with('error', 'Invoice hanya tersedia untuk pembayaran lunas.');
        }

        return view('tagihan.invoice', compact('pembayaran'));
    }
}
