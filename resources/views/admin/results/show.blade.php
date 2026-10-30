@extends('layouts.admin')

@section('title', 'Detail Hasil Tes')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Detail Hasil Tes</h6>
    </div>
    <div class="card-body">
        <p><strong>Nama Siswa:</strong> {{ $result->user->name ?? '-' }}</p>
        <p><strong>Kategori:</strong> {{ $result->category }}</p>
        <p><strong>Skor:</strong> <span class="badge badge-success">{{ $result->scores }}</span></p>
        <p><strong>Tanggal Tes:</strong> {{ $result->created_at->format('d M Y, H:i') }}</p>

        <hr>
        <a href="{{ route('admin.results.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>
@endsection
