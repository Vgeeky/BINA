@php
    $studentOptions = $students->mapWithKeys(fn ($s) => [$s->id => $s->nama_lengkap . ($s->kelas ? ' (' . $s->kelas . ')' : '')])->all();
@endphp

<div class="row">
    <div class="col-md-6">
        <x-bk.select name="student_id" label="Siswa" :options="$studentOptions" :value="$journal->student_id" required />
    </div>
    <div class="col-md-3">
        <x-bk.input type="date" name="tanggal" label="Tanggal" :value="$journal->tanggal?->format('Y-m-d')" required />
    </div>
    <div class="col-md-3">
        <x-bk.select name="status" label="Status" :options="config('bk.status_jurnal')" :value="$journal->status" :placeholder="null" required />
    </div>
</div>
<div class="row">
    <div class="col-md-3">
        <x-bk.select name="bidang" label="Bidang Layanan" :options="config('bk.bidang')" :value="$journal->bidang" required />
    </div>
    <div class="col-md-5">
        <x-bk.select name="jenis_layanan" label="Jenis Layanan" :options="config('bk.layanan')" :value="$journal->jenis_layanan" required />
    </div>
    <div class="col-md-2">
        <x-bk.input type="number" name="pertemuan_ke" label="Pertemuan ke-" :value="$journal->pertemuan_ke" min="1" required />
    </div>
    <div class="col-md-2">
        <x-bk.input type="number" name="durasi_menit" label="Durasi (menit)" :value="$journal->durasi_menit" min="1" />
    </div>
</div>

<x-bk.textarea name="keluhan" label="Gejala / Keluhan / Topik" :value="$journal->keluhan" rows="3" required />
<x-bk.input name="pendekatan_teknik" label="Pendekatan dan Teknik Konseling" :value="$journal->pendekatan_teknik" hint="Contoh: Client-Centered, CBT, sosiodrama" />
<x-bk.textarea name="hasil" label="Hasil yang Dicapai" :value="$journal->hasil" rows="3" />
<x-bk.textarea name="tindak_lanjut" label="Tindak Lanjut" :value="$journal->tindak_lanjut" rows="2" />

<div class="alert alert-light border">
    <div class="small text-muted mb-2">
        Gejala/keluhan, hasil, dan tindak lanjut bersifat <strong>rahasia</strong> dan tidak pernah tampil di portal orang tua.
        Orang tua hanya melihat ringkasan di bawah ini, dan hanya jika Anda mencentangnya.
    </div>
    <div class="custom-control custom-checkbox mb-2">
        <input type="checkbox" class="custom-control-input" id="bagikan_ke_ortu" name="bagikan_ke_ortu" value="1"
               @checked(old('bagikan_ke_ortu', $journal->bagikan_ke_ortu))>
        <label class="custom-control-label" for="bagikan_ke_ortu">Bagikan ringkasan ke orang tua</label>
    </div>
    <x-bk.textarea name="ringkasan_ortu" label="Ringkasan untuk Orang Tua" :value="$journal->ringkasan_ortu" rows="2"
                   hint="Tulis singkat dan netral. Hindari detail pribadi yang diceritakan siswa." />
</div>
