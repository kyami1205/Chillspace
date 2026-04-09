{{-- Ganti seluruh file Anda dengan kode ini --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - ChillSpace</title>
    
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
            max-width: 550px;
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
                <h2 class="h4 mt-3">Buat Akun Baru</h2>
                <p class="text-muted">Daftarkan properti Anda dan kelola dengan mudah.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger mb-3">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form action="{{ route('register') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                </div>
                
                <div class="mb-3">
                    <label for="phone_number" class="form-label">Nomor HP (WhatsApp)</label>
                    <input type="tel" class="form-control" id="phone_number" name="phone_number" value="{{ old('phone_number') }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="password" name="password" required>
                            <button type="button" class="btn btn-outline-secondary" id="togglePasswordReg" aria-label="Tampilkan password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                            <button type="button" class="btn btn-outline-secondary" id="togglePasswordConfirmReg" aria-label="Tampilkan konfirmasi password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">Daftar Sekarang</button>
                </div>

                <div class="text-center mt-4">
                    <p class="mb-0">Sudah punya akun? 
                        <a href="{{ route('login') }}">Login di sini</a>
                    </p>
                </div>

            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function(){
            var t1 = document.getElementById('togglePasswordReg');
            var p1 = document.getElementById('password');
            if (t1 && p1) t1.addEventListener('click', function(){
                var type = p1.getAttribute('type') === 'password' ? 'text' : 'password';
                p1.setAttribute('type', type);
                this.querySelector('i')?.classList.toggle('fa-eye-slash');
            });

            var t2 = document.getElementById('togglePasswordConfirmReg');
            var p2 = document.getElementById('password_confirmation');
            if (t2 && p2) t2.addEventListener('click', function(){
                var type = p2.getAttribute('type') === 'password' ? 'text' : 'password';
                p2.setAttribute('type', type);
                this.querySelector('i')?.classList.toggle('fa-eye-slash');
            });
        })();
    </script>
</body>
</html>