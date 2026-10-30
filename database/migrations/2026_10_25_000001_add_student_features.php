<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sisi siswa: akun wajib ganti sandi, foto, asesmen, materi bimbingan + soal.
 * (Tabel questions/answers/results lama dibiarkan; tidak dipakai di sini.)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('must_change_password')->default(false)->after('password');
        });

        Schema::table('student_profiles', function (Blueprint $table) {
            $table->string('foto_path')->nullable();
        });

        Schema::create('asesmen_hasils', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('jenis', 20);           // karir | majemuk | kepribadian
            $table->json('jawaban');               // [no_item => 1..4]
            $table->json('skor');                  // [kode => skor]
            $table->string('ringkasan')->nullable(); // mis. kode Holland "SAI"
            $table->timestamps();
            $table->index(['student_id', 'jenis']);
        });

        Schema::create('materis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guru_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('judul');
            $table->string('bidang', 20)->default('pribadi');
            $table->string('tingkat', 10)->nullable();   // VII | VIII | IX | null = semua
            $table->text('ringkasan')->nullable();
            $table->longText('isi');
            $table->string('status', 10)->default('draf'); // draf | terbit
            $table->timestamps();
        });

        Schema::create('materi_soals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('materi_id')->constrained()->cascadeOnDelete();
            $table->text('pertanyaan');
            $table->json('opsi');                    // 4 teks pilihan
            $table->unsignedTinyInteger('jawaban_benar'); // 0..3
            $table->text('penjelasan')->nullable();
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });

        Schema::create('materi_hasils', function (Blueprint $table) {
            $table->id();
            $table->foreignId('materi_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('benar');
            $table->unsignedSmallInteger('total');
            $table->unsignedTinyInteger('nilai');    // 0..100 (percobaan terakhir)
            $table->unsignedTinyInteger('nilai_terbaik');
            $table->unsignedSmallInteger('percobaan')->default(1);
            $table->json('jawaban');                 // [soal_id => indeks]
            $table->timestamps();
            $table->unique(['materi_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materi_hasils');
        Schema::dropIfExists('materi_soals');
        Schema::dropIfExists('materis');
        Schema::dropIfExists('asesmen_hasils');
        Schema::table('student_profiles', fn (Blueprint $t) => $t->dropColumn('foto_path'));
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('must_change_password'));
    }
};
