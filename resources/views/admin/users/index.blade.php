@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 text-gray-800">Manajemen Users</h1>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">Tambah User</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form class="mb-3" method="get" action="{{ route('admin.users.index') }}">
    <div class="input-group">
        <input type="text" name="q" class="form-control" placeholder="Cari nama atau email" value="{{ $q ?? '' }}">
        <button class="btn btn-outline-secondary">Cari</button>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="thead-light">
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Dibuat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $u)
            <tr>
                <td>{{ $loop->iteration + ($users->currentPage()-1)*$users->perPage() }}</td>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td class="text-capitalize">{{ $u->role }}</td>
                <td>{{ $u->created_at->format('d M Y') }}</td>
                <td>
                    <a href="{{ route('admin.users.show', $u) }}" class="btn btn-sm btn-info">Lihat</a>
                    <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.users.destroy', $u) }}" method="post" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center">Tidak ada user</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $users->withQueryString()->links() }}
@endsection
