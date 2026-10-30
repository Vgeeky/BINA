@extends('layouts.admin')
@section('title', 'Ganti Kata Sandi')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        @if($wajib)
            <div class="alert alert-warning">
                <i class="fas fa-key mr-1"></i> <strong>Ganti kata sandimu dulu.</strong>
                Kamu masih memakai sandi awal dari sekolah. Buat sandi baru yang hanya kamu yang tahu.
            </div>
        @endif
        @include('bk.partials.flash')

        <div class="card shadow">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Ganti Kata Sandi</h6></div>
            <div class="card-body">
                <form method="POST" action="{{ route('sandi.update') }}">
                    @csrf @method('PUT')
                    @foreach([['password_lama', 'Kata sandi saat ini', 'current-password'], ['password', 'Kata sandi baru (minimal 8, ada huruf dan angka)', 'new-password'], ['password_confirmation', 'Ulangi kata sandi baru', 'new-password']] as [$name, $label, $ac])
                        <div class="form-group">
                            <label for="{{ $name }}">{{ $label }}</label>
                            <input type="password" id="{{ $name }}" name="{{ $name }}" autocomplete="{{ $ac }}"
                                   class="form-control @error($name) is-invalid @enderror" required>
                            @error($name) <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    @endforeach
                    <button class="btn btn-primary">Simpan Kata Sandi</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
