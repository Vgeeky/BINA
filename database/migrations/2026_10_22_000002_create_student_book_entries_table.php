<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Satu baris = satu bagian buku (mis. 'psikis') untuk satu siswa.
        // Struktur isian ditentukan config/buku.php; data disimpan sebagai JSON.
        Schema::create('student_book_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('section', 40);
            $table->json('data');
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['student_id', 'section']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_book_entries');
    }
};
