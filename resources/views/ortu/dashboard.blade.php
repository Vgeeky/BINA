@extends('layouts.admin')
@section('title', 'Portal Orang Tua')

@section('content')
<h1 class="h3 mb-1 text-gray-800">Portal Orang Tua</h1>
<div class="text-muted small mb-4">{{ config('bk.school_name') }} · Selamat datang, {{ auth()->user()->name }}.</div>

<div class="row">
    @forelse($children as $child)
        <div class="col-md-6 col-xl-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <div class="h5 font-weight-bold text-gray-800 mb-1">{{ $child->nama_lengkap }}</div>
                    <div class="text-muted small mb-3">Kelas {{ $child->kelas ?: '—' }} · NIS {{ $child->nis ?: '—' }}</div>
                    <a href="{{ route('ortu.children.show', $child) }}" class="btn btn-primary btn-sm">Lihat Data &amp; Ringkasan BK</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">
                Akun Anda belum terhubung dengan data siswa. Silakan hubungi guru BK {{ config('bk.school_name') }} untuk menghubungkan akun ini dengan putra/putri Anda.
            </div>
        </div>
    @endforelse
</div>
@endsection
