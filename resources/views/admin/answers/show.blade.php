@extends('layouts.admin')

@section('title', 'Detail Jawaban')

@section('content')
<h1 class="h3 mb-4 text-gray-800">Detail Jawaban</h1>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="mb-3">
            <strong>Pertanyaan:</strong>
            <p>{{ $answer->question->question_text }}</p>
        </div>

        <div class="mb-3">
            <strong>Teks Jawaban:</strong>
            <p>{{ $answer->option_text }}</p>
        </div>

        <div class="mb-3">
            <strong>Nilai Skor:</strong>
            <p>{{ $answer->score_value }}</p>
        </div>

        <div class="mb-3">
            <strong>Dibuat:</strong>
            <p>{{ $answer->created_at->format('d M Y H:i') }}</p>
        </div>

        <div class="mb-3">
            <strong>Diperbarui:</strong>
            <p>{{ $answer->updated_at->format('d M Y H:i') }}</p>
        </div>

        <a href="{{ route('admin.answers.index') }}" class="btn btn-secondary">Kembali</a>
        <a href="{{ route('admin.answers.edit', $answer->id) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('admin.answers.delete', $answer->id) }}" class="btn btn-danger">Hapus</a>
    </div>
</div>
@endsection
