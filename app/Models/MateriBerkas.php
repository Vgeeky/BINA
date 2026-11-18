<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MateriBerkas extends Model
{
    protected $table = 'materi_berkas';

    protected $fillable = ['materi_id', 'nama_asli', 'path', 'ekstensi', 'ukuran'];

    public const EKSTENSI = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'];

    public function materi(): BelongsTo
    {
        return $this->belongsTo(Materi::class);
    }

    /** [ikon FontAwesome, warna] sesuai jenis berkas. */
    public function getIkonAttribute(): array
    {
        return match ($this->ekstensi) {
            'pdf' => ['fa-file-pdf', 'danger'],
            'doc', 'docx' => ['fa-file-word', 'primary'],
            'xls', 'xlsx' => ['fa-file-excel', 'success'],
            default => ['fa-file-powerpoint', 'warning'],
        };
    }

    public function getUkuranLabelAttribute(): string
    {
        return $this->ukuran >= 1048576
            ? number_format($this->ukuran / 1048576, 1, ',', '.') . ' MB'
            : max(1, (int) round($this->ukuran / 1024)) . ' KB';
    }
}
