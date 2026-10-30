<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MateriHasil extends Model
{
    protected $fillable = ['materi_id', 'student_id', 'benar', 'total', 'nilai', 'nilai_terbaik', 'percobaan', 'jawaban'];

    protected function casts(): array
    {
        return ['jawaban' => 'array'];
    }

    public function materi(): BelongsTo
    {
        return $this->belongsTo(Materi::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
