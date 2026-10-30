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
    $this->get(route('siswa.dashboard'))->assertRedirect(route('siswa.sandi.edit'));
    $this->get(route('siswa.materi.index'))->assertRedirect(route('siswa.sandi.edit'));

    $this->put(route('siswa.sandi.update'), ['password_lama' => $sandi, 'password' => 'Baru12345', 'password_confirmation' => 'Baru12345'])
        ->assertRedirect(route('siswa.dashboard'));

    $this->get(route('siswa.dashboard'))->assertOk()->assertSee('Siti Contoh');
    expect($s->user->fresh()->must_change_password)->toBeFalse();
});

it('sandi salah atau sandi baru lemah ditolak', function () {
    [$s, $sandi] = siswaLogin();
    $this->post('/login', ['email' => '0099887766', 'password' => 'salah'])->assertSessionHasErrors('email');

    $this->actingAs($s->user)->put(route('siswa.sandi.update'), ['password_lama' => $sandi, 'password' => 'abc', 'password_confirmation' => 'abc'])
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

it('asesmen dinilai benar: kode Holland, kecerdasan majemuk, dan butir terbalik', function () {
    // Karir: semua jawaban 1 kecuali kelompok S (butir 16-20) = 4 => kode diawali S
    $j = jawabanPenuh('karir', 1);
    foreach (range(16, 20) as $i) { $j[$i] = 4; }
    $h = Asesmen::nilai('karir', $j);
    expect($h['skor']['S'])->toBe(20)->and($h['skor']['R'])->toBe(5)->and(str_starts_with($h['ringkasan'], 'S'))->toBeTrue();

    // Kepribadian: butir terbalik dibalik (jawab 4 semua => butir R menjadi 1)
    $k = Asesmen::nilai('kepribadian', jawabanPenuh('kepribadian', 4));
    expect($k['skor']['O'])->toBe(13)->and($k['skor']['E'])->toBe(13)->and($k['skor']['A'])->toBe(13);

    // Majemuk: 8 dimensi x 4 butir
    $m = Asesmen::nilai('majemuk', jawabanPenuh('majemuk', 2));
    expect(array_sum($m['skor']))->toBe(64)->and(Asesmen::jumlahButir('majemuk'))->toBe(32);
});

it('siswa mengisi asesmen, hasil tersimpan dan terlihat guru', function () {
    [$s] = siswaLogin();
    $s->user->forceFill(['must_change_password' => false])->save();
    $guru = User::factory()->create(['role' => 'guru']);

    $this->actingAs($s->user)->get(route('siswa.asesmen.show', 'karir'))->assertOk()->assertSee('Asesmen Karir');
    $this->actingAs($s->user)->post(route('siswa.asesmen.store', 'karir'), ['jawaban' => array_slice(jawabanPenuh('karir'), 0, 10, true)])
        ->assertSessionHasErrors('jawaban');

    $this->actingAs($s->user)->post(route('siswa.asesmen.store', 'karir'), ['jawaban' => jawabanPenuh('karir')])
        ->assertRedirect(route('siswa.asesmen.hasil', 'karir'));
    $this->actingAs($s->user)->get(route('siswa.asesmen.hasil', 'karir'))->assertOk()->assertSee('Kode minatmu');
    $this->actingAs($s->user)->get(route('siswa.asesmen.show', 'ngawur'))->assertNotFound();

    $this->actingAs($guru)->get(route('bk.students.show', $s))->assertOk()->assertSee('Asesmen Karir');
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
