<x-guest-layout>
    <h2>Selamat datang</h2>
    <p class="lead-sm">Masuk untuk mengelola Buku Himpunan Data, Jurnal Konseling, dan Portal Orang Tua.</p>

    @if (session('status'))
        <div class="alert alert-success small py-2">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf

        <div class="form-group">
            <label for="email" class="lbl">Email atau NISN</label>
            <div class="input-icon">
                <i class="fas fa-user lead-i"></i>
                <input id="email" type="text" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="Email guru, NISN siswa, atau ortu+NISN" required autofocus autocomplete="username">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="password" class="lbl">Kata Sandi</label>
            <div class="input-icon">
                <i class="fas fa-lock lead-i"></i>
                <input id="password" type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Masukkan kata sandi" required autocomplete="current-password">
                <button type="button" class="toggle-pw" data-target="password" aria-label="Tampilkan kata sandi"><i class="fas fa-eye"></i></button>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4 auth-links">
            <div class="custom-control custom-checkbox small">
                <input type="checkbox" class="custom-control-input" id="remember_me" name="remember">
                <label class="custom-control-label" for="remember_me">Ingat saya</label>
            </div>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}">Lupa kata sandi?</a>
            @endif
        </div>

        <button type="submit" class="btn btn-primary btn-block btn-masuk">
            <i class="fas fa-sign-in-alt mr-1"></i> Masuk
        </button>
    </form>

    @if (Route::has('register'))
        <hr class="my-4">
        <div class="text-center auth-links">
            <a href="{{ route('register') }}">Belum punya akun? Daftar</a>
        </div>
    @endif
</x-guest-layout>
