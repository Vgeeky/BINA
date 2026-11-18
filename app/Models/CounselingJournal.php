<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CounselingJournal extends Model
{
    protected $fillable = [
        'student_id', 'guru_id', 'tanggal', 'bidang', 'jenis_layanan',
        'pertemuan_ke', 'durasi_menit', 'keluhan', 'pendekatan_teknik',
        'hasil', 'tindak_lanjut', 'status', 'bagikan_ke_ortu', 'ringkasan_ortu',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'bagikan_ke_ortu' => 'boolean',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function perkembangan(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Perkembangan::class, 'journal_id');
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    /** Hanya jurnal yang disetujui guru BK untuk dilihat orang tua. */
    public function scopeSharedWithParents($query)
    {
        return $query->where('bagikan_ke_ortu', true)
                     ->whereNotNull('ringkasan_ortu');
    }

    public function getBidangLabelAttribute(): string
    {
        return config("bk.bidang.{$this->bidang}", $this->bidang);
    }

    public function getLayananLabelAttribute(): string
    {
        return config("bk.layanan.{$this->jenis_layanan}", $this->jenis_layanan);
    }

    public function getStatusLabelAttribute(): string
    {
        return config("bk.status_jurnal.{$this->status}", $this->status);
    }
}
