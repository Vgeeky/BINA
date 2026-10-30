@extends('layouts.admin')
@section('title', 'Tambah Siswa')

@section('content')
<h1 class="h3 mb-3 text-gray-800">Tambah Siswa</h1>
@include('bk.partials.flash')

<div class="card shadow">
    <div class="card-body">
        <form method="post" action="{{ route('bk.students.store') }}">
            @csrf
            @include('bk.students._form')
            <button class="btn btn-primary">Simpan &amp; Isi Buku</button>
            <a href="{{ route('bk.students.index') }}" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>
@endsection
