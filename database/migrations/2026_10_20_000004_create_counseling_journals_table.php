<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Jurnal Konseling. Field keluhan/hasil/tindak_lanjut bersifat rahasia
 * (hanya guru BK dan admin). Orang tua hanya melihat ringkasan_ortu, dan
 * hanya jika guru BK menyetujui lewat bagikan_ke_ortu.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('counseling_journals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('guru_id')->nullable()->constrained('users')->nullOnDelete();

            $table->date('tanggal');
            $table->string('bidang', 20);          // pribadi / sosial / belajar / karir
            $table->string('jenis_layanan', 30);   // lihat config/bk.php
            $table->unsignedSmallInteger('pertemuan_ke')->default(1);
            $table->unsignedSmallInteger('durasi_menit')->nullable();

            $table->text('keluhan');               // gejala / keluhan / topik
            $table->string('pendekatan_teknik')->nullable();
            $table->text('hasil')->nullable();
            $table->text('tindak_lanjut')->nullable();
            $table->string('status', 20)->default('proses');

            $table->boolean('bagikan_ke_ortu')->default(false);
            $table->text('ringkasan_ortu')->nullable();

            $table->timestamps();

            $table->index(['student_id', 'tanggal']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('counseling_journals');
    }
};
