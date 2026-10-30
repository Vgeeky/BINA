@extends('layouts.admin')
@section('title', 'Data Keluarga')

@section('content')
<h1 class="h3 mb-0 text-gray-800">Data Keluarga</h1>
<div class="text-muted small mb-3">{{ $student->nama_lengkap }} · Kosongkan <em>Nama</em> untuk menghapus baris tersebut.</div>

@include('bk.partials.flash')

<form method="post" action="{{ route('bk.students.family.update', $student) }}">
    @csrf
    @method('PUT')

    @foreach(config('bk.hubungan_keluarga') as $h => $label)
        @php $g = $guardians[$h] ?? null; @endphp
        <div class="card shadow mb-4">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">{{ $label }}</h6></div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6"><x-bk.input name="{{ $h }}[nama]" label="Nama" :value="$g?->nama" /></div>
                    <div class="col-md-3"><x-bk.input name="{{ $h }}[pekerjaan]" label="Pekerjaan" :value="$g?->pekerjaan" /></div>
                    <div class="col-md-3"><x-bk.input name="{{ $h }}[pendidikan]" label="Pendidikan Terakhir" :value="$g?->pendidikan" list="daftar-pendidikan" /></div>
                </div>
                <div class="row">
                    <div class="col-md-6"><x-bk.input name="{{ $h }}[tempat_tanggal_lahir]" label="Tempat & Tanggal Lahir" :value="$g?->tempat_tanggal_lahir" /></div>
                    <div class="col-md-3"><x-bk.input name="{{ $h }}[jabatan]" label="Jabatan" :value="$g?->jabatan" /></div>
                    <div class="col-md-3"><x-bk.input name="{{ $h }}[telepon_kantor]" label="Telepon Kantor" :value="$g?->telepon_kantor" /></div>
                </div>
                <div class="row">
                    <div class="col-md-6"><x-bk.input name="{{ $h }}[alamat_kantor]" label="Alamat Kantor" :value="$g?->alamat_kantor" /></div>
                    <div class="col-md-3"><x-bk.input name="{{ $h }}[kode_pos]" label="Kode Pos" :value="$g?->kode_pos" /></div>
                </div>
                <div class="row">
                    <div class="col-md-3"><x-bk.input name="{{ $h }}[no_hp]" label="Telepon / HP" :value="$g?->no_hp" /></div>
                    <div class="col-md-5"><x-bk.input name="{{ $h }}[alamat]" label="Alamat" :value="$g?->alamat" /></div>
                    <div class="col-md-4">
                        <x-bk.select name="{{ $h }}[user_id]" label="Akun Portal Orang Tua"
                                     :options="$ortuUsers->mapWithKeys(fn ($u) => [$u->id => $u->name . ' — ' . $u->email])->all()"
                                     :value="$g?->user_id" placeholder="— Belum ada akun —"
                                     hint="Akun dibuat admin dengan role Orang Tua." />
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('bk.students.show', $student) }}" class="btn btn-light">Batal</a>
</form>
<datalist id="daftar-pendidikan">
    @foreach(config('buku.pendidikan') as $o)<option value="{{ $o }}">@endforeach
</datalist>
@endsection
