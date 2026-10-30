<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Role 'ortu' ditambahkan. Kolom enum diganti string supaya role baru
        // tidak perlu migrasi lagi; validasi role dilakukan di aplikasi.
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('siswa')->change();
        });

        // Siswa kini adalah data sendiri (satu sekolah bisa ratusan siswa),
        // akun login siswa bersifat opsional -> user_id boleh kosong.
        Schema::table('students', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
            $table->string('nama')->nullable()->after('user_id');
            $table->string('nisn', 20)->nullable()->unique()->after('nis');
            $table->string('tahun_masuk', 9)->nullable()->after('kelas'); // contoh: 2025/2026
            $table->string('status', 20)->default('aktif')->after('tahun_masuk');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropUnique(['nisn']);
            $table->dropColumn(['nama', 'nisn', 'tahun_masuk', 'status']);
        });
    }
};
