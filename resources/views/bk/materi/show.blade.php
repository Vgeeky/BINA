@extends('layouts.admin')
@section('title', $materi->judul)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start mb-3">
    <div class="mb-2">
        <a href="{{ route('bk.materi.index') }}" class="small">&larr; Semua materi</a>
        <h1 class="h3 mb-0 text-gray-800">{{ $materi->judul }}</h1>
        <div class="text-muted small">
            {{ config('bk.bidang.' . $materi->bidang, $materi->bidang) }} · {{ $materi->tingkat ? 'Kelas ' . $materi->tingkat : 'Semua kelas' }}
            · <span class="badge badge-{{ $materi->status === 'terbit' ? 'success' : 'secondary' }}">{{ $materi->status === 'terbit' ? 'Terbit' : 'Draf' }}</span>
        </div>
    </div>
    <div>
        <a href="{{ route('bk.materi.edit', $materi) }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-edit"></i> Ubah</a>
        <form method="POST" action="{{ route('bk.materi.destroy', $materi) }}" class="d-inline" onsubmit="return confirm('Hapus materi beserta soal dan hasil siswa?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i> Hapus</button>
        </form>
    </div>
</div>

@include('bk.partials.flash')

<div class="row">
    <div class="col-lg-7 mb-4">
        @if(filled($materi->isi))
            <div class="card shadow mb-4">
                <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Catatan untuk Siswa</h6></div>
                <div class="card-body" style="line-height:1.7">{!! nl2br(e($materi->isi)) !!}</div>
            </div>
        @endif

        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Lampiran Berkas ({{ $materi->berkas->count() }})</h6>
                <a href="{{ route('bk.materi.edit', $materi) }}" class="small">+ Tambah</a>
            </div>
            <div class="list-group list-group-flush">
                @forelse($materi->berkas as $b)
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <a href="{{ route('materi.berkas', $b) }}" target="_blank" class="text-break">
                            <i class="fas {{ $b->ikon[0] }} text-{{ $b->ikon[1] }} mr-2"></i>{{ $b->nama_asli }}
                            <small class="text-muted">· {{ $b->ukuran_label }}</small>
                        </a>
                        <form method="POST" action="{{ route('materi.berkas.hapus', $b) }}" class="ml-2" onsubmit="return confirm('Hapus berkas ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" aria-label="Hapus berkas"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                @empty
                    <div class="list-group-item text-center text-muted py-3">Belum ada berkas. Tambahkan lewat tombol Ubah.</div>
                @endforelse
            </div>
        </div>

        <div class="card shadow">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Hasil Latihan Siswa ({{ $materi->hasils->count() }})</h6></div>
            @if($materi->hasils->isNotEmpty())
                <div class="px-3 pt-3 small text-muted">
                    Rata-rata nilai terakhir: <strong>{{ round($materi->hasils->avg('nilai')) }}</strong> ·
                    di bawah 70: {{ $materi->hasils->where('nilai', '<', 70)->count() }} siswa
                </div>
            @endif
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead class="thead-light"><tr><th>Siswa</th><th>Kelas</th><th class="text-center">Nilai</th><th class="text-center">Terbaik</th><th class="text-center">Percobaan</th></tr></thead>
                    <tbody>
                    @forelse($materi->hasils->sortBy(fn ($h) => [$h->student->kelas, $h->student->nama]) as $h)
                        <tr>
                            <td><a href="{{ route('bk.students.show', $h->student) }}">{{ $h->student->nama_lengkap }}</a></td>
                            <td>{{ $h->student->kelas }}</td>
                            <td class="text-center"><span class="badge badge-{{ $h->nilai >= 70 ? 'success' : 'warning' }}">{{ $h->nilai }}</span></td>
                            <td class="text-center">{{ $h->nilai_terbaik }}</td>
                            <td class="text-center">{{ $h->percobaan }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">Belum ada siswa yang mengerjakan.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Soal Latihan ({{ $materi->soals->count() }})</h6></div>
            <div class="list-group list-group-flush">
                @forelse($materi->soals as $i => $s)
                    <div class="list-group-item">
                        <div class="font-weight-bold">{{ $i + 1 }}. {{ $s->pertanyaan }}</div>
                        @foreach($s->opsi as $k => $o)
                            <div class="small {{ $k === $s->jawaban_benar ? 'text-success font-weight-bold' : 'text-muted' }}">{{ chr(65 + $k) }}. {{ $o }}</div>
                        @endforeach
                        <div class="mt-2">
                            <a href="{{ route('bk.soal.edit', $s) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                            <form method="POST" action="{{ route('bk.soal.destroy', $s) }}" class="d-inline" onsubmit="return confirm('Hapus soal ini? Nilai siswa yang sudah ada tidak dihitung ulang.')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="list-group-item text-center text-muted py-3">Belum ada soal.</div>
                @endforelse
            </div>
        </div>

        <div class="card shadow">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Tambah Soal</h6></div>
            <div class="card-body">
                @include('bk.materi._soal-form', ['soal' => new \App\Models\MateriSoal(), 'action' => route('bk.materi.soal.store', $materi), 'method' => 'POST', 'tombol' => 'Tambah Soal'])
            </div>
        </div>
    </div>
</div>
@endsection
