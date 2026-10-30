@extends('layouts.admin')
@section('title', 'Ubah Data Siswa')

@section('content')
<h1 class="h3 mb-3 text-gray-800">Ubah Data Siswa</h1>
@include('bk.partials.flash')

<div class="card shadow mb-4">
    <div class="card-body">
        <form method="post" action="{{ route('bk.students.update', $student) }}">
            @csrf
            @method('PUT')
            @include('bk.students._form')
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('bk.students.show', $student) }}" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>

@if(auth()->user()->hasRole('admin'))
    <div class="card border-left-danger shadow">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <div class="font-weight-bold text-danger">Hapus siswa</div>
                <div class="small text-muted">Ikut menghapus profil, data keluarga, dan <strong>seluruh jurnal konseling</strong> siswa ini. Tidak dapat dibatalkan. Untuk siswa yang sudah lulus/pindah, ubah statusnya saja.</div>
            </div>
            <form method="post" action="{{ route('bk.students.destroy', $student) }}"
                  onsubmit="return confirm('Hapus {{ e($student->nama_lengkap) }} beserta seluruh datanya?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Hapus</button>
            </form>
        </div>
    </div>
@endif
@endsection
