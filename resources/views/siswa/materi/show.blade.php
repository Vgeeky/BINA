@extends('layouts.admin')
@section('title', $materi->judul)

@section('content')
<a href="{{ route('siswa.materi.index') }}" class="small">&larr; Semua materi</a>
<h1 class="h3 mb-1 text-gray-800">{{ $materi->judul }}</h1>
<div class="text-muted small mb-3">
    {{ config('bk.bidang.' . $materi->bidang, $materi->bidang) }} · {{ $materi->tingkat ? 'Kelas ' . $materi->tingkat : 'Semua kelas' }}
    @if($materi->guru) · oleh {{ $materi->guru->name }} @endif
</div>

@include('bk.partials.flash')

<div class="card shadow mb-4">
    <div class="card-body" style="line-height:1.75; font-size:1.02rem;">
        {!! nl2br(e($materi->isi)) !!}
    </div>
</div>

@if($materi->berkas->isNotEmpty())
    <div class="card shadow mb-4">
        <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Berkas Materi</h6></div>
        <div class="list-group list-group-flush">
            @foreach($materi->berkas as $b)
                <a href="{{ route('materi.berkas', $b) }}" @if($b->ekstensi === 'pdf') target="_blank" @endif class="list-group-item list-group-item-action d-flex align-items-center">
                    <i class="fas {{ $b->ikon[0] }} fa-lg text-{{ $b->ikon[1] }} mr-3"></i>
                    <span class="text-break">{{ $b->nama_asli }}<br><small class="text-muted">{{ strtoupper($b->ekstensi) }} · {{ $b->ukuran_label }} · {{ $b->ekstensi === 'pdf' ? 'buka' : 'unduh' }}</small></span>
                </a>
            @endforeach
        </div>
    </div>
@endif

@if($materi->soals->isNotEmpty())
    <div class="card shadow mb-5" id="latihan">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Latihan Soal ({{ $materi->soals->count() }})</h6>
            @if($hasil)
                <span class="small">Nilai terakhir <strong>{{ $hasil->nilai }}</strong> · terbaik {{ $hasil->nilai_terbaik }} ·
                    <a href="{{ route('siswa.materi.hasil', $materi) }}">lihat pembahasan</a></span>
            @endif
        </div>
        <div class="card-body">
            @error('jawaban') <div class="alert alert-danger">{{ $message }}</div> @enderror
            <form method="POST" action="{{ route('siswa.materi.kerjakan', $materi) }}">
                @csrf
                @foreach($materi->soals as $i => $soal)
                    <div class="mb-4">
                        <div class="font-weight-bold mb-2">{{ $i + 1 }}. {!! nl2br(e($soal->pertanyaan)) !!}</div>
                        @foreach($soal->opsi as $k => $teks)
                            <div class="custom-control custom-radio mb-1">
                                <input type="radio" class="custom-control-input" id="s{{ $soal->id }}_{{ $k }}"
                                       name="jawaban[{{ $soal->id }}]" value="{{ $k }}" required
                                       {{ (string) old("jawaban.{$soal->id}") === (string) $k ? 'checked' : '' }}>
                                <label class="custom-control-label" for="s{{ $soal->id }}_{{ $k }}">{{ chr(65 + $k) }}. {{ $teks }}</label>
                            </div>
                        @endforeach
                    </div>
                @endforeach
                <button class="btn btn-primary">{{ $hasil ? 'Kerjakan Ulang' : 'Kirim Jawaban' }}</button>
            </form>
        </div>
    </div>
@else
    <div class="alert alert-secondary mb-5">Materi ini belum punya soal latihan.</div>
@endif
@endsection
