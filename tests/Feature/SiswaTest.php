<?php

use App\Models\Materi;
use App\Models\MateriSoal;
use App\Models\Student;
use App\Models\User;
use App\Support\Asesmen;
use App\Support\AkunSiswa;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function siswaLogin(string $nisn = '0099887766', string $kelas = 'VII-A'): array
{
    $s = Student::create(['nama' => 'Siti Contoh', 'nisn' => $nisn, 'kelas' => $kelas, 'status' => 'aktif']);
    $sandi = AkunSiswa::buat($s);

    return [$s->fresh(), $sandi];
}

function jawabanPenuh(string $jenis, int $v = 3): array
{
    return collect(range(1, Asesmen::jumlahButir($jenis)))->mapWithKeys(fn ($i) => [$i => $v])->all();
}

it('login memakai NISN lalu dipaksa ganti sandi', function () {
    [$s, $sandi] = siswaLogin();

    $this->post('/login', ['email' => '0099887766', 'password' => $sandi])->assertRedirect(route('siswa.dashboard'));
    $this->get(route('siswa.dashboard'))->assertRedirect(route('sandi.edit'));
    $this->get(route('siswa.materi.index'))->assertRedirect(route('sandi.edit'));

    $this->put(route('sandi.update'), ['password_lama' => $sandi, 'password' => 'Baru12345', 'password_confirmation' => 'Baru12345'])
        ->assertRedirect(route('siswa.dashboard'));

    $this->get(route('siswa.dashboard'))->assertOk()->assertSee('Siti Contoh');
    expect($s->user->fresh()->must_change_password)->toBeFalse();
});

it('sandi salah atau sandi baru lemah ditolak', function () {
    [$s, $sandi] = siswaLogin();
    $this->post('/login', ['email' => '0099887766', 'password' => 'salah'])->assertSessionHasErrors('email');

    $this->actingAs($s->user)->put(route('sandi.update'), ['password_lama' => $sandi, 'password' => 'abc', 'password_confirmation' => 'abc'])
        ->assertSessionHasErrors('password');
});

it('perintah buat akun massal membuat akun, CSV, dan tidak menduplikasi', function () {
    Student::create(['nama' => 'A', 'nisn' => '1111111111', 'kelas' => 'VII-A', 'status' => 'aktif']);
    Student::create(['nama' => 'B', 'nisn' => '2222222222', 'kelas' => 'VII-B', 'status' => 'aktif']);
    Student::create(['nama' => 'Tanpa NISN', 'kelas' => 'VII-B', 'status' => 'aktif']);
    $out = sys_get_temp_dir() . '/akun-' . uniqid() . '.csv';

    $this->artisan('bk:buat-akun-siswa', ['--out' => $out])->assertSuccessful();

    expect(User::where('role', 'siswa')->count())->toBe(2)
        ->and(Student::whereNull('user_id')->count())->toBe(1);
    $csv = file_get_contents($out);
    expect($csv)->toContain('1111111111')->toContain('2222222222');
    unlink($out);

    $this->artisan('bk:buat-akun-siswa')->assertSuccessful();
    expect(User::where('role', 'siswa')->count())->toBe(2);
});

it('siswa hanya melihat datanya sendiri dan tidak bab internal', function () {
    [$s] = siswaLogin();
    $s->user->forceFill(['must_change_password' => false])->save();
    $s->profile()->create(['hobi' => 'Membaca', 'catatan_khusus' => 'RAHASIA INTERNAL BK']);
    $lain = Student::create(['nama' => 'Orang Lain', 'nisn' => '5555555555', 'kelas' => 'VII-A', 'status' => 'aktif']);

    $this->actingAs($s->user)->get(route('siswa.data'))
        ->assertOk()->assertSee('Siti Contoh')->assertSee('Membaca')
        ->assertDontSee('RAHASIA INTERNAL BK')->assertDontSee('Orang Lain');

    $this->actingAs($s->user)->get(route('bk.students.show', $lain))->assertForbidden();
    $this->actingAs($s->user)->get(route('bk.journals.index'))->assertForbidden();
    $this->actingAs($s->user)->get(route('foto.siswa', $lain))->assertForbidden();
});

it('siswa mengunggah foto yang tersimpan privat dan hanya bisa dilihat yang berhak', function () {
    Storage::fake('local');
    [$s] = siswaLogin();
    $s->user->forceFill(['must_change_password' => false])->save();
    $guru = User::factory()->create(['role' => 'guru']);
    $lain = User::factory()->create(['role' => 'siswa']);

    $this->actingAs($s->user)->post(route('siswa.foto.store'), ['foto' => UploadedFile::fake()->image('a.jpg', 300, 300)])
        ->assertSessionHasNoErrors();
    $path = $s->profile->fresh()->foto_path;
    Storage::disk('local')->assertExists($path);

    $this->actingAs($s->user)->get(route('foto.siswa', $s))->assertOk();
    $this->actingAs($guru)->get(route('foto.siswa', $s))->assertOk();
    $this->actingAs($lain)->get(route('foto.siswa', $s))->assertForbidden();
    auth()->logout();
    $this->get(route('foto.siswa', $s))->assertRedirect('/login');

    $this->actingAs($s->user)->post(route('siswa.foto.store'), ['foto' => UploadedFile::fake()->create('x.pdf', 10, 'application/pdf')])
        ->assertSessionHasErrors('foto');
    $this->actingAs($s->user)->post(route('siswa.foto.store'), ['foto' => UploadedFile::fake()->image('big.jpg')->size(5000)])
        ->assertSessionHasErrors('foto');

    $this->actingAs($s->user)->post(route('siswa.foto.store'), ['foto' => UploadedFile::fake()->image('b.png')]);
    Storage::disk('local')->assertMissing($path); // foto lama terhapus
});

it('asesmen dinilai benar untuk keempat instrumen', function () {
    // Peta Arah Minat: semua 1 kecuali butir Sosial = 5 => kode diawali S
    $ins = Asesmen::instrumen('minat');
    $j = jawabanPenuh('minat', 1);
    foreach ($ins['item'] as $i => $it) { if ($it[0] === 'S') { $j[$i + 1] = 5; } }
    $h = Asesmen::nilai('minat', $j);
    expect($h['skor']['S'])->toBe(20)->and(str_starts_with($h['ringkasan'], 'S'))->toBeTrue();

    // Area Potensi Cakap: 31 butir, skor per dimensi = jumlah nilai
    $m = Asesmen::nilai('potensi', jawabanPenuh('potensi', 2));
    expect(array_sum($m['skor']))->toBe(62)->and(Asesmen::jumlahButir('potensi'))->toBe(31);

    // Gaya Serap Belajar: pilihan 2 semua => Auditori
    $g = Asesmen::nilai('gaya', jawabanPenuh('gaya', 2));
    expect($g['skor']['A'])->toBe(15)->and($g['skor']['V'])->toBe(0)->and($g['ringkasan'])->toBe('Auditori');

    // Dinamika Interaksi: P = kata ke-1, K = kata ke-2 di tiap nomor
    $d = [];
    foreach (range(1, 12) as $i) { $d[$i] = ['p' => 1, 'k' => 2]; }
    $r = Asesmen::nilai('interaksi', $d);
    expect(array_sum($r['skor']['M']))->toBe(12)->and(array_sum($r['skor']['L']))->toBe(12);
    // nomor 1: kata ke-1 = Bersemangat (I), kata ke-2 = Puas (S)
    expect(Asesmen::instrumen('interaksi')['item'][0][0][1])->toBe('I');
});

it('validasi: P dan K tidak boleh sama, semua nomor wajib', function () {
    [, $galat] = Asesmen::periksa('interaksi', [1 => ['p' => 2, 'k' => 2]]);
    expect($galat)->toContain('tidak boleh sama');
    [, $galat] = Asesmen::periksa('gaya', [1 => 1]);
    expect($galat)->toContain('belum dijawab');
    [$ok, $galat] = Asesmen::periksa('gaya', jawabanPenuh('gaya', 3));
    expect($galat)->toBeNull()->and($ok)->toHaveCount(15);
});

it('siswa mengisi keempat asesmen, hasil tersimpan dan terlihat guru', function () {
    [$s] = siswaLogin();
    $s->user->forceFill(['must_change_password' => false])->save();
    $guru = User::factory()->create(['role' => 'guru']);

    $this->actingAs($s->user)->get(route('siswa.asesmen.show', 'minat'))->assertOk()->assertSee('Peta Arah Minat');
    $this->actingAs($s->user)->post(route('siswa.asesmen.store', 'minat'), ['jawaban' => array_slice(jawabanPenuh('minat'), 0, 10, true)])
        ->assertSessionHasErrors('jawaban');

    $penuh = [
        'minat' => jawabanPenuh('minat', 4),
        'potensi' => jawabanPenuh('potensi', 3),
        'gaya' => jawabanPenuh('gaya', 1),
        'interaksi' => collect(range(1, 12))->mapWithKeys(fn ($i) => [$i => ['p' => 3, 'k' => 4]])->all(),
    ];
    $kata = ['minat' => 'Kode minatmu', 'potensi' => 'Kecenderungan tertinggi', 'gaya' => 'Gaya belajar utamamu', 'interaksi' => 'paling menonjol'];

    foreach ($penuh as $jenis => $jawaban) {
        $this->actingAs($s->user)->get(route('siswa.asesmen.show', $jenis))->assertOk();
        $this->actingAs($s->user)->post(route('siswa.asesmen.store', $jenis), ['jawaban' => $jawaban])
            ->assertRedirect(route('siswa.asesmen.hasil', $jenis));
        $this->actingAs($s->user)->get(route('siswa.asesmen.hasil', $jenis))->assertOk()->assertSee($kata[$jenis]);
    }
    $this->actingAs($s->user)->get(route('siswa.asesmen.index'))->assertOk()->assertSee('Dinamika Interaksi');
    $this->actingAs($s->user)->get(route('siswa.asesmen.show', 'ngawur'))->assertNotFound();

    $this->actingAs($guru)->get(route('bk.students.show', $s))->assertOk()->assertSee('Gaya Serap Belajar')->assertSee('Area Potensi Cakap');
});

it('guru membuat materi dan soal; siswa hanya melihat yang terbit sesuai tingkat', function () {
    [$s] = siswaLogin('0011223344', 'VII-A');
    $s->user->forceFill(['must_change_password' => false])->save();
    $guru = User::factory()->create(['role' => 'guru']);

    $this->actingAs($guru)->post(route('bk.materi.store'), [
        'judul' => 'Mengelola Waktu Belajar', 'bidang' => 'belajar', 'tingkat' => 'VII', 'isi' => "Paragraf satu.\n\nParagraf dua.", 'status' => 'terbit',
    ])->assertSessionHasNoErrors();
    $materi = Materi::first();

    $this->post(route('bk.materi.soal.store', $materi), [
        'pertanyaan' => 'Apa langkah pertama membuat jadwal?', 'opsi' => ['Menunda', 'Mendata tugas', 'Tidur', 'Bermain'], 'jawaban_benar' => 1, 'penjelasan' => 'Data dulu.',
    ])->assertSessionHasNoErrors();
    $this->post(route('bk.materi.soal.store', $materi), ['pertanyaan' => 'x', 'opsi' => ['a', 'b'], 'jawaban_benar' => 1])->assertSessionHasErrors('opsi');

    Materi::create(['judul' => 'Draf Rahasia', 'bidang' => 'pribadi', 'isi' => 'x', 'status' => 'draf']);
    Materi::create(['judul' => 'Khusus Kelas IX', 'bidang' => 'karir', 'tingkat' => 'IX', 'isi' => 'x', 'status' => 'terbit']);

    $this->actingAs($s->user)->get(route('siswa.materi.index'))
        ->assertOk()->assertSee('Mengelola Waktu Belajar')->assertDontSee('Draf Rahasia')->assertDontSee('Khusus Kelas IX');
    $this->get(route('siswa.materi.show', Materi::where('judul', 'Draf Rahasia')->first()))->assertNotFound();
    $this->get(route('siswa.materi.show', $materi))->assertOk()->assertSee('Paragraf dua.')->assertSee('Mendata tugas');
    $this->get(route('siswa.dashboard'))->assertSee('Mengelola Waktu Belajar');

    // Siswa tidak boleh mengelola materi
    $this->post(route('bk.materi.store'), ['judul' => 'x'])->assertForbidden();
});

it('soal latihan dinilai dan hasil terbaik dipertahankan', function () {
    [$s] = siswaLogin();
    $s->user->forceFill(['must_change_password' => false])->save();
    $m = Materi::create(['judul' => 'M', 'bidang' => 'belajar', 'isi' => 'isi', 'status' => 'terbit']);
    $a = MateriSoal::create(['materi_id' => $m->id, 'pertanyaan' => 'A?', 'opsi' => ['1', '2', '3', '4'], 'jawaban_benar' => 0, 'urutan' => 1]);
    $b = MateriSoal::create(['materi_id' => $m->id, 'pertanyaan' => 'B?', 'opsi' => ['1', '2', '3', '4'], 'jawaban_benar' => 2, 'urutan' => 2]);

    $this->actingAs($s->user)->post(route('siswa.materi.kerjakan', $m), ['jawaban' => [$a->id => 0, $b->id => 2]])
        ->assertRedirect(route('siswa.materi.hasil', $m));
    $this->post(route('siswa.materi.kerjakan', $m), ['jawaban' => [$a->id => 3, $b->id => 3]]);

    $h = $s->materiHasils()->first();
    expect($h->nilai)->toBe(0)->and($h->nilai_terbaik)->toBe(100)->and($h->percobaan)->toBe(2);

    $this->post(route('siswa.materi.kerjakan', $m), ['jawaban' => [$a->id => 0]])->assertSessionHasErrors('jawaban');

    $guru = User::factory()->create(['role' => 'guru']);
    $this->actingAs($guru)->get(route('bk.materi.show', $m))->assertOk()->assertSee('Siti Contoh');
});

it('guru dapat membuat dan menyetel ulang akun siswa dari halaman siswa', function () {
    $guru = User::factory()->create(['role' => 'guru']);
    $s = Student::create(['nama' => 'Baru', 'nisn' => '7777777777', 'kelas' => 'VIII-A', 'status' => 'aktif']);

    $this->actingAs($guru)->post(route('bk.students.akun', $s))->assertSessionHas('sandi_baru');
    expect($s->fresh()->user)->not->toBeNull();
    $lama = $s->fresh()->user->password;
    $this->post(route('bk.students.akun', $s));
    expect($s->fresh()->user->password)->not->toBe($lama)->and(User::where('role', 'siswa')->count())->toBe(1);

    $this->get(route('bk.students.show', $s))->assertOk();
});

it('login NISN tanpa angka 0 di depan (akibat Excel) tetap berhasil', function () {
    [$s, $sandi] = siswaLogin('0114007128');

    $this->post('/login', ['email' => '114007128', 'password' => $sandi])->assertRedirect(route('siswa.dashboard'));
    expect(auth()->id())->toBe($s->user_id);
});

it('akun orang tua massal: dibuat dari data keluarga, login ortu+NISN, melihat anaknya saja', function () {
    $a = Student::create(['nama' => 'Anak A', 'nisn' => '0123456789', 'kelas' => 'VII-A', 'status' => 'aktif']);
    $a->guardians()->create(['hubungan' => 'ayah', 'nama' => 'Bapak A']);
    $a->guardians()->create(['hubungan' => 'ibu', 'nama' => 'Ibu A']);
    $b = Student::create(['nama' => 'Anak B', 'nisn' => '0987654321', 'kelas' => 'VII-A', 'status' => 'aktif']);
    Student::create(['nama' => 'Tanpa Ortu', 'nisn' => '0555555555', 'kelas' => 'VII-A', 'status' => 'aktif']);
    $out = sys_get_temp_dir() . '/ortu-' . uniqid() . '.csv';

    $this->artisan('bk:buat-akun-ortu', ['--out' => $out])->assertSuccessful();

    expect(User::where('role', 'ortu')->count())->toBe(1);
    $csv = file_get_contents($out);
    unlink($out);
    preg_match('/ortu0123456789;(\w{8})/', $csv, $m);
    expect($m)->not->toBeEmpty();

    // Akun terhubung ke ibu (bukan ayah), login memakai ortu + NISN (juga tanpa angka 0 di depan)
    expect($a->guardians()->where('hubungan', 'ibu')->first()->user_id)->not->toBeNull()
        ->and($a->guardians()->where('hubungan', 'ayah')->first()->user_id)->toBeNull();

    $this->post('/login', ['email' => 'ortu123456789', 'password' => $m[1]])->assertRedirect(route('ortu.dashboard'));
    $this->get(route('ortu.dashboard'))->assertRedirect(route('sandi.edit'));
    $this->put(route('sandi.update'), ['password_lama' => $m[1], 'password' => 'Baru12345', 'password_confirmation' => 'Baru12345'])
        ->assertRedirect(route('ortu.dashboard'));

    $this->get(route('ortu.dashboard'))->assertOk()->assertSee('Anak A')->assertDontSee('Anak B');
    $this->get(route('ortu.children.show', $b))->assertForbidden();

    // Dijalankan ulang tidak menduplikasi
    $this->artisan('bk:buat-akun-ortu')->assertSuccessful();
    expect(User::where('role', 'ortu')->count())->toBe(1);
});

it('guru dapat membuat akun orang tua dari halaman siswa', function () {
    $guru = User::factory()->create(['role' => 'guru']);
    $s = Student::create(['nama' => 'Anak C', 'nisn' => '0111111111', 'kelas' => 'VIII-A', 'status' => 'aktif']);

    $this->actingAs($guru)->post(route('bk.students.akun-ortu', $s))->assertSessionHas('error');
    $s->guardians()->create(['hubungan' => 'wali', 'nama' => 'Paman C']);
    $this->post(route('bk.students.akun-ortu', $s))->assertSessionHas('sandi_baru');
    $this->get(route('bk.students.show', $s))->assertOk()->assertSee('ortu0111111111');
    expect(User::where('role', 'ortu')->count())->toBe(1);
});

it('akun orang tua yang terhapus dibuat ulang; --ulang menyetel ulang semua sandi', function () {
    $a = Student::create(['nama' => 'Anak D', 'nisn' => '0222222222', 'kelas' => 'VII-A', 'status' => 'aktif']);
    $a->guardians()->create(['hubungan' => 'ibu', 'nama' => 'Ibu D']);
    $this->artisan('bk:buat-akun-ortu', ['--out' => sys_get_temp_dir() . '/o1-' . uniqid() . '.csv'])->assertSuccessful();

    User::where('role', 'ortu')->delete(); // akun dihapus (user_id di keluarga menjadi kosong)
    $this->artisan('bk:buat-akun-ortu', ['--out' => sys_get_temp_dir() . '/o2-' . uniqid() . '.csv'])->assertSuccessful();
    expect(User::where('role', 'ortu')->count())->toBe(1);

    $lama = User::where('role', 'ortu')->first()->password;
    $this->artisan('bk:buat-akun-ortu', ['--out' => sys_get_temp_dir() . '/o3-' . uniqid() . '.csv'])->assertSuccessful();
    expect(User::where('role', 'ortu')->first()->password)->toBe($lama); // tanpa --ulang tidak berubah

    $this->artisan('bk:buat-akun-ortu', ['--ulang' => true, '--out' => sys_get_temp_dir() . '/o4-' . uniqid() . '.csv'])->assertSuccessful();
    expect(User::where('role', 'ortu')->first()->password)->not->toBe($lama)->and(User::where('role', 'ortu')->count())->toBe(1);
});

it('guru melampirkan PDF/Word/Excel/PPT; siswa yang berhak dapat membukanya', function () {
    Storage::fake('local');
    [$s] = siswaLogin('0333333333', 'VII-A');
    $s->user->forceFill(['must_change_password' => false])->save();
    $guru = User::factory()->create(['role' => 'guru']);

    $this->actingAs($guru)->post(route('bk.materi.store'), [
        'judul' => 'Materi Berkas', 'bidang' => 'belajar', 'tingkat' => 'VII', 'isi' => 'isi', 'status' => 'terbit',
        'berkas' => [
            UploadedFile::fake()->create('panduan.pdf', 100, 'application/pdf'),
            UploadedFile::fake()->create('lembar.docx', 50),
            UploadedFile::fake()->create('data.xlsx', 50),
            UploadedFile::fake()->create('slide.pptx', 50),
        ],
    ])->assertSessionHasNoErrors();

    $m = Materi::first();
    expect($m->berkas)->toHaveCount(4);
    foreach ($m->berkas as $b) { Storage::disk('local')->assertExists($b->path); }

    $pdf = $m->berkas->firstWhere('ekstensi', 'pdf');
    $docx = $m->berkas->firstWhere('ekstensi', 'docx');
    $this->get(route('bk.materi.show', $m))->assertOk()->assertSee('panduan.pdf')->assertSee('slide.pptx');

    $this->actingAs($s->user)->get(route('siswa.materi.show', $m))->assertOk()->assertSee('lembar.docx');
    $this->get(route('materi.berkas', $pdf))->assertOk();
    $this->get(route('materi.berkas', $docx))->assertOk()->assertDownload('lembar.docx');
    $this->get(route('siswa.materi.index'))->assertSee('4 berkas');
});

it('berkas ditolak untuk draf, tingkat lain, orang tua, tamu; format berbahaya dan terlalu besar ditolak', function () {
    Storage::fake('local');
    [$s] = siswaLogin('0444444444', 'VII-A');
    $s->user->forceFill(['must_change_password' => false])->save();
    $guru = User::factory()->create(['role' => 'guru']);

    $mk = fn ($judul, $status, $tingkat) => tap(Materi::create(['judul' => $judul, 'bidang' => 'belajar', 'isi' => 'x', 'status' => $status, 'tingkat' => $tingkat]), function ($m) {
        Storage::disk('local')->put("materi/{$m->id}.pdf", 'x');
        $m->berkas()->create(['nama_asli' => 'a.pdf', 'path' => "materi/{$m->id}.pdf", 'ekstensi' => 'pdf', 'ukuran' => 1]);
    });
    $draf = $mk('Draf', 'draf', null)->berkas->first() ?? \App\Models\MateriBerkas::first();
    $b1 = \App\Models\MateriBerkas::where('materi_id', Materi::where('judul', 'Draf')->value('id'))->first();
    $b2 = \App\Models\MateriBerkas::where('materi_id', $mk('Kelas IX', 'terbit', 'IX')->id)->first();
    $b3 = \App\Models\MateriBerkas::where('materi_id', $mk('Terbuka', 'terbit', null)->id)->first();

    $this->actingAs($s->user);
    $this->get(route('materi.berkas', $b1))->assertForbidden();
    $this->get(route('materi.berkas', $b2))->assertForbidden();
    $this->get(route('materi.berkas', $b3))->assertOk();
    $this->delete(route('materi.berkas.hapus', $b3))->assertForbidden(); // siswa tidak boleh menghapus

    $ortu = User::factory()->create(['role' => 'ortu']);
    $this->actingAs($ortu)->get(route('materi.berkas', $b3))->assertForbidden();
    auth()->logout();
    $this->get(route('materi.berkas', $b3))->assertRedirect('/login');

    $payload = ['judul' => 'X', 'bidang' => 'belajar', 'isi' => 'x', 'status' => 'draf'];
    $this->actingAs($guru)->post(route('bk.materi.store'), $payload + ['berkas' => [UploadedFile::fake()->create('virus.php', 5)]])->assertSessionHasErrors('berkas.0');
    $this->post(route('bk.materi.store'), $payload + ['berkas' => [UploadedFile::fake()->create('virus.exe', 5)]])->assertSessionHasErrors('berkas.0');
    $this->post(route('bk.materi.store'), $payload + ['berkas' => [UploadedFile::fake()->create('besar.pdf', 11000, 'application/pdf')]])->assertSessionHasErrors('berkas.0');
});

it('menghapus berkas atau materi juga menghapus filenya dari penyimpanan', function () {
    Storage::fake('local');
    $guru = User::factory()->create(['role' => 'guru']);
    $this->actingAs($guru)->post(route('bk.materi.store'), [
        'judul' => 'H', 'bidang' => 'belajar', 'isi' => 'x', 'status' => 'terbit',
        'berkas' => [UploadedFile::fake()->create('a.pdf', 5, 'application/pdf'), UploadedFile::fake()->create('b.xlsx', 5)],
    ]);
    $m = Materi::first();
    [$a, $b] = [$m->berkas[0], $m->berkas[1]];

    $this->delete(route('materi.berkas.hapus', $a))->assertRedirect();
    Storage::disk('local')->assertMissing($a->path);
    Storage::disk('local')->assertExists($b->path);

    $this->delete(route('bk.materi.destroy', $m));
    Storage::disk('local')->assertMissing($b->path);
    expect(\App\Models\MateriBerkas::count())->toBe(0);
});

it('materi boleh hanya berisi berkas; tanpa isi dan tanpa berkas ditolak', function () {
    Storage::fake('local');
    $guru = User::factory()->create(['role' => 'guru']);
    $dasar = ['judul' => 'Hanya Berkas', 'bidang' => 'karir', 'status' => 'terbit'];

    $this->actingAs($guru)->post(route('bk.materi.store'), $dasar)->assertSessionHasErrors('berkas');
    expect(Materi::count())->toBe(0);

    $this->post(route('bk.materi.store'), $dasar + ['berkas' => [UploadedFile::fake()->create('a.pdf', 5, 'application/pdf')]])
        ->assertSessionHasNoErrors();
    $m = Materi::first();
    expect($m->isi)->toBe('')->and($m->berkas)->toHaveCount(1);

    [$s] = siswaLogin('0666666666', 'VII-A');
    $s->user->forceFill(['must_change_password' => false])->save();
    $this->actingAs($s->user)->get(route('siswa.materi.index'))->assertOk()->assertSee('Hanya Berkas')->assertSee('Buka untuk melihat berkas materi.');
    $this->get(route('siswa.materi.show', $m))->assertOk()->assertSee('a.pdf');

    // ubah materi tanpa menambah berkas baru tetap boleh (berkas lama masih ada)
    $this->actingAs($guru)->put(route('bk.materi.update', $m), array_merge($dasar, ['judul' => 'Judul Baru']))->assertSessionHasNoErrors();
    expect($m->fresh()->judul)->toBe('Judul Baru');
});

// ---------- Perkembangan setelah konseling ----------

function siswaAktif(string $nisn = '0777777777'): array
{
    [$s] = siswaLogin($nisn, 'VII-A');
    $s->user->forceFill(['must_change_password' => false])->save();

    return [$s, User::factory()->create(['role' => 'guru'])];
}

it('siswa belum konseling tidak bisa mengisi perkembangan', function () {
    [$s] = siswaAktif();

    $this->actingAs($s->user)->get(route('siswa.perkembangan.index'))->assertOk()->assertSee('Belum ada konseling');
    $this->post(route('siswa.perkembangan.store'), ['kondisi' => 3, 'perubahan' => 'tetap'])->assertSessionHasErrors('journal_id');
    expect(\App\Models\Perkembangan::count())->toBe(0);
});

it('siswa mengisi perkembangan; guru melihat di halaman siswa dan jurnal; isi jurnal tidak bocor ke siswa', function () {
    [$s, $guru] = siswaAktif();
    $j = makeJournal($s, $guru, ['pertemuan_ke' => 2]);

    $this->actingAs($s->user)->get(route('siswa.perkembangan.index'))
        ->assertOk()->assertSee('Pertemuan ke-2')->assertDontSee('KELUHAN-RAHASIA')->assertDontSee('HASIL-RAHASIA');

    $this->post(route('siswa.perkembangan.store'), [
        'journal_id' => $j->id, 'kondisi' => 4, 'perubahan' => 'membaik',
        'sudah_mencoba' => 'Belajar tiap malam', 'kendala' => 'Masih sulit fokus', 'ingin_bertemu' => 1,
    ])->assertRedirect(route('siswa.perkembangan.index'));

    $p = \App\Models\Perkembangan::first();
    expect($p->student_id)->toBe($s->id)->and($p->journal_id)->toBe($j->id)->and($p->ingin_bertemu)->toBeTrue();

    $this->get(route('siswa.perkembangan.index'))->assertSee('Belajar tiap malam')->assertSee('Menunggu dibaca guru BK');

    $this->actingAs($guru)->get(route('bk.students.show', $s))->assertOk()->assertSee('Belajar tiap malam')->assertSee('Ingin bertemu lagi');
    $this->get(route('bk.journals.show', $j))->assertOk()->assertSee('Masih sulit fokus');
});

it('validasi perkembangan: pertemuan milik siswa lain ditolak, nilai di luar batas ditolak', function () {
    [$s, $guru] = siswaAktif();
    [$lain] = siswaLogin('0888888888', 'VII-B');
    $mine = makeJournal($s, $guru);
    $theirs = makeJournal($lain, $guru);

    $this->actingAs($s->user);
    $this->post(route('siswa.perkembangan.store'), ['journal_id' => $theirs->id, 'kondisi' => 3, 'perubahan' => 'tetap'])->assertSessionHasErrors('journal_id');
    $this->post(route('siswa.perkembangan.store'), ['journal_id' => $mine->id, 'kondisi' => 9, 'perubahan' => 'tetap'])->assertSessionHasErrors('kondisi');
    $this->post(route('siswa.perkembangan.store'), ['journal_id' => $mine->id, 'kondisi' => 3, 'perubahan' => 'ngawur'])->assertSessionHasErrors('perubahan');
    $this->post(route('siswa.perkembangan.store'), ['journal_id' => $mine->id])->assertSessionHasErrors(['kondisi', 'perubahan']);
    expect(\App\Models\Perkembangan::count())->toBe(0);
});

it('catatan yang perlu perhatian muncul di dashboard guru sampai ditinjau, dan balasan terlihat siswa', function () {
    [$s, $guru] = siswaAktif();
    $j = makeJournal($s, $guru);
    $this->actingAs($s->user)->post(route('siswa.perkembangan.store'), ['journal_id' => $j->id, 'kondisi' => 2, 'perubahan' => 'memburuk']);
    $aman = $s->perkembangan()->create(['journal_id' => $j->id, 'kondisi' => 5, 'perubahan' => 'membaik', 'ingin_bertemu' => false]);

    expect(\App\Models\Perkembangan::perluPerhatian()->count())->toBe(1);

    $this->actingAs($guru)->get(route('guru.dashboard'))->assertOk()->assertSee('Perlu Ditinjau');
    $this->get(route('bk.perkembangan.index'))->assertOk()->assertSee('Siti Contoh');

    $p = \App\Models\Perkembangan::where('perubahan', 'memburuk')->first();
    $this->put(route('bk.perkembangan.tinjau', $p), ['tanggapan' => 'Ayo ngobrol Senin ya'])->assertSessionHasNoErrors();
    expect(\App\Models\Perkembangan::perluPerhatian()->count())->toBe(0)->and($p->fresh()->ditinjau_oleh)->toBe($guru->id);

    $this->actingAs($s->user)->get(route('siswa.perkembangan.index'))->assertSee('Ayo ngobrol Senin ya');
});

it('perkembangan tertutup bagi orang tua dan siswa tidak bisa membuka halaman guru', function () {
    [$s, $guru] = siswaAktif();
    $s->perkembangan()->create(['journal_id' => makeJournal($s, $guru)->id, 'kondisi' => 3, 'perubahan' => 'tetap']);
    $p = \App\Models\Perkembangan::first();
    $ortu = User::factory()->create(['role' => 'ortu']);

    $this->actingAs($ortu)->get(route('bk.perkembangan.index'))->assertForbidden();
    $this->get(route('siswa.perkembangan.index'))->assertForbidden();
    $this->actingAs($s->user)->get(route('bk.perkembangan.index'))->assertForbidden();
    $this->put(route('bk.perkembangan.tinjau', $p), ['tanggapan' => 'x'])->assertForbidden();
});

it('tren perkembangan dihitung dari dua catatan terakhir', function () {
    $mk = fn ($k) => new \App\Models\Perkembangan(['kondisi' => $k]);
    expect(\App\Models\Perkembangan::tren(collect([$mk(2)]))[1])->toBe('secondary')
        ->and(\App\Models\Perkembangan::tren(collect([$mk(2), $mk(4)]))[1])->toBe('success')
        ->and(\App\Models\Perkembangan::tren(collect([$mk(4), $mk(2)]))[1])->toBe('danger')
        ->and(\App\Models\Perkembangan::tren(collect([$mk(3), $mk(3)]))[0])->toBe('Stabil');
});
