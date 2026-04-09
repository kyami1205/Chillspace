{{-- Salin semua kode ini ke resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ChillSpace</title>
    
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
            max-width: 450px;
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
                <h2 class="h4 mt-3">Selamat Datang Kembali</h2>
                <p class="text-muted">Silakan login ke akun Anda.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    Email atau Password salah.
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autofocus>
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password" required>
                        <button type="button" class="btn btn-outline-secondary" id="togglePassword" aria-label="Tampilkan password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">Login</button>
                </div>

                <div class="text-center mt-4">
                    <p class="mb-0">Belum punya akun? 
                        <a href="{{ route('register') }}">Daftar di sini</a>
                    </p>
                </div>

                <hr class="my-4">
            </form>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function(){
            var toggle = document.getElementById('togglePassword');
            var input = document.getElementById('password');
            if (!toggle || !input) return;
            toggle.addEventListener('click', function(){
                var type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);
                var icon = this.querySelector('i');
                if (icon) icon.classList.toggle('fa-eye-slash');
            });
        })();
    </script>
</body>
</html>