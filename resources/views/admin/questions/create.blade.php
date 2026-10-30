@extends('layouts.admin')

@section('title', 'Tambah Pertanyaan')

@section('content')
<h1 class="h3 mb-4 text-gray-800">Tambah Pertanyaan Baru</h1>

<form method="POST" action="{{ route('admin.questions.store') }}">
    @csrf
    <div class="form-group">
        <label>Pertanyaan</label>
        <input type="text" name="question_text" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Kategori</label>
        <input type="text" name="category" class="form-control" required placeholder="Contoh: Leadership">
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('admin.questions.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
