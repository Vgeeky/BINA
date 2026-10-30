@extends('layouts.admin')
@section('title', 'Asesmen Diri')

@section('content')
<h1 class="h3 mb-1 text-gray-800">Asesmen Diri</h1>
<div class="text-muted small mb-4">Tiga asesmen untuk mengenal minat, kecerdasan, dan kepribadianmu. Tidak ada jawaban benar atau salah, dan ini bukan ujian. Hasilnya bisa kamu bicarakan dengan guru BK.</div>

@include('bk.partials.flash')

<div class="row">
    @foreach(config('asesmen') as $jenis => $ins)
        @php $h = $hasil[$jenis] ?? null; @endphp
        <div class="col-lg-4 mb-4">
            <div class="card shadow h-100 border-left-{{ $ins['warna'] }}">
                <div class="card-body d-flex flex-column">
                    <div class="mb-2"><i class="fas {{ $ins['ikon'] }} fa-2x text-{{ $ins['warna'] }}"></i></div>
                    <h5 class="font-weight-bold text-gray-800 mb-0">{{ $ins['judul'] }}</h5>
                    <div class="small text-muted mb-2">{{ $ins['sub'] }}</div>
                    <div class="small mb-3">{{ count($ins['item']) }} pernyataan · sekitar {{ (int) ceil(count($ins['item']) / 6) }} menit</div>

                    <div class="mt-auto">
                        @if($h)
                            <div class="small text-muted mb-2">Terakhir diisi {{ $h->created_at->translatedFormat('d M Y') }}@if($h->ringkasan && $jenis !== 'kepribadian') · <strong>{{ $h->ringkasan }}</strong>@endif</div>
                            <a href="{{ route('siswa.asesmen.hasil', $jenis) }}" class="btn btn-{{ $ins['warna'] }} btn-sm">Lihat Hasil</a>
                            <a href="{{ route('siswa.asesmen.show', $jenis) }}" class="btn btn-outline-secondary btn-sm">Isi Ulang</a>
                        @else
                            <a href="{{ route('siswa.asesmen.show', $jenis) }}" class="btn btn-{{ $ins['warna'] }} btn-sm">Mulai</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
