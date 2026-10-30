@extends('layouts.admin')
@section('title', $ins['judul'])

@section('content')
<a href="{{ route('siswa.asesmen.index') }}" class="small">&larr; Kembali</a>
<h1 class="h3 mb-1 text-gray-800">{{ $ins['judul'] }}</h1>
<div class="text-muted small mb-3">{{ $ins['sub'] }}</div>

<div class="alert alert-info">{{ $ins['petunjuk'] }}</div>

@error('jawaban') <div class="alert alert-danger">{{ $message }}</div> @enderror
@error('jawaban.*') <div class="alert alert-danger">Ada jawaban yang tidak valid. Muat ulang halaman lalu coba lagi.</div> @enderror

<form method="POST" action="{{ route('siswa.asesmen.store', $jenis) }}" id="form-asesmen">
    @csrf
    <div class="card shadow mb-4">
        <div class="card-body p-0">
            @foreach($butir as $i => $b)
                <div class="p-3 border-bottom item" data-no="{{ $b['no'] }}">
                    <div class="mb-2"><span class="text-muted mr-1">{{ $i + 1 }}.</span>{{ trim(($ins['awalan'] ?? '') . ' ' . $b['teks']) }}</div>
                    <div class="d-flex flex-wrap" style="gap:.5rem">
                        @foreach($ins['skala'] as $nilai => $label)
                            <div class="custom-control custom-radio mr-3">
                                <input type="radio" class="custom-control-input" id="j{{ $b['no'] }}_{{ $nilai }}"
                                       name="jawaban[{{ $b['no'] }}]" value="{{ $nilai }}"
                                       {{ (string) old("jawaban.{$b['no']}") === (string) $nilai ? 'checked' : '' }}>
                                <label class="custom-control-label" for="j{{ $b['no'] }}_{{ $nilai }}">{{ $label }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-5">
        <span class="text-muted small" id="progres">0 / {{ count($butir) }} terjawab</span>
        <button class="btn btn-primary btn-lg">Lihat Hasil</button>
    </div>
</form>
@endsection

@push('scripts')
<script>
    (function () {
        var f = document.getElementById('form-asesmen'), p = document.getElementById('progres');
        function hitung() {
            var n = f.querySelectorAll('.item').length, t = 0;
            f.querySelectorAll('.item').forEach(function (it) { if (it.querySelector('input:checked')) t++; });
            p.textContent = t + ' / ' + n + ' terjawab';
        }
        f.addEventListener('change', hitung); hitung();
        f.addEventListener('submit', function (e) {
            var kosong = null;
            f.querySelectorAll('.item').forEach(function (it) { if (!kosong && !it.querySelector('input:checked')) kosong = it; });
            if (kosong) { e.preventDefault(); kosong.scrollIntoView({behavior: 'smooth', block: 'center'}); kosong.style.background = '#fff3cd'; alert('Masih ada pernyataan yang belum dijawab.'); }
        });
    })();
</script>
@endpush
