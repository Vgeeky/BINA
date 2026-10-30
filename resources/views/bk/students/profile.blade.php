@extends('layouts.admin')
@section('title', 'Data Pribadi Siswa')

@section('content')
<h1 class="h3 mb-0 text-gray-800">Data Pribadi Siswa</h1>
<div class="text-muted small mb-3">{{ $student->nama_lengkap }} · Kelas {{ $student->kelas ?: '—' }}</div>

@include('bk.partials.flash')

<form method="post" action="{{ route('bk.students.profile.update', $student) }}">
    @csrf
    @method('PUT')

    <div class="card shadow mb-4">
        <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">A. Identitas Diri</h6></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4"><x-bk.input name="nama_panggilan" label="Nama Panggilan" :value="$profile->nama_panggilan" /></div>
                <div class="col-md-4"><x-bk.select name="jenis_kelamin" label="Jenis Kelamin" :options="['L' => 'Laki-laki', 'P' => 'Perempuan']" :value="$profile->jenis_kelamin" /></div>
                <div class="col-md-4"><x-bk.select name="agama" label="Agama" :options="array_combine(config('bk.agama'), config('bk.agama'))" :value="$profile->agama" /></div>
            </div>
            <div class="row">
                <div class="col-md-4"><x-bk.input name="suku_bangsa" label="Suku Bangsa" :value="$profile->suku_bangsa" /></div>
                <div class="col-md-4"><x-bk.select name="golongan_darah" label="Golongan Darah" :options="array_combine(config('bk.golongan_darah'), config('bk.golongan_darah'))" :value="$profile->golongan_darah" /></div>
                <div class="col-md-4"><x-bk.input name="bahasa_sehari_hari" label="Bahasa Sehari-hari" :value="$profile->bahasa_sehari_hari" /></div>
            </div>
            <div class="row">
                <div class="col-md-4"><x-bk.input name="tempat_lahir" label="Tempat Lahir" :value="$profile->tempat_lahir" /></div>
                <div class="col-md-4"><x-bk.input type="date" name="tanggal_lahir" label="Tanggal Lahir" :value="$profile->tanggal_lahir?->format('Y-m-d')" /></div>
                <div class="col-md-4"><x-bk.input name="kewarganegaraan" label="Kewarganegaraan" :value="$profile->kewarganegaraan" /></div>
            </div>
            <div class="row">
                <div class="col-md-3"><x-bk.input type="number" name="anak_ke" label="Anak ke-" :value="$profile->anak_ke" min="1" /></div>
                <div class="col-md-3"><x-bk.input type="number" name="jumlah_saudara" label="Jumlah Saudara" :value="$profile->jumlah_saudara" min="0" /></div>
                <div class="col-md-3"><x-bk.input type="number" name="jumlah_anggota_serumah" label="Anggota Keluarga Serumah" :value="$profile->jumlah_anggota_serumah" min="1" /></div>
                <div class="col-md-3"><x-bk.input name="status_rumah" label="Status Rumah" :value="$profile->status_rumah" list="daftar-status-rumah" hint="Pribadi / Rumah Dinas / Kontrak / Menumpang / lain-lain" /></div>
            </div>
            <x-bk.textarea name="alamat" label="Alamat Siswa" :value="$profile->alamat" rows="2" />
            <div class="row">
                <div class="col-md-3"><x-bk.input name="kode_pos" label="Kode Pos" :value="$profile->kode_pos" /></div>
                <div class="col-md-3"><x-bk.input name="telepon_rumah" label="Telepon Rumah" :value="$profile->telepon_rumah" /></div>
                <div class="col-md-3"><x-bk.input name="no_hp" label="No. HP" :value="$profile->no_hp" /></div>
            </div>
            <x-bk.textarea name="pindah_alamat" label="Pindah Alamat Siswa (alamat baru, bila ada)" :value="$profile->pindah_alamat" rows="2" />
            <div class="row">
                <div class="col-md-5"><x-bk.input name="tinggal_dengan" label="Sekarang Tinggal Dengan" :value="$profile->tinggal_dengan" list="daftar-tinggal-dengan" hint="Pilih dari saran atau ketik sendiri" /></div>
                <div class="col-md-7"><x-bk.input name="alasan_tidak_tinggal_ortu" label="Alasan Tidak Tinggal dengan Ayah dan Ibu" :value="$profile->alasan_tidak_tinggal_ortu" /></div>
            </div>
            <div class="row">
                <div class="col-md-3"><x-bk.input name="jarak_ke_sekolah" label="Jarak ke Sekolah" :value="$profile->jarak_ke_sekolah" hint="Contoh: 2 km" /></div>
                <div class="col-md-3"><x-bk.input name="transportasi" label="Transportasi" :value="$profile->transportasi" /></div>
                <div class="col-md-3"><x-bk.input name="sekolah_asal" label="Sekolah Asal" :value="$profile->sekolah_asal" /></div>
            </div>
            <datalist id="daftar-tinggal-dengan">
                @foreach(config('buku.tinggal_dengan') as $o)<option value="{{ $o }}">@endforeach
            </datalist>
            <datalist id="daftar-status-rumah">
                @foreach(config('buku.status_rumah') as $o)<option value="{{ $o }}">@endforeach
            </datalist>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">C. Kesehatan</h6></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4"><x-bk.input type="number" name="tinggi_badan" label="Tinggi Badan (cm)" :value="$profile->tinggi_badan" /></div>
                <div class="col-md-4"><x-bk.input type="number" name="berat_badan" label="Berat Badan (kg)" :value="$profile->berat_badan" /></div>
            </div>
            <div class="small text-muted">Kelainan jasmani dan penyakit berat diisi di
                <a href="{{ route('bk.students.buku.edit', [$student, 'pribadi']) }}">Data Bimbingan Pribadi</a>.</div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">D. Perkembangan, Minat, dan Prestasi</h6></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6"><x-bk.input name="hobi" label="Hobi" :value="$profile->hobi" /></div>
                <div class="col-md-6"><x-bk.input name="cita_cita" label="Cita-cita" :value="$profile->cita_cita" /></div>
            </div>
            <x-bk.textarea name="bakat_minat" label="Bakat dan Minat" :value="$profile->bakat_minat" rows="2" />
            <x-bk.textarea name="prestasi" label="Prestasi (akademik dan non-akademik)" :value="$profile->prestasi" rows="3" />
            <x-bk.textarea name="catatan_khusus" label="Catatan Khusus (internal BK)" :value="$profile->catatan_khusus" rows="2"
                           hint="Tidak ditampilkan di portal orang tua." />
        </div>
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('bk.students.show', $student) }}" class="btn btn-light">Batal</a>
</form>
@endsection
