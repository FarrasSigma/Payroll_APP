<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Admin Panel') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #0f0e17;
            color: #fff;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Grid overlay */
        .grid-bg {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
            z-index: 0;
        }

        /* Orbs */
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
            z-index: 0;
        }
        .orb-1 {
            width: 500px; height: 500px;
            background: rgba(99,88,219,0.2);
            top: -150px; right: -100px;
        }
        .orb-2 {
            width: 350px; height: 350px;
            background: rgba(29,158,117,0.12);
            bottom: -80px; left: -80px;
        }
        .orb-3 {
            width: 250px; height: 250px;
            background: rgba(99,88,219,0.1);
            bottom: 100px; right: 200px;
        }

        /* Layout */
        .wrapper {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar */
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 48px;
            border-bottom: 0.5px solid rgba(255,255,255,0.06);
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-mark {
            width: 32px; height: 32px;
            background: #6358DB;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nav-title {
            font-family: 'Syne', sans-serif;
            font-size: 15px;
            font-weight: 700;
            color: #fff;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-ghost {
            display: inline-flex;
            align-items: center;
            padding: 8px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            font-family: 'DM Sans', sans-serif;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            border: 0.5px solid rgba(255,255,255,0.12);
            transition: border-color 0.15s, color 0.15s;
        }
        .btn-ghost:hover {
            color: #fff;
            border-color: rgba(255,255,255,0.3);
        }

        .btn-solid {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            font-family: 'DM Sans', sans-serif;
            color: #fff;
            background: #6358DB;
            text-decoration: none;
            border: none;
            transition: background 0.15s;
        }
        .btn-solid:hover { background: #5044cc; }

        /* Hero */
        .hero {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 80px 24px 60px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(99,88,219,0.15);
            border: 0.5px solid rgba(99,88,219,0.4);
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 11px;
            font-weight: 500;
            color: #a89ff0;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 28px;
        }

        .hero-badge-dot {
            width: 6px; height: 6px;
            background: #6358DB;
            border-radius: 50%;
        }

        .hero-title {
            font-family: 'Syne', sans-serif;
            font-size: clamp(36px, 6vw, 72px);
            font-weight: 800;
            line-height: 1.1;
            color: #fff;
            max-width: 800px;
            margin-bottom: 20px;
        }

        .hero-title span { color: #6358DB; }

        .hero-sub {
            font-size: 16px;
            color: rgba(255,255,255,0.45);
            max-width: 480px;
            line-height: 1.7;
            margin-bottom: 40px;
        }

        .hero-cta {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .btn-cta-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            background: #6358DB;
            color: #fff;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            font-family: 'DM Sans', sans-serif;
            text-decoration: none;
            transition: background 0.15s, transform 0.1s;
        }
        .btn-cta-primary:hover { background: #5044cc; }
        .btn-cta-primary:active { transform: scale(0.98); }

        .btn-cta-ghost {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            background: transparent;
            color: rgba(255,255,255,0.6);
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            font-family: 'DM Sans', sans-serif;
            text-decoration: none;
            border: 0.5px solid rgba(255,255,255,0.12);
            transition: color 0.15s, border-color 0.15s;
        }
        .btn-cta-ghost:hover { color: #fff; border-color: rgba(255,255,255,0.3); }

        /* Stats */
        .stats {
            display: flex;
            align-items: center;
            gap: 32px;
            margin-top: 52px;
            padding-top: 40px;
            border-top: 0.5px solid rgba(255,255,255,0.06);
            flex-wrap: wrap;
            justify-content: center;
        }

        .stat-item { text-align: center; }

        .stat-val {
            font-family: 'Syne', sans-serif;
            font-size: 28px;
            font-weight: 700;
            color: #fff;
            display: block;
        }

        .stat-lbl {
            font-size: 12px;
            color: rgba(255,255,255,0.35);
            margin-top: 2px;
        }

        .stat-divider {
            width: 0.5px;
            height: 36px;
            background: rgba(255,255,255,0.08);
        }

        /* Features */
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 12px;
            padding: 0 48px 60px;
            position: relative;
            z-index: 1;
            max-width: 1100px;
            margin: 0 auto;
            width: 100%;
        }

        .feature-card {
            background: rgba(255,255,255,0.03);
            border: 0.5px solid rgba(255,255,255,0.07);
            border-radius: 12px;
            padding: 20px;
            transition: border-color 0.15s;
        }
        .feature-card:hover { border-color: rgba(99,88,219,0.4); }

        .feature-icon {
            width: 36px; height: 36px;
            background: rgba(99,88,219,0.15);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }

        .feature-title {
            font-size: 13px;
            font-weight: 600;
            color: #fff;
            margin-bottom: 6px;
        }

        .feature-desc {
            font-size: 12px;
            color: rgba(255,255,255,0.35);
            line-height: 1.6;
        }

        /* Footer */
        .footer {
            position: relative;
            z-index: 1;
            text-align: center;
            padding: 20px;
            font-size: 12px;
            color: rgba(255,255,255,0.2);
            border-top: 0.5px solid rgba(255,255,255,0.05);
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-up { animation: fadeUp 0.5s ease both; }
        .d1 { animation-delay: 0.05s; }
        .d2 { animation-delay: 0.1s; }
        .d3 { animation-delay: 0.15s; }
        .d4 { animation-delay: 0.2s; }
        .d5 { animation-delay: 0.3s; }

        @media (max-width: 640px) {
            .navbar { padding: 16px 20px; }
            .nav-title { display: none; }
            .features { padding: 0 20px 40px; }
            .stat-divider { display: none; }
        }
    </style>
</head>
<body>

<div class="grid-bg"></div>
<div class="orb orb-1"></div>
<div class="orb orb-2"></div>
<div class="orb orb-3"></div>

<div class="wrapper">

    {{-- Navbar --}}
    <nav class="navbar">
        <div class="nav-brand">
            <div class="nav-mark">
                <svg width="18" height="18" viewBox="0 0 20 20" fill="none">
                    <path d="M10 2L17 6V14L10 18L3 14V6L10 2Z" fill="white" fill-opacity="0.9"/>
                </svg>
            </div>
            <span class="nav-title">{{ config('app.name', 'Admin Panel') }}</span>
        </div>

        @if (Route::has('login'))
            <div class="nav-links">
                @auth
                    <a href="/login" class="btn-solid">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-ghost">Masuk</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-solid">Daftar Sekarang</a>
                    @endif
                @endauth
            </div>
        @endif
    </nav>

    {{-- Hero --}}
    <div class="hero">
        <div class="hero-badge fade-up d1">
            <span class="hero-badge-dot"></span>
            HR & Payroll Management System
        </div>

        <h1 class="hero-title fade-up d2">
            Kelola SDM Lebih<br><span>Cerdas & Efisien</span>
        </h1>

        <p class="hero-sub fade-up d3">
            Platform manajemen karyawan, absensi, dan penggajian yang terintegrasi untuk bisnis modern Indonesia.
        </p>

        <div class="hero-cta fade-up d4">
            @auth
                <a href="{{ url('/dashboard') }}" class="btn-cta-primary">
                    Buka Dashboard
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
            @else
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="btn-cta-primary">
                        Mulai Sekarang
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                @endif
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-cta-ghost">
                        Coba 14 Hari Gratis
                    </a>
                @endif
            @endauth
        </div>

        {{-- Stats --}}
        <div class="stats fade-up d5">
            <div class="stat-item">
                <span class="stat-val">1.2K+</span>
                <span class="stat-lbl">Pengguna Aktif</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <span class="stat-val">342</span>
                <span class="stat-lbl">Karyawan Dikelola</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <span class="stat-val">99.9%</span>
                <span class="stat-lbl">Uptime</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <span class="stat-val">Rp 2M+</span>
                <span class="stat-lbl">Payroll Diproses</span>
            </div>
        </div>
    </div>

    {{-- Feature cards --}}
    <div class="features">
        <div class="feature-card">
            <div class="feature-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#a89ff0" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <div class="feature-title">Manajemen Karyawan</div>
            <div class="feature-desc">Data lengkap karyawan, posisi jabatan, dan riwayat kerja dalam satu tempat.</div>
        </div>
        <div class="feature-card">
            <div class="feature-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#a89ff0" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/><path d="m9 16 2 2 4-4"/></svg>
            </div>
            <div class="feature-title">Absensi Real-time</div>
            <div class="feature-desc">Rekam dan pantau kehadiran karyawan secara real-time dengan laporan harian.</div>
        </div>
        <div class="feature-card">
            <div class="feature-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#a89ff0" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
            </div>
            <div class="feature-title">Penggajian Otomatis</div>
            <div class="feature-desc">Hitung gaji, tunjangan, dan potongan secara otomatis setiap periode.</div>
        </div>
        <div class="feature-card">
            <div class="feature-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#a89ff0" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
            </div>
            <div class="feature-title">Dashboard Analitik</div>
            <div class="feature-desc">Ringkasan statistik karyawan, kehadiran, dan penggajian dalam satu layar.</div>
        </div>
    </div>

    {{-- Footer --}}
    <footer class="footer">
        &copy; {{ date('Y') }} {{ config('app.name', 'Admin Panel') }} &mdash; Laravel v{{ app()->version() }}
    </footer>

</div>

</body>
</html>