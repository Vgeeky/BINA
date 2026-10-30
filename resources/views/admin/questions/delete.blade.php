@extends('layouts.admin')

@section('title', 'Hapus Pertanyaan')

@section('content')
<div class="container">
    <h1 class="h3 mb-4 text-gray-800 text-danger">Konfirmasi Hapus Pertanyaan</h1>

    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle"></i>
        Anda akan menghapus pertanyaan berikut secara permanen:
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <p><strong>ID:</strong> {{ $question->id }}</p>
            <p><strong>Pertanyaan:</strong> {{ $question->question_text }}</p>
            <p><strong>Kategori:</strong> {{ $question->category }}</p>

            <form action="{{ route('admin.questions.destroy', $question->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Hapus Permanen
                </button>
                <a href="{{ route('admin.questions.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
