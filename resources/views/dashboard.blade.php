@extends('layouts.admin')

@section('content')
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">Dashboard Admin</h1>
            <p class="text-muted mb-0">
                Ringkasan statistik dan laporan admin ChillSpace
            </p>
        </div>
        {{-- Kalau nanti mau tambah tombol di kanan (misal tambah properti), bisa taruh di sini --}}
        {{-- <a href="#" class="btn btn-primary">Tambah Properti</a> --}}
    </div>

    {{-- Kartu Statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="stat-card blue">
                <div class="stat-value">
                    {{ $totalProperti ?? 0 }}
                </div>
                <div class="stat-label">Total Properti</div>
                <i class="fas fa-building stat-icon"></i>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="stat-card purple">
                <div class="stat-value">
                    {{ $totalReservasi ?? 0 }}
                </div>
                <div class="stat-label">Total Reservasi</div>
                <i class="fas fa-calendar-check stat-icon"></i>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="stat-card green">
                <div class="stat-value">
                    Rp{{ number_format($totalPembayaran ?? 0, 0, ',', '.') }}
                </div>
                <div class="stat-label">Total Pembayaran</div>
                <i class="fas fa-money-bill-wave stat-icon"></i>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-value">
                    {{ $pembayaranPending ?? 0 }}
                </div>
                <div class="stat-label">Pembayaran Menunggu</div>
                <i class="fas fa-hourglass-half stat-icon"></i>
            </div>
        </div>
    </div>

    {{-- Aktivitas / info lain --}}
    <div class="card">
        <div class="card-header fw-semibold">
            Aktivitas Terbaru
        </div>
        <div class="card-body text-center text-muted">
            Belum ada aktivitas terbaru.<br>
            Reservasi, pembayaran, dan update lainnya akan muncul di sini.
        </div>
    </div>
@endsection
