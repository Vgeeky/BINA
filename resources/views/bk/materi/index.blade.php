@extends('layouts.admin')
@section('title', 'Materi Bimbingan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Materi Bimbingan</h1>
        <div class="text-muted small">Materi berstatus <strong>Terbit</strong> tampil di halaman siswa, lengkap dengan soal latihannya.</div>
    </div>
    <a href="{{ route('bk.materi.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Materi Baru</a>
</div>

@include('bk.partials.flash')

<div class="card shadow">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="thead-light">
                <tr><th>Judul</th><th>Bidang</th><th>Untuk</th><th class="text-center">Soal</th><th class="text-center">Dikerjakan</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
            @forelse($materi as $m)
                <tr>
                    <td><a href="{{ route('bk.materi.show', $m) }}" class="font-weight-bold">{{ $m->judul }}</a>
                        <div class="small text-muted">{{ $m->guru->name ?? '—' }} · {{ $m->created_at->translatedFormat('d M Y') }}</div></td>
                    <td>{{ config('bk.bidang.' . $m->bidang, $m->bidang) }}</td>
                    <td>{{ $m->tingkat ? 'Kelas ' . $m->tingkat : 'Semua kelas' }}</td>
                    <td class="text-center">{{ $m->soals_count }}</td>
                    <td class="text-center">{{ $m->hasils_count }}</td>
                    <td><span class="badge badge-{{ $m->status === 'terbit' ? 'success' : 'secondary' }}">{{ $m->status === 'terbit' ? 'Terbit' : 'Draf' }}</span></td>
                    <td class="text-right"><a href="{{ route('bk.materi.edit', $m) }}" class="btn btn-sm btn-outline-secondary">Ubah</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada materi. Klik "Materi Baru".</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($materi->hasPages()) <div class="card-footer">{{ $materi->links('pagination::bootstrap-4') }}</div> @endif
</div>
@endsection
