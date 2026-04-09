<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tagihan Saya - ChillSpace</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body { padding-top: 80px; }
        nav.navbar { position: fixed !important; top: 0; z-index: 3000 !important; }
        .navbar { box-shadow: 0 2px 5px rgba(0,0,0,.1); }

        .hero-section{
            background: linear-gradient(rgba(0,0,0,.55),rgba(0,0,0,.55)),
            url('https://images.unsplash.com/photo-1709880945165-d2208c6ad2ec?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=2070') center 60%/cover no-repeat;
            height: 34vh; color:#fff; display:flex; align-items:center; justify-content:center; text-align:center;
        }

        .card-bill{ border:none; border-radius:16px; box-shadow:0 5px 15px rgba(0,0,0,.08); overflow:hidden; }
        .card-bill .title{ font-weight:600; }
        .card-bill:hover{ transform:translateY(-2px); box-shadow:0 10px 24px rgba(0,0,0,.12); transition:.25s; }

        .status-badge{ padding:.4rem .75rem; border-radius:999px; font-size:.8rem; font-weight:600; }
        .st-unpaid{ background:#fde7e9; color:#c1121f; }
        .st-pending{ background:#fff3cd; color:#946200; }
        .st-paid{ background:#d1f2eb; color:#0f5132; }
        .st-failed{ background:#e2e3e5; color:#495057; }

        .btn-slim{ padding:.5rem 1rem; font-weight:600; border-radius:999px; }
        .btn-ghost{ border:1px solid rgba(13,110,253,.35); }

        .tab-content{ background:var(--bs-body-bg); border-radius:16px; box-shadow:0 2px 10px rgba(0,0,0,.05); padding:1.25rem; margin-top:1rem; }
        .nav-tabs .nav-link{ border:none; color:var(--bs-secondary-color); padding:1rem 1.25rem; border-radius:10px 10px 0 0; }
        .nav-tabs .nav-link.active{ color:#0d6efd; border-bottom:3px solid #0d6efd; background:var(--bs-body-bg); }

        .empty-state{ text-align:center; padding:3rem 1rem; color:#6c757d; }
        .empty-state i{ font-size:3rem; color:#dfe3e6; margin-bottom:.75rem; }
    </style>
    <script>
        // Script untuk menangani Dark Mode Bootstrap
        document.addEventListener('DOMContentLoaded', () => {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
            updateIcon(savedTheme);
        });

        function toggleTheme() {
            const currentTheme = document.documentElement.getAttribute('data-bs-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-bs-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateIcon(newTheme);
        }

        function updateIcon(theme) {
            const icon = document.getElementById('theme-icon');
            if (icon) {
                if (theme === 'dark') {
                    icon.classList.remove('fa-moon');
                    icon.classList.add('fa-sun');
                } else {
                    icon.classList.remove('fa-sun');
                    icon.classList.add('fa-moon');
                }
            }
        }
    </script>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            <i class="fas fa-map-marked-alt text-primary"></i> ChillSpace
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                @auth
                    @if(Auth::user()->role === 'penyewa')
                        <li class="nav-item ms-lg-3"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                        {{-- <li class="nav-item ms-lg-3"><a class="nav-link" href="{{ route('facilities.index') }}">Fasilitas</a></li> --}}
                        <li class="nav-item ms-lg-3"><a class="nav-link" href="{{ route('reservasi.index') }}">Reservasi Saya</a></li>
                        <li class="nav-item ms-lg-3"><a class="nav-link active" href="{{ route('tagihan.index') }}">Tagihan Saya</a></li>
                    @endif

                    <li class="nav-item dropdown ms-lg-3">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Hi, {{ explode(' ', Auth::user()->name)[0] }}</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profil Saya</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">@csrf
                                    <button type="submit" class="dropdown-item text-danger">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <button onclick="toggleTheme()" class="btn btn-outline-secondary rounded-circle" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                            <i id="theme-icon" class="fas fa-moon"></i>
                        </button>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<header class="hero-section">
    <div>
        <h1 class="mb-2">Tagihan Saya</h1>
        <p class="lead mb-0">Lihat, unggah bukti, dan unduh invoice pembayaran Anda</p>
    </div>
</header>

<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center">
        <h2 class="h4 mb-3">Daftar Tagihan</h2>
        <a href="{{ route('home') }}" class="btn btn-outline-primary btn-slim">
            <i class="fa-solid fa-magnifying-glass me-2"></i> Cari Properti
        </a>
    </div>

    {{-- Tabs --}}
    <ul class="nav nav-tabs mb-3" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#all">Semua</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#unpaid">Belum Dibayar</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#pending">Menunggu Verifikasi</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#paid">Lunas</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#failed">Gagal</button>
        </li>
    </ul>

    <div class="tab-content">
        @php
            $maps = [
                'unpaid'  => 'st-unpaid',
                'pending' => 'st-pending',
                'paid'    => 'st-paid',
                'failed'  => 'st-failed',
            ];
            $fmt = fn($n) => 'Rp '.number_format($n ?? 0, 0, ',', '.');
        @endphp

        {{-- Helper untuk render list --}}
        @php
            $renderList = function($collection) use($maps,$fmt){
                if ($collection->count() === 0) {
                    return '
                        <div class="empty-state">
                            <i class="fa-regular fa-file-lines"></i>
                            <h5>Tidak ada tagihan</h5>
                            <p>Semua tagihan akan muncul di sini.</p>
                            <a href="'.route('home').'" class="btn btn-primary btn-slim px-3">Jelajahi Properti</a>
                        </div>
                    ';
                }

                $html = '<div class="row g-3">';
                foreach ($collection as $p) {
                    $status = $p->status ?? 'unpaid';
                    $badge  = $maps[$status] ?? 'st-unpaid';
                    $res    = optional($p->reservasi);
                    $title  = $res->properti->name ?? ('Reservasi #'.$p->reservasi_id);
                    $tanggal= $res->checkin && $res->checkout
                                ? date('d M Y', strtotime($res->checkin)).' - '.date('d M Y', strtotime($res->checkout))
                                : ($p->tgl_bayar ? $p->tgl_bayar->format('d M Y') : '-');

                    $html .= '
                    <div class="col-12">
                        <div class="card card-bill p-3">
                            <div class="d-flex flex-wrap align-items-center justify-content-between">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="rounded bg-light d-flex align-items-center justify-content-center" style="width:54px;height:54px;">
                                        <i class="fa-solid fa-file-invoice"></i>
                                    </div>
                                    <div>
                                        <div class="d-flex align-items-center gap-2">
                                            <h5 class="mb-1 title">'.$title.'</h5>
                                            <span class="status-badge '.$badge.' text-uppercase">'.ucfirst($status).'</span>
                                        </div>
                                        <div class="text-muted small">Tagihan #'.$p->id.' • '.$tanggal.'</div>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold fs-5 text-primary">'.$fmt($p->jumlah_bayar).'</div>
                                    <div class="mt-2 d-flex gap-2 justify-content-end">
                                        '.($status==='unpaid' ? '
                                            <button class="btn btn-primary btn-slim" data-bs-toggle="modal" data-bs-target="#payment-info-'.$p->id.'">
                                                <i class="fas fa-wallet me-1"></i> Info Rekening
                                            </button>
                                            <button class="btn btn-outline-primary btn-slim btn-ghost" data-bs-toggle="modal" data-bs-target="#upload-'.$p->id.'">
                                                Upload Bukti
                                            </button>
                                        ' : '').'
                                        '.($status==='pending' && $p->file_bukti ? '
                                            <a href="'.asset('storage/'.$p->file_bukti).'" target="_blank" class="btn btn-outline-secondary btn-slim">Lihat Bukti</a>
                                        ' : '').'
                                        '.($status==='paid' ? '
                                            <a href="'.route('tagihan.invoice', $p->id).'" class="btn btn-outline-success btn-slim">Unduh Invoice</a>
                                        ' : '').'
                                        <a href="'.route('tagihan.show',$p->id).'" class="btn btn-outline-dark btn-slim">Detail</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>';

                    // Modal upload bukti
                    $html .= '
                    <div class="modal fade" id="upload-'.$p->id.'" tabindex="-1">
                      <div class="modal-dialog">
                        <form class="modal-content" method="POST" action="'.route('tagihan.upload',$p->id).'" enctype="multipart/form-data">
                          <div class="modal-header">
                            <h5 class="modal-title">Upload Bukti Pembayaran</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                          </div>
                          <div class="modal-body">
                            '.csrf_field().'
                            <div class="mb-3">
                                <label class="form-label">File (JPG/PNG/PDF, maks 2MB)</label>
                                <input type="file" name="bukti" class="form-control" required>
                            </div>
                            <p class="small text-muted mb-0">Setelah diunggah, status akan menjadi <b>Menunggu Verifikasi</b>.</p>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Kirim</button>
                          </div>
                        </form>
                      </div>
                    </div>';

                    // Modal Info Pembayaran
                    $html .= '
                    <div class="modal fade" id="payment-info-'.$p->id.'" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Info Pembayaran</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p class="mb-3">Silakan lakukan transfer ke salah satu rekening berikut:</p>
                                    
                                    <div class="p-3 bg-light rounded border mb-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-university text-primary fs-4 me-3"></i>
                                            <div>
                                                <div class="fw-bold">Bank BCA</div>
                                                <div class="text-muted small">Atas Nama: ChillSpace Corp</div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center bg-white p-2 border rounded">
                                            <span class="font-monospace fs-5">1234 5678 90</span>
                                            <button class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText(\'1234567890\'); alert(\'Disalin!\')">
                                                <i class="fas fa-copy"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="p-3 bg-light rounded border mb-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-university text-danger fs-4 me-3"></i>
                                            <div>
                                                <div class="fw-bold">Bank Mandiri</div>
                                                <div class="text-muted small">Atas Nama: ChillSpace Corp</div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center bg-white p-2 border rounded">
                                            <span class="font-monospace fs-5">098 765 4321</span>
                                            <button class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText(\'0987654321\'); alert(\'Disalin!\')">
                                                <i class="fas fa-copy"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="alert alert-warning small">
                                        <i class="fas fa-exclamation-triangle me-1"></i> 
                                        Penting: Jangan lupa upload bukti transfer setelah melakukan pembayaran.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>';
                }
                $html .= '</div>';
                return $html;
            };
        @endphp

        <div class="tab-pane fade show active" id="all">
            {!! $renderList($byStatus['all']) !!}
        </div>
        <div class="tab-pane fade" id="unpaid">
            {!! $renderList($byStatus['unpaid']) !!}
        </div>
        <div class="tab-pane fade" id="pending">
            {!! $renderList($byStatus['pending']) !!}
        </div>
        <div class="tab-pane fade" id="paid">
            {!! $renderList($byStatus['paid']) !!}
        </div>
        <div class="tab-pane fade" id="failed">
            {!! $renderList($byStatus['failed']) !!}
        </div>
    </div>
</div>

<footer class="bg-dark text-white p-5 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5>Tentang ChillSpace</h5>
                <p class="small">ChillSpace adalah platform reservasi penginapan & venue.</p>
                <p class="small mb-0"><i class="fas fa-envelope me-2"></i> info@ChillSpace.test</p>
            </div>
            <div class="col-md-4">
                <h5>Menu Cepat</h5>
                <div class="d-flex flex-column">
                    <a href="{{ route('home') }}" class="text-white mb-2">Beranda</a>
                    {{-- <a href="{{ route('facilities.index') }}" class="text-white mb-2">Fasilitas</a> --}}
                    <a href="{{ route('reservasi.index') }}" class="text-white mb-2">Reservasi Saya</a>
                    <a href="{{ route('tagihan.index') }}" class="text-white mb-2">Tagihan Saya</a>
                </div>
            </div>
            <div class="col-md-4">
                <h5>Ikuti Kami</h5>
                <a href="#" class="btn btn-outline-light btn-sm me-1">Instagram</a>
                <a href="#" class="btn btn-outline-light btn-sm me-1">Twitter</a>
            </div>
        </div>
        <hr>
        <p class="text-center small mb-0">© 2025 ChillSpace. Hak Cipta Dilindungi.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@if(session('success'))
<script> alert(@json(session('success'))); </script>
@endif
@if($errors->any())
<script> alert('Gagal mengunggah bukti: {{ $errors->first() }}'); </script>
@endif

</body>
</html>
