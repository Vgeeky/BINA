<?php

use App\Models\CounselingJournal;
use App\Models\Guardian;
use App\Models\Student;
use App\Models\User;

function userWithRole(string $role): User
{
    return User::factory()->create(['role' => $role]);
}

function makeStudent(array $attrs = []): Student
{
    $student = Student::create(array_merge(['nama' => 'Siswa Uji', 'nis' => '1001', 'kelas' => 'VII-A', 'status' => 'aktif'], $attrs));
    $student->profile()->create([]);

    return $student;
}

function makeJournal(Student $student, User $guru, array $attrs = []): CounselingJournal
{
    return CounselingJournal::create(array_merge([
        'student_id' => $student->id, 'guru_id' => $guru->id, 'tanggal' => now()->toDateString(),
        'bidang' => 'pribadi', 'jenis_layanan' => 'konseling_individual', 'pertemuan_ke' => 1,
        'keluhan' => 'KELUHAN-RAHASIA', 'hasil' => 'HASIL-RAHASIA', 'tindak_lanjut' => 'TINDAK-RAHASIA',
        'status' => 'proses', 'bagikan_ke_ortu' => false,
    ], $attrs));
}

// ---------- Registrasi & role ----------

test('registrasi publik tidak bisa memilih role admin', function () {
    $this->post('/register', [
        'name' => 'Penyusup', 'email' => 'x@example.com', 'role' => 'admin',
        'password' => 'password', 'password_confirmation' => 'password',
    ]);

    expect(User::where('email', 'x@example.com')->first()->role)->toBe('siswa');
});

test('login mengarahkan tiap role ke dashboard masing-masing', function (string $role, string $route) {
    $user = userWithRole($role);

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route($route));
})->with([
    ['admin', 'admin.dashboard'],
    ['guru', 'guru.dashboard'],
    ['ortu', 'ortu.dashboard'],
    ['siswa', 'siswa.dashboard'],
]);

// ---------- Akses modul BK ----------

test('guru dan admin dapat membuka daftar siswa dan dashboard', function (string $role) {
    $this->actingAs(userWithRole($role));

    $this->get(route('bk.students.index'))->assertOk();
    $this->get(route($role . '.dashboard'))->assertOk();
    $this->get(route('bk.journals.index'))->assertOk();
})->with(['admin', 'guru']);

test('siswa dan ortu tidak boleh masuk modul BK', function (string $role) {
    $this->actingAs(userWithRole($role));
    $student = makeStudent();

    $this->get(route('bk.students.index'))->assertForbidden();
    $this->get(route('bk.students.show', $student))->assertForbidden();
    $this->get(route('bk.journals.index'))->assertForbidden();
})->with(['siswa', 'ortu']);

test('tamu diarahkan ke login', function () {
    $this->get(route('bk.students.index'))->assertRedirect(route('login'));
});

// ---------- Buku Himpunan Data ----------

test('menambah siswa otomatis membuat buku (profil) kosong', function () {
    $this->actingAs(userWithRole('guru'));

    $this->post(route('bk.students.store'), [
        'nama' => 'Eka Putri', 'nis' => '2001', 'nisn' => '0099887766', 'kelas' => 'VII-B',
        'tahun_masuk' => '2025/2026', 'status' => 'aktif',
    ])->assertRedirect();

    $student = Student::where('nisn', '0099887766')->firstOrFail();
    expect($student->profile)->not->toBeNull();
});

test('NISN harus 10 digit dan unik', function () {
    $this->actingAs(userWithRole('guru'));
    makeStudent(['nisn' => '1234567890']);

    $this->post(route('bk.students.store'), ['nama' => 'A', 'nisn' => '123', 'status' => 'aktif'])
        ->assertSessionHasErrors('nisn');
    $this->post(route('bk.students.store'), ['nama' => 'B', 'nisn' => '1234567890', 'status' => 'aktif'])
        ->assertSessionHasErrors('nisn');
});

test('data pribadi dan keluarga tersimpan dan tampil di buku', function () {
    $this->actingAs(userWithRole('guru'));
    $student = makeStudent();

    $this->put(route('bk.students.profile.update', $student), [
        'jenis_kelamin' => 'P', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '2012-03-09',
        'alamat' => 'Jl. Uji 1', 'golongan_darah' => 'O', 'cita_cita' => 'Dokter',
    ])->assertRedirect();

    $this->put(route('bk.students.family.update', $student), [
        'ayah' => ['nama' => 'Pak Uji', 'pekerjaan' => 'Guru'],
        'ibu' => ['nama' => 'Bu Uji'],
        'wali' => ['nama' => ''],
    ])->assertRedirect();

    expect($student->fresh()->guardians)->toHaveCount(2);

    $this->get(route('bk.students.show', $student))
        ->assertOk()->assertSee('Dokter')->assertSee('Pak Uji')->assertSee('09 Maret 2012');
    $this->get(route('bk.students.print', $student))
        ->assertOk()->assertSee('BUKU HIMPUNAN')->assertSee(config('bk.school_name'));
});

test('mengosongkan nama menghapus baris keluarga', function () {
    $this->actingAs(userWithRole('guru'));
    $student = makeStudent();
    Guardian::create(['student_id' => $student->id, 'hubungan' => 'wali', 'nama' => 'Paman']);

    $this->put(route('bk.students.family.update', $student), ['wali' => ['nama' => '']])->assertRedirect();

    expect($student->guardians()->count())->toBe(0);
});

test('hanya admin yang boleh menghapus siswa', function () {
    $student = makeStudent();

    $this->actingAs(userWithRole('guru'))->delete(route('bk.students.destroy', $student))->assertForbidden();
    expect(Student::count())->toBe(1);

    $this->actingAs(userWithRole('admin'))->delete(route('bk.students.destroy', $student))->assertRedirect();
    expect(Student::count())->toBe(0);
});

// ---------- Jurnal Konseling ----------

test('guru membuat jurnal dan tercatat sebagai penulisnya', function () {
    $guru = userWithRole('guru');
    $student = makeStudent();

    $this->actingAs($guru)->post(route('bk.journals.store'), [
        'student_id' => $student->id, 'tanggal' => now()->toDateString(), 'bidang' => 'sosial',
        'jenis_layanan' => 'konseling_kelompok', 'pertemuan_ke' => 2, 'keluhan' => 'Konflik dengan teman',
        'status' => 'proses',
    ])->assertRedirect();

    $journal = CounselingJournal::firstOrFail();
    expect($journal->guru_id)->toBe($guru->id)->and($journal->bagikan_ke_ortu)->toBeFalse();
});

test('tanggal jurnal tidak boleh di masa depan', function () {
    $student = makeStudent();

    $this->actingAs(userWithRole('guru'))->post(route('bk.journals.store'), [
        'student_id' => $student->id, 'tanggal' => now()->addDay()->toDateString(), 'bidang' => 'sosial',
        'jenis_layanan' => 'konseling_kelompok', 'pertemuan_ke' => 1, 'keluhan' => 'x', 'status' => 'proses',
    ])->assertSessionHasErrors('tanggal');
});

test('membagikan jurnal ke orang tua wajib menyertakan ringkasan', function () {
    $student = makeStudent();

    $this->actingAs(userWithRole('guru'))->post(route('bk.journals.store'), [
        'student_id' => $student->id, 'tanggal' => now()->toDateString(), 'bidang' => 'belajar',
        'jenis_layanan' => 'konseling_individual', 'pertemuan_ke' => 1, 'keluhan' => 'x', 'status' => 'proses',
        'bagikan_ke_ortu' => '1', 'ringkasan_ortu' => '',
    ])->assertSessionHasErrors('ringkasan_ortu');
});

test('jurnal hanya dapat diubah penulisnya atau admin', function () {
    $penulis = userWithRole('guru');
    $journal = makeJournal(makeStudent(), $penulis);

    $this->actingAs(userWithRole('guru'))->get(route('bk.journals.edit', $journal))->assertForbidden();
    $this->actingAs(userWithRole('guru'))->delete(route('bk.journals.destroy', $journal))->assertForbidden();
    $this->actingAs($penulis)->get(route('bk.journals.edit', $journal))->assertOk();
    $this->actingAs(userWithRole('admin'))->get(route('bk.journals.edit', $journal))->assertOk();
});

// ---------- Portal Orang Tua: privasi ----------

test('orang tua hanya melihat anaknya dan ringkasan yang dibagikan', function () {
    $guru = userWithRole('guru');
    $ortu = userWithRole('ortu');
    $anak = makeStudent(['nama' => 'Anak Saya']);
    Guardian::create(['student_id' => $anak->id, 'hubungan' => 'ibu', 'nama' => 'Ibu', 'user_id' => $ortu->id]);

    makeJournal($anak, $guru, ['bagikan_ke_ortu' => true, 'ringkasan_ortu' => 'RINGKASAN-BOLEH-TAMPIL']);
    makeJournal($anak, $guru, ['bagikan_ke_ortu' => false, 'ringkasan_ortu' => 'RINGKASAN-PRIVAT']);
    // dibagikan tapi ringkasan kosong -> tidak boleh tampil
    makeJournal($anak, $guru, ['bagikan_ke_ortu' => true, 'ringkasan_ortu' => null]);

    $response = $this->actingAs($ortu)->get(route('ortu.children.show', $anak))->assertOk();

    $response->assertSee('Anak Saya')->assertSee('RINGKASAN-BOLEH-TAMPIL');
    $response->assertDontSee('RINGKASAN-PRIVAT');
    $response->assertDontSee('KELUHAN-RAHASIA')->assertDontSee('HASIL-RAHASIA')->assertDontSee('TINDAK-RAHASIA');
});

test('orang tua tidak bisa membuka data anak orang lain', function () {
    $ortu = userWithRole('ortu');
    $anakSendiri = makeStudent(['nama' => 'Anak Sendiri']);
    $anakOrangLain = makeStudent(['nama' => 'Anak Orang Lain', 'nis' => '9999']);
    Guardian::create(['student_id' => $anakSendiri->id, 'hubungan' => 'ayah', 'nama' => 'Ayah', 'user_id' => $ortu->id]);

    $this->actingAs($ortu)->get(route('ortu.children.show', $anakOrangLain))->assertForbidden();
    $this->actingAs($ortu)->get(route('ortu.dashboard'))->assertOk()
        ->assertSee('Anak Sendiri')->assertDontSee('Anak Orang Lain');
});

test('catatan khusus internal BK tidak tampil di portal orang tua', function () {
    $ortu = userWithRole('ortu');
    $anak = makeStudent();
    $anak->profile->update(['catatan_khusus' => 'CATATAN-INTERNAL', 'cita_cita' => 'Pilot']);
    Guardian::create(['student_id' => $anak->id, 'hubungan' => 'ibu', 'nama' => 'Ibu', 'user_id' => $ortu->id]);

    $this->actingAs($ortu)->get(route('ortu.children.show', $anak))
        ->assertOk()->assertSee('Pilot')->assertDontSee('CATATAN-INTERNAL');

    $this->actingAs(userWithRole('guru'))->get(route('bk.students.show', $anak))->assertSee('CATATAN-INTERNAL');
});

test('guru tidak boleh membuka portal orang tua', function () {
    $this->actingAs(userWithRole('guru'))->get(route('ortu.dashboard'))->assertForbidden();
});

// ---------- Pertemuan berulang: satu siswa, satu baris ----------

test('dashboard menampilkan satu baris per siswa walau sudah beberapa pertemuan', function () {
    $guru = userWithRole('guru');
    $a = makeStudent(['nama' => 'ALMIRA SATU', 'nis' => '1']);
    $b = makeStudent(['nama' => 'BIMA DUA', 'nis' => '2']);
    makeJournal($a, $guru, ['pertemuan_ke' => 1, 'tanggal' => now()->subDays(7)->toDateString()]);
    makeJournal($a, $guru, ['pertemuan_ke' => 2, 'tanggal' => now()->subDays(3)->toDateString()]);
    makeJournal($a, $guru, ['pertemuan_ke' => 3, 'tanggal' => now()->toDateString()]);
    makeJournal($b, $guru, ['tanggal' => now()->subDay()->toDateString()]);

    $html = $this->actingAs($guru)->get(route('guru.dashboard'))->assertOk()->getContent();

    expect(substr_count($html, 'ALMIRA SATU'))->toBe(1)
        ->and($html)->toContain('3 pertemuan')
        ->and($html)->toContain('1 pertemuan');
});

test('daftar jurnal mengelompokkan per siswa dan riwayat memuat semua pertemuan', function () {
    $guru = userWithRole('guru');
    $s = makeStudent(['nama' => 'CITRA TIGA']);
    makeJournal($s, $guru, ['pertemuan_ke' => 1]);
    makeJournal($s, $guru, ['pertemuan_ke' => 2]);

    $list = $this->actingAs($guru)->get(route('bk.journals.index'))->assertOk()->getContent();
    expect(substr_count($list, 'CITRA TIGA'))->toBe(1)->and($list)->toContain('2 pertemuan');

    $riwayat = $this->actingAs($guru)->get(route('bk.journals.index', ['student_id' => $s->id]))->assertOk()->getContent();
    expect($riwayat)->toContain('Ke-1')->and($riwayat)->toContain('Ke-2')->and($riwayat)->toContain('Tambah Pertemuan ke-3');
});

test('status di daftar jurnal mengikuti pertemuan terakhir siswa', function () {
    $guru = userWithRole('guru');
    $s = makeStudent(['nama' => 'DANU EMPAT']);
    makeJournal($s, $guru, ['pertemuan_ke' => 1, 'status' => 'proses']);
    makeJournal($s, $guru, ['pertemuan_ke' => 2, 'status' => 'selesai']);

    $this->actingAs($guru)->get(route('bk.journals.index', ['status' => 'proses']))
        ->assertOk()->assertDontSee('DANU EMPAT');
    $this->actingAs($guru)->get(route('bk.journals.index', ['status' => 'selesai']))
        ->assertOk()->assertSee('DANU EMPAT');
});

test('kasus dalam proses di dashboard menghitung siswa, bukan jumlah pertemuan', function () {
    $guru = userWithRole('guru');
    $s = makeStudent();
    makeJournal($s, $guru, ['pertemuan_ke' => 1, 'status' => 'proses']);
    makeJournal($s, $guru, ['pertemuan_ke' => 2, 'status' => 'proses']);

    expect(\App\Support\BkStats::dashboard()['kasusProses'])->toBe(1);
});

test('form pertemuan lanjutan terisi nomor berikutnya dan data pertemuan terakhir', function () {
    $guru = userWithRole('guru');
    $s = makeStudent();
    makeJournal($s, $guru, ['pertemuan_ke' => 1, 'bidang' => 'sosial', 'jenis_layanan' => 'konseling_kelompok', 'pendekatan_teknik' => 'CBT']);

    $html = $this->actingAs($guru)->get(route('bk.journals.create', ['student_id' => $s->id]))->assertOk()->getContent();

    expect($html)->toContain('name="pertemuan_ke" value="2"')
        ->and($html)->toContain('Tambah Pertemuan Konseling')
        ->and($html)->toContain('value="CBT"');
});

test('halaman masuk memakai tampilan BK Terpadu', function () {
    $this->get('/login')->assertOk()->assertSee('BK Terpadu')->assertSee('Kata Sandi')->assertDontSee('Forgot your password');
});
