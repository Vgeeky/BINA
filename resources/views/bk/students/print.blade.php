<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buku Himpunan Data — {{ $student->nama_lengkap }}</title>
    <style>
        * { box-sizing: border-box; }
        body { background: #fff; color: #000; font: 12px/1.45 "Segoe UI", Arial, sans-serif; margin: 0; }
        .sheet { max-width: 820px; margin: 0 auto; padding: 24px; }
        .noprint { text-align: right; padding: 12px 24px 0; }
        .noprint button { padding: 6px 14px; cursor: pointer; }
        .cover { text-align: center; border: 3px double #2e7d32; padding: 28px 24px; margin-bottom: 28px; }
        .cover h1 { font-size: 22px; margin: 8px 0 4px; letter-spacing: .5px; }
        .cover h2 { font-size: 18px; margin: 0 0 4px; }
        .cover .sub { font-weight: 600; margin-bottom: 18px; text-transform: uppercase; }
        .cover table { margin: 0 auto; text-align: left; font-size: 13px; border-collapse: collapse; }
        .cover td { padding: 3px 6px; }
        .cover td.line { border-bottom: 1px dotted #000; min-width: 280px; }
        .page-title { text-align: center; font-size: 15px; font-weight: 700; text-transform: uppercase; margin: 0 0 14px; }
        .page-break { page-break-before: always; }
        .sec { margin-bottom: 16px; page-break-inside: avoid; }
        .sec-title { font-size: 12.5px; font-weight: 700; margin: 0 0 6px; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; }
        table.grid th, table.grid td { border: 1px solid #000; padding: 3px 6px; vertical-align: middle; }
        table.grid thead th { background: #d9d9d9; text-align: center; font-weight: 700; }
        table.grid th.opt { font-weight: 600; font-size: 11px; padding: 2px 3px; }
        table.grid th.head { background: #eee; text-align: left; text-transform: uppercase; }
        table.grid td.c { text-align: center; width: 34px; }
        table.grid td.ind { padding-left: 22px; }
        table.grid tr.tall td { height: 26px; }
        table.plain td { padding: 2px 6px 2px 0; vertical-align: top; }
        td.dots { border-bottom: 1px dotted #000; height: 22px; }
        .mr { margin-right: 14px; white-space: nowrap; }
        .muted { font-size: 11px; color: #444; margin-top: 4px; }
        .lines-label { font-weight: 700; margin: 8px 0 2px; }
        .line { border-bottom: 1px dotted #000; min-height: 20px; padding: 1px 4px; }
        .blank-lines { min-height: 90px; background: repeating-linear-gradient(transparent, transparent 21px, #000 22px); }
        .ttd { margin-top: 28px; margin-left: 55%; text-align: center; }
        @media print { .noprint { display: none; } .sheet { padding: 0; max-width: none; } @page { size: A4; margin: 14mm; } }
    </style>
</head>
<body>
<div class="noprint"><button onclick="window.print()">Cetak</button></div>

@php
    $ortu = $student->guardians->firstWhere('hubungan', 'ayah') ?? $student->guardians->firstWhere('hubungan', 'ibu') ?? $student->guardians->firstWhere('hubungan', 'wali');
    $tglLahir = $profile->tanggal_lahir ? $profile->tanggal_lahir->translatedFormat('d F Y') : null;
    $ttl = collect([$profile->tempat_lahir, $tglLahir])->filter()->implode(', ');
@endphp

<div class="sheet">
    {{-- Sampul: meniru sampul Buku Himpunan Data Pribadi Siswa SMP --}}
    <div class="cover">
        <h1>BUKU HIMPUNAN</h1>
        <h1>DATA PRIBADI SISWA</h1>
        <h2>SMP</h2>
        <div class="sub">Kegiatan Bimbingan dan Konseling</div>
        <table>
            <tr><td>Nama Siswa</td><td>:</td><td class="line">{{ $student->nama_lengkap }}</td></tr>
            <tr><td>Nomor Induk</td><td>:</td><td class="line">{{ $student->nis }}</td></tr>
            <tr><td>NISN</td><td>:</td><td class="line">{{ $student->nisn }}</td></tr>
            <tr><td>Nama Sekolah</td><td>:</td><td class="line">{{ config('bk.school_name') }}</td></tr>
        </table>
    </div>

    {{-- Pernyataan Siswa (terisi otomatis dari data siswa; tanda tangan dan tanggal tetap manual) --}}
    <div class="page-break"></div>
    <div class="page-title">Pernyataan Siswa</div>
    <p>Yang bertanda tangan di bawah ini :</p>
    <table class="plain" style="margin-bottom:10px">
        <tr><td style="width:36%">1. Nama lengkap</td><td>: {{ $student->nama_lengkap }}</td></tr>
        <tr><td>2. Tempat dan tanggal lahir</td><td>: {{ $ttl }}</td></tr>
        <tr><td>3. Alamat rumah & No. Telepon</td><td>: {{ $profile->alamat }} {{ collect([$profile->telepon_rumah, $profile->no_hp])->filter()->implode(' / ') }}</td></tr>
        <tr><td>4. Nama Orang Tua/Wali</td><td>: {{ $ortu?->nama }}</td></tr>
        <tr><td>5. Pekerjaan Orang Tua/Wali</td><td>: {{ $ortu?->pekerjaan }}</td></tr>
        <tr><td>6. HP Orang Tua/Wali</td><td>: {{ $ortu?->no_hp }}</td></tr>
        <tr><td>7. Alamat Kantor Orang Tua/Wali</td><td>: {{ $ortu?->alamat_kantor }}</td></tr>
    </table>
    <p>Dengan ini menyatakan bahwa :</p>
    <ol>
        <li>Selama mengikuti pendidikan di sekolah ini, saya sanggup mengikuti peraturan dan tata-tertib siswa yang berlaku.</li>
        <li>Pelanggaran terhadap peraturan tata-tertib tersebut di atas, apabila saya lakukan dengan sadar atau tidak/khilaf akan saya pertanggungjawabkan, dan saya bersedia menerima setiap sanksi yang dikenakan kepada saya akibat terjadinya pelanggaran tersebut.</li>
    </ol>
    <div class="ttd" style="margin-top:12px">.............................., ........................ 20......<br>Yang membuat pernyataan<br><br><br><br>(...........................................)</div>
    <p style="margin-top:24px">Telah saya pahami isi peraturan tata-tertib yang dimaksud kepada putra/putri kami agar mentaatinya, serta menerima sanksi dari sekolah apabila putra/putri kami melanggarnya.</p>
    <div class="ttd" style="margin-top:12px">Orang Tua Siswa / Wali *)<br><br><br><br>(...........................................)</div>
    <div class="muted" style="margin-top:14px">*) coret yang tidak perlu</div>

    {{-- Data Bimbingan Pribadi --}}
    <div class="page-break"></div>
    <div class="page-title">Data Bimbingan Pribadi</div>
    @include('bk.buku._print_identitas')
    @foreach(\App\Support\Buku::sections('pribadi') as $key => $def)
        @include('bk.buku._print_section', ['key' => $key, 'def' => $def, 'values' => $student->bookData($key)])
    @endforeach

    @foreach(['sosial' => 'Data Bimbingan Sosial', 'belajar' => 'Data Bimbingan Belajar', 'karir' => 'Data Bimbingan Karir', 'peminatan' => 'Rekomendasi Peminatan', 'administrasi' => 'Mutasi Sekolah dan Tanda Tangan'] as $bab => $judul)
        <div class="page-break"></div>
        <div class="page-title">{{ $judul }}</div>
        @foreach(\App\Support\Buku::sections($bab) as $key => $def)
            @include('bk.buku._print_section', ['key' => $key, 'def' => $def, 'values' => $student->bookData($key)])
        @endforeach
    @endforeach

    @if($student->journals->isNotEmpty())
        <div class="page-break"></div>
        <div class="page-title">Riwayat Layanan Bimbingan dan Konseling</div>
        <table class="grid">
            <thead><tr><th>Tanggal</th><th>Bidang</th><th>Layanan</th><th>Status</th></tr></thead>
            <tbody>
            @foreach($student->journals as $j)
                <tr>
                    <td>{{ $j->tanggal->translatedFormat('d M Y') }}</td>
                    <td>{{ $j->bidang_label }}</td>
                    <td>{{ $j->layanan_label }}</td>
                    <td>{{ $j->status_label }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div class="muted">Isi konseling bersifat rahasia dan tidak dicetak di buku ini.</div>
    @endif
</div>
</body>
</html>
