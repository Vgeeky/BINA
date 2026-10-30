<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AsesmenHasil extends Model
{
    protected $fillable = ['student_id', 'jenis', 'jawaban', 'skor', 'ringkasan'];

    protected function casts(): array
    {
        return ['jawaban' => 'array', 'skor' => 'array'];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
