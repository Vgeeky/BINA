<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'BK Terpadu') }} — {{ config('bk.school_name') }}</title>

    <link href="{{ asset('sb-admin2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    <link href="{{ asset('sb-admin2/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        body.auth-bg {
            min-height: 100vh;
            background: linear-gradient(135deg, #4e73df 0%, #224abe 60%, #1a3a9a 100%);
            position: relative;
            overflow-x: hidden;
        }
        body.auth-bg::before, body.auth-bg::after {
            content: ""; position: fixed; border-radius: 50%; background: rgba(255,255,255,.07); z-index: 0;
        }
        body.auth-bg::before { width: 520px; height: 520px; top: -160px; right: -120px; }
        body.auth-bg::after  { width: 380px; height: 380px; bottom: -140px; left: -100px; }
        .auth-wrap { position: relative; z-index: 1; min-height: 100vh; display: flex; align-items: center; padding: 24px 12px; }
        .auth-card { border: 0; border-radius: 1.1rem; overflow: hidden; box-shadow: 0 1.5rem 3rem rgba(10, 25, 80, .35); }
        .auth-brand {
            background: linear-gradient(160deg, #4e73df 0%, #2c4fc4 100%);
            color: #fff; padding: 2.5rem 2.25rem; height: 100%;
            display: flex; flex-direction: column; justify-content: space-between;
        }
        .auth-brand .logo {
            width: 64px; height: 64px; border-radius: 18px; background: rgba(255,255,255,.18);
            display: inline-flex; align-items: center; justify-content: center; font-size: 1.9rem;
        }
        .auth-brand h1 { font-weight: 800; font-size: 2rem; margin: 1.1rem 0 .15rem; letter-spacing: .3px; }
        .auth-brand .school { opacity: .9; font-weight: 600; }
        .auth-brand ul { list-style: none; padding: 0; margin: 2rem 0 0; }
        .auth-brand li { display: flex; gap: .75rem; margin-bottom: 1rem; font-size: .92rem; opacity: .95; }
        .auth-brand li i { width: 28px; height: 28px; flex: 0 0 28px; border-radius: 8px; background: rgba(255,255,255,.18);
            display: inline-flex; align-items: center; justify-content: center; font-size: .8rem; margin-top: 2px; }
        .auth-brand .foot { font-size: .75rem; opacity: .7; margin-top: 1.5rem; }
        .auth-form { padding: 2.75rem 2.5rem; background: #fff; }
        .auth-form h2 { font-weight: 800; color: #3a3b45; font-size: 1.55rem; margin-bottom: .25rem; }
        .auth-form .lead-sm { color: #858796; font-size: .9rem; margin-bottom: 1.75rem; }
        .auth-form label.lbl { font-size: .78rem; font-weight: 700; color: #5a5c69; text-transform: uppercase; letter-spacing: .4px; margin-bottom: .35rem; }
        .auth-form .form-control { height: 48px; border-radius: .7rem; border: 1px solid #d1d3e2; padding: 0 1rem; font-size: .95rem; }
        .auth-form .form-control:focus { border-color: #4e73df; box-shadow: 0 0 0 .2rem rgba(78,115,223,.18); }
        .auth-form .input-icon { position: relative; }
        .auth-form .input-icon > i.lead-i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #b7b9cc; }
        .auth-form .input-icon .form-control { padding-left: 2.7rem; }
        .auth-form .toggle-pw { position: absolute; right: 8px; top: 50%; transform: translateY(-50%); border: 0; background: none; color: #858796; padding: 6px 10px; }
        .auth-form .btn-masuk { height: 48px; border-radius: .7rem; font-weight: 700; letter-spacing: .3px; }
        .auth-form .invalid-feedback { font-size: .8rem; }
        .auth-links a { font-size: .85rem; }
        @media (max-width: 991.98px) {
            .auth-brand { padding: 1.75rem 1.5rem; }
            .auth-brand ul, .auth-brand .foot { display: none; }
            .auth-brand h1 { font-size: 1.6rem; }
            .auth-form { padding: 2rem 1.5rem; }
        }
    </style>
</head>
<body class="auth-bg">
<div class="auth-wrap">
    <div class="container" style="max-width: 980px;">
        <div class="card auth-card">
            <div class="row no-gutters">
                <div class="col-lg-5">
                    <div class="auth-brand">
                        <div>
                            <a href="/" class="text-white text-decoration-none">
                                <span class="logo"><i class="fas fa-hands-helping"></i></span>
                                <h1>BK Terpadu</h1>
                            </a>
                            <div class="school">{{ config('bk.school_name') }}</div>
                            <ul>
                                <li><i class="fas fa-book"></i><span>Buku Himpunan Data Pribadi Siswa dalam bentuk digital</span></li>
                                <li><i class="fas fa-clipboard-list"></i><span>Jurnal konseling per siswa, pertemuan demi pertemuan</span></li>
                                <li><i class="fas fa-user-friends"></i><span>Portal orang tua dengan ringkasan yang dibagikan guru BK</span></li>
                            </ul>
                        </div>
                        <div class="foot">Data siswa bersifat rahasia dan hanya dapat diakses oleh pengguna yang berwenang.</div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="auth-form">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-3 small" style="color: rgba(255,255,255,.75);">
            &copy; {{ date('Y') }} BK Terpadu {{ config('bk.school_name') }}
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.toggle-pw').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.dataset.target);
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.querySelector('i').className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
        });
    });
</script>
</body>
</html>
