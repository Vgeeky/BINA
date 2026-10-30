@extends('layouts.admin')
@section('title', 'Ubah Soal')

@section('content')
<a href="{{ route('bk.materi.show', $soal->materi_id) }}" class="small">&larr; Kembali ke materi</a>
<h1 class="h3 mb-3 text-gray-800">Ubah Soal</h1>
@include('bk.partials.flash')
<div class="card shadow mb-5">
    <div class="card-body">
        @include('bk.materi._soal-form', ['soal' => $soal, 'action' => route('bk.soal.update', $soal), 'method' => 'PUT', 'tombol' => 'Simpan Perubahan'])
    </div>
</div>
@endsection
