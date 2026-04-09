<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Saya - ChillSpace</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        body {
            padding-top: 80px;
        }

        /* Navbar menempel di atas */
        nav.navbar {
            position: fixed !important;
            top: 0;
            z-index: 3000 !important;
        }

        .navbar {
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                        url('https://images.unsplash.com/photo-1566073771259-6a8506099945?fit=crop&w=1920') no-repeat center center;
            background-size: cover;
            height: 40vh;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding-top: 100px;
            margin-bottom: 3rem;
        }

        .reservation-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
            transition: all 0.3s ease;
            overflow: hidden;
        }
        .reservation-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .property-image {
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
        }
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.875rem;
        }
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        .status-confirmed {
            background: #d1edff;
            color: #0d6efd;
        }
        .status-active {
            background: #d1f2eb;
            color: #155724;
        }
        .status-completed {
            background: #e2e3e5;
            color: #383d41;
        }
        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }
        .tab-content {
            background: var(--bs-body-bg);
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 2rem;
            margin-top: 2rem;
        }
        .nav-tabs .nav-link {
            border: none;
            padding: 1rem 2rem;
            font-weight: 500;
            color: #6c757d;
            border-radius: 10px 10px 0 0;
            transition: all 0.3s ease;
        }
        .nav-tabs .nav-link.active {
            background: var(--bs-body-bg);
            color: #0d6efd;
            border-bottom: 3px solid #0d6efd;
            border-color: var(--bs-border-color) var(--bs-border-color) var(--bs-body-bg);
        }
        .nav-tabs .nav-link:hover {
            color: #0d6efd;
        }
        .action-btn {
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            font-weight: 500;
        }
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #6c757d;
        }
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: #dee2e6;
        }
        .section-title {
            position: relative;
            padding-bottom: 1rem;
            margin-bottom: 2rem;
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: #0d6efd;
            border-radius: 2px;
        }
        .timeline {
            position: relative;
            padding-left: 2rem;
        }
        .timeline::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #0d6efd;
        }
        .timeline-step {
            position: relative;
            margin-bottom: 1.5rem;
        }
        .timeline-step::before {
            content: '';
            position: absolute;
            left: -2rem;
            top: 0.5rem;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #0d6efd;
            border: 2px solid white;
        }
        .timeline-step.completed::before {
            background: #28a745;
        }
        .timeline-step.current::before {
            background: #ffc107;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }
        .price-highlight {
            font-size: 1.5rem;
            font-weight: bold;
            color: #0d6efd;
        }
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

<body>

    <nav class="navbar navbar-expand-lg bg-body-tertiary fixed-top">
        <div class="container">
            
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                <i class="fas fa-map-marked-alt text-primary"></i>
                ChillSpace
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">

                {{-- JIKA PENGGUNA BELUM LOGIN (GUEST) --}}
                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item ms-2">
                        <a class="btn btn-primary" href="{{ route('register') }}">Daftar Sekarang</a>
                    </li>
                @endguest

                {{-- JIKA PENGGUNA SUDAH LOGIN (AUTH) --}}
                @auth
                    {{-- Menambahkan 'ms-lg-3' untuk memberi jarak di desktop --}}
                    
                    @if(Auth::user()->role == 'penyewa')
                        <li class="nav-item ms-lg-3">
                            <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                        </li>
                        <li class="nav-item ms-lg-3">
                            {{-- <a class="nav-link" href="{{ route('facilities.index') }}">Fasilitas</a> --}}
                        </li>
                        <li class="nav-item ms-lg-3">
                            <a class="nav-link active" href="{{ route('reservasi.index') }}">Reservasi Saya</a>
                        </li>
                        <li class="nav-item ms-lg-3">
                            <a class="nav-link" href="{{ route('tagihan.index') }}">Tagihan Saya</a>
                        </li>
                    @endif

                    <li class="nav-item dropdown ms-lg-3">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Hi, {{ explode(' ', Auth::user()->name)[0] }}
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profil Saya</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">Logout</button>
                                </form>
                            </li>
                        </ul>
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

    <!-- Hero Section -->
    <header class="hero-section">
        <div>
            @auth
                <h1 style="font-size: 2.5rem; font-weight: 300;">Kelola Reservasi Anda</h1>
                <h1 class="display-4" style="font-weight: 700;">Hi, {{ Auth::user()->name }}</h1>
                <p class="lead mt-3">Pantau dan kelola semua reservasi penginapan dan venue Anda di satu tempat</p>
            @else
                <h1>Reservasi Saya</h1>
                <p class="lead">Login untuk melihat dan mengelola reservasi Anda</p>
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg mt-3">Login Sekarang</a>
            @endauth
        </div>
    </header>

    <div class="container my-5">
        <div class="row">
            <div class="col-12">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="section-title">Reservasi Saya</h2>
                        <p class="text-muted">Kelola semua reservasi penginapan dan venue Anda</p>
                    </div>
                    @auth
                    <a href="{{ route('home') }}" class="btn btn-outline-primary">
                        <i class="fas fa-plus me-2"></i>Buat Reservasi Baru
                    </a>
                    @endauth
                </div>

                <!-- Tabs -->
                <ul class="nav nav-tabs mb-4" id="reservasiTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab">
                            <i class="fas fa-list me-2"></i>Semua Reservasi
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="active-tab" data-bs-toggle="tab" data-bs-target="#active" type="button" role="tab">
                            <i class="fas fa-play-circle me-2"></i>Aktif
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="upcoming-tab" data-bs-toggle="tab" data-bs-target="#upcoming" type="button" role="tab">
                            <i class="fas fa-clock me-2"></i>Mendatang
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="completed-tab" data-bs-toggle="tab" data-bs-target="#completed" type="button" role="tab">
                            <i class="fas fa-check-circle me-2"></i>Selesai
                        </button>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content" id="reservasiTabContent">
                    
                    <!-- Semua Reservasi -->
                    <div class="tab-pane fade show active" id="all" role="tabpanel">
                        @auth
                            @if($reservasis->count() > 0)
                                @foreach($reservasis as $reservasi)
                                    @include('reservasi.partials.card', ['reservasi' => $reservasi])
                                @endforeach
                            @else
                                <div class="empty-state">
                                    <i class="fas fa-calendar-times"></i>
                                    <h4>Belum Ada Reservasi</h4>
                                    <p>Mulai pesan penginapan atau venue pertama Anda</p>
                                    <a href="{{ route('home') }}" class="btn btn-primary px-3 py-1 mt-3 rounded-pill" style="font-size: 0.95rem;">
                                        <i class="fas fa-search me-2"></i>Jelajahi Pilihan
                                    </a>



                                </div>
                            @endif
                        @else
                            <div class="empty-state">
                                <i class="fas fa-lock"></i>
                                <h4>Login Diperlukan</h4>
                                <p>Silakan login untuk melihat reservasi Anda</p>
                                <a href="{{ route('login') }}" class="btn btn-primary mt-3">
                                    <i class="fas fa-sign-in-alt me-2"></i>Login Sekarang
                                </a>
                            </div>
                        @endauth
                    </div>

                    <!-- Tab Aktif -->
                    <div class="tab-pane fade" id="active" role="tabpanel">
                        @auth
                            @php
                                $activeReservations = $reservasis->whereIn('status', ['confirmed', 'active']);
                            @endphp
                            
                            @if($activeReservations->count() > 0)
                                @foreach($activeReservations as $reservasi)
                                    @include('reservasi.partials.card', ['reservasi' => $reservasi])
                                @endforeach
                            @else
                                <div class="empty-state">
                                    <i class="fas fa-bed"></i>
                                    <h4>Tidak Ada Reservasi Aktif</h4>
                                    <p>Anda tidak memiliki reservasi yang sedang berjalan</p>
                                </div>
                            @endif
                        @else
                            <div class="empty-state">
                                <i class="fas fa-lock"></i>
                                <h4>Login Diperlukan</h4>
                                <p>Silakan login untuk melihat reservasi aktif</p>
                            </div>
                        @endauth
                    </div>

                    <!-- Tab Mendatang -->
                    <div class="tab-pane fade" id="upcoming" role="tabpanel">
                        @auth
                            @php
                                $upcomingReservations = $reservasis->where('status', 'pending')
                                    ->where('start_datetime', '>', now());
                            @endphp
                            
                            @if($upcomingReservations->count() > 0)
                                @foreach($upcomingReservations as $reservasi)
                                @foreach($upcomingReservations as $reservasi)
                                    @include('reservasi.partials.card', ['reservasi' => $reservasi, 'hidePayment' => true])
                                @endforeach
                                @endforeach
                            @else
                                <div class="empty-state">
                                    <i class="fas fa-clock"></i>
                                    <h4>Tidak Ada Reservasi Mendatang</h4>
                                    <p>Semua reservasi Anda sudah berjalan atau selesai</p>
                                </div>
                            @endif
                        @else
                            <div class="empty-state">
                                <i class="fas fa-lock"></i>
                                <h4>Login Diperlukan</h4>
                                <p>Silakan login untuk melihat reservasi mendatang</p>
                            </div>
                        @endauth
                    </div>

                    <!-- Tab Selesai -->
                    <div class="tab-pane fade" id="completed" role="tabpanel">
                        @auth
                            @php
                                $completedReservations = $reservasis->where('status', 'completed');
                            @endphp
                            
                            @if($completedReservations->count() > 0)
                                @foreach($completedReservations as $reservasi)
                                @foreach($completedReservations as $reservasi)
                                    @include('reservasi.partials.card', ['reservasi' => $reservasi, 'hidePayment' => true])
                                @endforeach
                                @endforeach
                            @else
                                <div class="empty-state">
                                    <i class="fas fa-check-circle"></i>
                                    <h4>Belum Ada Reservasi Selesai</h4>
                                    <p>Reservasi yang sudah selesai akan muncul di sini</p>
                                </div>
                            @endif
                        @else
                            <div class="empty-state">
                                <i class="fas fa-lock"></i>
                                <h4>Login Diperlukan</h4>
                                <p>Silakan login untuk melihat riwayat reservasi</p>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white p-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>Tentang ChillSpace</h5>
                    <p class="small">ChillSpace adalah platform terdepan untuk reservasi penginapan mewah dan venue acara eksklusif di seluruh Indonesia.</p>
                    <p class="small">
                        <i class="fas fa-map-marker-alt me-2"></i> Jl. Jend. Sudirman No. 1, Jakarta<br>
                        <i class="fas fa-phone me-2"></i> +62 21 1234 5678<br>
                        <i class="fas fa-envelope me-2"></i> info@ChillSpace.test
                    </p>
                </div>
                <div class="col-md-4">
                    <h5>Menu Cepat</h5>
                    <div class="d-flex flex-column">
                        <a href="{{ route('home') }}" class="text-white mb-2">Beranda</a>
                        {{-- <a href="{{ route('facilities.index') }}" class="text-white mb-2">Fasilitas</a> --}}
                        <a href="{{ route('reservasi.index') }}" class="text-white mb-2">Reservasi Saya</a>
                        <a href="{{ route('tagihan.index') }}" class="text-white mb-2">Tagihan Saya</a>
                    </div>
                    <h5 class="mt-4">Berita</h5>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" placeholder="Email Anda">
                        <button class="btn btn-primary" type="button">Daftar</button>
                    </div>
                </div>
                <div class="col-md-4">
                    <h5>Ikuti Kami</h5>
                    <a href="#" class="btn btn-outline-light btn-sm me-1">Facebook</a>
                    <a href="#" class="btn btn-outline-light btn-sm me-1">Twitter</a>
                    <a href="#" class="btn btn-outline-light btn-sm me-1">Instagram</a>
                    
                    <h5 class="mt-4">Galeri</h5>
                    <div class="row g-2">
                        <div class="col-4"><img src="https://images.unsplash.com/photo-1540541338287-41700207dee6?fit=crop&w=100" class="img-fluid rounded"></div>
                        <div class="col-4"><img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?fit=crop&w=100" class="img-fluid rounded"></div>
                        <div class="col-4"><img src="https://images.unsplash.com/photo-1600585154340-be6164a83659?fit=crop&w=100" class="img-fluid rounded"></div>
                        <div class="col-4"><img src="https://images.unsplash.com/photo-1518780664697-55e3ad937233?fit=crop&w=100" class="img-fluid rounded"></div>
                        <div class="col-4"><img src="https://images.unsplash.com/photo-1519451241320-c8de2338d019?fit=crop&w=100" class="img-fluid rounded"></div>
                        <div class="col-4"><img src="https://images.unsplash.com/photo-1590073242678-70ee3c28a303?fit=crop&w=100" class="img-fluid rounded"></div>
                    </div>
                </div>
            </div>
            <hr>
            <p class="text-center small">© 2025 ChillSpace. Hak Cipta Dilindungi.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Update status badges on page load
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.status-badge').forEach(badge => {
                const status = badge.getAttribute('data-status');
                const statusMap = {
                    'pending': { class: 'status-pending', text: 'Menunggu Konfirmasi' },
                    'confirmed': { class: 'status-confirmed', text: 'Terkonfirmasi' },
                    'active': { class: 'status-active', text: 'Sedang Berjalan' },
                    'completed': { class: 'status-completed', text: 'Selesai' },
                    'cancelled': { class: 'status-cancelled', text: 'Dibatalkan' }
                };
                
                const statusInfo = statusMap[status] || { class: 'status-pending', text: status };
                badge.className = `status-badge ${statusInfo.class}`;
                badge.textContent = statusInfo.text;
            });
        });
    </script>
</body>
</html>