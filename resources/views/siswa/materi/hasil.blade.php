@extends('layouts.admin')
@section('title', 'Hasil Latihan')

@section('content')
<a href="{{ route('siswa.materi.show', $materi) }}" class="small">&larr; Kembali ke materi</a>
<h1 class="h3 mb-3 text-gray-800">Hasil Latihan: {{ $materi->judul }}</h1>

<div class="card shadow mb-4">
    <div class="card-body d-flex align-items-center flex-wrap">
        <div class="display-4 font-weight-bold text-{{ $hasil->nilai >= 70 ? 'success' : 'warning' }} mr-4">{{ $hasil->nilai }}</div>
        <div>
            <div class="h5 mb-1">{{ $hasil->benar }} dari {{ $hasil->total }} soal benar</div>
            <div class="small text-muted">Percobaan ke-{{ $hasil->percobaan }} · nilai terbaikmu {{ $hasil->nilai_terbaik }}</div>
            <div class="mt-2">{{ $hasil->nilai >= 70 ? 'Bagus! Kamu sudah memahami materinya.' : 'Coba baca materinya sekali lagi, lalu kerjakan ulang.' }}</div>
        </div>
    </div>
</div>

@foreach($materi->soals as $i => $soal)
    @php $pilih = $hasil->jawaban[$soal->id] ?? null; $benar = $pilih === $soal->jawaban_benar; @endphp
    <div class="card shadow mb-3 border-left-{{ $benar ? 'success' : 'danger' }}">
        <div class="card-body">
            <div class="font-weight-bold mb-2">{{ $i + 1 }}. {!! nl2br(e($soal->pertanyaan)) !!}</div>
            @foreach($soal->opsi as $k => $teks)
                <div class="{{ $k === $soal->jawaban_benar ? 'text-success font-weight-bold' : ($k === $pilih ? 'text-danger' : '') }}">
                    {{ chr(65 + $k) }}. {{ $teks }}
                    @if($k === $soal->jawaban_benar) <i class="fas fa-check"></i> @elseif($k === $pilih) <i class="fas fa-times"></i> (jawabanmu) @endif
                </div>
            @endforeach
            @if($soal->penjelasan)
                <div class="small text-muted mt-2"><strong>Pembahasan:</strong> {{ $soal->penjelasan }}</div>
            @endif
        </div>
    </div>
@endforeach

<a href="{{ route('siswa.materi.show', $materi) }}#latihan" class="btn btn-primary mb-5">Kerjakan Ulang</a>
@endsection
