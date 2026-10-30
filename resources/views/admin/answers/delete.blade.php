@extends('layouts.admin')

@section('title', 'Hapus Jawaban')

@section('content')
<h1 class="h3 mb-4 text-gray-800 text-danger">Hapus Jawaban</h1>

<div class="alert alert-warning">
    <strong>Perhatian!</strong> Apakah Anda yakin ingin menghapus jawaban berikut?
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <p><strong>Pertanyaan:</strong> {{ $answer->question->question_text }}</p>
        <p><strong>Jawaban:</strong> {{ $answer->option_text }}</p>
        <p><strong>Skor:</strong> {{ $answer->score_value }}</p>

        <form action="{{ route('admin.answers.destroy', $answer->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Ya, Hapus</button>
            <a href="{{ route('admin.answers.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
