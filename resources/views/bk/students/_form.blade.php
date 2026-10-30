{{-- Identitas dasar siswa: sama dengan bagian sampul Buku Himpunan Data --}}
<div class="row">
    <div class="col-md-8">
        <x-bk.input name="nama" label="Nama Siswa" :value="$student->nama" required />
    </div>
    <div class="col-md-4">
        <x-bk.input name="kelas" label="Kelas" :value="$student->kelas" list="daftar-kelas" hint="Contoh: VII-A" />
        <datalist id="daftar-kelas">
            @foreach(config('bk.kelas') as $k)
                <option value="{{ $k }}">
            @endforeach
        </datalist>
    </div>
</div>
<div class="row">
    <div class="col-md-4"><x-bk.input name="nis" label="Nomor Induk" :value="$student->nis" /></div>
    <div class="col-md-4"><x-bk.input name="nisn" label="NISN" :value="$student->nisn" hint="10 digit" maxlength="10" inputmode="numeric" /></div>
    <div class="col-md-4"><x-bk.input name="tahun_masuk" label="Tahun Masuk" :value="$student->tahun_masuk" hint="Contoh: 2025/2026" /></div>
</div>
<div class="row">
    <div class="col-md-4">
        <x-bk.select name="status" label="Status" :options="config('bk.status_siswa')" :value="$student->status" :placeholder="null" required />
    </div>
    <div class="col-md-8">
        <x-bk.select name="user_id" label="Akun Login Siswa (opsional)"
                     :options="$siswaUsers->mapWithKeys(fn ($u) => [$u->id => $u->name . ' — ' . $u->email])->all()"
                     :value="$student->user_id" placeholder="— Tanpa akun —" />
    </div>
</div>
<div class="small text-muted mb-3">Nama sekolah pada sampul buku otomatis: <strong>{{ config('bk.school_name') }}</strong>.</div>
