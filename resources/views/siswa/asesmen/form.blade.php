@extends('layouts.admin')
@section('title', $ins['judul'])

@section('content')
@php $tipe = $ins['tipe'] ?? 'skala'; @endphp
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
                @if($tipe === 'pk')
                    <div class="mb-2"><span class="text-muted mr-1">{{ $i + 1 }}.</span><span class="small text-muted">Pilih 1 kata paling sesuai (P) dan 1 paling tidak sesuai (K)</span></div>
                    <div class="table-responsive">
                    <table class="table table-sm table-borderless mb-0" style="max-width:420px">
                        <thead><tr class="small text-muted"><th>Kata</th><th class="text-center">P</th><th class="text-center">K</th></tr></thead>
                        <tbody>
                        @foreach($b['kata'] as $w => $kata)
                            <tr>
                                <td>{{ $kata }}</td>
                                <td class="text-center"><input type="radio" class="pk" data-jenis="p" data-no="{{ $b['no'] }}" name="jawaban[{{ $b['no'] }}][p]" value="{{ $w + 1 }}" {{ (string) old("jawaban.{$b['no']}.p") === (string) ($w + 1) ? 'checked' : '' }}></td>
                                <td class="text-center"><input type="radio" class="pk" data-jenis="k" data-no="{{ $b['no'] }}" name="jawaban[{{ $b['no'] }}][k]" value="{{ $w + 1 }}" {{ (string) old("jawaban.{$b['no']}.k") === (string) ($w + 1) ? 'checked' : '' }}></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    </div>
                @elseif($tipe === 'pilihan')
                    <div class="mb-2"><span class="text-muted mr-1">{{ $i + 1 }}.</span>{{ $b['teks'] }}</div>
                    @foreach($b['opsi'] as $o => $teks)
                        <div class="custom-control custom-radio mb-1">
                            <input type="radio" class="custom-control-input" id="j{{ $b['no'] }}_{{ $o + 1 }}" name="jawaban[{{ $b['no'] }}]" value="{{ $o + 1 }}"
                                   {{ (string) old("jawaban.{$b['no']}") === (string) ($o + 1) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="j{{ $b['no'] }}_{{ $o + 1 }}">{{ $teks }}</label>
                        </div>
                    @endforeach
                @else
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
                @endif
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
            f.querySelectorAll('.item').forEach(function (it) { if ((it.querySelectorAll('input:checked').length >= (it.querySelector('input.pk') ? 2 : 1))) t++; });
            p.textContent = t + ' / ' + n + ' terjawab';
        }
        // Mode P/K: kata yang sama tidak boleh jadi P sekaligus K
        f.addEventListener('change', function (e) {
            var t = e.target; if (!t.classList.contains('pk')) return;
            var lawan = f.querySelector('input.pk[data-no="' + t.dataset.no + '"][data-jenis="' + (t.dataset.jenis === 'p' ? 'k' : 'p') + '"]:checked');
            if (lawan && lawan.value === t.value) { lawan.checked = false; hitung(); }
        });
        f.addEventListener('change', hitung); hitung();
        f.addEventListener('submit', function (e) {
            var kosong = null;
            f.querySelectorAll('.item').forEach(function (it) { if (!kosong && it.querySelectorAll('input:checked').length < (it.querySelector('input.pk') ? 2 : 1)) kosong = it; });
            if (kosong) { e.preventDefault(); kosong.scrollIntoView({behavior: 'smooth', block: 'center'}); kosong.style.background = '#fff3cd'; alert('Masih ada nomor yang belum dijawab.'); }
        });
    })();
</script>
@endpush
