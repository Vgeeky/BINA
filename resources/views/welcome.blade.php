<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BK Terpadu — {{ config('bk.school_name') }}</title>
    <link href="{{ asset('sb-admin2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,600,700,800,900" rel="stylesheet">
    <link href="{{ asset('sb-admin2/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <style>
        body.landing {
            min-height: 100vh;
            background: linear-gradient(135deg, #4e73df 0%, #224abe 60%, #1a3a9a 100%);
            color: #fff; position: relative; overflow-x: hidden;
        }
        body.landing::before, body.landing::after {
            content: ""; position: fixed; border-radius: 50%; background: rgba(255,255,255,.07); z-index: 0;
        }
        body.landing::before { width: 560px; height: 560px; top: -180px; right: -140px; }
        body.landing::after  { width: 400px; height: 400px; bottom: -150px; left: -110px; }
        .landing-wrap { position: relative; z-index: 1; min-height: 100vh; display: flex; flex-direction: column; justify-content: center; padding: 40px 16px 24px; }
        .landing .logo { width: 84px; height: 84px; border-radius: 24px; background: rgba(255,255,255,.18);
            display: inline-flex; align-items: center; justify-content: center; font-size: 2.4rem; }
        .landing h1 { font-weight: 900; font-size: 3rem; margin: 1.25rem 0 .25rem; letter-spacing: .3px; }
        .landing .school { font-weight: 700; font-size: 1.15rem; opacity: .92; }
        .landing .lead-text { max-width: 640px; margin: 1.25rem auto 0; font-size: 1.05rem; opacity: .92; line-height: 1.7; }
        .landing .btn-cta { height: 52px; padding: 0 2.4rem; border-radius: 999px; font-weight: 800; font-size: 1rem; }
        .landing .btn-cta.primary { background: #fff; color: #224abe; border: 0; }
        .landing .btn-cta.primary:hover { background: #eef2ff; }
        .landing .btn-cta.ghost { border: 2px solid rgba(255,255,255,.7); color: #fff; background: transparent; }
        .landing .btn-cta.ghost:hover { background: rgba(255,255,255,.12); }
        .feature { background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.18); border-radius: 1rem;
            padding: 1.5rem 1.25rem; height: 100%; }
        .feature i { width: 46px; height: 46px; border-radius: 14px; background: rgba(255,255,255,.2);
            display: inline-flex; align-items: center; justify-content: center; font-size: 1.15rem; margin-bottom: .9rem; }
        .feature h3 { font-size: 1.05rem; font-weight: 800; margin-bottom: .35rem; }
        .feature p { font-size: .88rem; opacity: .88; margin: 0; line-height: 1.55; }
        .landing footer { opacity: .7; font-size: .8rem; margin-top: 2.5rem; }
        @media (max-width: 575.98px) { .landing h1 { font-size: 2.2rem; } }
    </style>
</head>
<body class="landing">
<div class="landing-wrap">
    <div class="container text-center" style="max-width: 980px;">
        <span class="logo"><i class="fas fa-hands-helping"></i></span>
        <h1>BK Terpadu</h1>
        <div class="school">{{ config('bk.school_name') }}</div>
        <p class="lead-text">
            Aplikasi Bimbingan dan Konseling untuk mengelola Buku Himpunan Data Pribadi Siswa,
            Jurnal Konseling, dan Portal Orang Tua dalam satu tempat.
        </p>

        <div class="mt-4 d-flex flex-wrap justify-content-center" style="gap: 12px;">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-cta primary d-inline-flex align-items-center">
                    <i class="fas fa-th-large mr-2"></i> Buka Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-cta primary d-inline-flex align-items-center">
                    <i class="fas fa-sign-in-alt mr-2"></i> Masuk
                </a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-cta ghost d-inline-flex align-items-center">Daftar</a>
                @endif
            @endauth
        </div>

        <div class="row mt-5 text-left">
            <div class="col-md-4 mb-3">
                <div class="feature">
                    <i class="fas fa-book"></i>
                    <h3>Buku Himpunan Data</h3>
                    <p>Data pribadi siswa dari identitas, keluarga, hingga rekomendasi peminatan. Bisa dicetak sesuai buku fisik.</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="feature">
                    <i class="fas fa-clipboard-list"></i>
                    <h3>Jurnal Konseling</h3>
                    <p>Catatan layanan per siswa, pertemuan demi pertemuan, dengan status kasus yang mudah dipantau.</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="feature">
                    <i class="fas fa-user-friends"></i>
                    <h3>Portal Orang Tua</h3>
                    <p>Orang tua melihat data anak dan ringkasan yang sengaja dibagikan guru BK. Isi konseling tetap rahasia.</p>
                </div>
            </div>
        </div>

        <footer>&copy; {{ date('Y') }} BK Terpadu {{ config('bk.school_name') }}</footer>
    </div>
</div>
</body>
</html>
