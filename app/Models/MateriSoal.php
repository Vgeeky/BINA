<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MateriSoal extends Model
{
    protected $fillable = ['materi_id', 'pertanyaan', 'opsi', 'jawaban_benar', 'penjelasan', 'urutan'];

    protected function casts(): array
    {
        return ['opsi' => 'array', 'jawaban_benar' => 'integer'];
    }

    public function materi(): BelongsTo
    {
        return $this->belongsTo(Materi::class);
    }
}
