{{-- Cetak hlm. 1-2: Identitas Siswa dan Identitas Orang Tua/Wali. Variabel: $student, $profile --}}
@php
    $box = fn ($on) => $on ? '☑' : '☐';
    $tgl = $profile->tanggal_lahir ? $profile->tanggal_lahir->translatedFormat('d F Y') : null;
    $ttl = collect([$profile->tempat_lahir, $tgl])->filter()->implode(', ');
    $match = fn (?string $val, string $opt) => $val !== null && mb_strtolower(trim($val)) === mb_strtolower($opt);

    $tinggal = $profile->tinggal_dengan;
    $tinggalDikenal = collect(config('buku.tinggal_dengan'))->contains(fn ($o) => $match($tinggal, $o));
    $statusRumah = $profile->status_rumah;
    $statusDikenal = collect(config('buku.status_rumah'))->contains(fn ($o) => $match($statusRumah, $o));

    // Pendidikan dari Dapodik ("SMA / sederajat") dipetakan ke pilihan buku; selain itu masuk "Lain-lain".
    $pendKey = function (?string $p) {
        $p = strtoupper(trim(explode('/', (string) $p)[0]));
        return in_array($p, config('buku.pendidikan'), true) ? $p : null;
    };
    $guardians = $student->guardians->keyBy('hubungan');
@endphp

<div class="sec">
<h6 class="sec-title">I. Identitas Siswa</h6>
<table class="plain">
    <tr><td style="width:34%">1. Nama Lengkap Siswa</td><td>: {{ $student->nama_lengkap }}</td></tr>
    <tr><td>2. Nama Panggilan</td><td>: {{ $profile->nama_panggilan }}</td></tr>
    <tr><td>3. Jenis Kelamin</td><td>: <span class="mr">{{ $box($profile->jenis_kelamin === 'P') }} Wanita</span> <span class="mr">{{ $box($profile->jenis_kelamin === 'L') }} Laki-laki</span></td></tr>
    <tr><td>4. Tempat / Tanggal Lahir</td><td>: {{ $ttl }}</td></tr>
    <tr><td>5. Agama</td><td>: {{ $profile->agama }}</td></tr>
    <tr><td>6. Golongan Darah</td><td>: @foreach(config('bk.golongan_darah') as $gd)<span class="mr">{{ $box($profile->golongan_darah === $gd) }} {{ $gd }}</span>@endforeach</td></tr>
    <tr><td>7. Suku Bangsa</td><td>: {{ $profile->suku_bangsa }}</td></tr>
    <tr><td>8. Bahasa Sehari-hari</td><td>: {{ $profile->bahasa_sehari_hari }}</td></tr>
    <tr><td>9. Alamat Siswa</td><td>: {{ $profile->alamat }}<br>Telepon: {{ collect([$profile->telepon_rumah, $profile->no_hp])->filter()->implode(' / ') }} &nbsp; Kode Pos: {{ $profile->kode_pos }}</td></tr>
    <tr><td>10. Pindah alamat siswa</td><td>: {{ $profile->pindah_alamat }}</td></tr>
    <tr><td>11. Sekarang tinggal dengan</td><td>
        @foreach(config('buku.tinggal_dengan') as $o)<div>{{ $box($match($tinggal, $o)) }} {{ $o }}</div>@endforeach
        <div>{{ $box(filled($tinggal) && ! $tinggalDikenal) }} Lain-lain ({{ filled($tinggal) && ! $tinggalDikenal ? $tinggal : '' }})</div>
    </td></tr>
    <tr><td>12. Alasan tidak tinggal dengan ayah dan ibu</td><td>: {{ $profile->alasan_tidak_tinggal_ortu }}</td></tr>
    <tr><td>13. Anak ke</td><td>: {{ $profile->anak_ke }} dari jumlah saudara {{ $profile->jumlah_saudara }} orang</td></tr>
    <tr><td>14. Jumlah anggota keluarga yang tinggal serumah</td><td>: {{ $profile->jumlah_anggota_serumah }} orang</td></tr>
    <tr><td>15. Status rumah</td><td>
        @foreach(config('buku.status_rumah') as $o)<span class="mr">{{ $box($match($statusRumah, $o)) }} {{ $o }}</span>@endforeach
        <span class="mr">{{ $box(filled($statusRumah) && ! $statusDikenal) }} Lain-lain ({{ filled($statusRumah) && ! $statusDikenal ? $statusRumah : '' }})</span>
    </td></tr>
</table>
</div>

<div class="sec">
<h6 class="sec-title">II. Identitas Orang Tua / Wali</h6>
@foreach(['ayah' => 'Identitas Ayah', 'ibu' => 'Identitas Ibu', 'wali' => 'Identitas Wali'] as $h => $judul)
    @php $g = $guardians[$h] ?? null; $pk = $pendKey($g?->pendidikan); @endphp
    <div class="lines-label">{{ $judul }}</div>
    <table class="plain">
        <tr><td style="width:34%">1. Nama Lengkap</td><td>: {{ $g?->nama }}</td></tr>
        <tr><td>2. Tempat & tanggal lahir</td><td>: {{ $g?->tempat_tanggal_lahir }}</td></tr>
        <tr><td>3. Alamat</td><td>: {{ $g?->alamat }}<br>Telepon: {{ $g?->no_hp }} &nbsp; Kode Pos: {{ $g?->kode_pos }}</td></tr>
        <tr><td>4. Pendidikan terakhir</td><td>
            @foreach(config('buku.pendidikan') as $p)<span class="mr">{{ $box($pk === $p) }} {{ $p }}</span>@endforeach
            <span class="mr">{{ $box($g && filled($g->pendidikan) && $pk === null) }} Lain-lain ({{ $g && filled($g->pendidikan) && $pk === null ? $g->pendidikan : '' }})</span>
        </td></tr>
        <tr><td>5. Pekerjaan</td><td>: {{ $g?->pekerjaan }}</td></tr>
        <tr><td>6. Jabatan</td><td>: {{ $g?->jabatan }}</td></tr>
        <tr><td>7. Alamat kantor</td><td>: {{ $g?->alamat_kantor }}<br>Telepon: {{ $g?->telepon_kantor }}</td></tr>
    </table>
@endforeach
</div>
