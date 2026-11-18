<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Catatan perkembangan yang diisi siswa sendiri setelah konseling (follow-up). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perkembangan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('journal_id')->nullable()->constrained('counseling_journals')->nullOnDelete();
            $table->unsignedTinyInteger('kondisi');          // 1 (sangat buruk) .. 5 (sangat baik)
            $table->string('perubahan', 10);                 // membaik | tetap | memburuk
            $table->text('sudah_mencoba')->nullable();
            $table->text('kendala')->nullable();
            $table->boolean('ingin_bertemu')->default(false);
            $table->text('tanggapan')->nullable();           // balasan guru BK (terlihat siswa)
            $table->timestamp('ditinjau_at')->nullable();
            $table->foreignId('ditinjau_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['student_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perkembangan');
    }
};
