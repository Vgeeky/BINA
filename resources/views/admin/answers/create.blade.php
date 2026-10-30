@extends('layouts.admin')

@section('title', 'Tambah Jawaban')

@section('content')
<h1 class="h3 mb-4 text-gray-800">Tambah Jawaban</h1>

<form action="{{ route('admin.answers.store') }}" method="POST">
    @csrf
    <div class="form-group">
        <label>Pertanyaan</label>
        <select name="question_id" class="form-control" required>
            <option value="">-- Pilih Pertanyaan --</option>
            @foreach($questions as $q)
                <option value="{{ $q->id }}">{{ $q->question_text }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Teks Jawaban</label>
        <input type="text" name="option_text" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Nilai Skor</label>
        <input type="number" name="score_value" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('admin.answers.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
