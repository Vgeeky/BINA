<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\AnswerController;
use App\Http\Controllers\Admin\ResultController;
use App\Http\Controllers\Guru\GuruController;
use App\Http\Controllers\Siswa\SiswaController;
use App\Http\Controllers\Bk\StudentController;
use App\Http\Controllers\Bk\StudentProfileController;
use App\Http\Controllers\Bk\GuardianController;
use App\Http\Controllers\Bk\JournalController;
use App\Http\Controllers\Bk\BukuController;
use App\Http\Controllers\Ortu\PortalController;
use App\Http\Controllers\Bk\MateriController as BkMateriController;
use App\Http\Controllers\Bk\SoalController;
use App\Http\Controllers\Bk\AkunSiswaController;
use App\Http\Controllers\FotoSiswaController;
use App\Http\Controllers\BerkasMateriController;
use App\Http\Controllers\Siswa\AsesmenController;
use App\Http\Controllers\Siswa\PerkembanganController as SiswaPerkembanganController;
use App\Http\Controllers\Bk\PerkembanganController as BkPerkembanganController;
use App\Http\Controllers\Siswa\MateriController as SiswaMateriController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 🔹 Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// ==================================================
// 🔹 AUTH ROUTES (Breeze default)
// ==================================================
require __DIR__ . '/auth.php';

// ==================================================
// 🔹 ROUTE PROFIL (Default Breeze)
// ==================================================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==================================================
// 🔹 ROUTE DASHBOARD UTAMA (Redirect by Role)
// ==================================================
Route::middleware('auth')->get('/dashboard', function () {
    return redirect()->route(Auth::user()->dashboardRoute());
})->name('dashboard');

// ==================================================
// 🧑‍💼 ADMIN (SB-ADMIN 2 Layout)
// ==================================================
Route::middleware(['auth', 'role:admin'])
    ->prefix('dashboard/admin')           // URL: /dashboard/admin
    ->name('admin.')                      // Nama route: admin.*
    ->group(function () {

        // 🔹 Dashboard utama admin
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

        // 🔹 CRUD Users
        Route::resource('users', UserController::class);

        // 🔹 CRUD Questions
        Route::resource('questions', QuestionController::class);

        // 🔹 CRUD Answers
        Route::resource('answers', AnswerController::class);
        Route::get('answers/{answer}/delete', [AnswerController::class, 'delete'])->name('answers.delete');

        // 🔹 CRUD Results (Hasil Tes)
        Route::resource('results', ResultController::class);
        Route::get('results/{result}/delete', [ResultController::class, 'delete'])->name('results.delete');

    });

// ==================================================
// 🧑‍🏫 GURU
// ==================================================
Route::middleware(['auth', 'role:guru'])
    ->prefix('dashboard/guru')
    ->name('guru.')
    ->group(function () {
        Route::get('/', [GuruController::class, 'dashboard'])->name('dashboard');
    });

// ==================================================
// 📘 BK TERPADU — Buku Himpunan Data & Jurnal Konseling
//    (admin dan guru BK)
// ==================================================
Route::middleware(['auth', 'role:admin,guru'])
    ->prefix('dashboard/bk')
    ->name('bk.')
    ->group(function () {

        // Buku Himpunan Data Pribadi Siswa
        Route::resource('students', StudentController::class);
        Route::get('students/{student}/cetak', [StudentController::class, 'print'])->name('students.print');
        Route::get('students/{student}/profil', [StudentProfileController::class, 'edit'])->name('students.profile.edit');
        Route::put('students/{student}/profil', [StudentProfileController::class, 'update'])->name('students.profile.update');
        Route::get('students/{student}/keluarga', [GuardianController::class, 'edit'])->name('students.family.edit');
        Route::put('students/{student}/keluarga', [GuardianController::class, 'update'])->name('students.family.update');

        // Bagian lain Buku Himpunan Data per bab (config/buku.php)
        Route::get('students/{student}/buku/{bab}', [BukuController::class, 'edit'])
            ->whereIn('bab', array_keys(config('buku.bab')))->name('students.buku.edit');
        Route::put('students/{student}/buku/{bab}', [BukuController::class, 'update'])
            ->whereIn('bab', array_keys(config('buku.bab')))->name('students.buku.update');

        // Jurnal Konseling
        Route::resource('journals', JournalController::class);

        // Akun login siswa (buat / setel ulang sandi)
        Route::post('students/{student}/akun', [AkunSiswaController::class, 'store'])->name('students.akun');
        Route::post('students/{student}/akun-ortu', [AkunSiswaController::class, 'ortu'])->name('students.akun-ortu');

        // Perkembangan siswa setelah konseling (diisi siswa, ditinjau guru BK)
        Route::get('perkembangan', [BkPerkembanganController::class, 'index'])->name('perkembangan.index');
        Route::put('perkembangan/{perkembangan}/tinjau', [BkPerkembanganController::class, 'tinjau'])->name('perkembangan.tinjau');

        // Materi bimbingan + soal latihan (tampil di halaman siswa bila berstatus terbit)
        Route::resource('materi', BkMateriController::class)->parameters(['materi' => 'materi']);
        Route::post('materi/{materi}/soal', [SoalController::class, 'store'])->name('materi.soal.store');
        Route::get('soal/{soal}/edit', [SoalController::class, 'edit'])->name('soal.edit');
        Route::put('soal/{soal}', [SoalController::class, 'update'])->name('soal.update');
        Route::delete('soal/{soal}', [SoalController::class, 'destroy'])->name('soal.destroy');
    });

// ==================================================
// 👪 PORTAL ORANG TUA
// ==================================================
Route::middleware(['auth', 'role:ortu'])
    ->prefix('dashboard/ortu')
    ->name('ortu.')
    ->group(function () {
        Route::get('/', [PortalController::class, 'dashboard'])->name('dashboard');
        Route::get('anak/{student}', [PortalController::class, 'show'])->name('children.show');
    });

// ==================================================
// 👩‍🎓 SISWA
// ==================================================
Route::middleware(['auth', 'role:siswa'])
    ->prefix('dashboard/siswa')
    ->name('siswa.')
    ->group(function () {
        Route::get('/', [SiswaController::class, 'dashboard'])->name('dashboard');

        // Data pribadi (hanya-baca) + foto
        Route::get('data', [SiswaController::class, 'data'])->name('data');
        Route::post('foto', [SiswaController::class, 'simpanFoto'])->name('foto.store');
        Route::delete('foto', [SiswaController::class, 'hapusFoto'])->name('foto.destroy');

        // Perkembangan setelah konseling
        Route::get('perkembangan', [SiswaPerkembanganController::class, 'index'])->name('perkembangan.index');
        Route::post('perkembangan', [SiswaPerkembanganController::class, 'store'])->name('perkembangan.store');

        // Asesmen: karir, majemuk, kepribadian
        Route::get('asesmen', [AsesmenController::class, 'index'])->name('asesmen.index');
        Route::get('asesmen/{jenis}', [AsesmenController::class, 'show'])->name('asesmen.show');
        Route::post('asesmen/{jenis}', [AsesmenController::class, 'store'])->name('asesmen.store');
        Route::get('asesmen/{jenis}/hasil', [AsesmenController::class, 'hasil'])->name('asesmen.hasil');

        // Materi bimbingan + soal latihan
        Route::get('materi', [SiswaMateriController::class, 'index'])->name('materi.index');
        Route::get('materi/{materi}', [SiswaMateriController::class, 'show'])->name('materi.show');
        Route::post('materi/{materi}', [SiswaMateriController::class, 'kerjakan'])->name('materi.kerjakan');
        Route::get('materi/{materi}/hasil', [SiswaMateriController::class, 'hasil'])->name('materi.hasil');
    });

// Ganti sandi akun siswa / orang tua (wajib saat pertama kali masuk)
Route::middleware('auth')->group(function () {
    Route::get('ganti-sandi', [SiswaController::class, 'sandiEdit'])->name('sandi.edit');
    Route::put('ganti-sandi', [SiswaController::class, 'sandiUpdate'])->name('sandi.update');
});

// Lampiran materi (privat, diperiksa per peran)
Route::middleware('auth')->get('berkas-materi/{berkas}', [BerkasMateriController::class, 'unduh'])->name('materi.berkas');
Route::middleware(['auth', 'role:admin,guru'])->delete('berkas-materi/{berkas}', [BerkasMateriController::class, 'hapus'])->name('materi.berkas.hapus');

// Foto siswa (privat, diperiksa per peran)
Route::middleware('auth')->get('foto-siswa/{student}', [FotoSiswaController::class, 'show'])->name('foto.siswa');
