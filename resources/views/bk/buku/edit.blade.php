@extends('layouts.admin')
@section('title', $babTitle)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start mb-2">
    <div>
        <h1 class="h3 mb-0 text-gray-800">{{ $student->nama_lengkap }}</h1>
        <div class="text-muted small">Buku Himpunan Data · Kelas {{ $student->kelas ?: '—' }} · NISN {{ $student->nisn ?: '—' }}</div>
    </div>
    <div>
        <a href="{{ route('bk.students.show', $student) }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
        <a href="{{ route('bk.students.print', $student) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fas fa-print"></i> Cetak Buku</a>
    </div>
</div>

<ul class="nav nav-pills mb-3 flex-wrap">
    @foreach(\App\Support\Buku::babs() as $key => $title)
        <li class="nav-item mb-1">
            <a class="nav-link py-1 {{ $key === $bab ? 'active' : '' }}" href="{{ route('bk.students.buku.edit', [$student, $key]) }}">{{ $title }}</a>
        </li>
    @endforeach
</ul>

@include('bk.partials.flash')

@if($bab === 'pribadi')
    <div class="card shadow mb-4">
        <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">I–II. Identitas Siswa dan Orang Tua/Wali</h6></div>
        <div class="card-body">
            <a href="{{ route('bk.students.profile.edit', $student) }}" class="btn btn-sm btn-outline-primary mr-2">Identitas Siswa</a>
            <a href="{{ route('bk.students.family.edit', $student) }}" class="btn btn-sm btn-outline-primary">Identitas Orang Tua/Wali</a>
        </div>
    </div>
@endif

<div class="alert alert-light border small">
    <i class="fas fa-lock"></i> Isian pada bab ini bersifat <strong>internal guru BK</strong> dan tidak tampil di portal orang tua.
    Klik pilihan yang sudah terpilih sekali lagi untuk mengosongkannya.
</div>

<form method="post" action="{{ route('bk.students.buku.update', [$student, $bab]) }}">
    @csrf
    @method('PUT')

    @foreach($sections as $key => $def)
        <div class="card shadow mb-4">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">{{ $def['title'] }}</h6></div>
            <div class="card-body">
                @if(!empty($def['note']) && is_string($def['note']))
                    <p class="small text-muted">{{ $def['note'] }}</p>
                @endif
                <input type="hidden" name="s[{{ $key }}][__present]" value="1">
                @include('bk.buku._input', ['key' => $key, 'def' => $def, 'values' => $data[$key]])
                @if(!empty($def['legend']))
                    <div class="small text-muted mt-2">Keterangan: {{ $def['legend'] }}</div>
                @endif
            </div>
        </div>
    @endforeach

    <button class="btn btn-primary">Simpan {{ $babTitle }}</button>
    <a href="{{ route('bk.students.show', $student) }}" class="btn btn-light">Batal</a>
</form>

<script>
    // Radio dapat dikosongkan dengan klik ulang.
    document.querySelectorAll('.buku-radio').forEach(function (r) {
        r.addEventListener('mousedown', function () { r.dataset.was = r.checked ? '1' : ''; });
        r.addEventListener('click', function () { if (r.dataset.was === '1') { r.checked = false; r.dataset.was = ''; } });
    });
</script>
@endsection
