@extends('layouts.admin')

@section('title', 'Hasil Tes Siswa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 text-gray-800">Daftar Hasil Tes</h1>
    <a href="{{ route('admin.results.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Hasil Tes
    </a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="close" data-dismiss="alert">&times;</button>
</div>
@endif

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Filter & Pencarian</h6>
        <form class="form-inline" method="GET">
            <input type="text" name="search" class="form-control mr-2" placeholder="Cari nama siswa" value="{{ request('search') }}">
            <input type="date" name="date" class="form-control mr-2" value="{{ request('date') }}">
            <button type="submit" class="btn btn-primary btn-sm">Cari</button>
        </form>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>#</th>
                    <th>Nama Siswa</th>
                    <th>Kategori</th>
                    <th>Skor</th>
                    <th>Tanggal Tes</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($results as $r)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $r->user->name ?? '-' }}</td>
                    <td>{{ $r->category }}</td>
                    <td><span class="badge badge-success">{{ $r->scores }}</span></td>
                    <td>{{ $r->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('admin.results.show', $r->id) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('admin.results.edit', $r->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.results.destroy', $r->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Belum ada hasil tes</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="d-flex justify-content-center mt-3">
            {{ $results->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>
@endsection
