@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Bimbingan &amp; Konseling</h1>
        <div class="text-muted small">{{ config('bk.school_name') }}</div>
    </div>
    <div>
        <a href="{{ route('bk.students.create') }}" class="btn btn-sm btn-outline-primary shadow-sm">
            <i class="fas fa-user-plus fa-sm"></i> Tambah Siswa
        </a>
        <a href="{{ route('bk.journals.create') }}" class="btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm"></i> Jurnal Konseling
        </a>
    </div>
</div>

<div class="row">
    @php
        $cards = [
            ['Siswa Aktif', $totalSiswa, 'primary', 'fa-users', route('bk.students.index', ['status' => 'aktif'])],
            ['Buku Belum Lengkap', $bukuBelumLengkap, 'warning', 'fa-book-open', route('bk.students.index')],
            ['Pertemuan Bulan Ini', $jurnalBulanIni, 'success', 'fa-clipboard-list', route('bk.journals.index')],
            ['Kasus Dalam Proses', $kasusProses, 'danger', 'fa-hourglass-half', route('bk.journals.index', ['status' => 'proses'])],
            ['Perlu Ditinjau (Perkembangan)', $perluPerhatian, 'info', 'fa-seedling', route('bk.perkembangan.index')],
        ];
    @endphp
    @foreach($cards as [$label, $value, $color, $icon, $url])
        <div class="col-xl col-md-6 mb-4">
            <a href="{{ $url }}" class="text-decoration-none">
                <div class="card border-left-{{ $color }} shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-{{ $color }} text-uppercase mb-1">{{ $label }}</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $value }}</div>
                            </div>
                            <div class="col-auto"><i class="fas {{ $icon }} fa-2x text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Jurnal per Bidang Layanan</h6></div>
            <div class="card-body">
                @php $maxBidang = max(1, $perBidang->max() ?? 1); @endphp
                @foreach(config('bk.bidang') as $kode => $label)
                    @php $n = $perBidang[$kode] ?? 0; @endphp
                    <h4 class="small font-weight-bold">{{ $label }} <span class="float-right">{{ $n }}</span></h4>
                    <div class="progress mb-3">
                        <div class="progress-bar" role="progressbar" style="width: {{ $n / $maxBidang * 100 }}%"></div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-7 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Jurnal Terbaru</h6>
                <a href="{{ route('bk.journals.index') }}" class="small">Lihat semua</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <tbody>
                    @forelse($terbaru as $row)
                        @php $j = $row->journal; @endphp
                        <tr>
                            <td class="pl-3 text-nowrap">{{ $j->tanggal->translatedFormat('d M Y') }}</td>
                            <td>
                                <a href="{{ route('bk.journals.index', ['student_id' => $row->student->id]) }}">{{ $row->student->nama_lengkap }}</a>
                                <span class="text-muted small d-block">{{ $row->student->kelas }}</span>
                            </td>
                            <td class="text-nowrap"><span class="badge badge-light border">{{ $row->total }} pertemuan</span></td>
                            <td class="small">{{ $j->layanan_label }}</td>
                            <td class="text-right text-nowrap pr-3">
                                <span class="badge badge-{{ $j->status === 'selesai' ? 'success' : ($j->status === 'rujuk' ? 'info' : 'warning') }}">{{ $j->status_label }}</span>
                                <a href="{{ route('bk.journals.create', ['student_id' => $row->student->id]) }}" class="btn btn-sm btn-outline-primary py-0 ml-1"
                                   title="Tambah pertemuan ke-{{ $row->total + 1 }}"><i class="fas fa-plus"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="text-center text-muted py-4">Belum ada jurnal konseling.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
