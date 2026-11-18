@extends('layouts.admin')
@section('title', 'Beranda Siswa')

@section('content')
@include('bk.partials.flash')
@php $foto = $student->profile?->foto_path; @endphp

<div class="card shadow mb-4 border-0" style="background: linear-gradient(135deg,#4e73df,#224abe); color:#fff;">
    <div class="card-body d-flex align-items-center flex-wrap">
        @include('siswa.partials.avatar', ['student' => $student, 'size' => 76])
        <div class="ml-3">
            <div class="small" style="opacity:.85">Selamat datang,</div>
            <div class="h4 font-weight-bold mb-0">{{ $student->nama_lengkap }}</div>
            <div class="small" style="opacity:.85">Kelas {{ $student->kelas ?: '—' }} · NISN {{ $student->nisn ?: '—' }} · {{ config('bk.school_name') }}</div>
        </div>
    </div>
</div>

@unless($foto)
    <div class="alert alert-info d-flex justify-content-between align-items-center">
        <span><i class="fas fa-camera mr-1"></i> Kamu belum mengunggah foto. Foto dipakai di Buku Himpunan Data BK.</span>
        <a href="{{ route('siswa.data') }}" class="btn btn-sm btn-primary">Unggah Foto</a>
    </div>
@endunless

@if($punyaKonseling)
    <div class="alert alert-light border d-flex justify-content-between align-items-center flex-wrap">
        <span><i class="fas fa-seedling text-success mr-1"></i>
            {{ $terakhirIsi ? 'Terakhir kamu melaporkan perkembangan pada ' . $terakhirIsi->translatedFormat('d M Y') . '.' : 'Setelah konseling, ceritakan bagaimana perkembanganmu.' }}</span>
        <a href="{{ route('siswa.perkembangan.index') }}" class="btn btn-sm btn-success mt-2 mt-md-0">Isi Perkembangan</a>
    </div>
@endif

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Asesmen Diri</h6>
                <a href="{{ route('siswa.asesmen.index') }}" class="small">Semua</a>
            </div>
            <div class="list-group list-group-flush">
                @foreach(config('asesmen') as $jenis => $ins)
                    <a href="{{ isset($hasil[$jenis]) ? route('siswa.asesmen.hasil', $jenis) : route('siswa.asesmen.show', $jenis) }}"
                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <span><i class="fas {{ $ins['ikon'] }} text-{{ $ins['warna'] }} mr-2"></i>{{ $ins['judul'] }}</span>
                        @if(isset($hasil[$jenis]))
                            <span class="badge badge-success">Selesai</span>
                        @else
                            <span class="badge badge-warning">Belum diisi</span>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Materi &amp; Latihan Soal</h6>
                <a href="{{ route('siswa.materi.index') }}" class="small">Semua</a>
            </div>
            <div class="list-group list-group-flush">
                @forelse($materi as $m)
                    <a href="{{ route('siswa.materi.show', $m) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <span>{{ $m->judul }}<br><small class="text-muted">{{ config('bk.bidang.' . $m->bidang, $m->bidang) }} · {{ $m->soals_count }} soal</small></span>
                        <i class="fas fa-chevron-right text-gray-400"></i>
                    </a>
                @empty
                    <div class="list-group-item text-center text-muted py-4">Belum ada materi dari guru BK.</div>
                @endforelse
            </div>
            @if($jumlahMateri)
                <div class="card-footer small text-muted">{{ $materiSelesai }} dari {{ $jumlahMateri }} materi sudah kamu kerjakan soalnya.</div>
            @endif
        </div>
    </div>
</div>
@endsection
