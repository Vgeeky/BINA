@extends('layouts.admin')

@section('title', 'Hapus Hasil Tes')

@section('content')
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Konfirmasi Hapus Hasil Tes</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle"></i>
                Apakah Anda yakin ingin menghapus hasil tes ini?
            </div>

            <table class="table table-bordered">
                <tr>
                    <th>ID</th>
                    <td>{{ $result->id }}</td>
                </tr>
                <tr>
                    <th>Nama Siswa</th>
                    <td>{{ $result->user->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Kategori</th>
                    <td>{{ $result->category }}</td>
                </tr>
                <tr>
                    <th>Skor</th>
                    <td>{{ $result->scores }}</td>
                </tr>
                <tr>
                    <th>Tanggal Tes</th>
                    <td>{{ $result->created_at->format('d M Y, H:i') }}</td>
                </tr>
            </table>

            <div class="mt-4">
                <form action="{{ route('admin.results.destroy', $result->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Ya, Hapus
                    </button>
                </form>
                <a href="{{ route('admin.results.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
