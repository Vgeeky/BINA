@extends('layouts.admin')
@section('title', 'Portal Orang Tua')

@section('content')
<div class="mb-3">
    <a href="{{ route('ortu.dashboard') }}" class="small">&larr; Kembali</a>
    <h1 class="h3 mb-0 text-gray-800">{{ $student->nama_lengkap }}</h1>
    <div class="text-muted small">Kelas {{ $student->kelas ?: '—' }} · NIS {{ $student->nis ?: '—' }} · NISN {{ $student->nisn ?: '—' }}</div>
</div>

<div class="row">
    <div class="col-lg-7 mb-4">
        <div class="card shadow">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Data Pribadi di Sekolah</h6></div>
            <div class="card-body">
                @include('bk.partials.buku-data', ['forParent' => true])
                <div class="small text-muted">Jika ada data yang kurang tepat, mohon sampaikan ke guru BK.</div>
            </div>
        </div>
    </div>

    <div class="col-lg-5 mb-4">
        <div class="card shadow">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Ringkasan Layanan BK</h6></div>
            <div class="list-group list-group-flush">
                @forelse($journals as $j)
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between">
                            <strong>{{ config('bk.layanan.' . $j->jenis_layanan, $j->jenis_layanan) }}</strong>
                            <small class="text-muted">{{ $j->tanggal->translatedFormat('d M Y') }}</small>
                        </div>
                        <div class="small text-muted mb-1">Bidang {{ config('bk.bidang.' . $j->bidang, $j->bidang) }}</div>
                        <div>{!! nl2br(e($j->ringkasan_ortu)) !!}</div>
                    </div>
                @empty
                    <div class="list-group-item text-center text-muted py-4">Belum ada ringkasan yang dibagikan.</div>
                @endforelse
            </div>
            <div class="card-footer small text-muted">
                Isi konseling bersifat rahasia. Guru BK hanya membagikan ringkasan umum.
            </div>
        </div>
    </div>
</div>
@endsection
