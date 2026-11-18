@extends('layouts.admin')
@section('title', 'Buku Himpunan Data')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start mb-3">
    <div class="mb-2">
        <h1 class="h3 mb-0 text-gray-800">{{ $student->nama_lengkap }}</h1>
        <div class="text-muted small">
            Kelas {{ $student->kelas ?: '—' }} · NIS {{ $student->nis ?: '—' }} · NISN {{ $student->nisn ?: '—' }}
            · <span class="badge badge-{{ $student->status === 'aktif' ? 'success' : 'secondary' }}">{{ config('bk.status_siswa.' . $student->status, $student->status) }}</span>
        </div>
    </div>
    <div>
        <a href="{{ route('bk.students.edit', $student) }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-edit"></i> Data Siswa</a>
        <a href="{{ route('bk.students.print', $student) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fas fa-print"></i> Cetak Buku</a>
        <a href="{{ route('bk.journals.create', ['student_id' => $student->id]) }}" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> {{ $student->journals()->exists() ? 'Tambah Pertemuan' : 'Jurnal Konseling' }}</a>
    </div>
</div>

@include('bk.partials.flash')

@if(session('sandi_baru'))
    @php $sb = session('sandi_baru'); @endphp
    <div class="alert alert-warning">
        <strong>{{ $sb['baru'] ? 'Akun dibuat.' : 'Sandi disetel ulang.' }}</strong>
        Catat sekarang, sandi ini tidak akan ditampilkan lagi:<br>
        Akun {{ $sb['untuk'] ?? 'siswa' }} — nama pengguna: <code class="h6">{{ $sb['username'] ?? $sb['nisn'] }}</code> &nbsp; Sandi awal: <code class="h6">{{ $sb['sandi'] }}</code><br>
        <small>Wajib diganti saat pertama masuk.</small>
    </div>
@endif

<div class="row">
    <div class="col-lg-7 mb-4">
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Data Pribadi Siswa</h6>
                <div>
                    <a href="{{ route('bk.students.profile.edit', $student) }}" class="btn btn-sm btn-outline-primary">Isi / Ubah Data Pribadi</a>
                    <a href="{{ route('bk.students.family.edit', $student) }}" class="btn btn-sm btn-outline-primary">Data Keluarga</a>
                </div>
            </div>
            <div class="card-body">
                @include('bk.partials.buku-data', ['forParent' => false])
            </div>
        </div>
    </div>

    <div class="col-lg-5 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Akun & Foto Siswa</h6></div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-primary rounded-circle p-1 mr-3">@include('siswa.partials.avatar', ['student' => $student, 'size' => 64])</div>
                    <div class="small">
                        @if($student->user)
                            <span class="badge badge-{{ $student->user->must_change_password ? 'warning' : 'success' }}">
                                {{ $student->user->must_change_password ? 'Akun ada, belum ganti sandi' : 'Akun aktif' }}
                            </span>
                            <div class="text-muted mt-1">Login: NISN {{ $student->nisn }}</div>
                        @else
                            <span class="badge badge-secondary">Belum punya akun</span>
                        @endif
                    </div>
                </div>
                <form method="POST" action="{{ route('bk.students.akun', $student) }}"
                      onsubmit="return confirm('{{ $student->user ? 'Setel ulang sandi siswa ini? Sandi lama tidak berlaku lagi.' : 'Buat akun login untuk siswa ini?' }}')">
                    @csrf
                    <button class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-key"></i> {{ $student->user ? 'Setel Ulang Sandi' : 'Buat Akun Siswa' }}
                    </button>
                </form>

                @php $waliAkun = \App\Support\AkunOrtu::wali($student); @endphp
                <hr>
                <div class="small mb-2">
                    <strong>Akun orang tua:</strong>
                    @if($waliAkun?->user_id) <span class="badge badge-success">Ada</span> <span class="text-muted">login: ortu{{ $student->nisn }}</span>
                    @elseif($waliAkun) <span class="badge badge-secondary">Belum ada</span>
                    @else <span class="text-muted">data orang tua belum diisi</span> @endif
                </div>
                @if($waliAkun)
                    <form method="POST" action="{{ route('bk.students.akun-ortu', $student) }}"
                          onsubmit="return confirm('{{ $waliAkun->user_id ? 'Setel ulang sandi orang tua?' : 'Buat akun orang tua?' }}')">
                        @csrf
                        <button class="btn btn-sm btn-outline-primary"><i class="fas fa-key"></i> {{ $waliAkun->user_id ? 'Setel Ulang Sandi Orang Tua' : 'Buat Akun Orang Tua' }}</button>
                    </form>
                @endif
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Hasil Asesmen Siswa</h6></div>
            @php $asesmen = $student->asesmenHasils()->latest('id')->get()->unique('jenis')->keyBy('jenis'); @endphp
            <div class="list-group list-group-flush">
                @foreach(config('asesmen') as $jenis => $ins)
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between">
                            <strong><i class="fas {{ $ins['ikon'] }} text-{{ $ins['warna'] }} mr-1"></i> {{ $ins['judul'] }}</strong>
                            @if(isset($asesmen[$jenis]))
                                <small class="text-muted">{{ $asesmen[$jenis]->created_at->translatedFormat('d M Y') }}</small>
                            @else
                                <span class="badge badge-light">Belum diisi</span>
                            @endif
                        </div>
                        @if(isset($asesmen[$jenis]))
                            <div class="small">{{ $asesmen[$jenis]->ringkasan }}</div>
                            <details class="mt-1"><summary class="small">Rincian</summary><div class="mt-2">@include('partials.asesmen-hasil', ['jenis' => $jenis, 'hasil' => $asesmen[$jenis]])</div></details>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Perkembangan Setelah Konseling</h6></div>
            @php $perkembangan = $student->perkembangan()->with(['journal:id,tanggal,pertemuan_ke', 'peninjau:id,name'])->latest('id')->get(); @endphp
            @if($perkembangan->isEmpty())
                <div class="card-body text-center text-muted small">Siswa belum mengisi catatan perkembangan.</div>
            @else
                @include('bk.partials.perkembangan', ['items' => $perkembangan])
            @endif
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Isi Buku Himpunan Data</h6></div>
            <div class="list-group list-group-flush">
                @foreach(\App\Support\Buku::babs() as $bKey => $bTitle)
                    @php
                        $secs = array_keys(\App\Support\Buku::sections($bKey));
                        $filled = $student->bookEntries->whereIn('section', $secs)->count();
                    @endphp
                    <a href="{{ route('bk.students.buku.edit', [$student, $bKey]) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <span>{{ $bTitle }}</span>
                        <span class="badge badge-{{ $filled ? 'success' : 'light' }} badge-pill">{{ $filled }}/{{ count($secs) }}</span>
                    </a>
                @endforeach
            </div>
            <div class="card-footer small text-muted">Bab internal guru BK; tidak tampil di portal orang tua.</div>
        </div>

        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Riwayat Jurnal Konseling</h6>
                <a href="{{ route('bk.journals.index', ['student_id' => $student->id]) }}" class="small">Semua</a>
            </div>
            <div class="list-group list-group-flush">
                @forelse($journals as $j)
                    <a href="{{ route('bk.journals.show', $j) }}" class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between">
                            <strong>Pertemuan ke-{{ $j->pertemuan_ke }} · {{ $j->layanan_label }}</strong>
                            <small class="text-muted">{{ $j->tanggal->translatedFormat('d M Y') }}</small>
                        </div>
                        <div class="small text-muted">{{ $j->bidang_label }} · {{ $j->status_label }}</div>
                        <div class="small">{{ \Illuminate\Support\Str::limit($j->keluhan, 90) }}</div>
                    </a>
                @empty
                    <div class="list-group-item text-center text-muted py-4">Belum ada jurnal konseling.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
