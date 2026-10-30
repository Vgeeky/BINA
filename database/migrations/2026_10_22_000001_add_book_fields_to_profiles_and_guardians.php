<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Halaman "Data Bimbingan Pribadi" hlm. 1: butir yang belum ada di tabel awal.
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->string('suku_bangsa', 50)->nullable()->after('agama');
            $table->string('kode_pos', 10)->nullable()->after('alamat');
            $table->string('telepon_rumah', 20)->nullable()->after('kode_pos');
            $table->text('pindah_alamat')->nullable()->after('telepon_rumah');
            $table->string('alasan_tidak_tinggal_ortu', 500)->nullable()->after('tinggal_dengan');
            $table->unsignedTinyInteger('jumlah_anggota_serumah')->nullable()->after('jumlah_saudara');
            $table->string('status_rumah', 50)->nullable()->after('jumlah_anggota_serumah');
        });

        // Halaman "Identitas Orang Tua/Wali" hlm. 2.
        Schema::table('guardians', function (Blueprint $table) {
            $table->string('tempat_tanggal_lahir', 150)->nullable()->after('nama');
            $table->string('kode_pos', 10)->nullable()->after('alamat');
            $table->string('jabatan', 100)->nullable()->after('pekerjaan');
            $table->text('alamat_kantor')->nullable()->after('jabatan');
            $table->string('telepon_kantor', 20)->nullable()->after('alamat_kantor');
        });
    }

    public function down(): void
    {
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->dropColumn(['suku_bangsa', 'kode_pos', 'telepon_rumah', 'pindah_alamat',
                'alasan_tidak_tinggal_ortu', 'jumlah_anggota_serumah', 'status_rumah']);
        });
        Schema::table('guardians', function (Blueprint $table) {
            $table->dropColumn(['tempat_tanggal_lahir', 'kode_pos', 'jabatan', 'alamat_kantor', 'telepon_kantor']);
        });
    }
};
