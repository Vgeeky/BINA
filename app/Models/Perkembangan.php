<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

class Perkembangan extends Model
{
    protected $table = 'perkembangan';

    protected $fillable = [
        'student_id', 'journal_id', 'kondisi', 'perubahan', 'sudah_mencoba', 'kendala',
        'ingin_bertemu', 'tanggapan', 'ditinjau_at', 'ditinjau_oleh',
    ];

    public const PERUBAHAN = [
        'membaik' => 'Membaik',
        'tetap' => 'Sama saja',
        'memburuk' => 'Memburuk',
    ];

    public const KONDISI = [
        1 => 'Sangat buruk', 2 => 'Kurang baik', 3 => 'Biasa saja', 4 => 'Baik', 5 => 'Sangat baik',
    ];

    protected function casts(): array
    {
        return ['ingin_bertemu' => 'boolean', 'ditinjau_at' => 'datetime'];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function journal(): BelongsTo
    {
        return $this->belongsTo(CounselingJournal::class, 'journal_id');
    }

    public function peninjau(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditinjau_oleh');
    }

    /** Belum ditinjau guru, dan siswa menandai memburuk / ingin bertemu / kondisi rendah. */
    public function scopePerluPerhatian($query)
    {
        return $query->whereNull('ditinjau_at')->where(function ($q) {
            $q->where('perubahan', 'memburuk')->orWhere('ingin_bertemu', true)->orWhere('kondisi', '<=', 2);
        });
    }

    public function getPerluPerhatianAttribute(): bool
    {
        return $this->ditinjau_at === null
            && ($this->perubahan === 'memburuk' || $this->ingin_bertemu || $this->kondisi <= 2);
    }

    public function getPerubahanLabelAttribute(): string
    {
        return self::PERUBAHAN[$this->perubahan] ?? $this->perubahan;
    }

    public function getKondisiLabelAttribute(): string
    {
        return self::KONDISI[$this->kondisi] ?? (string) $this->kondisi;
    }

    /** Warna badge Bootstrap untuk perubahan. */
    public function getWarnaAttribute(): string
    {
        return ['membaik' => 'success', 'tetap' => 'secondary', 'memburuk' => 'danger'][$this->perubahan] ?? 'secondary';
    }

    /**
     * Tren dari catatan (urutan lama → baru): membandingkan kondisi catatan terakhir
     * dengan yang sebelumnya. Mengembalikan [teks, warna, ikon].
     */
    public static function tren(Collection $urutLamaKeBaru): array
    {
        if ($urutLamaKeBaru->count() < 2) {
            return ['Baru ' . $urutLamaKeBaru->count() . ' catatan', 'secondary', 'fa-minus'];
        }

        $akhir = $urutLamaKeBaru->last()->kondisi;
        $sebelum = $urutLamaKeBaru->slice(-2, 1)->first()->kondisi;

        return match (true) {
            $akhir > $sebelum => ['Naik dari catatan sebelumnya', 'success', 'fa-arrow-up'],
            $akhir < $sebelum => ['Turun dari catatan sebelumnya', 'danger', 'fa-arrow-down'],
            default => ['Stabil', 'secondary', 'fa-minus'],
        };
    }
}
