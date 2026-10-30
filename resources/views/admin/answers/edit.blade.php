@extends('layouts.admin')

@section('title', 'Edit Jawaban')

@section('content')
<h1 class="h3 mb-4 text-gray-800">Edit Jawaban</h1>

<form action="{{ route('admin.answers.update', $answer->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Pertanyaan</label>
        <select name="question_id" class="form-control" required>
            @foreach($questions as $q)
                <option value="{{ $q->id }}" {{ $answer->question_id == $q->id ? 'selected' : '' }}>
                    {{ $q->question_text }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Teks Jawaban</label>
        <input type="text" name="option_text" value="{{ $answer->option_text }}" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Nilai Skor</label>
        <input type="number" name="score_value" value="{{ $answer->score_value }}" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('admin.answers.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
