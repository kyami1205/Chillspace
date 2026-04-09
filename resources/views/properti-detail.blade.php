<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $properti->name }} - ChillSpace</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
    body {
        padding-top: 80px;
    }

    nav.navbar {
        position: fixed !important;
        top: 0;
        z-index: 3000 !important;
    }

    .navbar {
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .property-image {
        width: 100%;
        height: 400px;
        object-fit: cover;
        border-radius: 10px;
    }

    .booking-form {
        background: #f8f9fa;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .price-highlight {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
        border-radius: 10px;
        text-align: center;
    }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                <i class="fas fa-home text-primary"></i> ChillSpace
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('facilities.index') }}">Fasilitas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('reservasi.index') }}">Reservasi Saya</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('tagihan.index') }}">Tagihan</a>
                    </li>
                </ul>

                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('akun') }}">Akun Saya</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('logout') }}">Logout</a></li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Register</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row">
            <!-- Detail Properti -->
            <div class="col-lg-8">
                <h1 class="mb-4">{{ $properti->name }}</h1>

                <!-- Gambar Utama -->
                @if($properti->fotoPropertis->count() > 0)
                    <img src="{{ $properti->fotoPropertis->first()->photo_url }}" alt="{{ $properti->name }}" class="property-image mb-4">
                @else
                    <div class="property-image bg-light d-flex align-items-center justify-content-center mb-4">
                        <i class="fas fa-image fa-3x text-muted"></i>
                    </div>
                @endif

                <!-- Deskripsi -->
                <div class="mb-4">
                    <h4>Deskripsi</h4>
                    <p>{{ $properti->description ?? 'Deskripsi tidak tersedia' }}</p>
                </div>

                <!-- Alamat -->
                <div class="mb-4">
                    <h4><i class="fas fa-map-marker-alt text-danger"></i> Lokasi</h4>
                    <p>{{ $properti->address }}</p>
                </div>

                <!-- Kapasitas -->
                <div class="mb-4">
                    <h4><i class="fas fa-users text-primary"></i> Kapasitas</h4>
                    <p>Maksimal {{ $properti->capacity }} orang</p>
                </div>

                <!-- Fasilitas -->
                @if($properti->fasilitas->count() > 0)
                    <div class="mb-4">
                        <h4><i class="fas fa-concierge-bell text-success"></i> Fasilitas</h4>
                        <div class="row">
                            @foreach($properti->fasilitas as $fasilitas)
                                <div class="col-md-4 mb-2">
                                    <i class="fas fa-check text-success"></i> {{ $fasilitas->name }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Form Pemesanan -->
            <div class="col-lg-4">
                <div class="booking-form">
                    <h4 class="mb-4">Pesan Sekarang</h4>

                    @auth
                        <form action="{{ route('reservasi.create') }}" method="POST">
                            @csrf
                            <input type="hidden" name="properti_id" value="{{ $properti->id }}">

                            <div class="mb-3">
                                <label class="form-label">Tanggal Check-in</label>
                                <input type="date" name="checkin" class="form-control" required min="{{ date('Y-m-d') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tanggal Check-out</label>
                                <input type="date" name="checkout" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Jumlah Tamu</label>
                                <input type="number" name="jumlah_tamu" class="form-control" min="1" max="{{ $properti->capacity }}" required>
                            </div>

                            <!-- Harga -->
                            <div class="price-highlight mb-3">
                                @if($properti->type == 'stay')
                                    <h5>Rp {{ number_format($properti->price_per_night ?? 0, 0, ',', '.') }}/malam</h5>
                                @else
                                    <h5>Rp {{ number_format($properti->price_per_hour ?? 0, 0, ',', '.') }}/jam</h5>
                                @endif
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-calendar-check"></i> Pesan Sekarang
                            </button>
                        </form>
                    @else
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            Silakan <a href="{{ route('login') }}">login</a> terlebih dahulu untuk melakukan pemesanan.
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Validasi tanggal check-out harus setelah check-in
        document.querySelector('input[name="checkin"]').addEventListener('change', function() {
            const checkin = this.value;
            const checkout = document.querySelector('input[name="checkout"]');
            checkout.min = checkin;
            if (checkout.value && checkout.value <= checkin) {
                checkout.value = '';
            }
        });
    </script>
</body>
</html>