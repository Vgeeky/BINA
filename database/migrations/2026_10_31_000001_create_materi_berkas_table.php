<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Lampiran berkas (PDF, Word, Excel, PowerPoint) pada materi bimbingan. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materi_berkas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('materi_id')->constrained()->cascadeOnDelete();
            $table->string('nama_asli');
            $table->string('path');
            $table->string('ekstensi', 10);
            $table->unsignedBigInteger('ukuran');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materi_berkas');
    }
};
