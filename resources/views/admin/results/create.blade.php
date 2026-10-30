@extends('layouts.admin')

@section('title', 'Tambah Hasil Tes')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Tambah Hasil Tes</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.results.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="user_id">Siswa</label>
                <select name="user_id" class="form-control" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <input type="text" name="category" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Skor</label>
                <input type="number" name="scores" class="form-control" required min="0" max="100">
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.results.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
