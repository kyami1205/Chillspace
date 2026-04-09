<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ChillSpace Admin</title>

    {{-- Bootstrap & Font Awesome --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            background-color: #f5f7fa;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        .sidebar {
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            min-height: calc(100vh - 70px);
        }
        .sidebar .nav-link {
            color: #666;
            padding: 1rem 1.5rem;
            border-left: 3px solid transparent;
            transition: all 0.3s ease;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #f8f9fa;
            color: #667eea;
            border-left-color: #667eea;
        }
        .content-area {
            padding: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border-left: 4px solid #667eea;
            position: relative;
            overflow: hidden;
            padding-right: 3.5rem;
        }
        .stat-card.green { border-left-color: #10b981; }
        .stat-card.blue { border-left-color: #3b82f6; }
        .stat-card.purple { border-left-color: #8b5cf6; }
        .stat-card .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: #333;
        }
        .stat-card .stat-label {
            color: #999;
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }
        .stat-card .stat-icon {
            font-size: 2.5rem;
            opacity: 0.2;
            position: absolute;
            right: 1rem;
            bottom: 0.7rem;
            float: none;
        }
        /* Filament / resource view overrides: make content use full area inside .content-area */
        .content-area {
            padding: 1.5rem 2rem;
        }
        .content-area .filament-page,
        .content-area .filament-resources-index,
        .content-area .filament-resources-view {
            max-width: none !important;
            width: 100% !important;
        }
        /* Make Filament cards/sections stretch */
        .content-area .filament-resources-view .filament-forms-section,
        .content-area .filament-resources-view .filament-infolist,
        .content-area .filament-resources-view .filament-card {
            max-width: 100% !important;
            width: 100% !important;
        }
        /* Ensure grid columns can expand */
        .content-area .grid,
        .content-area .filament-resources-view .grid {
            grid-template-columns: repeat(12, minmax(0, 1fr)) !important;
        }
        /* Target any Tailwind max-width utility applied by Filament */
        [class*="max-w-"] {
            max-width: none !important;
            width: 100% !important;
        }
        .mx-auto {
            margin-left: 0 !important;
            margin-right: 0 !important;
        }
        .container {
            max-width: none !important;
            width: 100% !important;
        }
    </style>
</head>
<body>

    @php
        $admin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
    @endphp

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('filament.admin.pages.dashboard') }}">
                <i class="fas fa-map-marked-alt"></i> ChillSpace Admin
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle"></i> {{ $admin->name ?? 'Admin ChillSpace' }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminDropdown">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-user"></i> Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('admin.logout') }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt"></i> Log Out
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- BODY --}}
    <div class="container-fluid">
        <div class="row">
            {{-- SIDEBAR --}}
            <nav class="col-md-2 col-lg-2 d-md-block sidebar">
                <div class="pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('filament.admin.pages.dashboard') ? 'active' : '' }}"
                               href="{{ route('filament.admin.pages.dashboard') }}">
                                <i class="fas fa-home me-2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="fas fa-building me-2"></i> Properti
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="fas fa-calendar-check me-2"></i> Reservasi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="fas fa-credit-card me-2"></i> Pembayaran
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="fas fa-users me-2"></i> Penyewa
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="fas fa-cog me-2"></i> Pengaturan
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            {{-- KONTEN --}}
            <main class="col-md-10 ms-sm-auto col-lg-10 content-area" style="max-width: none !important; width: 100% !important;">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Ensure Filament inner containers are expanded if Tailwind utilities are present
        document.addEventListener('DOMContentLoaded', function () {
            const selectors = [
                '.filament-page',
                '.filament-resources-view',
                '.filament-resources-index',
                '.filament-main',
                '.filament-app',
                '.filament-layout',
                '.filament-main-content',
                '.filament-container',
                '.container',
            ];

            selectors.forEach(function (sel) {
                document.querySelectorAll(sel).forEach(function (el) {
                    el.style.maxWidth = 'none';
                    el.style.width = '100%';
                    el.style.marginLeft = '0';
                    el.style.marginRight = '0';
                });
            });

            // Also remove Tailwind max-w- classes by inspecting className
            document.querySelectorAll('[class]').forEach(function (el) {
                if (/\bmax-w-/.test(el.className)) {
                    el.style.maxWidth = 'none';
                    el.style.width = '100%';
                }
            });
        });
    </script>
</body>
</html>
