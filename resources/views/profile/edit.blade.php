<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - ChillSpace</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        body { background-color: #f8f9fa; }
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-card {
            max-width: 600px; /* Sedikit lebih lebar */
            width: 100%;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            padding: 2.5rem;
        }
        .auth-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .auth-header .navbar-brand {
            font-size: 1.75rem;
            text-decoration: none;
            color: #212529;
        }
    </style>
</head>
<body>

    <div class="auth-container py-5">
        <div class="auth-card">

            <div class="auth-header">
                <a class="navbar-brand fw-bold" href="/">
                    <i class="fas fa-map-marked-alt text-primary"></i>
                    ChillSpace
                </a>
                <h2 class="h4 mt-3">Profil Saya</h2>
                <p class="text-muted">Perbarui informasi akun Anda di sini.</p>
            </div>

            @if (session('success'))
                <div class="alert alert-success mb-3">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger mb-3">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                
                <h5 class="mb-3">Informasi Akun</h5>

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                </div>
                
                <div class="mb-3">
                    <label for="phone_number" class="form-label">Nomor HP</label>
                    <input type="tel" class="form-control" id="phone_number" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Peran Anda</label>
                    <input type="text" class="form-control" value="{{ ucfirst($user->role) }}" disabled readonly>
                    <div class="form-text">Peran tidak dapat diubah.</div>
                </div>

                <hr class="my-4">

                <p>
                    <a class="btn btn-outline-secondary" data-bs-toggle="collapse" href="#collapsePassword" role="button" aria-expanded="false" aria-controls="collapsePassword">
                        <i class="fas fa-lock me-2"></i> Klik untuk Ubah Password (Opsional)
                    </a>
                </p>

                <div class="collapse" id="collapsePassword">
                    <div class="card card-body bg-light border-0">
                        
                        <p class="text-muted small">Biarkan kosong jika Anda tidak ingin mengubah password.</p>

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Password Saat Ini</label>
                            <input type="password" class="form-control" id="current_password" name="current_password">
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password Baru</label>
                            <input type="password" class="form-control" id="password" name="password">
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                        </div>

                    </div>
                </div>
                <div class="row g-3 mt-4">
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-primary btn-lg w-100">Simpan Perubahan</button>
                    </div>
                    <div class="col-md-6">
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-lg w-100">Kembali ke Beranda</a>
                    </div>
                </div>

            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>