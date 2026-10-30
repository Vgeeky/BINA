{{--
    Isi Buku Himpunan Data Pribadi Siswa (hanya-baca).
    Dipakai oleh: halaman siswa (guru BK), halaman cetak, dan portal orang tua.
    Variabel: $student, $profile, $forParent (opsional, default false)
--}}
@php
    $forParent = $forParent ?? false;
    $dash = fn ($x) => filled($x) ? $x : '—';
    $tgl = $profile->tanggal_lahir ? $profile->tanggal_lahir->translatedFormat('d F Y') : null;
    $ttl = collect([$profile->tempat_lahir, $tgl])->filter()->implode(', ');

    $sections = [
        'A. Identitas Diri' => [
            'Nama Lengkap' => $student->nama_lengkap,
            'Nama Panggilan' => $profile->nama_panggilan,
            'Nomor Induk / NISN' => collect([$student->nis, $student->nisn])->filter()->implode(' / '),
            'Kelas / Tahun Masuk' => collect([$student->kelas, $student->tahun_masuk])->filter()->implode(' / '),
            'Jenis Kelamin' => ['L' => 'Laki-laki', 'P' => 'Perempuan'][$profile->jenis_kelamin] ?? null,
            'Tempat, Tanggal Lahir' => $ttl,
            'Agama' => $profile->agama,
            'Kewarganegaraan' => $profile->kewarganegaraan,
            'Anak ke- / Jumlah Saudara' => collect([$profile->anak_ke, $profile->jumlah_saudara])->filter(fn ($x) => $x !== null)->implode(' dari '),
            'Bahasa Sehari-hari' => $profile->bahasa_sehari_hari,
            'Alamat' => $profile->alamat,
            'No. HP' => $profile->no_hp,
            'Tinggal Dengan' => $profile->tinggal_dengan,
            'Jarak ke Sekolah' => $profile->jarak_ke_sekolah,
            'Transportasi' => $profile->transportasi,
            'Sekolah Asal' => $profile->sekolah_asal,
        ],
        'C. Kesehatan' => [
            'Tinggi / Berat Badan' => collect([$profile->tinggi_badan ? $profile->tinggi_badan . ' cm' : null, $profile->berat_badan ? $profile->berat_badan . ' kg' : null])->filter()->implode(' / '),
            'Golongan Darah' => $profile->golongan_darah,
            'Riwayat Penyakit' => $profile->riwayat_penyakit,
            'Kelainan Jasmani' => $profile->kelainan_jasmani,
        ],
        'D. Perkembangan, Minat, dan Prestasi' => [
            'Hobi' => $profile->hobi,
            'Cita-cita' => $profile->cita_cita,
            'Bakat dan Minat' => $profile->bakat_minat,
            'Prestasi' => $profile->prestasi,
        ] + ($forParent ? [] : ['Catatan Khusus (internal BK)' => $profile->catatan_khusus]),
    ];
@endphp

@foreach(['A. Identitas Diri'] as $title)
    <h6 class="font-weight-bold text-primary mt-2">{{ $title }}</h6>
    <table class="table table-sm table-borderless mb-4">
        @foreach($sections[$title] as $label => $value)
            <tr><th style="width:32%" class="font-weight-normal text-muted">{{ $label }}</th><td>{!! nl2br(e($dash($value))) !!}</td></tr>
        @endforeach
    </table>
@endforeach

<h6 class="font-weight-bold text-primary">B. Keluarga</h6>
<table class="table table-sm table-bordered mb-4">
    <thead class="thead-light">
        <tr><th>Hubungan</th><th>Nama</th><th>Pekerjaan</th><th>Pendidikan</th><th>No. HP</th></tr>
    </thead>
    <tbody>
    @forelse($student->guardians->sortBy(fn ($g) => array_search($g->hubungan, array_keys(config('bk.hubungan_keluarga')))) as $g)
        <tr>
            <td>{{ config('bk.hubungan_keluarga.' . $g->hubungan, $g->hubungan) }}</td>
            <td>{{ $g->nama }}</td>
            <td>{{ $dash($g->pekerjaan) }}</td>
            <td>{{ $dash($g->pendidikan) }}</td>
            <td>{{ $dash($g->no_hp) }}</td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted">Data keluarga belum diisi.</td></tr>
    @endforelse
    </tbody>
</table>

@foreach(['C. Kesehatan', 'D. Perkembangan, Minat, dan Prestasi'] as $title)
    <h6 class="font-weight-bold text-primary">{{ $title }}</h6>
    <table class="table table-sm table-borderless mb-4">
        @foreach($sections[$title] as $label => $value)
            <tr><th style="width:32%" class="font-weight-normal text-muted">{{ $label }}</th><td>{!! nl2br(e($dash($value))) !!}</td></tr>
        @endforeach
    </table>
@endforeach
