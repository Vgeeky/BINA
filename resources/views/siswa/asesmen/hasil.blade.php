@extends('layouts.admin')
@section('title', 'Hasil ' . config("asesmen.$jenis.judul"))

@section('content')
@php $ins = config("asesmen.$jenis"); @endphp
<a href="{{ route('siswa.asesmen.index') }}" class="small">&larr; Semua asesmen</a>
<h1 class="h3 mb-1 text-gray-800">Hasil {{ $ins['judul'] }}</h1>
<div class="text-muted small mb-3">{{ $ins['sub'] }} · diisi {{ $hasil->created_at->translatedFormat('d F Y') }}</div>

@include('bk.partials.flash')

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card shadow">
            <div class="card-body">@include('partials.asesmen-hasil', ['jenis' => $jenis, 'hasil' => $hasil])</div>
        </div>
    </div>
    <div class="col-lg-4 mb-4">
        <div class="card shadow">
            <div class="card-body small">
                <strong>Cara membaca hasil ini</strong>
                <p class="mt-2 mb-2">Ini gambaran kecenderungan dari jawabanmu hari ini, bukan penilaian benar atau salah dan bukan tes psikologi. Hasil bisa berubah seiring kamu tumbuh.</p>
                <p class="mb-3">Bawa hasil ini saat bertemu guru BK untuk dibahas bersama, misalnya untuk memilih peminatan atau kegiatan.</p>
                <a href="{{ route('siswa.asesmen.show', $jenis) }}" class="btn btn-outline-secondary btn-sm">Isi Ulang</a>
            </div>
        </div>
    </div>
</div>
@endsection
