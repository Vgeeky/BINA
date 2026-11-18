@extends('layouts.admin')
@section('title', 'Materi & Latihan')

@section('content')
<h1 class="h3 mb-1 text-gray-800">Materi &amp; Latihan Soal</h1>
<div class="text-muted small mb-4">Materi bimbingan dari guru BK. Baca materinya, lalu kerjakan soal latihan untuk mengecek pemahamanmu.</div>

<div class="row">
    @forelse($materi as $m)
        @php $h = $hasil[$m->id] ?? null; @endphp
        <div class="col-md-6 col-xl-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-body d-flex flex-column">
                    <div class="mb-2">
                        <span class="badge badge-primary">{{ config('bk.bidang.' . $m->bidang, $m->bidang) }}</span>
                        <span class="badge badge-light">{{ $m->tingkat ? 'Kelas ' . $m->tingkat : 'Semua kelas' }}</span>
                    </div>
                    <h5 class="font-weight-bold text-gray-800">{{ $m->judul }}</h5>
                    <p class="small text-muted">{{ $m->ringkasan ?: \Illuminate\Support\Str::limit(strip_tags($m->isi), 110) }}</p>
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <a href="{{ route('siswa.materi.show', $m) }}" class="btn btn-primary btn-sm">Baca</a>
                        @if($m->berkas_count) <span class="small text-muted"><i class="fas fa-paperclip"></i> {{ $m->berkas_count }} berkas</span> @endif
                        @if($m->soals_count)
                            @if($h)
                                <span class="small"><i class="fas fa-check-circle text-success"></i> Nilai {{ $h->nilai }}</span>
                            @else
                                <span class="small text-muted">{{ $m->soals_count }} soal</span>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-info">Belum ada materi untuk kelasmu. Cek lagi nanti.</div></div>
    @endforelse
</div>
@endsection
