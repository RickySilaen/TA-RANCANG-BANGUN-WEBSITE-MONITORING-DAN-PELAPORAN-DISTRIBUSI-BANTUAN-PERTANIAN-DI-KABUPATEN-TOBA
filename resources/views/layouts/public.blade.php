<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dinas Pertanian Kabupaten Toba')</title>
    <link rel="icon" href="{{ asset('images/logo-dinas-pertanian-toba.png') }}" type="image/png">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome - Multiple CDN Fallbacks -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.1/css/all.min.css" integrity="sha384-DyZ88mC6Up2uqS4h/KRgHuoeGwBcD4Ng9SiP4dIRy0EXTlnuz47vAwmeGwVChigm" crossorigin="anonymous" onerror="this.onerror=null;this.href='https://use.fontawesome.com/releases/v6.4.0/css/all.css';" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    <!-- AOS CSS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">

    <!-- Modern Style -->
    <link rel="stylesheet" href="{{ asset('css/modern-style.css') }}">

    <style>
        :root {
            --primary-green: #2e7d32;
            --secondary-green: #388e3c;
            --light-green: #4caf50;
            --dark-green: #1b5e20;
            --yellow: #ffc107;
            --text-dark: #1a202c;
            --text-gray: #4a5568;
        }

        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
        }

        /* Navbar Modern */
        .navbar-modern {
            background: linear-gradient(135deg, var(--dark-green) 0%, var(--primary-green) 100%);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            padding: 0;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            transition: all 0.3s ease;
        }

        .navbar-modern .container-fluid {
            padding: 0.75rem 2rem;
        }

        .navbar-brand-modern {
            display: flex;
            align-items: center;
            gap: 1rem;
            text-decoration: none;
        }

        .navbar-logo {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: white;
            padding: 5px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transition: transform 0.3s ease;
        }

        .navbar-logo:hover {
            transform: scale(1.05);
        }

        .navbar-title {
            color: white;
            font-size: 1.25rem;
            font-weight: 700;
            margin: 0;
            line-height: 1.2;
        }

        .navbar-subtitle {
            color: rgba(255,255,255,0.8);
            font-size: 0.75rem;
            margin: 0;
        }

        .nav-link-modern {
            color: white !important;
            font-weight: 500;
            padding: 0.5rem 1.25rem !important;
            margin: 0 0.25rem;
            border-radius: 25px;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .nav-link-modern:hover,
        .nav-link-modern.active {
            background: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }

        .btn-login-modern {
            background: var(--yellow) !important;
            color: var(--dark-green) !important;
            font-weight: 600;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(255,193,7,0.3);
        }

        .btn-login-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(255,193,7,0.4);
        }

        .btn-register-modern {
            background: transparent !important;
            color: white !important;
            font-weight: 600;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            border: 2px solid white;
            transition: all 0.3s ease;
        }

        .btn-register-modern:hover {
            background: white !important;
            color: var(--primary-green) !important;
            transform: translateY(-2px);
        }

        /* Main Content */
        .main-content-public {
            margin-top: 80px;
            min-height: calc(100vh - 80px);
        }

        /* Footer Modern */
        .footer-modern {
            background: linear-gradient(135deg, var(--dark-green) 0%, var(--primary-green) 100%);
            color: white;
            padding: 3rem 0 1rem;
            margin-top: 4rem;
        }

        /* Footer Logo Fallback */
        .footer-logo-fallback {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-circle {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border: 3px solid rgba(255,255,255,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .logo-text {
            text-align: center;
            color: var(--primary-green);
        }

        .logo-main {
            font-size: 1.2rem;
            font-weight: 900;
            line-height: 1;
            margin-bottom: 2px;
        }

        .logo-sub {
            font-size: 0.65rem;
            font-weight: 700;
            line-height: 1;
            opacity: 0.8;
        }

        .footer-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .footer-link {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
        }

        .footer-link:hover {
            color: white;
            transform: translateX(5px);
        }

        .social-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            color: white;
            margin-right: 0.5rem;
            transition: all 0.3s ease;
        }

        .social-icon:hover {
            background: white;
            color: var(--primary-green);
            transform: translateY(-3px);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.2);
            padding-top: 1.5rem;
            margin-top: 2rem;
            text-align: center;
            color: rgba(255,255,255,0.7);
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .navbar-modern .container-fluid {
                padding: 0.75rem 1rem;
            }

            .navbar-title {
                font-size: 1rem;
            }

            .navbar-subtitle {
                font-size: 0.65rem;
            }

            .navbar-logo {
                width: 40px;
                height: 40px;
            }

            .main-content-public {
                margin-top: 70px;
            }
        }

        /* Navbar Toggle */
        .navbar-toggler {
            border: none;
            padding: 0.5rem;
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255, 255, 255, 1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-modern navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand-modern" href="{{ route('home') }}">
                <img src="{{ asset('images/logo-dinas-pertanian-toba.png') }}" 
                     alt="Logo" 
                     class="navbar-logo"
                     onerror="this.src='https://ui-avatars.com/api/?name=Dinas+Pertanian&background=2e7d32&color=fff'">
                <div>
                    <div class="navbar-title">Dinas Pertanian Toba</div>
                    <div class="navbar-subtitle">Kabupaten Toba Samosir</div>
                </div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link-modern {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class="fas fa-home me-1"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-modern {{ request()->routeIs('tentang') ? 'active' : '' }}" href="{{ route('tentang') }}">
                            <i class="fas fa-info-circle me-1"></i> Tentang
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-modern {{ request()->routeIs('bantuan.publik') ? 'active' : '' }}" href="{{ route('bantuan.publik') }}">
                            <i class="fas fa-hand-holding-heart me-1"></i> Bantuan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-modern {{ request()->routeIs('laporan.publik') ? 'active' : '' }}" href="{{ route('laporan.publik') }}">
                            <i class="fas fa-chart-line me-1"></i> Laporan
                        </a>
                    </li>
                    @if(isset($showBerita) && $showBerita)
                    <li class="nav-item">
                        <a class="nav-link-modern {{ request()->routeIs('berita') ? 'active' : '' }}" href="{{ route('berita') }}">
                            <i class="fas fa-newspaper me-1"></i> Berita
                        </a>
                    </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link-modern {{ request()->routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}">
                            <i class="fas fa-envelope me-1"></i> Kontak
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content-public">
        @yield('content')
    </main>

    <!-- Footer Modern -->
    <footer class="footer-modern">
        <div class="container">
            <div class="row g-4">
                <!-- Logo & Description -->
                <div class="col-lg-4 col-md-6">
                    <div class="footer-logo-fallback">
                        <div class="logo-circle">
                            <img src="{{ asset('images/logo-dinas-pertanian-toba.png') }}"
                                 alt="Logo Dinas Pertanian Toba"
                                 style="width: 100%; height: 100%; object-fit: contain;"
                                 onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\'fas fa-leaf\' style=\'font-size: 2rem; color: var(--primary-green);\'></i>';">
                        </div>
                        <div class="logo-text">
                            <div class="logo-main">Dinas Pertanian Toba</div>
                            <div class="logo-sub">Kabupaten Toba Samosir</div>
                        </div>
                    </div>
                    <p class="mt-3 text-white-50">
                        Platform digital modern untuk pengelolaan data pertanian dan pemberdayaan petani di Kabupaten Toba Samosir.
                    </p>
                    <div class="d-flex gap-3 mt-3">
                        <a href="#" class="social-icon" title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-icon" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-icon" title="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-icon" title="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="footer-title">Menu Utama</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="footer-link">Beranda</a></li>
                        <li><a href="{{ route('tentang') }}" class="footer-link">Tentang Kami</a></li>
                        <li><a href="{{ route('bantuan.publik') }}" class="footer-link">Bantuan</a></li>
                        <li><a href="{{ route('laporan.publik') }}" class="footer-link">Laporan</a></li>
                        <li><a href="{{ route('kontak') }}" class="footer-link">Kontak</a></li>
                    </ul>
                </div>

                <!-- Services -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="footer-title">Layanan</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="footer-link">Monitoring Panen</a></li>
                        <li><a href="#" class="footer-link">Bantuan Pertanian</a></li>
                        <li><a href="#" class="footer-link">Laporan Online</a></li>
                        <li><a href="#" class="footer-link">Data Petani</a></li>
                        <li><a href="#" class="footer-link">Berita Terkini</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-4 col-md-6">
                    <h5 class="footer-title">Hubungi Kami</h5>
                    <div class="d-flex align-items-start mb-3">
                        <i class="fas fa-map-marker-alt me-3 mt-1 text-white-50"></i>
                        <div>
                            <p class="mb-0 text-white-50">
                                Dinas Pertanian Kabupaten Toba Samosir<br>
                                Jl. Pertanian No. 123, Balige<br>
                                Sumatera Utara, Indonesia
                            </p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-phone me-3 text-white-50"></i>
                        <a href="tel:+62629912345" class="footer-link">(0629) 912345</a>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-envelope me-3 text-white-50"></i>
                        <a href="mailto:info@pertanian.toba.go.id" class="footer-link">info@pertanian.toba.go.id</a>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-clock me-3 text-white-50"></i>
                        <span class="text-white-50">Senin - Jumat: 08:00 - 16:00</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <p class="mb-0">
                            &copy; {{ date('Y') }} Dinas Pertanian Kabupaten Toba Samosir.
                            <span class="d-block d-md-inline mt-1 mt-md-0">
                                Dibuat dengan ❤️ untuk kemajuan pertanian daerah.
                            </span>
                        </p>
                    </div>
                    <div class="col-md-6 text-md-end mt-2 mt-md-0">
                        <a href="#" class="footer-link me-3">Kebijakan Privasi</a>
                        <a href="#" class="footer-link">Syarat & Ketentuan</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- SVG Icon Replacer - AUTO REPLACE ALL FONTAWESOME ICONS -->
    <script src="{{ asset('js/svg-icon-replacer.js') }}?v={{ time() }}"></script>
    
    <!-- Icon Debug & Fix -->
    <script src="{{ asset('js/icon-debug.js') }}?v={{ time() }}"></script>
    
    <!-- Inline Fallback: Ensure Icons Are Visible -->
    <script>
        // Force icon visibility as fallback
        document.addEventListener('DOMContentLoaded', function() {
            function forceIconVisibility() {
                const icons = document.querySelectorAll('i.fas, i.far, i.fab, i.fal, i.fad');
                icons.forEach(function(icon) {
                    icon.style.display = 'inline-block';
                    icon.style.opacity = '1';
                    icon.style.visibility = 'visible';
                    icon.style.fontFamily = '"Font Awesome 6 Free"';
                    icon.style.fontWeight = '900';
                });
            }
            forceIconVisibility();
            setTimeout(forceIconVisibility, 500);
            setTimeout(forceIconVisibility, 1500);
        });
    </script>

    <!-- Modern Features JS -->
    <script src="{{ asset('js/modern-features.js') }}"></script>

    @stack('scripts')
</body>
</html>
