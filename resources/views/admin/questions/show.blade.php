@extends('layouts.admin')

@section('title', 'Detail Pertanyaan')

@section('content')
<div class="container">
    <h1 class="h3 mb-4 text-gray-800">Detail Pertanyaan</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <p><strong>ID:</strong> {{ $question->id }}</p>
            <p><strong>Teks Pertanyaan:</strong> {{ $question->question_text }}</p>
            <p><strong>Kategori:</strong> {{ $question->category }}</p>
            <p><strong>Dibuat:</strong> {{ $question->created_at->format('d M Y H:i') }}</p>
            <p><strong>Terakhir Diperbarui:</strong> {{ $question->updated_at->format('d M Y H:i') }}</p>

            <a href="{{ route('admin.questions.edit', $question->id) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit
            </a>

            <form action="{{ route('admin.questions.destroy', $question->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger"
                    onclick="return confirm('Yakin ingin menghapus pertanyaan ini?')">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </form>

            <a href="{{ route('admin.questions.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>
@endsection
