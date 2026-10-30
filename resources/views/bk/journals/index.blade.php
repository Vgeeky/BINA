@extends('layouts.admin')
@section('title', 'Jurnal Konseling')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Jurnal Konseling</h1>
        @if($student)
            <div class="small text-muted">Siswa: <a href="{{ route('bk.students.show', $student) }}">{{ $student->nama_lengkap }}</a>
                · <a href="{{ route('bk.journals.index') }}">tampilkan semua</a></div>
        @endif
    </div>
    <a href="{{ route('bk.journals.create', array_filter(['student_id' => $student?->id])) }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus"></i> {{ $student ? 'Tambah Pertemuan ke-' . $nextPertemuan : 'Jurnal Baru' }}
    </a>
</div>

@include('bk.partials.flash')

<form method="get" class="card shadow mb-3">
    <div class="card-body py-3">
        @if($student)<input type="hidden" name="student_id" value="{{ $student->id }}">@endif
        <div class="form-row align-items-end">
            <div class="col-md-2 mb-2">
                <label class="small font-weight-bold mb-1">Bidang</label>
                <select name="bidang" class="custom-select custom-select-sm">
                    <option value="">Semua</option>
                    @foreach(config('bk.bidang') as $k => $v)<option value="{{ $k }}" @selected(request('bidang') === $k)>{{ $v }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-3 mb-2">
                <label class="small font-weight-bold mb-1">Layanan</label>
                <select name="jenis_layanan" class="custom-select custom-select-sm">
                    <option value="">Semua</option>
                    @foreach(config('bk.layanan') as $k => $v)<option value="{{ $k }}" @selected(request('jenis_layanan') === $k)>{{ $v }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2 mb-2">
                <label class="small font-weight-bold mb-1">Status</label>
                <select name="status" class="custom-select custom-select-sm">
                    <option value="">Semua</option>
                    @foreach(config('bk.status_jurnal') as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2 mb-2">
                <label class="small font-weight-bold mb-1">Dari</label>
                <input type="date" name="dari" value="{{ request('dari') }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2 mb-2">
                <label class="small font-weight-bold mb-1">Sampai</label>
                <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-1 mb-2"><button class="btn btn-sm btn-primary btn-block">Cari</button></div>
        </div>
    </div>
</form>

@if($student)
{{-- Riwayat seluruh pertemuan satu siswa --}}
<div class="card shadow">
    <div class="card-body table-responsive p-0">
        <table class="table table-hover mb-0">
            <thead class="thead-light">
                <tr><th class="pl-3">Pertemuan</th><th>Tanggal</th><th>Bidang</th><th>Layanan</th><th>Topik</th><th>Status</th><th>Orang Tua</th><th>Guru BK</th></tr>
            </thead>
            <tbody>
            @forelse($journals as $j)
                <tr>
                    <td class="pl-3 text-nowrap"><a href="{{ route('bk.journals.show', $j) }}">Ke-{{ $j->pertemuan_ke }}</a></td>
                    <td class="text-nowrap">{{ $j->tanggal->translatedFormat('d M Y') }}</td>
                    <td>{{ $j->bidang_label }}</td>
                    <td>{{ $j->layanan_label }}</td>
                    <td class="small">{{ \Illuminate\Support\Str::limit($j->keluhan, 60) }}</td>
                    <td><span class="badge badge-{{ $j->status === 'selesai' ? 'success' : ($j->status === 'rujuk' ? 'info' : 'warning') }}">{{ $j->status_label }}</span></td>
                    <td>{!! $j->bagikan_ke_ortu ? '<span class="badge badge-primary">Dibagikan</span>' : '<span class="text-muted small">Privat</span>' !!}</td>
                    <td class="small">{{ $j->guru->name ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada pertemuan yang cocok.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($journals->hasPages())
        <div class="card-footer">{{ $journals->links() }}</div>
    @endif
</div>
@else
{{-- Satu baris per siswa --}}
<div class="card shadow">
    <div class="card-body table-responsive p-0">
        <table class="table table-hover mb-0">
            <thead class="thead-light">
                <tr><th class="pl-3">Siswa</th><th>Pertemuan</th><th>Terakhir</th><th>Layanan Terakhir</th><th>Status</th><th>Orang Tua</th><th class="text-right pr-3">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse($groups as $g)
                @php $j = $lastJournals[$g->student_id]; $s = $students[$g->student_id]; @endphp
                <tr>
                    <td class="pl-3">
                        <a href="{{ route('bk.journals.index', ['student_id' => $s->id]) }}" class="font-weight-bold">{{ $s->nama_lengkap }}</a>
                        <span class="text-muted small d-block">{{ $s->kelas }}</span>
                    </td>
                    <td class="text-nowrap"><span class="badge badge-light border">{{ $g->total }} pertemuan</span></td>
                    <td class="text-nowrap"><a href="{{ route('bk.journals.show', $j) }}">{{ $j->tanggal->translatedFormat('d M Y') }}</a></td>
                    <td class="small">{{ $j->layanan_label }}<div class="text-muted">{{ $j->bidang_label }}</div></td>
                    <td><span class="badge badge-{{ $j->status === 'selesai' ? 'success' : ($j->status === 'rujuk' ? 'info' : 'warning') }}">{{ $j->status_label }}</span></td>
                    <td>{!! $j->bagikan_ke_ortu ? '<span class="badge badge-primary">Dibagikan</span>' : '<span class="text-muted small">Privat</span>' !!}</td>
                    <td class="text-right text-nowrap pr-3">
                        <a href="{{ route('bk.journals.index', ['student_id' => $s->id]) }}" class="btn btn-sm btn-light" title="Lihat semua pertemuan"><i class="fas fa-list"></i></a>
                        <a href="{{ route('bk.journals.create', ['student_id' => $s->id]) }}" class="btn btn-sm btn-outline-primary" title="Tambah pertemuan ke-{{ $g->total + 1 }}"><i class="fas fa-plus"></i> Pertemuan</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada jurnal yang cocok.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($groups->hasPages())
        <div class="card-footer">{{ $groups->links() }}</div>
    @endif
</div>
@endif
@endsection
