<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Buku Himpunan Data Pribadi Siswa (digital).
 * Satu siswa = satu profil. Bagian keluarga ada di tabel guardians.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->unique()->constrained('students')->cascadeOnDelete();

            // A. Identitas diri
            $table->string('nama_panggilan', 60)->nullable();
            $table->string('jenis_kelamin', 1)->nullable(); // L / P
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('agama', 20)->nullable();
            $table->string('kewarganegaraan', 30)->default('WNI');
            $table->unsignedTinyInteger('anak_ke')->nullable();
            $table->unsignedTinyInteger('jumlah_saudara')->nullable();
            $table->string('bahasa_sehari_hari', 50)->nullable();
            $table->text('alamat')->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->string('tinggal_dengan', 50)->nullable();
            $table->string('jarak_ke_sekolah', 50)->nullable();
            $table->string('transportasi', 50)->nullable();
            $table->string('sekolah_asal', 150)->nullable();

            // B. Kesehatan
            $table->unsignedSmallInteger('tinggi_badan')->nullable(); // cm
            $table->unsignedSmallInteger('berat_badan')->nullable();  // kg
            $table->string('golongan_darah', 3)->nullable();
            $table->text('riwayat_penyakit')->nullable();
            $table->text('kelainan_jasmani')->nullable();

            // C. Perkembangan, minat, dan prestasi
            $table->string('hobi')->nullable();
            $table->string('cita_cita')->nullable();
            $table->text('bakat_minat')->nullable();
            $table->text('prestasi')->nullable();
            $table->text('catatan_khusus')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_profiles');
    }
};
