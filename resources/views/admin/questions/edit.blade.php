@extends('layouts.admin')

@section('title', 'Edit Pertanyaan')

@section('content')
<h1 class="h3 mb-4 text-gray-800">Edit Pertanyaan</h1>

<form method="POST" action="{{ route('admin.questions.update', $question->id) }}">
    @csrf
    @method('PUT')
    <div class="form-group">
        <label>Pertanyaan</label>
        <input type="text" name="question_text" value="{{ $question->question_text }}" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Kategori</label>
        <input type="text" name="category" value="{{ $question->category }}" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('admin.questions.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
