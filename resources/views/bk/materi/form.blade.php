@extends('layouts.admin')
@section('title', $materi->exists ? 'Ubah Materi' : 'Materi Baru')

@section('content')
<a href="{{ $materi->exists ? route('bk.materi.show', $materi) : route('bk.materi.index') }}" class="small">&larr; Kembali</a>
<h1 class="h3 mb-3 text-gray-800">{{ $materi->exists ? 'Ubah Materi' : 'Materi Baru' }}</h1>

@include('bk.partials.flash')

<form method="POST" enctype="multipart/form-data" action="{{ $materi->exists ? route('bk.materi.update', $materi) : route('bk.materi.store') }}">
    @csrf
    @if($materi->exists) @method('PUT') @endif

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="form-group">
                <label for="judul">Judul</label>
                <input id="judul" name="judul" value="{{ old('judul', $materi->judul) }}" class="form-control @error('judul') is-invalid @enderror" required maxlength="200">
                @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="bidang">Bidang</label>
                    <select id="bidang" name="bidang" class="form-control">
                        @foreach(config('bk.bidang') as $k => $v)
                            <option value="{{ $k }}" @selected(old('bidang', $materi->bidang) === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label for="tingkat">Untuk kelas</label>
                    <select id="tingkat" name="tingkat" class="form-control">
                        <option value="">Semua kelas</option>
                        @foreach(['VII', 'VIII', 'IX'] as $t)
                            <option value="{{ $t }}" @selected(old('tingkat', $materi->tingkat) === $t)>Kelas {{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="form-control">
                        <option value="draf" @selected(old('status', $materi->status) === 'draf')>Draf (belum terlihat siswa)</option>
                        <option value="terbit" @selected(old('status', $materi->status) === 'terbit')>Terbit (tampil di siswa)</option>
                    </select>
                </div>
            </div>

            <div class="form-group mb-0">
                <label for="isi">Catatan untuk siswa <span class="text-muted small">(opsional)</span></label>
                <textarea id="isi" name="isi" rows="4" class="form-control @error('isi') is-invalid @enderror" placeholder="Misalnya: petunjuk membaca materi, atau pesan singkat untuk siswa.">{{ old('isi', $materi->isi) }}</textarea>
                @error('isi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Berkas Materi (PDF, Word, Excel, PowerPoint)</h6></div>
        <div class="card-body">
            @if($materi->exists && $materi->berkas->isNotEmpty())
                <div class="small text-muted mb-2">Sudah terlampir: {{ $materi->berkas->pluck('nama_asli')->implode(', ') }}. Hapus lewat halaman materi.</div>
            @endif
            <input type="file" name="berkas[]" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx"
                   class="form-control-file @error('berkas') is-invalid @enderror">
            <div class="small text-muted mt-2">PDF, Word, Excel, atau PowerPoint. Maksimal 10 berkas, masing-masing 10 MB. Boleh pilih lebih dari satu.</div>
            @error('berkas') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            @foreach($errors->get('berkas.*') as $pesan) <div class="text-danger small mt-1">{{ $pesan[0] }}</div> @endforeach
        </div>
    </div>

    <button class="btn btn-primary mb-5">Simpan Materi</button>
</form>
@endsection
