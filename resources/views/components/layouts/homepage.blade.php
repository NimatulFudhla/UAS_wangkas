<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Homepage Sekolah' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: url('{{ asset('SMAS1D.jpg') }}') center/cover no-repeat fixed;
            background-attachment: fixed;
            position: relative;
            min-height: 100vh;
        }

        /* Overlay dengan gradasi untuk kesan profesional */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: linear-gradient(135deg, 
                rgba(30, 58, 138, 0.85) 0%, 
                rgba(59, 130, 246, 0.75) 50%,
                rgba(30, 58, 138, 0.85) 100%
            );
            z-index: -1;
        }
        
        /* NAVBAR STYLING */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
            border-bottom: 3px solid #3b82f6;
        }
        
        .navbar-brand {
            font-weight: 800 !important;
            font-size: 1.3rem;
            color: #1e3a8a !important;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }
        
        .navbar-brand:hover {
            color: #3b82f6 !important;
            transform: scale(1.02);
        }
        
        .nav-link {
            color: #475569 !important;
            font-weight: 500;
            font-size: 0.95rem;
            padding: 8px 18px !important;
            margin: 0 5px;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 5px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #3b82f6, #1e3a8a);
            transition: width 0.3s ease;
        }
        
        .nav-link:hover {
            color: #1e3a8a !important;
            background: rgba(59, 130, 246, 0.1);
        }
        
        .nav-link:hover::after {
            width: 60%;
        }
        
        .btn-login {
            background: linear-gradient(135deg, #3b82f6 0%, #1e3a8a 100%);
            color: white !important;
            font-weight: 600;
            padding: 10px 25px;
            border-radius: 8px;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
        }
        
        /* HERO SECTION */
        .hero {
            position: relative;
            min-height: 65vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding: 80px 20px 60px;
        }
        
        .hero-content {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 50px 40px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            max-width: 900px;
            animation: fadeInUp 1s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-logo {
            width: 140px;
            height: 140px;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.3));
            margin-bottom: 25px;
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .hero-title {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            letter-spacing: 0.5px;
        }
        
        .hero-subtitle {
            font-size: 1.1rem;
            font-weight: 400;
            opacity: 0.95;
            margin-bottom: 30px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        }
        
        .hero-decorative {
            display: flex;
            gap: 30px;
            justify-content: center;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        
        .hero-badge {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(5px);
            padding: 12px 24px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }
        
        .hero-badge:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-3px);
        }
        
        .hero-badge i {
            margin-right: 8px;
        }

        /* MAIN CONTENT */
        main {
            position: relative;
            z-index: 1;
        }
        
        /* FOOTER */
        footer {
            background: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(10px);
            border-top: 3px solid #3b82f6;
            padding: 30px 0 !important;
            margin-top: 80px !important;
        }
        
        .footer-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }
        
        .footer-text {
            color: #475569;
            font-weight: 500;
            font-size: 0.95rem;
            margin: 0;
        }
        
        .footer-social {
            display: flex;
            gap: 15px;
        }
        
        .footer-social a {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #3b82f6, #1e3a8a);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 18px;
        }
        
        .footer-social a:hover {
            transform: translateY(-3px) scale(1.1);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
        }
        
        /* RESPONSIVE */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 1.6rem;
            }
            
            .hero-subtitle {
                font-size: 0.95rem;
            }
            
            .hero-content {
                padding: 35px 25px;
            }
            
            .hero-logo {
                width: 100px;
                height: 100px;
            }
            
            .hero-badge {
                font-size: 0.8rem;
                padding: 10px 18px;
            }
            
            .navbar-brand {
                font-size: 1.1rem !important;
            }
        }
        
        /* SMOOTH SCROLLING */
        html {
            scroll-behavior: smooth;
        }
        
        /* CUSTOM SCROLLBAR */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: #d5dde5ff;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #3b82f6, #1e3a8a);
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #1e3a8a, #3b82f6);
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="bi bi-mortarboard-fill me-2"></i>
                SMA SEJAHTERA 1 DEPOK
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="bi bi-list" style="font-size: 1.5rem; color: #1e3a8a;"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="/"><i class="bi bi-house-door me-1"></i> Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="/biodata"><i class="bi bi-info-circle me-1"></i> Profil</a></li>
                    <li class="nav-item"><a class="nav-link" href="/sejarah"><i class="bi bi-clock-history me-1"></i> Sejarah</a></li>
                    <li class="nav-item"><a class="nav-link" href="/contact"><i class="bi bi-telephone me-1"></i> Kontak</a></li>
                </ul>

                <a href="/login" class="btn btn-login">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login
                </a>
            </div>
        </div>
    </nav>

    {{-- HERO --}}
    <section class="hero" style="margin-top: 70px;">
        <div class="hero-content">
            <img src="{{ asset('logo.png') }}" class="hero-logo" alt="Logo Sekolah">
            <h1 class="hero-title">Selamat Datang</h1>
            <p class="hero-subtitle">Website Resmi SMA SEJAHTERA 1 DEPOK</p>
            
            <div class="hero-decorative">
                <div class="hero-badge">
                    <i class="bi bi-award-fill"></i>
                    Akreditasi A
                </div>
                <div class="hero-badge">
                    <i class="bi bi-star-fill"></i>
                    Sekolah Unggul
                </div>
                <div class="hero-badge">
                    <i class="bi bi-people-fill"></i>
                    Berprestasi
                </div>
            </div>
        </div>
    </section>

    {{-- KONTEN --}}
    <main>
        {{ $slot }}
    </main>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-social">
                    <a href="#" title="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" title="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" title="Twitter"><i class="bi bi-twitter"></i></a>
                    <a href="#" title="YouTube"><i class="bi bi-youtube"></i></a>
                </div>
                <p class="footer-text">© {{ date('Y') }} SMA SEJAHTERA 1 DEPOK — Semua Hak Dilindungi</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>