@extends('layouts.admin')
@section('title', 'Ubah Jurnal Konseling')

@section('content')
<h1 class="h3 mb-3 text-gray-800">Ubah Jurnal Konseling</h1>
@include('bk.partials.flash')

<div class="card shadow">
    <div class="card-body">
        <form method="post" action="{{ route('bk.journals.update', $journal) }}">
            @csrf
            @method('PUT')
            @include('bk.journals._form')
            <button class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('bk.journals.show', $journal) }}" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>
@endsection
