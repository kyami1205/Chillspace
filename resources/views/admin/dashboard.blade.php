@extends('layouts.admin')

@section('content')
    <h1 class="mb-4">Dashboard</h1>

    <div class="row">
        <div class="col-md-3">
            <div class="stat-card blue">
                <div class="stat-value">0</div>
                <div class="stat-label">Total Properti</div>
                <i class="fas fa-building stat-icon"></i>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card purple">
                <div class="stat-value">0</div>
                <div class="stat-label">Total Reservasi</div>
                <i class="fas fa-calendar-check stat-icon"></i>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card green">
                <div class="stat-value">Rp0</div>
                <div class="stat-label">Total Pembayaran</div>
                <i class="fas fa-money-bill-wave stat-icon"></i>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            Fitur Segera Hadir
        </div>
        <div class="card-body text-center">
            Fitur manajemen properti, reservasi, dan pembayaran akan segera tersedia.
        </div>
    </div>
@endsection
