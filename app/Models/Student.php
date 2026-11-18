<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama',
        'nis',
        'nisn',
        'kelas',
        'tahun_masuk',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function profile(): HasOne
    {
        return $this->hasOne(StudentProfile::class);
    }

    public function guardians(): HasMany
    {
        return $this->hasMany(Guardian::class);
    }

    public function bookEntries(): HasMany
    {
        return $this->hasMany(StudentBookEntry::class);
    }

    /** Isian satu bagian buku (lihat config/buku.php) sebagai array; [] bila belum diisi. */
    public function bookData(string $section): array
    {
        return $this->bookEntries->firstWhere('section', $section)?->data ?? [];
    }

    public function asesmenHasils(): HasMany
    {
        return $this->hasMany(AsesmenHasil::class);
    }

    public function perkembangan(): HasMany
    {
        return $this->hasMany(Perkembangan::class);
    }

    public function materiHasils(): HasMany
    {
        return $this->hasMany(MateriHasil::class);
    }

    /** Tingkat kelas dari kolom kelas, mis. "VII-A" => "VII". */
    public function getTingkatAttribute(): ?string
    {
        $t = strtoupper(trim(strtok((string) $this->kelas, '- ') ?: ''));

        return in_array($t, ['VII', 'VIII', 'IX'], true) ? $t : null;
    }

    public function journals(): HasMany
    {
        return $this->hasMany(CounselingJournal::class);
    }

    /** Nama tampilan: kolom nama, atau nama akun login jika data lama. */
    public function getNamaLengkapAttribute(): string
    {
        return $this->nama ?: ($this->user->name ?? '-');
    }

    public function scopeSearch($query, ?string $term)
    {
        return $query->when($term, function ($q) use ($term) {
            $q->where(function ($s) use ($term) {
                $s->where('nama', 'like', "%{$term}%")
                  ->orWhere('nis', 'like', "%{$term}%")
                  ->orWhere('nisn', 'like', "%{$term}%");
            });
        });
    }
}
