@extends('layouts.admin')

@section('content')
<h1 class="h4">Detail User</h1>

<table class="table table-bordered">
    <tr><th>Nama</th><td>{{ $user->name }}</td></tr>
    <tr><th>Email</th><td>{{ $user->email }}</td></tr>
    <tr><th>Role</th><td>{{ ucfirst($user->role) }}</td></tr>
    <tr><th>Dibuat</th><td>{{ $user->created_at->format('d M Y H:i') }}</td></tr>
</table>

<a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Kembali</a>
@endsection
