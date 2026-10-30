@extends('layouts.admin')
@section('title', 'Data Pribadi')

@section('content')
<h1 class="h3 mb-1 text-gray-800">Data Pribadi</h1>
<div class="text-muted small mb-4">Ini data yang tercatat di Buku Himpunan Data sekolah. Kamu bisa mengunggah fotomu sendiri; data lain diubah oleh guru BK.</div>

@include('bk.partials.flash')
@error('foto') <div class="alert alert-danger">{{ $message }}</div> @enderror

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card shadow">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Foto</h6></div>
            <div class="card-body text-center">
                <div class="d-inline-block p-1 rounded-circle bg-primary mb-3">
                    @include('siswa.partials.avatar', ['student' => $student, 'size' => 140])
                </div>

                <form method="POST" action="{{ route('siswa.foto.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="custom-file text-left mb-2">
                        <input type="file" name="foto" id="foto" class="custom-file-input" accept="image/jpeg,image/png" required>
                        <label class="custom-file-label" for="foto" data-browse="Pilih">Pilih foto…</label>
                    </div>
                    <div class="small text-muted mb-3">JPG atau PNG, maksimal 2 MB. Pakai foto wajah yang jelas.</div>
                    <button class="btn btn-primary btn-block"><i class="fas fa-upload mr-1"></i> Simpan Foto</button>
                </form>

                @if($profile->foto_path)
                    <form method="POST" action="{{ route('siswa.foto.destroy') }}" class="mt-2" onsubmit="return confirm('Hapus foto?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-link btn-sm text-danger">Hapus foto</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <div class="card shadow">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Buku Himpunan Data</h6></div>
            <div class="card-body">
                @include('bk.partials.buku-data', ['forParent' => true])
                <div class="small text-muted">Ada data yang kurang tepat? Sampaikan ke guru BK agar diperbaiki.</div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('foto').addEventListener('change', function () {
        this.nextElementSibling.textContent = this.files[0] ? this.files[0].name : 'Pilih foto…';
    });
</script>
@endpush
