@extends('layouts.admin')
@section('title', 'Jurnal Konseling')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start mb-3">
    <div class="mb-2">
        <h1 class="h3 mb-0 text-gray-800">{{ $journal->layanan_label }}</h1>
        <div class="small text-muted">
            <a href="{{ route('bk.students.show', $journal->student) }}">{{ $journal->student->nama_lengkap }}</a>
            · Pertemuan ke-{{ $journal->pertemuan_ke }} · {{ $journal->tanggal->translatedFormat('d F Y') }} · oleh {{ $journal->guru->name ?? '—' }}
        </div>
    </div>
    <div>
        <a href="{{ route('bk.journals.create', ['student_id' => $journal->student_id]) }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus"></i> Tambah Pertemuan ke-{{ $nextPertemuan }}
        </a>
    @if($canEdit)
            <a href="{{ route('bk.journals.edit', $journal) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i> Ubah</a>
            <form method="post" action="{{ route('bk.journals.destroy', $journal) }}" class="d-inline"
                  onsubmit="return confirm('Hapus jurnal ini?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i> Hapus</button>
            </form>
    @endif
    </div>
</div>

@include('bk.partials.flash')

<div class="card shadow mb-4">
    <div class="card-body">
        <table class="table table-sm table-borderless mb-0">
            @php
                $rows = [
                    'Bidang Layanan' => $journal->bidang_label,
                    'Pertemuan ke- / Durasi' => $journal->pertemuan_ke . ($journal->durasi_menit ? ' / ' . $journal->durasi_menit . ' menit' : ''),
                    'Status' => $journal->status_label,
                    'Gejala / Keluhan / Topik' => $journal->keluhan,
                    'Pendekatan dan Teknik' => $journal->pendekatan_teknik,
                    'Hasil yang Dicapai' => $journal->hasil,
                    'Tindak Lanjut' => $journal->tindak_lanjut,
                ];
            @endphp
            @foreach($rows as $label => $value)
                <tr>
                    <th style="width:28%" class="font-weight-normal text-muted">{{ $label }}</th>
                    <td>{!! nl2br(e(filled($value) ? $value : '—')) !!}</td>
                </tr>
            @endforeach
        </table>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Riwayat Pertemuan — {{ $journal->student->nama_lengkap }}</h6>
        <span class="small text-muted">{{ $riwayat->count() }} pertemuan</span>
    </div>
    <div class="list-group list-group-flush">
        @foreach($riwayat as $r)
            <a href="{{ route('bk.journals.show', $r) }}" class="list-group-item list-group-item-action py-2 {{ $r->id === $journal->id ? 'active' : '' }}">
                <div class="d-flex justify-content-between">
                    <span><strong>Pertemuan ke-{{ $r->pertemuan_ke }}</strong> · {{ $r->layanan_label }}</span>
                    <small>{{ $r->tanggal->translatedFormat('d M Y') }}</small>
                </div>
            </a>
        @endforeach
    </div>
</div>

@php $ikut = $journal->perkembangan()->with('peninjau:id,name')->latest('id')->get(); @endphp
<div class="card shadow mb-4">
    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Perkembangan Setelah Pertemuan Ini</h6></div>
    @if($ikut->isEmpty())
        <div class="card-body text-center text-muted small">Siswa belum mengisi perkembangan untuk pertemuan ini.</div>
    @else
        @include('bk.partials.perkembangan', ['items' => $ikut])
    @endif
</div>

<div class="card shadow">
    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Portal Orang Tua</h6></div>
    <div class="card-body">
        @if($journal->bagikan_ke_ortu && filled($journal->ringkasan_ortu))
            <span class="badge badge-primary mb-2">Dibagikan ke orang tua</span>
            <p class="mb-0">{!! nl2br(e($journal->ringkasan_ortu)) !!}</p>
        @else
            <span class="text-muted">Tidak dibagikan. Orang tua tidak melihat jurnal ini.</span>
        @endif
    </div>
</div>
@endsection
