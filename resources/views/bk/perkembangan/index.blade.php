@extends('layouts.admin')
@section('title', 'Perkembangan Siswa')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Perkembangan Siswa</h1>
        <div class="text-muted small">Catatan yang diisi siswa setelah konseling. Isinya rahasia: tidak terlihat oleh orang tua.</div>
    </div>
    <div class="btn-group btn-group-sm mt-2 mt-md-0">
        <a href="{{ route('bk.perkembangan.index') }}" class="btn btn-{{ $semua ? 'outline-primary' : 'primary' }}">Perlu ditinjau ({{ $jumlahPerhatian }})</a>
        <a href="{{ route('bk.perkembangan.index', ['tampil' => 'semua']) }}" class="btn btn-{{ $semua ? 'primary' : 'outline-primary' }}">Semua catatan</a>
    </div>
</div>

@include('bk.partials.flash')

<div class="card shadow">
    <div class="list-group list-group-flush">
        @forelse($items as $r)
            <div class="list-group-item {{ $r->perlu_perhatian ? 'bg-light' : '' }}">
                <div class="d-flex justify-content-between flex-wrap">
                    <a href="{{ route('bk.students.show', $r->student) }}" class="font-weight-bold">{{ $r->student->nama_lengkap }} <span class="text-muted font-weight-normal">· {{ $r->student->kelas }}</span></a>
                    <small class="text-muted">{{ $r->created_at->translatedFormat('d M Y, H:i') }}</small>
                </div>
                <div class="mt-1">
                    <span class="badge badge-{{ $r->warna }}">{{ $r->perubahan_label }}</span>
                    <span class="small ml-1">keadaan <strong>{{ $r->kondisi }}/5</strong> ({{ $r->kondisi_label }})</span>
                    @if($r->ingin_bertemu) <span class="badge badge-warning ml-1">Ingin bertemu lagi</span> @endif
                    @if($r->journal) <span class="small text-muted ml-1">· setelah pertemuan ke-{{ $r->journal->pertemuan_ke }}</span> @endif
                </div>
                @if($r->sudah_mencoba) <div class="small mt-1"><strong>Yang dicoba:</strong> {{ $r->sudah_mencoba }}</div> @endif
                @if($r->kendala) <div class="small"><strong>Yang masih sulit:</strong> {{ $r->kendala }}</div> @endif
                <form method="POST" action="{{ route('bk.perkembangan.tinjau', $r) }}" class="mt-2">
                    @csrf @method('PUT')
                    <div class="input-group input-group-sm">
                        <input name="tanggapan" value="{{ $r->tanggapan }}" maxlength="1000" class="form-control" placeholder="Balasan untuk siswa (opsional)">
                        <div class="input-group-append">
                            <button class="btn btn-{{ $r->ditinjau_at ? 'outline-secondary' : 'primary' }}">{{ $r->ditinjau_at ? 'Simpan' : 'Tandai ditinjau' }}</button>
                        </div>
                    </div>
                </form>
                <div class="mt-1"><a class="small" href="{{ route('bk.journals.create', ['student_id' => $r->student_id]) }}">+ Jadwalkan pertemuan lanjutan</a></div>
            </div>
        @empty
            <div class="list-group-item text-center text-muted py-4">{{ $semua ? 'Belum ada catatan dari siswa.' : 'Tidak ada catatan yang perlu ditinjau.' }}</div>
        @endforelse
    </div>
    @if($items->hasPages()) <div class="card-footer">{{ $items->links('pagination::bootstrap-4') }}</div> @endif
</div>
@endsection
