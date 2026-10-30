<?php

use App\Models\Guardian;
use App\Models\Student;
use App\Models\User;
use App\Support\Buku;

function bukuUser(string $role): User
{
    return User::factory()->create(['role' => $role]);
}

function bukuStudent(): Student
{
    $s = Student::create(['nama' => 'Siswa Buku', 'nis' => '2001', 'nisn' => '1234567890', 'kelas' => 'VII-A', 'status' => 'aktif']);
    $s->profile()->create([]);

    return $s;
}

function putBab(Student $s, string $bab, array $sections)
{
    return test()->put(route('bk.students.buku.update', [$s, $bab]), ['s' => $sections]);
}

// ---------- Konfigurasi ----------

test('config buku: tiap bagian punya key baris unik dan bab yang dikenal', function () {
    foreach (Buku::sections() as $key => $def) {
        expect(array_key_exists($def['bab'], Buku::babs()))->toBeTrue("bab bagian {$key}");
        if (in_array($def['type'], ['grid', 'table'], true)) {
            $keys = collect(Buku::items($def))->whereIn('kind', ['row', 'custom'])->pluck('key');
            expect($keys->count())->toBe($keys->unique()->count(), "key baris {$key} harus unik");
            expect($keys->filter(fn ($k) => $k === '' || $k === null)->isEmpty())->toBeTrue("key kosong di {$key}");
        }
    }
});

// ---------- Akses ----------

test('guru dapat membuka semua bab buku', function () {
    $this->actingAs(bukuUser('guru'));
    $s = bukuStudent();

    foreach (array_keys(Buku::babs()) as $bab) {
        $this->get(route('bk.students.buku.edit', [$s, $bab]))->assertOk();
    }
    $this->get(route('bk.students.show', $s))->assertOk()->assertSee('Isi Buku Himpunan Data');
});

test('bab yang tidak dikenal menghasilkan 404', function () {
    $this->actingAs(bukuUser('guru'));

    $this->get('/dashboard/bk/students/' . bukuStudent()->id . '/buku/tidak-ada')->assertNotFound();
});

test('orang tua dan siswa tidak boleh membuka atau mengubah buku', function (string $role) {
    $s = bukuStudent();
    $this->actingAs(bukuUser($role));

    $this->get(route('bk.students.buku.edit', [$s, 'pribadi']))->assertForbidden();
    putBab($s, 'pribadi', ['psikis' => ['__present' => '1']])->assertForbidden();
})->with(['ortu', 'siswa']);

// ---------- Penyimpanan ----------

test('grid per kelas tersimpan dan tampil kembali', function () {
    $this->actingAs($guru = bukuUser('guru'));
    $s = bukuStudent();

    putBab($s, 'pribadi', ['psikis' => [
        '__present' => '1',
        'sulit_berkonsentrasi' => ['VII' => 'Y', 'VIII' => 'KK'],
        'mudah_marah' => ['IX' => 'T'],
    ]])->assertRedirect(route('bk.students.buku.edit', [$s, 'pribadi']));

    $data = $s->fresh()->bookData('psikis');
    expect($data['sulit_berkonsentrasi'])->toBe(['VII' => 'Y', 'VIII' => 'KK'])
        ->and($data['mudah_marah'])->toBe(['IX' => 'T'])
        ->and($s->bookEntries()->first()->updated_by)->toBe($guru->id);

    $this->get(route('bk.students.buku.edit', [$s, 'pribadi']))->assertOk()->assertSee('Sulit berkonsentrasi');
});

test('pilihan di luar opsi dan key asing dibuang', function () {
    $this->actingAs(bukuUser('guru'));
    $s = bukuStudent();

    putBab($s, 'sosial', ['etika' => [
        '__present' => '1',
        'kedisiplinan' => ['VII' => 'ZZ', 'VIII' => 'BS'],
        'baris_palsu' => ['VII' => 'BS'],
    ]]);

    expect($s->fresh()->bookData('etika'))->toBe(['kedisiplinan' => ['VIII' => 'BS']]);
});

test('mengosongkan semua isian menghapus bagian; tanpa penanda tidak mengubah apa pun', function () {
    $this->actingAs(bukuUser('guru'));
    $s = bukuStudent();

    putBab($s, 'sosial', ['etika' => ['__present' => '1', 'kedisiplinan' => ['VII' => 'B']]]);
    expect($s->fresh()->bookEntries)->toHaveCount(1);

    putBab($s, 'sosial', ['etika' => ['kedisiplinan' => ['VII' => 'K']]]); // tanpa __present
    expect($s->fresh()->bookData('etika'))->toBe(['kedisiplinan' => ['VII' => 'B']]);

    putBab($s, 'sosial', ['etika' => ['__present' => '1']]); // semua kosong
    expect($s->fresh()->bookEntries)->toHaveCount(0);
});

test('tabel, isian, dan baris berlabel bebas tersimpan dengan validasi tipe', function () {
    $this->actingAs(bukuUser('guru'));
    $s = bukuStudent();

    putBab($s, 'pribadi', [
        'kesehatan' => ['__present' => '1', '0' => ['kelainan' => 'Rabun jauh', 'tahun' => '2024']],
        'riwayat_pendidikan' => ['__present' => '1', 'sd_nama' => 'SDN 1', 'smp_masuk' => '2026-07-13', 'tk_lama' => str_repeat('x', 400)],
    ]);
    putBab($s, 'belajar', [
        'organisasi' => ['__present' => '1', 'c1' => ['__label' => 'Karang Taruna', 'jabatan' => 'Anggota'], 'c2' => ['jabatan' => 'Hacker']],
    ]);
    putBab($s, 'peminatan', [
        'bidang_minat' => ['__present' => '1', '0' => ['bidang' => 'IPA', 'persen' => '85', 'kualifikasi' => 'T'], '1' => ['persen' => '250', 'kualifikasi' => 'X']],
    ]);

    $s = $s->fresh();
    expect($s->bookData('kesehatan'))->toBe(['0' => ['kelainan' => 'Rabun jauh', 'tahun' => '2024']])
        ->and($s->bookData('riwayat_pendidikan')['smp_masuk'])->toBe('2026-07-13')
        ->and(mb_strlen($s->bookData('riwayat_pendidikan')['tk_lama']))->toBe(255)
        ->and($s->bookData('organisasi'))->toEqual(['c1' => ['__label' => 'Karang Taruna', 'jabatan' => 'Anggota']])
        ->and($s->bookData('bidang_minat'))->toBe(['0' => ['bidang' => 'IPA', 'persen' => 85, 'kualifikasi' => 'T']]);
});

test('tanggal tidak valid dibuang', function () {
    $this->actingAs(bukuUser('guru'));
    $s = bukuStudent();

    putBab($s, 'pribadi', ['riwayat_pendidikan' => ['__present' => '1', 'sd_nama' => 'SDN 1', 'smp_masuk' => '31-02-2026']]);

    expect($s->fresh()->bookData('riwayat_pendidikan'))->toBe(['sd_nama' => 'SDN 1']);
});

// ---------- Identitas tambahan ----------

test('butir identitas baru pada siswa dan orang tua tersimpan', function () {
    $this->actingAs(bukuUser('guru'));
    $s = bukuStudent();

    $this->put(route('bk.students.profile.update', $s), [
        'suku_bangsa' => 'Sunda', 'kode_pos' => '40192', 'telepon_rumah' => '022123456',
        'pindah_alamat' => 'Jl. Baru 1', 'alasan_tidak_tinggal_ortu' => 'Sekolah', 'jumlah_anggota_serumah' => 5, 'status_rumah' => 'Kontrak',
    ])->assertRedirect();

    $this->put(route('bk.students.family.update', $s), ['ayah' => [
        'nama' => 'Budi', 'tempat_tanggal_lahir' => 'Bandung, 1 Januari 1980', 'jabatan' => 'Staf', 'alamat_kantor' => 'Jl. Kantor', 'telepon_kantor' => '022999', 'kode_pos' => '40111',
    ]])->assertRedirect();

    $p = $s->fresh()->profile;
    $g = Guardian::where('student_id', $s->id)->where('hubungan', 'ayah')->first();
    expect($p->suku_bangsa)->toBe('Sunda')->and($p->jumlah_anggota_serumah)->toBe(5)->and($p->status_rumah)->toBe('Kontrak')
        ->and($g->jabatan)->toBe('Staf')->and($g->alamat_kantor)->toBe('Jl. Kantor');
});

// ---------- Cetak & privasi ----------

test('cetak buku memuat seluruh bab, isian, dan pernyataan siswa', function () {
    $this->actingAs(bukuUser('guru'));
    $s = bukuStudent();
    $s->guardians()->create(['hubungan' => 'ayah', 'nama' => 'Budi Ayah', 'pekerjaan' => 'Guru', 'pendidikan' => 'SMA / sederajat']);
    putBab($s, 'pribadi', ['psikis' => ['__present' => '1', 'mudah_lelah' => ['VII' => 'KK']]]);
    putBab($s, 'karir', ['rekomendasi_guru' => ['__present' => '1', 'rekomendasi' => 'Disarankan ke SMA negeri']]);

    $html = $this->get(route('bk.students.print', $s))->assertOk()->getContent();

    foreach (['Pernyataan Siswa', 'Data Bimbingan Pribadi', 'Data Bimbingan Sosial', 'Data Bimbingan Belajar', 'Data Bimbingan Karir',
              'Rekomendasi Peminatan', 'Mutasi Sekolah', 'Mudah lelah', 'Disarankan ke SMA negeri', 'Budi Ayah', 'Tanda Tangan Konselor'] as $needle) {
        expect($html)->toContain($needle);
    }
    expect($html)->toContain('✔')->and($html)->toContain('☑ SMA');
});

test('isi bab buku tidak pernah tampil di portal orang tua', function () {
    $ortu = bukuUser('ortu');
    $s = bukuStudent();
    Guardian::create(['student_id' => $s->id, 'user_id' => $ortu->id, 'hubungan' => 'ibu', 'nama' => 'Ibu Uji']);
    $this->actingAs(bukuUser('guru'));
    putBab($s, 'karir', ['rekomendasi_guru' => ['__present' => '1', 'rekomendasi' => 'REKOMENDASI-INTERNAL-XYZ']]);
    putBab($s, 'belajar', ['psikotes_umum' => ['__present' => '1', 'intelegensi' => 'cerdas']]);

    $this->actingAs($ortu)->get(route('ortu.children.show', $s))
        ->assertOk()
        ->assertDontSee('REKOMENDASI-INTERNAL-XYZ')
        ->assertDontSee('Hasil Tes Psikologis')
        ->assertDontSee('Keadaan Psikis');
});

// ---------- Impor siswa ----------

test('impor siswa dari CSV: dry-run, impor, dan idempoten', function () {
    $csv = tempnam(sys_get_temp_dir(), 'siswa') . '.csv';
    file_put_contents($csv, "nama,nis,nisn,kelas,tahun_masuk,jenis_kelamin,tempat_lahir,tanggal_lahir,agama,anak_ke,jumlah_saudara,alamat,no_hp,tinggal_dengan,jarak_ke_sekolah,transportasi,sekolah_asal,tinggi_badan,berat_badan,ayah_nama,ayah_pekerjaan,ayah_pendidikan,ibu_nama,ibu_pekerjaan,ibu_pendidikan,wali_nama,wali_pekerjaan,wali_pendidikan\n"
        . "ADI TEST,2627.7.001,3137121502,VII-A,2026/2027,L,Bandung,2013-08-29,Islam,1,2,\"Jl. A, RT 1/RW 2\",0812,Bersama orang tua,4 km,Jalan kaki,SDN 1,165,43,Iman,Buruh,SMP / sederajat,Misa,Lainnya,SMA / sederajat,,,\n"
        . "RUSAK,,123,VII-A,,,,,,,,,,,,,,,,,,,,,,,,\n");

    $this->artisan('bk:import-siswa', ['file' => $csv, '--dry-run' => true])->assertFailed(); // 1 baris gagal (NISN salah)
    expect(Student::count())->toBe(0);

    $this->artisan('bk:import-siswa', ['file' => $csv]);
    $s = Student::where('nisn', '3137121502')->first();
    expect(Student::count())->toBe(1)->and($s->kelas)->toBe('VII-A')->and($s->profile->tanggal_lahir->toDateString())->toBe('2013-08-29')
        ->and($s->guardians->pluck('nama', 'hubungan')->all())->toBe(['ayah' => 'Iman', 'ibu' => 'Misa']);

    $this->artisan('bk:import-siswa', ['file' => $csv]);
    expect(Student::count())->toBe(1)->and(Guardian::count())->toBe(2);
});
