@extends('layouts.admin')
@section('title', 'Jurnal Konseling Baru')

@section('content')
<h1 class="h3 mb-3 text-gray-800">{{ $lastJournal ? 'Tambah Pertemuan Konseling' : 'Jurnal Konseling Baru' }}</h1>
@include('bk.partials.flash')

<div id="info-lanjutan" class="alert alert-info small {{ $lastJournal ? '' : 'd-none' }}">
    @if($lastJournal)
        <strong>{{ $lastJournal->student->nama_lengkap }}</strong> sudah {{ $journal->pertemuan_ke - 1 }} kali bertemu;
        terakhir {{ $lastJournal->tanggal->translatedFormat('d M Y') }} ({{ $lastJournal->layanan_label }}).
        Bidang, layanan, dan teknik terisi dari pertemuan terakhir; ubah bila berbeda.
    @endif
</div>

<div class="card shadow">
    <div class="card-body">
        <form method="post" action="{{ route('bk.journals.store') }}">
            @csrf
            @include('bk.journals._form')
            <button class="btn btn-primary">Simpan Jurnal</button>
            <a href="{{ route('bk.journals.index') }}" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Ganti siswa -> nomor pertemuan menyesuaikan (jumlah pertemuan terakhir + 1).
    (function () {
        var next = @json($nextMap);
        var sel = document.getElementById('student_id');
        var num = document.getElementById('pertemuan_ke');
        var info = document.getElementById('info-lanjutan');
        if (!sel || !num) return;
        sel.addEventListener('change', function () {
            num.value = next[sel.value] || 1;
            if (info && next[sel.value]) {
                info.classList.remove('d-none');
                info.textContent = 'Siswa ini sudah ' + (next[sel.value] - 1) + ' kali bertemu. Nomor pertemuan diisi otomatis: ' + next[sel.value] + '.';
            } else if (info) {
                info.classList.add('d-none');
            }
        });
    })();
</script>
@endpush
@endsection
