@extends('layouts.admin')

@section('content')
<h1 class="h4 mb-3">Edit User</h1>

<form action="{{ route('admin.users.update', $user) }}" method="post">
    @csrf @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Role</label>
        <select name="role" class="form-select" required>
            <option value="siswa" {{ old('role', $user->role)=='siswa' ? 'selected' : '' }}>Siswa</option>
            <option value="guru" {{ old('role', $user->role)=='guru' ? 'selected' : '' }}>Guru</option>
            <option value="ortu" {{ old('role', $user->role)=='ortu' ? 'selected' : '' }}>Orang Tua</option>
            <option value="admin" {{ old('role', $user->role)=='admin' ? 'selected' : '' }}>Admin</option>
        </select>
        @error('role')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <small class="text-muted">Kosongkan password jika tidak ingin mengubah.</small>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Password Baru</label>
            <input type="password" name="password" class="form-control">
            @error('password')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control">
        </div>
    </div>

    <button class="btn btn-success">Update</button>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
