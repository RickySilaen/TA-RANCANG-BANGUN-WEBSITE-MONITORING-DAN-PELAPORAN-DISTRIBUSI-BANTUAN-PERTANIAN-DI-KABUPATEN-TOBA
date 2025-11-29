<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Sistem Informasi Pertanian Digital Kabupaten Toba - Platform modern untuk pengelolaan data pertanian">
    <meta name="keywords" content="pertanian, toba, bantuan pertanian, laporan panen, dinas pertanian">

    <title>@yield('title', 'Dinas Pertanian Kabupaten Toba - Platform Digital Pertanian Modern')</title>
    <link rel="icon" href="{{ asset('images/logo-dinas-pertanian-toba.png') }}" type="image/png">

    <!-- Google Fonts - Poppins & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome - Multiple CDN Fallbacks -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.1/css/all.min.css" integrity="sha384-DyZ88mC6Up2uqS4h/KRgHuoeGwBcD4Ng9SiP4dIRy0EXTlnuz47vAwmeGwVChigm" crossorigin="anonymous" onerror="this.onerror=null;this.href='https://use.fontawesome.com/releases/v6.4.0/css/all.css';" />

    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Particles.js for background effects -->
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>

    <style>
        /* ===== MODERN CSS VARIABLES ===== */
        :root {
            /* Colors */
            --primary-green: #2e7d32;
            --secondary-green: #388e3c;
            --dark-green: #1b5e20;
            --light-green: #4caf50;
            --accent-yellow: #ffc107;
            --accent-orange: #ff9800;
            
            /* Gradients */
            --gradient-primary: linear-gradient(135deg, #2e7d32 0%, #43a047 100%);
            --gradient-secondary: linear-gradient(135deg, #1b5e20 0%, #2e7d32 100%);
            --gradient-accent: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
            --gradient-overlay: linear-gradient(135deg, rgba(46, 125, 50, 0.95) 0%, rgba(27, 94, 32, 0.98) 100%);
            
            /* Shadows */
            --shadow-sm: 0 2px 8px rgba(0,0,0,0.08);
            --shadow-md: 0 4px 16px rgba(0,0,0,0.1);
            --shadow-lg: 0 8px 32px rgba(0,0,0,0.12);
            --shadow-xl: 0 12px 48px rgba(0,0,0,0.15);
            --shadow-glow: 0 0 20px rgba(46, 125, 50, 0.3);
            
            /* Spacing */
            --spacing-xs: 0.5rem;
            --spacing-sm: 1rem;
            --spacing-md: 2rem;
            --spacing-lg: 3rem;
            --spacing-xl: 5rem;
            
            /* Border Radius */
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 20px;
            --radius-xl: 30px;
            --radius-full: 50px;
            
            /* Typography */
            --font-primary: 'Poppins', sans-serif;
            --font-secondary: 'Inter', sans-serif;
            
            /* Transitions */
            --transition-fast: 0.2s ease;
            --transition-normal: 0.3s ease;
            --transition-slow: 0.5s ease;
        }

        /* ===== GLOBAL STYLES ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-secondary);
            background: linear-gradient(135deg, #f5f7fa 0%, #e8f5e9 100%);
            color: #2d3748;
            line-height: 1.6;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: var(--font-primary);
            font-weight: 700;
            line-height: 1.2;
        }

        a {
            text-decoration: none;
            color: inherit;
            transition: var(--transition-normal);
        }

        /* ===== MODERN NAVBAR ===== */
        .navbar-ultra-modern {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(46, 125, 50, 0.1);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
            padding: 1rem 0;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            transition: all var(--transition-normal);
        }

        .navbar-ultra-modern.scrolled {
            background: rgba(255, 255, 255, 0.98);
            box-shadow: var(--shadow-md);
            padding: 0.75rem 0;
        }

        .navbar-brand-modern {
            display: flex;
            align-items: center;
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--primary-green);
            gap: 12px;
            transition: var(--transition-normal);
        }

        .navbar-brand-modern:hover {
            transform: scale(1.02);
            color: var(--dark-green);
        }

        .navbar-brand-modern img,
        .navbar-brand-modern .navbar-logo-img {
            width: 50px;
            height: 50px;
            object-fit: contain;
            display: block;
            filter: drop-shadow(0 2px 8px rgba(46, 125, 50, 0.2));
            transition: var(--transition-normal);
        }
        
        .navbar-brand-modern .logo-fallback {
            display: none;
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #2e7d32 0%, #43a047 100%);
            border-radius: 12px;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 24px;
            box-shadow: 0 2px 8px rgba(46, 125, 50, 0.2);
        }

        .navbar-brand-modern:hover img,
        .navbar-brand-modern:hover .navbar-logo-img {
            transform: rotate(-5deg) scale(1.05);
        }
        
        .navbar-brand-modern:hover .logo-fallback {
            transform: rotate(-5deg) scale(1.05);
        }

        .brand-text {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 800;
            font-size: 1.1rem;
        }

        .nav-link-ultra-modern {
            color: #4a5568;
            font-weight: 500;
            padding: 0.75rem 1.25rem !important;
            margin: 0 0.25rem;
            border-radius: var(--radius-full);
            position: relative;
            transition: var(--transition-normal);
            font-size: 0.95rem;
        }

        .nav-link-ultra-modern::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 3px;
            background: var(--gradient-primary);
            transform: translateX(-50%);
            transition: width var(--transition-normal);
            border-radius: 10px;
        }

        .nav-link-ultra-modern:hover,
        .nav-link-ultra-modern.active {
            color: var(--primary-green);
            background: rgba(46, 125, 50, 0.05);
        }

        .nav-link-ultra-modern:hover::before,
        .nav-link-ultra-modern.active::before {
            width: 60%;
        }

        .nav-link-ultra-modern i {
            margin-right: 6px;
            font-size: 0.9rem;
        }

        /* ===== MODERN BUTTONS ===== */
        .btn-login-ultra-modern {
            background: var(--gradient-accent);
            color: #000;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: var(--radius-full);
            border: none;
            box-shadow: 0 4px 15px rgba(255, 193, 7, 0.4);
            transition: all var(--transition-normal);
            font-size: 0.95rem;
            position: relative;
            overflow: hidden;
        }

        .btn-login-ultra-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .btn-login-ultra-modern:hover::before {
            left: 100%;
        }

        .btn-login-ultra-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 193, 7, 0.5);
            color: #000;
        }

        .btn-register-ultra-modern {
            background: transparent;
            color: var(--primary-green);
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: var(--radius-full);
            border: 2px solid var(--primary-green);
            transition: all var(--transition-normal);
            font-size: 0.95rem;
            position: relative;
            overflow: hidden;
        }

        .btn-register-ultra-modern::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: var(--primary-green);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.4s, height 0.4s;
            z-index: 0;
        }

        .btn-register-ultra-modern span {
            position: relative;
            z-index: 1;
        }

        .btn-register-ultra-modern:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-register-ultra-modern:hover {
            color: #fff;
            border-color: var(--primary-green);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(46, 125, 50, 0.3);
        }

        .btn-dashboard-ultra-modern {
            background: var(--gradient-primary);
            color: #fff;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: var(--radius-full);
            border: none;
            box-shadow: 0 4px 15px rgba(46, 125, 50, 0.3);
            transition: all var(--transition-normal);
            font-size: 0.95rem;
        }

        .btn-dashboard-ultra-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(46, 125, 50, 0.4);
            color: #fff;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            min-height: calc(100vh - 80px);
            margin-top: 80px;
            padding: var(--spacing-md) 0;
        }



        /* ===== SCROLL TO TOP BUTTON ===== */
        .scroll-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 55px;
            height: 55px;
            background: var(--gradient-primary);
            color: #fff;
            border: none;
            border-radius: 50%;
            font-size: 1.25rem;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transform: scale(0);
            transition: all var(--transition-normal);
            box-shadow: 0 4px 20px rgba(46, 125, 50, 0.3);
            z-index: 999;
        }

        .scroll-to-top.show {
            opacity: 1;
            visibility: visible;
            transform: scale(1);
        }

        .scroll-to-top:hover {
            transform: scale(1.1) translateY(-3px);
            box-shadow: 0 6px 25px rgba(46, 125, 50, 0.5);
        }

        /* ===== ANIMATIONS ===== */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(46, 125, 50, 0.3); }
            50% { box-shadow: 0 0 40px rgba(46, 125, 50, 0.6); }
        }

        @keyframes gradient-shift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .animate-float {
            animation: float 3s ease-in-out infinite;
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 991px) {
            .navbar-ultra-modern {
                padding: 0.75rem 0;
            }
            
            .nav-link-ultra-modern {
                margin: 0.25rem 0;
            }
            
            .btn-login-ultra-modern,
            .btn-register-ultra-modern,
            .btn-dashboard-ultra-modern {
                width: 100%;
                margin: 0.5rem 0;
            }
        }

        @media (max-width: 768px) {
            :root {
                --spacing-md: 1.5rem;
                --spacing-lg: 2rem;
                --spacing-xl: 3rem;
            }

            .brand-text {
                font-size: 0.95rem;
            }

            .navbar-brand-modern img {
                height: 40px;
            }

            .footer-ultra-modern {
                padding: 3rem 0 1.5rem;
            }

            .scroll-to-top {
                width: 45px;
                height: 45px;
                bottom: 20px;
                right: 20px;
            }
        }

        @media (max-width: 576px) {
            .navbar-brand-modern {
                font-size: 1rem;
            }

            .brand-text {
                display: none;
            }

            .nav-link-ultra-modern {
                font-size: 0.9rem;
                padding: 0.5rem 1rem !important;
            }
        }

        /* ===== UTILITY CLASSES ===== */
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .gradient-text {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hover-lift {
            transition: transform var(--transition-normal);
        }

        .hover-lift:hover {
            transform: translateY(-5px);
        }

        .shadow-modern {
            box-shadow: var(--shadow-md);
        }

        .shadow-modern:hover {
            box-shadow: var(--shadow-lg);
        }

        /* ===== ULTRA MODERN FOOTER ===== */
        .footer-ultra-modern {
            background: var(--gradient-primary);
            color: white;
            padding: 4rem 0 2rem;
            margin-top: 4rem;
            position: relative;
            overflow: hidden;
        }

        .footer-ultra-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="footer-grid" width="100" height="100" patternUnits="userSpaceOnUse"><path d="M 100 0 L 0 0 0 100" fill="none" stroke="rgba(255,255,255,0.03)" stroke-width="1"/></pattern></defs><rect width="100%" height="100%" fill="url(%23footer-grid)"/></svg>');
            opacity: 0.5;
        }

        .footer-ultra-modern .container {
            position: relative;
            z-index: 2;
        }

        .footer-logo-fallback {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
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
            color: #fff;
        }

        .footer-link {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
            transition: all var(--transition-fast);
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
            transition: all var(--transition-fast);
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

        /* Footer Responsive */
        @media (max-width: 768px) {
            .footer-ultra-modern {
                padding: 3rem 0 1.5rem;
            }

            .footer-logo-fallback {
                flex-direction: column;
                text-align: center;
            }

            .logo-circle {
                width: 55px;
                height: 55px;
            }

            .logo-main {
                font-size: 1rem;
            }

            .logo-sub {
                font-size: 0.6rem;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    <!-- ===== ULTRA MODERN NAVBAR ===== -->
    <nav class="navbar navbar-expand-lg navbar-ultra-modern">
        <div class="container">
            <a class="navbar-brand-modern" href="{{ route('home') }}">
                @php
                    $logoPath = asset('images/logo-dinas-pertanian-toba.png');
                    $logoExists = file_exists(public_path('images/logo-dinas-pertanian-toba.png'));
                @endphp
                <img src="{{ $logoPath }}?v={{ time() }}" 
                     alt="Logo Dinas Pertanian Toba"
                     class="navbar-logo-img"
                     style="display: {{ $logoExists ? 'block' : 'none' }};"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                     onload="this.nextElementSibling.style.display='none';">
                <div class="logo-fallback" style="display: {{ $logoExists ? 'none' : 'flex' }};">🌾</div>
                <span class="brand-text">Dinas Pertanian Toba</span>
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fas fa-bars text-success"></i>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link-ultra-modern {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class="fas fa-home"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-ultra-modern {{ request()->routeIs('bantuan.publik') ? 'active' : '' }}" href="{{ route('bantuan.publik') }}">
                            <i class="fas fa-hands-helping"></i> Bantuan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-ultra-modern {{ request()->routeIs('laporan.publik') ? 'active' : '' }}" href="{{ route('laporan.publik') }}">
                            <i class="fas fa-file-alt"></i> Laporan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-ultra-modern {{ request()->routeIs('tentang') ? 'active' : '' }}" href="{{ route('tentang') }}">
                            <i class="fas fa-info-circle"></i> Tentang
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-ultra-modern {{ request()->routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}">
                            <i class="fas fa-envelope"></i> Kontak
                        </a>
                    </li>
                </ul>
                
                <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-dashboard-ultra-modern">
                            <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-login-ultra-modern">
                            <i class="fas fa-sign-in-alt me-1"></i> Login
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-register-ultra-modern">
                            <span><i class="fas fa-user-plus me-1"></i> Daftar</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- ===== MAIN CONTENT ===== -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- ===== ULTRA MODERN FOOTER ===== -->
    <footer class="footer-ultra-modern">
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

    <!-- Scroll to Top Button -->
    <button class="scroll-to-top" id="scrollToTop" title="Kembali ke atas">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- AOS Animation -->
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

    <!-- Modern Features JavaScript -->
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 100
        });

        // Navbar scroll effect
        const navbar = document.querySelector('.navbar-ultra-modern');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Scroll to top button
        const scrollToTopBtn = document.getElementById('scrollToTop');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                scrollToTopBtn.classList.add('show');
            } else {
                scrollToTopBtn.classList.remove('show');
            }
        });

        scrollToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (href !== '#' && document.querySelector(href)) {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    const offsetTop = target.offsetTop - 80;
                    window.scrollTo({
                        top: offsetTop,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Auto close navbar on mobile when clicking a link
        const navLinks = document.querySelectorAll('.nav-link-ultra-modern');
        const navbarCollapse = document.querySelector('.navbar-collapse');
        
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 992) {
                    navbarCollapse.classList.remove('show');
                }
            });
        });

        // Add loading animation
        window.addEventListener('load', () => {
            document.body.style.opacity = '0';
            setTimeout(() => {
                document.body.style.transition = 'opacity 0.5s';
                document.body.style.opacity = '1';
            }, 100);
        });

        // Parallax effect for footer
        window.addEventListener('scroll', () => {
            const footer = document.querySelector('.footer-ultra-modern');
            const scrolled = window.pageYOffset;
            const coords = -(scrolled * 0.3) + 'px';
            if (footer) {
                footer.style.backgroundPositionY = coords;
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
