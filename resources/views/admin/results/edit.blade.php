@extends('layouts.admin')

@section('title', 'Edit Hasil Tes')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Edit Hasil Tes</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.results.update', $result->id) }}" method="POST">
            @csrf @method('PUT')

            <div class="form-group">
                <label for="user_id">Siswa</label>
                <select name="user_id" class="form-control" required>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ $result->user_id == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <input type="text" name="category" class="form-control" value="{{ $result->category }}" required>
            </div>

            <div class="form-group">
                <label>Skor</label>
                <input type="number" name="scores" class="form-control" value="{{ $result->scores }}" required min="0" max="100">
            </div>

            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('admin.results.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
