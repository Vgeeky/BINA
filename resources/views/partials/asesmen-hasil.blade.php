{{-- Hasil satu asesmen. Variabel: $jenis, $hasil (AsesmenHasil). Dipakai siswa dan guru BK. --}}
@php
    $ins = \App\Support\Asesmen::instrumen($jenis);
    $tipe = $ins['tipe'] ?? 'skala';
    $dim = $ins['dimensi'];
    $maks = \App\Support\Asesmen::maks($jenis);
    $skor = $hasil->skor;
    if ($tipe === 'pk') {
        $M = $skor['M'] ?? [];
        $L = $skor['L'] ?? [];
        $nilai = collect($dim)->map(fn ($d, $k) => ($M[$k] ?? 0) - ($L[$k] ?? 0));
        $urut = $nilai->sortDesc();
    } else {
        $urut = collect($skor)->map(fn ($v, $k) => ($maks[$k] ?? 0) > 0 ? $v / $maks[$k] : 0)->sortDesc();
    }
    $top = $urut->keys()->take($tipe === 'pilihan' ? 1 : ($tipe === 'pk' ? 2 : 3));
@endphp

@if($jenis === 'minat')
    <div class="mb-3">Kode minatmu: <span class="h4 font-weight-bold text-primary">{{ $hasil->ringkasan }}</span></div>
@elseif($tipe === 'pk')
    <div class="mb-3">Gaya yang paling menonjol: <strong>{{ $hasil->ringkasan }}</strong></div>
@elseif($tipe === 'pilihan')
    <div class="mb-3">Gaya belajar utamamu: <strong>{{ $hasil->ringkasan }}</strong></div>
@else
    <div class="mb-3">Kecenderungan tertinggi: <strong>{{ $hasil->ringkasan }}</strong></div>
@endif

@foreach($urut as $kode => $v)
    @php
        $unggul = $top->contains($kode);
        if ($tipe === 'pk') {
            $persen = $maks[$kode] > 0 ? (int) round(($M[$kode] ?? 0) / $maks[$kode] * 100) : 0;
            $label = 'Dipilih paling sesuai ' . ($M[$kode] ?? 0) . 'x · paling tidak sesuai ' . ($L[$kode] ?? 0) . 'x';
        } else {
            $persen = (int) round($v * 100);
            $label = ($skor[$kode] ?? 0) . ' / ' . ($maks[$kode] ?? 0);
        }
    @endphp
    <div class="mb-3">
        <div class="d-flex justify-content-between">
            <span class="font-weight-bold">
                {{ $jenis === 'minat' ? $kode . ' · ' : '' }}{{ $dim[$kode]['nama'] }}
                @if($unggul) <span class="badge badge-{{ $ins['warna'] }}">Tertinggi {{ $top->search($kode) + 1 }}</span> @endif
            </span>
            <span class="small text-muted">{{ $label }}</span>
        </div>
        <div class="progress" style="height:10px">
            <div class="progress-bar bg-{{ $ins['warna'] }}" style="width: {{ $persen }}%"></div>
        </div>
        <div class="small text-muted mt-1">
            {{ $dim[$kode]['uraian'] }}
            @if($unggul && ! empty($dim[$kode]['contoh']))<br><em>{{ $tipe === 'pilihan' ? '' : 'Contoh: ' }}{{ $dim[$kode]['contoh'] }}</em>@endif
        </div>
    </div>
@endforeach
