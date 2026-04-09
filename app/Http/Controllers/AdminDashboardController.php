<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Properti;
use App\Models\Reservasi;
use App\Models\Pembayaran;

class AdminDashboardController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        // Statistik umum
        $totalProperti = Properti::count();
        $totalReservasi = Reservasi::count();
        // sesuaikan dengan kolom di migrasi: 'jumlah_bayar' dan status enum menggunakan 'pending'
        $totalPembayaran = Pembayaran::sum('jumlah_bayar');
        $pendingPembayaran = Pembayaran::where('status', 'pending')->count();

        // Data grafik reservasi per bulan (opsional)
        // Migration uses 'start_datetime' / 'end_datetime' column names, so use that here
        $reservasiPerBulan = Reservasi::selectRaw('MONTH(start_datetime) as bulan, COUNT(*) as total')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        return view('admin.dashboard', [
            'totalProperti' => $totalProperti,
            'totalReservasi' => $totalReservasi,
            'totalPembayaran' => $totalPembayaran,
            'pendingPembayaran' => $pendingPembayaran,
            'reservasiPerBulan' => $reservasiPerBulan,
        ]);
    }
}
