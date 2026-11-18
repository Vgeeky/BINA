<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Materi extends Model
{
    protected $fillable = ['guru_id', 'judul', 'bidang', 'tingkat', 'ringkasan', 'isi', 'status'];

    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function soals(): HasMany
    {
        return $this->hasMany(MateriSoal::class)->orderBy('urutan')->orderBy('id');
    }

    public function berkas(): HasMany
    {
        return $this->hasMany(MateriBerkas::class)->orderBy('id');
    }

    public function hasils(): HasMany
    {
        return $this->hasMany(MateriHasil::class);
    }

    /** Materi yang boleh dilihat siswa: terbit, dan untuk tingkatnya (atau semua tingkat). */
    public function scopeUntukSiswa($query, Student $student)
    {
        return $query->where('status', 'terbit')
            ->where(fn ($q) => $q->whereNull('tingkat')->orWhere('tingkat', $student->tingkat ?? '-'));
    }
}
