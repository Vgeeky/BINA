@extends('layouts.admin')
@section('title', 'Buku Himpunan Data')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0 text-gray-800">Buku Himpunan Data Siswa</h1>
    <a href="{{ route('bk.students.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-user-plus"></i> Tambah Siswa
    </a>
</div>

@include('bk.partials.flash')

<form method="get" class="card shadow mb-3">
    <div class="card-body py-3">
        <div class="form-row align-items-end">
            <div class="col-md-5 mb-2 mb-md-0">
                <label class="small font-weight-bold mb-1">Cari nama / NIS / NISN</label>
                <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2 mb-2 mb-md-0">
                <label class="small font-weight-bold mb-1">Kelas</label>
                <select name="kelas" class="custom-select custom-select-sm">
                    <option value="">Semua</option>
                    @foreach($kelasList as $k)
                        <option value="{{ $k }}" @selected(request('kelas') === $k)>{{ $k }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 mb-2 mb-md-0">
                <label class="small font-weight-bold mb-1">Status</label>
                <select name="status" class="custom-select custom-select-sm">
                    <option value="">Semua</option>
                    @foreach(config('bk.status_siswa') as $kode => $label)
                        <option value="{{ $kode }}" @selected(request('status') === $kode)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-sm btn-primary"><i class="fas fa-search"></i> Cari</button>
                <a href="{{ route('bk.students.index') }}" class="btn btn-sm btn-light">Reset</a>
            </div>
        </div>
    </div>
</form>

<div class="card shadow">
    <div class="card-body table-responsive p-0">
        <table class="table table-hover mb-0">
            <thead class="thead-light">
                <tr>
                    <th class="pl-3">Nama</th>
                    <th>NIS</th>
                    <th>NISN</th>
                    <th>Kelas</th>
                    <th>Status</th>
                    <th class="text-right pr-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($students as $student)
                <tr>
                    <td class="pl-3"><a href="{{ route('bk.students.show', $student) }}" class="font-weight-bold">{{ $student->nama_lengkap }}</a></td>
                    <td>{{ $student->nis ?: '—' }}</td>
                    <td>{{ $student->nisn ?: '—' }}</td>
                    <td>{{ $student->kelas ?: '—' }}</td>
                    <td><span class="badge badge-{{ $student->status === 'aktif' ? 'success' : 'secondary' }}">{{ config('bk.status_siswa.' . $student->status, $student->status) }}</span></td>
                    <td class="text-right pr-3 text-nowrap">
                        <a href="{{ route('bk.students.show', $student) }}" class="btn btn-sm btn-outline-primary" title="Buka buku"><i class="fas fa-book-open"></i></a>
                        <a href="{{ route('bk.journals.create', ['student_id' => $student->id]) }}" class="btn btn-sm btn-outline-success" title="Tambah jurnal"><i class="fas fa-plus"></i></a>
                        <a href="{{ route('bk.students.print', $student) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Cetak"><i class="fas fa-print"></i></a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data siswa.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($students->hasPages())
        <div class="card-footer">{{ $students->links() }}</div>
    @endif
</div>
@endsection
