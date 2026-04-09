<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fasilitas - ChillSpace</title>
    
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

    .hero-section {
        background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                    url('https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?fit=crop&w=1920') no-repeat center center;
        background-size: cover;
        height: 50vh;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding-top: 100px;
    }

    .facility-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
        overflow: hidden;
        margin-bottom: 2rem;
    }
    .facility-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    .facility-icon {
        font-size: 2.5rem;
        color: #0d6efd;
        margin-bottom: 1rem;
    }
    .facility-img {
        height: 200px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    .facility-card:hover .facility-img {
        transform: scale(1.05);
    }

    .category-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 1;
    }

    .service-icon {
        font-size: 2rem;
        color: #0d6efd;
    }

    .navbar {
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

</style>

</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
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
                            <a class="nav-link active" href="{{ route('facilities.index') }}">Fasilitas</a>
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

                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-section">
        <div>
            <h1>Fasilitas Terbaik untuk Pengalaman Terbaik</h1>
            <p class="lead">Temukan berbagai fasilitas premium yang membuat pengalaman menginap Anda tak terlupakan</p>
        </div>
    </header>

    <!-- Filter Fasilitas -->
    <div class="container mt-5">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex flex-wrap gap-2 justify-content-center">
                    <button class="btn btn-outline-primary active" data-filter="all">Semua Fasilitas</button>
                    <button class="btn btn-outline-primary" data-filter="akomodasi">Fasilitas Akomodasi</button>
                    <button class="btn btn-outline-primary" data-filter="rekreasi">Fasilitas Rekreasi</button>
                    <button class="btn btn-outline-primary" data-filter="bisnis">Fasilitas Bisnis</button>
                    <button class="btn btn-outline-primary" data-filter="umum">Fasilitas Umum</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Fasilitas -->
    <div class="container my-5" id="semua-fasilitas">
        <div class="row">
            <!-- Fasilitas Akomodasi -->
            <div class="col-lg-4 col-md-6 mb-4 facility-item" data-category="akomodasi">
                <div class="card facility-card h-100">
                    <span class="badge bg-primary category-badge">Akomodasi</span>
                    <img src="https://images.unsplash.com/photo-1631049307264-da0ec9d70304?fit=crop&w=400" class="card-img-top facility-img" alt="Kamar Suite Mewah">
                    <div class="card-body text-center">
                        <i class="fas fa-bed facility-icon"></i>
                        <h5 class="card-title">Kamar Suite Mewah</h5>
                        <p class="card-text">Kamar suite dengan desain interior mewah, tempat tidur king size, dan pemandangan kota yang menakjubkan.</p>
                        <div class="mt-3">
                            <span class="badge bg-success">Tersedia</span>
                            <span class="badge bg-info ms-1">24/7 Service</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4 facility-item" data-category="akomodasi">
                <div class="card facility-card h-100">
                    <span class="badge bg-primary category-badge">Akomodasi</span>
                    <img src="https://images.unsplash.com/photo-1584132967334-10e028bd69f7?fit=crop&w=400" class="card-img-top facility-img" alt="Kamar Keluarga">
                    <div class="card-body text-center">
                        <i class="fas fa-home facility-icon"></i>
                        <h5 class="card-title">Kamar Keluarga</h5>
                        <p class="card-text">Kamar luas dengan multiple bedroom, cocok untuk keluarga dengan fasilitas lengkap dan area bermain anak.</p>
                        <div class="mt-3">
                            <span class="badge bg-success">Tersedia</span>
                            <span class="badge bg-warning ms-1">Family Friendly</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fasilitas Rekreasi -->
            <div class="col-lg-4 col-md-6 mb-4 facility-item" data-category="rekreasi">
                <div class="card facility-card h-100">
                    <span class="badge bg-success category-badge">Rekreasi</span>
                    <img src="https://images.unsplash.com/photo-1575429198097-0414ec08e8cd?fit=crop&w=400" class="card-img-top facility-img" alt="Kolam Renang Infinity">
                    <div class="card-body text-center">
                        <i class="fas fa-swimming-pool facility-icon"></i>
                        <h5 class="card-title">Kolam Renang Infinity</h5>
                        <p class="card-text">Kolam renang infinity dengan pemandangan alam menakjubkan, dilengkapi pool bar dan area bersantai.</p>
                        <div class="mt-3">
                            <span class="badge bg-success">Tersedia</span>
                            <span class="badge bg-info ms-1">Heated Pool</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4 facility-item" data-category="rekreasi">
                <div class="card facility-card h-100">
                    <span class="badge bg-success category-badge">Rekreasi</span>
                    <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?fit=crop&w=400" class="card-img-top facility-img" alt="Spa & Wellness">
                    <div class="card-body text-center">
                        <i class="fas fa-spa facility-icon"></i>
                        <h5 class="card-title">Spa & Wellness Center</h5>
                        <p class="card-text">Pusat perawatan spa lengkap dengan terapis profesional, sauna, steam room, dan berbagai treatment relaksasi.</p>
                        <div class="mt-3">
                            <span class="badge bg-success">Tersedia</span>
                            <span class="badge bg-danger ms-1">Premium</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fasilitas Bisnis -->
            <div class="col-lg-4 col-md-6 mb-4 facility-item" data-category="bisnis">
                <div class="card facility-card h-100">
                    <span class="badge bg-warning category-badge">Bisnis</span>
                    <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?fit=crop&w=400" class="card-img-top facility-img" alt="Meeting Room">
                    <div class="card-body text-center">
                        <i class="fas fa-briefcase facility-icon"></i>
                        <h5 class="card-title">Ruangan Meeting Premium</h5>
                        <p class="card-text">Ruangan meeting dengan kapasitas hingga 50 orang, dilengkapi teknologi presentasi terkini dan fasilitas lengkap.</p>
                        <div class="mt-3">
                            <span class="badge bg-success">Tersedia</span>
                            <span class="badge bg-info ms-1">Tech Ready</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4 facility-item" data-category="bisnis">
                <div class="card facility-card h-100">
                    <span class="badge bg-warning category-badge">Bisnis</span>
                    <img src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?fit=crop&w=400" class="card-img-top facility-img" alt="Business Center">
                    <div class="card-body text-center">
                        <i class="fas fa-laptop facility-icon"></i>
                        <h5 class="card-title">Business Center 24/7</h5>
                        <p class="card-text">Fasilitas bisnis lengkap dengan komputer, printer, scanner, dan ruang kerja privat yang tersedia 24 jam.</p>
                        <div class="mt-3">
                            <span class="badge bg-success">Tersedia</span>
                            <span class="badge bg-primary ms-1">24/7 Access</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fasilitas Umum -->
            <div class="col-lg-4 col-md-6 mb-4 facility-item" data-category="umum">
                <div class="card facility-card h-100">
                    <span class="badge bg-info category-badge">Umum</span>
                    <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?fit=crop&w=400" class="card-img-top facility-img" alt="Restoran">
                    <div class="card-body text-center">
                        <i class="fas fa-utensils facility-icon"></i>
                        <h5 class="card-title">Fine Dining Restaurant</h5>
                        <p class="card-text">Restoran mewah dengan chef profesional, menyajikan berbagai masakan internasional dan lokal terbaik.</p>
                        <div class="mt-3">
                            <span class="badge bg-success">Tersedia</span>
                            <span class="badge bg-danger ms-1">Gourmet</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4 facility-item" data-category="umum">
                <div class="card facility-card h-100">
                    <span class="badge bg-info category-badge">Umum</span>
                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?fit=crop&w=400" class="card-img-top facility-img" alt="Fitness Center">
                    <div class="card-body text-center">
                        <i class="fas fa-dumbbell facility-icon"></i>
                        <h5 class="card-title">Fitness Center Modern</h5>
                        <p class="card-text">Gym lengkap dengan equipment terbaru, area cardio, free weights, dan pelatih pribadi yang tersedia.</p>
                        <div class="mt-3">
                            <span class="badge bg-success">Tersedia</span>
                            <span class="badge bg-primary ms-1">24/7 Access</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4 facility-item" data-category="umum">
                <div class="card facility-card h-100">
                    <span class="badge bg-info category-badge">Umum</span>
                    <img src="https://images.unsplash.com/photo-1558618047-3c8c76ca7d13?fit=crop&w=400" class="card-img-top facility-img" alt="Parkir Valet">
                    <div class="card-body text-center">
                        <i class="fas fa-parking facility-icon"></i>
                        <h5 class="card-title">Parkir Valet & Security</h5>
                        <p class="card-text">Layanan parkir valet dengan keamanan 24 jam, area parkir luas, dan sistem keamanan terintegrasi.</p>
                        <div class="mt-3">
                            <span class="badge bg-success">Tersedia</span>
                            <span class="badge bg-dark ms-1">Secure</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Fasilitas -->
    <div class="container my-5">
        <div class="row text-center">
            <div class="col-md-3 col-6 mb-4">
                <div class="p-4 bg-light rounded">
                    <h3 class="text-primary">50+</h3>
                    <p class="mb-0">Jenis Fasilitas</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="p-4 bg-light rounded">
                    <h3 class="text-primary">100+</h3>
                    <p class="mb-0">Properti Tersedia</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="p-4 bg-light rounded">
                    <h3 class="text-primary">24/7</h3>
                    <p class="mb-0">Layanan Customer</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="p-4 bg-light rounded">
                    <h3 class="text-primary">98%</h3>
                    <p class="mb-0">Kepuasan Pengguna</p>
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
                        <a href="{{ url('/') }}" class="text-white mb-2">Beranda</a>
                        <a href="{{ route('facilities.index') }}" class="text-white mb-2">Fasilitas</a>
                        <a href="/reservasi-saya" class="text-white mb-2">Reservasi Saya</a>
                        <a href="/tagihan-saya" class="text-white mb-2">Tagihan Saya</a>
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
            <p class="text-center small">© 2025 chillspace. Hak Cipta Dilindungi.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
<script>
    // Filter fasilitas
    document.querySelectorAll('[data-filter]').forEach(button => {
        button.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            
            // Update active button
            document.querySelectorAll('[data-filter]').forEach(btn => {
                btn.classList.remove('active');
            });
            this.classList.add('active');
            
            // Filter items
            document.querySelectorAll('.facility-item').forEach(item => {
                if (filter === 'all' || item.getAttribute('data-category') === filter) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
</script>

</body>
</html>