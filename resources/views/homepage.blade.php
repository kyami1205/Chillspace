<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - ChillSpace</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
    body {
        padding-top: 80px;
    }

    /* Bootstrap Overrides for Indigo Theme */
    :root, [data-bs-theme="light"] {
        --bs-primary: #4f46e5;      /* Indigo 600 */
        --bs-primary-rgb: 79, 70, 229;
        --bs-link-color: #4f46e5;
        --bs-body-bg: #eef2ff;      /* Indigo 50 (Soft Tint) */
        --bs-body-color: #334155;   /* Slate 700 */
    }

    /* Dark Mode Bootstrap Overrides */
    [data-bs-theme="dark"] {
        --bs-body-bg: #0f172a;      /* Slate 900 */
        --bs-body-color: #cbd5e1;   /* Slate 300 */
        --bs-primary: #6366f1;      /* Indigo 500 */
    }

    .text-primary { color: #4f46e5 !important; }
    .btn-primary { 
        background-color: #4f46e5 !important; 
        border-color: #4f46e5 !important; 
    }
    .btn-outline-primary {
        color: #4f46e5 !important;
        border-color: #4f46e5 !important;
    }
    .btn-outline-primary:hover {
        background-color: #4f46e5 !important;
        color: white !important;
    }
    .service-icon {
        color: #14b8a6 !important; /* Teal for icons */
    }

    /* Navbar menempel di atas */
    nav.navbar {
        position: fixed !important;
        top: 0;
        z-index: 3000 !important;
    }

    .hero-section {
        background: url('https://images.unsplash.com/photo-1540541338287-41700207dee6?fit=crop&w=1920') no-repeat center center;
        background-size: cover;
        height: 70vh; 
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding-top: 100px; 
    }
    .hero-section h1 {
        font-weight: 700;
        text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
    }
    
    /* REMOVED OLD .service-icon RULE TO PREVENT CONFLICT */

    .navbar {
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    body {
        padding-top: 70px; 
    }

    .btn-facilities {
        background: white;
        color: #4f46e5; /* Updated to Indigo */
        border: 2px solid white;
        font-weight: 600;
        padding: 12px 30px;
        border-radius: 25px;
        transition: all 0.3s ease;
    }
    .btn-facilities:hover {
        background: transparent;
        color: white;
        transform: translateY(-2px);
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
                            <a class="nav-link" href="{{ route('reservasi.index') }}">Reservasi Saya</a>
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
                @endauth

                    <li class="nav-item ms-lg-3">
                        <button onclick="toggleTheme()" class="btn btn-outline-secondary rounded-circle" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                            <i id="theme-icon" class="fas fa-moon"></i>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-section">
        <div>
            @auth
                <h1 style="font-size: 2.5rem; font-weight: 300;">Selamat Datang Kembali,</h1>
                <h1 class="display-4" style="font-weight: 700;">{{ Auth::user()->name }}</h1>
                <p class="lead mt-3">Temukan penginapan dan venue terbaik dengan fasilitas lengkap</p>
            @else
                <h1>Temukan Dimensi Baru Kemewahan & Acara</h1>
                <p class="lead">Pesan Penginapan & Venue Tanpa Ribet</p>
                <div class="mt-4">
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg me-3">Mulai Sekarang</a>
                </div>
            @endauth 
        </div>
    </header>

    <!-- CTA Section untuk Fasilitas -->
    <div class="container">
        <div class="facilities-cta text-center">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-5" id="penginapan">
        <div class="text-center mb-4">
            <h2>Pilihan Penginapan Terbaik Kami</h2>
            <p>Temukan kenyamanan dan kemewahan di pilihan terbaik kami.</p>
        </div>
        
        <div class="row">
            @forelse($topStays as $stay)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    @if($stay->fotoPropertis->isNotEmpty())
                        <img src="{{ asset('storage/' . $stay->fotoPropertis->first()->photo_url) }}" class="card-img-top" alt="{{ $stay->name }}" style="height: 200px; object-fit: cover;">
                    @else
                        <img src="https://via.placeholder.com/800x600?text=No+Image" class="card-img-top" alt="Placeholder" style="height: 200px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $stay->name }}</h5>
                        <p class="card-text text-muted small">{{ Str::limit($stay->description, 80) }}</p>
                        <p class="card-text">Mulai dari <strong>Rp {{ number_format($stay->price_per_night, 0, ',', '.') }}</strong> / malam</p>
                        <a href="{{ route('properti.show', $stay->id) }}" class="btn btn-outline-primary w-100">Lihat Detail</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Belum ada data penginapan yang tersedia saat ini.</p>
            </div>
            @endforelse
        </div>
    </div>

    <div class="container my-5 bg-body-tertiary p-4 rounded" id="venue-acara">
        <div class="text-center mb-4">
            <h2>Temukan Venue Acara Sempurna Anda</h2>
            <p>Dari rapat perusahaan hingga perayaan akbar.</p>
        </div>
        
        <div class="row">
            @forelse($topEvents as $event)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    @if($event->fotoPropertis->isNotEmpty())
                        <img src="{{ asset('storage/' . $event->fotoPropertis->first()->photo_url) }}" class="card-img-top" alt="{{ $event->name }}" style="height: 200px; object-fit: cover;">
                    @else
                        <img src="https://via.placeholder.com/800x600?text=No+Image" class="card-img-top" alt="Placeholder" style="height: 200px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $event->name }}</h5>
                        <p class="card-text text-muted small">{{ Str::limit($event->description, 80) }}</p>
                        <p class="card-text">Mulai dari <strong>Rp {{ number_format($event->price_per_hour, 0, ',', '.') }}</strong> / jam</p>
                        <a href="{{ route('properti.show', $event->id) }}" class="btn btn-outline-primary w-100">Lihat Detail</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Belum ada data venue yang tersedia saat ini.</p>
            </div>
            @endforelse
        </div>
    </div>

    <div class="container my-5" id="fasilitas-populer">
        <div class="text-center mb-4">
            <h2>Fasilitas Populer Kami</h2>
            <p class="lead">Beberapa fasilitas unggulan yang tersedia di properti kami</p>
        </div>
        <div class="row text-center justify-content-center">
            @forelse($fasilitas as $fasil)
            <div class="col-md-2 col-4 mb-3">
                <i class="service-icon fa-solid fa-{{ $fasil->icon }}"></i>
                <h6 class="mt-2">{{ $fasil->name }}</h6>
            </div>
            @empty
             <div class="col-12 text-center py-5">
                <p class="text-muted">Fasilitas sedang diperbarui.</p>
            </div>
            @endforelse
        </div>
    </div>

    <footer class="bg-dark text-white p-5 mt-5" id="tentang-kami">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>Tentang ChillSpace</h5>
                    <p class="small">ChillSpace adalah platform terdepan untuk reservasi penginapan mewah dan venue acara eksklusif di seluruh Indonesia.</p>
                    <p class="small">
                        <i class="fas fa-map-marker-alt me-2"></i> Jl. Jend. Sudirman No. 1, Jakarta<br>
                        <i class="fas fa-phone me-2"></i> +62 21 1234 5678<br>
                        <i class="fas fa-envelope me-2"></i> info@chillspace.test
                    </p>
                </div>
                <div class="col-md-4">
                    <h5>Menu Cepat</h5>
                    <div class="d-flex flex-column">
                        <a href="/" class="text-white mb-2">Beranda</a>
                        <a href="#penginapan" class="text-white mb-2">Penginapan</a>
                        <a href="#venue-acara" class="text-white mb-2">Venue Acara</a>
                    </div>
                    <h5 class="mt-4">Berita</h5>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" placeholder="Email Anda">
                        <button class="btn btn-primary" type="button">Daftar</button>
                    </div>
                </div>
                <div class="col-md-4" id="kontak">
                    <h5>Ikuti Kami</h5>
                    <a href="#" class="btn btn-outline-light btn-sm me-1">Facebook</a>
                    <a href="#" class="btn btn-outline-light btn-sm me-1">Twitter</a>
                    <a href="#" class="btn btn-outline-light btn-sm me-1">Instagram</a>
                    
                    <h5 class="mt-4">Vila Favorit</h5>
                    <div class="row g-2">
                        @foreach($galleryPropertis as $prop)
                            <div class="col-4">
                                <a href="{{ route('properti.show', $prop->id) }}" title="{{ $prop->name }}">
                                    @php
                                        $cover = $prop->fotoPropertis->where('is_cover', true)->first() ?? $prop->fotoPropertis->first();
                                        $imgUrl = $cover ? asset('storage/' . $cover->photo_url) : 'https://placehold.co/100';
                                    @endphp
                                    <img src="{{ $imgUrl }}" class="img-fluid rounded shadow-sm hover-zoom" style="aspect-ratio: 1/1; object-fit: cover; width: 100%;" alt="{{ $prop->name }}">
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <hr>
            <p class="text-center small">© 2025 ChillSpace. Hak Cipta Dilindungi.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    </body>
</html>